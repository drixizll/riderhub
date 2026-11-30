<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class RiderHubNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly string $title,
        public readonly string $message,
        public readonly string $url,
        public readonly string $category = 'activity',
    ) {}

    public function via(object $notifiable): array
    {
        if (! app()->runningUnitTests() && $this->shouldSendGmail($notifiable)) {
            $email = (string) ($notifiable->email ?? '');
            $name = (string) ($notifiable->name ?? 'RiderHub User');
            $title = $this->title;
            $body = $this->message;
            $actionUrl = Str::startsWith($this->url, ['http://', 'https://'])
                ? $this->url
                : url($this->url);

            try {
                $safeName = e($name);
                $safeTitle = e($title);
                $safeBody = e($body);
                $safeUrl = e($actionUrl);

                $html = <<<HTML
<!doctype html>
<html>
<body style="margin:0;padding:24px;background:#0f0a1e;font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;color:#1e293b;">
  <div style="max-width:540px;margin:0 auto;background:#ffffff;border-radius:18px;overflow:hidden;box-shadow:0 18px 45px rgba(0,0,0,.35);">
    <div style="background:linear-gradient(135deg,#4f46e5,#7c3aed,#1e1042);padding:24px 28px;color:#ffffff;">
      <p style="margin:0;font-size:11px;font-weight:800;letter-spacing:1.4px;text-transform:uppercase;color:#fde68a;">RiderHub · Misamis Oriental</p>
      <h1 style="margin:8px 0 0;font-size:20px;font-weight:800;color:#ffffff;">{$safeTitle}</h1>
    </div>
    <div style="padding:26px 28px;">
      <p style="margin:0 0 12px;font-size:14px;color:#334155;">Hi <strong>{$safeName}</strong>,</p>
      <p style="margin:0 0 22px;font-size:14px;line-height:1.65;color:#334155;">{$safeBody}</p>
      <a href="{$safeUrl}" style="display:inline-block;background:linear-gradient(135deg,#6366f1,#7c3aed);color:#ffffff;text-decoration:none;font-weight:700;font-size:13px;padding:12px 22px;border-radius:12px;">Open in RiderHub →</a>
      <p style="margin:24px 0 0;padding-top:16px;border-top:1px solid #e2e8f0;font-size:11px;color:#94a3b8;">
        Sent automatically by RiderHub Misamis Oriental (https://riderhub.online). Safe travels!
      </p>
    </div>
  </div>
</body>
</html>
HTML;

                Mail::html($html, static function ($mail) use ($email, $name, $title): void {
                    $mail->to($email, $name)->subject("RiderHub: {$title}");
                });
            } catch (\Throwable) {
                // Never block or break booking workflows if SMTP is temporarily slow/unreachable
            }
        }

        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'url' => $this->url,
            'category' => $this->category,
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $actionUrl = Str::startsWith($this->url, ['http://', 'https://'])
            ? $this->url
            : url($this->url);

        return (new MailMessage)
            ->subject("RiderHub: {$this->title}")
            ->greeting('Hi '.($notifiable->name ?? 'there').',')
            ->line($this->message)
            ->action('Open in RiderHub', $actionUrl)
            ->line('Thank you for riding with RiderHub Misamis Oriental!');
    }

    private function shouldSendGmail(object $notifiable): bool
    {
        $email = strtolower(trim((string) ($notifiable->email ?? '')));
        if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        // Skip dummy/test addresses
        if (Str::endsWith($email, ['.test', '.local', '@example.com', '@example.org', '@example.net'])) {
            return false;
        }

        // Send Gmail alerts for high-value trip & payment milestones (avoid spamming riders on every broadcast)
        $lowerTitle = strtolower($this->title);

        return Str::contains($lowerTitle, [
            'booking created',
            'booking confirmed',
            'matched',
            'accepted',
            'picked up',
            'completed',
            'delivered',
            'payment',
            'new rider',
            'cancelled',
            'assigned',
            'password',
            'security',
            'kyc',
            'verified',
            'suspended',
        ]);
    }
}
