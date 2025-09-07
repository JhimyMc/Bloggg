<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ValheimTest extends TestCase
{
    /**
     * A basic test example.
     *
     * @return void
     */
    public function test_homepage_returns_successful_status_code(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
