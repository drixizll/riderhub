<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ in_array(config('app.name'), ['Laravel', 'RideHub', ''], true) ? 'RiderHub' : config('app.name', 'RiderHub') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
        <link rel="icon" type="image/svg+xml" href="{{ asset('icons/riderhub.svg') }}?v=3">
        <link rel="apple-touch-icon" sizes="192x192" href="{{ asset('icons/icon-192.png') }}?v=3">
        <meta name="theme-color" content="#7c3aed">

        @include('layouts.theme-init')
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="aurora-bg min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">
        <div class="aurora-layer" aria-hidden="true">
            <div class="hero-map-grid absolute inset-0 opacity-50"></div>
            <div class="aurora-blob aurora-blob-1"></div>
            <div class="aurora-blob aurora-blob-2"></div>
            <div class="aurora-blob aurora-blob-3"></div>
            <canvas data-riderhub-canvas class="h-full w-full"></canvas>
        </div>
        <div class="page-loading fixed inset-x-0 top-0 z-[100]" role="status" aria-live="polite" aria-label="Loading page">
            <div class="h-1 bg-indigo-100/70">
                <span class="page-loading-progress block h-full w-full origin-left bg-gradient-to-r from-indigo-500 via-fuchsia-500 to-cyan-400" aria-hidden="true"></span>
            </div>
            <div class="page-loading-pill fixed left-1/2 top-4 inline-flex items-center gap-2.5 rounded-full border border-indigo-200/80 bg-white/95 px-4 py-2 text-xs font-bold text-indigo-700 shadow-xl shadow-indigo-900/15 backdrop-blur-md">
                <span class="loading-spinner inline-block h-3.5 w-3.5 rounded-full border-2 border-indigo-600 border-r-transparent" aria-hidden="true"></span>
                <span>Loading RiderHub…</span>
            </div>
        </div>
        <div x-data="{ sidebarOpen: false, sidebarHover: false }" class="relative z-10 min-h-screen">
            @include('layouts.navigation')
            @include('layouts.sidebar')

            <div class="min-h-[calc(100dvh-4rem)] transition-[padding] duration-300 ease-out lg:pl-20">
                @isset($header)
                    <header class="app-header-enter relative overflow-hidden border-b border-indigo-100/80 bg-white/85 backdrop-blur-md">
                        <div class="pointer-events-none absolute inset-x-0 top-0 h-[3px] bg-gradient-to-r from-indigo-600 via-violet-500 to-fuchsia-500" aria-hidden="true"></div>
                        <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main class="app-page-enter pb-28 lg:pb-24">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <x-mobile-bottom-nav />

        @if (session('success'))
            <div
                x-data="{ show: true }"
                x-show="show"
                x-init="setTimeout(() => show = false, 5000)"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 scale-95"
                role="status"
                class="fixed bottom-20 left-4 right-4 z-50 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-white/95 px-4 py-3.5 shadow-2xl shadow-emerald-950/15 backdrop-blur-md sm:bottom-5 sm:left-5 sm:right-auto sm:max-w-sm"
            >
                <span class="success-check-circle flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-500 text-white shadow-md shadow-emerald-500/30">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path class="success-check-path" d="M5 13l4 4L19 7" />
                    </svg>
                </span>
                <p class="text-sm font-semibold text-slate-900">{{ session('success') }}</p>
                <button type="button" @click="show = false" class="ml-auto rounded-lg p-1 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Dismiss notification">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" /></svg>
                </button>
            </div>
        @endif

        @if (session('rate_limit') || session('error'))
            <div
                x-data="{ show: true }"
                x-show="show"
                x-init="setTimeout(() => show = false, 7000)"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 scale-95"
                role="alert"
                class="fixed bottom-20 left-4 right-4 z-50 flex items-center gap-3 rounded-2xl border border-amber-300 bg-white/95 px-4 py-3.5 shadow-2xl shadow-amber-950/15 backdrop-blur-md sm:bottom-5 sm:left-5 sm:right-auto sm:max-w-md"
            >
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-amber-500 to-rose-500 text-base text-white shadow-md shadow-rose-500/25">
                    {{ session('rate_limit') ? '🛡️' : '⚠️' }}
                </span>
                <div class="min-w-0 flex-1">
                    @if (session('rate_limit'))
                        <p class="text-[11px] font-extrabold uppercase tracking-wider text-amber-700">Anti-Spam Protection</p>
                    @endif
                    <p class="text-sm font-semibold text-slate-900">{{ session('rate_limit') ?: session('error') }}</p>
                </div>
                <button type="button" @click="show = false" class="ml-auto rounded-lg p-1 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Dismiss alert">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" /></svg>
                </button>
            </div>
        @endif

        <x-confirm-modal />
        <x-ai-assistant />
        <script>
            // RiderHub Contextual Web Audio API SFX Engine (0ms latency, zero external files)
            (() => {
                let audioCtx = null;
                const getCtx = () => {
                    if (!audioCtx) {
                        const Ctx = window.AudioContext || window.webkitAudioContext;
                        if (Ctx) audioCtx = new Ctx();
                    }
                    if (audioCtx && audioCtx.state === 'suspended') {
                        audioCtx.resume().catch(() => {});
                    }
                    return audioCtx;
                };

                const playTone = (freqs, duration = 0.065, vol = 0.075, type = 'sine', gapRatio = 0.68) => {
                    if (localStorage.getItem('riderhub_sfx') === 'off') return;
                    const ctx = getCtx();
                    if (!ctx) return;
                    const now = ctx.currentTime;
                    freqs.forEach((f, idx) => {
                        const osc = ctx.createOscillator();
                        const gain = ctx.createGain();
                        osc.type = type;
                        const t = now + idx * (duration * gapRatio);
                        osc.frequency.setValueAtTime(f, t);
                        gain.gain.setValueAtTime(0.0001, t);
                        gain.gain.exponentialRampToValueAtTime(vol, t + 0.006);
                        gain.gain.exponentialRampToValueAtTime(0.0001, t + duration);
                        osc.connect(gain);
                        gain.connect(ctx.destination);
                        osc.start(t);
                        osc.stop(t + duration + 0.02);
                    });
                };

                const playBell = () => {
                    if (localStorage.getItem('riderhub_sfx') === 'off') return;
                    const ctx = getCtx();
                    if (!ctx) return;
                    const now = ctx.currentTime;
                    [[1046.5, 0.095, 0.36], [2093, 0.045, 0.25], [3136, 0.022, 0.16]].forEach(([freq, vol, dur]) => {
                        const osc = ctx.createOscillator();
                        const gain = ctx.createGain();
                        osc.type = 'sine';
                        osc.frequency.setValueAtTime(freq, now);
                        gain.gain.setValueAtTime(0.0001, now);
                        gain.gain.exponentialRampToValueAtTime(vol, now + 0.006);
                        gain.gain.exponentialRampToValueAtTime(0.0001, now + dur);
                        osc.connect(gain);
                        gain.connect(ctx.destination);
                        osc.start(now);
                        osc.stop(now + dur + 0.02);
                    });
                };

                const playNoiseSweep = (startHz, endHz, duration = 0.45, vol = 0.045, q = 2.5) => {
                    if (localStorage.getItem('riderhub_sfx') === 'off') return;
                    const ctx = getCtx();
                    if (!ctx) return;
                    const bufferSize = Math.floor(ctx.sampleRate * duration);
                    const buffer = ctx.createBuffer(1, bufferSize, ctx.sampleRate);
                    const data = buffer.getChannelData(0);
                    for (let i = 0; i < bufferSize; i++) data[i] = Math.random() * 2 - 1;
                    const src = ctx.createBufferSource();
                    src.buffer = buffer;
                    const filter = ctx.createBiquadFilter();
                    filter.type = 'bandpass';
                    filter.Q.value = q;
                    const now = ctx.currentTime;
                    filter.frequency.setValueAtTime(startHz, now);
                    filter.frequency.exponentialRampToValueAtTime(Math.max(40, endHz), now + duration);
                    const gain = ctx.createGain();
                    gain.gain.setValueAtTime(0.0001, now);
                    gain.gain.exponentialRampToValueAtTime(vol, now + duration * 0.2);
                    gain.gain.exponentialRampToValueAtTime(0.0001, now + duration);
                    src.connect(filter);
                    filter.connect(gain);
                    gain.connect(ctx.destination);
                    src.start(now);
                    src.stop(now + duration + 0.02);
                };

                const playWeatherSfx = (weatherText) => {
                    const w = (weatherText || '').toLowerCase();
                    if (/thunder|storm|lightning|bagyo/.test(w)) {
                        playNoiseSweep(950, 75, 0.55, 0.075, 1.2); // thunder crack & rumble
                    } else if (/rain|drizzle|shower|ulan/.test(w)) {
                        playTone([1180, 1420, 1050, 1320], 0.045, 0.024, 'sine', 0.65); // raindrop patter
                    } else if (/wind|cloud|overcast|fog|hangin/.test(w)) {
                        playNoiseSweep(320, 760, 0.42, 0.038, 3.5); // gentle breeze whoosh
                    } else {
                        // Warm sunny chime chord
                        playTone([523.25, 659.25, 783.99], 0.14, 0.032, 'triangle', 0.35);
                    }
                };

                const playMotoLogoSfx = () => {
                    if (localStorage.getItem('riderhub_sfx') === 'off') return;
                    const ctx = getCtx();
                    if (!ctx) return;
                    const now = ctx.currentTime;
                    // Quick sleek mini-moto rev + signature sparkle
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'sawtooth';
                    osc.frequency.setValueAtTime(125, now);
                    osc.frequency.exponentialRampToValueAtTime(255, now + 0.11);
                    osc.frequency.exponentialRampToValueAtTime(165, now + 0.22);
                    const filter = ctx.createBiquadFilter();
                    filter.type = 'lowpass';
                    filter.frequency.value = 650;
                    gain.gain.setValueAtTime(0.0001, now);
                    gain.gain.exponentialRampToValueAtTime(0.032, now + 0.03);
                    gain.gain.exponentialRampToValueAtTime(0.0001, now + 0.23);
                    osc.connect(filter);
                    filter.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start(now);
                    osc.stop(now + 0.25);
                    playTone([880, 1174.66], 0.07, 0.028, 'sine', 0.55);
                };

                // Unlock AudioContext on very first iOS/Android touch so SFX works immediately
                document.addEventListener('touchstart', () => { getCtx(); }, { once: true, passive: true });

                // Play subtle cancel-dropdown sound when picking a cancellation reason
                document.addEventListener('change', (e) => {
                    const sel = e.target;
                    if (sel?.tagName === 'SELECT') {
                        const name = (sel.getAttribute('name') || '').toLowerCase();
                        if (name.includes('cancel') || name.includes('reason')) {
                            playTone([390, 290], 0.065, 0.036, 'triangle', 0.7);
                        } else {
                            playTone([620, 740], 0.04, 0.024, 'sine', 0.65);
                        }
                    }
                }, { passive: true });

                document.addEventListener('pointerdown', (e) => {
                    const weatherEl = e.target?.closest?.('[data-weather-widget], [aria-label*="Weather"], [title*="Weather"]');
                    if (weatherEl) {
                        playWeatherSfx(weatherEl.textContent || '');
                        return;
                    }

                    const logoEl = e.target?.closest?.('.riderhub-brand-logo, [aria-label*="RiderHub dashboard"]');
                    if (logoEl) {
                        playMotoLogoSfx();
                        return;
                    }

                    const target = e.target?.closest?.('button, a, [role="button"], .card-interactive');
                    if (!target || target.disabled) return;
                    const cls = String(target.className || '');
                    const aria = (target.getAttribute('aria-label') || '').toLowerCase();
                    const label = ((target.textContent || '') + ' ' + aria + ' ' + (target.getAttribute('title') || '')).toLowerCase();

                    if (aria.includes('notification') || target.querySelector('[data-notif-badge]')) {
                        playBell();
                    } else if (/\b(dark mode|light mode|toggle theme|theme)\b/.test(label)) {
                        const isDarkNow = document.documentElement.dataset.theme === 'dark';
                        if (isDarkNow) {
                            playTone([523.25, 659.25, 880], 0.075, 0.034, 'sine', 0.6); // switching to bright light mode
                        } else {
                            playTone([783.99, 523.25], 0.09, 0.036, 'sine', 0.7); // switching to smooth dark mode
                        }
                    } else if (/\b(account menu|profile|account settings)\b/.test(label) || target.getAttribute('href')?.includes('/profile')) {
                        playTone([659.25, 880], 0.06, 0.032, 'sine', 0.65);
                    } else if (/\b(log out|logout|sign out)\b/.test(label)) {
                        playTone([659.25, 523.25, 392.00], 0.085, 0.085, 'sine', 0.65); // smooth goodbye power-down chime
                    } else if (/\b(rose|red|danger)\b/.test(cls) || /\b(cancel|delete|suspend|report|release|stop)\b/.test(label)) {
                        playTone([410, 295, 200], 0.07, 0.085, 'triangle', 0.7); // clear cancel/danger 3-note descend
                    } else if (target.type === 'submit' || /\b(confirm booking|auto-book|accept|complete|save|pay now|send|where to next)\b/.test(label)) {
                        playTone([523.25, 659.25, 783.99], 0.065, 0.085, 'sine', 0.62);
                    } else if (/\b(mic|voice|ai|concierge)\b/.test(label)) {
                        playTone([660, 990], 0.055, 0.075, 'sine', 0.62);
                    } else if (target.closest('aside, nav[aria-label="Mobile quick navigation"]')) {
                        playTone([520, 740], 0.055, 0.085, 'sine', 0.55); // crisp audible sidebar & dock nav pop
                    } else if (cls.includes('card-interactive')) {
                        playTone([587.33, 739.99], 0.055, 0.075, 'sine', 0.62); // sleek KPI card tap pop
                    } else {
                        playTone([680], 0.045, 0.065, 'sine');
                    }
                }, { passive: true });
            })();
        </script>
        @auth
            <script>
                (() => {
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
                    const heartbeatUrl = @js(route('presence.heartbeat'));
                    const offlineUrl = @js(route('presence.offline'));

                    const pingOnline = () => {
                        if (document.hidden) return;
                        fetch(heartbeatUrl, {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                            keepalive: true,
                        }).catch(() => {});
                    };

                    const signalOffline = () => {
                        try {
                            const fd = new FormData();
                            fd.append('_token', csrf);
                            if (navigator.sendBeacon) {
                                navigator.sendBeacon(offlineUrl, fd);
                                return;
                            }
                        } catch {}
                        fetch(offlineUrl, {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': csrf },
                            keepalive: true,
                        }).catch(() => {});
                    };

                    pingOnline();
                    setInterval(pingOnline, 20000);

                    document.addEventListener('visibilitychange', () => {
                        if (document.visibilityState === 'hidden') {
                            signalOffline();
                        } else {
                            pingOnline();
                        }
                    });
                    window.addEventListener('pagehide', signalOffline);
                    window.addEventListener('beforeunload', signalOffline);

                    // Lightweight Web Audio API Sound Engine (Completed Trip Chime + Live Notification Ding)
                    let audioCtx = null;
                    const getCtx = () => {
                        const Ctx = window.AudioContext || window.webkitAudioContext;
                        if (!Ctx) return null;
                        if (!audioCtx) audioCtx = new Ctx();
                        if (audioCtx.state === 'suspended') audioCtx.resume().catch(() => {});
                        return audioCtx;
                    };

                    const playNotes = (notes) => {
                        try {
                            const ctx = getCtx();
                            if (!ctx) return;
                            const start = ctx.currentTime;
                            notes.forEach(([freq, offset, dur, vol = 0.09]) => {
                                const osc = ctx.createOscillator();
                                const gain = ctx.createGain();
                                osc.type = 'sine';
                                osc.frequency.setValueAtTime(freq, start + offset);
                                gain.gain.setValueAtTime(0.0001, start + offset);
                                gain.gain.linearRampToValueAtTime(vol, start + offset + 0.015);
                                gain.gain.exponentialRampToValueAtTime(0.0001, start + offset + dur);
                                osc.connect(gain);
                                gain.connect(ctx.destination);
                                osc.start(start + offset);
                                osc.stop(start + offset + dur + 0.02);
                            });
                        } catch {}
                    };

                    window.riderHubSound = {
                        playNotification: () => playNotes([[880, 0, 0.16, 0.09], [1318.5, 0.11, 0.28, 0.1]]),
                        playCompleted: () => playNotes([[523.25, 0, 0.14, 0.08], [659.25, 0.10, 0.16, 0.09], [783.99, 0.20, 0.18, 0.1], [1046.5, 0.31, 0.38, 0.11]]),
                    };

                    // Unlock Web Audio on first user interaction (required on iOS Safari & Chrome)
                    ['pointerdown', 'keydown'].forEach((evt) => {
                        window.addEventListener(evt, () => { getCtx(); }, { once: true, passive: true });
                    });

                    // Play celebratory ding if a trip was just completed or booking confirmed
                    const flashMsg = @js((string) session('success', ''));
                    if (/completed|delivered|paid|confirmed|accepted/i.test(flashMsg)) {
                        setTimeout(() => window.riderHubSound.playCompleted(), 180);
                    }

                    // Live Notification Bell Poller (plays ding when a new notification arrives)
                    const notifUrl = @js(route('notifications.unread-count'));
                    const badgeEl = document.querySelector('[data-notif-badge]');
                    let lastCount = Number(badgeEl?.dataset.initialCount || 0);
                    let lastNotifId = null;

                    const pollNotifications = async () => {
                        if (document.hidden) return;
                        try {
                            const res = await fetch(notifUrl, { headers: { 'Accept': 'application/json' } });
                            if (!res.ok) return;
                            const data = await res.json();
                            const count = Number(data.count || 0);
                            const isNew = (lastNotifId !== null && data.latest_id && data.latest_id !== lastNotifId && count > 0)
                                || (count > lastCount);

                            if (badgeEl) {
                                if (count > 0) {
                                    badgeEl.textContent = count > 99 ? '99+' : String(count);
                                    badgeEl.classList.remove('hidden');
                                    badgeEl.classList.add('flex');
                                } else {
                                    badgeEl.classList.add('hidden');
                                    badgeEl.classList.remove('flex');
                                }
                            }

                            if (isNew) {
                                const text = `${data.latest_title || ''} ${data.latest_message || ''}`;
                                if (/completed|delivered/i.test(text)) {
                                    window.riderHubSound.playCompleted();
                                } else {
                                    window.riderHubSound.playNotification();
                                }
                            }

                            lastCount = count;
                            if (data.latest_id) lastNotifId = data.latest_id;
                        } catch {}
                    };

                    setInterval(pollNotifications, 12000);
                })();
            </script>
        @endauth
    </body>
</html>
