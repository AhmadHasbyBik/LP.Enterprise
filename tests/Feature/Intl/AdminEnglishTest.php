<?php

namespace Tests\Feature\Intl;

use App\Filament\Pages\LeadBoard;
use App\Filament\Resources\Leads\LeadFormat;
use App\Filament\Resources\Services\Pages\CreateService;
use App\Filament\Support\SiteLinks;
use App\Filament\Widgets\LeadStats;
use App\Models\JobApplication;
use App\Models\Lead;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Database\Seeders\DemoCrmSeeder;
use Database\Seeders\RoleSeeder;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Lang;
use Livewire\Livewire;

class AdminEnglishTest extends IntlTestCase
{
    public function test_every_admin_text_has_an_english_translation(): void
    {
        $translations = json_decode(File::get(lang_path('intl/en.json')), true, flags: JSON_THROW_ON_ERROR);

        $this->assertSame([], array_values(array_diff(TranslationKeys::all(), array_keys($translations))), 'Tambahkan kunci ini di lang/intl/en.json.');
        $this->assertSame([], array_keys(array_filter($translations, blank(...))));
    }

    public function test_translations_keep_their_placeholders(): void
    {
        $placeholders = function (string $text): array {
            preg_match_all('/:[a-z]+/', $text, $matches);

            return collect($matches[0])->sort()->values()->all();
        };

        foreach (json_decode(File::get(lang_path('intl/en.json')), true) as $source => $translation) {
            $this->assertSame($placeholders(str_contains($source, 'Belum dibuat (') ? '' : $source), $placeholders(str_contains($source, 'Belum dibuat (') ? '' : $translation), $source);
        }
    }

    public function test_admin_pages_render_in_english(): void
    {
        $missing = [];
        Lang::handleMissingKeysUsing(function (string $key) use (&$missing) {
            // Hanya teks kalimat; kunci bernama titik adalah milik paket.
            if (preg_match('/[a-z] [a-z]/i', $key) && ! str_contains($key, '::')) {
                $missing[] = $key;
            }

            return $key;
        });

        $this->seedAdmin();
        $lead = Lead::query()->first();
        $service = Service::query()->first();
        $application = JobApplication::query()->first();

        $this->get('/admin')->assertOk()->assertSee('Dashboard')->assertDontSee('Prospek')->assertDontSee('Selamat');

        // Widget dimuat menyusul oleh Livewire, jadi diuji langsung.
        foreach (Filament::getPanel('admin')->getWidgets() as $widget) {
            Livewire::test($widget)->assertOk()->assertDontSee('prospek')->assertDontSee('Prospek');
        }
        Livewire::test(LeadStats::class)->assertSee('Leads this week');

        $this->get('/admin/leads')->assertOk()->assertSee('Lead board')->assertDontSee('Papan prospek');
        $this->get("/admin/leads/{$lead->id}")->assertOk()->assertSee('Change history')->assertDontSee('Riwayat');
        $this->get("/admin/leads/{$lead->id}/edit")->assertOk()->assertSee('Estimated value')->assertDontSee('Estimasi');
        $this->get('/admin/lead-board')->assertOk()->assertSee('Drag a card')->assertDontSee('Seret');
        $this->get('/admin/settings')->assertOk()->assertSee('Save settings')->assertDontSee('Simpan');
        $this->get('/admin/system-tools')->assertOk()->assertSee('Rebuild sitemap')->assertDontSee('Cadangan');
        $this->get('/admin/activity-log')->assertOk()->assertDontSee('aktivitas')->assertDontSee('Dipulihkan');
        $this->get('/admin/users')->assertOk()->assertSee('Super admin');
        $this->get('/admin/media-library')->assertOk()->assertDontSee('Unggah');
        $this->get("/admin/applications/{$application->id}")->assertOk()->assertSee('Cover letter')->assertDontSee('Surat lamaran');
        $this->get('/admin/shield/roles')->assertOk()->assertSee('Roles')->assertDontSee('Peran');

        foreach (['services', 'case-studies', 'articles', 'article-categories', 'clients', 'testimonials', 'team', 'faqs', 'jobs', 'applications', 'pages'] as $slug) {
            $this->get("/admin/{$slug}")->assertOk();
        }

        $this->get("/admin/services/{$service->id}/edit")->assertOk()->assertSee($service->getTranslation('title', 'en'));

        $this->assertSame([], array_values(array_unique($missing)));
        $this->get('/admin/prospek')->assertNotFound();
    }

    public function test_login_is_english(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('Welcome back')->assertSee('Admin panel')->assertDontSee('Selamat')->assertDontSee('Butuh akses');
    }

    public function test_english_is_the_first_and_required_content_language(): void
    {
        $this->seedAdmin();

        $html = $this->get('/admin/services/create')->assertOk()->getContent();
        $this->assertLessThan(strpos($html, 'data.title.id'), strpos($html, 'data.title.en'));

        Livewire::test(CreateService::class)
            ->fillForm(['title' => ['id' => 'Hanya Indonesia', 'en' => null]])
            ->call('create')
            ->assertHasFormErrors(['title.en' => 'required'])
            ->assertHasNoFormErrors(['title.id']);
    }

    public function test_money_and_preview_links_follow_the_edition(): void
    {
        $this->seed(ContentSeeder::class);

        $this->assertSame('$1,250,000', LeadFormat::rupiah(1_250_000));
        $this->assertSame('$1.3M', LeadFormat::compact(1_250_000));
        $this->assertSame('$350K', LeadFormat::compact(350_000));
        $this->assertFalse(LeadFormat::whatsappEnabled());

        $url = SiteLinks::previewUrl('layanan', Service::query()->first(), 'en');
        $this->assertStringContainsString('/preview/services/', $url);
        $this->get($url)->assertOk();
    }

    public function test_lead_board_reads_its_filter_from_the_url(): void
    {
        $this->seedAdmin();

        Livewire::withQueryParams(['mine' => '1'])->test(LeadBoard::class)->assertSet('onlyMine', true);
    }

    private function seedAdmin(): void
    {
        $this->seed([RoleSeeder::class, ContentSeeder::class]);
        $admin = User::query()->create(['name' => 'Test Admin', 'email' => 'admin@site.example', 'password' => 'password', 'is_active' => true]);
        $admin->assignRole(User::ROLE_SUPER_ADMIN);
        $this->seed(DemoCrmSeeder::class);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs($admin);
    }
}
