<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <x-realtime-greeting :name="Auth::user()->name" role="customer" />
            <div class="flex flex-wrap items-center gap-2.5">
                <button type="button" onclick="window.dispatchEvent(new CustomEvent('riderhub-open-ai'))" class="inline-flex items-center justify-center gap-2 rounded-xl border border-indigo-200 bg-white px-4 py-2.5 text-sm font-bold text-indigo-700 shadow-xs transition hover:-translate-y-0.5 hover:border-indigo-300 hover:bg-indigo-50">
                    <span>🎙️</span>
                    <span>Voice / AI Book</span>
                </button>
                <a href="{{ route('customer.bookings.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-600 px-5 py-2.5 text-sm font-extrabold text-white shadow-lg shadow-indigo-600/30 transition hover:-translate-y-0.5 hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 5v14m-7-7h14" /></svg>
                    New booking
                </a>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        @if (session('success'))
            <div role="status" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800 shadow-xs">{{ session('success') }}</div>
        @endif

        <section class="reveal-stagger grid gap-4 sm:grid-cols-2 xl:grid-cols-5" aria-label="Booking summary">
            <a href="{{ route('customer.bookings.index') }}" class="card-interactive group relative flex min-h-[152px] flex-col justify-between overflow-hidden rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-indigo-300 hover:shadow-lg hover:shadow-indigo-950/10">
                <span class="pointer-events-none absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-indigo-500 via-violet-500 to-indigo-400"></span>
                <div class="flex items-center justify-between">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-500/20"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2" /></svg></span>
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-slate-100 text-xs font-extrabold text-indigo-600 transition group-hover:translate-x-0.5 group-hover:bg-indigo-600 group-hover:text-white">→</span>
                </div>
                <div class="mt-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">All bookings</p>
                    <p class="mt-1 text-3xl font-black tabular-nums tracking-tight text-slate-950">{{ $totalBookings }}</p>
                    <p class="mt-1 text-xs font-medium text-slate-500">Total RiderHub activity</p>
                </div>
            </a>

            <a href="{{ route('customer.bookings.index', ['status' => 'accepted']) }}" class="card-interactive group relative flex min-h-[152px] flex-col justify-between overflow-hidden rounded-2xl border border-violet-200/80 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-violet-400 hover:shadow-lg hover:shadow-violet-950/15">
                <span class="pointer-events-none absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-violet-500 via-fuchsia-500 to-amber-400"></span>
                <div class="flex items-center justify-between">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-600 ring-1 ring-violet-500/25"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-4.5 7-11a7 7 0 1 0-14 0c0 6.5 7 11 7 11Z" /><circle cx="12" cy="10" r="2.5" /></svg></span>
                    <span class="inline-flex items-center gap-1 rounded-full bg-violet-50 px-2 py-0.5 text-[10px] font-extrabold text-violet-700">
                        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-violet-500"></span>
                        Live
                    </span>
                </div>
                <div class="mt-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-violet-600">In progress</p>
                    <p class="mt-1 text-3xl font-black tabular-nums tracking-tight text-slate-950">{{ $activeBookings }}</p>
                    <p class="mt-1 text-xs font-medium text-slate-500">Accepted or on the way</p>
                </div>
            </a>

            <a href="{{ route('customer.bookings.index', ['status' => 'completed']) }}" class="card-interactive group relative flex min-h-[152px] flex-col justify-between overflow-hidden rounded-2xl border border-emerald-200/80 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-emerald-400 hover:shadow-lg hover:shadow-emerald-950/15">
                <span class="pointer-events-none absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-emerald-500 to-teal-400"></span>
                <div class="flex items-center justify-between">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-500/25"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg></span>
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-50 text-xs font-extrabold text-emerald-600 transition group-hover:translate-x-0.5 group-hover:bg-emerald-600 group-hover:text-white">→</span>
                </div>
                <div class="mt-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-600">Completed</p>
                    <p class="mt-1 text-3xl font-black tabular-nums tracking-tight text-slate-950">{{ $completedBookings }}</p>
                    <p class="mt-1 text-xs font-medium text-slate-500">Trips &amp; deliveries finished</p>
                </div>
            </a>

            <a href="{{ route('customer.bookings.create') }}" class="card-interactive group relative flex min-h-[152px] flex-col justify-between overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 via-violet-600 to-fuchsia-600 p-5 text-white shadow-lg shadow-violet-700/30 transition hover:-translate-y-1 hover:brightness-110">
                <span class="pointer-events-none absolute -right-8 -top-8 h-28 w-28 rounded-full bg-white/15 blur-2xl" aria-hidden="true"></span>
                <span class="pointer-events-none absolute -bottom-8 -left-6 h-24 w-24 rounded-full bg-amber-300/20 blur-2xl" aria-hidden="true"></span>
                <div class="relative flex items-center justify-between">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/20 ring-1 ring-white/30 backdrop-blur-sm">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 5v14m-7-7h14" /></svg>
                    </span>
                    <span class="rounded-full bg-white/20 px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-amber-200">Fast Book</span>
                </div>
                <div class="relative mt-4">
                    <span class="block text-base font-extrabold tracking-tight text-white">Where to next?</span>
                    <span class="mt-1 inline-flex items-center gap-1 text-xs font-semibold text-indigo-100">Book a ride or delivery <span class="inline-block transition group-hover:translate-x-1" aria-hidden="true">→</span></span>
                </div>
            </a>

            @if ($bookingToRate)
                <a href="{{ route('customer.bookings.show', $bookingToRate) }}" class="card-interactive group relative flex min-h-[152px] flex-col justify-between overflow-hidden rounded-2xl border border-amber-300/80 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <span class="pointer-events-none absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-amber-400 to-orange-500"></span>
                    <div class="flex items-center justify-between">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-amber-400/30">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="m10 1.8 2.45 4.97 5.48.8-3.97 3.87.94 5.46L10 14.32l-4.9 2.58.94-5.46L2.07 7.57l5.48-.8L10 1.8Z" /></svg>
                        </span>
                        <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-extrabold text-amber-800">Action</span>
                    </div>
                    <div class="mt-4">
                        <span class="block text-sm font-extrabold text-slate-950">Leave a review</span>
                        <span class="mt-1 block text-xs font-medium text-amber-700">Rate &amp; tip your rider <span class="inline-block transition group-hover:translate-x-1" aria-hidden="true">→</span></span>
                    </div>
                </a>
            @else
                <article class="relative flex min-h-[152px] flex-col justify-between overflow-hidden rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm">
                    <span class="pointer-events-none absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-emerald-400 to-cyan-400"></span>
                    <div class="flex items-center justify-between">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-500/20">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.25 7.31a1 1 0 0 1-1.42.004l-3.75-3.75a1 1 0 0 1 1.414-1.414l3.04 3.04 6.544-6.598a1 1 0 0 1 1.416-.006Z" clip-rule="evenodd" /></svg>
                        </span>
                        <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-extrabold text-emerald-700">Up to date</span>
                    </div>
                    <div class="mt-4">
                        <span class="block text-sm font-extrabold text-slate-950">All caught up</span>
                        <span class="mt-1 block text-xs font-medium text-slate-500">Reviews appear after completed trips.</span>
                    </div>
                </article>
            @endif
        </section>

        <section class="relative overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm">
            <span class="pointer-events-none absolute inset-x-0 top-0 h-0.5 bg-gradient-to-r from-indigo-500 via-violet-500 to-fuchsia-500"></span>
            <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h2 class="text-base font-extrabold text-slate-950">Recent bookings</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Keep an eye on your latest rides and deliveries in Misamis Oriental.</p>
                </div>
                <a href="{{ route('customer.bookings.index') }}" class="inline-flex items-center gap-1 rounded-xl bg-indigo-50 px-3 py-1.5 text-xs font-extrabold text-indigo-700 transition hover:bg-indigo-100">View all bookings <span aria-hidden="true">→</span></a>
            </div>

            @if ($bookings->isEmpty())
                <div class="px-6 py-12 text-center">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-500/20">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M5 17h2m10 0h2M7 17l2-6h6l2 6m-8-6 1-3h4l1 3M5 17a2 2 0 1 0 4 0m6 0a2 2 0 1 0 4 0" /></svg>
                    </span>
                    <h3 class="mt-4 text-base font-extrabold text-slate-900">Your first trip is one click away</h3>
                    <p class="mx-auto mt-1.5 max-w-sm text-xs leading-5 text-slate-500">Create a booking or use RiderHub Voice AI and we’ll track your trip live right here.</p>
                    <a href="{{ route('customer.bookings.create') }}" class="mt-5 inline-flex rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-2.5 text-xs font-extrabold text-white shadow-md shadow-indigo-600/25 transition hover:brightness-110">Create your first booking</a>
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($bookings as $booking)
                        <article class="flex flex-col gap-4 px-5 py-4 transition hover:bg-slate-50/70 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                            <div class="flex min-w-0 items-start gap-3.5">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl ring-1 {{ $booking->type === 'delivery' ? 'bg-amber-50 text-amber-600 ring-amber-400/30' : 'bg-indigo-50 text-indigo-600 ring-indigo-400/30' }}">
                                    @if ($booking->type === 'delivery')
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Zm-7.5 4.5L12 12l7.5-4.5M12 12v9" /></svg>
                                    @else
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 17h2m10 0h2M7 17l2-6h6l2 6m-8-6 1-3h4l1 3M5 17a2 2 0 1 0 4 0m6 0a2 2 0 1 0 4 0" /></svg>
                                    @endif
                                </span>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-sm font-extrabold text-slate-900">{{ ucfirst($booking->type) }} <span class="font-mono text-xs font-semibold text-slate-400">#{{ $booking->id }}</span></h3>
                                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-extrabold {{ match ($booking->status) { 'completed' => 'bg-emerald-50 text-emerald-700', 'cancelled' => 'bg-rose-50 text-rose-700', 'accepted', 'picked_up' => 'bg-indigo-50 text-indigo-700', default => 'bg-amber-50 text-amber-700' } }}">{{ str_replace('_', ' ', ucfirst($booking->status)) }}</span>
                                    </div>
                                    <p class="mt-1 truncate text-sm font-medium text-slate-700">{{ $booking->pickup_address }} <span class="font-bold text-indigo-500">→</span> {{ $booking->dropoff_address }}</p>
                                    <p class="mt-1 text-xs font-medium text-slate-400">{{ $booking->created_at?->timezone('Asia/Manila')->format('M j, Y · g:i A') ?? '—' }} PHT</p>
                                </div>
                            </div>
                            <div class="flex items-center justify-between gap-3 sm:justify-end">
                                <span class="rounded-xl bg-slate-100 px-3 py-1.5 text-sm font-black tabular-nums text-slate-900">₱{{ number_format($booking->fare, 2) }}</span>
                                <a href="{{ route('customer.bookings.show', $booking) }}" class="inline-flex items-center gap-1 rounded-xl bg-indigo-600 px-3.5 py-2 text-xs font-extrabold text-white shadow-xs transition hover:bg-indigo-700">Details →</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="card-interactive relative overflow-hidden rounded-2xl border border-slate-200/90 bg-white p-6 shadow-sm">
            <span class="pointer-events-none absolute inset-x-0 top-0 h-0.5 bg-gradient-to-r from-violet-500 via-indigo-500 to-amber-400"></span>
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-extrabold text-slate-950">Your 7-Day Trip Activity</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Rides vs. package deliveries you booked over the last 7 days.</p>
                </div>
                <a href="{{ route('customer.bookings.index') }}" class="rounded-xl bg-indigo-50 px-3 py-1.5 text-xs font-extrabold text-indigo-700 transition hover:bg-indigo-100">Full history →</a>
            </div>
            <div class="relative mt-5 h-56">
                <canvas id="customer-activity-chart"></canvas>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (!window.Chart) return;
            const isDark = document.documentElement.dataset.theme === 'dark';
            const tickColor = isDark ? '#94a3b8' : '#64748b';
            const gridColor = isDark ? 'rgba(51,65,85,0.45)' : 'rgba(226,232,240,0.8)';
            const data = @json($activityChart);
            const canvas = document.getElementById('customer-activity-chart');
            if (!canvas) return;
            new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: data.labels,
                    datasets: [
                        { label: 'Rides', data: data.rides, backgroundColor: 'rgba(79, 70, 229, 0.85)', borderRadius: 8 },
                        { label: 'Deliveries', data: data.deliveries, backgroundColor: 'rgba(245, 158, 11, 0.85)', borderRadius: 8 },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { labels: { color: tickColor, usePointStyle: true } } },
                    scales: {
                        x: { ticks: { color: tickColor }, grid: { display: false } },
                        y: { beginAtZero: true, ticks: { precision: 0, color: tickColor }, grid: { color: gridColor } },
                    },
                },
            });
        });
    </script>
</x-app-layout>
