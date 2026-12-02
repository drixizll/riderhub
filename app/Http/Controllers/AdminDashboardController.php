<?php

namespace App\Http\Controllers;

use App\Models\AdminActivityLog;
use App\Models\Booking;
use App\Models\User;
use App\Notifications\RiderHubNotification;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $days = collect(range(6, 0))->map(fn (int $offset) => now()->subDays($offset)->startOfDay());
        $recentWeekBookings = Booking::query()
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->get(['created_at', 'status', 'fare', 'type']);

        $dailyChart = [
            'labels' => $days->map(fn ($day) => $day->format('M j'))->values()->all(),
            'bookings' => $days->map(fn ($day) => $recentWeekBookings->filter(
                fn ($b) => $b->created_at->isSameDay($day)
            )->count())->values()->all(),
            'revenue' => $days->map(fn ($day) => round((float) $recentWeekBookings->filter(
                fn ($b) => $b->created_at->isSameDay($day) && $b->status === 'completed'
            )->sum('fare'), 2))->values()->all(),
        ];

        $statusCounts = Booking::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusChart = [
            'labels' => ['Pending', 'Accepted', 'Picked up', 'Completed', 'Cancelled'],
            'keys' => ['pending', 'accepted', 'picked_up', 'completed', 'cancelled'],
            'counts' => [
                (int) ($statusCounts['pending'] ?? 0),
                (int) ($statusCounts['accepted'] ?? 0),
                (int) ($statusCounts['picked_up'] ?? 0),
                (int) ($statusCounts['completed'] ?? 0),
                (int) ($statusCounts['cancelled'] ?? 0),
            ],
        ];

        $topRiders = User::where('role', 'rider')
            ->withCount(['riderBookings as completed_trips_count' => fn ($q) => $q->where('status', 'completed')])
            ->withSum(['riderBookings as completed_fare_sum' => fn ($q) => $q->where('status', 'completed')], 'fare')
            ->withAvg('ratingsReceived as rating_avg', 'score')
            ->orderByDesc('completed_trips_count')
            ->limit(5)
            ->get();

        $availableRiders = User::where('role', 'rider')
            ->where('is_online', true)
            ->where('rider_status', 'verified')
            ->whereDoesntHave('riderBookings', fn ($q) => $q->whereIn('status', ['accepted', 'picked_up']))
            ->orderBy('name')
            ->get(['id', 'name', 'phone', 'vehicle_model', 'plate_number']);

        return view('admin.dashboard', [
            'totalBookings' => Booking::count(),
            'activeBookings' => Booking::whereIn('status', ['accepted', 'picked_up'])->count(),
            'pendingBookings' => Booking::where('status', 'pending')
                ->where(function ($query): void {
                    $query->where('payment_method', 'cash')
                        ->orWhereHas('payment', fn ($paymentQuery) => $paymentQuery->where('status', 'paid'));
                })
                ->count(),
            'completedBookings' => Booking::where('status', 'completed')->count(),
            'totalCustomers' => User::where('role', 'customer')->count(),
            'totalRiders' => User::where('role', 'rider')->count(),
            'completedRevenue' => Booking::where('status', 'completed')->sum('fare'),
            'recentBookings' => Booking::with(['customer', 'rider', 'payment'])->latest()->limit(8)->get(),
            'dailyChart' => $dailyChart,
            'statusChart' => $statusChart,
            'topRiders' => $topRiders,
            'availableRiders' => $availableRiders,
            'recentActivityLogs' => \Illuminate\Support\Facades\Schema::hasTable('admin_activity_logs')
                ? AdminActivityLog::with('admin:id,name')->latest()->limit(8)->get()
                : collect(),
            'openReports' => \Illuminate\Support\Facades\Schema::hasTable('user_reports')
                ? \App\Models\UserReport::with(['reporter:id,name,role', 'reportedUser:id,name,role,is_suspended'])
                    ->where('status', 'open')
                    ->latest()
                    ->limit(12)
                    ->get()
                : collect(),
            'suspendedUsers' => \Illuminate\Support\Facades\Schema::hasColumn('users', 'is_suspended')
                ? User::where('is_suspended', true)->orderBy('name')->get(['id', 'name', 'email', 'role'])
                : collect(),
        ]);
    }

    public function liveFleet(): \Illuminate\Http\JsonResponse
    {
        $trips = Booking::query()
            ->with(['customer:id,name', 'rider:id,name,plate_number,vehicle_model'])
            ->whereIn('status', ['accepted', 'picked_up', 'pending'])
            ->where(function ($q): void {
                $q->whereIn('status', ['accepted', 'picked_up'])
                    ->orWhere(fn ($p) => $p->where('status', 'pending')->where(fn ($pay) => $pay->where('payment_method', 'cash')->orWhereHas('payment', fn ($pm) => $pm->where('status', 'paid'))));
            })
            ->latest('id')
            ->limit(25)
            ->get()
            ->map(function (Booking $b): array {
                $loc = $b->latestLocation();

                return [
                    'id' => $b->id,
                    'type' => ucfirst($b->type),
                    'status' => $b->status,
                    'fare' => '₱'.number_format((float) $b->fare, 2),
                    'customer' => $b->customer?->name ?? 'Customer',
                    'rider' => $b->rider?->name,
                    'plate' => $b->rider?->plate_number,
                    'pickup_address' => $b->pickup_address,
                    'dropoff_address' => $b->dropoff_address,
                    'pickup_lat' => (float) $b->pickup_lat,
                    'pickup_lng' => (float) $b->pickup_lng,
                    'dropoff_lat' => (float) $b->dropoff_lat,
                    'dropoff_lng' => (float) $b->dropoff_lng,
                    'rider_lat' => $loc ? (float) $loc->lat : null,
                    'rider_lng' => $loc ? (float) $loc->lng : null,
                ];
            });

        return response()->json([
            'trips' => $trips,
            'online_riders' => User::where('role', 'rider')->where('is_online', true)->count(),
            'timestamp_pht' => now()->timezone('Asia/Manila')->format('g:i:s A'),
        ]);
    }

    public function resetTestData(): \Illuminate\Http\RedirectResponse
    {
        $tables = [
            'booking_messages',
            'booking_ratings',
            'rider_locations',
            'payments',
            'bookings',
            'notifications',
        ];

        $driver = \Illuminate\Support\Facades\DB::getDriverName();
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();

        try {
            foreach ($tables as $table) {
                if (! \Illuminate\Support\Facades\Schema::hasTable($table)) {
                    continue;
                }

                if ($driver === 'sqlite') {
                    \Illuminate\Support\Facades\DB::table($table)->delete();
                    try {
                        \Illuminate\Support\Facades\DB::statement('DELETE FROM sqlite_sequence WHERE name = ?', [$table]);
                    } catch (\Throwable) {
                        // sqlite_sequence may not exist if table had no autoincrement rows yet
                    }
                } else {
                    \Illuminate\Support\Facades\DB::table($table)->truncate();
                }
            }
        } finally {
            \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();
        }

        AdminActivityLog::record(
            \Illuminate\Support\Facades\Auth::id(),
            'RESET_TEST_DATA',
            'Cleared all test bookings, payments, chats, ratings, and notifications back to #1.',
            request()->ip(),
        );

        return redirect()->route('admin.dashboard')
            ->with('success', 'All test bookings, payments, chats, and notifications cleared! Next booking starts fresh at #1.');
    }

    public function assignRider(Request $request, Booking $booking): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'rider_id' => ['required', 'exists:users,id'],
        ]);

        $assigned = false;
        $riderName = '';

        \Illuminate\Support\Facades\DB::transaction(function () use ($booking, $validated, &$assigned, &$riderName): void {
            $lockedBooking = Booking::query()->lockForUpdate()->findOrFail($booking->id);
            $lockedRider = User::query()->where('role', 'rider')->lockForUpdate()->findOrFail($validated['rider_id']);

            if ($lockedBooking->status !== 'pending' || $lockedBooking->rider_id !== null || $lockedRider->hasActiveBooking()) {
                return;
            }

            $lockedBooking->update([
                'rider_id' => $lockedRider->id,
                'status' => 'accepted',
            ]);
            $assigned = true;
            $riderName = $lockedRider->name;
        });

        if (! $assigned) {
            return back()->with('error', 'Could not assign rider — the booking was already taken or the rider is currently on an active trip.');
        }

        $booking->refresh()->load(['customer', 'rider']);

        $booking->customer?->notify(new RiderHubNotification(
            'Rider dispatched',
            "{$riderName} has been assigned to your booking and is preparing for pickup.",
            route('customer.bookings.show', $booking, absolute: false),
            'booking',
        ));

        $booking->rider?->notify(new RiderHubNotification(
            'New trip dispatched',
            "Admin assigned Booking #{$booking->id} ({$booking->pickup_address} → {$booking->dropoff_address}) to you.",
            route('rider.dashboard', absolute: false),
            'booking',
        ));

        AdminActivityLog::record(
            $request->user()->id,
            'DISPATCH_RIDER',
            "Dispatched Booking #{$booking->id} to {$riderName}.",
            $request->ip(),
        );

        return back()->with('success', "Booking #{$booking->id} has been dispatched to {$riderName}.");
    }

    public function bookings(Request $request): View
    {
        $validated = $request->validate([
            'status' => ['nullable', 'in:pending,accepted,picked_up,completed,cancelled'],
            'type' => ['nullable', 'in:ride,delivery'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $bookings = Booking::with(['customer', 'rider', 'payment'])
            ->when($validated['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($validated['type'] ?? null, fn ($query, $type) => $query->where('type', $type))
            ->when($validated['search'] ?? null, function ($query, $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('pickup_address', 'like', "%{$search}%")
                        ->orWhere('dropoff_address', 'like', "%{$search}%")
                        ->orWhereHas('customer', fn ($customerQuery) => $customerQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function users(Request $request): View
    {
        $validated = $request->validate([
            'role' => ['nullable', 'in:customer,rider,admin'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $users = User::query()
            ->when($validated['role'] ?? null, fn ($query, $role) => $query->where('role', $role))
            ->when($validated['search'] ?? null, function ($query, $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function updateUser(Request $request, User $user): \Illuminate\Http\RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return redirect()->route('admin.users.index')
                ->with('error', 'You cannot edit your own administrator account from the directory.');
        }

        if ($request->filled('email')) {
            $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', \Illuminate\Validation\Rule::unique(User::class)->ignore($user->id)],
            'phone' => ['nullable', 'string', 'regex:/^\+?[0-9]{10,13}$/'],
            'role' => ['required', 'in:customer,rider,admin'],
            'rider_status' => ['nullable', 'in:verified,pending,suspended'],
            'vehicle_model' => ['nullable', 'string', 'max:80'],
            'plate_number' => ['nullable', 'string', 'max:30'],
        ]);

        if (! isset($validated['rider_status']) || $validated['rider_status'] === null) {
            unset($validated['rider_status']);
        }

        $previousRiderStatus = $user->rider_status;
        $user->update($validated);

        if ($user->role === 'rider' && isset($validated['rider_status']) && $validated['rider_status'] !== $previousRiderStatus) {
            if ($validated['rider_status'] === 'verified') {
                $user->notify(new \App\Notifications\RiderHubNotification(
                    'Rider KYC Verified',
                    'Congratulations! Your RiderHub partner account and license have been verified by an admin. You can now switch to Online mode and accept bookings.',
                    route('rider.dashboard', absolute: false),
                    'security',
                ));
            } elseif ($validated['rider_status'] === 'suspended') {
                $user->notify(new \App\Notifications\RiderHubNotification(
                    'Rider Account Suspended',
                    'Your RiderHub partner account has been temporarily suspended by an administrator. Please contact RiderHub support for assistance.',
                    route('profile.edit', absolute: false),
                    'security',
                ));
            }
        }

        AdminActivityLog::record(
            $request->user()->id,
            'UPDATE_ACCOUNT',
            "Updated {$user->name} ({$user->role}".($user->role === 'rider' ? ", KYC: {$user->rider_status}" : '').').',
            $request->ip(),
        );

        return redirect()->route('admin.users.index')
            ->with('success', "Account for {$user->name} has been updated.");
    }

    public function destroyUser(Request $request, User $user): \Illuminate\Http\RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return redirect()->route('admin.users.index')
                ->with('error', 'You cannot delete your own administrator account here.');
        }

        $hasActiveBooking = Booking::query()
            ->where(fn ($q) => $q->where('customer_id', $user->id)->orWhere('rider_id', $user->id))
            ->whereIn('status', ['accepted', 'picked_up'])
            ->exists();

        if ($hasActiveBooking) {
            return redirect()->route('admin.users.index')
                ->with('error', "Cannot delete {$user->name} while they have an active trip.");
        }

        $name = $user->name;
        if ($user->profile_photo_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->profile_photo_path)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($user->profile_photo_path);
        }
        $user->notifications()->delete();
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "Account for {$name} has been deleted.");
    }

    public function saveGoogleOAuth(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'google_client_id' => ['required', 'string', 'max:255'],
            'google_client_secret' => ['required', 'string', 'max:255'],
        ]);

        if (! \Illuminate\Support\Facades\Schema::hasTable('platform_settings')) {
            \Illuminate\Support\Facades\Schema::create('platform_settings', function (\Illuminate\Database\Schema\Blueprint $table): void {
                $table->string('key', 80)->primary();
                $table->text('value')->nullable();
                $table->timestamps();
            });
        }

        $now = now();
        \Illuminate\Support\Facades\DB::table('platform_settings')->updateOrInsert(
            ['key' => 'google_client_id'],
            ['value' => \Illuminate\Support\Facades\Crypt::encryptString(trim($validated['google_client_id'])), 'updated_at' => $now, 'created_at' => $now],
        );
        \Illuminate\Support\Facades\DB::table('platform_settings')->updateOrInsert(
            ['key' => 'google_client_secret'],
            ['value' => \Illuminate\Support\Facades\Crypt::encryptString(trim($validated['google_client_secret'])), 'updated_at' => $now, 'created_at' => $now],
        );

        AdminActivityLog::record(
            $request->user()->id,
            'UPDATE_OAUTH',
            'Updated encrypted Google OAuth 2.0 Sign-In credentials.',
            $request->ip(),
        );

        return redirect()->route('admin.dashboard')
            ->with('success', 'Google Sign-In credentials saved & encrypted! Continue with Google is now live.');
    }

    public function savePayMongoSettings(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'paymongo_secret_key' => ['required', 'string', 'max:255', 'regex:/^sk_(test|live)_[A-Za-z0-9]+$/'],
            'paymongo_webhook_secret' => ['nullable', 'string', 'max:255'],
        ], [
            'paymongo_secret_key.regex' => 'PayMongo Secret Key must start with sk_test_ (Sandbox) or sk_live_ (Live GCash/QR Ph).',
        ]);

        if (! \Illuminate\Support\Facades\Schema::hasTable('platform_settings')) {
            \Illuminate\Support\Facades\Schema::create('platform_settings', function (\Illuminate\Database\Schema\Blueprint $table): void {
                $table->string('key', 80)->primary();
                $table->text('value')->nullable();
                $table->timestamps();
            });
        }

        $now = now();
        $secretKey = trim($validated['paymongo_secret_key']);
        $modeLabel = str_starts_with($secretKey, 'sk_live_') ? 'LIVE MODE (Real GCash / GoTyme QR Ph)' : 'TEST MODE (Sandbox)';

        // Live-verify the PayMongo Secret Key before saving so expired/revoked keys are caught immediately
        if (! app()->runningUnitTests()) {
            try {
                $probe = \Illuminate\Support\Facades\Http::withBasicAuth($secretKey, '')
                    ->acceptJson()
                    ->timeout(8)
                    ->get('https://api.paymongo.com/v1/webhooks');

                if ($probe->status() === 401) {
                    return redirect()->route('admin.dashboard')
                        ->with('error', 'That PayMongo Secret Key was rejected (401 Invalid/Revoked). Click "Regenerate" in PayMongo Dashboard → Developers and paste the fresh key.');
                }
            } catch (\Throwable) {
                // Allow saving if PayMongo is momentarily unreachable
            }
        }

        \Illuminate\Support\Facades\DB::table('platform_settings')->updateOrInsert(
            ['key' => 'paymongo_secret_key'],
            ['value' => \Illuminate\Support\Facades\Crypt::encryptString($secretKey), 'updated_at' => $now, 'created_at' => $now],
        );

        if (filled($validated['paymongo_webhook_secret'] ?? null)) {
            \Illuminate\Support\Facades\DB::table('platform_settings')->updateOrInsert(
                ['key' => 'paymongo_webhook_secret'],
                ['value' => \Illuminate\Support\Facades\Crypt::encryptString(trim((string) $validated['paymongo_webhook_secret'])), 'updated_at' => $now, 'created_at' => $now],
            );
        }

        AdminActivityLog::record(
            $request->user()->id,
            'UPDATE_PAYMONGO',
            "Updated encrypted PayMongo gateway credentials ({$modeLabel}).",
            $request->ip(),
        );

        return redirect()->route('admin.dashboard')
            ->with('success', "PayMongo credentials saved & encrypted ({$modeLabel})! GCash, GoTyme (QR Ph / InstaPay), Maya & Card checkout are active.");
    }

    public function database(Request $request): View
    {
        $allowedTables = [
            'users',
            'bookings',
            'payments',
            'booking_messages',
            'rider_locations',
            'booking_ratings',
            'notifications',
            'user_reports',
            'admin_activity_logs',
            'platform_settings',
        ];

        $tables = [];
        $totalRecords = 0;
        foreach ($allowedTables as $tbl) {
            if (\Illuminate\Support\Facades\Schema::hasTable($tbl)) {
                $count = (int) \Illuminate\Support\Facades\DB::table($tbl)->count();
                $tables[$tbl] = $count;
                $totalRecords += $count;
            }
        }

        $requested = (string) $request->query('table', 'bookings');
        $activeTable = array_key_exists($requested, $tables)
            ? $requested
            : (array_key_first($tables) ?? 'users');

        $columns = \Illuminate\Support\Facades\Schema::hasTable($activeTable)
            ? \Illuminate\Support\Facades\Schema::getColumnListing($activeTable)
            : [];

        $maskedColumns = ['password', 'remember_token', 'api_token'];
        $rows = [];

        if ($activeTable !== '' && \Illuminate\Support\Facades\Schema::hasTable($activeTable)) {
            $orderCol = in_array('id', $columns, true)
                ? 'id'
                : (in_array('created_at', $columns, true) ? 'created_at' : ($columns[0] ?? null));

            $query = \Illuminate\Support\Facades\DB::table($activeTable);
            if ($orderCol) {
                $query->orderByDesc($orderCol);
            }

            $rows = $query->limit(50)->get()->map(function (object $row) use ($activeTable, $maskedColumns): array {
                $arr = (array) $row;
                foreach ($maskedColumns as $secretCol) {
                    if (array_key_exists($secretCol, $arr) && $arr[$secretCol] !== null && $arr[$secretCol] !== '') {
                        $arr[$secretCol] = '•••••••• (hashed/masked)';
                    }
                }
                if ($activeTable === 'platform_settings' && array_key_exists('value', $arr) && $arr['value'] !== null) {
                    $arr['value'] = '🔒 Encrypted (AES-256-CBC)';
                }

                return $arr;
            })->all();
        }

        $connection = \Illuminate\Support\Facades\DB::connection();

        return view('admin.database', [
            'tables' => $tables,
            'activeTable' => $activeTable,
            'columns' => $columns,
            'rows' => $rows,
            'totalRecords' => $totalRecords,
            'driver' => $connection->getDriverName(),
            'databaseName' => basename((string) $connection->getDatabaseName()),
        ]);
    }
}
