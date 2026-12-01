<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class RiderHubAssistantService
{
    public function __construct(private readonly WeatherService $weather) {}

    /**
     * Produces an accurate, context-aware reply for both RiderHub-specific queries
     * and open-ended general questions (via Gemini / OpenAI if configured, or
     * built-in math, time, and Wikipedia knowledge lookup as a zero-key fallback).
     *
     * @param  list<array{role: string, text: string}>  $history
     * @return array{reply: string, actions: list<array{label: string, url: string}>, suggestions: list<string>, source?: string}
     */
    public function respond(
        string $message,
        ?User $user,
        ?float $lat = null,
        ?float $lng = null,
        array $history = [],
    ): array {
        $text = Str::lower(trim($message));
        $fare = config('riderhub.fare', ['base' => 55.00, 'per_km' => 18.50]);

        // 0. AI Conversational Booking Compiler (English, Tagalog & Bisaya)
        // e.g. "gusto ko mag book ug ride naa ko sa tcc karun padulong santa ana"
        $compiledBooking = $this->tryCompileBookingIntent($text, $message, $fare, $user);
        if ($compiledBooking !== null) {
            return $compiledBooking;
        }

        // 1. Live RiderHub weather query
        if ($this->matchesAny($text, ['weather', 'ulan', 'rain', 'panahon', 'bagyo', 'temp', 'forecast', 'init ba'])) {
            return $this->weatherReply($user, $lat, $lng);
        }

        // 2. Live RiderHub fare estimate
        if ($this->matchesAny($text, ['fare', 'pamasahe', 'magkano', 'pletihan', 'pasahe', 'riderhub rate'])) {
            return $this->fareReply($text, $fare, $user);
        }

        // 3. Live RiderHub booking / tracking / account status
        if ($this->matchesAny($text, ['my booking', 'booking status', 'status ng booking', 'rider ko', 'track my', 'active booking', 'active trip', 'open request'])) {
            return $this->bookingStatusReply($user);
        }

        // 4. RiderHub payments & cancellation
        if ($this->matchesAny($text, ['paymongo', 'gcash', 'paymaya', 'maya', 'paano magbayad', 'payment option'])) {
            return [
                'reply' => 'RiderHub supports Cash to Rider and secure online checkout via PayMongo (GCash, Maya, Visa, and Mastercard). For online bookings, your request is automatically sent to nearby Tagoloan riders as soon as PayMongo confirms payment.',
                'actions' => $user?->role === 'customer'
                    ? [['label' => 'View my bookings', 'url' => route('customer.bookings.index')]]
                    : [],
                'suggestions' => ['Estimate fare for 5 km', 'Check Tagoloan weather', 'How do I cancel?'],
            ];
        }

        if ($this->matchesAny($text, ['cancel booking', 'how do i cancel', 'paano mag cancel', 'kansel'])) {
            return [
                'reply' => 'You can cancel any pending booking before a rider accepts it. For unpaid online bookings, RiderHub automatically expires the PayMongo checkout link so you will not be charged. Once paid or accepted by a rider, cancellation is locked to protect both sides.',
                'actions' => $user?->role === 'customer'
                    ? [['label' => 'Manage my bookings', 'url' => route('customer.bookings.index')]]
                    : [],
                'suggestions' => ['Check my booking status', 'Payment options'],
            ];
        }

        if ($this->matchesAny($text, ['about riderhub', 'ano ang riderhub', 'what is riderhub'])) {
            return [
                'reply' => 'RiderHub is a local ride-booking and express delivery platform built for Tagoloan, Misamis Oriental commuters, locals, and students. It features Tagoloan map pinning, upfront fares, live GPS rider tracking, real-time weather advisories, and PayMongo GCash/Maya checkout.',
                'actions' => $this->primaryActions($user),
                'suggestions' => ['Estimate fare for 5 km', 'Check Tagoloan weather', 'Who is Jose Rizal?'],
            ];
        }

        // 4b. Login / Register / Forgot Password / Profile / How to book / Tagoloan map (English, Tagalog & Bisaya)
        if ($this->matchesAny($text, ['log in', 'login', 'sign in', 'mag log', 'log out', 'logout', 'switch account'])) {
            if ($user) {
                return [
                    'reply' => "You're already logged in as {$user->name} ({$user->role} account)! To log out or switch accounts, tap your profile avatar at the top-right corner and click Log out.",
                    'actions' => [
                        ['label' => 'Account settings', 'url' => route('profile.edit')],
                        ...$this->primaryActions($user),
                    ],
                    'suggestions' => ['Check my booking status', 'Estimate fare for 5 km', 'Check Tagoloan weather'],
                ];
            }

            return [
                'reply' => 'You can log in on the RiderHub Login page using your registered email and password. Check "Remember me" to save your email for quick sign-in next time!',
                'actions' => [
                    ['label' => 'Go to Log in', 'url' => route('login')],
                    ['label' => 'Create an account', 'url' => route('register')],
                ],
                'suggestions' => ['Forgot password?', 'How to book a ride?', 'About RiderHub'],
            ];
        }

        if ($this->matchesAny($text, ['register', 'sign up', 'signup', 'create account', 'gagawa ng account', 'himo account', 'become a rider', 'mag rider'])) {
            return [
                'reply' => $user
                    ? "You already have an active {$user->role} account ({$user->email}). To register another account (like a Rider or Customer account), log out first from the top-right profile menu, then open Sign up."
                    : 'Creating a RiderHub account is free! Choose Customer (to book rides & deliveries) or Rider (to accept trips in Tagoloan), enter your name, email, optional phone number, and any password (at least 4 characters).',
                'actions' => $user
                    ? [['label' => 'Account settings', 'url' => route('profile.edit')]]
                    : [['label' => 'Create account', 'url' => route('register')]],
                'suggestions' => ['How to book a ride?', 'Payment options'],
            ];
        }

        if ($this->matchesAny($text, ['forgot', 'nakalimutan', 'kalimot', 'reset password', 'recover account', 'retrieve'])) {
            return [
                'reply' => 'Forgot your password or email? Open the Account & Password Recovery page! You can reset using your email OR use the "Find Account by Phone" tab with your registered phone number to get a masked email hint and reset link.',
                'actions' => $user
                    ? [['label' => 'Change password in settings', 'url' => route('profile.edit')]]
                    : [['label' => 'Open Account Recovery', 'url' => route('password.request')]],
                'suggestions' => ['Where to log in?', 'About RiderHub'],
            ];
        }

        if ($this->matchesAny($text, ['how to book', 'paano mag book', 'unsaon pag book', 'book a ride', 'mag book', 'send a package', 'padala', 'paano magpadala'])) {
            return [
                'reply' => 'Booking in Tagoloan is easy: 1) Open "Book a ride", 2) Choose Ride or Send a package, 3) Pin your Pickup and Drop-off on the Tagoloan map (or tap a quick barangay pin like Poblacion, Baluarte, Casinglot, Sta. Ana), 4) Choose Cash or PayMongo (GCash/Maya/Card) and confirm!',
                'actions' => $user?->role === 'customer'
                    ? [['label' => 'Book a ride now', 'url' => route('customer.bookings.create')]]
                    : $this->primaryActions($user),
                'suggestions' => ['Estimate fare for 5 km', 'Check Tagoloan weather', 'Payment options'],
            ];
        }

        if ($this->matchesAny($text, ['profile', 'settings', 'change photo', 'palit picture', 'change password', 'palit password', 'edit account', 'delete account'])) {
            return [
                'reply' => $user
                    ? 'You can update your profile photo, name, email, phone number, or password anytime in Account Settings (also accessible by tapping your avatar at the top-right).'
                    : 'Log in first, then tap your profile avatar at the top-right to open Account Settings.',
                'actions' => $user
                    ? [['label' => 'Open Account Settings', 'url' => route('profile.edit')]]
                    : [['label' => 'Log in', 'url' => route('login')]],
                'suggestions' => ['Check my booking status', 'Check Tagoloan weather'],
            ];
        }

        if ($this->matchesAny($text, ['service area', 'barangay', 'satellite', 'map style', 'saan available', 'asa available'])) {
            return [
                'reply' => 'RiderHub serves all of Misamis Oriental — including Tagoloan, Cagayan de Oro, Villanueva, Jasaan, Opol, El Salvador, Claveria, Balingasag, Initao, Laguindingan, and Gingoog! On the map, you can switch between Street Map, Satellite, and OpenStreetMap views.',
                'actions' => $user?->role === 'customer'
                    ? [['label' => 'Open Misamis Oriental Map', 'url' => route('customer.bookings.create')]]
                    : $this->primaryActions($user),
                'suggestions' => ['Estimate fare for 5 km', 'Check Misamis Oriental weather'],
            ];
        }

        // 4c. Promo codes, Mobile App Install, Rider KYC, Trip PIN / Chat / SOS
        if ($this->matchesAny($text, ['promo', 'voucher', 'discount', 'coupon', 'tagoloan20', 'misor15', 'firsttrip'])) {
            return [
                'reply' => "You can apply active **RiderHub Promo Codes** directly on the booking page:\n• **TAGOLOAN20** — ₱20 off your ride\n• **FIRSTTRIP** — ₱25 off welcome promo\n• **MISOR15** — 15% off (up to ₱40)\n\nJust tap a promo chip or enter the code before confirming your booking!",
                'actions' => $user?->role === 'customer'
                    ? [['label' => 'Book with a Promo', 'url' => route('customer.bookings.create')]]
                    : $this->primaryActions($user),
                'suggestions' => ['Estimate fare for 5 km', 'Payment options', 'How to book a ride?'],
            ];
        }

        if ($this->matchesAny($text, ['install', 'apk', 'download app', 'mobile app', 'ios', 'iphone', 'android'])) {
            return [
                'reply' => "You can install **RiderHub** on both Android and iPhone:\n• **Android:** Download the verified fullscreen **RiderHub.apk** directly from our Install App page.\n• **iPhone (iOS):** Open **riderhub.online** in Safari → tap **Share** → **Add to Home Screen**.",
                'actions' => [['label' => 'Open Install App Page', 'url' => route('install-app')]],
                'suggestions' => ['How to book a ride?', 'About RiderHub', 'Safety & Trip PIN'],
            ];
        }

        if ($this->matchesAny($text, ['kyc', 'license', 'plate', 'verify rider', 'verification', 'online toggle', 'offline'])) {
            return [
                'reply' => "For passenger safety, **RiderHub Riders** can upload their Driver's License, motorcycle model, and plate number in Account Settings for Admin KYC verification. Verified riders can toggle **Online / Offline** anytime from the Rider Dashboard.",
                'actions' => $user
                    ? [['label' => 'Open Account Settings', 'url' => route('profile.edit')]]
                    : [['label' => 'Sign up as Rider', 'url' => route('register')]],
                'suggestions' => ['Safety & Trip PIN', 'How to book a ride?', 'Install App'],
            ];
        }

        if ($this->matchesAny($text, ['pin', 'qr', 'sos', 'emergency', 'safety', 'trip chat', 'message rider', 'proof of delivery', 'recycle bin'])) {
            return [
                'reply' => "Every active **RiderHub** trip includes built-in safety & communication tools:\n• **4-Digit Trip PIN & QR Code** to verify your rider/passenger\n• **Live Trip Chat** with photos, emojis, and Seen receipts\n• **One-Tap SOS & 911 Bar** + live GPS tracking\n• **Proof of Delivery Photo** on completed trips",
                'actions' => $this->primaryActions($user),
                'suggestions' => ['Check my booking status', 'How to book a ride?', 'Payment options'],
            ];
        }

        // 5. Natural greetings, thanks & identity (scoped to RiderHub)
        if (preg_match('/^(h+i+|h+e+l+o+|h+a+l+o+|h+e+y+|y+o+|kumusta|kamusta|musta|good\s+(morning|afternoon|evening|night)|maayong\s+(buntag|hapon|gabii))[\s!?.]*$/i', trim($message))) {
            $hour = (int) now()->timezone('Asia/Manila')->format('G');
            $greetingName = $user ? ' '.Str::before($user->name, ' ') : '';
            $timeGreeting = match (true) {
                $hour >= 5 && $hour < 12 => "Good morning{$greetingName}! Welcome to **RiderHub AI**. How can I assist you with your rides, deliveries, or fares today?",
                $hour >= 12 && $hour < 18 => "Good afternoon{$greetingName}! Welcome to **RiderHub AI**. How can I assist you with your rides, deliveries, or fares today?",
                default => "Good evening{$greetingName}! Welcome to **RiderHub AI**. How can I assist you with your rides, deliveries, or fares tonight?",
            };

            return [
                'reply' => $timeGreeting,
                'actions' => $this->primaryActions($user),
                'suggestions' => ['Estimate fare for 5 km', 'Promo codes', 'Check Tagoloan weather', 'Install App'],
            ];
        }

        if (preg_match('/^(thanks|thank you|ty|salamat|maraming salamat|daghang salamat|tnx)[\s!?.]*$/i', trim($message))) {
            return [
                'reply' => "You're very welcome! Let me know anytime if you need help with **RiderHub** bookings, fares, weather, or tracking. Ride safe!",
                'actions' => [],
                'suggestions' => ['Check Tagoloan weather', 'Estimate fare for 5 km', 'Promo codes'],
            ];
        }

        if ($this->matchesAny($text, ['who are you', 'what is your name', 'sino ka', 'kinsa ka'])) {
            return [
                'reply' => "I'm **RiderHub AI** — your dedicated mobility concierge for **RiderHub Misamis Oriental**. I can help with ride & delivery bookings, fare estimates, promo codes, live weather, tracking, payments, and app installation.",
                'actions' => $this->primaryActions($user),
                'suggestions' => ['How to book a ride?', 'Estimate fare for 5 km', 'Promo codes', 'Install App'],
            ];
        }

        // 6. Strict Domain Guardrail: block off-topic tasks (grammar, essays, homework, coding, trivia) AND only invoke LLM for RiderHub mobility topics
        $isOffTopicTask = $this->matchesAny($text, [
            'grammar', 'proofread', 'paraphrase', 'summarize this', 'essay', 'poem', 'story', 'joke', 'riddle',
            'homework', 'assignment', 'thesis', 'write code', 'python', 'javascript', 'java ', 'c++', 'sql query',
            'recipe', 'how to cook', 'translate ', 'love advice', 'horoscope', 'who is the president', 'capital of',
            'solve for x', 'derivative', 'integral', 'lyrics', 'sing a song',
        ]);

        $isRiderHubTopic = ! $isOffTopicTask && $this->matchesAny($text, [
            'riderhub', 'ride', 'rider', 'driver', 'book', 'booking', 'trip', 'deliver', 'delivery', 'parcel', 'package',
            'tagoloan', 'misamis', 'cdo', 'cagayan', 'villanueva', 'jasaan', 'baluarte', 'poblacion', 'casinglot',
            'pickup', 'drop', 'dropoff', 'map', 'gps', 'track', 'eta', 'route', 'fare', 'price', 'rate', 'tip',
            'pay', 'payment', 'cash', 'gcash', 'maya', 'card', 'receipt', 'pdf', 'history', 'rating', 'review',
            'account', 'password', 'otp', 'email', 'admin', 'dispatch', 'chat', 'app', 'apk', 'kyc', 'license', 'promo', 'schedule',
        ]);

        if ($isRiderHubTopic && ($llmReply = $this->askConfiguredLlm($message, $user, $history))) {
            return [
                'reply' => $llmReply,
                'actions' => $this->primaryActions($user),
                'suggestions' => ['Estimate fare for 5 km', 'Check Tagoloan weather', 'Promo codes', 'Payment options'],
                'source' => 'ai',
            ];
        }

        // 7. Strict Off-Topic / Non-Related Guardrail Response
        return [
            'reply' => "I apologize, but I am specifically designed to assist with **RiderHub Misamis Oriental** inquiries only.\n\nI can only answer questions related to:\n• **Booking Rides & Express Parcel Delivery**\n• **Fare Estimates, Promo Codes & Payments** (Cash, GCash, Maya, Card)\n• **Live GPS Tracking, Trip PIN/QR, SOS & In-App Chat**\n• **Rider KYC Verification, Online Status & Earnings**\n• **Tagoloan & Misamis Oriental Coverage, Live Weather & Mobile App Install**",
            'actions' => $this->primaryActions($user),
            'suggestions' => ['How to book a ride?', 'Estimate fare for 5 km', 'Promo codes', 'Payment options', 'Install App'],
            'source' => 'guardrail',
        ];
    }

    private function weatherReply(?User $user, ?float $lat, ?float $lng): array
    {
        $data = $this->weather->current(
            $lat ?? (float) config('riderhub.map.center.lat', 8.5378),
            $lng ?? (float) config('riderhub.map.center.lng', 124.7536),
        );

        if ($data['available']) {
            return [
                'reply' => sprintf(
                    "Live weather in Tagoloan, Misamis Oriental: %s at %.1f°C (feels like %.1f°C, humidity %d%%, wind %.1f km/h, rain chance %d%%). %s",
                    $data['label'],
                    $data['temperature'],
                    $data['feels_like'],
                    $data['humidity'],
                    $data['wind_kmh'],
                    $data['rain_chance'],
                    $data['advisory'],
                ),
                'actions' => $this->primaryActions($user),
                'suggestions' => ['Estimate fare for 5 km', 'Check my booking status', 'Payment options'],
            ];
        }

        return [
            'reply' => 'Live weather data is temporarily unreachable, so please check local skies in Tagoloan before heading out.',
            'actions' => $this->primaryActions($user),
            'suggestions' => ['Estimate fare for 5 km', 'About RiderHub'],
        ];
    }

    private function fareReply(string $text, array $fare, ?User $user): array
    {
        if (preg_match('/(\d+(?:\.\d+)?)\s*(?:km|kilometer|kilometers|kilometro)/i', $text, $matches)) {
            $km = max(0.1, min(200.0, (float) $matches[1]));
            $estimated = round($fare['base'] + ($km * $fare['per_km']), 2);

            return [
                'reply' => sprintf(
                    'For a %.1f km trip in Tagoloan, the estimated RiderHub fare is ₱%s (₱%.2f base fare + ₱%.2f/km). Final fare is calculated automatically from your exact pickup and drop-off pins.',
                    $km,
                    number_format($estimated, 2),
                    $fare['base'],
                    $fare['per_km'],
                ),
                'actions' => $user?->role === 'customer'
                    ? [['label' => 'Book this trip', 'url' => route('customer.bookings.create')]]
                    : ($user ? [] : [['label' => 'Sign up & book', 'url' => route('register')]]),
                'suggestions' => ['Payment options', 'Check Tagoloan weather'],
            ];
        }

        return [
            'reply' => sprintf(
                'RiderHub fares start at a ₱%.2f base fare plus ₱%.2f per kilometer. Try asking "Estimate fare for 5 km" or pin your Tagoloan route on the booking map!',
                $fare['base'],
                $fare['per_km'],
            ),
            'actions' => $user?->role === 'customer'
                ? [['label' => 'Open booking map', 'url' => route('customer.bookings.create')]]
                : [],
            'suggestions' => ['Estimate fare for 3 km', 'Estimate fare for 8 km', 'Payment options'],
        ];
    }

    private function bookingStatusReply(?User $user): array
    {
        if (! $user) {
            return [
                'reply' => 'Log in to check your live booking status and track your rider in real time on our Tagoloan map.',
                'actions' => [
                    ['label' => 'Log in', 'url' => route('login')],
                    ['label' => 'Create account', 'url' => route('register')],
                ],
                'suggestions' => ['Estimate fare for 5 km', 'Check Tagoloan weather'],
            ];
        }

        if ($user->role === 'customer') {
            $latest = $user->bookings()->with(['rider', 'payment'])->latest()->first();

            if (! $latest) {
                return [
                    'reply' => 'You do not have any bookings yet. Ready to book your first ride or delivery in Tagoloan?',
                    'actions' => [['label' => 'Create a booking', 'url' => route('customer.bookings.create')]],
                    'suggestions' => ['Estimate fare for 5 km', 'Check Tagoloan weather'],
                ];
            }

            $statusText = str_replace('_', ' ', $latest->status);
            $riderNote = $latest->rider ? " Assigned rider: {$latest->rider->name}." : ' Waiting for a nearby rider to accept.';
            $paymentNote = $latest->payment ? " Payment ({$latest->payment->method}): {$latest->payment->status}." : '';

            return [
                'reply' => sprintf(
                    'Your latest %s (#%d) from %s to %s is currently %s (₱%s).%s%s',
                    $latest->type,
                    $latest->id,
                    $latest->pickup_address,
                    $latest->dropoff_address,
                    $statusText,
                    number_format($latest->fare, 2),
                    $riderNote,
                    $paymentNote,
                ),
                'actions' => [
                    ['label' => 'Open booking & live map', 'url' => route('customer.bookings.show', $latest)],
                    ['label' => 'All bookings', 'url' => route('customer.bookings.index')],
                ],
                'suggestions' => ['Check Tagoloan weather', 'How do I cancel?'],
            ];
        }

        if ($user->role === 'rider') {
            $active = $user->riderBookings()->with('customer')->whereIn('status', ['accepted', 'picked_up'])->latest()->first();
            $openCount = Booking::query()
                ->whereNull('rider_id')
                ->where('status', 'pending')
                ->where(fn ($q) => $q->where('payment_method', 'cash')->orWhereHas('payment', fn ($p) => $p->where('status', 'paid')))
                ->count();

            if ($active) {
                return [
                    'reply' => sprintf(
                        'You have an active %s (#%d) for %s — status: %s. Pickup: %s → Drop-off: %s.',
                        $active->type,
                        $active->id,
                        $active->customer->name,
                        str_replace('_', ' ', $active->status),
                        $active->pickup_address,
                        $active->dropoff_address,
                    ),
                    'actions' => [['label' => 'Go to rider dashboard', 'url' => route('rider.dashboard')]],
                    'suggestions' => ['Check Tagoloan weather'],
                ];
            }

            return [
                'reply' => "You don't have an active trip right now, and there are {$openCount} open booking request(s) waiting in Tagoloan.",
                'actions' => [['label' => 'Browse open requests', 'url' => route('rider.bookings.index')]],
                'suggestions' => ['Check Tagoloan weather'],
            ];
        }

        $activeCount = Booking::whereIn('status', ['accepted', 'picked_up'])->count();
        $pendingCount = Booking::where('status', 'pending')->count();
        $completedCount = Booking::where('status', 'completed')->count();

        return [
            'reply' => "Platform snapshot: {$activeCount} active trip(s), {$pendingCount} pending booking(s), and {$completedCount} completed trip(s).",
            'actions' => [
                ['label' => 'Operations dashboard', 'url' => route('admin.dashboard')],
                ['label' => 'Manage bookings', 'url' => route('admin.bookings.index')],
            ],
            'suggestions' => ['Check Tagoloan weather'],
        ];
    }

    /**
     * Calls Repohive Cloud AI Gateway, Gemini, Groq, or OpenAI if configured.
     *
     * @param  list<array{role: string, text: string}>  $history
     */
    private function askConfiguredLlm(string $message, ?User $user, array $history): ?string
    {
        if (app()->runningUnitTests()) {
            return null;
        }

        $systemPrompt = $this->buildSystemPrompt($user);

        // 0. Repohive Cloud AI Gateway (Sir Kent's Cloud AI — GPT-4o Mini / GPT-4o)
        $repohiveKey = config('services.repohive.ai_key');
        $repohiveUrl = (string) config('services.repohive.ai_url', 'https://apicloud.repohive.com/api/ai/chat');
        if (is_string($repohiveKey) && trim($repohiveKey) !== '' && ! app()->runningUnitTests()) {
            try {
                $messages = [];
                foreach (array_slice($history, -8) as $turn) {
                    $messages[] = ['role' => $turn['role'], 'content' => $turn['text']];
                }
                $messages[] = ['role' => 'user', 'content' => $message];

                $response = Http::withToken(trim($repohiveKey))
                    ->acceptJson()
                    ->timeout(15)
                    ->post($repohiveUrl, [
                        'system_prompt' => $systemPrompt,
                        'message' => $message,
                        'messages' => $messages,
                        'model' => (string) config('services.repohive.ai_model', 'gpt-4o-mini'),
                        'temperature' => 0.7,
                        'max_tokens' => 450,
                    ]);

                $reply = data_get($response->json(), 'message')
                    ?? data_get($response->json(), 'data.message')
                    ?? data_get($response->json(), 'choices.0.message.content');
                if ($response->successful() && is_string($reply) && trim($reply) !== '') {
                    return trim($reply);
                }
            } catch (\Throwable) {
                // Fall through cleanly to next configured provider.
            }
        }

        // 1. Google Gemini API (supports both AI Studio "AIza..." keys and Vertex AI Express "AQ...." keys)
        $geminiKey = config('services.gemini.api_key');
        if (is_string($geminiKey) && trim($geminiKey) !== '') {
            $cleanKey = trim($geminiKey);
            $isVertexExpressKey = str_starts_with($cleanKey, 'AQ.');
            $configuredModel = (string) config('services.gemini.model', 'gemini-2.5-flash');
            $candidateModels = array_values(array_unique([$configuredModel, 'gemini-2.0-flash', 'gemini-1.5-flash']));

            $contents = [];
            foreach (array_slice($history, -8) as $turn) {
                $contents[] = [
                    'role' => $turn['role'] === 'assistant' ? 'model' : 'user',
                    'parts' => [['text' => $turn['text']]],
                ];
            }
            $contents[] = ['role' => 'user', 'parts' => [['text' => $message]]];

            foreach ($candidateModels as $model) {
                try {
                    $endpoint = $isVertexExpressKey
                        ? "https://aiplatform.googleapis.com/v1/publishers/google/models/{$model}:generateContent?key=".urlencode($cleanKey)
                        : "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=".urlencode($cleanKey);

                    $response = Http::acceptJson()
                        ->timeout(15)
                        ->post($endpoint, [
                            'system_instruction' => ['parts' => [['text' => $systemPrompt]]],
                            'contents' => $contents,
                            'generationConfig' => [
                                'temperature' => 0.7,
                                'maxOutputTokens' => 450,
                            ],
                        ]);

                    $reply = data_get($response->json(), 'candidates.0.content.parts.0.text');
                    if ($response->successful() && is_string($reply) && trim($reply) !== '') {
                        return trim($reply);
                    }
                } catch (\Throwable) {
                    // Try next model or fall through cleanly without throwing errors.
                }
            }
        }

        // 2. Groq API (Ultra-fast & free tier available via console.groq.com)
        $groqKey = config('services.groq.api_key');
        if (is_string($groqKey) && trim($groqKey) !== '') {
            $configuredModel = (string) config('services.groq.model', 'openai/gpt-oss-120b');
            $candidateModels = array_values(array_unique([$configuredModel, 'openai/gpt-oss-120b', 'openai/gpt-oss-20b', 'llama-3.3-70b-versatile']));

            $messages = [['role' => 'system', 'content' => $systemPrompt]];
            foreach (array_slice($history, -8) as $turn) {
                $messages[] = ['role' => $turn['role'], 'content' => $turn['text']];
            }
            $messages[] = ['role' => 'user', 'content' => $message];

            foreach ($candidateModels as $model) {
                try {
                    $response = Http::withToken(trim($groqKey))
                        ->acceptJson()
                        ->timeout(15)
                        ->post('https://api.groq.com/openai/v1/chat/completions', [
                            'model' => $model,
                            'messages' => $messages,
                            'temperature' => 0.7,
                            'max_tokens' => 450,
                        ]);

                    $reply = data_get($response->json(), 'choices.0.message.content');
                    if ($response->successful() && is_string($reply) && trim($reply) !== '') {
                        return trim($reply);
                    }
                } catch (\Throwable) {
                    // Try next model or fall through cleanly.
                }
            }
        }

        // 3. OpenAI API
        $openaiKey = config('services.openai.api_key');
        if (is_string($openaiKey) && trim($openaiKey) !== '') {
            try {
                $model = (string) config('services.openai.model', 'gpt-4o-mini');
                $messages = [['role' => 'system', 'content' => $systemPrompt]];
                foreach (array_slice($history, -8) as $turn) {
                    $messages[] = ['role' => $turn['role'], 'content' => $turn['text']];
                }
                $messages[] = ['role' => 'user', 'content' => $message];

                $response = Http::withToken(trim($openaiKey))
                    ->acceptJson()
                    ->timeout(15)
                    ->post('https://api.openai.com/v1/chat/completions', [
                        'model' => $model,
                        'messages' => $messages,
                        'temperature' => 0.7,
                        'max_tokens' => 400,
                    ]);

                $reply = data_get($response->json(), 'choices.0.message.content');
                if ($response->successful() && is_string($reply) && trim($reply) !== '') {
                    return trim($reply);
                }
            } catch (\Throwable) {
                // Fall through cleanly.
            }
        }

        return null;
    }

    private function buildSystemPrompt(?User $user): string
    {
        $fare = config('riderhub.fare', ['base' => 55.00, 'per_km' => 18.50]);
        $now = now()->timezone('Asia/Manila')->format('l, F j, Y g:i A');
        $userContext = $user ? "Signed-in user: {$user->name} (role: {$user->role})." : 'User is a guest visitor.';

        return "You are RiderHub AI, a dedicated, polite assistant strictly scoped to RiderHub — a ride-booking and express delivery platform in Tagoloan and Misamis Oriental, Philippines. "
            ."Current Philippine time: {$now}. "
            ."Fare formula: ₱{$fare['base']} base + ₱{$fare['per_km']}/km. Supports Cash and PayMongo (GCash, Maya, Card). Promo codes: TAGOLOAN20, FIRSTTRIP, MISOR15. {$userContext} "
            ."STRICT RULE: You may ONLY answer questions about RiderHub (bookings, rides, parcel delivery, fares, promos, payments, live GPS tracking, Trip PIN/QR, SOS, in-app chat, rider KYC/earnings, Misamis Oriental coverage, local weather, and installing the RiderHub app). "
            ."If the user asks anything unrelated to RiderHub, politely refuse and list the RiderHub topics you can help with. Keep replies concise (1-4 sentences) and use **bold** for key terms.";
    }

    private function tryMath(string $message): ?string
    {
        // Extract a safe arithmetic expression containing digits, operators, parentheses, and decimals.
        if (! preg_match('/(?:^|[\s:])(\(?-?\d+(?:\.\d+)?(?:\s*[+\-*\/x×÷]\s*\(?-?\d+(?:\.\d+)?\)?)+)/i', $message, $match)) {
            return null;
        }

        $expr = str_replace(['x', 'X', '×', '÷'], ['*', '*', '*', '/'], trim($match[1]));
        if (! preg_match('/^[0-9+\-*\/().\s]+$/', $expr)) {
            return null;
        }

        try {
            $result = $this->evaluateSimpleExpression($expr);
            if ($result === null || ! is_finite($result)) {
                return null;
            }
            $formatted = fmod($result, 1.0) === 0.0 ? number_format($result, 0) : rtrim(rtrim(number_format($result, 4, '.', ','), '0'), '.');

            return "{$expr} = {$formatted}";
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Safe recursive-descent arithmetic evaluator (no eval()).
     */
    private function evaluateSimpleExpression(string $expr): ?float
    {
        $tokens = [];
        $len = strlen($expr);
        $i = 0;
        while ($i < $len) {
            if (ctype_space($expr[$i])) {
                $i++;
                continue;
            }
            if (ctype_digit($expr[$i]) || $expr[$i] === '.') {
                $num = '';
                while ($i < $len && (ctype_digit($expr[$i]) || $expr[$i] === '.')) {
                    $num .= $expr[$i++];
                }
                $tokens[] = (float) $num;
                continue;
            }
            if (in_array($expr[$i], ['+', '-', '*', '/', '(', ')'], true)) {
                $tokens[] = $expr[$i++];
                continue;
            }

            return null;
        }

        $pos = 0;
        $parseExpr = function () use (&$tokens, &$pos, &$parseTerm): float {
            $left = $parseTerm();
            while (isset($tokens[$pos]) && in_array($tokens[$pos], ['+', '-'], true)) {
                $op = $tokens[$pos++];
                $right = $parseTerm();
                $left = $op === '+' ? $left + $right : $left - $right;
            }

            return $left;
        };
        $parseTerm = function () use (&$tokens, &$pos, &$parseFactor): float {
            $left = $parseFactor();
            while (isset($tokens[$pos]) && in_array($tokens[$pos], ['*', '/'], true)) {
                $op = $tokens[$pos++];
                $right = $parseFactor();
                if ($op === '/' && $right == 0.0) {
                    throw new \DivisionByZeroError();
                }
                $left = $op === '*' ? $left * $right : $left / $right;
            }

            return $left;
        };
        $parseFactor = function () use (&$tokens, &$pos, &$parseExpr, &$parseFactor): float {
            if (! isset($tokens[$pos])) {
                throw new \RuntimeException('Unexpected end');
            }
            if ($tokens[$pos] === '-') {
                $pos++;

                return -$parseFactor();
            }
            if ($tokens[$pos] === '(') {
                $pos++;
                $val = $parseExpr();
                if (($tokens[$pos] ?? null) !== ')') {
                    throw new \RuntimeException('Missing )');
                }
                $pos++;

                return $val;
            }
            if (is_float($tokens[$pos])) {
                return $tokens[$pos++];
            }
            throw new \RuntimeException('Invalid token');
        };

        $val = $parseExpr();

        return $pos === count($tokens) ? $val : null;
    }

    /**
     * Searches Wikipedia for an accurate, concise factual summary (free, no API key needed).
     */
    private function lookupWikipedia(string $message): ?string
    {
        $query = preg_replace(
            '/^(what is|what are|who is|who was|where is|tell me about|explain|define|ano ang|sino si|saan ang|unsa ang|kinsa si|asa ang)\s+/i',
            '',
            trim($message),
        );
        $query = trim((string) $query, " \t\n\r\0\x0B?!.");

        if (strlen($query) < 2) {
            return null;
        }

        try {
            $search = Http::withHeaders(['User-Agent' => 'RiderHubCapstone/1.0 (https://riderhub.online)'])
                ->acceptJson()
                ->timeout(6)
                ->get('https://en.wikipedia.org/w/api.php', [
                    'action' => 'query',
                    'list' => 'search',
                    'srsearch' => $query,
                    'srlimit' => 1,
                    'format' => 'json',
                ]);

            $title = data_get($search->json(), 'query.search.0.title');
            if (! $search->successful() || ! is_string($title) || $title === '') {
                return null;
            }

            // Ensure the Wikipedia title actually matches at least one meaningful word from the query.
            $stopWords = ['the', 'and', 'for', 'with', 'from', 'that', 'this', 'san', 'saan', 'mag', 'ang', 'mga', 'how', 'what', 'who', 'where', 'when', 'why', 'can', 'you', 'ako', 'naman', 'lang', 'ba'];
            $queryWords = array_values(array_filter(
                preg_split('/[^a-z0-9]+/i', Str::lower($query)) ?: [],
                fn (string $w): bool => strlen($w) >= 3 && ! in_array($w, $stopWords, true),
            ));
            $lowerTitle = Str::lower($title);
            $hasMatch = false;
            foreach ($queryWords as $word) {
                if (Str::contains($lowerTitle, $word)) {
                    $hasMatch = true;
                    break;
                }
            }
            if (! $hasMatch) {
                return null;
            }

            $summary = Http::withHeaders(['User-Agent' => 'RiderHubCapstone/1.0 (https://riderhub.online)'])
                ->acceptJson()
                ->timeout(6)
                ->get('https://en.wikipedia.org/api/rest_v1/page/summary/'.rawurlencode(str_replace(' ', '_', $title)));

            $extract = data_get($summary->json(), 'extract');
            if (! $summary->successful() || ! is_string($extract) || trim($extract) === '') {
                return null;
            }

            return Str::limit(trim($extract), 420);
        } catch (ConnectionException) {
            return null;
        }
    }

    /**
     * @param  list<string>  $needles
     */
    private function matchesAny(string $haystack, array $needles): bool
    {
        foreach ($needles as $needle) {
            if (Str::contains($haystack, $needle)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Parses natural-language booking requests in English, Tagalog, or Bisaya
     * (e.g. "gusto ko mag book ug ride naa ko sa tcc karun padulong santa ana")
     * and compiles all booking fields for 1-click Auto-Book or Pre-Filled Form navigation.
     *
     * @param  array{base: float, per_km: float}  $fare
     * @return array{reply: string, actions: list<array{label: string, url: string}>, suggestions: list<string>, booking_draft?: array<string, mixed>, source: string}|null
     */
    private function tryCompileBookingIntent(string $text, string $rawMessage, array $fare, ?User $user): ?array
    {
        $hasBookingIntent = $this->matchesAny($text, [
            'book', 'magbook', 'pabook', 'pa book', 'mag book', 'pa-book',
            'padulong', 'paingon', 'papunta', 'patungo', 'hatod', 'pahatud',
            'padala', 'magpadala', 'send a package', 'send parcel', 'deliver',
        ]);

        // Don't hijack "how to book" / "status ng booking" / "cancel booking" questions
        if (! $hasBookingIntent || $this->matchesAny($text, ['how to book', 'paano mag book', 'unsaon pag book', 'cancel', 'kansel', 'status', 'my booking'])) {
            return null;
        }

        $places = [
            ['aliases' => ['tagoloan community college', 'tcc'], 'name' => 'Tagoloan Community College (TCC), Baluarte, Tagoloan', 'lat' => 8.5389, 'lng' => 124.7568],
            ['aliases' => ['tagoloan municipal hall', 'municipal hall', 'munisipyo'], 'name' => 'Tagoloan Municipal Hall, Poblacion, Tagoloan', 'lat' => 8.5382, 'lng' => 124.7540],
            ['aliases' => ['tagoloan public market', 'public market', 'mercado', 'palengke'], 'name' => 'Tagoloan Public Market, Tagoloan, Misamis Oriental', 'lat' => 8.5365, 'lng' => 124.7528],
            ['aliases' => ['phividec'], 'name' => 'Phividec Industrial Estate, Tagoloan, Misamis Oriental', 'lat' => 8.5620, 'lng' => 124.7750],
            ['aliases' => ['sta. ana', 'sta ana', 'santa ana'], 'name' => 'Sta. Ana, Tagoloan, Misamis Oriental', 'lat' => 8.5553, 'lng' => 124.7706],
            ['aliases' => ['santa cruz', 'sta cruz', 'sta. cruz'], 'name' => 'Santa Cruz, Tagoloan, Misamis Oriental', 'lat' => 8.5415, 'lng' => 124.7495],
            ['aliases' => ['poblacion', 'tagoloan plaza', 'plaza'], 'name' => 'Poblacion, Tagoloan, Misamis Oriental', 'lat' => 8.5378, 'lng' => 124.7536],
            ['aliases' => ['baluarte'], 'name' => 'Baluarte, Tagoloan, Misamis Oriental', 'lat' => 8.5450, 'lng' => 124.7640],
            ['aliases' => ['casinglot'], 'name' => 'Casinglot, Tagoloan, Misamis Oriental', 'lat' => 8.5267, 'lng' => 124.7574],
            ['aliases' => ['natumolan'], 'name' => 'Natumolan, Tagoloan, Misamis Oriental', 'lat' => 8.5320, 'lng' => 124.7710],
            ['aliases' => ['mohon'], 'name' => 'Mohon, Tagoloan, Misamis Oriental', 'lat' => 8.5407, 'lng' => 124.7830],
            ['aliases' => ['gracia'], 'name' => 'Gracia, Tagoloan, Misamis Oriental', 'lat' => 8.5290, 'lng' => 124.7485],
            ['aliases' => ['rosario'], 'name' => 'Rosario, Tagoloan, Misamis Oriental', 'lat' => 8.5160, 'lng' => 124.7820],
            ['aliases' => ['sugbongcogon'], 'name' => 'Sugbongcogon, Tagoloan, Misamis Oriental', 'lat' => 8.5495, 'lng' => 124.7455],
            ['aliases' => ['sm uptown', 'sm city cdo uptown', 'upper carmen'], 'name' => 'SM City CDO Uptown, Upper Carmen, CDO', 'lat' => 8.4547, 'lng' => 124.6238],
            ['aliases' => ['sm cdo', 'sm downtown', 'sm premier'], 'name' => 'SM CDO Downtown, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4856, 'lng' => 124.6565],
            ['aliases' => ['limketkai', 'lkk'], 'name' => 'Limketkai Center, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4806, 'lng' => 124.6562],
            ['aliases' => ['centrio', 'ayala'], 'name' => 'Centrio Ayala Mall, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4842, 'lng' => 124.6512],
            ['aliases' => ['gaisano'], 'name' => 'Gaisano City Mall, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4859, 'lng' => 124.6497],
            ['aliases' => ['agora'], 'name' => 'Agora Bus Terminal, Lapasan, Cagayan de Oro', 'lat' => 8.4876, 'lng' => 124.6584],
            ['aliases' => ['ustp'], 'name' => 'USTP CDO, Lapasan, Cagayan de Oro', 'lat' => 8.4858, 'lng' => 124.6568],
            ['aliases' => ['divisoria'], 'name' => 'Divisoria, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4772, 'lng' => 124.6459],
            ['aliases' => ['xavier', 'ateneo'], 'name' => 'Xavier University (Ateneo de Cagayan), CDO', 'lat' => 8.4761, 'lng' => 124.6467],
            ['aliases' => ['nmmc', 'provincial hospital'], 'name' => 'Northern Mindanao Medical Center (NMMC), CDO', 'lat' => 8.4819, 'lng' => 124.6476],
            ['aliases' => ['bulua'], 'name' => 'Bulua Bus Terminal, Cagayan de Oro, Misamis Oriental', 'lat' => 8.5112, 'lng' => 124.6095],
            ['aliases' => ['bugo'], 'name' => 'Bugo, Cagayan de Oro, Misamis Oriental', 'lat' => 8.5082, 'lng' => 124.7530],
            ['aliases' => ['puerto'], 'name' => 'Puerto, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4875, 'lng' => 124.7480],
            ['aliases' => ['agusan'], 'name' => 'Agusan, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4820, 'lng' => 124.7310],
            ['aliases' => ['tablon'], 'name' => 'Tablon, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4825, 'lng' => 124.7185],
            ['aliases' => ['cugman'], 'name' => 'Cugman, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4765, 'lng' => 124.7025],
            ['aliases' => ['gusa'], 'name' => 'Gusa, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4775, 'lng' => 124.6775],
            ['aliases' => ['lapasan'], 'name' => 'Lapasan, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4852, 'lng' => 124.6615],
            ['aliases' => ['carmen'], 'name' => 'Carmen, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4808, 'lng' => 124.6375],
            ['aliases' => ['kauswagan'], 'name' => 'Kauswagan, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4945, 'lng' => 124.6352],
            ['aliases' => ['macasandig'], 'name' => 'Macasandig, Cagayan de Oro, Misamis Oriental', 'lat' => 8.4638, 'lng' => 124.6455],
            ['aliases' => ['villanueva'], 'name' => 'Villanueva, Misamis Oriental', 'lat' => 8.5844, 'lng' => 124.7775],
            ['aliases' => ['jasaan'], 'name' => 'Jasaan, Misamis Oriental', 'lat' => 8.6544, 'lng' => 124.7535],
            ['aliases' => ['opol'], 'name' => 'Opol, Misamis Oriental', 'lat' => 8.5194, 'lng' => 124.5720],
            ['aliases' => ['el salvador'], 'name' => 'El Salvador City, Misamis Oriental', 'lat' => 8.5633, 'lng' => 124.5228],
            ['aliases' => ['alubijid'], 'name' => 'Alubijid, Misamis Oriental', 'lat' => 8.5706, 'lng' => 124.4750],
            ['aliases' => ['laguindingan', 'airport'], 'name' => 'Laguindingan Airport, Misamis Oriental', 'lat' => 8.6122, 'lng' => 124.4565],
            ['aliases' => ['claveria'], 'name' => 'Claveria, Misamis Oriental', 'lat' => 8.6100, 'lng' => 124.8944],
            ['aliases' => ['balingasag'], 'name' => 'Balingasag, Misamis Oriental', 'lat' => 8.7436, 'lng' => 124.7764],
            ['aliases' => ['gingoog'], 'name' => 'Gingoog City, Misamis Oriental', 'lat' => 8.8211, 'lng' => 125.1003],
        ];

        $matches = [];
        foreach ($places as $place) {
            foreach ($place['aliases'] as $alias) {
                if (preg_match('/\b'.preg_quote($alias, '/').'\b/i', $text, $m, PREG_OFFSET_CAPTURE)) {
                    $matches[] = [
                        'pos' => (int) $m[0][1],
                        'place' => $place,
                    ];
                    break;
                }
            }
        }

        // Deduplicate by place name and sort by appearance order in the user's message
        usort($matches, static fn (array $a, array $b): int => $a['pos'] <=> $b['pos']);
        $uniquePlaces = [];
        foreach ($matches as $m) {
            $name = $m['place']['name'];
            if (! isset($uniquePlaces[$name])) {
                $uniquePlaces[$name] = $m['place'];
            }
        }
        $ordered = array_values($uniquePlaces);

        // If fewer than 2 hardcoded places matched, extract ANY natural-language pickup & drop-off phrases
        // (Bisaya: "naa ko sa X padulong Y", "gikan X paingon Y"; Tagalog: "nasa X papunta Y"; English: "from X to Y")
        // and resolve them live via ArcGIS World GeocodeServer + Nominatim bounded to Misamis Oriental!
        if (count($ordered) < 2) {
            $extracted = $this->extractRoutePhrases($rawMessage);
            if ($extracted !== null) {
                [$pickupQuery, $dropoffQuery] = $extracted;

                // Reject known outside-Misamis-Oriental cities with a clear helpful notice
                if (preg_match('/\b(davao|manila|cebu|makati|quezon city|iligan|butuan|surigao|zamboanga|bukidnon|malaybalay|valencia|bohol|iloilo|bacolod|baguio|palawan|gensan|general santos|cotabato|marawi|dipolog|pagadian|ozamiz|camiguin)\b/i', $pickupQuery.' '.$dropoffQuery)) {
                    return [
                        'reply' => "RiderHub currently operates within **Tagoloan & Misamis Oriental only** (e.g., Tagoloan, Cagayan de Oro, Villanueva, Jasaan, Opol, El Salvador, Balingasag, Gingoog). Please enter a pickup and drop-off inside Misamis Oriental and I'll compile your booking right away!",
                        'actions' => $user?->role === 'customer'
                            ? [['label' => 'Open Booking Map', 'url' => route('customer.bookings.create')]]
                            : [],
                        'suggestions' => ['Book ride from TCC to Sta. Ana', 'Book ride from Mohon to SM CDO'],
                        'source' => 'ai_booking_compiler',
                    ];
                }

                $resolvedPickup = $this->resolveMisOrPlace($pickupQuery, $places);
                $resolvedDropoff = $this->resolveMisOrPlace($dropoffQuery, $places);

                if ($resolvedPickup && $resolvedDropoff) {
                    $ordered = [$resolvedPickup, $resolvedDropoff];
                }
            }
        }

        if (count($ordered) < 2) {
            // If user clearly asked to book ("gusto ko mag book ug ride") without giving both places, guide them!
            if ($this->matchesAny($text, ['gusto ko mag book', 'pa book', 'pabook', 'magbook', 'book me', 'book a ride', 'book ride', 'book delivery', 'magpadala'])) {
                return [
                    'reply' => "I'd love to book that for you! Just tell me your **pickup** and **drop-off** (any barangay, zone, street, or landmark in Tagoloan / Misamis Oriental), plus **Cash** or **GCash/QR Ph**.\n\n**Examples:**\n• *\"Naa ko sa Zone 1 Mohon padulong Jollibee Tagoloan\"*\n• *\"Book ride from TCC to Sta. Ana\"*\n• *\"Pa book delivery from Baluarte to SM CDO gcash\"*",
                    'actions' => $user?->role === 'customer'
                        ? [['label' => 'Open Booking Form', 'url' => route('customer.bookings.create')]]
                        : [],
                    'suggestions' => ['Book ride from TCC to Sta. Ana', 'Book ride from Mohon to SM CDO'],
                    'source' => 'ai_booking_compiler',
                ];
            }

            return null;
        }

        $pickup = $ordered[0];
        $dropoff = $ordered[1];

        if (strtolower($pickup['name']) === strtolower($dropoff['name'])) {
            return [
                'reply' => "Your pickup and drop-off appear to be the **same location** ({$pickup['name']}). Please tell me a different destination so I can calculate your fare and compile your booking!",
                'actions' => [],
                'suggestions' => ['Book ride from TCC to Sta. Ana', 'Book ride from Mohon to SM CDO'],
                'source' => 'ai_booking_compiler',
            ];
        }

        $type = $this->matchesAny($text, ['delivery', 'parcel', 'package', 'padala', 'magpadala', 'box', 'documents']) ? 'delivery' : 'ride';
        $paymentMethod = $this->matchesAny($text, ['gcash', 'gotyme', 'maya', 'paymaya', 'online', 'qr', 'instapay', 'card', 'paymongo']) ? 'online' : 'cash';
        $itemDesc = $type === 'delivery' ? 'Parcel / Delivery compiled via RiderHub AI' : null;

        // Calculate exact Haversine distance & upfront fare
        $earthKm = 6371.0;
        $dLat = deg2rad($dropoff['lat'] - $pickup['lat']);
        $dLng = deg2rad($dropoff['lng'] - $pickup['lng']);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($pickup['lat'])) * cos(deg2rad($dropoff['lat'])) * sin($dLng / 2) ** 2;
        $distanceKm = round($earthKm * 2 * atan2(sqrt($a), sqrt(1 - $a)), 2);
        $base = (float) ($fare['base'] ?? 55.00);
        $perKm = (float) ($fare['per_km'] ?? 18.50);
        $estFare = round(max(35.00, $base + ($distanceKm * $perKm)), 2);

        $queryParams = array_filter([
            'type' => $type,
            'pickup_address' => $pickup['name'],
            'pickup_lat' => $pickup['lat'],
            'pickup_lng' => $pickup['lng'],
            'dropoff_address' => $dropoff['name'],
            'dropoff_lat' => $dropoff['lat'],
            'dropoff_lng' => $dropoff['lng'],
            'payment_method' => $paymentMethod,
            'item_description' => $itemDesc,
        ], static fn ($v) => $v !== null && $v !== '');

        $serviceLabel = $type === 'delivery' ? 'Express Delivery' : 'Ride';
        $paymentLabel = $paymentMethod === 'online' ? 'GCash / GoTyme (QR Ph) / Maya via PayMongo' : 'Cash to Rider';

        $reply = "✅ **Booking Compiled by RiderHub AI!**\n"
            ."• **Service:** {$serviceLabel}\n"
            ."• **Pickup:** {$pickup['name']}\n"
            ."• **Drop-off:** {$dropoff['name']}\n"
            ."• **Distance:** ~{$distanceKm} km\n"
            ."• **Estimated Fare:** ₱".number_format($estFare, 2)."\n"
            ."• **Payment:** {$paymentLabel}\n\n"
            .($user?->role === 'customer'
                ? 'Tap **⚡ Confirm & Auto-Book Now** below to book immediately, or open the pre-filled booking form to adjust your map pin or add a promo code!'
                : 'Log in as a **Customer** to auto-book this route with 1 tap!');

        $actions = $user?->role === 'customer'
            ? [['label' => 'Open Pre-Filled Form', 'url' => route('customer.bookings.create', $queryParams)]]
            : [
                ['label' => 'Log in to Book', 'url' => route('login')],
                ['label' => 'Register Customer', 'url' => route('register')],
            ];

        return [
            'reply' => $reply,
            'actions' => $actions,
            'booking_draft' => [
                'can_auto_book' => $user?->role === 'customer',
                'store_url' => route('customer.bookings.store'),
                'type' => $type,
                'pickup_address' => $pickup['name'],
                'pickup_lat' => $pickup['lat'],
                'pickup_lng' => $pickup['lng'],
                'dropoff_address' => $dropoff['name'],
                'dropoff_lat' => $dropoff['lat'],
                'dropoff_lng' => $dropoff['lng'],
                'payment_method' => $paymentMethod,
                'item_description' => $itemDesc,
            ],
            'suggestions' => ['Book ride from Mohon to SM CDO', 'Promo codes', 'Check Tagoloan weather'],
            'source' => 'ai_booking_compiler',
        ];
    }

    /**
     * Extracts [pickupQuery, dropoffQuery] from natural English, Tagalog, or Bisaya sentences.
     *
     * @return array{0: string, 1: string}|null
     */
    private function extractRoutePhrases(string $raw): ?array
    {
        $clean = trim(preg_replace('/\s+/', ' ', $raw) ?? '');
        if ($clean === '') {
            return null;
        }

        // Split on destination connectors (Bisaya, Tagalog, English, or arrow)
        $destPattern = '/\b(?:padulong(?:\s+sa)?|paingon(?:\s+sa)?|adto(?:\s+sa)?|papunta(?:\s+sa|\s+ng)?|patungo(?:\s+sa)?|going\s+to|to)\b|→|->/i';
        $parts = preg_split($destPattern, $clean, 2);
        if (! is_array($parts) || count($parts) < 2) {
            return null;
        }

        [$left, $right] = $parts;

        // Extract the pickup phrase after origin markers on the left side
        if (preg_match('/(?:from|gikan(?:\s+sa)?|mula(?:\s+sa)?|galing(?:\s+sa)?|naa\s+ko\s+sa|nasa|here\s+at|at|sa)\s+(.+)$/i', $left, $m)) {
            $pickupRaw = $m[1];
        } else {
            // Strip leading booking command words
            $pickupRaw = preg_replace('/^(?:please|pls|gusto\s+ko|want\s+to|i\s+want\s+to|can\s+you|paki|pa[\s-]?book|mag[\s-]?book|book(?:\s+me)?|ride|delivery|ug|ng|a|an|ko|ako)\s+/i', '', $left) ?? $left;
        }

        // Remove trailing filler words from pickup (e.g. "karun mag book ko ride", "now", "please")
        $pickupClean = preg_replace('/\b(?:karun|karon|ngayon|now|today|mag\s*book.*|book\s*ko.*|pa\s*book.*|gusto\s+ko.*|ug\s+ride|ng\s+ride|ride|delivery|please|pls|po)\b.*$/i', '', $pickupRaw) ?? $pickupRaw;
        $pickupClean = trim($pickupClean, " \t\n\r\0\x0B,.;:!?\"'");

        // Remove trailing payment / filler words from drop-off
        $dropoffClean = preg_replace('/\b(?:via|using|gamit|bayad|pay(?:ment)?|cash|cod|gcash|gotyme|maya|paymaya|online|qr(?:\s*ph)?|instapay|card|paymongo|si\s+ai.*|please|pls|po|lang|nalang|na\s+lang|thank\s*you|thanks|salamat)\b.*$/i', '', $right) ?? $right;
        $dropoffClean = trim($dropoffClean, " \t\n\r\0\x0B,.;:!?\"'");

        if (mb_strlen($pickupClean) < 2 || mb_strlen($dropoffClean) < 2) {
            return null;
        }

        return [$pickupClean, $dropoffClean];
    }

    /**
     * Resolves ANY location name in Tagoloan / Misamis Oriental via local dictionary + ArcGIS + Nominatim.
     *
     * @param  list<array{aliases: list<string>, name: string, lat: float, lng: float}>  $places
     * @return array{name: string, lat: float, lng: float}|null
     */
    private function resolveMisOrPlace(string $query, array $places): ?array
    {
        $qLower = Str::lower(trim($query));
        if ($qLower === '') {
            return null;
        }

        // Tier 1: 0ms instant match against known Tagoloan / MisOr landmarks & barangays
        foreach ($places as $place) {
            foreach ($place['aliases'] as $alias) {
                if ($qLower === $alias || preg_match('/\b'.preg_quote($alias, '/').'\b/i', $qLower)) {
                    // If user gave a more specific prefix like "Zone 1 Mohon", preserve their specific label!
                    $label = mb_strlen($query) > mb_strlen($alias) + 2
                        ? Str::title(trim($query)).' ('.$place['name'].')'
                        : $place['name'];

                    return [
                        'name' => Str::limit($label, 120, ''),
                        'lat' => $place['lat'],
                        'lng' => $place['lng'],
                    ];
                }
            }
        }

        if (app()->runningUnitTests()) {
            return null;
        }

        $bounds = config('riderhub.map.bounds', ['south' => 8.25, 'west' => 124.15, 'north' => 9.05, 'east' => 125.30]);
        $inBounds = static fn (float $lat, float $lng): bool => $lat >= $bounds['south']
            && $lat <= $bounds['north']
            && $lng >= $bounds['west']
            && $lng <= $bounds['east'];

        $searchText = preg_match('/misamis oriental|tagoloan|cagayan de oro|cdo|villanueva|jasaan|opol|el salvador|balingasag|gingoog/i', $query)
            ? $query
            : "{$query}, Misamis Oriental, Philippines";

        // Tier 2: ArcGIS World GeocodeServer (handles Philippine streets, zones, schools, malls, barangays)
        try {
            $arcRes = Http::timeout(4)
                ->acceptJson()
                ->get('https://geocode.arcgis.com/arcgis/rest/services/World/GeocodeServer/findAddressCandidates', [
                    'f' => 'pjson',
                    'singleLine' => $searchText,
                    'countryCode' => 'PHL',
                    'searchExtent' => "{$bounds['west']},{$bounds['south']},{$bounds['east']},{$bounds['north']}",
                    'maxLocations' => 3,
                ]);

            if ($arcRes->successful()) {
                foreach ((array) $arcRes->json('candidates', []) as $cand) {
                    $lat = (float) data_get($cand, 'location.y', 0);
                    $lng = (float) data_get($cand, 'location.x', 0);
                    $score = (float) data_get($cand, 'score', 0);
                    $addr = trim((string) data_get($cand, 'address', ''));
                    if ($score >= 70 && $addr !== '' && $inBounds($lat, $lng)) {
                        $addr = preg_replace('/,\s*Northern Mindanao$/i', '', $addr) ?? $addr;

                        return [
                            'name' => Str::limit($addr, 120, ''),
                            'lat' => round($lat, 7),
                            'lng' => round($lng, 7),
                        ];
                    }
                }
            }
        } catch (\Throwable) {
            // Fall through to Nominatim
        }

        // Tier 3: OpenStreetMap Nominatim bounded to Misamis Oriental
        try {
            $nomRes = Http::timeout(4)
                ->withHeaders(['User-Agent' => 'RiderHub/1.0'])
                ->acceptJson()
                ->get('https://nominatim.openstreetmap.org/search', [
                    'format' => 'jsonv2',
                    'limit' => 2,
                    'countrycodes' => 'ph',
                    'bounded' => 1,
                    'viewbox' => "{$bounds['west']},{$bounds['north']},{$bounds['east']},{$bounds['south']}",
                    'q' => $searchText,
                ]);

            if ($nomRes->successful()) {
                foreach ((array) $nomRes->json() as $item) {
                    $lat = (float) ($item['lat'] ?? 0);
                    $lng = (float) ($item['lon'] ?? 0);
                    $display = trim((string) ($item['display_name'] ?? ''));
                    if ($display !== '' && $inBounds($lat, $lng)) {
                        $short = implode(', ', array_slice(array_map('trim', explode(',', $display)), 0, 3));

                        return [
                            'name' => Str::limit($short, 120, ''),
                            'lat' => round($lat, 7),
                            'lng' => round($lng, 7),
                        ];
                    }
                }
            }
        } catch (\Throwable) {
            // Unresolvable
        }

        return null;
    }

    /**
     * @return list<array{label: string, url: string}>
     */
    private function primaryActions(?User $user): array
    {
        if (! $user) {
            return [
                ['label' => 'Book a ride', 'url' => route('register')],
                ['label' => 'Log in', 'url' => route('login')],
            ];
        }

        return match ($user->role) {
            'customer' => [['label' => 'New booking', 'url' => route('customer.bookings.create')]],
            'rider' => [['label' => 'Open requests', 'url' => route('rider.bookings.index')]],
            'admin' => [['label' => 'Operations overview', 'url' => route('admin.dashboard')]],
            default => [],
        };
    }
}
