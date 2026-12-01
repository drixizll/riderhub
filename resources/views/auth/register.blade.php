<x-guest-layout>
    <div class="auth-rgb-wrap">
    <section class="auth-card rounded-[calc(1.6rem-2.5px)] bg-white p-6 shadow-xl shadow-slate-900/5 sm:p-9">
        <div class="mb-7">
            <span class="inline-flex items-center gap-2 rounded-full bg-indigo-50 px-3 py-1.5 text-xs font-bold uppercase tracking-wider text-indigo-700">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 2a5 5 0 0 0-5 5v1H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2h-1V7a5 5 0 0 0-5-5Zm3 6H7V7a3 3 0 0 1 6 0v1Z" /></svg>
                Join RiderHub
            </span>
            <h2 class="mt-5 text-3xl font-extrabold tracking-tight text-slate-950">Create your account</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">Sign up once to book rides and send deliveries with ease.</p>
        </div>

        <x-auth-session-status class="mb-5 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" :status="session('status')" />

        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" x-data="{ role: '{{ old('role', 'customer') }}' }" class="auth-form-stagger space-y-4">
            @csrf

            <fieldset>
                <legend class="block text-sm font-semibold text-slate-700">I want to join RiderHub as a</legend>
                <div class="mt-2 grid gap-3 sm:grid-cols-2">
                    <label class="role-choice relative cursor-pointer rounded-2xl border border-slate-200 bg-white p-4 transition hover:border-indigo-300 hover:bg-indigo-50/50">
                        <input class="peer sr-only" type="radio" name="role" value="customer" x-model="role" @checked(old('role', 'customer') === 'customer') required>
                        <span class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 17h2m10 0h2M7 17l2-6h6l2 6m-8-6 1-3h4l1 3M5 17a2 2 0 1 0 4 0m6 0a2 2 0 1 0 4 0" /></svg>
                            </span>
                            <span><span class="block text-sm font-bold text-slate-900">Customer</span><span class="mt-0.5 block text-xs text-slate-500">Book rides and deliveries</span></span>
                        </span>
                        <span class="role-choice-check absolute right-3 top-3 h-4 w-4 rounded-full border border-slate-300 transition"></span>
                    </label>
                    <label class="role-choice relative cursor-pointer rounded-2xl border border-slate-200 bg-white p-4 transition hover:border-indigo-300 hover:bg-indigo-50/50">
                        <input class="peer sr-only" type="radio" name="role" value="rider" x-model="role" @checked(old('role') === 'rider') required>
                        <span class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 15h16l-1.5-5h-13L4 15Zm2 0v3m12-3v3M8 10l1-3h6l1 3M7 18h.01M17 18h.01" /></svg>
                            </span>
                            <span><span class="block text-sm font-bold text-slate-900">Rider</span><span class="mt-0.5 block text-xs text-slate-500">Accept trips and earn</span></span>
                        </span>
                        <span class="role-choice-check absolute right-3 top-3 h-4 w-4 rounded-full border border-slate-300 transition"></span>
                    </label>
                </div>
                <x-input-error :messages="$errors->get('role')" class="mt-2" />
            </fieldset>

            <!-- Rider KYC & Vehicle Verification Fields (shown when Rider is selected) -->
            <div x-show="role === 'rider'" x-cloak class="space-y-3 rounded-2xl border border-emerald-200 bg-emerald-50/60 p-4">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-emerald-800">🏍️ Rider KYC &amp; Vehicle Verification</p>
                    <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-800">Admin approval required</span>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="vehicle_model" class="block text-xs font-bold text-slate-700">Motorcycle / Vehicle Model</label>
                        <input id="vehicle_model" name="vehicle_model" type="text" value="{{ old('vehicle_model') }}" :required="role === 'rider'" maxlength="80" placeholder="e.g. Honda Click 125i" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none">
                        <x-input-error :messages="$errors->get('vehicle_model')" class="mt-1" />
                    </div>
                    <div>
                        <label for="plate_number" class="block text-xs font-bold text-slate-700">Plate Number</label>
                        <input id="plate_number" name="plate_number" type="text" value="{{ old('plate_number') }}" :required="role === 'rider'" maxlength="30" placeholder="e.g. 1234-AB" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm uppercase text-slate-900 focus:border-emerald-500 focus:outline-none">
                        <x-input-error :messages="$errors->get('plate_number')" class="mt-1" />
                    </div>
                </div>
                <div>
                    <label for="license_photo" class="block text-xs font-bold text-slate-700">Driver's License / Valid ID Photo</label>
                    <input id="license_photo" name="license_photo" type="file" accept="image/jpeg,image/png,image/webp" :required="role === 'rider'" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-600 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white hover:file:bg-emerald-700">
                    <p class="mt-1 text-[11px] text-emerald-800/80">Your account will be reviewed by a RiderHub Admin before you can accept bookings.</p>
                    <x-input-error :messages="$errors->get('license_photo')" class="mt-1" />
                </div>
            </div>

            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700">{{ __('Full name') }}</label>
                <div class="rgb-input-wrap mt-2">
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
                           placeholder="Your name"
                           class="block w-full rounded-xl border-0 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-0">
                </div>
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="grid gap-3.5 sm:grid-cols-2">
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700">{{ __('Email address') }}</label>
                    <div class="rgb-input-wrap mt-1.5">
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username"
                               placeholder="you@example.com"
                               class="block w-full rounded-xl border-0 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-0">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                </div>
                <div>
                    <label for="phone" class="block text-sm font-semibold text-slate-700">{{ __('Phone number') }} <span class="font-normal text-slate-400">(optional)</span></label>
                    <div class="rgb-input-wrap mt-1.5">
                        <input id="phone" name="phone" type="tel" inputmode="numeric" pattern="[0-9]{10,13}" maxlength="13" value="{{ old('phone') }}" autocomplete="tel"
                               placeholder="09XXXXXXXXX"
                               title="Numbers only (10–13 digits, e.g. 09171234567)"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                               class="block w-full rounded-xl border-0 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-0">
                    </div>
                    <x-input-error :messages="$errors->get('phone')" class="mt-1.5" />
                </div>
            </div>

            <!-- Compact 2-Column Gender Pill + Home Town Selector (Modern Tech Layout) -->
            <div class="grid gap-3.5 sm:grid-cols-2">
                <div>
                    <span class="block text-sm font-semibold text-slate-700">Gender</span>
                    <div class="mt-1.5 grid grid-cols-2 gap-2">
                        <label class="role-choice relative flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs font-bold text-slate-700 transition hover:border-indigo-300 hover:bg-indigo-50/50">
                            <input class="peer sr-only" type="radio" name="gender" value="male" @checked(old('gender', 'male') === 'male')>
                            <svg class="h-4 w-4 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10" cy="14" r="5" /><path stroke-linecap="round" stroke-linejoin="round" d="M19 5l-5.4 5.4M19 5h-5m5 0v5" /></svg>
                            <span>Male</span>
                        </label>
                        <label class="role-choice relative flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs font-bold text-slate-700 transition hover:border-indigo-300 hover:bg-indigo-50/50">
                            <input class="peer sr-only" type="radio" name="gender" value="female" @checked(old('gender') === 'female')>
                            <svg class="h-4 w-4 text-fuchsia-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="9" r="5" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 14v7m-3-3h6" /></svg>
                            <span>Female</span>
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('gender')" class="mt-1.5" />
                </div>
                <div>
                    <label for="municipality" class="block text-sm font-semibold text-slate-700">Town / City <span class="font-normal text-slate-400">(MisOr)</span></label>
                    <select id="municipality" name="municipality" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                        @foreach (['Tagoloan', 'Cagayan de Oro City', 'Villanueva', 'Jasaan', 'Opol', 'El Salvador City', 'Balingasag', 'Claveria', 'Initao', 'Gingoog City'] as $town)
                            <option value="{{ $town }}" @selected(old('municipality', 'Tagoloan') === $town)>{{ $town }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('municipality')" class="mt-1.5" />
                </div>
            </div>

            <div class="grid gap-3.5 sm:grid-cols-2">
                <div>
                    <x-password-input id="password" name="password" :label="__('Password')" autocomplete="new-password" data-password-input />
                    <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                </div>
                <div>
                    <x-password-input id="password_confirmation" name="password_confirmation" :label="__('Confirm password')" autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
                </div>
            </div>
            <div data-password-strength class="space-y-1.5" aria-live="polite">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-xs font-semibold text-slate-500">Password strength</span>
                    <span data-strength-label class="text-xs font-bold text-slate-500">At least 4 characters</span>
                </div>
                <div class="grid grid-cols-5 gap-1.5" aria-hidden="true">
                    @for ($segment = 1; $segment <= 5; $segment++)
                        <span data-strength-segment="{{ $segment }}" class="h-1.5 rounded-full bg-slate-200 transition-colors"></span>
                    @endfor
                </div>
            </div>

            <button type="submit" class="mt-2 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                {{ __('Create account') }}
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.69L10.22 5.03a.75.75 0 1 1 1.06-1.06l5.5 5.5a.75.75 0 0 1 0 1.06l-5.5 5.5a.75.75 0 1 1-1.06-1.06l4.22-4.22H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" /></svg>
            </button>
        </form>

        <div class="my-5 flex items-center gap-3">
            <span class="h-px flex-1 bg-slate-200"></span>
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">or</span>
            <span class="h-px flex-1 bg-slate-200"></span>
        </div>

        <a href="{{ route('auth.google.redirect') }}" class="inline-flex w-full items-center justify-center gap-2.5 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:bg-slate-50 active:scale-[0.99]">
            <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true">
                <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82z"/>
                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96H1.29v3.09C3.26 21.3 7.31 24 12 24z"/>
                <path fill="#FBBC05" d="M5.27 14.29c-.25-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62H1.29A11.99 11.99 0 0 0 0 12c0 1.94.46 3.77 1.29 5.38l3.98-3.09z"/>
                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96z"/>
            </svg>
            <span>Sign up with Google</span>
        </a>

        <div class="mt-6 border-t border-slate-100 pt-5 text-center">
            <p class="text-sm text-slate-600">Already registered?
                <a href="{{ route('login') }}" class="font-bold text-indigo-600 transition hover:text-indigo-800">Log in instead</a>
            </p>
        </div>
    </section>
    </div>
</x-guest-layout>
