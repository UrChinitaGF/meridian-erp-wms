<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_both_panel_login_pages_are_reachable(): void
    {
        $this->get('/erp/login')->assertOk();
        $this->get('/wms/login')->assertOk();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/erp')->assertRedirect();
        $this->get('/wms')->assertRedirect();
    }
}
