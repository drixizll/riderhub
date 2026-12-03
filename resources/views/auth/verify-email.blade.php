<x-guest-layout>
    <section class="rounded-[1.85rem] bg-gradient-to-br from-violet-500/70 via-fuchsia-500/45 to-amber-400/60 p-[1.5px] shadow-[0_24px_70px_-15px_rgba(88,28,135,0.45)]">
        <div class="relative overflow-hidden rounded-[calc(1.85rem-1.5px)] bg-gradient-to-b from-[#1c1038] via-[#221247] to-[#130926] p-6 text-white sm:p-9">
            <div class="pointer-events-none absolute inset-x-0 top-0 h-[2px] bg-gradient-to-r from-violet-400 via-fuchsia-400 to-amber-300 opacity-95" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -right-14 -top-14 h-44 w-44 rounded-full bg-fuchsia-500/20 blur-3xl" aria-hidden="true"></div>

            <div class="relative">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-500 via-fuchsia-500 to-amber-400 p-[1.5px] shadow-lg shadow-fuchsia-600/30">
                        <span class="flex h-full w-full items-center justify-center rounded-[14px] bg-[#120926] text-amber-300">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.8" /><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-400/35 bg-emerald-500/15 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-emerald-300">
                        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-400"></span>
                        Gmail Verification
                    </span>
                </div>

                <h2 class="mt-5 text-2xl font-extrabold tracking-tight text-white sm:text-3xl">{{ __('Verify your Gmail') }}</h2>
                <p class="mt-2 text-sm leading-6 text-violet-200/90">
                    We sent a <strong class="text-white">6-digit code</strong> &amp; verification link to <strong class="text-amber-200">{{ auth()->user()?->email }}</strong>. Enter the code below or click the link in your Gmail inbox (check Spam/Promotions too).
                </p>

                @if (session('status') == 'verification-link-sent')
                    <div class="mt-4 rounded-xl border border-emerald-400/35 bg-emerald-500/15 px-4 py-3 text-xs font-bold text-emerald-200">
                        ✓ {{ __('A fresh 6-digit verification code & link has been sent to your Gmail inbox!') }}
                    </div>
                @endif

                @error('code')
                    <div class="mt-4 rounded-xl border border-rose-400/40 bg-rose-500/15 px-4 py-3 text-xs font-bold text-rose-200">
                        ⚠️ {{ $message }}
                    </div>
                @enderror

                <!-- 6-Digit Gmail OTP Form -->
                <form method="POST" action="{{ route('verification.verify.code') }}" class="mt-5 space-y-3">
                    @csrf
                    <div>
                        <label for="verify_code" class="block text-xs font-extrabold uppercase tracking-wider text-amber-200">Enter 6-Digit Gmail Code</label>
                        <input
                            id="verify_code"
                            name="code"
                            type="text"
                            inputmode="numeric"
                            pattern="[0-9]{6}"
                            maxlength="6"
                            autocomplete="one-time-code"
                            required
                            placeholder="000000"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"
                            class="mt-1.5 block w-full rounded-xl border border-violet-400/35 bg-[#110826] px-4 py-3.5 text-center font-mono text-2xl font-black tracking-[0.45em] text-white placeholder:text-violet-300/30 focus:border-amber-300 focus:outline-none focus:ring-2 focus:ring-amber-300/30"
                        >
                    </div>
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-violet-500 via-fuchsia-500 to-amber-400 px-5 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-fuchsia-600/35 transition hover:-translate-y-0.5 hover:brightness-110 active:scale-95">
                        ✓ Verify Gmail Code
                    </button>
                </form>

                <div class="mt-4 space-y-2.5 border-t border-white/10 pt-4">
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl border border-white/15 bg-white/10 px-5 py-3 text-xs font-extrabold text-white transition hover:bg-white/15">
                            ↻ {{ __('Resend Verification Code & Link') }}
                        </button>
                    </form>

                    <div class="grid grid-cols-2 gap-2">
                        <a href="https://mail.google.com/" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center rounded-xl border border-emerald-400/30 bg-emerald-500/15 px-3 py-2.5 text-xs font-bold text-emerald-200 transition hover:bg-emerald-500/25">
                            Open Gmail ↗
                        </a>
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center justify-center rounded-xl border border-violet-300/25 bg-white/10 px-3 py-2.5 text-xs font-bold text-violet-100 transition hover:bg-white/15">
                            Skip for now →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
