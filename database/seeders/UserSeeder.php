<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\Edition;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = config('site.admin');

        // Akun super admin awal dari .env (ADMIN_EMAIL / ADMIN_PASSWORD).
        $password = $admin['password'];

        if (! $password) {
            // ADMIN_PASSWORD kosong: buat sandi acak dan tampilkan sekali di terminal.
            $password = Str::password(20);
            $this->command?->warn(__('ADMIN_PASSWORD kosong. Sandi sementara untuk :email: :sandi', ['email' => $admin['email'], 'sandi' => $password]));
            $this->command?->warn(__('Simpan sandi ini sekarang dan segera ganti setelah login pertama.'));
        }

        $super = User::query()->updateOrCreate(['email' => $admin['email']], [
            'name' => $admin['name'],
            'password' => $password,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $super->syncRoles([User::ROLE_SUPER_ADMIN]);

        if (app()->isProduction()) {
            return;
        }

        // GANTI: akun contoh untuk demo role (hapus di produksi).
        $demo = Edition::isIntl() ? [
            ['Megan Editor', 'megan@'.self::intlDomain(), User::ROLE_EDITOR],
            ['Ryan Sales', 'ryan@'.self::intlDomain(), User::ROLE_SALES],
            ['Sofia Sales', 'sofia@'.self::intlDomain(), User::ROLE_SALES],
        ] : [
            ['Maya Editor', 'editor@rangkabangun.co.id', User::ROLE_EDITOR],
            ['Raka Sales', 'sales@rangkabangun.co.id', User::ROLE_SALES],
            ['Sinta Sales', 'sinta@rangkabangun.co.id', User::ROLE_SALES],
        ];

        foreach ($demo as [$name, $email, $role]) {
            User::query()->updateOrCreate(['email' => $email], [
                'name' => $name,
                'password' => 'Demo!2026rangka',
                'is_active' => true,
                'email_verified_at' => now(),
            ])->syncRoles([$role]);
        }
    }

    /** Domain contoh edisi internasional mengikuti alamat email di seeders/content/intl/settings.php. */
    private static function intlDomain(): string
    {
        $settings = require database_path('seeders/content/intl/settings.php');

        return Str::after($settings['email'], '@');
    }
}
