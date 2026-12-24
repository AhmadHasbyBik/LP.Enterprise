<?php

namespace Tests\Feature\Admin;

use App\Models\Service;

class SmokeTest extends AdminTestCase
{
    public function test_service_pages_render_for_super_admin(): void
    {
        $service = Service::create(['title' => ['id' => 'Uji', 'en' => 'Test'], 'status' => 'published', 'process' => ['id' => [['title' => 'A', 'text' => 'B']]]]);
        $this->actingAs($this->superAdmin());

        $this->get('/admin/login')->assertRedirect();
        $this->get('/admin')->assertOk()->assertSee('Selamat');
        $this->get('/admin/layanan')->assertOk()->assertSee('Uji');
        $this->get('/admin/layanan/create')->assertOk();
        $this->get("/admin/layanan/{$service->id}/edit")->assertOk()->assertSee('Test');
    }

    public function test_login_renders(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('Selamat datang kembali');
    }
}
