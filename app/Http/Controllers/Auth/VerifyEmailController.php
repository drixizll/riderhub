<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Notifications\RiderHubNotification;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
        }

        if ($user->markEmailAsVerified()) {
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

        return redirect()
            ->intended(route('dashboard', absolute: false).'?verified=1')
            ->with('success', 'Your Gmail is now verified! Welcome to RiderHub.');
    }
}
