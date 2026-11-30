<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_google_redirect_sends_user_to_google_oauth_consent_screen(): void
    {
        config([
            'services.google.client_id' => 'test-google-client-id',
            'services.google.client_secret' => 'test-google-client-secret',
        ]);

        $response = $this->get(route('auth.google.redirect'));

        $response->assertRedirect();
        $location = (string) $response->headers->get('Location');
        $this->assertStringContainsString('https://accounts.google.com/o/oauth2/v2/auth', $location);
        $this->assertStringContainsString('client_id=test-google-client-id', $location);
    }

    public function test_google_callback_creates_and_authenticates_customer(): void
    {
        config([
            'services.google.client_id' => 'test-google-client-id',
            'services.google.client_secret' => 'test-google-client-secret',
        ]);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'fake-google-access-token',
                'token_type' => 'Bearer',
            ]),
            'https://openidconnect.googleapis.com/v1/userinfo' => Http::response([
                'email' => 'juan.tagoloan@gmail.com',
                'name' => 'Juan Dela Cruz',
            ]),
        ]);

        $response = $this->withSession(['google_oauth_state' => 'valid-state-token'])
            ->get(route('auth.google.callback', [
                'state' => 'valid-state-token',
                'code' => 'fake-auth-code',
            ]));

        $response->assertRedirect(route('customer.dashboard', absolute: false));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'juan.tagoloan@gmail.com',
            'name' => 'Juan Dela Cruz',
            'role' => 'customer',
        ]);
    }

    public function test_google_callback_logs_in_existing_rider_to_rider_dashboard(): void
    {
        config([
            'services.google.client_id' => 'test-google-client-id',
            'services.google.client_secret' => 'test-google-client-secret',
        ]);

        $rider = User::factory()->create([
            'email' => 'rider.google@gmail.com',
            'role' => 'rider',
        ]);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response(['access_token' => 'fake-token']),
            'https://openidconnect.googleapis.com/v1/userinfo' => Http::response([
                'email' => 'rider.google@gmail.com',
                'name' => $rider->name,
            ]),
        ]);

        $response = $this->withSession(['google_oauth_state' => 'rider-state'])
            ->get(route('auth.google.callback', [
                'state' => 'rider-state',
                'code' => 'fake-code',
            ]));

        $response->assertRedirect(route('rider.dashboard', absolute: false));
        $this->assertAuthenticatedAs($rider);
    }
}
