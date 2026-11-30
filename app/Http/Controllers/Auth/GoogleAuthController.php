<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    /**
     * @return array{0: string, 1: string, 2: string}
     */
    private function resolveGoogleCredentials(): array
    {
        $clientId = trim((string) config('services.google.client_id', ''));
        $clientSecret = trim((string) config('services.google.client_secret', ''));
        $redirectUri = trim((string) config('services.google.redirect', '')) ?: route('auth.google.callback');

        if (($clientId === '' || $clientSecret === '') && Schema::hasTable('platform_settings')) {
            try {
                $rows = DB::table('platform_settings')
                    ->whereIn('key', ['google_client_id', 'google_client_secret'])
                    ->pluck('value', 'key');

                if ($clientId === '' && ! empty($rows['google_client_id'])) {
                    $clientId = trim(Crypt::decryptString((string) $rows['google_client_id']));
                }
                if ($clientSecret === '' && ! empty($rows['google_client_secret'])) {
                    $clientSecret = trim(Crypt::decryptString((string) $rows['google_client_secret']));
                }
            } catch (\Throwable) {
                // Ignore decryption errors cleanly
            }
        }

        return [$clientId, $clientSecret, $redirectUri];
    }

    public function redirect(Request $request): RedirectResponse
    {
        [$clientId, $clientSecret, $redirectUri] = $this->resolveGoogleCredentials();

        if ($clientId === '' || $clientSecret === '') {
            return redirect()->route('login')->withErrors([
                'email' => 'Google Sign-In is not configured yet. Log in as Admin and save your Google Client ID & Secret in Admin Dashboard → Google OAuth Settings.',
            ]);
        }

        $state = Str::random(40);
        $request->session()->put('google_oauth_state', $state);

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'access_type' => 'online',
            'prompt' => 'select_account',
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
    }

    public function callback(Request $request): RedirectResponse
    {
        $expectedState = (string) $request->session()->pull('google_oauth_state', '');
        $receivedState = (string) $request->query('state', '');
        $code = (string) $request->query('code', '');

        if ($expectedState === '' || ! hash_equals($expectedState, $receivedState) || $code === '') {
            return redirect()->route('login')->withErrors([
                'email' => 'Google Sign-In was cancelled or expired. Please try again.',
            ]);
        }

        [$clientId, $clientSecret, $redirectUri] = $this->resolveGoogleCredentials();

        try {
            $tokenResponse = Http::asForm()->timeout(15)->post('https://oauth2.googleapis.com/token', [
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
                'code' => $code,
                'grant_type' => 'authorization_code',
                'redirect_uri' => $redirectUri,
            ]);

            if (! $tokenResponse->successful() || ! $tokenResponse->json('access_token')) {
                return redirect()->route('login')->withErrors([
                    'email' => 'Could not verify your Google account right now. Please try again.',
                ]);
            }

            $profileResponse = Http::withToken((string) $tokenResponse->json('access_token'))
                ->acceptJson()
                ->timeout(15)
                ->get('https://openidconnect.googleapis.com/v1/userinfo');

            $email = strtolower(trim((string) $profileResponse->json('email', '')));
            $name = trim((string) $profileResponse->json('name', '')) ?: Str::before($email, '@');

            if (! $profileResponse->successful() || $email === '') {
                return redirect()->route('login')->withErrors([
                    'email' => 'Unable to read your Google email address. Please try again.',
                ]);
            }
        } catch (\Throwable) {
            return redirect()->route('login')->withErrors([
                'email' => 'Unable to connect to Google right now. Please try again in a moment.',
            ]);
        }

        $isOfficialAdminEmail = $email === 'riderhub.misor@gmail.com';
        $user = User::query()->whereRaw('LOWER(email) = ?', [$email])->first();

        if (! $user) {
            $user = User::create([
                'name' => $isOfficialAdminEmail ? 'RiderHub Admin' : Str::limit($name, 120, ''),
                'email' => $email,
                'password' => Hash::make(Str::random(32)),
                'role' => $isOfficialAdminEmail ? 'admin' : 'customer',
                'municipality' => 'Tagoloan',
                'last_seen_at' => now(),
            ]);
            $user->forceFill(['email_verified_at' => now()])->save();
        } else {
            $updates = [
                'last_seen_at' => now(),
                'email_verified_at' => $user->email_verified_at ?? now(),
            ];
            if ($isOfficialAdminEmail && $user->role !== 'admin') {
                $updates['role'] = 'admin';
            }
            $user->forceFill($updates)->save();
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        $targetRoute = match ($user->role) {
            'rider' => 'rider.dashboard',
            'admin' => 'admin.dashboard',
            default => 'customer.dashboard',
        };

        return redirect()->intended(route($targetRoute, absolute: false))
            ->with('success', 'Signed in with Google as '.$user->name.'!');
    }
}
