<?php

namespace App\Models;

use App\Models\Concerns\HasResponsiveMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;

/**
 * Aset umum di Pustaka Media (tidak terikat ke konten tertentu).
 */
class MediaAsset extends Model implements HasMedia
{
    use HasResponsiveMedia;

    protected $fillable = ['title'];

    protected array $mediaSlots = ['file' => true];
}
