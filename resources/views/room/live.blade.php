<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GEMA - {{ $room->name }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
    </style>
</head>
<body class="bg-[#F8F7F3] text-zinc-900 min-h-[100dvh] flex flex-col antialiased">

    <!-- Header (2 compact rows on mobile so nothing collides) -->
    <header class="w-full bg-white border-b border-stone-200 sticky top-0 z-10">
        <div class="max-w-3xl mx-auto px-4 py-3 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-lg bg-[#115E3B] text-white flex items-center justify-center font-bold text-base shrink-0" aria-hidden="true">
                    G
                </div>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-lg font-bold text-zinc-900 truncate">{{ $room->name }}</h1>
                    <p class="text-xs sm:text-sm text-zinc-600 truncate">Jemaah: {{ $pilgrimId }}</p>
                </div>
            </div>

            <button
                id="leaveBtn"
                type="button"
                class="shrink-0 inline-flex items-center justify-center min-h-[44px] min-w-[44px] px-4 py-2 rounded-xl border-2 border-red-200 bg-red-50 hover:bg-red-100 text-red-800 font-semibold text-sm sm:text-base transition focus:outline-none focus-visible:ring-4 focus-visible:ring-red-500/30 cursor-pointer"
            >
                Keluar
            </button>
        </div>

        <!-- Status & Font Size Bar -->
        <div class="bg-stone-100 border-t border-stone-200">
            <div class="max-w-3xl mx-auto px-4 py-2 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2 min-w-0">
                    <span id="statusDot" class="w-2.5 h-2.5 rounded-full bg-amber-600 shrink-0" aria-hidden="true"></span>
                    <p id="connectionStatus" class="text-sm font-semibold text-amber-800 truncate">Menghubungkan...</p>
                </div>

                <!-- Elderly Text Size Controls -->
                <div class="flex items-center gap-1.5 shrink-0" aria-label="Ukuran Teks Doa">
                    <button
                        id="fontDecBtn"
                        type="button"
                        class="min-h-[40px] min-w-[44px] px-2.5 rounded-lg border border-stone-300 bg-white hover:bg-stone-200 text-zinc-900 font-bold text-sm transition cursor-pointer"
                        aria-label="Perkecil ukuran teks doa"
                    >
                        A-
                    </button>
                    <button
                        id="fontIncBtn"
                        type="button"
                        class="min-h-[40px] min-w-[44px] px-2.5 rounded-lg border border-stone-300 bg-white hover:bg-stone-200 text-zinc-900 font-bold text-base transition cursor-pointer"
                        aria-label="Perbesar ukuran teks doa"
                    >
                        A+
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Prayer Display -->
    <main class="flex-1 w-full max-w-3xl mx-auto px-4 py-5 overflow-y-auto">
        <div id="prayerContainer" class="bg-white rounded-2xl border border-stone-300 p-5 sm:p-7 shadow-sm min-h-[220px]">
            <div id="prayerContent">
                @if($room->currentPrayer)
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#115E3B] mb-4 text-center leading-snug">
                        {{ $room->currentPrayer->title }}
                    </h2>
                    <div id="prayerTextBody" class="text-xl sm:text-2xl leading-relaxed text-zinc-900 whitespace-pre-line">
                        {{ $room->currentPrayer->content }}
                    </div>
                @else
                    <div class="text-center text-zinc-600 py-10">
                        <p class="text-xl font-semibold text-zinc-800 mb-1">Menunggu Pemandu Memilih Doa</p>
                        <p class="text-base text-zinc-600">Bacaan doa akan tampil otomatis di layar ini.</p>
                    </div>
                @endif
            </div>
        </div>
    </main>

    <!-- Mic Control Footer -->
    <footer class="w-full bg-white border-t border-stone-200">
        <div class="max-w-3xl mx-auto px-4 pt-4 pb-[max(1.25rem,env(safe-area-inset-bottom))]">
            <!-- Hard Mute Indicator -->
            <div id="hardMuteIndicator" role="alert" class="hidden bg-red-50 border border-red-300 text-red-800 text-center font-semibold text-base py-2.5 px-4 rounded-xl mb-4">
                Mikrofon jemaah sedang dimatikan oleh Pemandu
            </div>

            <!-- Active Speaker -->
            <div id="activeSpeaker" class="hidden mb-3 text-center">
                <span class="inline-block bg-[#EDF5F0] border border-[#115E3B]/30 text-[#115E3B] font-semibold text-sm px-3.5 py-1.5 rounded-lg">
                    Sedang berbicara: <span id="speakerName"></span>
                </span>
            </div>

            <div class="flex flex-col items-center">
                <p id="connectionStatusFooter" class="text-amber-800 mb-3 text-base font-semibold">
                    Menghubungkan suara...
                </p>

                <!-- Mic Button (Large 88px+ Tap Target) -->
                <button
                    id="micBtn"
                    type="button"
                    aria-label="Tahan tombol untuk berbicara"
                    class="w-24 h-24 rounded-full bg-stone-200 border-2 border-stone-400 text-zinc-900 flex items-center justify-center shadow-sm transition active:scale-95 focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-700/40 select-none touch-none cursor-pointer"
                >
                    <svg class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/>
                        <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
                        <line x1="12" x2="12" y1="19" y2="22"/>
                    </svg>
                </button>
                <p id="micStatus" class="text-zinc-900 mt-2.5 text-lg font-semibold text-center">
                    Tahan tombol untuk bicara
                </p>
            </div>
        </div>
    </footer>

    <script type="module">
        import { Room, RoomEvent, Track } from 'https://cdn.jsdelivr.net/npm/livekit-client@2/dist/livekit-client.esm.mjs';

        const wsUrl = '{{ $livekitHost }}';
        const token = '{{ $token }}';
        const roomSlug = '{{ $room->slug }}';
        const myIdentity = '{{ $pilgrimId }}';

        let room = new Room();
        let isMicOn = false;
        let isHardMuted = false;
        let reconnectAttempts = 0;
        const maxReconnectAttempts = 5;

        // Elderly-friendly font size stepper
        let prayerFontPx = 22;
        function applyPrayerFontSize() {
            const body = document.getElementById('prayerTextBody');
            if (body) {
                body.style.fontSize = prayerFontPx + 'px';
            }
        }
        document.getElementById('fontIncBtn').addEventListener('click', () => {
            prayerFontPx = Math.min(34, prayerFontPx + 2);
            applyPrayerFontSize();
        });
        document.getElementById('fontDecBtn').addEventListener('click', () => {
            prayerFontPx = Math.max(16, prayerFontPx - 2);
            applyPrayerFontSize();
        });
        applyPrayerFontSize();

        // Wake Lock
        let wakeLock = null;
        async function requestWakeLock() {
            try {
                if ('wakeLock' in navigator) {
                    wakeLock = await navigator.wakeLock.request('screen');
                }
            } catch (err) {
                console.log('Wake Lock not supported');
            }
        }

        // Update connection status UI
        function updateConnectionUI(status, message) {
            const headerStatus = document.getElementById('connectionStatus');
            const footerStatus = document.getElementById('connectionStatusFooter');
            const statusDot = document.getElementById('statusDot');

            headerStatus.classList.remove('text-amber-800', 'text-[#115E3B]', 'text-red-700');
            footerStatus.classList.remove('text-amber-800', 'text-[#115E3B]', 'text-red-700');
            statusDot.classList.remove('bg-amber-600', 'bg-[#115E3B]', 'bg-red-600');

            if (status === 'connected') {
                headerStatus.textContent = 'Terhubung';
                headerStatus.classList.add('text-[#115E3B]');
                footerStatus.textContent = 'Suara terhubung';
                footerStatus.classList.add('text-[#115E3B]');
                statusDot.classList.add('bg-[#115E3B]');
            } else if (status === 'connecting') {
                headerStatus.textContent = message || 'Menghubungkan...';
                headerStatus.classList.add('text-amber-800');
                footerStatus.textContent = message || 'Menghubungkan suara...';
                footerStatus.classList.add('text-amber-800');
                statusDot.classList.add('bg-amber-600');
            } else if (status === 'disconnected') {
                headerStatus.textContent = message || 'Terputus';
                headerStatus.classList.add('text-red-700');
                footerStatus.textContent = message || 'Koneksi terputus';
                footerStatus.classList.add('text-red-700');
                statusDot.classList.add('bg-red-600');
            }
        }

        // Connect with reconnect logic
        async function connect() {
            try {
                updateConnectionUI('connecting', 'Menghubungkan...');
                await room.connect(wsUrl, token);
                reconnectAttempts = 0;
                updateConnectionUI('connected');
                requestWakeLock();
            } catch (error) {
                console.error('Connection failed:', error);
                updateConnectionUI('disconnected', 'Gagal terhubung');
                attemptReconnect();
            }
        }

        // Reconnect logic
        async function attemptReconnect() {
            if (reconnectAttempts >= maxReconnectAttempts) {
                updateConnectionUI('disconnected', 'Koneksi gagal. Muat ulang halaman.');
                return;
            }

            reconnectAttempts++;
            const delay = Math.min(1000 * Math.pow(2, reconnectAttempts), 10000);

            updateConnectionUI('connecting', `Menghubungkan ulang (${reconnectAttempts}/${maxReconnectAttempts})...`);

            setTimeout(async () => {
                try {
                    await room.connect(wsUrl, token);
                    reconnectAttempts = 0;
                    updateConnectionUI('connected');
                    requestWakeLock();
                } catch (error) {
                    console.error('Reconnect failed:', error);
                    attemptReconnect();
                }
            }, delay);
        }

        room.on(RoomEvent.Disconnected, (reason) => {
            if (reason !== 'CLIENT_INITIATED') {
                updateConnectionUI('disconnected', 'Koneksi terputus');
                attemptReconnect();
            }
        });

        room.on(RoomEvent.Reconnecting, () => {
            updateConnectionUI('connecting', 'Menghubungkan ulang...');
        });

        room.on(RoomEvent.Reconnected, () => {
            reconnectAttempts = 0;
            updateConnectionUI('connected');
        });

        // Mic - Push to Talk (Hold to Talk)
        const micBtn = document.getElementById('micBtn');
        const micStatus = document.getElementById('micStatus');

        micBtn.addEventListener('mousedown', startTalking);
        micBtn.addEventListener('mouseup', stopTalking);
        micBtn.addEventListener('mouseleave', stopTalking);

        micBtn.addEventListener('touchstart', (e) => {
            e.preventDefault();
            startTalking();
        });
        micBtn.addEventListener('touchend', (e) => {
            e.preventDefault();
            stopTalking();
        });
        micBtn.addEventListener('touchcancel', stopTalking);

        async function startTalking() {
            if (isHardMuted) return;

            try {
                isMicOn = true;
                await room.localParticipant.setMicrophoneEnabled(true);
                updateMicUI();
            } catch (error) {
                console.error('Mic error:', error);
                isMicOn = false;

                micStatus.textContent = 'Izin mikrofon ditolak';
                micBtn.classList.remove('bg-[#115E3B]', 'bg-stone-200', 'text-white', 'text-zinc-900', 'border-stone-400');
                micBtn.classList.add('bg-amber-600', 'text-white', 'border-amber-700');

                const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent);
                const isAndroid = /Android/.test(navigator.userAgent);

                let instruction = 'Tidak dapat mengakses mikrofon.\n\n';
                if (isIOS) {
                    instruction += 'Cara mengaktifkan:\n1. Buka Pengaturan Safari\n2. Izinkan akses Mikrofon\n3. Muat ulang halaman ini';
                } else if (isAndroid) {
                    instruction += 'Cara mengaktifkan:\n1. Ketuk ikon gembok/info di bilah alamat\n2. Izinkan Mikrofon\n3. Muat ulang halaman ini';
                } else {
                    instruction += 'Cara mengaktifkan:\n1. Klik ikon gembok di bilah alamat\n2. Izinkan Mikrofon\n3. Muat ulang halaman ini';
                }

                alert(instruction);
            }
        }

        async function stopTalking() {
            if (isHardMuted) return;

            isMicOn = false;
            await room.localParticipant.setMicrophoneEnabled(false);
            updateMicUI();
        }

        function updateMicUI() {
            micBtn.classList.remove(
                'bg-[#115E3B]', 'border-[#115E3B]', 'text-white',
                'bg-stone-200', 'border-stone-400', 'text-zinc-900',
                'bg-red-700', 'border-red-800',
                'bg-amber-600', 'border-amber-700'
            );

            if (isHardMuted) {
                micBtn.classList.add('bg-red-700', 'border-red-800', 'text-white');
                micStatus.textContent = 'Dimatikan oleh Pemandu';
                return;
            }

            if (isMicOn) {
                micBtn.classList.add('bg-[#115E3B]', 'border-[#115E3B]', 'text-white');
                micStatus.textContent = 'Sedang berbicara...';
            } else {
                micBtn.classList.add('bg-stone-200', 'border-stone-400', 'text-zinc-900');
                micStatus.textContent = 'Tahan tombol untuk bicara';
            }
        }

        // Handle hard mute from guide via Data Message
        const decoder = new TextDecoder();

        room.on(RoomEvent.DataReceived, (payload) => {
            try {
                const message = JSON.parse(decoder.decode(payload));

                if (message.type === 'mute_all') {
                    isHardMuted = message.muted;

                    if (isHardMuted) {
                        isMicOn = false;
                        room.localParticipant.setMicrophoneEnabled(false);
                        document.getElementById('hardMuteIndicator').classList.remove('hidden');
                    } else {
                        document.getElementById('hardMuteIndicator').classList.add('hidden');
                    }

                    updateMicUI();
                }

                if (message.type === 'room_closed') {
                    room.disconnect();
                    window.location.href = `/room/${roomSlug}?closed=1`;
                }
            } catch (e) {
                console.error('Failed to parse data message:', e);
            }
        });

        // Subscribe to audio tracks
        room.on(RoomEvent.TrackSubscribed, (track) => {
            if (track.kind === Track.Kind.Audio) {
                const el = track.attach();
                document.body.appendChild(el);
            }
        });

        // Active speaker
        room.on(RoomEvent.ActiveSpeakersChanged, (speakers) => {
            const indicator = document.getElementById('activeSpeaker');
            const nameEl = document.getElementById('speakerName');

            if (speakers.length > 0 && speakers[0].identity !== myIdentity) {
                nameEl.textContent = speakers[0].identity;
                indicator.classList.remove('hidden');
            } else {
                indicator.classList.add('hidden');
            }
        });

        // Poll for prayer updates
        async function pollPrayer() {
            try {
                const res = await fetch(`/api/room/${roomSlug}/prayer`);
                const data = await res.json();
                const container = document.getElementById('prayerContent');

                if (data.prayer) {
                    container.innerHTML = `
                        <h2 class="text-2xl sm:text-3xl font-bold text-[#115E3B] mb-4 text-center leading-snug">${data.prayer.title}</h2>
                        <div id="prayerTextBody" class="text-xl sm:text-2xl leading-relaxed text-zinc-900 whitespace-pre-line">${data.prayer.content}</div>
                    `;
                    applyPrayerFontSize();
                } else {
                    container.innerHTML = `
                        <div class="text-center text-zinc-600 py-10">
                            <p class="text-xl font-semibold text-zinc-800 mb-1">Menunggu Pemandu Memilih Doa</p>
                            <p class="text-base text-zinc-600">Bacaan doa akan tampil otomatis di layar ini.</p>
                        </div>
                    `;
                }
            } catch (e) {
                console.error('Failed to poll prayer:', e);
            }
        }

        setInterval(pollPrayer, 3000);

        window.addEventListener('beforeunload', () => {
            if (wakeLock) wakeLock.release();
            room.disconnect();
        });

        document.getElementById('leaveBtn').addEventListener('click', () => {
            if (confirm('Yakin ingin keluar dari ruangan suara?')) {
                if (wakeLock) wakeLock.release();
                room.disconnect();
                window.location.href = `/room/${roomSlug}`;
            }
        });

        connect();
    </script>
</body>
</html>
