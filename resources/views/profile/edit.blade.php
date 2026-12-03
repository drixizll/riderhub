@php
    $initialTab = 'account';
    if ($errors->updatePassword->any() || session('status') === 'password-updated') {
        $initialTab = 'security';
    } elseif ($errors->userDeletion->any()) {
        $initialTab = 'danger';
    }
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold text-indigo-600">Account Settings</p>
                <h1 class="mt-0.5 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">{{ __('User & App Settings') }}</h1>
            </div>
            <span class="inline-flex w-fit items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-500"></span>
                Account active · {{ ucfirst($user->role) }}
            </span>
        </div>
    </x-slot>

    <div
        x-data="{
            tab: @js($initialTab),
            theme: document.documentElement.dataset.theme || 'light',
            sfxOn: (localStorage.getItem('riderhub_sfx') || 'on') !== 'off',
            map3d: localStorage.getItem(@js($user->role === 'admin' ? 'riderhub_admin_map_3d' : 'riderhub_rider_map_3d')) === '1',
            aiCleared: false,
            setTheme(mode) {
                this.theme = mode;
                document.documentElement.dataset.theme = mode;
                try { localStorage.setItem('riderhub-theme', mode); } catch {}
            },
            toggleSfx() {
                this.sfxOn = !this.sfxOn;
                try { localStorage.setItem('riderhub_sfx', this.sfxOn ? 'on' : 'off'); } catch {}
            },
            toggleMap3d() {
                this.map3d = !this.map3d;
                try {
                    localStorage.setItem('riderhub_admin_map_3d', this.map3d ? '1' : '0');
                    localStorage.setItem('riderhub_rider_map_3d', this.map3d ? '1' : '0');
                } catch {}
            },
            clearAiCache() {
                try {
                    localStorage.removeItem('riderhub_ai_v2_' + @js(auth()->id() ?? 'guest'));
                    this.aiCleared = true;
                    setTimeout(() => this.aiCleared = false, 2500);
                } catch {}
            }
        }"
        class="mx-auto max-w-6xl space-y-5 px-4 py-6 sm:px-6 lg:px-8"
    >
        @if (in_array(session('status'), ['profile-updated', 'profile-photo-updated', 'password-updated'], true))
            @php
                $statusMessage = match (session('status')) {
                    'profile-photo-updated' => 'Your profile photo has been updated.',
                    'password-updated' => 'Your password has been updated securely.',
                    default => 'Your account details have been saved.',
                };
            @endphp
            <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.300ms role="status"
                 class="success-banner-enter flex items-center justify-between gap-4 rounded-2xl border border-emerald-200 bg-emerald-50/95 px-5 py-3.5 text-sm font-semibold text-emerald-900 shadow-lg shadow-emerald-900/5">
                <div class="flex items-center gap-3">
                    <span class="success-check-circle flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-500 text-white shadow-md shadow-emerald-500/30">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path class="success-check-path" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                    <div>
                        <p class="font-bold text-emerald-950">Saved successfully!</p>
                        <p class="text-xs font-medium text-emerald-700">{{ $statusMessage }}</p>
                    </div>
                </div>
                <button type="button" @click="show = false" class="rounded-lg p-1 text-emerald-600 transition hover:bg-emerald-100 hover:text-emerald-900" aria-label="Dismiss message">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" /></svg>
                </button>
            </div>
        @endif

        @if ($errors->has('profile_photo'))
            <div role="alert" class="success-banner-enter rounded-2xl border border-rose-200 bg-rose-50 px-5 py-3.5 text-sm font-semibold text-rose-800">{{ $errors->first('profile_photo') }}</div>
        @endif

        <!-- Mobile Horizontal Discord-Style Pill Tabs -->
        <div class="no-scrollbar flex gap-2 overflow-x-auto pb-1 lg:hidden" role="tablist" aria-label="Account settings sections">
            <button type="button" @click="tab = 'account'" :class="tab === 'account' ? 'bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white shadow-md' : 'border border-slate-200 bg-white text-slate-600'" class="shrink-0 rounded-xl px-3.5 py-2 text-xs font-extrabold transition">👤 My Account</button>
            <button type="button" @click="tab = 'security'" :class="tab === 'security' ? 'bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white shadow-md' : 'border border-slate-200 bg-white text-slate-600'" class="shrink-0 rounded-xl px-3.5 py-2 text-xs font-extrabold transition">🔐 Security</button>
            <button type="button" @click="tab = 'preferences'" :class="tab === 'preferences' ? 'bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white shadow-md' : 'border border-slate-200 bg-white text-slate-600'" class="shrink-0 rounded-xl px-3.5 py-2 text-xs font-extrabold transition">⚙️ App Preferences</button>
            @if ($user->role === 'rider')
                <button type="button" @click="tab = 'idcard'" :class="tab === 'idcard' ? 'bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white shadow-md' : 'border border-slate-200 bg-white text-slate-600'" class="shrink-0 rounded-xl px-3.5 py-2 text-xs font-extrabold transition">🪪 Rider ID</button>
            @endif
            <button type="button" @click="tab = 'danger'" :class="tab === 'danger' ? 'bg-rose-600 text-white shadow-md' : 'border border-rose-200 bg-white text-rose-600'" class="shrink-0 rounded-xl px-3.5 py-2 text-xs font-extrabold transition">⚠️ Danger Zone</button>
        </div>

        <!-- Discord-Style Split-Pane Container (Zero Endless Scrolling) -->
        <div class="grid items-start gap-5 lg:grid-cols-[240px_1fr]">
            <!-- Left Settings Navigation Rail (Desktop) -->
            <aside class="hidden rounded-[1.5rem] bg-gradient-to-br from-violet-500/50 via-fuchsia-500/30 to-amber-400/40 p-[1.5px] shadow-lg shadow-violet-950/15 lg:sticky lg:top-24 lg:block">
                <div class="rounded-[calc(1.5rem-1.5px)] bg-white p-3">
                    <p class="px-3 pb-2 pt-1 text-[10px] font-extrabold uppercase tracking-widest text-slate-400">User Settings</p>
                    <nav class="space-y-1" aria-label="Settings navigation">
                        <button type="button" @click="tab = 'account'"
                                :class="tab === 'account' ? 'bg-gradient-to-r from-[#1c1038] via-[#2a1454] to-[#160b2c] text-white shadow-md shadow-violet-950/25' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'"
                                class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2.5 text-left text-xs font-extrabold transition">
                            <span>👤</span>
                            <span>My Account</span>
                        </button>
                        <button type="button" @click="tab = 'security'"
                                :class="tab === 'security' ? 'bg-gradient-to-r from-[#1c1038] via-[#2a1454] to-[#160b2c] text-white shadow-md shadow-violet-950/25' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'"
                                class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2.5 text-left text-xs font-extrabold transition">
                            <span>🔐</span>
                            <span>Password &amp; Security</span>
                        </button>
                        @if ($user->role === 'rider')
                            <button type="button" @click="tab = 'idcard'"
                                    :class="tab === 'idcard' ? 'bg-gradient-to-r from-[#1c1038] via-[#2a1454] to-[#160b2c] text-white shadow-md shadow-violet-950/25' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'"
                                    class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2.5 text-left text-xs font-extrabold transition">
                                <span>🪪</span>
                                <span>Digital Rider ID</span>
                            </button>
                        @endif
                    </nav>

                    <div class="my-3 border-t border-slate-100"></div>
                    <p class="px-3 pb-2 text-[10px] font-extrabold uppercase tracking-widest text-slate-400">App Settings</p>
                    <nav class="space-y-1">
                        <button type="button" @click="tab = 'preferences'"
                                :class="tab === 'preferences' ? 'bg-gradient-to-r from-[#1c1038] via-[#2a1454] to-[#160b2c] text-white shadow-md shadow-violet-950/25' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'"
                                class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2.5 text-left text-xs font-extrabold transition">
                            <span>⚙️</span>
                            <span>Appearance &amp; Audio</span>
                        </button>
                    </nav>

                    <div class="my-3 border-t border-slate-100"></div>
                    <p class="px-3 pb-2 text-[10px] font-extrabold uppercase tracking-widest text-rose-400">Account Actions</p>
                    <div class="space-y-1">
                        <button type="button" @click="tab = 'danger'"
                                :class="tab === 'danger' ? 'bg-rose-600 text-white shadow-md' : 'text-rose-600 hover:bg-rose-50'"
                                class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2.5 text-left text-xs font-extrabold transition">
                            <span>⚠️</span>
                            <span>Danger Zone</span>
                        </button>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2.5 text-left text-xs font-extrabold text-slate-500 transition hover:bg-rose-50 hover:text-rose-600">
                                <span>🚪</span>
                                <span>Log Out</span>
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <!-- Right Content Pane -->
            <div class="min-w-0 space-y-5">
                <!-- TAB 1: MY ACCOUNT (Split Profile Banner + Personal Info Grid — Zero Long Scrolling) -->
                <div x-show="tab === 'account'" class="space-y-5">
                    <section class="rounded-[1.85rem] bg-gradient-to-br from-violet-500/70 via-fuchsia-500/45 to-amber-400/60 p-[1.5px] shadow-[0_24px_70px_-15px_rgba(88,28,135,0.45)]">
                        <div class="overflow-hidden rounded-[calc(1.85rem-1.5px)] bg-white">
                            <div class="relative overflow-hidden bg-gradient-to-r from-[#1c1038] via-[#2a1454] to-[#160b2c] px-5 py-6 text-white sm:px-7 sm:py-7">
                                <div class="pointer-events-none absolute inset-x-0 top-0 h-[2px] bg-gradient-to-r from-violet-400 via-fuchsia-400 to-amber-300 opacity-95" aria-hidden="true"></div>
                                <div class="pointer-events-none absolute -left-16 -top-16 h-44 w-44 rounded-full bg-violet-600/25 blur-3xl" aria-hidden="true"></div>
                                <div class="pointer-events-none absolute -right-12 top-4 h-40 w-40 rounded-full bg-fuchsia-500/20 blur-3xl" aria-hidden="true"></div>
                                <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                                    <div class="flex items-center gap-4">
                                        <div class="group relative shrink-0">
                                            <div class="rounded-2xl bg-gradient-to-br from-violet-500 via-fuchsia-500 to-amber-400 p-[2px] shadow-xl shadow-fuchsia-600/30">
                                                @if ($user->profile_photo_path)
                                                    <img data-profile-photo-preview src="{{ route('profile.photo.show', ['user' => $user->id, 'v' => $user->updated_at?->timestamp]) }}" alt="{{ $user->name }} profile photo" class="h-16 w-16 rounded-[14px] bg-[#120926] object-cover transition duration-300 group-hover:scale-105 sm:h-20 sm:w-20">
                                                @else
                                                    <span data-profile-photo-preview class="flex h-16 w-16 items-center justify-center rounded-[14px] bg-[#120926] text-xl font-extrabold text-amber-200 transition duration-300 group-hover:scale-105 sm:h-20 sm:w-20">{{ \Illuminate\Support\Str::of($user->name)->explode(' ')->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('') }}</span>
                                                @endif
                                            </div>
                                            <span class="absolute -bottom-1.5 -right-1.5 flex h-6 w-6 items-center justify-center rounded-lg bg-emerald-400 text-emerald-950 shadow-[0_0_12px_rgba(52,211,153,0.75)] ring-2 ring-[#1c1038]" aria-hidden="true">
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.25 7.31a1 1 0 0 1-1.42.004l-3.75-3.75a1 1 0 0 1 1.414-1.414l3.04 3.04 6.544-6.598a1 1 0 0 1 1.416-.006Z" clip-rule="evenodd" /></svg>
                                            </span>
                                        </div>
                                        <div class="min-w-0">
                                            <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-400/35 bg-emerald-500/15 px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-emerald-300">
                                                <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-400"></span>
                                                {{ $user->role }} account
                                            </span>
                                            <h2 class="mt-1.5 truncate text-xl font-extrabold tracking-tight text-white sm:text-2xl">{{ $user->name }}</h2>
                                            <p class="truncate text-xs text-violet-200/90 sm:text-sm">{{ $user->email }}</p>
                                            <p class="mt-0.5 text-[11px] text-amber-200/80">Member since {{ $user->created_at?->format('F Y') ?? '2026' }}</p>
                                        </div>
                                    </div>
                                    <form method="POST" action="{{ route('profile.photo') }}" enctype="multipart/form-data" class="flex flex-wrap items-center gap-2">
                                        @csrf
                                        <label for="profile_photo" class="relative inline-flex cursor-pointer items-center gap-1.5 overflow-hidden rounded-xl border border-violet-300/30 bg-white/10 px-3.5 py-2 text-xs font-bold text-white backdrop-blur-md transition hover:border-amber-300/50 hover:bg-white/15 active:scale-95">
                                            <svg class="h-4 w-4 shrink-0 text-amber-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h3l2-3h6l2 3h3a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2Zm8 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" /></svg>
                                            <span data-profile-photo-label>{{ $user->profile_photo_path ? 'Change photo' : 'Add profile photo' }}</span>
                                            <input id="profile_photo" name="profile_photo" type="file" accept="image/*" data-profile-photo-input class="absolute inset-0 h-full w-full cursor-pointer opacity-0">
                                        </label>
                                        <button type="submit" class="rounded-xl bg-gradient-to-r from-violet-500 via-fuchsia-500 to-amber-400 px-3.5 py-2 text-xs font-extrabold text-white shadow-lg shadow-fuchsia-600/35 transition hover:brightness-110 active:scale-95">Save photo</button>
                                    </form>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 divide-x divide-slate-100">
                                @foreach ($profileStats as $stat)
                                    <div class="px-5 py-3.5 sm:px-7">
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">{{ $stat['label'] }}</p>
                                        <p class="mt-0.5 text-xl font-extrabold text-slate-900">{{ $stat['value'] }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </section>

                    <!-- Split Row: Personal Info + Quick Status Overview -->
                    <div class="grid gap-5 xl:grid-cols-[1.35fr_0.65fr]">
                        <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                            <div class="mb-4 flex items-center gap-3 border-b border-slate-100 pb-4">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 via-fuchsia-500 to-amber-400 text-white shadow-md shadow-fuchsia-600/20">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><circle cx="12" cy="8" r="4" stroke-width="1.8" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 21a8 8 0 0 1 16 0" /></svg>
                                </span>
                                <div>
                                    <h2 class="text-base font-extrabold text-slate-950">Personal information</h2>
                                    <p class="text-xs text-slate-500">Update your display name, email, and mobile number.</p>
                                </div>
                            </div>
                            @include('profile.partials.update-profile-information-form')
                        </section>

                        <section class="flex flex-col justify-between rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="space-y-4">
                                <h3 class="text-sm font-extrabold text-slate-950">Account Overview</h3>
                                <div class="space-y-2.5 text-xs">
                                    <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-slate-50 px-3.5 py-2.5">
                                        <span class="font-semibold text-slate-500">Email Status</span>
                                        @if ($user->email_verified_at)
                                            <span class="font-extrabold text-emerald-600">✓ Verified</span>
                                        @else
                                            <a href="{{ route('verification.notice') }}" class="inline-flex items-center gap-1 rounded-lg bg-amber-500/15 px-2.5 py-1 text-[11px] font-extrabold text-amber-600 transition hover:bg-amber-500/25">
                                                Verify Gmail →
                                            </a>
                                        @endif
                                    </div>
                                    <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-slate-50 px-3.5 py-2.5">
                                        <span class="font-semibold text-slate-500">Account Role</span>
                                        <span class="rounded-full bg-violet-100 px-2.5 py-0.5 font-extrabold uppercase text-violet-700">{{ $user->role }}</span>
                                    </div>
                                    <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-slate-50 px-3.5 py-2.5">
                                        <span class="font-semibold text-slate-500">Mobile</span>
                                        <span class="font-bold text-slate-800">{{ $user->phone ?: 'Not set' }}</span>
                                    </div>
                                    <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-slate-50 px-3.5 py-2.5">
                                        <span class="font-semibold text-slate-500">Audio SFX</span>
                                        <span class="font-extrabold" :class="sfxOn ? 'text-emerald-600' : 'text-slate-400'" x-text="sfxOn ? 'Enabled 🔊' : 'Muted 🔇'"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4 grid grid-cols-2 gap-2 pt-3 border-t border-slate-100">
                                <button type="button" @click="tab = 'security'" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-bold text-slate-700 transition hover:border-violet-300 hover:bg-violet-50 hover:text-violet-700">🔐 Security</button>
                                <button type="button" @click="tab = 'preferences'" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-bold text-slate-700 transition hover:border-violet-300 hover:bg-violet-50 hover:text-violet-700">⚙️ Preferences</button>
                            </div>
                        </section>
                    </div>
                </div>

                <!-- TAB 2: PASSWORD & SECURITY (Split 2-Column) -->
                <div x-show="tab === 'security'" x-cloak class="grid gap-5 xl:grid-cols-[1.35fr_0.65fr]">
                    <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <div class="mb-4 flex items-center gap-3 border-b border-slate-100 pb-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white shadow-md shadow-emerald-600/20">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3 5 6v5c0 4.5 3 8.2 7 10 4-1.8 7-5.5 7-10V6l-7-3Zm-3 9 2 2 4-4" /></svg>
                            </span>
                            <div>
                                <h2 class="text-base font-extrabold text-slate-950">Password &amp; Security</h2>
                                <p class="text-xs text-slate-500">Use a strong password to keep your RiderHub account safe.</p>
                            </div>
                        </div>
                        @include('profile.partials.update-password-form')
                    </section>

                    <section class="rounded-3xl bg-gradient-to-br from-violet-500/60 via-fuchsia-500/40 to-amber-400/50 p-[1.5px] shadow-lg shadow-violet-950/20">
                        <div class="flex h-full flex-col justify-between rounded-[calc(1.5rem-1.5px)] bg-gradient-to-b from-[#1c1038] via-[#2a1454] to-[#160b2c] p-5 text-white">
                            <div>
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-400/35 bg-emerald-500/15 px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-emerald-300">🛡️ Protected Account</span>
                                <h3 class="mt-3 text-base font-extrabold text-white">Security Checklist</h3>
                                <ul class="mt-3 space-y-2.5 text-xs text-violet-200/90">
                                    <li class="flex items-center gap-2"><span class="text-emerald-400">✓</span> Encrypted bcrypt password hashing</li>
                                    <li class="flex items-center gap-2"><span class="text-emerald-400">✓</span> CSRF &amp; anti-spam rate limiting</li>
                                    <li class="flex items-center gap-2"><span class="text-emerald-400">✓</span> 4-Digit Trip Verification PIN</li>
                                    <li class="flex items-center gap-2"><span class="text-emerald-400">✓</span> HTTPS / TLS encrypted session</li>
                                </ul>
                            </div>
                            <div class="mt-5 rounded-2xl border border-white/10 bg-white/5 p-3 text-[11px] text-amber-200/90">
                                Last active: <strong class="text-white">{{ $user->last_seen_at ? $user->last_seen_at->timezone('Asia/Manila')->diffForHumans() : 'Online now' }}</strong>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- TAB 3: APP PREFERENCES (Discord-Style Real Working Toggles!) -->
                <div x-show="tab === 'preferences'" x-cloak class="grid gap-5 md:grid-cols-2">
                    <!-- Appearance Card -->
                    <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 to-fuchsia-600 text-lg text-white shadow-md">🌗</span>
                            <div>
                                <h2 class="text-base font-extrabold text-slate-950">Appearance Theme</h2>
                                <p class="text-xs text-slate-500">Switch instantly between Light and Obsidian Dark Mode.</p>
                            </div>
                        </div>
                        <div class="mt-4 grid grid-cols-2 gap-3">
                            <button type="button" @click="setTheme('light')"
                                    :class="theme === 'light' ? 'border-violet-500 bg-violet-50 text-violet-800 ring-2 ring-violet-500/20' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'"
                                    class="flex flex-col items-center gap-1.5 rounded-2xl border p-4 text-xs font-extrabold transition">
                                <span class="text-2xl">☀️</span>
                                <span>Light Mode</span>
                            </button>
                            <button type="button" @click="setTheme('dark')"
                                    :class="theme === 'dark' ? 'border-amber-400 bg-[#1c1038] text-amber-200 ring-2 ring-amber-400/30' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'"
                                    class="flex flex-col items-center gap-1.5 rounded-2xl border p-4 text-xs font-extrabold transition">
                                <span class="text-2xl">🌙</span>
                                <span>Obsidian Dark</span>
                            </button>
                        </div>
                    </section>

                    <!-- Audio & Sound Effects Card -->
                    <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-fuchsia-500 text-lg text-white shadow-md">🔊</span>
                            <div>
                                <h2 class="text-base font-extrabold text-slate-950">Sound &amp; Voice SFX</h2>
                                <p class="text-xs text-slate-500">Control tap sounds, notification chimes, and AI mic audio.</p>
                            </div>
                        </div>
                        <div class="mt-4 space-y-3">
                            <div class="flex items-center justify-between rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3">
                                <div>
                                    <p class="text-xs font-extrabold text-slate-900">UI &amp; AI Sound Effects</p>
                                    <p class="text-[11px] text-slate-500">Interactive clicks, bells, weather &amp; mic SFX</p>
                                </div>
                                <button type="button" @click="toggleSfx()" :aria-pressed="sfxOn.toString()"
                                        :class="sfxOn ? 'bg-emerald-500' : 'bg-slate-300'"
                                        class="relative inline-flex h-7 w-12 shrink-0 items-center rounded-full p-1 transition">
                                    <span :class="sfxOn ? 'translate-x-5' : 'translate-x-0'" class="inline-block h-5 w-5 rounded-full bg-white shadow-md transition"></span>
                                </button>
                            </div>

                            @if (in_array($user->role, ['admin', 'rider'], true))
                                <div class="flex items-center justify-between rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3">
                                    <div>
                                        <p class="text-xs font-extrabold text-slate-900">Default 3D Navigation Map</p>
                                        <p class="text-[11px] text-slate-500">Start live map in tilted 3D navigation view</p>
                                    </div>
                                    <button type="button" @click="toggleMap3d()" :aria-pressed="map3d.toString()"
                                            :class="map3d ? 'bg-violet-600' : 'bg-slate-300'"
                                            class="relative inline-flex h-7 w-12 shrink-0 items-center rounded-full p-1 transition">
                                        <span :class="map3d ? 'translate-x-5' : 'translate-x-0'" class="inline-block h-5 w-5 rounded-full bg-white shadow-md transition"></span>
                                    </button>
                                </div>
                            @endif

                            <div class="flex items-center justify-between rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3">
                                <div>
                                    <p class="text-xs font-extrabold text-slate-900">AI Assistant Local Cache</p>
                                    <p class="text-[11px] text-slate-500">Clear saved browser AI chat history</p>
                                </div>
                                <button type="button" @click="clearAiCache()" class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-bold text-slate-700 transition hover:border-rose-300 hover:text-rose-600" x-text="aiCleared ? 'Cleared ✓' : 'Clear Cache'"></button>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- TAB 4: RIDER DIGITAL ID CARD (Rider role) -->
                @if ($user->role === 'rider')
                    <div x-show="tab === 'idcard'" x-cloak>
                        <x-rider-id-card :user="$user" />
                    </div>
                @endif

                <!-- TAB 5: DANGER ZONE (Isolated safely like Discord) -->
                <div x-show="tab === 'danger'" x-cloak>
                    <section class="rounded-3xl border border-rose-200/80 bg-white p-6 shadow-sm sm:p-7">
                        <div class="max-w-2xl">@include('profile.partials.delete-user-form')</div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
