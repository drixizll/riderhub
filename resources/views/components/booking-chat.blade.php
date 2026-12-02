@props(['booking'])

@php
    $isRider = auth()->id() === $booking->rider_id;
    $partner = $isRider ? $booking->customer : $booking->rider;
    $partnerName = $partner?->name ?? ($isRider ? 'Customer' : 'Rider');
    $partnerInitials = \Illuminate\Support\Str::of($partnerName)->explode(' ')->filter()->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode('') ?: 'U';
    $partnerAvatar = $partner?->profile_photo_path
        ? route('profile.photo.show', ['user' => $partner->id, 'v' => $partner->updated_at?->timestamp])
        : null;
    $partnerGender = in_array($partner?->gender, ['male', 'female'], true) ? ucfirst($partner->gender) : null;
    $quickReplies = $isRider
        ? ['Papunta na po ako!', 'Nandito na po ako sa pickup', '5 mins away na po', 'Salamat po!']
        : ['Nasa pickup na po ako', 'Nasaan na po kayo?', 'Naka-wait po ako sa labas', 'Salamat po!'];
@endphp

<div
    data-booking-chat
    data-fetch-url="{{ route('bookings.messages.index', $booking) }}"
    data-send-url="{{ route('bookings.messages.store', $booking) }}"
    data-csrf="{{ csrf_token() }}"
    data-partner-avatar="{{ $partnerAvatar ?? '' }}"
    data-partner-initials="{{ $partnerInitials }}"
    class="rounded-[1.6rem] bg-gradient-to-br from-indigo-500/65 via-violet-500/45 to-indigo-400/55 p-[1.5px] shadow-xl shadow-indigo-950/15"
>
  <div class="overflow-hidden rounded-[calc(1.6rem-1.5px)] bg-white">
    <div class="relative overflow-hidden border-b border-white/10 bg-gradient-to-r from-[#1c1038] via-[#2a1454] to-[#160b2c] px-4 py-3.5 text-white">
        <div class="pointer-events-none absolute inset-x-0 top-0 h-[2px] bg-gradient-to-r from-indigo-400 via-violet-400 to-indigo-300 opacity-90" aria-hidden="true"></div>
        <div class="flex items-center justify-between gap-3">
            <div class="flex min-w-0 items-center gap-3">
                <div class="relative h-10 w-10 shrink-0">
                    @if ($partnerAvatar)
                        <img src="{{ $partnerAvatar }}" alt="{{ $partnerName }}" class="h-10 w-10 rounded-xl border border-white/30 object-cover shadow-md">
                    @else
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-white/25 bg-white/15 text-xs font-extrabold text-white backdrop-blur-sm">
                            {{ $partnerInitials }}
                        </span>
                    @endif
                    <span data-partner-dot class="absolute -bottom-0.5 -right-0.5 h-3 w-3 rounded-full border-2 border-[#1c1038] bg-slate-300"></span>
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-1.5">
                        <p class="truncate text-sm font-extrabold tracking-wide text-white">{{ $partnerName }}</p>
                        @if ($partnerGender)
                            <span class="shrink-0 rounded-full border border-white/15 bg-white/15 px-2 py-0.5 text-[10px] font-bold text-violet-100">{{ $partnerGender }}</span>
                        @endif
                    </div>
                    <p data-partner-presence class="truncate text-[11px] font-semibold text-violet-200/80">Connecting…</p>
                </div>
            </div>
            <span data-chat-status class="inline-flex shrink-0 items-center gap-1.5 rounded-full border border-emerald-400/35 bg-emerald-500/15 px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider text-emerald-300">Live Chat</span>
        </div>
    </div>

    <div data-chat-list class="h-64 space-y-2.5 overflow-y-auto bg-slate-50/70 p-4 text-sm">
        <p data-chat-empty class="py-10 text-center text-xs text-slate-400">No messages yet. Say hi to {{ $partnerName }} below!</p>
    </div>

    <div class="border-t border-slate-100 bg-white px-3.5 pt-2.5">
        <div class="flex flex-wrap gap-1.5">
            @foreach ($quickReplies as $reply)
                <button
                    type="button"
                    data-quick-reply="{{ $reply }}"
                    class="rounded-full border border-indigo-100 bg-indigo-50/70 px-2.5 py-1 text-[11px] font-semibold text-indigo-700 transition hover:bg-indigo-100"
                >{{ $reply }}</button>
            @endforeach
        </div>
    </div>

    <!-- Image attachment preview -->
    <div data-chat-preview-wrap class="hidden items-center justify-between gap-2 border-t border-slate-100 bg-indigo-50/50 px-3.5 py-2">
        <div class="flex items-center gap-2.5 min-w-0">
            <img data-chat-preview-img src="" alt="Attachment preview" class="h-10 w-10 rounded-lg border border-indigo-200 object-cover">
            <span data-chat-preview-name class="truncate text-xs font-semibold text-indigo-900">Photo attached</span>
        </div>
        <button type="button" data-chat-preview-clear class="rounded-lg bg-white px-2 py-1 text-xs font-bold text-rose-600 shadow-xs hover:bg-rose-50">✕</button>
    </div>

    <!-- Emoji Picker Popup -->
    <div data-emoji-panel class="hidden border-t border-slate-100 bg-slate-50 px-3.5 py-2.5">
        <div class="flex flex-wrap gap-1">
            @foreach (['😀', '😂', '😍', '👍', '🙏', '🏍️', '📍', '📦', '✅', '🔥', '❤️', '😅', '🙌', '👋', '🛵', '🏠', '🏢', '⏰', '🌧️', '☀️', '💵', '📲', '🎉', '👌'] as $emoji)
                <button type="button" data-emoji-item="{{ $emoji }}" class="flex h-8 w-8 items-center justify-center rounded-lg text-lg transition hover:scale-110 hover:bg-white">{{ $emoji }}</button>
            @endforeach
        </div>
    </div>

    <!-- Voice Recording Live Bar -->
    <div data-voice-bar class="hidden items-center justify-between gap-2 border-t border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs font-bold text-rose-800">
        <div class="flex items-center gap-2">
            <span class="relative flex h-2.5 w-2.5">
                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-rose-400 opacity-75"></span>
                <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-rose-600"></span>
            </span>
            <span>🎙️ Recording voice… <span data-voice-timer class="font-mono">0:00</span></span>
        </div>
        <div class="flex items-center gap-1.5">
            <button type="button" data-voice-cancel class="rounded-lg border border-rose-200 bg-white px-2.5 py-1 text-xs font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
            <button type="button" data-voice-send class="rounded-lg bg-rose-600 px-3 py-1 text-xs font-extrabold text-white shadow-xs hover:bg-rose-700">Send Voice ▶</button>
        </div>
    </div>

    <form data-chat-form class="flex items-center gap-1.5 bg-white p-3 sm:gap-2 sm:p-3.5">
        <input type="file" data-chat-file accept="image/jpeg,image/png,image/webp,image/gif" class="hidden">
        <button
            type="button"
            data-chat-photo-btn
            title="Send photo"
            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-600 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700"
            aria-label="Attach photo"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75 7.409 10.59a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 19.5h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Z" /></svg>
        </button>
        <button
            type="button"
            data-voice-toggle
            title="Tap to record voice message"
            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600"
            aria-label="Record voice message"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 0 0 6-6v-1.5m-6 7.5a6 6 0 0 1-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 0 1-3-3V4.5a3 3 0 1 1 6 0v8.25a3 3 0 0 1-3 3Z" /></svg>
        </button>
        <button
            type="button"
            data-emoji-toggle
            title="Insert emoji"
            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-lg transition hover:border-indigo-200 hover:bg-indigo-50"
            aria-label="Toggle emoji picker"
        >
            😊
        </button>
        <input
            type="text"
            data-chat-input
            maxlength="500"
            autocomplete="off"
            placeholder="Message {{ $partnerName }}…"
            class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
        >
        <button
            type="submit"
            data-chat-submit
            class="inline-flex shrink-0 items-center gap-1.5 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-3.5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:opacity-95 disabled:opacity-50 sm:px-4"
        >
            <span class="hidden sm:inline">Send</span>
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M3.105 2.288a.75.75 0 0 0-.826.95l1.414 4.926A1.5 1.5 0 0 0 5.135 9.25h6.115a.75.75 0 0 1 0 1.5H5.135a1.5 1.5 0 0 0-1.442 1.086l-1.414 4.926a.75.75 0 0 0 .826.95 28.897 28.897 0 0 0 15.293-7.155.75.75 0 0 0 0-1.114A28.897 28.897 0 0 0 3.105 2.288Z" /></svg>
        </button>
    </form>
  </div>
</div>

<script>
    (() => {
        const initChat = (root) => {
            if (root.dataset.chatBound) return;
            root.dataset.chatBound = '1';

            const fetchUrl = root.dataset.fetchUrl;
            const sendUrl = root.dataset.sendUrl;
            const csrf = root.dataset.csrf;
            const partnerAvatarFallback = root.dataset.partnerAvatar || '';
            const partnerInitialsFallback = root.dataset.partnerInitials || 'U';
            const listEl = root.querySelector('[data-chat-list]');
            const emptyEl = root.querySelector('[data-chat-empty]');
            const form = root.querySelector('[data-chat-form]');
            const input = root.querySelector('[data-chat-input]');
            const submitBtn = root.querySelector('[data-chat-submit]');
            const statusEl = root.querySelector('[data-chat-status]');
            const presenceEl = root.querySelector('[data-partner-presence]');
            const dotEl = root.querySelector('[data-partner-dot]');
            const fileInput = root.querySelector('[data-chat-file]');
            const photoBtn = root.querySelector('[data-chat-photo-btn]');
            const previewWrap = root.querySelector('[data-chat-preview-wrap]');
            const previewImg = root.querySelector('[data-chat-preview-img]');
            const previewName = root.querySelector('[data-chat-preview-name]');
            const previewClear = root.querySelector('[data-chat-preview-clear]');
            const emojiToggle = root.querySelector('[data-emoji-toggle]');
            const emojiPanel = root.querySelector('[data-emoji-panel]');

            let selectedFile = null;

            let lastId = 0;
            let lastMyMsgId = 0;
            let seenUpToId = 0;
            let partnerOnline = false;
            let partnerAvatar = partnerAvatarFallback;
            let partnerInitials = partnerInitialsFallback;
            let initialized = false;

            const playPing = () => {
                try {
                    const AudioCtx = window.AudioContext || window.webkitAudioContext;
                    if (!AudioCtx) return;
                    const ctx = new AudioCtx();
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(880, ctx.currentTime);
                    osc.frequency.exponentialRampToValueAtTime(1174, ctx.currentTime + 0.12);
                    gain.gain.setValueAtTime(0.08, ctx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.22);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start();
                    osc.stop(ctx.currentTime + 0.24);
                } catch {}
            };

            const scrollToBottom = (force = false) => {
                if (!listEl) return;
                const nearBottom = (listEl.scrollHeight - listEl.scrollTop - listEl.clientHeight) < 90;
                if (force || nearBottom) {
                    listEl.scrollTop = listEl.scrollHeight;
                }
            };

            const updateReceipts = () => {
                root.querySelectorAll('[data-receipt-for]').forEach((el) => {
                    const id = Number(el.dataset.receiptFor || 0);
                    if (id !== lastMyMsgId) {
                        el.innerHTML = '';
                        return;
                    }
                    if (id <= seenUpToId) {
                        const mini = partnerAvatar
                            ? `<img src="${partnerAvatar}" alt="" class="inline-block h-3.5 w-3.5 rounded-full object-cover ring-1 ring-indigo-300">`
                            : `<span class="inline-flex h-3.5 w-3.5 items-center justify-center rounded-full bg-indigo-500 text-[8px] font-bold text-white">${partnerInitials}</span>`;
                        el.innerHTML = `<span class="inline-flex items-center gap-1 text-indigo-600 font-bold">Seen ✓✓ ${mini}</span>`;
                    } else if (partnerOnline) {
                        el.innerHTML = `<span class="text-emerald-600 font-semibold">Delivered ✓✓</span>`;
                    } else {
                        el.innerHTML = `<span class="text-slate-400 font-semibold">Sent ✓</span>`;
                    }
                });
                scrollToBottom();
            };

            const appendMessage = (m) => {
                if (m.id <= lastId) return;
                lastId = m.id;
                if (m.is_mine) lastMyMsgId = Math.max(lastMyMsgId, m.id);
                if (emptyEl) emptyEl.remove();

                const row = document.createElement('div');
                row.className = `flex items-end gap-2 ${m.is_mine ? 'justify-end' : 'justify-start'}`;

                if (!m.is_mine) {
                    const av = document.createElement(m.sender_avatar ? 'img' : 'span');
                    if (m.sender_avatar) {
                        av.src = m.sender_avatar;
                        av.alt = m.sender_name;
                        av.className = 'mb-5 h-7 w-7 shrink-0 rounded-full object-cover ring-1 ring-slate-200';
                    } else {
                        av.className = 'mb-5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-[10px] font-extrabold text-indigo-700';
                        av.textContent = m.sender_initials || 'U';
                    }
                    row.appendChild(av);
                }

                const wrap = document.createElement('div');
                wrap.className = `flex max-w-[80%] flex-col ${m.is_mine ? 'items-end' : 'items-start'}`;

                const bubble = document.createElement('div');
                bubble.className = m.is_mine
                    ? 'rounded-2xl rounded-br-md bg-gradient-to-r from-indigo-600 to-violet-600 px-3.5 py-2 text-sm font-medium text-white shadow-sm space-y-1.5'
                    : 'rounded-2xl rounded-bl-md border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-800 shadow-sm space-y-1.5';

                if (m.image_url) {
                    const link = document.createElement('a');
                    link.href = m.image_url;
                    link.target = '_blank';
                    link.rel = 'noopener noreferrer';
                    const img = document.createElement('img');
                    img.src = m.image_url;
                    img.alt = 'Chat photo';
                    img.className = 'max-h-48 w-full max-w-[220px] rounded-xl object-cover';
                    img.onload = () => scrollToBottom(true);
                    link.appendChild(img);
                    bubble.appendChild(link);
                }

                if (m.audio_url) {
                    const voiceWrap = document.createElement('div');
                    voiceWrap.className = 'flex flex-col gap-1';
                    const label = document.createElement('span');
                    label.className = `text-[10px] font-bold uppercase tracking-wider ${m.is_mine ? 'text-indigo-100' : 'text-indigo-600'}`;
                    label.textContent = '🎙️ Voice message';
                    const audio = document.createElement('audio');
                    audio.controls = true;
                    audio.preload = 'metadata';
                    audio.src = m.audio_url;
                    audio.className = 'h-9 w-52 max-w-full rounded-lg';
                    voiceWrap.appendChild(label);
                    voiceWrap.appendChild(audio);
                    bubble.appendChild(voiceWrap);
                }

                if (m.body) {
                    const textNode = document.createElement('p');
                    textNode.className = 'whitespace-pre-wrap break-words';
                    textNode.textContent = m.body;
                    bubble.appendChild(textNode);
                }

                const meta = document.createElement('div');
                meta.className = 'mt-1 flex items-center gap-1.5 px-1 text-[10px] font-semibold text-slate-400';
                meta.textContent = `${m.is_mine ? 'You' : m.sender_name} · ${m.time}`;

                wrap.appendChild(bubble);
                wrap.appendChild(meta);

                if (m.is_mine) {
                    const receipt = document.createElement('div');
                    receipt.dataset.receiptFor = String(m.id);
                    receipt.className = 'mt-0.5 px-1 text-[10px]';
                    wrap.appendChild(receipt);
                }

                row.appendChild(wrap);
                listEl.appendChild(row);
                scrollToBottom(true);
            };

            const poll = async () => {
                if (document.hidden) return;
                try {
                    const res = await fetch(`${fetchUrl}?after_id=${lastId}&visible=1`, {
                        headers: { 'Accept': 'application/json' },
                    });
                    if (!res.ok) return;
                    const data = await res.json();
                    let incomingFromOther = false;
                    (data.messages || []).forEach((m) => {
                        if (initialized && !m.is_mine && m.id > lastId) {
                            incomingFromOther = true;
                        }
                        appendMessage(m);
                    });
                    if (incomingFromOther) playPing();

                    if (typeof data.seen_up_to_id === 'number') {
                        seenUpToId = Math.max(seenUpToId, data.seen_up_to_id);
                    }

                    if (data.partner) {
                        partnerOnline = Boolean(data.partner.is_online);
                        if (data.partner.avatar) partnerAvatar = data.partner.avatar;
                        if (data.partner.initials) partnerInitials = data.partner.initials;
                        if (presenceEl) presenceEl.textContent = data.partner.status_text || 'Offline';
                        if (dotEl) {
                            dotEl.className = partnerOnline
                                ? 'absolute -bottom-0.5 -right-0.5 h-3 w-3 rounded-full border-2 border-indigo-700 bg-emerald-400 animate-pulse'
                                : 'absolute -bottom-0.5 -right-0.5 h-3 w-3 rounded-full border-2 border-indigo-700 bg-slate-400';
                        }
                    }

                    updateReceipts();
                    initialized = true;
                    if (statusEl) statusEl.textContent = data.can_send ? 'Live Chat' : 'Trip ended';
                } catch {}
            };

            const clearAttachment = () => {
                selectedFile = null;
                if (fileInput) fileInput.value = '';
                if (previewWrap) {
                    previewWrap.classList.add('hidden');
                    previewWrap.classList.remove('flex');
                }
            };

            photoBtn?.addEventListener('click', () => fileInput?.click());
            previewClear?.addEventListener('click', clearAttachment);
            fileInput?.addEventListener('change', () => {
                const file = fileInput.files?.[0];
                if (!file) return;
                selectedFile = file;
                if (previewName) previewName.textContent = file.name;
                if (previewImg) previewImg.src = URL.createObjectURL(file);
                if (previewWrap) {
                    previewWrap.classList.remove('hidden');
                    previewWrap.classList.add('flex');
                }
            });

            emojiToggle?.addEventListener('click', () => {
                emojiPanel?.classList.toggle('hidden');
            });

            root.querySelectorAll('[data-emoji-item]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    input.value += btn.dataset.emojiItem || '';
                    input.focus();
                });
            });

            const sendBody = async (text) => {
                const body = (text || '').trim();
                if (!body && !selectedFile) return;
                submitBtn.disabled = true;
                try {
                    const formData = new FormData();
                    if (body) formData.append('body', body);
                    if (selectedFile) formData.append('image', selectedFile);

                    const res = await fetch(sendUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: formData,
                    });
                    if (res.ok) {
                        const data = await res.json();
                        if (data.message) {
                            appendMessage(data.message);
                            updateReceipts();
                        }
                        input.value = '';
                        clearAttachment();
                        emojiPanel?.classList.add('hidden');
                    }
                } finally {
                    submitBtn.disabled = false;
                    input.focus();
                }
            };

            form.addEventListener('submit', (e) => {
                e.preventDefault();
                sendBody(input.value);
            });

            root.querySelectorAll('[data-quick-reply]').forEach((btn) => {
                btn.addEventListener('click', () => sendBody(btn.dataset.quickReply));
            });

            // Tap-to-record Voice Messages (MediaRecorder → webm/mp4/ogg)
            const voiceToggle = root.querySelector('[data-voice-toggle]');
            const voiceBar = root.querySelector('[data-voice-bar]');
            const voiceTimerEl = root.querySelector('[data-voice-timer]');
            const voiceCancel = root.querySelector('[data-voice-cancel]');
            const voiceSend = root.querySelector('[data-voice-send]');
            let mediaRecorder = null;
            let voiceChunks = [];
            let voiceStream = null;
            let voiceTimer = null;
            let voiceSeconds = 0;
            let shouldSendVoice = false;

            const stopVoiceUi = () => {
                if (voiceTimer) {
                    clearInterval(voiceTimer);
                    voiceTimer = null;
                }
                if (voiceStream) {
                    voiceStream.getTracks().forEach((t) => t.stop());
                    voiceStream = null;
                }
                if (voiceBar) {
                    voiceBar.classList.add('hidden');
                    voiceBar.classList.remove('flex');
                }
                if (voiceToggle) {
                    voiceToggle.classList.remove('bg-rose-600', 'text-white', 'border-rose-600', 'animate-pulse');
                }
            };

            const startRecording = async () => {
                if (!navigator.mediaDevices?.getUserMedia || typeof MediaRecorder === 'undefined') {
                    alert('Voice recording is not supported on this browser/device.');
                    return;
                }
                try {
                    voiceStream = await navigator.mediaDevices.getUserMedia({ audio: true });
                    const isIOS = /iPhone|iPad|iPod/i.test(navigator.userAgent || '');
                    const preferredMimes = isIOS
                        ? ['audio/mp4', 'audio/aac', 'audio/webm;codecs=opus', 'audio/webm', 'audio/ogg;codecs=opus', 'audio/ogg']
                        : ['audio/webm;codecs=opus', 'audio/webm', 'audio/ogg;codecs=opus', 'audio/ogg', 'audio/mp4'];
                    const mimeType = preferredMimes
                        .find((m) => MediaRecorder.isTypeSupported && MediaRecorder.isTypeSupported(m)) || '';
                    mediaRecorder = mimeType ? new MediaRecorder(voiceStream, { mimeType }) : new MediaRecorder(voiceStream);
                    voiceChunks = [];
                    voiceSeconds = 0;
                    shouldSendVoice = false;

                    mediaRecorder.ondataavailable = (e) => {
                        if (e.data && e.data.size > 0) voiceChunks.push(e.data);
                    };

                    mediaRecorder.onstop = async () => {
                        const sendNow = shouldSendVoice;
                        const recMime = mediaRecorder?.mimeType || mimeType || (isIOS ? 'audio/mp4' : 'audio/webm');
                        const blob = new Blob(voiceChunks, { type: recMime });
                        stopVoiceUi();
                        if (!sendNow || blob.size < 100) return;

                        const ext = recMime.includes('mp4') ? 'm4a' : (recMime.includes('ogg') ? 'ogg' : 'webm');
                        const formData = new FormData();
                        formData.append('audio', blob, `voice-${Date.now()}.${ext}`);

                        submitBtn.disabled = true;
                        try {
                            const res = await fetch(sendUrl, {
                                method: 'POST',
                                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                                body: formData,
                            });
                            if (res.ok) {
                                const data = await res.json();
                                if (data.message) {
                                    appendMessage(data.message);
                                    updateReceipts();
                                }
                            }
                        } finally {
                            submitBtn.disabled = false;
                        }
                    };

                    mediaRecorder.start(250);
                    if (voiceBar) {
                        voiceBar.classList.remove('hidden');
                        voiceBar.classList.add('flex');
                    }
                    if (voiceToggle) {
                        voiceToggle.classList.add('bg-rose-600', 'text-white', 'border-rose-600', 'animate-pulse');
                    }
                    if (voiceTimerEl) voiceTimerEl.textContent = '0:00';
                    voiceTimer = setInterval(() => {
                        voiceSeconds += 1;
                        const m = Math.floor(voiceSeconds / 60);
                        const s = String(voiceSeconds % 60).padStart(2, '0');
                        if (voiceTimerEl) voiceTimerEl.textContent = `${m}:${s}`;
                        if (voiceSeconds >= 60 && mediaRecorder?.state === 'recording') {
                            shouldSendVoice = true;
                            mediaRecorder.stop();
                        }
                    }, 1000);
                } catch {
                    stopVoiceUi();
                    alert('Please allow microphone permission to record a voice message.');
                }
            };

            voiceToggle?.addEventListener('click', () => {
                if (mediaRecorder && mediaRecorder.state === 'recording') {
                    shouldSendVoice = true;
                    mediaRecorder.stop();
                } else {
                    startRecording();
                }
            });
            voiceCancel?.addEventListener('click', () => {
                shouldSendVoice = false;
                if (mediaRecorder && mediaRecorder.state === 'recording') mediaRecorder.stop();
                else stopVoiceUi();
            });
            voiceSend?.addEventListener('click', () => {
                shouldSendVoice = true;
                if (mediaRecorder && mediaRecorder.state === 'recording') mediaRecorder.stop();
            });

            poll();
            setInterval(poll, 4000);
            document.addEventListener('visibilitychange', () => {
                if (document.visibilityState === 'visible') {
                    poll();
                }
            });
        };

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-booking-chat]').forEach(initChat);
        });
    })();
</script>
