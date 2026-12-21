<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     *
     * @return void
     */
    public function test_the_application_returns_a_successful_response()
    {
        $this->actingAs(User::factory()->create());
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Dashboard Absensi')
            ->assertSee('Kehadiran hari ini');
    }
}
