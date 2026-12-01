@once
<script>
    // RiderHub Universal Contextual Web Audio API SFX Engine (Loob & Labas — Web, iOS & Android APK)
    (() => {
        if (window.__riderHubSfxBound) return;
        window.__riderHubSfxBound = true;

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

        const playNoiseSweep = (startHz, endHz, duration = 0.45, vol = 0.055, q = 2.5) => {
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
                playNoiseSweep(950, 75, 0.55, 0.09, 1.2);
            } else if (/rain|drizzle|shower|ulan/.test(w)) {
                playTone([1180, 1420, 1050, 1320], 0.05, 0.05, 'sine', 0.65);
            } else if (/wind|cloud|overcast|fog|hangin/.test(w)) {
                playNoiseSweep(320, 760, 0.42, 0.05, 3.5);
            } else {
                playTone([523.25, 659.25, 783.99], 0.14, 0.055, 'triangle', 0.35);
            }
        };

        const playMotoLogoSfx = () => {
            if (localStorage.getItem('riderhub_sfx') === 'off') return;
            const ctx = getCtx();
            if (!ctx) return;
            const now = ctx.currentTime;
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
            gain.gain.exponentialRampToValueAtTime(0.048, now + 0.03);
            gain.gain.exponentialRampToValueAtTime(0.0001, now + 0.23);
            osc.connect(filter);
            filter.connect(gain);
            gain.connect(ctx.destination);
            osc.start(now);
            osc.stop(now + 0.25);
            playTone([880, 1174.66], 0.07, 0.05, 'sine', 0.55);
        };

        document.addEventListener('touchstart', () => { getCtx(); }, { once: true, passive: true });

        document.addEventListener('change', (e) => {
            const sel = e.target;
            if (sel?.tagName === 'SELECT') {
                const name = (sel.getAttribute('name') || '').toLowerCase();
                if (name.includes('cancel') || name.includes('reason')) {
                    playTone([390, 290], 0.065, 0.07, 'triangle', 0.7);
                } else {
                    playTone([620, 740], 0.045, 0.055, 'sine', 0.65);
                }
            }
        }, { passive: true });

        document.addEventListener('pointerdown', (e) => {
            const weatherEl = e.target?.closest?.('[data-weather-widget], [aria-label*="weather" i], [title*="weather" i]');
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
                    playTone([523.25, 659.25, 880], 0.075, 0.07, 'sine', 0.6);
                } else {
                    playTone([783.99, 523.25], 0.09, 0.072, 'sine', 0.7);
                }
            } else if (/\b(log out|logout|sign out)\b/.test(label)) {
                playTone([659.25, 523.25, 392.00], 0.085, 0.085, 'sine', 0.65);
            } else if (/\b(account menu|profile|account settings)\b/.test(label) || target.getAttribute('href')?.includes('/profile')) {
                playTone([659.25, 880], 0.06, 0.07, 'sine', 0.65);
            } else if (/\b(rose|red|danger)\b/.test(cls) || /\b(cancel|delete|suspend|report|release|stop)\b/.test(label)) {
                playTone([410, 295, 200], 0.07, 0.085, 'triangle', 0.7);
            } else if (target.type === 'submit' || /\b(confirm booking|auto-book|accept|complete|save|pay now|send|where to next|book a ride|sign up|log in)\b/.test(label)) {
                playTone([523.25, 659.25, 783.99], 0.065, 0.085, 'sine', 0.62);
            } else if (/\b(mic|voice|ai|concierge)\b/.test(label)) {
                playTone([660, 990], 0.055, 0.075, 'sine', 0.62);
            } else if (target.closest('aside, nav[aria-label="Mobile quick navigation"]')) {
                playTone([520, 740], 0.055, 0.085, 'sine', 0.55);
            } else if (cls.includes('card-interactive')) {
                playTone([587.33, 739.99], 0.055, 0.075, 'sine', 0.62);
            } else {
                playTone([680], 0.045, 0.065, 'sine');
            }
        }, { passive: true });
    })();
</script>
@endonce
