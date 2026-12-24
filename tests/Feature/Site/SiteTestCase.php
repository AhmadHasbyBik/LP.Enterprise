<?php

namespace Tests\Feature\Site;

use App\Support\Localized;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

abstract class SiteTestCase extends TestCase
{
    use RefreshDatabase;

    protected bool $seedContent = true;

    protected function setUp(): void
    {
        parent::setUp();

        if ($this->seedContent) {
            $this->seed(ContentSeeder::class);
        }

        RateLimiter::clear('forms');
    }

    protected function url(string $name, array $params = [], string $locale = 'id'): string
    {
        return Localized::route($name, $params, $locale);
    }
}
