<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageTest extends TestCase
{
    public function test_landing_page_shows_hero_packages_and_events(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSeeText('Isi kuotamu.');
        $response->assertSeeText('Gas jagoanmu!');
        $response->assertSeeText('25 GB');
        $response->assertSeeText('+100 suara');
        $response->assertSeeText('Community Heroes 2026');
        $response->assertSeeText('Lihat hasil akhir');
    }
}
