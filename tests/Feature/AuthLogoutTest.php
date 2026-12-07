<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthLogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_logout_invalidates_the_session_and_redirects_to_authentik(): void
    {
        $endpoint = 'https://accounts.example.test/application/o/marketplace/end-session/';
        config(['authentik-oidc.end_session_url' => $endpoint]);

        $this->actingAs(User::factory()->create())
            ->withSession(['logout_test' => true])
            ->post(route('logout'))
            ->assertRedirect($endpoint)
            ->assertSessionMissing('logout_test');

        $this->assertGuest();
    }
}
