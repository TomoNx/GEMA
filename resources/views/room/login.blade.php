<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GEMA - Masuk Ruangan {{ $room->name }}</title>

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
<body class="bg-[#F8F7F3] text-zinc-900 min-h-screen flex flex-col justify-between antialiased">

    <!-- Compact Mobile Header -->
    <header class="w-full border-b border-stone-200 bg-white">
        <div class="max-w-lg mx-auto px-4 py-3.5 flex items-center justify-between gap-3">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-700/40 rounded-lg">
                <div class="w-9 h-9 rounded-lg bg-[#115E3B] text-white flex items-center justify-center font-bold text-base shrink-0" aria-hidden="true">
                    G
                </div>
                <span class="text-lg font-bold tracking-tight text-zinc-900">GEMA</span>
            </a>

            <a href="{{ url('/') }}" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl border border-stone-300 bg-white hover:bg-stone-100 text-zinc-800 font-semibold text-sm transition focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-700/40">
                Ganti Ruangan
            </a>
        </div>
    </header>

    <!-- Main Form -->
    <main class="w-full max-w-lg mx-auto px-4 py-6 sm:py-10 flex-1 flex flex-col justify-center">
        <div class="bg-white rounded-2xl border-2 border-[#115E3B] p-5 sm:p-8 shadow-sm">
            <!-- Room Info -->
            <div class="bg-[#EDF5F0] border border-[#115E3B]/20 rounded-xl p-4 mb-6">
                <p class="text-sm font-medium text-[#115E3B]">Anda akan masuk ke ruangan:</p>
                <h1 class="text-2xl font-bold text-zinc-900 mt-1 break-words">{{ $room->name }}</h1>
            </div>

            <!-- Error Message -->
            @if($errors->any())
                <div role="alert" class="bg-red-50 border-2 border-red-300 rounded-xl p-4 mb-6">
                    <p class="text-base font-semibold text-red-800">{{ $errors->first() }}</p>
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('room.process', $room->slug) }}" method="POST" id="loginForm" class="space-y-5">
                @csrf
                <div>
                    <label for="pilgrim_id" class="block text-base font-semibold text-zinc-900 mb-2">
                        Nama atau Nomor Jemaah
                    </label>
                    <input
                        type="text"
                        id="pilgrim_id"
                        name="pilgrim_id"
                        value="{{ old('pilgrim_id') }}"
                        placeholder="Contoh: Ahmad atau J-001"
                        autocomplete="name"
                        class="w-full min-h-[56px] px-4 py-3 text-xl font-medium text-zinc-900 placeholder:text-zinc-500 border-2 border-stone-400 rounded-xl bg-white focus:border-[#115E3B] focus:outline-none focus:ring-4 focus:ring-emerald-700/20"
                        required
                        autofocus
                    >
                    <p class="text-sm text-zinc-600 mt-2">
                        Nama ini hanya dipakai agar pemandu mengetahui Anda sudah terhubung.
                    </p>
                </div>

                <button
                    type="submit"
                    id="submitBtn"
                    class="w-full min-h-[56px] px-6 py-3.5 rounded-xl bg-[#115E3B] hover:bg-[#0D4A2E] active:scale-[0.99] text-white text-xl font-bold transition focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-700/40 disabled:bg-stone-400 disabled:cursor-not-allowed cursor-pointer"
                >
                    <span id="btnText">Mulai Mendengarkan</span>
                    <span id="btnLoading" class="hidden">Menghubungkan...</span>
                </button>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full border-t border-stone-200 bg-white">
        <div class="max-w-lg mx-auto px-4 py-4 text-center">
            <p class="text-sm font-medium text-zinc-700">
                Pastikan volume suara ponsel Anda sudah dinaikkan.
            </p>
        </div>
    </footer>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function () {
            const btn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            const btnLoading = document.getElementById('btnLoading');

            btn.disabled = true;
            btnText.classList.add('hidden');
            btnLoading.classList.remove('hidden');
        });
    </script>
</body>
</html>
