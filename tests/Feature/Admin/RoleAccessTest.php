<?php

namespace Tests\Feature\Admin;

use App\Models\User;

class RoleAccessTest extends AdminTestCase
{
    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/prospek')->assertRedirect('/admin/login');
    }

    public function test_super_admin_can_open_every_admin_area(): void
    {
        $this->actingAs($this->superAdmin());

        foreach (['/admin', '/admin/prospek', '/admin/papan-prospek', '/admin/layanan', '/admin/artikel', '/admin/studi-kasus',
            '/admin/halaman', '/admin/pustaka-media', '/admin/lowongan', '/admin/lamaran', '/admin/pengguna', '/admin/shield/roles',
            '/admin/pengaturan', '/admin/alat-sistem', '/admin/log-aktivitas', '/admin/tim', '/admin/klien', '/admin/testimoni', '/admin/faq'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_sales_only_sees_leads(): void
    {
        $this->actingAs($this->userWithRole(User::ROLE_SALES));

        $this->get('/admin')->assertOk();
        $this->get('/admin/prospek')->assertOk();
        $this->get('/admin/papan-prospek')->assertOk();

        foreach (['/admin/layanan', '/admin/artikel', '/admin/halaman', '/admin/pengguna', '/admin/pengaturan', '/admin/alat-sistem', '/admin/log-aktivitas', '/admin/lamaran'] as $url) {
            $this->get($url)->assertForbidden();
        }
    }

    public function test_editor_manages_content_but_not_leads_users_or_system(): void
    {
        $this->actingAs($this->userWithRole(User::ROLE_EDITOR));

        foreach (['/admin', '/admin/layanan', '/admin/artikel', '/admin/halaman', '/admin/pustaka-media', '/admin/pengaturan'] as $url) {
            $this->get($url)->assertOk();
        }

        foreach (['/admin/prospek', '/admin/papan-prospek', '/admin/pengguna', '/admin/alat-sistem', '/admin/log-aktivitas', '/admin/shield/roles'] as $url) {
            $this->get($url)->assertForbidden();
        }
    }

    public function test_inactive_or_roleless_users_cannot_enter_panel(): void
    {
        $inactive = $this->userWithRole(User::ROLE_EDITOR);
        $inactive->update(['is_active' => false]);
        $this->actingAs($inactive)->get('/admin')->assertForbidden();

        $roleless = User::query()->create(['name' => 'Tanpa Peran', 'email' => 'none@example.test', 'password' => 'password', 'is_active' => true]);
        $this->actingAs($roleless)->get('/admin')->assertForbidden();
    }
}
