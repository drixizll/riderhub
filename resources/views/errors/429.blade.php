<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>429 — Slow Down · RiderHub</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('icons/riderhub.svg') }}?v=3">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{min-height:100dvh;display:flex;align-items:center;justify-content:center;padding:24px;font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:radial-gradient(circle at top,#24104f,#0a0616 65%);color:#f8fafc}
        .card{max-width:460px;width:100%;text-align:center;border-radius:28px;border:1px solid rgba(167,139,250,.28);background:rgba(17,10,36,.9);padding:40px 28px;box-shadow:0 30px 80px rgba(0,0,0,.55);backdrop-filter:blur(16px)}
        .badge{display:inline-flex;align-items:center;gap:6px;padding:6px 14px;border-radius:9999px;background:rgba(251,191,36,.12);border:1px solid rgba(251,191,36,.35);color:#fcd34d;font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}
        .icon{margin:18px auto 0;width:64px;height:64px;border-radius:20px;display:flex;align-items:center;justify-content:center;font-size:32px;background:linear-gradient(135deg,rgba(124,58,237,.35),rgba(245,158,11,.25));border:1px solid rgba(255,255,255,.15)}
        h1{margin-top:16px;font-size:24px;font-weight:900;background:linear-gradient(135deg,#fff,#e9d5ff,#fde68a);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
        p{margin-top:10px;font-size:14px;line-height:1.65;color:#cbd5e1}
        .timer{margin-top:18px;display:inline-flex;align-items:center;gap:8px;padding:8px 16px;border-radius:12px;background:rgba(255,255,255,.06);border:1px solid rgba(167,139,250,.25);font-size:13px;font-weight:700;color:#e2e8f0}
        .timer strong{color:#fbbf24;font-variant-numeric:tabular-nums}
        .actions{margin-top:24px;display:flex;flex-wrap:wrap;justify-content:center;gap:10px}
        .btn-primary{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:12px 22px;border-radius:14px;background:linear-gradient(135deg,#7c3aed,#c026d3);color:#fff;font-weight:800;font-size:13px;text-decoration:none;border:0;cursor:pointer;box-shadow:0 12px 30px rgba(124,58,237,.4);transition:filter .15s}
        .btn-secondary{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:12px 20px;border-radius:14px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.16);color:#f1f5f9;font-weight:700;font-size:13px;text-decoration:none;cursor:pointer;transition:background .15s}
        .btn-primary:hover{filter:brightness(1.1)}
        .btn-secondary:hover{background:rgba(255,255,255,.14)}
    </style>
</head>
<body>
    @php
        $retryAfter = (int) ($exception->getHeaders()['Retry-After'] ?? 45);
        $retryAfter = max(5, min(120, $retryAfter));
    @endphp
    <main class="card">
        <span class="badge">🛡️ Anti-Spam Rate Limit</span>
        <div class="icon" aria-hidden="true">⏱️</div>
        <h1>Whoa, slow down!</h1>
        <p>You’ve sent too many requests in a short time. To keep RiderHub fast, fair, and spam-free for everyone, please take a quick breather before trying again.</p>
        <div class="timer" id="cooldown-box">
            <span>Please wait</span>
            <strong id="cooldown-sec">{{ $retryAfter }}s</strong>
        </div>
        <div class="actions">
            <button type="button" onclick="window.history.length > 1 ? window.history.back() : window.location.href='{{ url('/') }}'" class="btn-secondary">← Go Back</button>
            <a href="{{ url('/') }}" class="btn-primary">Return to Dashboard</a>
        </div>
    </main>
    <script>
        (function () {
            let left = {{ $retryAfter }};
            const secEl = document.getElementById('cooldown-sec');
            const boxEl = document.getElementById('cooldown-box');
            const t = setInterval(() => {
                left -= 1;
                if (left <= 0) {
                    clearInterval(t);
                    if (boxEl) {
                        boxEl.innerHTML = '<span style="color:#34d399;font-weight:800;">✓ Cooldown finished — you can try again now!</span>';
                    }
                    return;
                }
                if (secEl) secEl.textContent = left + 's';
            }, 1000);
        })();
    </script>
</body>
</html>
