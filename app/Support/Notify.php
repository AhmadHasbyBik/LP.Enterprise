<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Collection;
use Throwable;

class Notify
{
    /** Pengguna admin aktif yang memiliki izin tertentu (super admin selalu termasuk). */
    public static function recipients(string $permission): Collection
    {
        return User::query()->where('is_active', true)->with('roles', 'permissions')->get()
            ->filter(function (User $user) use ($permission) {
                try {
                    return $user->isSuperAdmin() || $user->hasPermissionTo($permission);
                } catch (Throwable) {
                    return false;
                }
            });
    }

    public static function admins(Notification $notification, string $permission): void
    {
        foreach (self::recipients($permission) as $user) {
            $user->notify($notification);
        }
    }
}
