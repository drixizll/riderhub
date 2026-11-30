<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:4', 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        $when = now()->timezone('Asia/Manila')->format('M j, Y · g:i A');
        $request->user()->notify(new \App\Notifications\RiderHubNotification(
            'Password updated',
            "Your RiderHub account password was changed on {$when} PHT. If you did not make this change, please reset your password immediately.",
            route('profile.edit', absolute: false),
            'security',
        ));

        return back()->with('status', 'password-updated');
    }
}
