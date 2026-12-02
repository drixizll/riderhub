@php
    $quickTopics = [
        ['icon' => '⚡', 'label' => 'AI Auto-Book', 'prompt' => 'Book ride from TCC to Sta. Ana'],
        ['icon' => '🏍️', 'label' => 'Book a Ride', 'prompt' => 'How to book a ride?'],
        ['icon' => '💵', 'label' => 'Fare 5 km', 'prompt' => 'Estimate fare for 5 km'],
        ['icon' => '🎟️', 'label' => 'Promo Codes', 'prompt' => 'Promo codes'],
        ['icon' => '💳', 'label' => 'Payments', 'prompt' => 'Payment options'],
        ['icon' => '🌦️', 'label' => 'Live Weather', 'prompt' => 'Check Tagoloan weather'],
        ['icon' => '🛡️', 'label' => 'PIN & SOS', 'prompt' => 'Trip PIN and SOS safety'],
        ['icon' => '🪪', 'label' => 'Rider KYC', 'prompt' => 'Rider KYC verification'],
        ['icon' => '📱', 'label' => 'Install App', 'prompt' => 'How to install RiderHub app?'],
        ['icon' => '📍', 'label' => 'Booking Status', 'prompt' => 'Check my booking status'],
    ];
@endphp

<div
    x-data="riderHubAssistant(@js(route('assistant.chat')), @js(csrf_token()), @js($quickTopics), @js('riderhub_ai_v2_'.(auth()->id() ?? 'guest')))"
    x-init="init()"
    @riderhub-open-ai.window="open = true; scrollBottom();"
    class="fixed right-4 z-50 sm:right-5 @auth bottom-20 lg:bottom-5 @else bottom-4 sm:bottom-5 @endauth"
>
    <!-- Ultra-Luxury Luminous Gradient Frame with Silky Spring Transition -->
    <div
        x-show="open"
        x-cloak
        @keydown.escape.window="open = false"
        x-transition:enter="transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]"
        x-transition:enter-start="opacity-0 translate-y-5 scale-90"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)]"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-90"
        class="mb-2.5 flex w-[calc(100vw-2rem)] max-w-[400px] origin-bottom-right will-change-transform rounded-[1.85rem] bg-gradient-to-br from-violet-500/70 via-fuchsia-500/40 to-amber-400/60 p-[1.5px] shadow-[0_30px_90px_-15px_rgba(88,28,135,0.75)] @auth max-h-[calc(100dvh-10.5rem)] lg:max-h-[calc(100dvh-6.25rem)] @else max-h-[calc(100dvh-6.25rem)] @endauth"
        role="dialog"
        aria-label="RiderHub AI Concierge"
    >
        <div class="relative flex min-h-0 w-full flex-col overflow-hidden rounded-[calc(1.85rem-1.5px)] bg-[#080514]/95 text-slate-100 backdrop-blur-2xl">
            <!-- Ambient Aurora Orbs -->
            <div class="pointer-events-none absolute -left-16 -top-16 h-44 w-44 rounded-full bg-violet-600/25 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -right-14 top-10 h-36 w-36 rounded-full bg-fuchsia-500/20 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute bottom-16 left-1/2 h-28 w-44 -translate-x-1/2 rounded-full bg-amber-400/10 blur-3xl" aria-hidden="true"></div>

            <!-- Executive Concierge Header -->
            <div class="relative shrink-0 overflow-hidden border-b border-white/10 bg-gradient-to-r from-[#1c1038]/95 via-[#2a1454]/95 to-[#160b2c]/95 px-4 py-3">
                <div class="pointer-events-none absolute inset-x-0 top-0 h-[2px] bg-gradient-to-r from-violet-400 via-fuchsia-400 to-amber-300 opacity-90" aria-hidden="true"></div>
                <div class="relative flex items-center justify-between gap-2">
                    <div class="flex items-center gap-3">
                        <!-- Glowing AI Emblem -->
                        <div class="relative flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-500 via-fuchsia-500 to-amber-400 p-[1.5px] shadow-lg shadow-fuchsia-600/30">
                            <div class="flex h-full w-full items-center justify-center rounded-[14px] bg-[#120926]">
                                <svg class="h-5 w-5 text-amber-300 drop-shadow-[0_0_8px_rgba(251,191,36,0.75)]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M12 2l2.1 6.3L20.5 10.5l-6.4 2.1L12 19l-2.1-6.4-6.4-2.1 6.4-2.2L12 2zm7 13l.9 2.6L22.5 18.5l-2.6.9L19 22l-.9-2.6-2.6-.9 2.6-.9L19 15z"/>
                                </svg>
                            </div>
                            <span class="absolute -bottom-0.5 -right-0.5 flex h-3.5 w-3.5 items-center justify-center rounded-full bg-[#120926]">
                                <span class="h-2.5 w-2.5 animate-pulse rounded-full bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.95)]"></span>
                            </span>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5">
                                <p class="truncate text-sm font-extrabold tracking-wide text-white">RiderHub AI</p>
                                <span class="inline-flex items-center gap-1 rounded-full border border-emerald-400/35 bg-emerald-500/15 px-2 py-0.5 text-[9px] font-extrabold uppercase tracking-wider text-emerald-300">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                    Live
                                </span>
                            </div>
                            <p class="mt-0.5 truncate text-[11px] font-medium text-violet-200/80">
                                <span x-text="greetingIcon"></span>
                                <span x-text="liveGreeting"></span>
                                <span class="mx-1 opacity-40">·</span>
                                <span class="font-mono text-amber-300/90" x-text="liveClock"></span>
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-1.5">
                        <button
                            type="button"
                            @click="historyOpen = !historyOpen"
                            title="Chat history"
                            :class="historyOpen ? 'border-amber-300/60 bg-amber-400/20 text-amber-200' : 'border-white/10 bg-white/5 text-violet-200 hover:border-amber-300/40 hover:bg-white/10 hover:text-amber-200'"
                            class="relative flex h-8 w-8 items-center justify-center rounded-xl border transition"
                            aria-label="Toggle chat history"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 1 1-2.93-7.07L21 7" /></svg>
                            <span x-show="sessions.length > 0" x-text="sessions.length" class="absolute -right-1 -top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-amber-400 px-1 text-[9px] font-black text-slate-950"></span>
                        </button>
                        <button
                            type="button"
                            @click="startNewChat()"
                            title="New chat (saves current to history)"
                            class="flex h-8 w-8 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-violet-200 transition hover:border-amber-300/40 hover:bg-white/10 hover:text-amber-200"
                            aria-label="New conversation"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                        </button>
                        <button
                            type="button"
                            @click="open = false; historyOpen = false;"
                            class="flex h-8 w-8 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-violet-200 transition hover:border-rose-400/40 hover:bg-rose-500/20 hover:text-white"
                            aria-label="Close RiderHub AI"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" /></svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Saved Chat History Drawer -->
            <div
                x-show="historyOpen"
                x-cloak
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                class="relative shrink-0 max-h-56 overflow-y-auto border-b border-white/10 bg-[#120926]/95 px-3.5 py-3 text-xs"
            >
                <div class="mb-2 flex items-center justify-between gap-2">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-amber-300">🕒 Saved AI Chat History</span>
                    <button x-show="sessions.length > 0" type="button" @click="clearAllHistory()" class="text-[10px] font-bold text-rose-300 hover:text-rose-200">Clear all</button>
                </div>
                <template x-if="sessions.length === 0">
                    <p class="py-3 text-center text-[11px] text-violet-300/60">No past chats yet. Your conversations auto-save across pages!</p>
                </template>
                <div class="space-y-1.5">
                    <template x-for="sess in sessions" :key="sess.id">
                        <div class="flex items-center justify-between gap-2 rounded-xl border px-2.5 py-2 transition"
                             :class="sess.id === activeSessionId ? 'border-amber-300/50 bg-violet-600/30' : 'border-white/10 bg-white/5 hover:border-violet-400/40 hover:bg-white/10'">
                            <button type="button" @click="loadSession(sess.id)" class="min-w-0 flex-1 text-left">
                                <p class="truncate text-[11px] font-bold text-white" x-text="sess.title"></p>
                                <p class="mt-0.5 text-[10px] text-violet-300/70" x-text="`${sess.updatedAt} · ${sess.messages.length} msgs`"></p>
                            </button>
                            <button type="button" @click.stop="deleteSession(sess.id)" class="shrink-0 rounded-lg p-1 text-violet-300/60 hover:bg-rose-500/20 hover:text-rose-300" aria-label="Delete chat">✕</button>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Messages Viewport -->
            <div
                x-ref="messages"
                class="riderhub-ai-scroll relative min-h-[180px] flex-1 max-h-[340px] space-y-3 overflow-y-auto px-4 py-3.5 text-[13px] leading-relaxed"
            >
                <!-- Interactive Quick-Action Bento Card (visible on fresh chat) -->
                <div x-show="messages.length <= 1" class="grid grid-cols-2 gap-2">
                    <button type="button" @click="send('Estimate fare for 5 km')" class="group flex items-center gap-2.5 rounded-2xl border border-violet-400/20 bg-gradient-to-br from-violet-950/70 to-[#140a29]/80 p-2.5 text-left transition hover:-translate-y-0.5 hover:border-amber-300/50 hover:shadow-lg hover:shadow-violet-900/40">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-amber-400/15 text-base ring-1 ring-amber-300/30">💵</span>
                        <span class="min-w-0">
                            <span class="block truncate text-[11px] font-extrabold text-white group-hover:text-amber-200">Fare Calculator</span>
                            <span class="block truncate text-[10px] text-violet-300/75">₱55 + ₱18.50/km</span>
                        </span>
                    </button>
                    <button type="button" @click="send('Promo codes')" class="group flex items-center gap-2.5 rounded-2xl border border-violet-400/20 bg-gradient-to-br from-fuchsia-950/60 to-[#140a29]/80 p-2.5 text-left transition hover:-translate-y-0.5 hover:border-amber-300/50 hover:shadow-lg hover:shadow-fuchsia-900/40">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-fuchsia-400/15 text-base ring-1 ring-fuchsia-300/30">🎟️</span>
                        <span class="min-w-0">
                            <span class="block truncate text-[11px] font-extrabold text-white group-hover:text-amber-200">Promo Codes</span>
                            <span class="block truncate text-[10px] text-violet-300/75">Save up to 20%</span>
                        </span>
                    </button>
                    <button type="button" @click="send('Check Tagoloan weather')" class="group flex items-center gap-2.5 rounded-2xl border border-violet-400/20 bg-gradient-to-br from-indigo-950/70 to-[#140a29]/80 p-2.5 text-left transition hover:-translate-y-0.5 hover:border-amber-300/50 hover:shadow-lg hover:shadow-indigo-900/40">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-sky-400/15 text-base ring-1 ring-sky-300/30">🌦️</span>
                        <span class="min-w-0">
                            <span class="block truncate text-[11px] font-extrabold text-white group-hover:text-amber-200">Live Weather</span>
                            <span class="block truncate text-[10px] text-violet-300/75">Tagoloan &amp; MisOr</span>
                        </span>
                    </button>
                    <button type="button" @click="send('How to install RiderHub app?')" class="group flex items-center gap-2.5 rounded-2xl border border-violet-400/20 bg-gradient-to-br from-emerald-950/50 to-[#140a29]/80 p-2.5 text-left transition hover:-translate-y-0.5 hover:border-amber-300/50 hover:shadow-lg hover:shadow-emerald-900/30">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-400/15 text-base ring-1 ring-emerald-300/30">📱</span>
                        <span class="min-w-0">
                            <span class="block truncate text-[11px] font-extrabold text-white group-hover:text-amber-200">Mobile App</span>
                            <span class="block truncate text-[10px] text-violet-300/75">Android APK &amp; iOS</span>
                        </span>
                    </button>
                </div>

                <!-- Chat Message Stream -->
                <template x-for="(msg, idx) in messages" :key="idx">
                    <div class="riderhub-ai-msg" :class="msg.role === 'user' ? 'flex flex-col items-end' : 'flex items-start gap-2.5'">
                        <!-- AI Mini Avatar -->
                        <template x-if="msg.role !== 'user'">
                            <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-violet-600 to-fuchsia-600 text-[11px] text-amber-200 shadow-md shadow-violet-900/40 ring-1 ring-white/15">✦</span>
                        </template>

                        <div :class="msg.role === 'user' ? 'flex max-w-[84%] flex-col items-end' : 'flex max-w-[85%] flex-col items-start'">
                            <div
                                :class="msg.role === 'user'
                                    ? 'rounded-2xl rounded-br-sm bg-gradient-to-br from-violet-600 via-purple-600 to-fuchsia-600 px-3.5 py-2.5 text-white shadow-lg shadow-purple-900/40 ring-1 ring-white/15'
                                    : 'rounded-2xl rounded-tl-sm border border-violet-400/25 bg-gradient-to-br from-[#170e2e]/95 via-[#120b24]/95 to-[#0d081a]/95 px-4 py-3 text-slate-100 shadow-xl shadow-black/30'"
                            >
                                <div class="whitespace-pre-line break-words" x-html="formatMessage(msg.text)"></div>

                                <template x-if="msg.booking_draft && msg.booking_draft.can_auto_book">
                                    <form method="POST" :action="msg.booking_draft.store_url" class="mt-3 border-t border-white/10 pt-2.5">
                                        <input type="hidden" name="_token" :value="csrfToken">
                                        <input type="hidden" name="type" :value="msg.booking_draft.type">
                                        <input type="hidden" name="pickup_address" :value="msg.booking_draft.pickup_address">
                                        <input type="hidden" name="pickup_lat" :value="msg.booking_draft.pickup_lat">
                                        <input type="hidden" name="pickup_lng" :value="msg.booking_draft.pickup_lng">
                                        <input type="hidden" name="dropoff_address" :value="msg.booking_draft.dropoff_address">
                                        <input type="hidden" name="dropoff_lat" :value="msg.booking_draft.dropoff_lat">
                                        <input type="hidden" name="dropoff_lng" :value="msg.booking_draft.dropoff_lng">
                                        <input type="hidden" name="payment_method" :value="msg.booking_draft.payment_method">
                                        <template x-if="msg.booking_draft.item_description">
                                            <input type="hidden" name="item_description" :value="msg.booking_draft.item_description">
                                        </template>
                                        <button type="submit" class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 px-3 py-2 text-xs font-extrabold text-white shadow-md shadow-emerald-900/40 transition hover:brightness-110 active:scale-95">
                                            <span>⚡ Confirm &amp; Auto-Book Now</span>
                                        </button>
                                    </form>
                                </template>

                                <template x-if="msg.actions && msg.actions.length">
                                    <div class="mt-3 flex flex-wrap gap-1.5 border-t border-white/10 pt-2.5">
                                        <template x-for="act in msg.actions" :key="act.url + act.label">
                                            <a
                                                :href="act.url"
                                                class="inline-flex items-center gap-1 rounded-xl border border-amber-300/35 bg-gradient-to-r from-amber-400/15 to-violet-500/20 px-2.5 py-1 text-[11px] font-bold text-amber-200 transition hover:border-amber-300/70 hover:bg-amber-400/25"
                                            >
                                                <span x-text="act.label"></span>
                                                <span aria-hidden="true">→</span>
                                            </a>
                                        </template>
                                    </div>
                                </template>
                            </div>
                            <div class="mt-1 flex items-center gap-2 px-1">
                                <span class="text-[10px] font-semibold tracking-wide text-violet-300/50" x-text="msg.time"></span>
                                <template x-if="msg.role !== 'user' && idx > 0">
                                    <span class="inline-flex items-center gap-1.5">
                                        <button type="button" @click="copyReply(msg.text, idx)" class="text-[10px] font-bold text-violet-300/65 transition hover:text-amber-300" x-text="copiedIdx === idx ? 'Copied ✓' : '📋 Copy'"></button>
                                        <button type="button" @click="speakReply(msg.text)" class="text-[10px] font-bold text-violet-300/65 transition hover:text-amber-300">🔊 Speak</button>
                                    </span>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Typing Indicator -->
                <div x-show="loading" class="flex items-start gap-2.5">
                    <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-violet-600 to-fuchsia-600 text-[11px] text-amber-200 ring-1 ring-white/15">✦</span>
                    <div class="inline-flex items-center gap-1.5 rounded-2xl rounded-tl-sm border border-violet-400/25 bg-[#150c2b] px-4 py-3">
                        <span class="h-2 w-2 animate-bounce rounded-full bg-amber-300 [animation-delay:-0.3s]"></span>
                        <span class="h-2 w-2 animate-bounce rounded-full bg-fuchsia-400 [animation-delay:-0.15s]"></span>
                        <span class="h-2 w-2 animate-bounce rounded-full bg-violet-400"></span>
                    </div>
                </div>
            </div>

            <!-- Horizontal Scrollable Quick-Question Strip -->
            <div class="relative shrink-0 border-t border-white/10 bg-[#0d071e]/95 px-3.5 pt-2.5 pb-2">
                <div class="mb-2 flex items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-[0.14em] text-amber-300/95">
                        <span>✨</span>
                        <span>Ask a Question (Scroll to View):</span>
                    </span>
                    <div class="flex items-center gap-1">
                        <button
                            type="button"
                            @click="scrollTopics(-170)"
                            class="flex h-6 w-6 items-center justify-center rounded-lg border border-white/10 bg-white/5 text-violet-200 transition hover:border-amber-300/50 hover:bg-amber-400/15 hover:text-amber-200"
                            aria-label="Scroll questions left"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 0 1-.02 1.06L8.832 10l3.938 3.71a.75.75 0 1 1-1.04 1.08l-4.5-4.25a.75.75 0 0 1 0-1.08l4.5-4.25a.75.75 0 0 1 1.06.02Z" clip-rule="evenodd" /></svg>
                        </button>
                        <button
                            type="button"
                            @click="scrollTopics(170)"
                            class="flex h-6 w-6 items-center justify-center rounded-lg border border-white/10 bg-white/5 text-violet-200 transition hover:border-amber-300/50 hover:bg-amber-400/15 hover:text-amber-200"
                            aria-label="Scroll questions right"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L11.168 10 7.23 6.29a.75.75 0 1 1 1.04-1.08l4.5 4.25a.75.75 0 0 1 0 1.08l-4.5 4.25a.75.75 0 0 1-1.06-.02Z" clip-rule="evenodd" /></svg>
                        </button>
                    </div>
                </div>

                <div
                    x-ref="topicRail"
                    class="riderhub-ai-rail flex items-center gap-1.5 overflow-x-auto pb-2 scroll-smooth"
                >
                    <template x-for="topic in topics" :key="topic.label">
                        <button
                            type="button"
                            @click="send(topic.prompt)"
                            :disabled="loading"
                            class="inline-flex shrink-0 items-center gap-1.5 rounded-full border border-violet-400/25 bg-[#180e33] px-3 py-1.5 text-[11px] font-bold text-violet-100 shadow-sm transition hover:border-amber-300/60 hover:bg-violet-600/30 hover:text-amber-200 active:scale-95 disabled:opacity-50"
                        >
                            <span x-text="topic.icon"></span>
                            <span x-text="topic.label"></span>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Elevated Neon Input Bar with Voice-to-Book Mic -->
            <form @submit.prevent="send()" class="shrink-0 border-t border-white/10 bg-[#090516] p-3">
                <div x-show="voiceError" x-cloak class="mb-2 flex items-center justify-between gap-2 rounded-xl border border-amber-400/40 bg-amber-500/15 px-3 py-1.5 text-[11px] font-bold text-amber-200">
                    <span x-text="voiceError"></span>
                    <button type="button" @click="voiceError = ''" class="text-amber-300 hover:text-white">✕</button>
                </div>
                <div x-show="listening" x-cloak class="mb-2 flex items-center justify-between gap-2 rounded-xl border border-rose-400/40 bg-rose-500/15 px-3 py-1.5 text-[11px] font-bold text-rose-200">
                    <span class="inline-flex items-center gap-2">
                        <span class="relative flex h-2.5 w-2.5">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-rose-400 opacity-75"></span>
                            <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-rose-500"></span>
                        </span>
                        <span>🎙️ Listening (<span x-text="voiceLang"></span>)… tap Send when done</span>
                    </span>
                    <div class="flex shrink-0 items-center gap-1">
                        <button type="button" @click="voiceLang = voiceLang === 'en-PH' ? 'fil-PH' : 'en-PH'; toggleVoice(); setTimeout(() => toggleVoice(), 120);" class="rounded-lg border border-white/20 bg-white/10 px-1.5 py-0.5 text-[9px] font-extrabold uppercase text-amber-200 hover:bg-white/20" title="Switch voice language" x-text="voiceLang === 'en-PH' ? 'EN/TAG' : 'FIL/BIS'"></button>
                        <button type="button" @click="toggleVoice()" class="rounded-lg bg-rose-500/40 px-2 py-0.5 text-[10px] font-extrabold uppercase text-white hover:bg-rose-500/60">Send</button>
                    </div>
                </div>
                <div class="flex items-center gap-1.5 rounded-2xl border border-violet-400/25 bg-[#130b29] p-1.5 shadow-inner transition focus-within:border-amber-300/60 focus-within:ring-2 focus-within:ring-violet-500/30">
                    <input
                        x-model="draft"
                        type="text"
                        maxlength="500"
                        placeholder="Type or tap 🎙️ to voice-book…"
                        class="ai-no-dark-override w-full border-0 bg-transparent px-2.5 py-1.5 text-sm text-white placeholder:text-violet-300/45 focus:outline-none focus:ring-0"
                    >
                    <button
                        type="button"
                        @click="toggleVoice()"
                        :disabled="loading"
                        :title="listening ? 'Stop voice recording' : 'Voice Book (English / Tagalog / Bisaya)'"
                        :class="listening
                            ? 'bg-rose-500 text-white ring-2 ring-rose-400/60 animate-pulse'
                            : 'bg-white/10 text-violet-200 hover:bg-violet-500/30 hover:text-amber-200'"
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl transition active:scale-95 disabled:opacity-40"
                        aria-label="Voice book with microphone"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 0 0 6-6v-1.5m-6 7.5a6 6 0 0 1-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 0 1-3-3V4.5a3 3 0 1 1 6 0v8.25a3 3 0 0 1-3 3Z" /></svg>
                    </button>
                    <button
                        type="submit"
                        :disabled="loading || !draft.trim()"
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 via-fuchsia-500 to-amber-400 text-white shadow-lg shadow-fuchsia-600/35 transition hover:scale-105 hover:brightness-110 active:scale-95 disabled:opacity-35 disabled:hover:scale-100"
                        aria-label="Send message"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M3.105 2.288a.75.75 0 0 0-.826.95l1.414 4.926A1.5 1.5 0 0 0 5.135 9.25h6.115a.75.75 0 0 1 0 1.5H5.135a1.5 1.5 0 0 0-1.442 1.086l-1.414 4.926a.75.75 0 0 0 .826.95 28.897 28.897 0 0 0 15.293-7.155.75.75 0 0 0 0-1.114A28.897 28.897 0 0 0 3.105 2.288Z" /></svg>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Ultra-Bongga Floating Concierge Launcher -->
    <div class="flex justify-end">
        <button
            type="button"
            @click="open = !open; if (open) scrollBottom();"
            :aria-expanded="open.toString()"
            class="group relative inline-flex items-center gap-2.5 rounded-full bg-gradient-to-r from-violet-600 via-fuchsia-600 to-amber-500 p-[2px] shadow-[0_14px_38px_-6px_rgba(147,51,234,0.75)] transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] hover:-translate-y-1 hover:shadow-[0_18px_45px_-6px_rgba(217,70,239,0.85)] active:scale-95"
            aria-label="Toggle RiderHub AI assistant"
        >
            <span class="inline-flex items-center gap-2 rounded-full bg-[#110826]/95 p-2.5 text-sm font-extrabold text-white backdrop-blur-md transition-colors duration-300 group-hover:bg-[#190c36] sm:gap-2.5 sm:px-4 sm:py-2.5">
                <span class="relative flex h-7 w-7 items-center justify-center rounded-full bg-gradient-to-br from-violet-500 to-fuchsia-500 text-amber-200 shadow-inner transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] sm:h-6 sm:w-6" :class="open ? 'rotate-90 scale-95' : 'rotate-0 scale-100'">
                    <svg x-show="!open" class="h-4 w-4 sm:h-3.5 sm:w-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 2l2.1 6.3L20.5 10.5l-6.4 2.1L12 19l-2.1-6.4-6.4-2.1 6.4-2.2L12 2z"/>
                    </svg>
                    <svg x-show="open" x-cloak class="h-4 w-4 sm:h-3.5 sm:w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                    </svg>
                    <span class="absolute -right-0.5 -top-0.5 h-2.5 w-2.5 animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="absolute -right-0.5 -top-0.5 h-2.5 w-2.5 rounded-full bg-emerald-400 ring-2 ring-[#110826]"></span>
                </span>
                <span class="hidden bg-gradient-to-r from-white via-violet-100 to-amber-200 bg-clip-text text-transparent transition-all duration-200 sm:inline" x-text="open ? 'Close AI' : 'RiderHub AI'"></span>
                <span x-show="!open" class="hidden rounded-full border border-emerald-400/35 bg-emerald-500/15 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-emerald-300 sm:inline-block">Concierge</span>
            </span>
        </button>
    </div>
</div>

@once
    <x-ui-sfx />
    <style>
        .riderhub-ai-scroll::-webkit-scrollbar { width: 5px; }
        .riderhub-ai-scroll::-webkit-scrollbar-track { background: rgba(255, 255, 255, 0.03); border-radius: 9999px; }
        .riderhub-ai-scroll::-webkit-scrollbar-thumb { background: linear-gradient(180deg, rgba(167, 139, 250, 0.65), rgba(251, 191, 36, 0.55)); border-radius: 9999px; }

        .riderhub-ai-rail::-webkit-scrollbar { height: 5px; }
        .riderhub-ai-rail::-webkit-scrollbar-track { background: rgba(255, 255, 255, 0.05); border-radius: 9999px; }
        .riderhub-ai-rail::-webkit-scrollbar-thumb { background: linear-gradient(90deg, #a855f7, #f59e0b); border-radius: 9999px; }

        @keyframes riderhubMsgPop {
            from { opacity: 0; transform: translateY(8px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .riderhub-ai-msg { animation: riderhubMsgPop 0.24s cubic-bezier(0.22, 1, 0.36, 1) both; }
    </style>

    <script>
        function riderHubAssistant(endpoint, csrf, quickTopics, storageKey) {
            return {
                csrfToken: csrf,
                storageKey: storageKey || 'riderhub_ai_v2_guest',
                open: false,
                historyOpen: false,
                loading: false,
                listening: false,
                voiceLang: 'en-PH',
                voiceError: '',
                copiedIdx: null,
                voiceSupported: typeof window !== 'undefined' && Boolean(window.SpeechRecognition || window.webkitSpeechRecognition),
                recognition: null,
                draft: '',
                topics: quickTopics || [],
                activeSessionId: null,
                sessions: [],
                messages: [],
                liveGreeting: 'Good evening',
                greetingIcon: '🌙',
                liveClock: '',
                init() {
                    this.updateClock();
                    setInterval(() => this.updateClock(), 1000);
                    this.hydrateState();
                },
                hydrateState() {
                    try {
                        const raw = localStorage.getItem(this.storageKey);
                        if (raw) {
                            const saved = JSON.parse(raw);
                            if (Array.isArray(saved.sessions)) {
                                this.sessions = saved.sessions.slice(0, 15);
                            }
                            if (Array.isArray(saved.messages) && saved.messages.length > 0) {
                                this.messages = saved.messages;
                                this.activeSessionId = saved.activeSessionId || ('s_' + Date.now());
                                return;
                            }
                        }
                    } catch {}
                    this.activeSessionId = 's_' + Date.now();
                    this.messages = [this.welcomeMessage()];
                },
                persistState() {
                    try {
                        const userMsgs = this.messages.filter((m) => m.role === 'user');
                        if (userMsgs.length > 0) {
                            const title = userMsgs[0].text.slice(0, 42) + (userMsgs[0].text.length > 42 ? '…' : '');
                            const entry = {
                                id: this.activeSessionId || ('s_' + Date.now()),
                                title,
                                updatedAt: this.nowTime(),
                                messages: this.messages.slice(-30),
                            };
                            this.activeSessionId = entry.id;
                            this.sessions = [entry, ...this.sessions.filter((s) => s.id !== entry.id)].slice(0, 15);
                        }
                        localStorage.setItem(this.storageKey, JSON.stringify({
                            activeSessionId: this.activeSessionId,
                            messages: this.messages.slice(-30),
                            sessions: this.sessions,
                        }));
                    } catch {}
                },
                welcomeMessage() {
                    return {
                        role: 'assistant',
                        text: `${this.liveGreeting}! I am **RiderHub AI**, your dedicated assistant for **RiderHub Misamis Oriental**.\n\nType or tap **🎙️** to voice-book a ride, or ask me about **fares, promos, live weather, or mobile app install**.`,
                        actions: [],
                        time: this.nowTime(),
                    };
                },
                startNewChat() {
                    this.persistState();
                    this.activeSessionId = 's_' + Date.now();
                    this.messages = [this.welcomeMessage()];
                    this.historyOpen = false;
                    try {
                        localStorage.setItem(this.storageKey, JSON.stringify({
                            activeSessionId: this.activeSessionId,
                            messages: this.messages,
                            sessions: this.sessions,
                        }));
                    } catch {}
                    this.scrollBottom();
                },
                loadSession(id) {
                    const found = this.sessions.find((s) => s.id === id);
                    if (!found) return;
                    this.activeSessionId = found.id;
                    this.messages = Array.isArray(found.messages) && found.messages.length ? [...found.messages] : [this.welcomeMessage()];
                    this.historyOpen = false;
                    this.persistState();
                    this.scrollBottom();
                },
                deleteSession(id) {
                    this.sessions = this.sessions.filter((s) => s.id !== id);
                    if (this.activeSessionId === id) {
                        this.activeSessionId = 's_' + Date.now();
                        this.messages = [this.welcomeMessage()];
                    }
                    try {
                        localStorage.setItem(this.storageKey, JSON.stringify({
                            activeSessionId: this.activeSessionId,
                            messages: this.messages,
                            sessions: this.sessions,
                        }));
                    } catch {}
                },
                clearAllHistory() {
                    this.sessions = [];
                    this.activeSessionId = 's_' + Date.now();
                    this.messages = [this.welcomeMessage()];
                    this.historyOpen = false;
                    try { localStorage.removeItem(this.storageKey); } catch {}
                },
                copyReply(text, idx) {
                    const plain = String(text || '').replace(/\*\*/g, '');
                    if (navigator.clipboard) {
                        navigator.clipboard.writeText(plain).then(() => {
                            this.copiedIdx = idx;
                            setTimeout(() => { if (this.copiedIdx === idx) this.copiedIdx = null; }, 2000);
                        }).catch(() => {});
                    }
                },
                speakReply(text) {
                    if (!window.speechSynthesis) return;
                    try {
                        window.speechSynthesis.cancel();
                        const plain = String(text || '').replace(/\*\*/g, '').replace(/[•⚡✅📍🎙️]/g, '');
                        const utter = new SpeechSynthesisUtterance(plain);
                        utter.lang = 'en-PH';
                        utter.rate = 1.03;
                        window.speechSynthesis.speak(utter);
                    } catch {}
                },
                updateClock() {
                    try {
                        const now = new Date();
                        const hour = Number(new Intl.DateTimeFormat('en-US', {
                            timeZone: 'Asia/Manila',
                            hour: 'numeric',
                            hour12: false,
                        }).format(now)) % 24;

                        this.liveClock = new Intl.DateTimeFormat('en-PH', {
                            timeZone: 'Asia/Manila',
                            hour: 'numeric',
                            minute: '2-digit',
                            hour12: true,
                        }).format(now) + ' PHT';

                        if (hour >= 5 && hour < 12) {
                            this.liveGreeting = 'Good morning';
                            this.greetingIcon = '☀️';
                        } else if (hour >= 12 && hour < 18) {
                            this.liveGreeting = 'Good afternoon';
                            this.greetingIcon = '🌤️';
                        } else {
                            this.liveGreeting = 'Good evening';
                            this.greetingIcon = '🌙';
                        }
                    } catch {}
                },
                nowTime() {
                    try {
                        return new Date().toLocaleTimeString('en-PH', {
                            timeZone: 'Asia/Manila',
                            hour: '2-digit',
                            minute: '2-digit',
                            hour12: true,
                        });
                    } catch {
                        return '';
                    }
                },
                resetChat() {
                    this.messages = [
                        {
                            role: 'assistant',
                            text: `${this.liveGreeting}! I am **RiderHub AI**, your dedicated assistant for **RiderHub Misamis Oriental**.\n\nTap any quick card above or ask me about **rides, parcel deliveries, fares, promos, live weather, or mobile app install**.`,
                            actions: [],
                            time: this.nowTime(),
                        },
                    ];
                },
                formatMessage(text) {
                    const safe = String(text || '')
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;');
                    return safe.replace(/\*\*(.+?)\*\*/g, '<strong class="font-extrabold text-amber-300">$1</strong>');
                },
                scrollTopics(amount) {
                    const rail = this.$refs.topicRail;
                    if (rail) rail.scrollBy({ left: amount, behavior: 'smooth' });
                },
                scrollBottom() {
                    this.$nextTick(() => {
                        const box = this.$refs.messages;
                        if (box) box.scrollTop = box.scrollHeight;
                    });
                },
                normalizeVoiceTranscript(raw) {
                    let s = String(raw || '').trim();
                    const fixes = [
                        [/\b(t\.?\s*c\.?\s*c\.?|ti\s*si\s*si|tisi\s*si)\b/gi, 'TCC'],
                        [/\b(taguloan|tagolo\s*one|tagoluan|tagolo\s*an)\b/gi, 'Tagoloan'],
                        [/\b(mahon|muhon|mo\s*on|mowon)\b/gi, 'Mohon'],
                        [/\b(balwarte|bal\s*warte|baluarti)\b/gi, 'Baluarte'],
                        [/\b(kasinglot|casing\s*lot|kasing\s*lot)\b/gi, 'Casinglot'],
                        [/\b(natumulan|nato\s*molan)\b/gi, 'Natumolan'],
                        [/\b(santa\s*anna|sta\.?\s*anna)\b/gi, 'Sta. Ana'],
                        [/\b(santa\s*cruz|sta\.?\s*cruz)\b/gi, 'Santa Cruz'],
                        [/\b(lim\s*kit\s*kai|limket\s*kay|lim\s*ket\s*kai)\b/gi, 'Limketkai'],
                        [/\b(s\.?\s*m\.?\s*c\.?\s*d\.?\s*o\.?)\b/gi, 'SM CDO'],
                        [/\b(villa\s*nueva|bilanueva)\b/gi, 'Villanueva'],
                        [/\b(hasaan|ja\s*saan)\b/gi, 'Jasaan'],
                        [/\b(g\s*cash|gee\s*cash)\b/gi, 'GCash'],
                        [/\b(go\s*time|go\s*tyme)\b/gi, 'GoTyme'],
                    ];
                    fixes.forEach(([rx, rep]) => { s = s.replace(rx, rep); });
                    return s.replace(/\s+/g, ' ').trim();
                },
                playAiSfx(kind) {
                    if (localStorage.getItem('riderhub_sfx') === 'off') return;
                    try {
                        const Ctx = window.AudioContext || window.webkitAudioContext;
                        if (!Ctx) return;
                        if (!this._aiAudioCtx) this._aiAudioCtx = new Ctx();
                        const ctx = this._aiAudioCtx;
                        if (ctx.state === 'suspended') ctx.resume().catch(() => {});
                        const now = ctx.currentTime;

                        const notes = kind === 'mic-start'
                            ? [[440, 0, 0.09, 0.085], [659.25, 0.075, 0.14, 0.09]]      // Iconic Siri / ChatGPT listening start chime
                            : kind === 'mic-end'
                                ? [[659.25, 0, 0.08, 0.075], [493.88, 0.065, 0.12, 0.07]] // Siri finish & send chime
                                : [[587.33, 0, 0.07, 0.06], [880, 0.06, 0.12, 0.065]];    // AI reply sparkle chime

                        notes.forEach(([freq, delay, dur, vol]) => {
                            const osc = ctx.createOscillator();
                            const gain = ctx.createGain();
                            osc.type = 'sine';
                            const t = now + delay;
                            osc.frequency.setValueAtTime(freq, t);
                            gain.gain.setValueAtTime(0.0001, t);
                            gain.gain.exponentialRampToValueAtTime(vol, t + 0.01);
                            gain.gain.exponentialRampToValueAtTime(0.0001, t + dur);
                            osc.connect(gain);
                            gain.connect(ctx.destination);
                            osc.start(t);
                            osc.stop(t + dur + 0.02);
                        });
                    } catch {}
                },
                toggleVoice(fallbackLang = null) {
                    const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition || window.mozSpeechRecognition || window.msSpeechRecognition;
                    this.voiceError = '';
                    if (!SpeechRec) {
                        this.voiceError = 'Your browser blocks built-in Web Speech — tap your phone keyboard 🎙️ Dictation button or open in Chrome, Edge, or Safari to voice-book!';
                        return;
                    }

                    if (this.listening && this.recognition && !fallbackLang) {
                        clearTimeout(this.voiceSilenceTimer);
                        try { this.recognition.stop(); } catch {}
                        return;
                    }

                    try {
                        const isMobile = /iPhone|iPad|iPod|Android/i.test(navigator.userAgent || '');
                        const rec = new SpeechRec();
                        const chosenLang = fallbackLang || this.voiceLang || 'en-PH';
                        rec.lang = chosenLang;
                        rec.interimResults = true;
                        rec.maxAlternatives = 1;
                        // iOS Safari & Android Chrome break or duplicate words when continuous=true
                        rec.continuous = !isMobile;

                        let latestTranscript = '';
                        let hasSpoken = false;
                        let userStopped = false;
                        let sent = false;

                        const armAfterSpeechTimer = () => {
                            clearTimeout(this.voiceSilenceTimer);
                            if (!hasSpoken) return;
                            // Wait 2.5s of quiet AFTER the user finishes speaking before auto-sending
                            this.voiceSilenceTimer = setTimeout(() => {
                                if (this.listening && this.recognition) {
                                    userStopped = true;
                                    try { this.recognition.stop(); } catch {}
                                }
                            }, 2500);
                        };

                        rec.onstart = () => {
                            this.listening = true;
                            this.voiceError = '';
                            this.playAiSfx('mic-start');
                        };
                        rec.onresult = (event) => {
                            let combined = '';
                            for (let i = 0; i < event.results.length; i++) {
                                const seg = event.results[i]?.[0]?.transcript || '';
                                if (seg) combined += (combined ? ' ' : '') + seg.trim();
                            }
                            latestTranscript = this.normalizeVoiceTranscript(combined);
                            if (latestTranscript) {
                                hasSpoken = true;
                                this.draft = latestTranscript;
                                armAfterSpeechTimer();
                            }
                        };
                        rec.onspeechend = () => {
                            if (hasSpoken) {
                                armAfterSpeechTimer();
                            }
                        };
                        rec.onerror = (event) => {
                            clearTimeout(this.voiceSilenceTimer);
                            this.listening = false;
                            const code = event?.error || '';
                            // Auto-fallback to en-US on Microsoft Edge / desktop browsers if en-PH pack is unavailable
                            if ((code === 'language-not-supported' || code === 'network') && !fallbackLang && chosenLang !== 'en-US') {
                                setTimeout(() => this.toggleVoice('en-US'), 120);
                                return;
                            }
                            if (code === 'not-allowed' || code === 'service-not-allowed') {
                                this.voiceError = 'Microphone permission blocked. Allow Mic in Chrome, Edge, or Safari settings and try again.';
                            } else if (code === 'no-speech') {
                                this.voiceError = 'No speech detected. Tap the mic and speak clearly.';
                            } else if (code && code !== 'aborted') {
                                this.voiceError = 'Voice capture paused (' + code + '). Tap the mic to try again.';
                            }
                        };
                        rec.onend = () => {
                            clearTimeout(this.voiceSilenceTimer);
                            this.listening = false;
                            const spoken = this.normalizeVoiceTranscript((latestTranscript || this.draft).trim());
                            if (!sent && hasSpoken && spoken.length >= 2 && !this.loading) {
                                this.playAiSfx('mic-end');
                                if (userStopped || isMobile) {
                                    sent = true;
                                    this.send(spoken);
                                } else {
                                    // Give a brief pause before sending on desktop if recognizer ended naturally
                                    this.voiceSilenceTimer = setTimeout(() => {
                                        if (!sent && !this.loading && this.draft.trim()) {
                                            sent = true;
                                            this.send(this.normalizeVoiceTranscript(this.draft.trim()));
                                        }
                                    }, 1200);
                                }
                            }
                        };

                        this.recognition = rec;
                        rec.start();
                    } catch {
                        clearTimeout(this.voiceSilenceTimer);
                        this.listening = false;
                        this.voiceError = 'Could not start microphone. Please allow Mic permission in browser settings.';
                    }
                },
                async send(preset = null) {
                    const text = (preset ?? this.draft).trim();
                    if (!text || this.loading) return;

                    const history = this.messages.slice(-8).map((m) => ({
                        role: m.role,
                        text: m.text,
                    }));

                    this.messages.push({ role: 'user', text, actions: [], time: this.nowTime() });
                    this.draft = '';
                    this.loading = true;
                    this.scrollBottom();

                    try {
                        const res = await fetch(endpoint, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrf,
                            },
                            body: JSON.stringify({ message: text, history }),
                        });
                        const data = await res.json();
                        this.messages.push({
                            role: 'assistant',
                            text: data.reply || 'Sorry, I could not process that request right now.',
                            actions: data.actions || [],
                            booking_draft: data.booking_draft || null,
                            time: this.nowTime(),
                        });
                        this.playAiSfx('reply');
                        this.persistState();
                    } catch {
                        this.messages.push({
                            role: 'assistant',
                            text: 'Unable to reach **RiderHub AI** right now. Please check your connection and try again.',
                            actions: [],
                            time: this.nowTime(),
                        });
                    } finally {
                        this.loading = false;
                        this.scrollBottom();
                    }
                },
            };
        }
    </script>
@endonce
