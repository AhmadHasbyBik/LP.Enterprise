<?php

namespace Database\Seeders;

use App\Models\User;
use BezhanSalleh\FilamentShield\FilamentShield;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Role: super_admin (semua), editor (konten, tanpa pengguna/CRM/sistem), sales (hanya lead).
 */
class RoleSeeder extends Seeder
{
    /** Model/halaman yang TIDAK boleh diakses editor. */
    public const EDITOR_EXCLUDE = ['User', 'Role', 'Lead', 'LeadNote', 'Activity', 'SystemTools', 'LeadBoard', 'LeadStats', 'LeadChart', 'LeadSources', 'LatestLeads', 'LeadsByService'];

    /** Pola izin untuk sales. */
    public const SALES_INCLUDE = ['Dashboard', 'Lead', 'LeadNote', 'LeadBoard', 'LeadStats', 'LeadChart', 'LeadSources', 'LatestLeads', 'LeadsByService'];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // Membuat izin dari resource/halaman/widget Filament (filament-shield).
        if (class_exists(FilamentShield::class)) {
            try {
                Artisan::call('shield:generate', ['--all' => true, '--panel' => 'admin', '--option' => 'permissions', '--no-interaction' => true]);
            } catch (\Throwable $e) {
                $this->command?->warn(__('shield:generate dilewati: :alasan', ['alasan' => $e->getMessage()]));
            }
        }

        $super = Role::findOrCreate(User::ROLE_SUPER_ADMIN, 'web');
        $editor = Role::findOrCreate(User::ROLE_EDITOR, 'web');
        $sales = Role::findOrCreate(User::ROLE_SALES, 'web');

        $all = Permission::query()->where('guard_name', 'web')->pluck('name');

        $subject = fn (string $permission) => str_contains($permission, ':') ? substr($permission, strpos($permission, ':') + 1) : $permission;

        $super->syncPermissions($all);
        $editor->syncPermissions($all->reject(fn ($p) => in_array($subject($p), self::EDITOR_EXCLUDE, true))->values());
        $sales->syncPermissions($all->filter(fn ($p) => in_array($subject($p), self::SALES_INCLUDE, true))->values());

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
