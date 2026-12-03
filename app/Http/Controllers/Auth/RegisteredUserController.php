<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        if ($request->filled('email')) {
            $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['nullable', 'string', 'regex:/^\+?[0-9]{10,13}$/'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])],
            'municipality' => ['nullable', 'string', 'max:80'],
            'role' => ['required', Rule::in(['customer', 'rider'])],
            'vehicle_model' => ['nullable', 'string', 'max:80'],
            'plate_number' => ['nullable', 'string', 'max:30'],
            'license_photo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:6144'],
            'password' => ['required', 'string', 'min:4', 'confirmed'],
        ]);

        $role = $request->string('role')->toString();
        $licensePath = null;
        if ($role === 'rider' && $request->hasFile('license_photo')) {
            $stored = $request->file('license_photo')->store('rider-licenses', 'public');
            if ($stored !== false) {
                $licensePath = $stored;
            }
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'gender' => $request->input('gender'),
            'municipality' => $request->input('municipality'),
            'role' => $role,
            'is_online' => $role !== 'rider',
            'rider_status' => $role === 'rider' ? 'pending' : 'verified',
            'vehicle_model' => $role === 'rider' ? trim((string) $request->input('vehicle_model', '')) ?: null : null,
            'plate_number' => $role === 'rider' ? strtoupper(trim((string) $request->input('plate_number', ''))) ?: null : null,
            'license_photo_path' => $licensePath,
            'last_seen_at' => now(),
            'password' => $request->password,
        ]);

        event(new Registered($user));
        $user->sendEmailVerificationNotification();

        if ($role === 'rider') {
            User::query()->where('role', 'admin')->get()->each(function (User $admin) use ($user): void {
                $admin->notify(new \App\Notifications\RiderHubNotification(
                    'New Rider KYC Application',
                    "{$user->name} registered as a rider (".($user->vehicle_model ?: 'Vehicle pending').($user->plate_number ? " · {$user->plate_number}" : '').'). Review and approve in People Directory.',
                    route('admin.users.index', ['role' => 'rider'], absolute: false),
                    'activity',
                ));
            });
        }

        Auth::login($user);

        $dashboard = $user->role === 'rider' ? 'rider.dashboard' : 'customer.dashboard';

        return redirect()->route($dashboard)->with(
            'success',
            $role === 'rider'
                ? 'Rider account created! Your KYC verification is pending admin approval before you can accept bookings.'
                : 'Welcome to RiderHub!'
        );
    }
}
