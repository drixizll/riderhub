<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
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
      <p style="margin:0 0 22px;font-size:14px;line-height:1.65;color:#334155;">
        Welcome to <strong>RiderHub</strong>! Tap the button below to verify your Gmail address and activate your account for rides, deliveries, live GPS tracking, and AI booking across Misamis Oriental.
      </p>
      <a href="{$safeUrl}" style="display:inline-block;background:linear-gradient(135deg,#7c3aed,#d946ef,#f59e0b);color:#ffffff;text-decoration:none;font-weight:800;font-size:14px;padding:13px 26px;border-radius:12px;">✓ Verify My Gmail Now →</a>
      <p style="margin:20px 0 0;font-size:12px;line-height:1.5;color:#64748b;">
        This verification link expires in 60 minutes. If you did not create a RiderHub account, you can safely ignore this email.
      </p>
      <p style="margin:18px 0 0;padding-top:14px;border-top:1px solid #e2e8f0;font-size:11px;color:#94a3b8;">
        Sent automatically by RiderHub Misamis Oriental (https://riderhub.online).
      </p>
    </div>
  </div>
</body>
</html>
HTML;

            Mail::html($html, function ($mail): void {
                $mail->to($this->email, $this->name)->subject('RiderHub: Verify Your Gmail Address');
            });
        } catch (\Throwable) {
            // Never block signup if SMTP is temporarily slow or unreachable
        }
    }
}
