<?php

namespace Tests\Feature\Admin;

use App\Enums\LeadStatus;
use App\Filament\Pages\LeadBoard;
use App\Filament\Pages\Settings;
use App\Filament\Pages\SystemTools;
use App\Filament\Resources\Leads\Pages\ListLeads;
use App\Filament\Resources\StaticPages\Pages\EditStaticPage;
use App\Models\Lead;
use App\Models\Page;
use App\Support\DatabaseDump;
use App\Support\Settings as SiteSettings;
use Database\Seeders\ContentSeeder;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

class AdminFeaturesTest extends AdminTestCase
{
    private function lead(array $attrs = []): Lead
    {
        return Lead::query()->create(array_replace([
            'name' => 'Andi Prospek',
            'email' => 'andi@example.com',
            'phone' => '081234567890',
            'company' => 'PT Andi',
            'status' => LeadStatus::New,
        ], $attrs));
    }

    public function test_kanban_moves_lead_and_records_history(): void
    {
        $this->actingAs($this->superAdmin());
        $lead = $this->lead();
        $other = $this->lead(['email' => 'b@example.com', 'status' => LeadStatus::Negotiation]);

        Livewire::test(LeadBoard::class)
            ->assertSee('Andi Prospek')
            ->call('moveLead', $lead->id, LeadStatus::Negotiation->value, [$lead->id, $other->id])
            ->assertHasNoErrors();

        $lead->refresh();
        $this->assertSame(LeadStatus::Negotiation, $lead->status);
        $this->assertSame(0, $lead->sort);
        $this->assertSame(1, $other->refresh()->sort);
        $this->assertDatabaseHas('activity_log', ['subject_type' => $lead->getMorphClass(), 'subject_id' => $lead->id]);
    }

    public function test_sales_can_move_leads_but_editor_cannot_open_board(): void
    {
        $lead = $this->lead();

        $this->actingAs($this->userWithRole('sales'));
        Livewire::test(LeadBoard::class)->call('moveLead', $lead->id, LeadStatus::Contacted->value)->assertHasNoErrors();
        $this->assertSame(LeadStatus::Contacted, $lead->refresh()->status);
        $this->assertNotNull($lead->last_contacted_at);

        $this->actingAs($this->userWithRole('editor'));
        $this->get('/admin/papan-prospek')->assertForbidden();
    }

    public function test_settings_are_saved_and_shared_with_the_site(): void
    {
        $this->actingAs($this->superAdmin());

        Livewire::test(Settings::class)
            ->fillForm([
                'company_name' => 'PT Baru Sejahtera',
                'brand_name' => 'Baru',
                'whatsapp' => '6281111111111',
                'tagline' => ['id' => 'Slogan baru', 'en' => 'New slogan'],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        SiteSettings::flush();
        $this->assertSame('PT Baru Sejahtera', SiteSettings::get('company_name'));
        $this->assertSame('New slogan', SiteSettings::t('tagline', 'en'));

        $this->get('/')->assertOk()->assertSee('PT Baru Sejahtera');
    }

    public function test_editing_a_page_in_admin_updates_the_public_site(): void
    {
        $this->seed(ContentSeeder::class);
        $this->actingAs($this->superAdmin());
        $page = Page::findByKey('about');

        Livewire::test(EditStaticPage::class, ['record' => $page->getRouteKey()])
            ->fillForm([
                'title' => ['id' => 'Tentang kami — diperbarui', 'en' => 'About us — updated'],
                'content' => ['id' => ['vision' => 'Visi uji yang baru.']],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/tentang')->assertOk()->assertSee('Tentang kami — diperbarui')->assertSee('Visi uji yang baru.');
        $this->get('/en/about')->assertOk()->assertSee('About us — updated');
    }

    public function test_system_tools_creates_a_database_backup(): void
    {
        $this->actingAs($this->superAdmin());

        Livewire::test(SystemTools::class)
            ->callAction('sitemap')
            ->assertNotified();

        $file = DatabaseDump::create();
        $this->assertFileExists($file);
        $this->assertStringContainsString('CREATE TABLE', gzdecode(file_get_contents($file)));
        @unlink($file);
    }

    public function test_leads_can_be_exported_to_csv(): void
    {
        Storage::fake('local');
        $this->actingAs($this->superAdmin());
        $this->lead();
        $this->lead(['name' => 'Budi Prospek', 'email' => 'budi@example.com']);

        Livewire::test(ListLeads::class)
            ->callAction('export')
            ->assertHasNoActionErrors();

        $export = Export::query()->latest('id')->first();
        $this->assertNotNull($export);
        $this->assertSame(2, $export->total_rows);
        $this->assertSame(2, $export->successful_rows);
    }
}
