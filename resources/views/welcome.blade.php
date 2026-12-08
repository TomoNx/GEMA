<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GEMA - Panduan Suara Ibadah Umrah & Haji</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS (CDN Fallback + Vite) -->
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
<body class="bg-[#F8F7F3] text-zinc-900 min-h-screen flex flex-col justify-between antialiased selection:bg-emerald-800 selection:text-white">

    <!-- Top Navigation -->
    <header class="w-full border-b border-stone-200 bg-white">
        <div class="max-w-3xl mx-auto px-4 sm:px-5 py-3.5 sm:py-4 flex items-center justify-between gap-3">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 sm:gap-3 min-w-0 focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-700/40 rounded-lg">
                <div class="w-10 h-10 rounded-lg bg-[#115E3B] text-white flex items-center justify-center font-bold text-lg shrink-0" aria-hidden="true">
                    G
                </div>
                <div class="min-w-0">
                    <span class="block text-xl font-bold tracking-tight text-zinc-900 leading-none">GEMAS</span>
                    <span class="block text-xs sm:text-sm text-zinc-600 mt-0.5 truncate">Panduan Suara Manasik</span>
                </div>
            </a>

            <nav aria-label="Navigasi Pemandu" class="shrink-0">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center whitespace-nowrap min-h-[44px] sm:min-h-[48px] px-3.5 sm:px-5 py-2 rounded-xl bg-[#115E3B] hover:bg-[#0D4A2E] active:scale-[0.99] text-white font-semibold text-sm sm:text-base transition focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-700/40">
                        Dasbor Pemandu
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center whitespace-nowrap min-h-[44px] sm:min-h-[48px] px-3.5 sm:px-4 py-2 rounded-xl border-2 border-stone-300 bg-white hover:bg-stone-100 active:scale-[0.99] text-zinc-800 font-semibold text-sm sm:text-base transition focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-700/40">
                        Masuk Pemandu
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="w-full max-w-3xl mx-auto px-4 sm:px-5 py-6 sm:py-10 flex-1">

        <!-- Hero Heading (Plain, Honest, High Contrast) -->
        <section class="mb-6 sm:mb-8">
            <h1 class="text-[clamp(1.65rem,4.5vw,2.25rem)] font-bold text-zinc-900 tracking-tight leading-snug mb-2.5 sm:mb-3">
                Dengarkan Suara dan Doa Pemandu Langsung dari Ponsel
            </h1>
            <p class="text-base sm:text-lg text-zinc-700 leading-relaxed">
                Tidak perlu memasang aplikasi tambahan atau membuat akun. Cukup masukkan kode ruangan dari pemandu ibadah Anda untuk mulai mendengarkan.
            </p>
        </section>

        <!-- Primary Action Card: Portal Jemaah (Elderly-First, High Contrast, Large Targets) -->
        <section aria-labelledby="jemaah-heading" class="bg-white rounded-2xl border-2 border-[#115E3B] p-5 sm:p-8 shadow-sm mb-6 sm:mb-8">
            <div class="mb-5">
                <h2 id="jemaah-heading" class="text-2xl font-bold text-[#115E3B]">
                    Untuk Jemaah
                </h2>
                <p class="text-base text-zinc-700 mt-1">
                    Masukkan kode ruangan yang diberikan oleh pemandu (mutawwif).
                </p>
            </div>

            <form id="joinRoomForm" novalidate class="space-y-4">
                <div>
                    <label for="roomSlugInput" class="block text-base font-semibold text-zinc-900 mb-2">
                        Kode Ruangan
                    </label>
                    <input
                        id="roomSlugInput"
                        name="slug"
                        type="text"
                        inputmode="text"
                        autocomplete="off"
                        autocapitalize="none"
                        spellcheck="false"
                        placeholder="Contoh: maktab-104"
                        aria-describedby="roomSlugHelp roomSlugError"
                        class="w-full min-h-[56px] px-4 py-3 rounded-xl border-2 border-stone-400 bg-white text-zinc-900 placeholder:text-zinc-500 text-xl font-medium focus:border-[#115E3B] focus:outline-none focus:ring-4 focus:ring-emerald-700/20"
                        required
                    >
                    <p id="roomSlugHelp" class="text-sm text-zinc-600 mt-2">
                        Jika sudah memindai kode QR dari pemandu, Anda akan masuk otomatis tanpa perlu mengetik.
                    </p>
                    <p id="roomSlugError" role="alert" class="hidden text-base font-medium text-red-700 mt-2">
                        Mohon ketik kode ruangan terlebih dahulu.
                    </p>
                </div>

                <button
                    type="submit"
                    class="w-full min-h-[56px] px-6 py-3.5 rounded-xl bg-[#115E3B] hover:bg-[#0D4A2E] active:bg-[#093822] text-white font-bold text-xl transition focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-700/40 cursor-pointer"
                >
                    Masuk ke Ruangan Suara
                </button>
            </form>
        </section>

        <!-- Secondary Section: Portal Pemandu (Quiet, Clear Separation) -->
        <section aria-labelledby="guide-heading" class="bg-stone-100 rounded-2xl border border-stone-300 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 id="guide-heading" class="text-lg font-bold text-zinc-900">
                    Anda Pemandu Ibadah (Mutawwif)?
                </h2>
                <p class="text-base text-zinc-700 mt-1">
                    Buat ruangan siaran, bagikan kode QR ke jemaah, dan tampilkan bacaan doa.
                </p>
            </div>
            <div class="shrink-0">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center w-full sm:w-auto min-h-[52px] px-6 py-3 rounded-xl bg-zinc-900 hover:bg-zinc-800 text-white font-semibold text-base transition focus:outline-none focus-visible:ring-4 focus-visible:ring-zinc-700/40">
                        Buka Dasbor Pemandu
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center w-full sm:w-auto min-h-[52px] px-6 py-3 rounded-xl border-2 border-zinc-800 bg-white hover:bg-zinc-900 hover:text-white text-zinc-900 font-semibold text-base transition focus:outline-none focus-visible:ring-4 focus-visible:ring-zinc-700/40">
                        Masuk sebagai Pemandu
                    </a>
                @endauth
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="w-full border-t border-stone-200 bg-white">
        <div class="max-w-3xl mx-auto px-5 py-5 text-sm text-zinc-600 text-center">
            &copy; {{ date('Y') }} GEMA. Panduan Suara Ibadah Umrah dan Haji.
        </div>
    </footer>

    <script>
        (function () {
            const form = document.getElementById('joinRoomForm');
            const input = document.getElementById('roomSlugInput');
            const errorEl = document.getElementById('roomSlugError');

            form.addEventListener('submit', function (event) {
                event.preventDefault();
                const slug = input.value.trim();

                if (!slug) {
                    errorEl.classList.remove('hidden');
                    input.setAttribute('aria-invalid', 'true');
                    input.focus();
                    return;
                }

                errorEl.classList.add('hidden');
                input.removeAttribute('aria-invalid');
                window.location.href = '/room/' + encodeURIComponent(slug);
            });

            input.addEventListener('input', function () {
                if (!errorEl.classList.contains('hidden') && input.value.trim()) {
                    errorEl.classList.add('hidden');
                    input.removeAttribute('aria-invalid');
                }
            });
        })();
    </script>
</body>
</html>
