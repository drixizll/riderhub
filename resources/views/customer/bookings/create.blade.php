<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('customer.dashboard') }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50" aria-label="Back to dashboard">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 18-6-6 6-6" /></svg>
            </a>
            <div>
                <p class="text-sm font-semibold text-indigo-600">Customer workspace</p>
                <h1 class="mt-0.5 text-2xl font-extrabold tracking-tight text-slate-950">Create a booking</h1>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-6xl space-y-4 px-4 py-5 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-2 rounded-2xl border border-indigo-100 bg-indigo-50/70 px-4 py-3 text-xs leading-5 text-indigo-900 sm:text-sm">
            <span>Select your service and mark pickup &amp; drop-off points on the map, or drag either pin to fine-tune.</span>
            <button type="button" onclick="window.dispatchEvent(new CustomEvent('riderhub-open-ai'))" class="inline-flex shrink-0 items-center gap-1.5 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-3 py-1.5 text-xs font-extrabold text-white shadow-xs transition hover:brightness-110">
                🎙️ Voice / AI Auto-Book
            </button>
        </div>

        <!-- Dismissible Service Area Limitation Toast / Banner -->
        <div
            x-data="{ show: false, message: '' }"
            @riderhub-area-limit.window="message = $event.detail.message; show = true; clearTimeout($el._t); $el._t = setTimeout(() => show = false, 6500);"
            x-show="show"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            role="alert"
            class="flex items-start justify-between gap-3 rounded-2xl border border-amber-300 bg-amber-50 px-4 py-3.5 text-sm text-amber-950 shadow-md"
        >
            <div class="flex items-start gap-2.5">
                <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-xl bg-amber-400/25 text-base">📍</span>
                <div>
                    <p class="font-extrabold text-amber-950">Service Area Notice · Misamis Oriental Only</p>
                    <p class="mt-0.5 text-xs leading-5 text-amber-900" x-text="message"></p>
                </div>
            </div>
            <button type="button" @click="show = false" class="rounded-lg p-1 text-amber-700 hover:bg-amber-100" aria-label="Dismiss notice">✕</button>
        </div>

        @if ($errors->any())
            <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <p class="font-bold">Please check the booking details:</p>
                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('customer.bookings.store') }}" class="space-y-6 pb-20 lg:pb-6" id="booking-form" onsubmit="const btn = this.querySelector('button[type=submit]'); if (btn && !btn.disabled) { btn.disabled = true; btn.classList.add('opacity-75', 'cursor-wait'); btn.textContent = 'Confirming booking…'; }">
            @csrf

            <section class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
                <div class="space-y-5">
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="font-bold text-slate-950">Choose your route</h2>
                                <span class="inline-flex items-center gap-1 rounded-full bg-indigo-50 px-2.5 py-0.5 text-[11px] font-bold text-indigo-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    {{ $mapConfig['region_name'] ?? 'Misamis Oriental' }}
                                </span>
                            </div>
                            <p class="mt-1 text-xs text-slate-500">Click anywhere in Misamis Oriental or tap a quick location below to place the pin.</p>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" data-select-point="pickup" class="rounded-lg bg-indigo-50 px-3 py-2 text-xs font-bold text-indigo-700 ring-1 ring-indigo-200">Set pickup</button>
                            <button type="button" data-select-point="dropoff" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50">Set drop-off</button>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-1.5 border-b border-slate-100 bg-slate-50/70 px-5 py-2.5">
                        <span class="mr-1 text-[11px] font-semibold text-slate-400">Quick pins:</span>
                        <button type="button" data-quick-pin='{"name":"Tagoloan, Misamis Oriental","lat":8.5378,"lng":124.7536}' class="rounded-full border border-slate-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">Tagoloan</button>
                        <button type="button" data-quick-pin='{"name":"Cagayan de Oro City, Misamis Oriental","lat":8.4810,"lng":124.6498}' class="rounded-full border border-slate-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">Cagayan de Oro</button>
                        <button type="button" data-quick-pin='{"name":"Villanueva, Misamis Oriental","lat":8.5844,"lng":124.7775}' class="rounded-full border border-slate-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">Villanueva</button>
                        <button type="button" data-quick-pin='{"name":"Jasaan, Misamis Oriental","lat":8.6544,"lng":124.7535}' class="rounded-full border border-slate-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">Jasaan</button>
                        <button type="button" data-quick-pin='{"name":"Opol, Misamis Oriental","lat":8.5194,"lng":124.5720}' class="rounded-full border border-slate-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">Opol</button>
                        <button type="button" data-quick-pin='{"name":"El Salvador City, Misamis Oriental","lat":8.5633,"lng":124.5228}' class="rounded-full border border-slate-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">El Salvador</button>
                        <button type="button" data-quick-pin='{"name":"Balingasag, Misamis Oriental","lat":8.7436,"lng":124.7764}' class="rounded-full border border-slate-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">Balingasag</button>
                        <button type="button" data-quick-pin='{"name":"Gingoog City, Misamis Oriental","lat":8.8211,"lng":125.1003}' class="rounded-full border border-slate-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">Gingoog</button>
                    </div>
                    <div id="booking-map" class="h-64 w-full bg-slate-100 sm:h-80" aria-label="Interactive pickup and drop-off map for Misamis Oriental"></div>
                    <div class="flex flex-col gap-2 border-t border-slate-100 px-5 py-3 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
                        <span>Map data &copy; OpenStreetMap contributors</span>
                        <button type="button" id="use-current-location" class="inline-flex items-center gap-1.5 self-start font-bold text-indigo-600 hover:text-indigo-800 sm:self-auto">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><circle cx="12" cy="12" r="8" stroke-width="1.8" /><circle cx="12" cy="12" r="2" stroke-width="1.8" /><path stroke-linecap="round" stroke-width="1.8" d="M12 2v2m0 16v2M2 12h2m16 0h2" /></svg>
                            Use my current location
                        </button>
                    </div>
                </div>

                <!-- Pickup & Drop-off Point Inputs directly below the Map (with touch-scrollable MisOr suggestions) -->
                @php
                    $misOrOptions = [
                        // Tagoloan Barangays & Landmarks
                        ['name' => 'Poblacion, Tagoloan, Misamis Oriental', 'lat' => 8.5378, 'lng' => 124.7536],
                        ['name' => 'Tagoloan Municipal Hall, Poblacion, Tagoloan', 'lat' => 8.5382, 'lng' => 124.7540],
                        ['name' => 'Tagoloan Public Market, Tagoloan, Misamis Oriental', 'lat' => 8.5365, 'lng' => 124.7528],
                        ['name' => 'Tagoloan Community College (TCC), Baluarte, Tagoloan', 'lat' => 8.5389, 'lng' => 124.7568],
                        ['name' => 'Baluarte, Tagoloan, Misamis Oriental', 'lat' => 8.5450, 'lng' => 124.7640],
                        ['name' => 'Casinglot, Tagoloan, Misamis Oriental', 'lat' => 8.5267, 'lng' => 124.7574],
                        ['name' => 'Santa Cruz, Tagoloan, Misamis Oriental', 'lat' => 8.5415, 'lng' => 124.7495],
                        ['name' => 'Sta. Ana, Tagoloan, Misamis Oriental', 'lat' => 8.5553, 'lng' => 124.7706],
                        ['name' => 'Natumolan, Tagoloan, Misamis Oriental', 'lat' => 8.5320, 'lng' => 124.7710],
                        ['name' => 'Mohon, Tagoloan, Misamis Oriental', 'lat' => 8.5407, 'lng' => 124.7830],
                        ['name' => 'Gracia, Tagoloan, Misamis Oriental', 'lat' => 8.5290, 'lng' => 124.7485],
                        ['name' => 'Rosario, Tagoloan, Misamis Oriental', 'lat' => 8.5160, 'lng' => 124.7820],
                        ['name' => 'Sugbongcogon, Tagoloan, Misamis Oriental', 'lat' => 8.5495, 'lng' => 124.7455],
                        ['name' => 'Phividec Industrial Estate, Tagoloan, Misamis Oriental', 'lat' => 8.5620, 'lng' => 124.7750],
                        // Cagayan de Oro Barangays, Malls, Schools & Terminals
                        ['name' => 'Bugo, Cagayan de Oro, Misamis Oriental', 'lat' => 8.5082, 'lng' => 124.7530],
                        ['name' => 'Puerto, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4875, 'lng' => 124.7480],
                        ['name' => 'Agusan, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4820, 'lng' => 124.7310],
                        ['name' => 'Tablon, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4825, 'lng' => 124.7185],
                        ['name' => 'Cugman, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4765, 'lng' => 124.7025],
                        ['name' => 'Gusa, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4775, 'lng' => 124.6775],
                        ['name' => 'Lapasan, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4852, 'lng' => 124.6615],
                        ['name' => 'Agora Bus Terminal, Lapasan, Cagayan de Oro', 'lat' => 8.4876, 'lng' => 124.6584],
                        ['name' => 'USTP CDO, Lapasan, Cagayan de Oro', 'lat' => 8.4858, 'lng' => 124.6568],
                        ['name' => 'SM CDO Downtown, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4856, 'lng' => 124.6565],
                        ['name' => 'Limketkai Center, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4806, 'lng' => 124.6562],
                        ['name' => 'Centrio Ayala Mall, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4842, 'lng' => 124.6512],
                        ['name' => 'Gaisano City Mall, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4859, 'lng' => 124.6497],
                        ['name' => 'Divisoria, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4772, 'lng' => 124.6459],
                        ['name' => 'Xavier University (Ateneo de Cagayan), CDO', 'lat' => 8.4761, 'lng' => 124.6467],
                        ['name' => 'Northern Mindanao Medical Center (NMMC), CDO', 'lat' => 8.4819, 'lng' => 124.6476],
                        ['name' => 'Carmen, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4808, 'lng' => 124.6375],
                        ['name' => 'SM City CDO Uptown, Upper Carmen, CDO', 'lat' => 8.4547, 'lng' => 124.6238],
                        ['name' => 'Kauswagan, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4945, 'lng' => 124.6352],
                        ['name' => 'Bulua Bus Terminal, Cagayan de Oro, Misamis Oriental', 'lat' => 8.5112, 'lng' => 124.6095],
                        ['name' => 'Macasandig, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4638, 'lng' => 124.6455],
                        // Nearby Misamis Oriental Towns & Key Hubs
                        ['name' => 'Villanueva, Misamis Oriental', 'lat' => 8.5844, 'lng' => 124.7775],
                        ['name' => 'San Martin, Villanueva, Misamis Oriental', 'lat' => 8.5740, 'lng' => 124.7735],
                        ['name' => 'Jasaan, Misamis Oriental', 'lat' => 8.6544, 'lng' => 124.7535],
                        ['name' => 'Opol, Misamis Oriental', 'lat' => 8.5194, 'lng' => 124.5720],
                        ['name' => 'El Salvador City, Misamis Oriental', 'lat' => 8.5633, 'lng' => 124.5228],
                        ['name' => 'Alubijid, Misamis Oriental', 'lat' => 8.5706, 'lng' => 124.4750],
                        ['name' => 'Laguindingan Airport, Misamis Oriental', 'lat' => 8.6122, 'lng' => 124.4565],
                        ['name' => 'Claveria, Misamis Oriental', 'lat' => 8.6100, 'lng' => 124.8944],
                        ['name' => 'Balingasag, Misamis Oriental', 'lat' => 8.7436, 'lng' => 124.7764],
                        ['name' => 'Initao, Misamis Oriental', 'lat' => 8.4972, 'lng' => 124.3075],
                        ['name' => 'Naawan, Misamis Oriental', 'lat' => 8.4317, 'lng' => 124.2903],
                        ['name' => 'Manticao, Misamis Oriental', 'lat' => 8.4042, 'lng' => 124.2875],
                        ['name' => 'Gingoog City, Misamis Oriental', 'lat' => 8.8211, 'lng' => 125.1003],
                    ];
                @endphp
                <div class="grid gap-4 sm:grid-cols-2">
                    <article
                        x-data="{
                            open: false,
                            query: @js(old('pickup_address', request('pickup_address', ''))),
                            places: @js($misOrOptions),
                            get filtered() {
                                const q = (this.query || '').trim().toLowerCase();
                                const other = (document.getElementById('dropoff_address')?.value || '').trim().toLowerCase();
                                return this.places.filter(p => {
                                    const n = p.name.toLowerCase();
                                    if (other && n === other) return false;
                                    return !q || n.includes(q);
                                });
                            },
                            pick(p) {
                                const other = (document.getElementById('dropoff_address')?.value || '').trim().toLowerCase();
                                if (other && p.name.toLowerCase() === other) {
                                    window.dispatchEvent(new CustomEvent('riderhub-area-limit', { detail: { message: 'Pickup and Drop-off cannot be the same location. Please select a different pickup point.' } }));
                                    return;
                                }
                                this.query = p.name;
                                this.open = false;
                                window.dispatchEvent(new CustomEvent('riderhub-set-point', { detail: { name: 'pickup', lat: p.lat, lng: p.lng, address: p.name } }));
                            }
                        }"
                        @click.outside="open = false"
                        @riderhub-sync-address.window="if ($event.detail?.name === 'pickup') { query = $event.detail.address; open = false; }"
                        :class="open ? 'z-40' : 'z-10'"
                        class="relative rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
                    >
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-50 text-sm font-extrabold text-indigo-700">1</span>
                            <div><h2 class="font-bold text-slate-950">Pickup point</h2><p class="text-xs text-slate-500">Where should the rider meet you?</p></div>
                        </div>
                        <label for="pickup_address" class="mt-4 block text-sm font-semibold text-slate-700">Pickup address</label>
                        <div class="relative mt-2 flex gap-2">
                            <input type="text" id="pickup_address" name="pickup_address" x-model="query" @focus="open = true" @input="open = true" autocomplete="off" required maxlength="255" placeholder="e.g. Poblacion, Baluarte, Casinglot, Tagoloan"
                                   class="min-w-0 flex-1 rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                            <button type="button" data-geocode="pickup" class="shrink-0 rounded-xl border border-slate-200 px-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Find</button>

                            <div x-show="open && filtered.length" x-cloak class="absolute left-0 right-0 top-full z-50 mt-1.5 max-h-60 overflow-y-auto overscroll-contain touch-pan-y rounded-xl border border-indigo-300 bg-white p-1.5 shadow-2xl">
                                <template x-for="p in filtered" :key="p.name">
                                    <button type="button" @mousedown.prevent="pick(p)" @click="pick(p)" class="flex w-full items-center gap-2 rounded-lg px-3 py-2.5 text-left text-xs font-semibold text-slate-700 transition hover:bg-indigo-50 hover:text-indigo-700">
                                        <span class="text-indigo-500">📍</span>
                                        <span class="truncate" x-text="p.name"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                        <x-input-error :messages="$errors->get('pickup_address')" class="mt-2" />
                        <input type="hidden" id="pickup_lat" name="pickup_lat" value="{{ old('pickup_lat', request('pickup_lat', $mapConfig['default_pickup']['lat'] ?? 8.5378)) }}">
                        <input type="hidden" id="pickup_lng" name="pickup_lng" value="{{ old('pickup_lng', request('pickup_lng', $mapConfig['default_pickup']['lng'] ?? 124.7536)) }}">
                        <p data-coordinates="pickup" class="mt-3 text-xs text-slate-400"></p>
                    </article>

                    <article
                        x-data="{
                            open: false,
                            query: @js(old('dropoff_address', request('dropoff_address', ''))),
                            places: @js($misOrOptions),
                            get filtered() {
                                const q = (this.query || '').trim().toLowerCase();
                                const other = (document.getElementById('pickup_address')?.value || '').trim().toLowerCase();
                                return this.places.filter(p => {
                                    const n = p.name.toLowerCase();
                                    if (other && n === other) return false;
                                    return !q || n.includes(q);
                                });
                            },
                            pick(p) {
                                const other = (document.getElementById('pickup_address')?.value || '').trim().toLowerCase();
                                if (other && p.name.toLowerCase() === other) {
                                    window.dispatchEvent(new CustomEvent('riderhub-area-limit', { detail: { message: 'Drop-off point cannot be the same as your Pickup point. Please choose a different destination.' } }));
                                    return;
                                }
                                this.query = p.name;
                                this.open = false;
                                window.dispatchEvent(new CustomEvent('riderhub-set-point', { detail: { name: 'dropoff', lat: p.lat, lng: p.lng, address: p.name } }));
                            }
                        }"
                        @click.outside="open = false"
                        @riderhub-sync-address.window="if ($event.detail?.name === 'dropoff') { query = $event.detail.address; open = false; }"
                        :class="open ? 'z-40' : 'z-10'"
                        class="relative rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
                    >
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-amber-50 text-sm font-extrabold text-amber-700">2</span>
                            <div><h2 class="font-bold text-slate-950">Drop-off point</h2><p class="text-xs text-slate-500">Where are you headed?</p></div>
                        </div>
                        <label for="dropoff_address" class="mt-4 block text-sm font-semibold text-slate-700">Drop-off address</label>
                        <div class="relative mt-2 flex gap-2">
                            <input type="text" id="dropoff_address" name="dropoff_address" x-model="query" @focus="open = true" @input="open = true" autocomplete="off" required maxlength="255" placeholder="e.g. Sta. Ana, Natumolan, Phividec, Tagoloan"
                                   class="min-w-0 flex-1 rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                            <button type="button" data-geocode="dropoff" class="shrink-0 rounded-xl border border-slate-200 px-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Find</button>

                            <div x-show="open && filtered.length" x-cloak class="absolute left-0 right-0 top-full z-50 mt-1.5 max-h-60 overflow-y-auto overscroll-contain touch-pan-y rounded-xl border border-amber-300 bg-white p-1.5 shadow-2xl">
                                <template x-for="p in filtered" :key="p.name">
                                    <button type="button" @mousedown.prevent="pick(p)" @click="pick(p)" class="flex w-full items-center gap-2 rounded-lg px-3 py-2.5 text-left text-xs font-semibold text-slate-700 transition hover:bg-amber-50 hover:text-amber-700">
                                        <span class="text-amber-500">🏁</span>
                                        <span class="truncate" x-text="p.name"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                        <x-input-error :messages="$errors->get('dropoff_address')" class="mt-2" />
                        <input type="hidden" id="dropoff_lat" name="dropoff_lat" value="{{ old('dropoff_lat', request('dropoff_lat', $mapConfig['default_dropoff']['lat'] ?? 8.5515)) }}">
                        <input type="hidden" id="dropoff_lng" name="dropoff_lng" value="{{ old('dropoff_lng', request('dropoff_lng', $mapConfig['default_dropoff']['lng'] ?? 124.7615)) }}">
                        <p data-coordinates="dropoff" class="mt-3 text-xs text-slate-400"></p>
                    </article>
                </div>

                <!-- Saved Favorite Places Quick-Fill (neatly docked under Pickup & Drop-off) -->
                <section
                    x-data="{
                        target: 'pickup',
                        places: [
                            { icon: '🏠', label: 'Home (Baluarte)', address: 'Baluarte, Tagoloan, Misamis Oriental', lat: 8.5450, lng: 124.7640 },
                            { icon: '🎓', label: 'School (TCC)', address: 'Tagoloan Community College (TCC), Baluarte, Tagoloan', lat: 8.5389, lng: 124.7568 },
                            { icon: '🏛️', label: 'Tagoloan Plaza', address: 'Poblacion, Tagoloan, Misamis Oriental', lat: 8.5378, lng: 124.7536 },
                            { icon: '🏢', label: 'Work (SM CDO)', address: 'SM CDO Downtown, Cagayan de Oro, Misamis Oriental', lat: 8.4856, lng: 124.6565 },
                        ],
                        applyPlace(p) {
                            const otherId = this.target === 'pickup' ? 'dropoff_address' : 'pickup_address';
                            const other = (document.getElementById(otherId)?.value || '').trim().toLowerCase();
                            if (other && p.address.toLowerCase() === other) {
                                window.dispatchEvent(new CustomEvent('riderhub-area-limit', {
                                    detail: { message: 'Pickup and Drop-off cannot be the same location. Please choose a different place.' },
                                }));
                                return;
                            }
                            window.dispatchEvent(new CustomEvent('riderhub-set-point', {
                                detail: {
                                    name: this.target,
                                    lat: p.lat,
                                    lng: p.lng,
                                    address: p.address,
                                },
                            }));
                            if (this.target === 'pickup') {
                                this.target = 'dropoff';
                            }
                        }
                    }"
                    class="rounded-2xl border border-indigo-200/80 bg-white p-4 shadow-sm"
                >
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="text-xs font-extrabold uppercase tracking-wider text-indigo-700">📍 Saved Favorite Places</p>
                        <div class="inline-flex rounded-xl border border-indigo-200 bg-white p-0.5 text-[11px] font-bold">
                            <button type="button" @click="target = 'pickup'" :class="target === 'pickup' ? 'bg-indigo-600 text-white' : 'text-slate-600'" class="rounded-lg px-2.5 py-1 transition">Fill Pickup</button>
                            <button type="button" @click="target = 'dropoff'" :class="target === 'dropoff' ? 'bg-amber-500 text-white' : 'text-slate-600'" class="rounded-lg px-2.5 py-1 transition">Fill Drop-off</button>
                        </div>
                    </div>
                    <div class="mt-2.5 flex flex-wrap gap-2">
                        <template x-for="place in places" :key="place.label">
                            <button type="button" @click="applyPlace(place)" class="inline-flex items-center gap-1.5 rounded-xl border border-indigo-200/80 bg-white px-3 py-1.5 text-xs font-bold text-slate-700 shadow-xs transition hover:-translate-y-0.5 hover:border-indigo-400 hover:text-indigo-700">
                                <span x-text="place.icon"></span>
                                <span x-text="place.label"></span>
                            </button>
                        </template>
                    </div>
                </section>
                </div>

                <div class="space-y-5">
                    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <h2 class="font-bold text-slate-950">Service and payment</h2>
                        <div class="mt-4 space-y-4">
                            <div>
                                <label for="type" class="block text-sm font-semibold text-slate-700">What do you need?</label>
                                <select id="type" name="type" required class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-3 py-3 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                                    <option value="ride" @selected(old('type', request('type', 'ride')) === 'ride')>Book a ride</option>
                                    <option value="delivery" @selected(old('type', request('type', 'ride')) === 'delivery')>Send a package</option>
                                </select>
                            </div>
                            <div>
                                <label for="payment_method" class="block text-sm font-semibold text-slate-700">Payment method</label>
                                <select id="payment_method" name="payment_method" required class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-3 py-3 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                                    <option value="cash" @selected(old('payment_method', request('payment_method', 'cash')) === 'cash')>Cash to rider</option>
                                    <option value="online" @selected(old('payment_method', request('payment_method', 'cash')) === 'online')>GCash, GoTyme (QR Ph / InstaPay), Maya, or card via PayMongo</option>
                                </select>
                                <p class="mt-2 text-xs leading-5 text-slate-500">Pay online with GCash, GoTyme / InstaPay Scan QR (QR Ph), Maya, or Visa/Mastercard via PayMongo. Your rider request, Gmail confirmation, and PDF receipt unlock automatically once paid.</p>
                            </div>
                            <div id="delivery-fields" class="{{ old('type', request('type')) === 'delivery' ? '' : 'hidden' }} space-y-3 rounded-2xl border border-amber-200/80 bg-amber-50/50 p-4">
                                <p class="text-xs font-extrabold uppercase tracking-wider text-amber-800">📦 Parcel &amp; Recipient Details</p>
                                <div>
                                    <label for="item_description" class="block text-sm font-semibold text-slate-700">Package description</label>
                                    <textarea id="item_description" name="item_description" rows="2" maxlength="255" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20" placeholder="What are you sending? (e.g. Food, Documents, Box)">{{ old('item_description', request('item_description')) }}</textarea>
                                    <x-input-error :messages="$errors->get('item_description')" class="mt-1.5" />
                                </div>
                                <div class="grid gap-3 sm:grid-cols-2">
                                    <div>
                                        <label for="recipient_name" class="block text-xs font-bold text-slate-700">Recipient Name</label>
                                        <input id="recipient_name" name="recipient_name" type="text" value="{{ old('recipient_name') }}" maxlength="100" placeholder="e.g. Maria Santos" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none">
                                        <x-input-error :messages="$errors->get('recipient_name')" class="mt-1" />
                                    </div>
                                    <div>
                                        <label for="recipient_phone" class="block text-xs font-bold text-slate-700">Recipient Contact Number</label>
                                        <input id="recipient_phone" name="recipient_phone" type="tel" inputmode="numeric" pattern="[0-9]{10,13}" maxlength="13" value="{{ old('recipient_phone') }}" placeholder="09XXXXXXXXX" title="Numbers only (10–13 digits, e.g. 09171234567)" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none">
                                        <x-input-error :messages="$errors->get('recipient_phone')" class="mt-1" />
                                    </div>
                                </div>
                            </div>
                            <div x-data="{ mode: '{{ old('scheduled_at') ? 'later' : 'now' }}' }">
                                <label class="block text-sm font-semibold text-slate-700">When do you need it?</label>
                                <div class="mt-2 grid grid-cols-2 gap-2">
                                    <button type="button" @click="mode = 'now'; $refs.schedInput.value = ''" :class="mode === 'now' ? 'border-indigo-500 bg-indigo-50 text-indigo-700 ring-1 ring-indigo-500/30' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'" class="rounded-xl border px-3 py-2 text-xs font-bold transition">⚡ Book Now</button>
                                    <button type="button" @click="mode = 'later'" :class="mode === 'later' ? 'border-violet-500 bg-violet-50 text-violet-700 ring-1 ring-violet-500/30' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'" class="rounded-xl border px-3 py-2 text-xs font-bold transition">📅 Schedule Later</button>
                                </div>
                                <div x-show="mode === 'later'" x-cloak class="mt-2.5">
                                    <input
                                        x-ref="schedInput"
                                        id="scheduled_at"
                                        name="scheduled_at"
                                        type="datetime-local"
                                        value="{{ old('scheduled_at') }}"
                                        min="{{ now()->timezone('Asia/Manila')->addMinutes(15)->format('Y-m-d\TH:i') }}"
                                        class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                                    >
                                    <p class="mt-1 text-[11px] text-slate-500">Pick your advance pickup date &amp; time (Philippine Time).</p>
                                    <x-input-error :messages="$errors->get('scheduled_at')" class="mt-1.5" />
                                </div>
                            </div>
                            <div x-data="{ code: @js(old('promo_code', '')) }">
                                <label for="promo_code" class="block text-sm font-semibold text-slate-700">Promo / Voucher code <span class="font-normal text-slate-400">(1 use per account)</span></label>
                                <input id="promo_code" name="promo_code" type="text" x-model="code" maxlength="40" placeholder="e.g. TAGOLOAN20" class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm uppercase text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                                <x-input-error :messages="$errors->get('promo_code')" class="mt-2" />
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    @foreach (config('riderhub.promos', []) as $promoKey => $promoInfo)
                                        @php $isUsed = in_array(strtoupper($promoKey), $usedPromos ?? [], true); @endphp
                                        @if ($isUsed)
                                            <span title="Already redeemed on a previous booking" class="inline-flex cursor-not-allowed items-center gap-1 rounded-full border border-slate-200 bg-slate-100 px-2.5 py-0.5 text-[11px] font-bold text-slate-400">
                                                <span class="line-through">{{ $promoKey }}</span>
                                                <span class="rounded bg-slate-200 px-1 text-[9px] uppercase text-slate-500">Used ✓</span>
                                            </span>
                                        @else
                                            <button type="button" @click="code = '{{ $promoKey }}'" class="rounded-full border border-indigo-200 bg-indigo-50 px-2.5 py-0.5 text-[11px] font-bold text-indigo-700 transition hover:bg-indigo-100">
                                                {{ $promoKey }} · {{ $promoInfo['label'] }}
                                            </button>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="card-interactive rounded-2xl border border-indigo-200/80 bg-white p-5 shadow-md shadow-indigo-950/5 sm:p-6">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <p class="text-sm font-bold text-slate-950">Estimated fare</p>
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-extrabold text-emerald-700">● Auto</span>
                                </div>
                                <p id="fare-distance-meta" class="mt-1 text-xs font-medium text-slate-500">Updates automatically as you pick locations</p>
                            </div>
                            <div class="text-right">
                                <p id="fare-estimate" class="text-3xl font-black tracking-tight text-indigo-700 transition-transform duration-200">₱—</p>
                                <p id="fare-promo-meta" class="hidden text-[11px] font-bold text-emerald-600"></p>
                            </div>
                        </div>
                        <p class="mt-3 border-t border-indigo-100/80 pt-3 text-xs leading-5 text-slate-500">Final fare is calculated automatically from your pinned pickup and drop-off coordinates.</p>

                        <div class="mt-4 flex flex-col-reverse gap-2.5 sm:flex-row sm:items-center">
                            <a href="{{ route('customer.bookings.index') }}" class="inline-flex justify-center rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Cancel</a>
                            <button type="submit" class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-600 px-6 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-indigo-600/30 transition hover:-translate-y-0.5 hover:brightness-110 active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                Confirm booking
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.69L10.22 5.03a.75.75 0 1 1 1.06-1.06l5.5 5.5a.75.75 0 0 1 0 1.06l-5.5 5.5a.75.75 0 1 1-1.06-1.06l4.22-4.22H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" /></svg>
                            </button>
                        </div>
                    </section>

                    <x-weather-widget title="Tagoloan Weather Advisory" :lat="old('pickup_lat', $mapConfig['default_pickup']['lat'] ?? 8.5378)" :lng="old('pickup_lng', $mapConfig['default_pickup']['lng'] ?? 124.7536)" />
                </div>
            </section>
            <datalist id="tagoloan-places">
                <option value="Poblacion, Tagoloan, Misamis Oriental"></option>
                <option value="Baluarte, Tagoloan, Misamis Oriental"></option>
                <option value="Casinglot, Tagoloan, Misamis Oriental"></option>
                <option value="Sta. Ana, Tagoloan, Misamis Oriental"></option>
                <option value="Natumolan, Tagoloan, Misamis Oriental"></option>
                <option value="Phividec Industrial Estate, Tagoloan, Misamis Oriental"></option>
                <option value="Tagoloan Community College, Tagoloan, Misamis Oriental"></option>
                <option value="Cagayan de Oro City, Misamis Oriental"></option>
                <option value="Limketkai Center, Cagayan de Oro, Misamis Oriental"></option>
                <option value="SM CDO Downtown, Cagayan de Oro, Misamis Oriental"></option>
                <option value="Villanueva, Misamis Oriental"></option>
                <option value="Jasaan, Misamis Oriental"></option>
                <option value="Opol, Misamis Oriental"></option>
                <option value="El Salvador City, Misamis Oriental"></option>
                <option value="Claveria, Misamis Oriental"></option>
                <option value="Balingasag, Misamis Oriental"></option>
                <option value="Initao, Misamis Oriental"></option>
                <option value="Laguindingan Airport, Misamis Oriental"></option>
                <option value="Gingoog City, Misamis Oriental"></option>
            </datalist>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mapCfg = @json($mapConfig);
            const serviceBounds = L.latLngBounds(
                [mapCfg.bounds.south, mapCfg.bounds.west],
                [mapCfg.bounds.north, mapCfg.bounds.east],
            );
            const map = L.map('booking-map', {
                center: [mapCfg.center.lat, mapCfg.center.lng],
                zoom: mapCfg.default_zoom || 14,
                minZoom: mapCfg.min_zoom || 12,
                maxBounds: serviceBounds,
                maxBoundsViscosity: 0.9,
            });
            const tileLayers = {
                'Street Map': L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
                    attribution: 'Tiles &copy; Esri',
                    maxZoom: 19,
                }),
                'Satellite': L.layerGroup([
                    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                        attribution: 'Tiles &copy; Esri',
                        maxZoom: 19,
                    }),
                    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Transportation/MapServer/tile/{z}/{y}/{x}', {
                        maxZoom: 19,
                    }),
                    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
                        maxZoom: 19,
                    }),
                ]),
                'OpenStreetMap': L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors',
                    maxZoom: 19,
                }),
            };
            tileLayers['Street Map'].addTo(map);
            L.control.layers(tileLayers, null, { position: 'topright', collapsed: false }).addTo(map);

            const pickupIcon = window.riderHubPinIcon ? window.riderHubPinIcon('#6366f1', 'P') : undefined;
            const dropoffIcon = window.riderHubPinIcon ? window.riderHubPinIcon('#f59e0b', 'D') : undefined;
            const points = {
                pickup: {
                    marker: L.marker([Number(document.getElementById('pickup_lat').value), Number(document.getElementById('pickup_lng').value)], { draggable: true, ...(pickupIcon ? { icon: pickupIcon } : {}) }).addTo(map),
                    lat: document.getElementById('pickup_lat'),
                    lng: document.getElementById('pickup_lng'),
                    address: document.getElementById('pickup_address'),
                },
                dropoff: {
                    marker: L.marker([Number(document.getElementById('dropoff_lat').value), Number(document.getElementById('dropoff_lng').value)], { draggable: true, ...(dropoffIcon ? { icon: dropoffIcon } : {}) }).addTo(map),
                    lat: document.getElementById('dropoff_lat'),
                    lng: document.getElementById('dropoff_lng'),
                    address: document.getElementById('dropoff_address'),
                },
            };
            let selectedPoint = 'pickup';
            const fareOutput = document.getElementById('fare-estimate');
            const fareDistanceMeta = document.getElementById('fare-distance-meta');
            const farePromoMeta = document.getElementById('fare-promo-meta');
            const promoInput = document.getElementById('promo_code');
            const promosConfig = @json(config('riderhub.promos', []));
            const usedPromos = @json($usedPromos ?? []);
            const baseFare = Number(@json($fareBase));
            const ratePerKm = Number(@json($farePerKm));

            const knownPlaces = Object.fromEntries(
                @json($misOrOptions).map((p) => [p.name.toLowerCase(), { lat: p.lat, lng: p.lng }])
            );

            function updateFare() {
                const startLat = Number(points.pickup.lat.value) * Math.PI / 180;
                const endLat = Number(points.dropoff.lat.value) * Math.PI / 180;
                const deltaLat = endLat - startLat;
                const deltaLng = (Number(points.dropoff.lng.value) - Number(points.pickup.lng.value)) * Math.PI / 180;
                const a = Math.sin(deltaLat / 2) ** 2 + Math.cos(startLat) * Math.cos(endLat) * Math.sin(deltaLng / 2) ** 2;
                const distance = 6371 * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                const rawFare = baseFare + distance * ratePerKm;

                let finalFare = rawFare;
                let discount = 0;
                let promoNotice = '';
                let promoIsError = false;
                const code = (promoInput?.value || '').trim().toUpperCase();
                if (code && usedPromos.includes(code)) {
                    promoNotice = `${code} already used (1x per account)`;
                    promoIsError = true;
                } else if (code && promosConfig[code]) {
                    const promo = promosConfig[code];
                    if (promo.type === 'percent') {
                        discount = Math.min(Number(promo.max || 50), rawFare * (Number(promo.value) / 100));
                    } else if (promo.type === 'fixed') {
                        discount = Number(promo.value || 0);
                    }
                    finalFare = Math.max(35, rawFare - discount);
                    promoNotice = `${code} applied (-₱${discount.toFixed(2)})`;
                }

                fareOutput.textContent = `₱${finalFare.toFixed(2)}`;
                if (fareDistanceMeta) {
                    const eta = Math.max(3, Math.round(distance * 2.2 + 3));
                    fareDistanceMeta.textContent = `~${distance.toFixed(1)} km · est. ${eta} mins travel`;
                }
                if (farePromoMeta) {
                    if (promoNotice) {
                        farePromoMeta.textContent = promoNotice;
                        farePromoMeta.className = promoIsError
                            ? 'text-[11px] font-bold text-rose-600'
                            : 'text-[11px] font-bold text-emerald-600';
                    } else {
                        farePromoMeta.className = 'hidden text-[11px] font-bold text-emerald-600';
                    }
                }
            }

            if (promoInput) {
                promoInput.addEventListener('input', updateFare);
                promoInput.addEventListener('change', updateFare);
            }
            document.querySelectorAll('[id="promo_code"] ~ div button').forEach((btn) => {
                btn.addEventListener('click', () => setTimeout(updateFare, 20));
            });

            window.addEventListener('riderhub-set-point', (event) => {
                const { name, lat, lng, address } = event.detail || {};
                if (!points[name]) return;
                if (address) syncAddressText(name, address);
                setPoint(name, Number(lat), Number(lng), true);
            });

            const routeLine = L.polyline([
                [Number(points.pickup.lat.value), Number(points.pickup.lng.value)],
                [Number(points.dropoff.lat.value), Number(points.dropoff.lng.value)],
            ], {
                color: '#7c3aed',
                weight: 4,
                opacity: 0.85,
                dashArray: '10, 8',
            }).addTo(map);

            let weatherTimer = null;
            function setPoint(name, lat, lng, fitRoute = false) {
                const point = points[name];
                point.lat.value = Number(lat).toFixed(7);
                point.lng.value = Number(lng).toFixed(7);
                point.marker.setLatLng([lat, lng]);
                routeLine.setLatLngs([
                    [Number(points.pickup.lat.value), Number(points.pickup.lng.value)],
                    [Number(points.dropoff.lat.value), Number(points.dropoff.lng.value)],
                ]);
                if (fitRoute) {
                    const bounds = L.latLngBounds([
                        [Number(points.pickup.lat.value), Number(points.pickup.lng.value)],
                        [Number(points.dropoff.lat.value), Number(points.dropoff.lng.value)],
                    ]);
                    if (bounds.isValid()) {
                        map.fitBounds(bounds, { padding: [36, 36], maxZoom: 15 });
                    }
                }
                document.querySelector(`[data-coordinates="${name}"]`).textContent = `${Number(lat).toFixed(5)}, ${Number(lng).toFixed(5)}`;
                updateFare();
                if (name === 'pickup') {
                    window.clearTimeout(weatherTimer);
                    weatherTimer = window.setTimeout(() => {
                        window.dispatchEvent(new CustomEvent('riderhub-weather-coords', { detail: { lat: Number(lat), lng: Number(lng) } }));
                    }, 500);
                }
            }

            function syncAddressText(name, address) {
                if (!points[name] || !address) return;
                points[name].address.value = address;
                window.dispatchEvent(new CustomEvent('riderhub-sync-address', {
                    detail: { name, address },
                }));
            }

            async function reverseGeocode(lat, lng) {
                // Primary: ArcGIS World GeocodeServer (excellent Philippine barangay/zone & street accuracy, e.g., Mohon, Tagoloan)
                try {
                    const arcUrl = `https://geocode.arcgis.com/arcgis/rest/services/World/GeocodeServer/reverseGeocode?f=pjson&location=${encodeURIComponent(lng)},${encodeURIComponent(lat)}`;
                    const arcRes = await fetch(arcUrl, { headers: { Accept: 'application/json' } });
                    if (arcRes.ok) {
                        const arc = await arcRes.json();
                        const a = arc?.address || {};
                        const streetOrPlace = a.Address || a.PlaceName || '';
                        const barangay = a.Neighborhood || a.District || '';
                        const city = a.City || '';
                        const province = a.Subregion || a.Region || '';
                        const parts = [streetOrPlace, barangay, city, province]
                            .map((s) => String(s || '').trim())
                            .filter(Boolean);
                        // Remove case-insensitive duplicates while preserving order
                        const seen = new Set();
                        const unique = parts.filter((p) => {
                            const key = p.toLowerCase();
                            if (seen.has(key)) return false;
                            seen.add(key);
                            return true;
                        });
                        if (unique.length >= 2) {
                            return unique.join(', ');
                        }
                        if (a.Match_addr) {
                            return String(a.Match_addr).replace(/,\s*Northern Mindanao$/i, '').trim();
                        }
                    }
                } catch {}

                // Fallback: OpenStreetMap Nominatim (zoom=18 for street/building detail)
                try {
                    const revUrl = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&zoom=18&addressdetails=1&lat=${encodeURIComponent(lat)}&lon=${encodeURIComponent(lng)}`;
                    const revRes = await fetch(revUrl, { headers: { Accept: 'application/json' } });
                    if (revRes.ok) {
                        const rev = await revRes.json();
                        const a = rev.address || {};
                        const parts = [
                            a.amenity || a.building || a.road,
                            a.neighbourhood || a.quarter || a.suburb || a.village || a.hamlet || a.barangay,
                            a.town || a.city || a.municipality,
                            a.province || a.state,
                        ].filter(Boolean);
                        if (parts.length) {
                            return [...new Set(parts)].join(', ');
                        }
                        if (rev.display_name) {
                            return String(rev.display_name).split(',').slice(0, 3).join(',').trim();
                        }
                    }
                } catch {}

                return `Pinned Location (${Number(lat).toFixed(5)}, ${Number(lng).toFixed(5)})`;
            }

            let gpsAccuracyCircle = null;

            Object.entries(points).forEach(([name, point]) => {
                setPoint(name, Number(point.lat.value), Number(point.lng.value));
                point.marker.on('dragend', async (event) => {
                    const position = event.target.getLatLng();
                    setPoint(name, position.lat, position.lng);
                    if (name === 'pickup' && gpsAccuracyCircle) {
                        map.removeLayer(gpsAccuracyCircle);
                        gpsAccuracyCircle = null;
                    }
                    syncAddressText(name, 'Locating pinned address…');
                    const resolved = await reverseGeocode(position.lat, position.lng);
                    syncAddressText(name, resolved);
                });
                document.querySelector(`[data-select-point="${name}"]`).addEventListener('click', () => {
                    selectedPoint = name;
                    document.querySelectorAll('[data-select-point]').forEach((button) => {
                        button.className = button.dataset.selectPoint === name
                            ? 'rounded-lg bg-indigo-50 px-3 py-2 text-xs font-bold text-indigo-700 ring-1 ring-indigo-200'
                            : 'rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50';
                    });
                });
            });

            document.querySelectorAll('[data-quick-pin]').forEach((button) => {
                button.addEventListener('click', () => {
                    const place = JSON.parse(button.dataset.quickPin);
                    setPoint(selectedPoint, place.lat, place.lng);
                    syncAddressText(selectedPoint, place.name);
                    map.setView([place.lat, place.lng], 15);
                });
            });

            map.on('click', async (event) => {
                const targetPoint = selectedPoint;
                setPoint(targetPoint, event.latlng.lat, event.latlng.lng);
                syncAddressText(targetPoint, 'Locating pinned address…');
                const resolved = await reverseGeocode(event.latlng.lat, event.latlng.lng);
                syncAddressText(targetPoint, resolved);
            });

            async function findAddress(name, silent = false) {
                const point = points[name];
                const address = point.address.value.trim();
                if (!address) {
                    if (!silent) {
                        point.address.focus();
                        point.address.setCustomValidity('Enter an address to search for it.');
                        point.address.reportValidity();
                        point.address.setCustomValidity('');
                    }
                    return;
                }

                // 0ms instant lookup for known Tagoloan / Misamis Oriental places
                const normalized = address.toLowerCase();
                const instantMatch = knownPlaces[normalized]
                    || Object.entries(knownPlaces).find(([k]) => normalized.length >= 4 && (k.startsWith(normalized) || normalized.includes(k.split(',')[0])))?.[1];
                if (instantMatch) {
                    setPoint(name, instantMatch.lat, instantMatch.lng);
                    map.setView([instantMatch.lat, instantMatch.lng], 15);
                    return;
                }

                // Detect known outside-Misamis-Oriental cities immediately and show clear limitation notice
                const outsidePattern = /\b(davao|manila|cebu|makati|quezon city|iligan|butuan|surigao|zamboanga|bukidnon|malaybalay|valencia|bohol|iloilo|bacolod|baguio|palawan|gensan|general santos|cotabato|marawi|dipolog|pagadian|ozamiz|camiguin)\b/i;
                if (outsidePattern.test(address)) {
                    window.dispatchEvent(new CustomEvent('riderhub-area-limit', {
                        detail: {
                            message: `"${address}" is outside RiderHub's service coverage. RiderHub currently operates within Tagoloan & Misamis Oriental only (e.g., Tagoloan, Cagayan de Oro, Villanueva, Jasaan, Opol, El Salvador, Balingasag, Gingoog).`,
                        },
                    }));
                    return;
                }

                const button = document.querySelector(`[data-geocode="${name}"]`);
                if (button) {
                    button.disabled = true;
                    button.textContent = '…';
                }
                try {
                    const query = /misamis oriental|cagayan de oro/i.test(address) ? address : `${address}, ${mapCfg.region_name}`;
                    const url = new URL('https://nominatim.openstreetmap.org/search');
                    url.search = new URLSearchParams({
                        format: 'jsonv2',
                        limit: '1',
                        countrycodes: 'ph',
                        bounded: '1',
                        viewbox: `${mapCfg.bounds.west},${mapCfg.bounds.north},${mapCfg.bounds.east},${mapCfg.bounds.south}`,
                        q: query,
                    });
                    const response = await fetch(url, { headers: { Accept: 'application/json' } });
                    if (!response.ok) throw new Error('Address search is unavailable.');
                    const results = await response.json();
                    if (!results.length) {
                        window.dispatchEvent(new CustomEvent('riderhub-area-limit', {
                            detail: {
                                message: `No location found for "${address}" inside ${mapCfg.region_name}. RiderHub only serves Tagoloan & Misamis Oriental — please pick a local barangay or tap directly on the map.`,
                            },
                        }));
                        return;
                    }
                    setPoint(name, Number(results[0].lat), Number(results[0].lon));
                    map.setView([Number(results[0].lat), Number(results[0].lon)], 15);
                } catch (error) {
                    if (!silent) {
                        point.address.setCustomValidity('Could not search this address right now. You can select the location on the map.');
                        point.address.reportValidity();
                        point.address.setCustomValidity('');
                    }
                } finally {
                    if (button) {
                        button.disabled = false;
                        button.textContent = 'Find';
                    }
                }
            }

            document.querySelectorAll('[data-geocode]').forEach((button) => {
                button.addEventListener('click', () => findAddress(button.dataset.geocode, false));
            });

            // Automatic fare & pin update whenever user picks or types a location (no need to tap Find!)
            const autoTimers = { pickup: null, dropoff: null };
            ['pickup', 'dropoff'].forEach((name) => {
                const input = points[name].address;
                const triggerAuto = (immediate = false) => {
                    window.clearTimeout(autoTimers[name]);
                    const val = input.value.trim().toLowerCase();
                    if (val.length < 3) return;
                    if (immediate || knownPlaces[val]) {
                        findAddress(name, true);
                        return;
                    }
                    autoTimers[name] = window.setTimeout(() => findAddress(name, true), 650);
                };
                input.addEventListener('input', () => triggerAuto(false));
                input.addEventListener('change', () => triggerAuto(true));
            });

            document.getElementById('type').addEventListener('change', (event) => {
                document.getElementById('delivery-fields').classList.toggle('hidden', event.target.value !== 'delivery');
            });

            function getAccurateGpsPosition() {
                return new Promise((resolve, reject) => {
                    let bestPos = null;
                    let settled = false;
                    let watchId = null;

                    const finish = () => {
                        if (settled) return;
                        settled = true;
                        if (watchId !== null) {
                            navigator.geolocation.clearWatch(watchId);
                        }
                        if (bestPos) {
                            resolve(bestPos);
                        } else {
                            reject(new Error('No GPS reading received'));
                        }
                    };

                    // Collect up to 4.5s of readings to let mobile GPS satellites lock in (instead of stale cell-tower fix)
                    const maxWaitTimer = window.setTimeout(finish, 4500);

                    watchId = navigator.geolocation.watchPosition(
                        (pos) => {
                            if (!bestPos || pos.coords.accuracy < bestPos.coords.accuracy) {
                                bestPos = pos;
                            }
                            // Stop immediately once we get a tight satellite GPS lock (<= 35 meters)
                            if (pos.coords.accuracy <= 35) {
                                window.clearTimeout(maxWaitTimer);
                                finish();
                            }
                        },
                        (err) => {
                            if (bestPos) {
                                window.clearTimeout(maxWaitTimer);
                                finish();
                            } else if (!settled) {
                                settled = true;
                                window.clearTimeout(maxWaitTimer);
                                if (watchId !== null) navigator.geolocation.clearWatch(watchId);
                                reject(err);
                            }
                        },
                        { enableHighAccuracy: true, maximumAge: 0, timeout: 12000 },
                    );
                });
            }

            const locBtn = document.getElementById('use-current-location');
            locBtn?.addEventListener('click', async () => {
                if (!navigator.geolocation) {
                    window.dispatchEvent(new CustomEvent('riderhub-area-limit', {
                        detail: { message: 'GPS geolocation is not supported on this device/browser. Please tap your pickup location on the map.' },
                    }));
                    return;
                }
                const origHtml = locBtn.innerHTML;
                locBtn.disabled = true;
                locBtn.textContent = 'Locking GPS satellite…';

                try {
                    const { coords } = await getAccurateGpsPosition();
                    if (!serviceBounds.contains([coords.latitude, coords.longitude])) {
                        window.dispatchEvent(new CustomEvent('riderhub-area-limit', {
                            detail: { message: `Your current GPS location appears to be outside ${mapCfg.region_name}. RiderHub operates within Tagoloan & Misamis Oriental — please pick a local pin on the map.` },
                        }));
                        return;
                    }

                    setPoint('pickup', coords.latitude, coords.longitude, false);
                    map.setView([coords.latitude, coords.longitude], 17);

                    if (gpsAccuracyCircle) {
                        map.removeLayer(gpsAccuracyCircle);
                    }
                    const accMeters = Math.round(coords.accuracy || 0);
                    if (accMeters > 0) {
                        gpsAccuracyCircle = L.circle([coords.latitude, coords.longitude], {
                            radius: Math.min(accMeters, 600),
                            color: '#6366f1',
                            fillColor: '#6366f1',
                            fillOpacity: 0.12,
                            weight: 1.5,
                        }).addTo(map);
                    }

                    const coordLabel = document.querySelector('[data-coordinates="pickup"]');
                    if (coordLabel && accMeters > 0) {
                        coordLabel.textContent = `${coords.latitude.toFixed(5)}, ${coords.longitude.toFixed(5)} · GPS ±${accMeters}m`;
                    }

                    const resolvedAddr = await reverseGeocode(coords.latitude, coords.longitude);
                    syncAddressText('pickup', resolvedAddr);

                    if (accMeters > 200) {
                        window.dispatchEvent(new CustomEvent('riderhub-area-limit', {
                            detail: { message: `Device location accuracy is ±${accMeters}m (Wi-Fi/network estimate). If the pin is slightly off, drag the purple "P" pin on the map to your exact spot — your pickup address will update automatically.` },
                        }));
                    }
                } catch {
                    window.dispatchEvent(new CustomEvent('riderhub-area-limit', {
                        detail: { message: 'Unable to access your current GPS location. Please enable High-Accuracy Location permission in your phone or browser settings and try again.' },
                    }));
                } finally {
                    locBtn.disabled = false;
                    locBtn.innerHTML = origHtml;
                }
            });
        });
    </script>
</x-app-layout>
