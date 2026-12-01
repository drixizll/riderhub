<?php

namespace App\Http\Controllers;

use App\Models\AdminActivityLog;
use App\Models\Booking;
use App\Models\User;
use App\Models\UserReport;
use App\Notifications\RiderHubNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserReportController extends Controller
{
    public function store(Request $request, Booking $booking): RedirectResponse
    {
        /** @var User $reporter */
        $reporter = $request->user();

        if (! in_array($reporter->id, [$booking->customer_id, $booking->rider_id], true)) {
            abort(403, 'You can only report participants on your own booking.');
        }

        $reportedUserId = $reporter->id === $booking->customer_id
            ? $booking->rider_id
            : $booking->customer_id;

        if (! $reportedUserId) {
            return back()->with('error', 'There is no assigned user to report on this booking yet.');
        }

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:100'],
            'details' => ['nullable', 'string', 'max:400'],
        ]);

        $alreadyReported = UserReport::query()
            ->where('booking_id', $booking->id)
            ->where('reporter_id', $reporter->id)
            ->exists();

        if ($alreadyReported) {
            return back()->with('error', 'You have already submitted a report for this booking. Our admin team is reviewing it.');
        }

        $report = UserReport::create([
            'booking_id' => $booking->id,
            'reporter_id' => $reporter->id,
            'reported_user_id' => $reportedUserId,
            'reason' => trim($validated['reason']),
            'details' => trim((string) ($validated['details'] ?? '')) ?: null,
            'status' => 'open',
        ]);

        /** @var User|null $reportedUser */
        $reportedUser = User::find($reportedUserId);
        $strikeCount = UserReport::query()
            ->where('reported_user_id', $reportedUserId)
            ->where('status', '!=', 'dismissed')
            ->count();

        $autoSuspended = false;
        if ($reportedUser && $strikeCount >= 3) {
            $update = ['is_suspended' => true];
            if ($reportedUser->role === 'rider') {
                $update['rider_status'] = 'suspended';
                $update['is_online'] = false;
            }
            $reportedUser->update($update);
            $autoSuspended = true;

            $reportedUser->notify(new RiderHubNotification(
                'Account Suspended (3 Strikes)',
                "Your RiderHub account has been automatically suspended after receiving {$strikeCount} user reports (latest: {$report->reason} on Booking #{$booking->id}). Contact RiderHub Support to appeal.",
                route('profile.edit', absolute: false),
                'security',
            ));
        } elseif ($reportedUser) {
            $reportedUser->notify(new RiderHubNotification(
                "Account Warning (Strike {$strikeCount}/3)",
                "A report was filed on Booking #{$booking->id} for \"{$report->reason}\". Reaching 3 reports will automatically suspend your RiderHub account.",
                route('profile.edit', absolute: false),
                'security',
            ));
        }

        $reportedName = $reportedUser?->name ?? 'User';
        $reportedRole = ucfirst((string) ($reportedUser?->role ?? 'user'));
        $adminMsg = "{$reporter->name} reported {$reportedRole} {$reportedName} on Booking #{$booking->id} for \"{$report->reason}\" (Strike {$strikeCount}/3"
            .($autoSuspended ? ' — AUTO-SUSPENDED' : '').').';

        User::where('role', 'admin')->each(function (User $admin) use ($adminMsg): void {
            $admin->notify(new RiderHubNotification(
                '🚩 User Report Filed',
                $adminMsg,
                route('admin.dashboard', absolute: false).'#reported-users',
                'security',
            ));
        });

        AdminActivityLog::record(
            null,
            $autoSuspended ? 'AUTO_SUSPEND_USER' : 'USER_REPORTED',
            $adminMsg,
            $request->ip(),
        );

        return back()->with(
            'success',
            $autoSuspended
                ? "Report submitted. {$reportedName} reached 3 strikes and has been automatically suspended."
                : "Report submitted against {$reportedName}. Our admin team has been notified."
        );
    }

    public function suspend(Request $request, UserReport $report): RedirectResponse
    {
        $reportedUser = $report->reportedUser;
        if ($reportedUser && $reportedUser->role !== 'admin') {
            $update = ['is_suspended' => true];
            if ($reportedUser->role === 'rider') {
                $update['rider_status'] = 'suspended';
                $update['is_online'] = false;
            }
            $reportedUser->update($update);

            $reportedUser->notify(new RiderHubNotification(
                'Account Suspended by Admin',
                "Your RiderHub account has been suspended by an administrator due to a verified report ({$report->reason} on Booking #{$report->booking_id}).",
                route('profile.edit', absolute: false),
                'security',
            ));
        }

        UserReport::where('reported_user_id', $report->reported_user_id)
            ->where('status', 'open')
            ->update(['status' => 'resolved']);

        AdminActivityLog::record(
            $request->user()->id,
            'SUSPEND_USER',
            "Suspended {$reportedUser?->name} ({$reportedUser?->role}) following Report #{$report->id} ({$report->reason}).",
            $request->ip(),
        );

        return redirect()->route('admin.dashboard')
            ->with('success', "{$reportedUser?->name} has been suspended and notified via email.");
    }

    public function dismiss(Request $request, UserReport $report): RedirectResponse
    {
        $report->update(['status' => 'dismissed']);

        AdminActivityLog::record(
            $request->user()->id,
            'DISMISS_REPORT',
            "Dismissed Report #{$report->id} against {$report->reportedUser?->name}.",
            $request->ip(),
        );

        return redirect()->route('admin.dashboard')
            ->with('success', "Report #{$report->id} has been dismissed.");
    }

    public function unsuspend(Request $request, User $user): RedirectResponse
    {
        $update = ['is_suspended' => false];
        if ($user->role === 'rider' && $user->rider_status === 'suspended') {
            $update['rider_status'] = 'verified';
        }
        $user->update($update);

        $user->notify(new RiderHubNotification(
            'Account Restored',
            'Your RiderHub account suspension has been lifted by an administrator. Please follow community guidelines on future trips.',
            route('dashboard', absolute: false),
            'security',
        ));

        AdminActivityLog::record(
            $request->user()->id,
            'UNSUSPEND_USER',
            "Lifted suspension for {$user->name} ({$user->role}).",
            $request->ip(),
        );

        return back()->with('success', "{$user->name}'s account has been restored.");
    }
}
