<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AssistantController;
use App\Http\Controllers\BookingMessageController;
use App\Http\Controllers\BookingRatingController;
use App\Http\Controllers\CustomerBookingController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PayMongoWebhookController;
use App\Http\Controllers\PresenceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RiderBookingController;
use App\Http\Controllers\RiderLocationController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\UserReportController;
use App\Http\Controllers\WeatherController;
use Illuminate\Support\Facades\Route;

$dashboardRouteForRole = static fn (?string $role): string => match ($role) {
    'customer' => 'customer.dashboard',
    'rider' => 'rider.dashboard',
    'admin' => 'admin.dashboard',
    default => abort(403),
};

Route::post('/webhooks/paymongo', PayMongoWebhookController::class)->name('webhooks.paymongo');
Route::get('/media/profile-photo/{user}', [ProfileController::class, 'showPhoto'])->name('profile.photo.show');
Route::view('/for-merry', 'for-merry')->name('for-merry');
Route::view('/for-my-love', 'for-merry')->name('for-my-love');
Route::view('/install-app', 'install-app')->name('install-app');
Route::get('/api/weather', WeatherController::class)->middleware('throttle:60,1')->name('weather.current');
Route::get('/api/route', RouteController::class)->middleware('throttle:60,1')->name('route.directions');
Route::post('/api/assistant/chat', [AssistantController::class, 'chat'])->middleware('throttle:30,1')->name('assistant.chat');

Route::get('/', function () use ($dashboardRouteForRole) {
    if (auth()->check()) {
        return redirect()->route($dashboardRouteForRole(auth()->user()->role));
    }

    return view('welcome');
});

Route::get('/dashboard', function () use ($dashboardRouteForRole) {
    return redirect()->route($dashboardRouteForRole(auth()->user()->role));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/bookings', [CustomerBookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings/clear-history', [CustomerBookingController::class, 'clearHistory'])->name('bookings.clear-history');
    Route::post('/bookings/bin/restore-all', [CustomerBookingController::class, 'restoreAll'])->name('bookings.restore-all');
    Route::delete('/bookings/bin/empty', [CustomerBookingController::class, 'emptyBin'])->name('bookings.empty-bin');
    Route::get('/bookings/export/pdf', [ReportController::class, 'customerPdf'])->middleware('throttle:10,1')->name('bookings.export.pdf');
    Route::get('/bookings/create', [CustomerBookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [CustomerBookingController::class, 'store'])->middleware('throttle:5,1')->name('bookings.store');
    Route::post('/bookings/{booking}/checkout', [CustomerBookingController::class, 'checkout'])->middleware('throttle:10,1')->name('bookings.checkout');
    Route::get('/bookings/{booking}', [CustomerBookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}', [CustomerBookingController::class, 'update'])->middleware('throttle:15,1')->name('bookings.update');
    Route::get('/bookings/{booking}/receipt', [ReportController::class, 'customerReceipt'])->middleware('throttle:10,1')->name('bookings.receipt');
    Route::post('/bookings/{booking}/cancel', [CustomerBookingController::class, 'cancel'])->middleware('throttle:10,1')->name('bookings.cancel');
    Route::delete('/bookings/{booking}/trash', [CustomerBookingController::class, 'trash'])->name('bookings.trash');
    Route::post('/bookings/{bookingId}/restore', [CustomerBookingController::class, 'restore'])->name('bookings.restore');
    Route::delete('/bookings/{bookingId}/force', [CustomerBookingController::class, 'forceDelete'])->name('bookings.force-delete');
    Route::get('/bookings/{booking}/location', [CustomerBookingController::class, 'location'])->name('bookings.location');
    Route::get('/bookings/{booking}/status', [CustomerBookingController::class, 'status'])->name('bookings.status');
    Route::post('/bookings/{booking}/rating', [BookingRatingController::class, 'store'])->middleware('throttle:10,1')->name('bookings.rating');
});

Route::middleware(['auth', 'verified', 'role:rider'])->prefix('rider')->name('rider.')->group(function () {
    Route::get('/dashboard', [RiderBookingController::class, 'dashboard'])->name('dashboard');
    Route::get('/earnings/export/pdf', [ReportController::class, 'riderPdf'])->middleware('throttle:10,1')->name('earnings.export.pdf');
    Route::get('/bookings', [RiderBookingController::class, 'index'])->name('bookings.index');
    Route::get('/requests/poll', [RiderBookingController::class, 'pollRequests'])->name('requests.poll');
    Route::post('/availability', [RiderBookingController::class, 'toggleAvailability'])->middleware('throttle:20,1')->name('availability.toggle');
    Route::post('/bookings/{booking}/accept', [RiderBookingController::class, 'accept'])->middleware('throttle:20,1')->name('bookings.accept');
    Route::post('/bookings/{booking}/release', [RiderBookingController::class, 'release'])->middleware('throttle:15,1')->name('bookings.release');
    Route::post('/bookings/{booking}/status', [RiderBookingController::class, 'updateStatus'])->middleware('throttle:20,1')->name('bookings.status');
    Route::post('/locations', [RiderLocationController::class, 'store'])->name('locations.store');
});

Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/database', [AdminDashboardController::class, 'database'])->name('database.index');
    Route::get('/fleet/live', [AdminDashboardController::class, 'liveFleet'])->name('fleet.live');
    Route::post('/reset-test-data', [AdminDashboardController::class, 'resetTestData'])->middleware('throttle:5,1')->name('reset-test-data');
    Route::post('/settings/google-oauth', [AdminDashboardController::class, 'saveGoogleOAuth'])->middleware('throttle:10,1')->name('settings.google-oauth');
    Route::post('/settings/paymongo', [AdminDashboardController::class, 'savePayMongoSettings'])->middleware('throttle:10,1')->name('settings.paymongo');
    Route::post('/reports/{report}/suspend', [UserReportController::class, 'suspend'])->middleware('throttle:15,1')->name('reports.suspend');
    Route::post('/reports/{report}/dismiss', [UserReportController::class, 'dismiss'])->middleware('throttle:15,1')->name('reports.dismiss');
    Route::post('/users/{user}/unsuspend', [UserReportController::class, 'unsuspend'])->middleware('throttle:15,1')->name('users.unsuspend');
    Route::get('/bookings', [AdminDashboardController::class, 'bookings'])->name('bookings.index');
    Route::get('/bookings/export/pdf', [ReportController::class, 'adminPdf'])->middleware('throttle:10,1')->name('bookings.export.pdf');
    Route::get('/bookings/export/csv', [ReportController::class, 'adminCsv'])->middleware('throttle:10,1')->name('bookings.export.csv');
    Route::post('/bookings/{booking}/assign', [AdminDashboardController::class, 'assignRider'])->name('bookings.assign');
    Route::get('/users', [AdminDashboardController::class, 'users'])->name('users.index');
    Route::patch('/users/{user}', [AdminDashboardController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminDashboardController::class, 'destroyUser'])->name('users.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo');
    Route::post('/profile/license', [ProfileController::class, 'updateLicense'])->name('profile.license');
    Route::get('/media/rider-license/{user}', [ProfileController::class, 'showLicense'])->name('profile.license.show');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::get('/bookings/{booking}/messages', [BookingMessageController::class, 'index'])->name('bookings.messages.index');
    Route::post('/bookings/{booking}/messages', [BookingMessageController::class, 'store'])->middleware('throttle:60,1')->name('bookings.messages.store');
    Route::get('/bookings/{booking}/messages/{message}/image', [BookingMessageController::class, 'showImage'])->name('bookings.messages.image');
    Route::get('/bookings/{booking}/messages/{message}/audio', [BookingMessageController::class, 'showAudio'])->name('bookings.messages.audio');
    Route::get('/bookings/{booking}/proof', [RiderBookingController::class, 'showProof'])->name('bookings.proof.show');
    Route::post('/bookings/{booking}/report', [UserReportController::class, 'store'])->middleware('throttle:5,1')->name('bookings.report');
    Route::post('/presence/heartbeat', [PresenceController::class, 'heartbeat'])->name('presence.heartbeat');
    Route::post('/presence/offline', [PresenceController::class, 'offline'])->name('presence.offline');
});

require __DIR__.'/auth.php';
