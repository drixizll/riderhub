<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Notifications\RiderHubNotification;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified via signed link.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
        }

        if ($user->markEmailAsVerified()) {
            $this->finalizeVerifiedUser($user);
        }

        return redirect()
            ->intended(route('dashboard', absolute: false).'?verified=1')
            ->with('success', 'Your Gmail is now verified! Welcome to RiderHub.');
    }

    /**
     * Mark the authenticated user's email address as verified via 6-digit Gmail OTP code.
     */
    public function verifyCode(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
        }

        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $hashedCode = Cache::get('email_verify_otp:'.$user->getKey());

        if (! is_string($hashedCode) || ! Hash::check($validated['code'], $hashedCode)) {
            return back()->withErrors([
                'code' => 'Invalid or expired 6-digit code. Tap "Resend Verification Code" to get a new one in your Gmail.',
            ]);
        }

        Cache::forget('email_verify_otp:'.$user->getKey());

        if ($user->markEmailAsVerified()) {
            $this->finalizeVerifiedUser($user);
        }

        return redirect()
            ->intended(route('dashboard', absolute: false).'?verified=1')
            ->with('success', 'Your Gmail is now verified! Welcome to RiderHub.');
    }

    private function finalizeVerifiedUser($user): void
    {
        event(new Verified($user));

        $dashboardUrl = match ($user->role) {
            'rider' => route('rider.dashboard', absolute: false),
            'admin' => route('admin.dashboard', absolute: false),
            default => route('customer.dashboard', absolute: false),
        };

        $user->notify(new RiderHubNotification(
            'Gmail Verified — Welcome to RiderHub!',
            'Your Gmail address has been successfully verified! Your RiderHub account is now fully active and ready for rides, deliveries, live GPS tracking, and AI voice booking across Misamis Oriental.',
            $dashboardUrl,
            'account',
        ));
    }
}
