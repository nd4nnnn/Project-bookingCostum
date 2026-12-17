<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mitra Studio — InkVibe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
        }

        .animate-card-enter { animation: fadeSlideUp 0.55s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .animate-logo-float { animation: floatSlow 4.5s ease-in-out infinite; }
    </style>
</head>
<body class="bg-[#0B0C0C] text-[#F5F7F6] min-h-screen flex flex-col antialiased selection:bg-[#29B373] selection:text-[#0B0C0C]">

    {{-- Top Navbar --}}
    <header class="w-full border-b border-[#1D201F] bg-[#0B0C0C]/90 backdrop-blur-md sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5 sm:gap-3 group">
                <div class="w-8 h-8 rounded-lg bg-[#29B373]/15 border border-[#29B373]/30 group-hover:border-[#29B373]/60 flex items-center justify-center text-[#29B373] transition duration-300">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="3" />
                        <path d="M7 9h10" />
                        <path d="M8 14h8" />
                        <path d="M12 9v8" />
                    </svg>
                </div>
                <span class="text-sm font-extrabold tracking-[0.22em] text-[#F5F7F6]">INK<span class="text-[#29B373]">VIBE</span></span>
            </a>

            <a href="{{ route('login') }}"
                class="px-4 py-1.5 rounded-lg bg-[#F5F7F6] hover:bg-[#E2E6E4] text-[#0B0C0C] text-xs font-bold transition duration-200">
                Login
            </a>
        </div>
    </header>

    {{-- Main Split Container --}}
    <main class="relative flex-1 flex items-center justify-center px-4 sm:px-6 py-8 sm:py-12 overflow-hidden">
        <div class="pointer-events-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[540px] h-[340px] rounded-full bg-[#29B373]/[0.06] blur-[120px]"></div>

        <div class="relative w-full max-w-5xl grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-0 items-stretch animate-card-enter">

            {{-- Garis Pemisah Tengah --}}
            <div class="hidden lg:block absolute left-1/2 top-4 bottom-4 w-px bg-gradient-to-b from-transparent via-[#242927] to-transparent -translate-x-1/2"></div>

            {{-- Kolom Kiri: Showcase Mitra --}}
            <div class="lg:pr-10 flex order-2 lg:order-1">
                <div class="w-full bg-[#131514] border border-[#222625] rounded-2xl p-5 sm:p-6 flex flex-col">
                    <div class="relative w-full flex-1 min-h-[260px] rounded-xl bg-[#0D0E0E] border border-[#1E2220] overflow-hidden flex flex-col items-center justify-center text-center p-6 group">
                        @if (file_exists(public_path('images/sablonhub-rack.jpg')))
                            <div class="absolute inset-0 w-full h-full">
                                <img src="{{ asset('images/sablonhub-rack.jpg') }}" alt="Mitra Studio INKVIBE"
                                    class="w-full h-full object-cover opacity-35 group-hover:scale-[1.03] transition duration-700 ease-out">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0B0C0C]/80 via-[#0B0C0C]/60 to-[#0B0C0C]/90"></div>
                            </div>
                        @endif

                        <div class="relative z-10 flex flex-col items-center animate-logo-float">
                            <div class="w-20 h-20 mb-4 flex items-center justify-center">
                                <svg class="w-full h-full text-[#29B373]" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M50 15C50 15 54 26 50 36C46 46 36 40 36 34C36 24 50 15 50 15Z" fill="currentColor"/>
                                    <path d="M22 36C22 36 29 23 37 32C45 41 40 54 34 58C28 62 23 55 22 46C21 37 22 36 22 36Z" fill="#229A65"/>
                                    <path d="M38 52L50 78L78 36C78 36 62 48 50 48C38 48 26 36 26 36L38 52Z" fill="currentColor"/>
                                    <path d="M30 36C34 42 42 46 50 46C58 46 66 42 70 36C70 36 64 54 50 62C36 54 30 36 30 36Z" fill="#29B373" opacity="0.8"/>
                                    <path d="M18 36L42 78C46 85 54 85 58 78L82 36" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-[#29B373]/15 text-[#29B373] text-[10px] font-bold mb-2.5 border border-[#29B373]/30">
                                MITRA STUDIO • GRATIS DAFTAR
                            </span>
                            <h2 class="text-2xl font-extrabold tracking-[0.22em] text-[#F5F7F6]">INK<span class="text-[#29B373]">VIBE</span></h2>
                            <p class="text-xs text-[#8E9491] mt-2.5 max-w-xs leading-relaxed">
                                Kelola kalender kuota harian, kalkulator harga otomatis, dan terima booking pelanggan dalam satu dashboard.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Form Pendaftaran Mitra Studio --}}
            <div class="lg:pl-10 flex order-1 lg:order-2">
                <div class="w-full bg-[#131514] border border-[#222625] rounded-2xl p-6 sm:p-8 flex flex-col justify-center shadow-[0_20px_50px_rgba(0,0,0,0.45)]">

                    <div class="text-center mb-6">
                        <span class="text-[11px] font-bold tracking-[0.2em] text-[#29B373] uppercase">Registrasi Mitra Studio</span>
                        <h1 class="text-lg sm:text-xl font-extrabold text-[#F5F7F6] mt-1">Buka Etalase Workshop Anda</h1>
                        <p class="text-xs text-[#8E9491] mt-1">Lengkapi data workshop untuk mulai menerima booking</p>
                    </div>

                    @if ($errors->any())
                        <div class="mb-4 px-3.5 py-2.5 rounded-xl bg-[#C75D5D]/15 border border-[#C75D5D]/40 text-xs text-[#F2A6A6]">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form id="formMitra" method="POST" action="{{ route('register.mitra.post') }}" novalidate class="space-y-3.5">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold tracking-wide text-[#8E9491]">Nama Pemilik</label>
                                <input type="text" id="mitraName" name="name" value="{{ old('name') }}" required
                                    placeholder="Nama lengkap"
                                    class="w-full px-3.5 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#242927] hover:border-[#323936] text-sm text-[#F5F7F6] placeholder-[#5E6562] focus:border-[#29B373] focus:ring-2 focus:ring-[#29B373]/15 focus:outline-none transition duration-200">
                                <p id="errMitraName" class="hidden text-[11px] text-[#F2A6A6]"></p>
                            </div>

                            <div class="space-y-1">
                                <div class="flex items-center justify-between">
                                    <label class="block text-[11px] font-semibold tracking-wide text-[#8E9491]">No. WA Toko</label>
                                </div>
                                <input type="tel" id="mitraWa" name="whatsapp" value="{{ old('whatsapp') }}" required
                                    inputmode="numeric" autocomplete="tel" maxlength="15"
                                    placeholder="628123456789"
                                    class="w-full px-3.5 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#242927] hover:border-[#323936] text-sm text-[#F5F7F6] placeholder-[#5E6562] focus:border-[#29B373] focus:ring-2 focus:ring-[#29B373]/15 focus:outline-none transition duration-200 tabular-nums">
                                <p id="errMitraWa" class="hidden text-[11px] text-[#F2A6A6]"></p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold tracking-wide text-[#8E9491]">Nama Studio / Toko</label>
                                <input type="text" id="mitraShop" name="shop_name" value="{{ old('shop_name') }}" required
                                    placeholder="Contoh: Elvorn Studio"
                                    class="w-full px-3.5 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#242927] hover:border-[#323936] text-sm text-[#F5F7F6] placeholder-[#5E6562] focus:border-[#29B373] focus:ring-2 focus:ring-[#29B373]/15 focus:outline-none transition duration-200">
                                <p id="errMitraShop" class="hidden text-[11px] text-[#F2A6A6]"></p>
                            </div>

                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold tracking-wide text-[#8E9491]">Kota / Daerah</label>
                                <input type="text" id="mitraCity" name="city" value="{{ old('city') }}" required
                                    placeholder="Contoh: Bandung"
                                    class="w-full px-3.5 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#242927] hover:border-[#323936] text-sm text-[#F5F7F6] placeholder-[#5E6562] focus:border-[#29B373] focus:ring-2 focus:ring-[#29B373]/15 focus:outline-none transition duration-200">
                                <p id="errMitraCity" class="hidden text-[11px] text-[#F2A6A6]"></p>
                            </div>
                        </div>

                        <div class="space-y-1">
                            <div class="flex items-center justify-between">
                                <label class="block text-[11px] font-semibold tracking-wide text-[#8E9491]">Deskripsi Singkat Workshop</label>
                                <span id="descCount" class="text-[10px] text-[#6E7572] tabular-nums">0/300</span>
                            </div>
                            <textarea id="mitraDesc" name="description" rows="2" maxlength="300"
                                placeholder="Jenis sablon unggulan, minimal order, dll..."
                                class="w-full px-3.5 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#242927] hover:border-[#323936] text-sm text-[#F5F7F6] placeholder-[#5E6562] focus:border-[#29B373] focus:ring-2 focus:ring-[#29B373]/15 focus:outline-none transition duration-200">{{ old('description') }}</textarea>
                        </div>

                        <div class="space-y-1 pt-1 border-t border-[#1F2322]">
                            <label class="block text-[11px] font-semibold tracking-wide text-[#8E9491]">Email Login Owner</label>
                            <input type="email" id="mitraEmail" name="email" value="{{ old('email') }}" required
                                placeholder="owner@studio.com"
                                class="w-full px-3.5 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#242927] hover:border-[#323936] text-sm text-[#F5F7F6] placeholder-[#5E6562] focus:border-[#29B373] focus:ring-2 focus:ring-[#29B373]/15 focus:outline-none transition duration-200">
                            <p id="errMitraEmail" class="hidden text-[11px] text-[#F2A6A6]"></p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold tracking-wide text-[#8E9491]">Password</label>
                                <div class="relative">
                                    <input type="password" id="mitraPassword" name="password" required
                                        placeholder="Min. 6 karakter"
                                        class="w-full pl-3.5 pr-10 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#242927] hover:border-[#323936] text-sm text-[#F5F7F6] placeholder-[#5E6562] focus:border-[#29B373] focus:ring-2 focus:ring-[#29B373]/15 focus:outline-none transition duration-200">
                                    <button type="button" onclick="togglePassword('mitraPassword', 'eyeMitra1')"
                                        class="absolute inset-y-0 right-3 flex items-center text-[#6E7572] hover:text-[#F5F7F6] transition cursor-pointer"
                                        aria-label="Lihat Password">
                                        <svg id="eyeMitra1" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>
                                </div>
                                <p id="errMitraPass" class="hidden text-[11px] text-[#F2A6A6]"></p>
                            </div>

                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold tracking-wide text-[#8E9491]">Ulangi Password</label>
                                <div class="relative">
                                    <input type="password" id="mitraPasswordConfirm" name="password_confirmation" required
                                        placeholder="Ulangi password"
                                        class="w-full pl-3.5 pr-10 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#242927] hover:border-[#323936] text-sm text-[#F5F7F6] placeholder-[#5E6562] focus:border-[#29B373] focus:ring-2 focus:ring-[#29B373]/15 focus:outline-none transition duration-200">
                                    <button type="button" onclick="togglePassword('mitraPasswordConfirm', 'eyeMitra2')"
                                        class="absolute inset-y-0 right-3 flex items-center text-[#6E7572] hover:text-[#F5F7F6] transition cursor-pointer"
                                        aria-label="Lihat Konfirmasi Password">
                                        <svg id="eyeMitra2" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>
                                </div>
                                <p id="errMitraConfirm" class="hidden text-[11px] text-[#F2A6A6]"></p>
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full py-3.5 rounded-xl bg-[#29B373] hover:bg-[#239B63] active:scale-[0.99] text-[#0B0C0C] font-extrabold text-sm tracking-wide transition duration-200 cursor-pointer shadow-lg shadow-[#29B373]/10 mt-2">
                            Daftarkan Studio Saya
                        </button>
                    </form>

                    <p class="text-center text-xs text-[#7C8380] mt-5">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="text-[#29B373] font-semibold hover:underline">Masuk di sini</a>
                    </p>

                </div>
            </div>

        </div>
    </main>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';

            if (isHidden) {
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>';
            } else {
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
            }
        }

        function setFieldState(inputEl, errorEl, message) {
            if (message) {
                inputEl.classList.remove('border-[#242927]', 'border-[#29B373]/70');
                inputEl.classList.add('border-[#C75D5D]');
                errorEl.textContent = message;
                errorEl.classList.remove('hidden');
                return false;
            } else {
                inputEl.classList.remove('border-[#C75D5D]', 'border-[#242927]');
                inputEl.classList.add('border-[#29B373]/70');
                errorEl.textContent = '';
                errorEl.classList.add('hidden');
                return true;
            }
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
        const nameRegex = /^[a-zA-Z\s.'-]+$/;
        const phoneRegex = /^(08|628)[0-9]{8,13}$/;

        const mitraName = document.getElementById('mitraName');
        const mitraWa = document.getElementById('mitraWa');
        const mitraShop = document.getElementById('mitraShop');
        const mitraCity = document.getElementById('mitraCity');
        const mitraDesc = document.getElementById('mitraDesc');
        const descCount = document.getElementById('descCount');
        const mitraEmail = document.getElementById('mitraEmail');
        const mitraPass = document.getElementById('mitraPassword');
        const mitraConfirm = document.getElementById('mitraPasswordConfirm');

        // Paksa hanya angka pada No. WA Toko
        mitraWa.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            validateMitraWa();
        });

        // Counter karakter deskripsi
        descCount.textContent = `${mitraDesc.value.length}/300`;
        mitraDesc.addEventListener('input', function() {
            descCount.textContent = `${this.value.length}/300`;
        });

        function validateMitraName() {
            const val = mitraName.value.trim();
            if (!val) return setFieldState(mitraName, document.getElementById('errMitraName'), 'Nama pemilik wajib diisi.');
            if (val.length < 3) return setFieldState(mitraName, document.getElementById('errMitraName'), 'Minimal 3 karakter.');
            if (!nameRegex.test(val)) return setFieldState(mitraName, document.getElementById('errMitraName'), 'Hanya boleh huruf.');
            return setFieldState(mitraName, document.getElementById('errMitraName'), '');
        }

        function validateMitraWa() {
            const val = mitraWa.value.trim();
            if (!val) return setFieldState(mitraWa, document.getElementById('errMitraWa'), 'No. WA toko wajib diisi.');
            if (!phoneRegex.test(val)) return setFieldState(mitraWa, document.getElementById('errMitraWa'), 'Awali 08 / 628 (10–15 digit).');
            return setFieldState(mitraWa, document.getElementById('errMitraWa'), '');
        }

        function validateMitraShop() {
            const val = mitraShop.value.trim();
            if (!val) return setFieldState(mitraShop, document.getElementById('errMitraShop'), 'Nama studio wajib diisi.');
            if (val.length < 3) return setFieldState(mitraShop, document.getElementById('errMitraShop'), 'Minimal 3 karakter.');
            return setFieldState(mitraShop, document.getElementById('errMitraShop'), '');
        }

        function validateMitraCity() {
            const val = mitraCity.value.trim();
            if (!val) return setFieldState(mitraCity, document.getElementById('errMitraCity'), 'Kota wajib diisi.');
            if (val.length < 3) return setFieldState(mitraCity, document.getElementById('errMitraCity'), 'Minimal 3 karakter.');
            return setFieldState(mitraCity, document.getElementById('errMitraCity'), '');
        }

        function validateMitraEmail() {
            const val = mitraEmail.value.trim();
            if (!val) return setFieldState(mitraEmail, document.getElementById('errMitraEmail'), 'Email login wajib diisi.');
            if (!emailRegex.test(val)) return setFieldState(mitraEmail, document.getElementById('errMitraEmail'), 'Format email tidak valid.');
            return setFieldState(mitraEmail, document.getElementById('errMitraEmail'), '');
        }

        function validateMitraPass() {
            const val = mitraPass.value;
            if (!val) return setFieldState(mitraPass, document.getElementById('errMitraPass'), 'Password wajib diisi.');
            if (val.length < 6) return setFieldState(mitraPass, document.getElementById('errMitraPass'), 'Minimal 6 karakter.');
            if (mitraConfirm.value) validateMitraConfirm();
            return setFieldState(mitraPass, document.getElementById('errMitraPass'), '');
        }

        function validateMitraConfirm() {
            const val = mitraConfirm.value;
            if (!val) return setFieldState(mitraConfirm, document.getElementById('errMitraConfirm'), 'Ulangi password wajib diisi.');
            if (val !== mitraPass.value) return setFieldState(mitraConfirm, document.getElementById('errMitraConfirm'), 'Password tidak cocok.');
            return setFieldState(mitraConfirm, document.getElementById('errMitraConfirm'), '');
        }

        mitraName.addEventListener('input', validateMitraName);
        mitraShop.addEventListener('input', validateMitraShop);
        mitraCity.addEventListener('input', validateMitraCity);
        mitraEmail.addEventListener('input', validateMitraEmail);
        mitraPass.addEventListener('input', validateMitraPass);
        mitraConfirm.addEventListener('input', validateMitraConfirm);

        document.getElementById('formMitra').addEventListener('submit', function(e) {
            const ok = [
                validateMitraName(),
                validateMitraWa(),
                validateMitraShop(),
                validateMitraCity(),
                validateMitraEmail(),
                validateMitraPass(),
                validateMitraConfirm()
            ].every(Boolean);

            if (!ok) e.preventDefault();
        });
    </script>
</body>
</html>