<?php

namespace Tests\Feature\Admin;

use App\Filament\Resources\Services\Pages\ListServices;
use App\Models\Service;
use App\Support\ContentCache;
use Database\Seeders\ContentSeeder;
use Livewire\Livewire;

class ReorderCacheTest extends AdminTestCase
{
    public function test_reordering_in_admin_flushes_the_content_cache(): void
    {
        $this->seed(ContentSeeder::class);
        $this->actingAs($this->superAdmin());

        $ids = Service::query()->orderBy('sort')->pluck('id')->all();
        $this->assertGreaterThan(1, count($ids));

        $before = ContentCache::version();

        Livewire::test(ListServices::class)->call('reorderTable', array_reverse($ids));

        $this->assertSame(array_reverse($ids), Service::query()->orderBy('sort')->pluck('id')->all());
        $this->assertGreaterThan($before, ContentCache::version());
    }
}
