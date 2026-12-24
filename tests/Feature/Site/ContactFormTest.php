<?php

namespace Tests\Feature\Site;

use App\Enums\LeadStatus;
use App\Models\Lead;
use App\Models\Service;
use App\Notifications\NewLead;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;

class ContactFormTest extends SiteTestCase
{
    private function payload(array $overrides = []): array
    {
        return array_replace([
            'needs' => ['road_freight', 'warehousing'],
            'service_id' => Service::query()->value('id'),
            'company' => 'PT Uji Coba',
            'company_size' => array_key_first(Lead::COMPANY_SIZES),
            'budget' => array_key_first(Lead::BUDGETS),
            'timeline' => array_key_first(Lead::TIMELINES),
            'message' => 'Kami butuh 40 truk FTL per bulan rute Cikarang–Surabaya.',
            'name' => 'Budi Santoso',
            'email' => 'Budi@Example.com ',
            'phone' => '0812-3456-7890',
            'position' => 'Finance Manager',
            'consent' => true,
            'website' => '',
            'started_at' => now()->subMinute()->timestamp,
            'utm' => ['utm_source' => 'linkedin', 'utm_campaign' => 'q4'],
            'landing_page' => '/layanan',
        ], $overrides);
    }

    public function test_valid_submission_creates_lead_and_redirects_to_thank_you(): void
    {
        Notification::fake();

        $this->post($this->url('contact.store'), $this->payload())
            ->assertRedirect($this->url('contact.thanks'))
            ->assertSessionHas('lead_submitted', true);

        $lead = Lead::query()->sole();
        $this->assertSame('budi@example.com', $lead->email);
        $this->assertSame('08123456789'.'0', $lead->phone);
        $this->assertSame(LeadStatus::New, $lead->status);
        $this->assertSame('linkedin', $lead->utm['utm_source']);
        $this->assertSame('id', $lead->locale);

        Notification::assertSentOnDemand(NewLead::class);
    }

    public function test_thank_you_page_receives_conversion_flag(): void
    {
        $this->withSession(['lead_submitted' => true])
            ->get($this->url('contact.thanks'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('contact/thanks')->where('flash.leadSubmitted', true));
    }

    public function test_english_submission_redirects_to_english_thank_you(): void
    {
        $this->post($this->url('contact.store', [], 'en'), $this->payload())
            ->assertRedirect($this->url('contact.thanks', [], 'en'));

        $this->assertSame('en', Lead::query()->sole()->locale);
    }

    public function test_validation_errors_are_returned(): void
    {
        $this->from($this->url('contact'))
            ->post($this->url('contact.store'), $this->payload(['needs' => [], 'email' => 'bukan-email', 'phone' => '12', 'consent' => false, 'company' => '']))
            ->assertRedirect($this->url('contact'))
            ->assertSessionHasErrors(['needs', 'email', 'phone', 'consent', 'company']);

        $this->assertDatabaseCount('leads', 0);
    }

    public function test_honeypot_and_too_fast_submissions_are_rejected(): void
    {
        $this->post($this->url('contact.store'), $this->payload(['website' => 'http://spam.example']))->assertSessionHasErrors('website');
        $this->post($this->url('contact.store'), $this->payload(['started_at' => now()->timestamp]))->assertSessionHasErrors('form');

        $this->assertDatabaseCount('leads', 0);
    }

    public function test_html_in_message_is_not_executed(): void
    {
        $this->post($this->url('contact.store'), $this->payload(['message' => '<script>alert(1)</script>Halo']))->assertRedirect();

        $this->assertStringNotContainsString('<script>', (string) Lead::query()->sole()->message);
    }

    public function test_form_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post($this->url('contact.store'), $this->payload(['email' => "u{$i}@example.com"]))->assertRedirect();
        }

        $this->post($this->url('contact.store'), $this->payload(['email' => 'u6@example.com']))->assertStatus(429);
        $this->assertDatabaseCount('leads', 5);
    }
}
