@php
    if (Auth::check() && ! \Illuminate\Support\Facades\Cache::has('user_seen_'.Auth::id())) {
        try {
            \App\Models\User::whereKey(Auth::id())->update(['last_seen_at' => now()]);
            \Illuminate\Support\Facades\Cache::put('user_seen_'.Auth::id(), true, now()->addSeconds(15));
        } catch (\Throwable) {}
    }
    $dashboardRoute = match (Auth::user()->role) {
        'customer' => 'customer.dashboard',
        'rider' => 'rider.dashboard',
        'admin' => 'admin.dashboard',
        default => 'dashboard',
    };
@endphp

<header class="nav-aurora-led sticky top-0 z-30 border-b border-slate-200/80 bg-white/90 backdrop-blur-md">
    <!-- Signature Mini-Motorcycle cruising smoothly from RiderHub logo to User Profile -->
    <div class="pointer-events-none absolute inset-x-0 bottom-0.5 z-10 hidden overflow-hidden sm:block" aria-hidden="true">
        <div class="nav-moto-cruiser inline-flex items-center gap-1">
            <span class="h-[2px] w-7 rounded-full bg-gradient-to-r from-transparent via-violet-400/70 to-indigo-500"></span>
            <svg class="h-4 w-5 text-indigo-500 drop-shadow-[0_0_6px_rgba(124,58,237,0.75)]" viewBox="0 0 28 20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="6.5" cy="14.5" r="3" />
                <circle cx="21.5" cy="14.5" r="3" />
                <path d="M9.5 14.5h6.5l3-6h-5.5l-2.5 3.5H8.5" />
                <path d="M16 5.5h3.5l2 3" />
                <path d="M12.5 8.5 14.5 5.5" />
            </svg>
        </div>
    </div>
    <div class="mx-auto flex h-16 max-w-[1600px] items-center justify-between gap-2 px-3 sm:px-6 lg:px-8">
        <div class="flex shrink-0 items-center gap-2 sm:gap-3">
            <button @click="sidebarOpen = !sidebarOpen"
                    class="inline-flex items-center justify-center rounded-lg p-2 text-slate-500 transition hover:bg-slate-100 hover:text-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 lg:hidden"
                    aria-label="Toggle sidebar"
                    :aria-expanded="sidebarOpen.toString()">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <a href="{{ route($dashboardRoute) }}" class="shrink-0 transition hover:opacity-90" aria-label="RiderHub dashboard">
                <x-brand-logo size="md" />
            </a>
        </div>

        <div class="flex shrink-0 items-center gap-2 sm:gap-3">
            <x-weather-widget variant="compact" />
            <x-theme-toggle />
            <x-notification-menu />
            <a href="{{ route('profile.edit') }}" class="hidden rounded-lg px-2 py-1 text-right transition hover:bg-slate-100 sm:block" title="Open profile settings">
                <span class="block text-sm font-semibold text-slate-800">{{ Auth::user()->name }}</span>
                <span class="block text-xs capitalize text-slate-500">{{ Auth::user()->role }} account</span>
            </a>
            <x-dropdown align="right" width="64" contentClasses="bg-white">
                <x-slot name="trigger">
                    <button class="group relative flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-indigo-500 to-violet-600 p-0.5 shadow-md shadow-indigo-600/20 transition duration-200 hover:scale-105 hover:shadow-lg hover:shadow-indigo-600/30 active:scale-95 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" aria-label="Open account menu">
                        <span class="flex h-full w-full items-center justify-center overflow-hidden rounded-full bg-indigo-50 text-xs font-extrabold text-indigo-700">
                            @if (Auth::user()->profile_photo_path)
                                <img src="{{ route('profile.photo.show', ['user' => Auth::id(), 'v' => Auth::user()->updated_at?->timestamp]) }}" alt="" class="h-full w-full object-cover">
                            @else
                                {{ \Illuminate\Support\Str::of(Auth::user()->name)->explode(' ')->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('') }}
                            @endif
                        </span>
                        <span class="absolute -bottom-0.5 -right-0.5 h-3 w-3 rounded-full border-2 border-white bg-emerald-500" aria-hidden="true"></span>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <a href="{{ route('profile.edit') }}" class="group relative block overflow-hidden bg-gradient-to-r from-[#1c1038] via-[#2a1454] to-[#160b2c] px-4 py-4 text-white transition hover:brightness-110 active:opacity-95" title="Go to profile settings">
                        <div class="pointer-events-none absolute inset-x-0 top-0 h-[2px] bg-gradient-to-r from-violet-400 via-fuchsia-400 to-amber-300 opacity-95" aria-hidden="true"></div>
                        <div class="pointer-events-none absolute -right-6 -top-6 h-20 w-20 rounded-full bg-fuchsia-500/25 blur-xl" aria-hidden="true"></div>
                        <div class="relative flex items-center gap-3">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 via-fuchsia-500 to-amber-400 p-[1.5px] shadow-md shadow-fuchsia-600/30 transition group-hover:scale-105">
                                <span class="flex h-full w-full items-center justify-center overflow-hidden rounded-[10px] bg-[#120926] text-sm font-extrabold text-amber-200">
                                    @if (Auth::user()->profile_photo_path)
                                        <img src="{{ route('profile.photo.show', ['user' => Auth::id(), 'v' => Auth::user()->updated_at?->timestamp]) }}" alt="" class="h-full w-full object-cover">
                                    @else
                                        {{ \Illuminate\Support\Str::of(Auth::user()->name)->explode(' ')->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('') }}
                                    @endif
                                </span>
                            </span>
                            <div class="min-w-0 flex-1">
                                <span class="inline-flex items-center gap-1 rounded-full border border-emerald-400/35 bg-emerald-500/15 px-2 py-0.5 text-[9px] font-extrabold uppercase tracking-wider text-emerald-300">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                    {{ Auth::user()->role }}
                                </span>
                                <p class="mt-1 truncate text-sm font-extrabold text-white">{{ Auth::user()->name }}</p>
                                <p class="truncate text-[11px] text-violet-200/85">{{ Auth::user()->email }}</p>
                            </div>
                            <svg class="h-4 w-4 shrink-0 text-amber-300/80 transition group-hover:translate-x-0.5 group-hover:text-amber-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m9 6 6 6-6 6" /></svg>
                        </div>
                    </a>

                    <div class="p-1.5">
                        <a href="{{ route($dashboardRoute) }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-indigo-50 hover:text-indigo-700">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-slate-500 transition group-hover:bg-indigo-100 group-hover:text-indigo-600">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10Z" /></svg>
                            </span>
                            <span>Dashboard</span>
                        </a>
                        <a href="{{ route('profile.edit') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-indigo-50 hover:text-indigo-700">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-slate-500 transition group-hover:bg-indigo-100 group-hover:text-indigo-600">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><circle cx="12" cy="8" r="4" stroke-width="1.8" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 21a8 8 0 0 1 16 0" /></svg>
                            </span>
                            <span>{{ __('Account settings') }}</span>
                        </a>
                        <a href="{{ route('notifications.index') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-indigo-50 hover:text-indigo-700">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-slate-500 transition group-hover:bg-indigo-100 group-hover:text-indigo-600">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9Zm-8 12h4" /></svg>
                            </span>
                            <span>Notifications</span>
                        </a>
                    </div>

                    <div class="border-t border-slate-100 p-1.5">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="group flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-semibold text-rose-600 transition hover:bg-rose-50 hover:text-rose-700">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-rose-50 text-rose-500 transition group-hover:bg-rose-100 group-hover:text-rose-600">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" /></svg>
                                </span>
                                <span>{{ __('Log out') }}</span>
                            </button>
                        </form>
                    </div>
                </x-slot>
            </x-dropdown>
        </div>
    </div>
</header>
