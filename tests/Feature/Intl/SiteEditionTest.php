<?php

namespace Tests\Feature\Intl;

use App\Enums\LeadStatus;
use App\Models\Lead;
use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use App\Notifications\NewLead;
use App\Support\Localized;
use App\Support\Settings;
use Database\Seeders\ContentSeeder;
use Database\Seeders\DemoCrmSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia;

class SiteEditionTest extends IntlTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(ContentSeeder::class);
    }

    public function test_english_is_the_default_locale_and_indonesian_lives_under_id(): void
    {
        $this->get('/')->assertOk()
            ->assertHeader('Content-Language', 'en')
            ->assertSee('<html lang="en"', false)
            ->assertSee('content="en_US"', false)
            ->assertInertia(fn (AssertableInertia $page) => $page->where('locale', 'en')->where('defaultLocale', 'en')->where('edition', 'intl'));

        $this->get('/id')->assertOk()->assertHeader('Content-Language', 'id')->assertSee('<html lang="id"', false);
        $this->get('/services')->assertOk();
        $this->get('/id/layanan')->assertOk();
        $this->get('/en')->assertNotFound();
        $this->get('/layanan')->assertNotFound();
        $this->get('/id/tidak-ada')->assertNotFound()->assertSee('<html lang="id"', false);
    }

    public function test_hreflang_and_x_default_follow_the_edition(): void
    {
        $service = Service::query()->first();

        $this->get(Localized::route('services.show', ['slug' => $service->slugFor('en')], 'en'))->assertOk()
            ->assertSee('hreflang="en" href="'.url('/services/'.$service->slugFor('en')).'"', false)
            ->assertSee('hreflang="id" href="'.url('/id/layanan/'.$service->slugFor('id')).'"', false)
            ->assertSee('hreflang="x-default" href="'.url('/services/'.$service->slugFor('en')).'"', false);
    }

    public function test_content_comes_from_the_intl_files(): void
    {
        $settings = require database_path('seeders/content/intl/settings.php');

        $this->assertSame($settings['company_name'], Settings::get('company_name'));
        $this->assertSame($settings['tagline']['en'], Settings::t('tagline', 'en'));
        $this->assertSame(count(require database_path('seeders/content/intl/services.php')), Service::query()->count());
        $this->assertNotNull(Page::findByKey('home'));
        $this->assertTrue(Post::query()->published()->exists());
    }

    public function test_structured_data_uses_the_edition_country(): void
    {
        $this->get('/contact')->assertOk()->assertInertia(fn (AssertableInertia $page) => $page
            ->where('seo.jsonLd', function ($schemas) {
                $countries = collect($schemas)->pluck('address.addressCountry')->filter()->unique()->values()->all();

                return $countries === ['US'];
            }));
    }

    public function test_whatsapp_is_absent_until_a_number_is_set(): void
    {
        $this->get('/')->assertInertia(fn (AssertableInertia $page) => $page->where('site.whatsapp', null));

        Settings::set(['whatsapp' => '14045550126']);

        $this->get('/')->assertInertia(fn (AssertableInertia $page) => $page->where('site.whatsapp.number', '14045550126'));
    }

    public function test_contact_form_accepts_international_numbers_and_notifies_in_english(): void
    {
        Notification::fake();

        $payload = [
            'needs' => [array_key_first(Lead::NEEDS)],
            'company' => 'Northfield Steel Supply',
            'budget' => array_key_first(Lead::BUDGETS),
            'name' => 'Laura Bennett',
            'email' => 'laura@northfield.example',
            'phone' => '+1 (312) 555-0142',
            'consent' => true,
            'website' => '',
            'started_at' => now()->subMinute()->timestamp,
        ];

        $this->post('/contact', [...$payload, 'phone' => '12345'])->assertSessionHasErrors('phone');
        // Dikirim dari halaman Indonesia: notifikasi untuk tim tetap berbahasa Inggris.
        $this->post('/id/kontak', $payload)->assertSessionHasNoErrors()->assertRedirect('/id/kontak/terima-kasih');

        $lead = Lead::query()->sole();
        $this->assertSame('+13125550142', $lead->phone);

        Notification::assertSentOnDemand(NewLead::class, function (NewLead $notification) {
            $mail = $notification->toMail(new \stdClass);

            return $notification->locale === 'en';
        });

        app()->setLocale('en');
        $mail = (new NewLead($lead))->toMail(new \stdClass);
        $this->assertStringStartsWith('New lead: Laura Bennett', $mail->subject);
        $this->assertStringContainsString('**Company:** Northfield Steel Supply', implode("\n", $mail->introLines));
        $this->assertStringContainsString('employees', implode("\n", $mail->introLines));
    }

    public function test_lead_options_exist_for_every_key_in_both_languages(): void
    {
        foreach (['needs' => Lead::NEEDS, 'company_sizes' => Lead::COMPANY_SIZES, 'budgets' => Lead::BUDGETS, 'timelines' => Lead::TIMELINES] as $group => $constant) {
            foreach (['en', 'id'] as $locale) {
                $this->assertSame(array_keys($constant), array_keys(Lead::options($group, $locale)), "{$group} ({$locale})");
            }
        }
    }

    public function test_demo_crm_uses_international_people_and_dollar_values(): void
    {
        $this->seed(RoleSeeder::class);
        $this->seed(DemoCrmSeeder::class);

        $leads = Lead::query()->get();
        $this->assertTrue($leads->every(fn (Lead $lead) => preg_match('/^\+1 \(\d{3}\) 555-01\d{2}$/', $lead->phone) === 1));
        $this->assertTrue($leads->every(fn (Lead $lead) => ! str_starts_with($lead->company, 'PT ')));
        $this->assertLessThan(100_000_000, $leads->max('value_estimate'));
        $this->assertTrue($leads->contains(fn (Lead $lead) => $lead->status === LeadStatus::Won && $lead->value_estimate > 0));
    }

    public function test_robots_blocks_the_translated_preview_path(): void
    {
        $this->app['env'] = 'production';

        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /preview')->assertDontSee('pratinjau');
    }
}
