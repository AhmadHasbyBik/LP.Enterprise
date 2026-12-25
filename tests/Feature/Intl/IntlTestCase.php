<?php

namespace Tests\Feature\Intl;

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Env;
use Tests\TestCase;

/**
 * Dasar pengujian edisi internasional: aplikasi di-boot ulang dengan SITE_EDITION=intl.
 */
abstract class IntlTestCase extends TestCase
{
    use RefreshDatabase;

    public function createApplication(): Application
    {
        $previous = Env::get('SITE_EDITION');
        $this->setEdition('intl');

        try {
            return parent::createApplication();
        } finally {
            // Config sudah termuat; kembalikan agar pengujian edisi Indonesia tidak terpengaruh.
            $this->setEdition($previous);
        }
    }

    private function setEdition(?string $edition): void
    {
        $edition === null ? putenv('SITE_EDITION') : putenv("SITE_EDITION={$edition}");
        $_ENV['SITE_EDITION'] = $_SERVER['SITE_EDITION'] = $edition;
    }
}
