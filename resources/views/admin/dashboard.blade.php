<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <x-realtime-greeting :name="Auth::user()->name" role="admin">
                <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-[11px] font-bold text-indigo-700">Operations overview</span>
            </x-realtime-greeting>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.database.index') }}" class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-indigo-200 bg-white px-3.5 py-2.5 text-sm font-bold text-indigo-700 shadow-xs transition hover:-translate-y-0.5 hover:bg-indigo-50">
                    🗄️ Live DB
                </a>
                <a href="{{ route('admin.bookings.export.pdf') }}" target="_blank" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 shadow-xs transition hover:-translate-y-0.5 hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M6 14h12v8H6v-8Z" /></svg>
                    Export PDF
                </a>
                <a href="{{ route('admin.bookings.index') }}" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-indigo-600 via-violet-600 to-indigo-700 px-4 py-2.5 text-sm font-extrabold text-white shadow-lg shadow-indigo-600/30 transition hover:-translate-y-0.5 hover:brightness-110">Manage bookings</a>
                <form method="POST"
                      action="{{ route('admin.reset-test-data') }}"
                      data-confirm-title="Reset all test bookings?"
                      data-confirm-message="This clears all bookings, payments, chats, ratings, and notifications so the next booking starts fresh at #1. All user accounts (Admin, Rider, Customer) stay safe."
                      data-confirm-button="Yes, reset to #1"
                      data-confirm-tone="danger">
                    @csrf
                    <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-sm font-bold text-rose-700 shadow-xs transition hover:-translate-y-0.5 hover:bg-rose-100">
                        Reset Test Data
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-8 px-4 py-8 sm:px-6 lg:px-8">
        @if (session('success'))
            <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-bold text-rose-800">{{ session('error') }}</div>
        @endif

        <section class="reveal-stagger grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Platform metrics">
            <a href="{{ route('admin.bookings.index') }}" class="card-interactive group relative block overflow-hidden rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm transition hover:-translate-y-1">
                <span class="pointer-events-none absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-indigo-500 to-violet-500"></span>
                <div class="flex items-center justify-between">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-500/20"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" /></svg></span>
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-slate-100 text-xs font-extrabold text-indigo-600 transition group-hover:translate-x-0.5 group-hover:bg-indigo-600 group-hover:text-white">→</span>
                </div>
                <p class="mt-3.5 text-xs font-bold uppercase tracking-wider text-slate-500">Total bookings</p>
                <p class="mt-1 text-3xl font-black tabular-nums tracking-tight text-slate-950">{{ number_format($totalBookings) }}</p>
                <p class="mt-1 text-xs font-medium text-slate-500">All ride and delivery requests</p>
            </a>
            <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="card-interactive group relative block overflow-hidden rounded-2xl border border-amber-200/80 bg-white p-5 shadow-sm transition hover:-translate-y-1">
                <span class="pointer-events-none absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-amber-400 to-orange-500"></span>
                <div class="flex items-center justify-between">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-amber-400/25"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z" /></svg></span>
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-amber-50 text-xs font-extrabold text-amber-600 transition group-hover:translate-x-0.5 group-hover:bg-amber-500 group-hover:text-white">→</span>
                </div>
                <p class="mt-3.5 text-xs font-bold uppercase tracking-wider text-amber-600">Awaiting a rider</p>
                <p class="mt-1 text-3xl font-black tabular-nums tracking-tight text-slate-950">{{ number_format($pendingBookings) }}</p>
                <p class="mt-1 text-xs font-medium text-slate-500">Pending assignments</p>
            </a>
            <a href="{{ route('admin.bookings.index', ['status' => 'accepted']) }}" class="card-interactive group relative block overflow-hidden rounded-2xl border border-violet-200/80 bg-white p-5 shadow-sm transition hover:-translate-y-1">
                <span class="pointer-events-none absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-violet-500 to-indigo-500"></span>
                <div class="flex items-center justify-between">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-600 ring-1 ring-violet-500/25"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-4.5 7-11a7 7 0 1 0-14 0c0 6.5 7 11 7 11Z" /><circle cx="12" cy="10" r="2.5" /></svg></span>
                    <span class="inline-flex items-center gap-1 rounded-full bg-violet-50 px-2 py-0.5 text-[10px] font-extrabold text-violet-700"><span class="h-1.5 w-1.5 animate-pulse rounded-full bg-violet-500"></span>Live</span>
                </div>
                <p class="mt-3.5 text-xs font-bold uppercase tracking-wider text-violet-600">Active trips</p>
                <p class="mt-1 text-3xl font-black tabular-nums tracking-tight text-slate-950">{{ number_format($activeBookings) }}</p>
                <p class="mt-1 text-xs font-medium text-slate-500">Accepted or picked up</p>
            </a>
            <a href="{{ route('admin.bookings.index', ['status' => 'completed']) }}" class="card-interactive group relative block overflow-hidden rounded-2xl border border-emerald-100 bg-emerald-50/70 p-5 shadow-sm">
                <span class="pointer-events-none absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-emerald-500 to-teal-400"></span>
                <div class="flex items-center justify-between">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-600/15 text-emerald-700"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg></span>
                    <span class="text-xs font-bold text-emerald-700 transition group-hover:translate-x-0.5">→</span>
                </div>
                <p class="mt-3 text-sm font-medium text-emerald-700">Completed fare volume</p>
                <p class="mt-1 text-3xl font-extrabold text-emerald-950">₱{{ number_format($completedRevenue, 2) }}</p>
                <p class="mt-1 text-xs text-emerald-700/80">{{ number_format($completedBookings) }} completed bookings</p>
            </a>
        </section>

        <!-- Live Fleet Command Center Map -->
        <section class="overflow-hidden rounded-2xl border border-indigo-100 bg-white shadow-sm" aria-label="Live Fleet Command Center">
            <div class="relative flex flex-wrap items-center justify-between gap-3 overflow-hidden border-b border-white/10 bg-gradient-to-r from-[#1c1038] via-[#2a1454] to-[#160b2c] px-5 py-4 text-white sm:px-6">
                <div class="pointer-events-none absolute inset-x-0 top-0 h-[2px] bg-gradient-to-r from-violet-400 via-fuchsia-400 to-amber-300 opacity-95" aria-hidden="true"></div>
                <div class="flex items-center gap-3">
                    <span class="relative flex h-3 w-3 shrink-0">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-300 opacity-75"></span>
                        <span class="relative inline-flex h-3 w-3 rounded-full bg-emerald-400"></span>
                    </span>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-widest text-indigo-100">Misamis Oriental Operations</p>
                        <h2 class="text-lg font-extrabold text-white">Live Fleet Command Center</h2>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
                    <button
                        type="button"
                        id="admin-map-3d-toggle"
                        aria-pressed="false"
                        class="inline-flex items-center gap-1.5 rounded-full border border-white/25 bg-white/15 px-3 py-1 text-white backdrop-blur-sm transition hover:bg-white/25 active:scale-95"
                        title="Switch between 2D Flat and 3D Tilted Navigation View"
                    >
                        <span id="admin-map-3d-label">🧊 3D View</span>
                    </button>
                    <span id="fleet-count-pill" class="rounded-full bg-white/15 px-3 py-1 text-indigo-50 backdrop-blur-sm">Syncing live fleet…</span>
                    <span id="fleet-updated-pill" class="rounded-full bg-white/10 px-2.5 py-1 text-indigo-100">10s auto-refresh</span>
                </div>
            </div>
            <div id="admin-fleet-map-stage" class="riderhub-map-3d-stage h-80 w-full sm:h-96">
                <div class="riderhub-map-3d-horizon" aria-hidden="true"></div>
                <div class="riderhub-map-3d-viewport">
                    <div id="admin-fleet-map" class="h-full w-full bg-slate-100" aria-label="Live map of active RiderHub trips and riders"></div>
                </div>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 bg-slate-50 px-5 py-2.5 text-xs text-slate-600 sm:px-6">
                <div class="flex flex-wrap items-center gap-4">
                    <span class="inline-flex items-center gap-1.5 font-semibold"><span class="h-2.5 w-2.5 rounded-full bg-indigo-600"></span>Active Rider GPS</span>
                    <span class="inline-flex items-center gap-1.5 font-semibold"><span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>Active Trip Pickup</span>
                    <span class="inline-flex items-center gap-1.5 font-semibold"><span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>Pending Request</span>
                </div>
                <span class="text-[11px] text-slate-400">Click any pin for booking &amp; rider details</span>
            </div>
        </section>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const mapEl = document.getElementById('admin-fleet-map');
                if (!mapEl || !window.L) return;

                const map = L.map('admin-fleet-map').setView([8.5378, 124.7536], 12);
                const adminLayers = {
                    'Street Map': L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
                        attribution: 'Tiles &copy; Esri',
                        maxZoom: 19,
                    }),
                    'Satellite': L.layerGroup([
                        L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                            attribution: 'Tiles &copy; Esri',
                            maxZoom: 19,
                        }),
                        L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Transportation/MapServer/tile/{z}/{y}/{x}', { maxZoom: 19 }),
                        L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', { maxZoom: 19 }),
                    ]),
                    'OpenStreetMap': L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap contributors',
                        maxZoom: 19,
                    }),
                };
                adminLayers['Street Map'].addTo(map);
                L.control.layers(adminLayers, null, { position: 'topright' }).addTo(map);

                const fleetStage = document.getElementById('admin-fleet-map-stage');
                const fleet3dBtn = document.getElementById('admin-map-3d-toggle');
                const fleet3dLabel = document.getElementById('admin-map-3d-label');
                const applyAdmin3d = (enabled) => {
                    if (!fleetStage || !fleet3dBtn || !fleet3dLabel) return;
                    fleetStage.classList.toggle('is-3d', enabled);
                    fleet3dBtn.setAttribute('aria-pressed', enabled ? 'true' : 'false');
                    fleet3dLabel.textContent = enabled ? '🗺️ 2D Flat' : '🧊 3D View';
                    fleet3dBtn.classList.toggle('bg-amber-400', enabled);
                    fleet3dBtn.classList.toggle('text-slate-950', enabled);
                    fleet3dBtn.classList.toggle('border-amber-300', enabled);
                    fleet3dBtn.classList.toggle('bg-white/15', !enabled);
                    fleet3dBtn.classList.toggle('text-white', !enabled);
                    try { localStorage.setItem('riderhub_admin_map_3d', enabled ? '1' : '0'); } catch {}
                    setTimeout(() => map.invalidateSize(), 360);
                };
                try {
                    if (localStorage.getItem('riderhub_admin_map_3d') === '1') applyAdmin3d(true);
                } catch {}
                fleet3dBtn?.addEventListener('click', () => {
                    applyAdmin3d(!fleetStage?.classList.contains('is-3d'));
                });

                const layerGroup = L.layerGroup().addTo(map);
                const countPill = document.getElementById('fleet-count-pill');
                const updatedPill = document.getElementById('fleet-updated-pill');

                const dotIcon = (color) => L.divIcon({
                    className: 'riderhub-fleet-dot',
                    html: `<div style="width:14px;height:14px;border-radius:9999px;background:${color};border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,0.35);"></div>`,
                    iconSize: [14, 14],
                    iconAnchor: [7, 7],
                });

                const refreshFleet = async () => {
                    try {
                        const res = await fetch(@js(route('admin.fleet.live')), { headers: { 'Accept': 'application/json' } });
                        if (!res.ok) return;
                        const data = await res.json();
                        layerGroup.clearLayers();

                        const trips = data.trips || [];
                        trips.forEach((t) => {
                            const isPending = t.status === 'pending';
                            const popup = `<div style="font-size:12px;line-height:1.45;"><strong>#${t.id} · ${t.type}</strong> (${t.status.replace('_', ' ')})<br>Customer: ${t.customer}<br>${t.rider ? `Rider: ${t.rider}${t.plate ? ` (${t.plate})` : ''}<br>` : ''}Route: ${t.pickup_address} → ${t.dropoff_address}<br><strong>${t.fare}</strong></div>`;

                            L.marker([t.pickup_lat, t.pickup_lng], { icon: dotIcon(isPending ? '#f59e0b' : '#10b981') })
                                .bindPopup(popup)
                                .addTo(layerGroup);

                            if (!isPending && t.rider_lat && t.rider_lng) {
                                L.marker([t.rider_lat, t.rider_lng], { icon: dotIcon('#4f46e5') })
                                    .bindPopup(`<strong>🏍 Live Rider: ${t.rider || 'Rider'}</strong><br>Trip #${t.id} · ${t.fare}`)
                                    .addTo(layerGroup);
                                L.polyline([[t.rider_lat, t.rider_lng], [t.dropoff_lat, t.dropoff_lng]], { color: '#6366f1', weight: 3, dashArray: '6,6', opacity: 0.7 }).addTo(layerGroup);
                            }
                        });

                        if (countPill) countPill.textContent = `${trips.length} Live Trip(s) · ${data.online_riders ?? 0} Online Rider(s)`;
                        if (updatedPill && data.timestamp_pht) updatedPill.textContent = `Updated ${data.timestamp_pht}`;
                    } catch {}
                };

                refreshFleet();
                setInterval(refreshFleet, 10000);
            });
        </script>

        <section class="grid gap-6 lg:grid-cols-[1.35fr_0.65fr]" aria-label="Platform analytics">
            <article class="card-interactive rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="text-lg font-bold text-slate-950">7-Day Bookings &amp; Fare Volume</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Daily trip requests and completed fare totals across Tagoloan.</p>
                    </div>
                    <a href="{{ route('admin.bookings.index') }}" class="rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-bold text-indigo-700 transition hover:bg-indigo-100">View report →</a>
                </div>
                <div class="relative mt-5 h-64">
                    <canvas id="admin-daily-chart"></canvas>
                </div>
            </article>

            <article class="card-interactive rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-950">Booking Status Breakdown</h2>
                <p class="mt-0.5 text-xs text-slate-500">Click any slice to filter bookings by status.</p>
                <div class="relative mt-5 h-64">
                    <canvas id="admin-status-chart"></canvas>
                </div>
            </article>
        </section>

        <section class="grid gap-6 lg:grid-cols-[0.8fr_1.2fr]">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-950">Platform users</h2>
                <p class="mt-1 text-sm text-slate-500">Registered accounts by service role.</p>
                <div class="mt-6 space-y-5">
                    <a href="{{ route('admin.users.index', ['role' => 'customer']) }}" class="block rounded-xl p-2 -mx-2 transition hover:bg-slate-50">
                        <div class="flex justify-between text-sm"><span class="font-semibold text-slate-700">Customers →</span><span class="font-bold text-slate-950">{{ number_format($totalCustomers) }}</span></div>
                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-indigo-600" style="width: {{ ($totalCustomers + $totalRiders) > 0 ? max(6, round($totalCustomers / ($totalCustomers + $totalRiders) * 100)) : 0 }}%"></div></div>
                    </a>
                    <a href="{{ route('admin.users.index', ['role' => 'rider']) }}" class="block rounded-xl p-2 -mx-2 transition hover:bg-slate-50">
                        <div class="flex justify-between text-sm"><span class="font-semibold text-slate-700">Riders →</span><span class="font-bold text-slate-950">{{ number_format($totalRiders) }}</span></div>
                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-amber-400" style="width: {{ ($totalCustomers + $totalRiders) > 0 ? max(6, round($totalRiders / ($totalCustomers + $totalRiders) * 100)) : 0 }}%"></div></div>
                    </a>
                </div>
                <div class="mt-6 rounded-xl bg-slate-50 p-4 text-sm leading-6 text-slate-600">
                    Completed fare volume is calculated from completed bookings; it is not a payout or payment-provider reconciliation.
                </div>
            </article>

            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-5 sm:px-6">
                    <div><h2 class="text-lg font-bold text-slate-950">Latest bookings</h2><p class="mt-1 text-sm text-slate-500">A real-time snapshot of recent platform activity.</p></div>
                    <a href="{{ route('admin.bookings.index') }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-800">View all</a>
                </div>
                @if ($recentBookings->isEmpty())
                    <div class="px-6 py-10 text-center text-sm text-slate-500">No bookings have been created yet.</div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach ($recentBookings as $booking)
                            <div class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-slate-900">{{ $booking->customer->name }} <span class="font-normal text-slate-400">· {{ ucfirst($booking->type) }}</span></p>
                                    <p class="mt-1 truncate text-xs text-slate-500">{{ $booking->pickup_address }} → {{ $booking->dropoff_address }}</p>
                                </div>
                                <div class="flex shrink-0 flex-wrap items-center gap-3 sm:justify-end">
                                    @if ($booking->status === 'pending' && ! $booking->rider_id && isset($availableRiders) && $availableRiders->isNotEmpty())
                                        <form method="POST" action="{{ route('admin.bookings.assign', $booking) }}" class="flex items-center gap-1.5">
                                            @csrf
                                            <select name="rider_id" required aria-label="Assign rider" class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                                <option value="">Dispatch rider…</option>
                                                @foreach ($availableRiders as $availRider)
                                                    <option value="{{ $availRider->id }}">{{ $availRider->name }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="rounded-lg bg-indigo-600 px-2.5 py-1 text-xs font-bold text-white transition hover:bg-indigo-700">Assign</button>
                                        </form>
                                    @endif
                                    <div class="text-right">
                                        <p class="text-sm font-bold text-slate-900">₱{{ number_format($booking->fare, 2) }}</p>
                                        <span class="text-xs font-semibold capitalize text-slate-500">{{ str_replace('_', ' ', $booking->status) }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </article>
        </section>

        @if (isset($topRiders) && $topRiders->isNotEmpty())
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4 sm:px-6">
                    <div>
                        <h2 class="text-base font-bold text-slate-950">Top Performing Riders Leaderboard</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Ranked by completed trips, fare volume, and customer rating across Misamis Oriental.</p>
                    </div>
                    <a href="{{ route('admin.users.index', ['role' => 'rider']) }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">All riders →</a>
                </div>
                <div class="grid divide-y divide-slate-100 sm:grid-cols-2 sm:divide-x sm:divide-y-0 lg:grid-cols-3">
                    @foreach ($topRiders->take(3) as $idx => $topRider)
                        <div class="flex items-center justify-between gap-3 p-5">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-xs font-extrabold text-indigo-700">#{{ $idx + 1 }}</span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-slate-900">{{ $topRider->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $topRider->completed_trips_count }} completed · ★ {{ $topRider->rating_avg ? number_format((float) $topRider->rating_avg, 1) : 'New' }}</p>
                                </div>
                            </div>
                            <span class="shrink-0 rounded-xl bg-emerald-50 px-3 py-1.5 text-xs font-extrabold text-emerald-700">₱{{ number_format((float) ($topRider->completed_fare_sum ?? 0), 2) }}</span>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Reported Users & Anti-Troll Moderation -->
        <section id="reported-users" class="scroll-mt-24 overflow-hidden rounded-2xl border border-rose-200/80 bg-white shadow-sm" aria-label="Reported users moderation">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-5 py-4 sm:px-6">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-base font-bold text-slate-950">🚩 Reported Users &amp; Anti-Troll Moderation</h2>
                        @if (($openReports ?? collect())->count() > 0)
                            <span class="rounded-full bg-rose-100 px-2.5 py-0.5 text-[11px] font-extrabold text-rose-700">{{ $openReports->count() }} open</span>
                        @endif
                    </div>
                    <p class="mt-0.5 text-xs text-slate-500">Detect prank/troll accounts. 3 reports auto-suspend an account; admins can suspend or restore anytime.</p>
                </div>
                <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-bold text-amber-800">3-Strike Auto-Suspend</span>
            </div>

            @if (($openReports ?? collect())->isEmpty() && ($suspendedUsers ?? collect())->isEmpty())
                <div class="px-6 py-7 text-center text-xs text-slate-400">No open user reports or suspended accounts right now. Community is clean! ✅</div>
            @else
                @if (($openReports ?? collect())->isNotEmpty())
                    <ul class="divide-y divide-slate-100">
                        @foreach ($openReports as $rep)
                            <li class="flex flex-col gap-3 px-5 py-4 text-xs sm:flex-row sm:items-center sm:justify-between sm:px-6">
                                <div class="min-w-0 space-y-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="rounded-md bg-rose-100 px-2 py-0.5 font-extrabold text-rose-700">{{ $rep->reason }}</span>
                                        <span class="font-bold text-slate-900">Reported: {{ $rep->reportedUser?->name ?? 'User' }} ({{ ucfirst($rep->reportedUser?->role ?? 'user') }})</span>
                                        <span class="text-slate-400">· Booking #{{ $rep->booking_id }}</span>
                                    </div>
                                    <p class="text-slate-500">
                                        Filed by <span class="font-semibold text-slate-700">{{ $rep->reporter?->name ?? 'User' }}</span>
                                        @if ($rep->details) — "{{ $rep->details }}" @endif
                                        · {{ $rep->created_at?->timezone('Asia/Manila')->format('M j, g:i A') }}
                                    </p>
                                </div>
                                <div class="flex shrink-0 flex-wrap items-center gap-2">
                                    <form method="POST" action="{{ route('admin.reports.suspend', $rep) }}">
                                        @csrf
                                        <button type="submit" class="rounded-xl bg-rose-600 px-3 py-1.5 text-xs font-extrabold text-white shadow-xs transition hover:bg-rose-700">Suspend Account</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.reports.dismiss', $rep) }}">
                                        @csrf
                                        <button type="submit" class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-bold text-slate-600 transition hover:bg-slate-50">Dismiss</button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif

                @if (($suspendedUsers ?? collect())->isNotEmpty())
                    <div class="border-t border-slate-100 bg-rose-50/40 px-5 py-3.5 sm:px-6">
                        <p class="text-[11px] font-extrabold uppercase tracking-wider text-rose-700">Currently Suspended Accounts ({{ $suspendedUsers->count() }})</p>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach ($suspendedUsers as $sus)
                                <form method="POST" action="{{ route('admin.users.unsuspend', $sus) }}" class="inline-flex items-center gap-2 rounded-xl border border-rose-200 bg-white px-3 py-1.5 text-xs shadow-xs">
                                    <span class="font-bold text-slate-800">{{ $sus->name }} <span class="font-normal text-slate-400">({{ ucfirst($sus->role) }})</span></span>
                                    <button type="submit" class="rounded-lg bg-emerald-600 px-2 py-0.5 text-[10px] font-extrabold text-white hover:bg-emerald-700">Restore</button>
                                </form>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif
        </section>

        <!-- Admin Activity & Audit Log -->
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" aria-label="Admin audit log">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4 sm:px-6">
                <div>
                    <h2 class="text-base font-bold text-slate-950">🛡️ Admin Activity &amp; Audit Log</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Accountability trail of recent dispatches, KYC updates, and admin actions (PHT).</p>
                </div>
                <span class="rounded-full bg-indigo-50 px-2.5 py-1 text-[11px] font-bold text-indigo-700">Live Trail</span>
            </div>
            @if (($recentActivityLogs ?? collect())->isEmpty())
                <div class="px-6 py-8 text-center text-xs text-slate-400">No admin actions recorded yet. Dispatches, account edits, and resets will appear here.</div>
            @else
                <ul class="divide-y divide-slate-100">
                    @foreach ($recentActivityLogs as $log)
                        <li class="flex flex-col gap-1 px-5 py-3.5 text-xs sm:flex-row sm:items-center sm:justify-between sm:px-6">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-md bg-slate-100 px-2 py-0.5 font-mono text-[10px] font-extrabold text-indigo-700">{{ $log->action }}</span>
                                <span class="font-semibold text-slate-800">{{ $log->description }}</span>
                                <span class="text-slate-400">by {{ $log->admin?->name ?? 'Admin' }}</span>
                            </div>
                            <span class="shrink-0 text-[11px] font-medium text-slate-400">{{ $log->created_at?->timezone('Asia/Manila')->format('M j, g:i A') }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div>
                <h2 class="font-bold text-slate-950">People directory</h2>
                <p class="mt-1 text-sm text-slate-500">Search registered customers, riders, and administrator accounts.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.database.index') }}" class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-700">🗄️ Live Database</a>
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">Browse people</a>
            </div>
        </section>

        <!-- Encrypted Google OAuth 2.0 Settings -->
        @php
            $googleConfigured = filled(config('services.google.client_id'))
                || (\Illuminate\Support\Facades\Schema::hasTable('platform_settings') && \Illuminate\Support\Facades\DB::table('platform_settings')->where('key', 'google_client_id')->exists());
        @endphp
        <section x-data="{ openOauth: {{ $googleConfigured ? 'false' : 'true' }} }" class="overflow-hidden rounded-2xl border border-indigo-100 bg-white shadow-sm">
            <button type="button" @click="openOauth = !openOauth" class="flex w-full items-center justify-between gap-3 px-5 py-4 text-left sm:px-6">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-lg">🔐</span>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-bold text-slate-950">Google OAuth 2.0 Sign-In</h2>
                            <span class="rounded-full px-2.5 py-0.5 text-[10px] font-extrabold {{ $googleConfigured ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                                {{ $googleConfigured ? '● Connected (Encrypted)' : 'Not configured' }}
                            </span>
                        </div>
                        <p class="mt-0.5 text-xs text-slate-500">Credentials are encrypted at rest in the database (never exposed in GitHub).</p>
                    </div>
                </div>
                <span class="text-xs font-bold text-indigo-600" x-text="openOauth ? 'Hide ▲' : 'Configure ▼'"></span>
            </button>

            <form x-show="openOauth" x-cloak method="POST" action="{{ route('admin.settings.google-oauth') }}" class="space-y-4 border-t border-slate-100 bg-slate-50/60 px-5 py-5 sm:px-6">
                @csrf
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="google_client_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Google Client ID</label>
                        <input id="google_client_id" name="google_client_id" type="text" required placeholder="806444...apps.googleusercontent.com" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                    </div>
                    <div>
                        <label for="google_client_secret" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Google Client Secret</label>
                        <input id="google_client_secret" name="google_client_secret" type="password" required placeholder="GOCSPX-..." class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none">
                    </div>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-xs text-slate-500">Redirect URI: <code class="rounded bg-white px-1.5 py-0.5 font-mono text-[11px] text-indigo-700">{{ route('auth.google.callback') }}</code></p>
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-2.5 text-xs font-extrabold text-white shadow-sm transition hover:brightness-110">
                        Save &amp; Activate Google Sign-In
                    </button>
                </div>
            </form>
        </section>

        <!-- Encrypted PayMongo Payment Gateway Settings (GCash, GoTyme / QR Ph InstaPay, Maya, Card) -->
        @php
            $pmKey = (string) config('services.paymongo.secret_key', '');
            $pmIsLive = str_starts_with($pmKey, 'sk_live_');
            $pmConfigured = $pmKey !== '';
        @endphp
        <section x-data="{ openPaymongo: false }" class="overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-sm">
            <button type="button" @click="openPaymongo = !openPaymongo" class="flex w-full items-center justify-between gap-3 px-5 py-4 text-left sm:px-6">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-lg">💳</span>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-bold text-slate-950">PayMongo Payment Gateway (GCash · GoTyme QR Ph · Maya)</h2>
                            <span class="rounded-full px-2.5 py-0.5 text-[10px] font-extrabold {{ $pmIsLive ? 'bg-emerald-100 text-emerald-700' : ($pmConfigured ? 'bg-sky-100 text-sky-700' : 'bg-amber-100 text-amber-800') }}">
                                {{ $pmIsLive ? '● LIVE MODE (Real GCash / QR Ph)' : ($pmConfigured ? '● TEST MODE (Sandbox)' : 'Not configured') }}
                            </span>
                        </div>
                        <p class="mt-0.5 text-xs text-slate-500">Supports GCash, GoTyme / InstaPay Scan QR (QR Ph), Maya &amp; Cards. Keys are encrypted at rest in the database.</p>
                    </div>
                </div>
                <span class="text-xs font-bold text-emerald-600" x-text="openPaymongo ? 'Hide ▲' : 'Configure ▼'"></span>
            </button>

            <form x-show="openPaymongo" x-cloak method="POST" action="{{ route('admin.settings.paymongo') }}" class="space-y-4 border-t border-slate-100 bg-slate-50/60 px-5 py-5 sm:px-6">
                @csrf
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="paymongo_secret_key" class="block text-xs font-bold uppercase tracking-wider text-slate-600">PayMongo Secret Key (sk_test_ or sk_live_)</label>
                        <input id="paymongo_secret_key" name="paymongo_secret_key" type="password" required placeholder="sk_live_... or sk_test_..." class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none">
                    </div>
                    <div>
                        <label for="paymongo_webhook_secret" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Webhook Signing Secret <span class="font-normal text-slate-400">(optional)</span></label>
                        <input id="paymongo_webhook_secret" name="paymongo_webhook_secret" type="password" placeholder="whsk_..." class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none">
                    </div>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-xs text-slate-500">Webhook URL: <code class="rounded bg-white px-1.5 py-0.5 font-mono text-[11px] text-emerald-700">{{ route('webhooks.paymongo') }}</code></p>
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 px-5 py-2.5 text-xs font-extrabold text-white shadow-sm transition hover:brightness-110">
                        Save &amp; Activate PayMongo
                    </button>
                </div>
            </form>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (!window.Chart) return;
            const isDark = document.documentElement.dataset.theme === 'dark';
            const tickColor = isDark ? '#94a3b8' : '#64748b';
            const gridColor = isDark ? 'rgba(51,65,85,0.45)' : 'rgba(226,232,240,0.8)';
            const dailyData = @json($dailyChart);
            const statusData = @json($statusChart);
            const bookingsBaseUrl = @json(route('admin.bookings.index'));

            const dailyCanvas = document.getElementById('admin-daily-chart');
            if (dailyCanvas) {
                new Chart(dailyCanvas, {
                    type: 'bar',
                    data: {
                        labels: dailyData.labels,
                        datasets: [
                            {
                                label: 'Bookings',
                                data: dailyData.bookings,
                                backgroundColor: 'rgba(79, 70, 229, 0.85)',
                                borderRadius: 8,
                                yAxisID: 'y',
                            },
                            {
                                type: 'line',
                                label: 'Completed Fare (₱)',
                                data: dailyData.revenue,
                                borderColor: '#10b981',
                                backgroundColor: 'rgba(16, 185, 129, 0.15)',
                                tension: 0.35,
                                fill: true,
                                yAxisID: 'y1',
                            },
                        ],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { labels: { color: tickColor, usePointStyle: true } } },
                        scales: {
                            x: { ticks: { color: tickColor }, grid: { display: false } },
                            y: { beginAtZero: true, ticks: { precision: 0, color: tickColor }, grid: { color: gridColor } },
                            y1: { position: 'right', beginAtZero: true, ticks: { color: '#10b981', callback: (v) => `₱${v}` }, grid: { display: false } },
                        },
                    },
                });
            }

            const statusCanvas = document.getElementById('admin-status-chart');
            if (statusCanvas) {
                new Chart(statusCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: statusData.labels,
                        datasets: [{
                            data: statusData.counts,
                            backgroundColor: ['#f59e0b', '#6366f1', '#0ea5e9', '#10b981', '#f43f5e'],
                            borderWidth: 0,
                            hoverOffset: 8,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '64%',
                        plugins: { legend: { position: 'bottom', labels: { color: tickColor, usePointStyle: true, padding: 14 } } },
                        onClick: (_, elements) => {
                            if (!elements.length) return;
                            const key = statusData.keys[elements[0].index];
                            if (key) window.location.href = `${bookingsBaseUrl}?status=${encodeURIComponent(key)}`;
                        },
                    },
                });
            }
        });
    </script>
</x-app-layout>
