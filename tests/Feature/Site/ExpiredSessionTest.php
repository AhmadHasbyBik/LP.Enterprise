<?php

namespace Tests\Feature\Site;

use Illuminate\Support\Facades\Route;

class ExpiredSessionTest extends SiteTestCase
{
    protected bool $seedContent = false;

    public function test_expired_csrf_token_redirects_back_with_a_friendly_message(): void
    {
        Route::middleware('web')->post('/_uji/kedaluwarsa', fn () => abort(419));

        $this->from('/kontak')
            ->post('/_uji/kedaluwarsa')
            ->assertRedirect('/kontak')
            ->assertSessionHas('success', __('site.errors.expired'));
    }

    public function test_expired_token_on_json_requests_keeps_the_419_status(): void
    {
        Route::middleware('web')->post('/_uji/kedaluwarsa', fn () => abort(419));

        $this->postJson('/_uji/kedaluwarsa')->assertStatus(419);
    }
}
