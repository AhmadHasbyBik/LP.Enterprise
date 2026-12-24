<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

abstract class AdminTestCase extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(RoleSeeder::class);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    protected function userWithRole(string $role): User
    {
        $user = User::query()->create([
            'name' => ucfirst($role).' Uji',
            'email' => $role.'-'.uniqid().'@example.test',
            'password' => 'password',
            'is_active' => true,
        ]);
        $user->assignRole($role);

        return $user;
    }

    protected function superAdmin(): User
    {
        return $this->userWithRole(User::ROLE_SUPER_ADMIN);
    }

    protected function editor(): User
    {
        return $this->userWithRole(User::ROLE_EDITOR);
    }

    protected function sales(): User
    {
        return $this->userWithRole(User::ROLE_SALES);
    }
}
