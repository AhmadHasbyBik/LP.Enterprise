<?php

namespace App\Filament\Auth;

use Filament\Auth\Pages\Login as BaseLogin;
use Illuminate\Contracts\Support\Htmlable;

/**
 * Halaman masuk dua kolom: visual merek (kiri) + formulir di atas kertas (kanan).
 */
class Login extends BaseLogin
{
    protected static string $layout = 'filament.auth.layout';

    public function getHeading(): string|Htmlable|null
    {
        if (filled($this->userUndertakingMultiFactorAuthentication)) {
            return __('Verifikasi dua langkah');
        }

        return __('Selamat datang kembali');
    }

    public function getSubheading(): string|Htmlable|null
    {
        if (filled($this->userUndertakingMultiFactorAuthentication)) {
            return __('Masukkan kode dari aplikasi autentikator Anda.');
        }

        return __('Masuk untuk mengelola konten, prospek, dan karier Rangka.');
    }
}
