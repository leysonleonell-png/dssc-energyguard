<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RouteAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_available(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_guest_is_redirected_from_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/');
    }

    public function test_authenticated_user_can_view_dashboard(): void
    {
        $this->withSession([
            'dssc_user' => [
                'name' => 'Engr. James',
                'role' => 'DSSC Campus Engineer',
                'initials' => 'EJ',
                'email' => 'engr.james@dssc.edu.ph',
            ],
        ])
            ->get('/dashboard')
            ->assertOk();
    }
}
