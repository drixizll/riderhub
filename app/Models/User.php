<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'gender',
        'municipality',
        'profile_photo_path',
        'is_online',
        'rider_status',
        'vehicle_model',
        'plate_number',
        'license_photo_path',
        'last_seen_at',
        'is_suspended',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'api_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_online' => 'boolean',
            'is_suspended' => 'boolean',
            'last_seen_at' => 'datetime',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCurrentlyOnline(): bool
    {
        return $this->last_seen_at !== null
            && $this->last_seen_at->greaterThanOrEqualTo(now()->subSeconds(35));
    }

    public function presenceLabel(): string
    {
        if ($this->isCurrentlyOnline()) {
            return 'Active now';
        }

        return $this->last_seen_at
            ? 'Offline '.$this->last_seen_at->diffForHumans()
            : 'Offline';
    }

    public function hasActiveBooking(): bool
    {
        return $this->riderBookings()->whereIn('status', ['accepted', 'picked_up'])->exists();
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'customer_id');
    }

    public function riderBookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'rider_id');
    }

    public function ratingsReceived(): HasMany
    {
        return $this->hasMany(BookingRating::class, 'rider_id');
    }

    public function ratingsGiven(): HasMany
    {
        return $this->hasMany(BookingRating::class, 'customer_id');
    }

    public function sendEmailVerificationNotification(): void
    {
        if (app()->runningUnitTests()) {
            parent::sendEmailVerificationNotification();

            return;
        }

        // Prevent duplicate double-sends within 5 seconds
        if (! Cache::add('email_verify_sent_lock:'.$this->getKey(), true, now()->addSeconds(5))) {
            return;
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        Cache::put('email_verify_otp:'.$this->getKey(), Hash::make($code), now()->addMinutes(30));

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes(Config::get('auth.verification.expire', 60)),
            [
                'id' => $this->getKey(),
                'hash' => sha1($this->getEmailForVerification()),
            ]
        );

        try {
            $safeName = e($this->name ?: 'RiderHub User');
            $safeUrl = e($verificationUrl);
            $safeCode = e($code);
            $html = <<<HTML
<!doctype html>
<html>
<body style="margin:0;padding:24px;background:#0f0a1e;font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;color:#1e293b;">
  <div style="max-width:540px;margin:0 auto;background:#ffffff;border-radius:18px;overflow:hidden;box-shadow:0 18px 45px rgba(0,0,0,.35);">
    <div style="background:linear-gradient(135deg,#1c1038,#4f46e5,#7c3aed);padding:26px 28px;color:#ffffff;">
      <p style="margin:0;font-size:11px;font-weight:800;letter-spacing:1.4px;text-transform:uppercase;color:#fde68a;">RiderHub · Misamis Oriental</p>
      <h1 style="margin:8px 0 0;font-size:21px;font-weight:800;color:#ffffff;">Verify your Gmail address</h1>
    </div>
    <div style="padding:26px 28px;">
      <p style="margin:0 0 12px;font-size:14px;color:#334155;">Hi <strong>{$safeName}</strong>,</p>
      <p style="margin:0 0 16px;font-size:14px;line-height:1.65;color:#334155;">
        Welcome to <strong>RiderHub</strong>! Enter this <strong>6-digit verification code</strong> on the Verify Gmail page, or tap the button below to activate your account instantly:
      </p>
      <div style="margin:0 0 20px;padding:16px;border-radius:14px;background:#f5f3ff;border:2px dashed #7c3aed;text-align:center;">
        <p style="margin:0 0 4px;font-size:11px;font-weight:800;letter-spacing:1.2px;text-transform:uppercase;color:#6d28d9;">Your 6-Digit Verification Code</p>
        <p style="margin:0;font-family:monospace;font-size:32px;font-weight:900;letter-spacing:8px;color:#1e1b4b;">{$safeCode}</p>
      </div>
      <div style="text-align:center;">
        <a href="{$safeUrl}" style="display:inline-block;background:linear-gradient(135deg,#7c3aed,#d946ef,#f59e0b);color:#ffffff;text-decoration:none;font-weight:800;font-size:14px;padding:13px 26px;border-radius:12px;">✓ Verify My Gmail Now →</a>
      </div>
      <p style="margin:20px 0 0;font-size:12px;line-height:1.5;color:#64748b;">
        This code expires in 30 minutes (link expires in 60 minutes). If you did not create a RiderHub account, you can safely ignore this email.
      </p>
      <p style="margin:18px 0 0;padding-top:14px;border-top:1px solid #e2e8f0;font-size:11px;color:#94a3b8;">
        Sent automatically by RiderHub Misamis Oriental (https://riderhub.online).
      </p>
    </div>
  </div>
</body>
</html>
HTML;

            Mail::html($html, function ($mail) use ($code): void {
                $mail->to($this->email, $this->name)->subject("RiderHub Verification Code: {$code}");
            });
        } catch (\Throwable $e) {
            Log::warning('RiderHub Gmail verification email failed.', [
                'user_id' => $this->getKey(),
                'email' => $this->email,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
