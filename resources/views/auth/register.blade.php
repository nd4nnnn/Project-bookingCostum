<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Customer - INKVIBE</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="min-h-screen bg-[#111312] text-[#f3f5f4] flex flex-col selection:bg-[#22c55e]/30 selection:text-white">

    <!-- Navbar Atas -->
    <header class="w-full px-6 md:px-10 py-5 flex items-center justify-between">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-3">
            <span class="w-7 h-7 rounded-md bg-[#22c55e] flex items-center justify-center text-[#09130c]">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 3L3 10.5V20h6v-6h6v6h6v-9.5L12 3z"/>
                </svg>
            </span>
            <span class="text-lg font-extrabold tracking-wide text-white uppercase">INKVIBE</span>
        </a>

        <a href="#mitra-studio"
           class="px-4 py-2 rounded-full bg-[#15261e] hover:bg-[#1b3127] border border-[#234233] text-xs font-medium text-[#34d399] transition">
            Mitra Studio • Gratis Daftar
        </a>
    </header>

    <!-- Konten Utama -->
    <main class="flex-1 flex items-center justify-center px-4 sm:px-6 py-8">
        <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-[1fr_1px_1.05fr] items-center gap-8 lg:gap-10">

            <!-- Kartu Kiri: Gambar & Testimoni -->
            <section class="w-full max-w-md mx-auto rounded-2xl bg-[#161817] border border-[#262a28] p-5 shadow-2xl">
                <div class="relative aspect-[4/4.3] w-full overflow-hidden rounded-xl bg-[#222524]">
                    <img
                        src="{{ asset('images/inkvibe-studio.jpg') }}"
                        alt="INKVIBE Studio Sablon"
                        onerror="this.classList.add('hidden'); document.getElementById('studio-placeholder').classList.remove('hidden');"
                        class="w-full h-full object-cover"
                    >
                    <div id="studio-placeholder" class="hidden w-full h-full flex flex-col items-center justify-center bg-gradient-to-b from-[#2c2e2d] via-[#1c1e1d] to-[#121413] p-6 text-center">
                        <span class="text-3xl sm:text-4xl font-black tracking-[0.14em] text-white/90 uppercase">
                            INKVIBE
                        </span>
                        <span class="mt-2 text-xs text-[#9ca3af]">Simpan gambar di public/images/inkvibe-studio.jpg</span>
                    </div>
                </div>

                <blockquote class="mt-5 px-1 text-sm leading-relaxed text-[#d1d5db]">
                    &ldquo;Proses pesannya cepat, bahannya juara, &amp; hasilnya sangat memuaskan.&rdquo;
                    <footer class="inline text-[#9ca3af]">&mdash; Rizky, Bandung</footer>
                </blockquote>
            </section>

            <!-- Garis Pemisah Vertikal -->
            <div class="hidden lg:block h-[430px] w-px bg-[#252927]"></div>

            <!-- Panel Kanan: Form Registrasi Customer -->
            <section class="w-full max-w-md mx-auto px-1 sm:px-4">
                <div class="flex items-center justify-center gap-2.5 mb-6">
                    <span class="w-6 h-6 rounded bg-[#22c55e] flex items-center justify-center text-[#09130c]">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 3L3 10.5V20h6v-6h6v6h6v-9.5L12 3z"/>
                        </svg>
                    </span>
                    <h1 class="text-xl font-bold tracking-tight text-white">InkVibe</h1>
                </div>

                <!-- Tab Masuk / Daftar -->
                <div class="grid grid-cols-2 border-b border-[#262a28] mb-6 text-sm font-medium">
                    <a href="{{ route('login') }}"
                       class="pb-3 text-center text-[#8e9592] hover:text-[#d1d5db] transition">
                        Masuk
                    </a>
                    <div class="pb-3 text-center text-white border-b-2 border-[#22c55e] -mb-px">
                        Daftar
                    </div>
                </div>

                <!-- Pesan Error Validasi -->
                @if ($errors->any())
                    <div class="mb-4 rounded-xl bg-red-950/50 border border-red-800/70 px-4 py-3 text-xs text-red-200 space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('customer.register.store') }}" method="POST" class="space-y-3.5">
                    @csrf

                    <!-- Nama Lengkap -->
                    <div>
                        <label for="name" class="sr-only">Nama Lengkap</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            placeholder="Nama Lengkap"
                            required
                            autofocus
                            class="w-full h-12 px-4 rounded-xl bg-[#181b1a] border @error('name') border-red-500 @else border-[#2a2e2c] @enderror text-sm text-white placeholder-[#7d8481] focus:outline-none focus:border-[#22c55e] transition"
                        >
                    </div>

                    <!-- Nomor WhatsApp -->
                    <div>
                        <label for="whatsapp" class="sr-only">Nomor WhatsApp</label>
                        <input
                            id="whatsapp"
                            name="whatsapp"
                            type="text"
                            inputmode="numeric"
                            value="{{ old('whatsapp') }}"
                            placeholder="Nomor WhatsApp (Contoh: 628123456789)"
                            required
                            class="w-full h-12 px-4 rounded-xl bg-[#181b1a] border @error('whatsapp') border-red-500 @else border-[#2a2e2c] @enderror text-sm text-white placeholder-[#7d8481] focus:outline-none focus:border-[#22c55e] transition"
                        >
                    </div>

                    <!-- Alamat Email -->
                    <div>
                        <label for="email" class="sr-only">Alamat Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            placeholder="Alamat Email"
                            required
                            class="w-full h-12 px-4 rounded-xl bg-[#181b1a] border @error('email') border-red-500 @else border-[#2a2e2c] @enderror text-sm text-white placeholder-[#7d8481] focus:outline-none focus:border-[#22c55e] transition"
                        >
                    </div>

                    <!-- Password & Ulangi Password -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="password" class="sr-only">Password</label>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                placeholder="Password"
                                required
                                class="w-full h-12 px-4 rounded-xl bg-[#181b1a] border @error('password') border-red-500 @else border-[#2a2e2c] @enderror text-sm text-white placeholder-[#7d8481] focus:outline-none focus:border-[#22c55e] transition"
                            >
                        </div>

                        <div>
                            <label for="password_confirmation" class="sr-only">Ulangi Password</label>
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                placeholder="Ulangi Password"
                                required
                                class="w-full h-12 px-4 rounded-xl bg-[#181b1a] border border-[#2a2e2c] text-sm text-white placeholder-[#7d8481] focus:outline-none focus:border-[#22c55e] transition"
                            >
                        </div>
                    </div>

                    <!-- Tombol Submit -->
                    <div class="pt-2">
                        <button
                            type="submit"
                            class="w-full h-12 rounded-xl bg-white hover:bg-[#e5e7eb] text-[#111312] font-semibold text-sm transition cursor-pointer"
                        >
                            Daftar &amp; Mulai Pesan
                        </button>
                    </div>

                    <!-- Link Login -->
                    <p class="pt-2 text-center text-xs text-[#8e9592]">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="text-[#d1d5db] underline underline-offset-4 hover:text-white transition">
                            Masuk di sini
                        </a>
                    </p>
                </form>
            </section>

        </div>
    </main>

</body>
</html>