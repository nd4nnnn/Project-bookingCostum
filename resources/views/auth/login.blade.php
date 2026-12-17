<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk / Daftar — InkVibe</title>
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

        @keyframes tabReveal {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
        }

        .animate-card-enter { animation: fadeSlideUp 0.55s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .animate-tab { animation: tabReveal 0.32s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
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

            <a href="{{ route('register.mitra') }}"
                class="px-3.5 py-1.5 rounded-lg bg-[#161918] hover:bg-[#1F2422] border border-[#2A302D] hover:border-[#29B373]/40 text-[#29B373] text-xs font-semibold transition duration-300">
                Mitra Studio • Gratis Daftar
            </a>
        </div>
    </header>

    {{-- Main Split Container --}}
    <main class="relative flex-1 flex items-center justify-center px-4 sm:px-6 py-8 sm:py-12 overflow-hidden">
        <div class="pointer-events-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[520px] h-[320px] rounded-full bg-[#29B373]/[0.06] blur-[120px]"></div>

        <div class="relative w-full max-w-5xl grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-0 items-stretch animate-card-enter">

            {{-- Garis Pemisah Tengah (Desktop) --}}
            <div class="hidden lg:block absolute left-1/2 top-4 bottom-4 w-px bg-gradient-to-b from-transparent via-[#242927] to-transparent -translate-x-1/2"></div>

            {{-- Kolom Kiri: Showcase Card --}}
            <div class="lg:pr-10 flex order-2 lg:order-1">
                <div class="w-full bg-[#131514] border border-[#222625] rounded-2xl p-5 sm:p-6 flex flex-col">
                    <div class="relative w-full flex-1 min-h-[260px] rounded-xl bg-[#0D0E0E] border border-[#1E2220] overflow-hidden flex flex-col items-center justify-center text-center p-6 group">
                        @if (file_exists(public_path('images/sablonhub-rack.jpg')))
                            <div class="absolute inset-0 w-full h-full">
                                <img src="{{ asset('images/sablonhub-rack.jpg') }}" alt="INKVIBE Workshop"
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
                            <h2 class="text-2xl font-extrabold tracking-[0.22em] text-[#F5F7F6]">INK<span class="text-[#29B373]">VIBE</span></h2>
                            <p class="text-[10px] tracking-[0.3em] uppercase text-[#8E9491] mt-1.5 font-bold">SCREEN PRINTING &amp; STUDIO</p>
                            <span class="mt-4 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#29B373]/15 text-[#29B373] text-[10px] font-bold border border-[#29B373]/30">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#29B373] animate-pulse"></span>
                                Platform Booking Sablon Terverifikasi
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Form Masuk / Daftar Pelanggan --}}
            <div class="lg:pl-10 flex order-1 lg:order-2">
                <div class="w-full bg-[#131514] border border-[#222625] rounded-2xl p-6 sm:p-9 flex flex-col justify-center shadow-[0_20px_50px_rgba(0,0,0,0.45)]">

                    <div class="text-center mb-6">
                        <div class="inline-flex items-center justify-center gap-2.5 mb-2">
                            <div class="w-8 h-8 rounded-lg bg-[#29B373]/15 border border-[#29B373]/30 flex items-center justify-center text-[#29B373]">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="3" width="18" height="18" rx="3" />
                                    <path d="M7 9h10" />
                                    <path d="M8 14h8" />
                                    <path d="M12 9v8" />
                                </svg>
                            </div>
                            <span class="text-lg font-extrabold tracking-[0.22em] text-[#F5F7F6]">INK<span class="text-[#29B373]">VIBE</span></span>
                        </div>
                        <p id="formSubtitle" class="text-xs text-[#8E9491]">
                            {{ (($initialTab ?? 'login') === 'register' || old('form_type') === 'register') ? 'Buat akun untuk mulai booking jadwal sablon' : 'Masuk untuk kelola pesanan & jadwal produksi' }}
                        </p>
                    </div>

                    @php
                        $activeTab = ($initialTab ?? 'login') === 'register' || old('form_type') === 'register' ? 'register' : 'login';
                    @endphp

                    <div class="relative grid grid-cols-2 p-1 rounded-xl bg-[#0D0E0E] border border-[#222625] mb-6 text-xs sm:text-sm font-bold">
                        <div id="tabIndicator"
                            class="absolute top-1 bottom-1 w-[calc(50%-4px)] rounded-lg bg-[#1A1E1C] border border-[#29B373]/40 transition-all duration-300 ease-out {{ $activeTab === 'register' ? 'translate-x-[calc(100%+4px)]' : 'translate-x-0' }}">
                        </div>

                        <button type="button" id="tabLoginBtn" onclick="switchTab('login')"
                            class="relative z-10 py-2.5 text-center transition-colors duration-300 cursor-pointer {{ $activeTab === 'login' ? 'text-[#F5F7F6]' : 'text-[#6E7572] hover:text-[#B5BCB9]' }}">
                            Masuk
                        </button>
                        <button type="button" id="tabRegisterBtn" onclick="switchTab('register')"
                            class="relative z-10 py-2.5 text-center transition-colors duration-300 cursor-pointer {{ $activeTab === 'register' ? 'text-[#F5F7F6]' : 'text-[#6E7572] hover:text-[#B5BCB9]' }}">
                            Daftar
                        </button>
                    </div>

                    @if ($errors->any())
                        <div class="mb-4 px-3.5 py-2.5 rounded-xl bg-[#C75D5D]/15 border border-[#C75D5D]/40 text-xs text-[#F2A6A6] animate-tab">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    {{-- FORM 1: MASUK --}}
                    <form id="formLogin" method="POST" action="{{ route('login.post') }}" novalidate
                        class="space-y-4 animate-tab {{ $activeTab === 'login' ? '' : 'hidden' }}">
                        @csrf
                        <input type="hidden" name="form_type" value="login">

                        <div class="space-y-1.5">
                            <label class="block text-[11px] font-semibold tracking-wide text-[#8E9491]">Alamat Email</label>
                            <input type="email" id="loginEmail" name="email" value="{{ old('email') }}" required
                                placeholder="nama@email.com"
                                class="w-full px-4 py-3 rounded-xl bg-[#0D0E0E] border border-[#242927] hover:border-[#323936] text-sm text-[#F5F7F6] placeholder-[#5E6562] focus:border-[#29B373] focus:ring-2 focus:ring-[#29B373]/15 focus:outline-none transition duration-200">
                            <p id="errLoginEmail" class="hidden text-[11px] text-[#F2A6A6]"></p>
                        </div>

                        <div class="space-y-1.5">
                            <label class="block text-[11px] font-semibold tracking-wide text-[#8E9491]">Password</label>
                            <div class="relative">
                                <input type="password" id="loginPassword" name="password" required
                                    placeholder="Masukkan password"
                                    class="w-full pl-4 pr-11 py-3 rounded-xl bg-[#0D0E0E] border border-[#242927] hover:border-[#323936] text-sm text-[#F5F7F6] placeholder-[#5E6562] focus:border-[#29B373] focus:ring-2 focus:ring-[#29B373]/15 focus:outline-none transition duration-200">
                                <button type="button" onclick="togglePassword('loginPassword', 'eyeLogin')"
                                    class="absolute inset-y-0 right-3.5 flex items-center text-[#6E7572] hover:text-[#F5F7F6] transition cursor-pointer"
                                    aria-label="Lihat Password">
                                    <svg id="eyeLogin" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>
                            <p id="errLoginPassword" class="hidden text-[11px] text-[#F2A6A6]"></p>
                        </div>

                        <button type="submit"
                            class="w-full py-3.5 rounded-xl bg-[#29B373] hover:bg-[#239B63] active:scale-[0.99] text-[#0B0C0C] font-extrabold text-sm tracking-wide transition duration-200 cursor-pointer shadow-lg shadow-[#29B373]/10 mt-2">
                            Masuk ke Akun
                        </button>

                        <p class="text-center text-xs text-[#7C8380] pt-2">
                            Belum punya akun?
                            <button type="button" onclick="switchTab('register')" class="text-[#29B373] font-semibold hover:underline cursor-pointer">
                                Daftar di sini
                            </button>
                        </p>
                    </form>

                    {{-- FORM 2: DAFTAR PELANGGAN --}}
                    <form id="formRegister" method="POST" action="{{ route('register.post') }}" novalidate
                        class="space-y-3.5 animate-tab {{ $activeTab === 'register' ? '' : 'hidden' }}">
                        @csrf
                        <input type="hidden" name="form_type" value="register">

                        <div class="space-y-1">
                            <label class="block text-[11px] font-semibold tracking-wide text-[#8E9491]">Nama Lengkap</label>
                            <input type="text" id="regName" name="name" value="{{ old('name') }}" required
                                placeholder="Nama lengkap Anda"
                                class="w-full px-4 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#242927] hover:border-[#323936] text-sm text-[#F5F7F6] placeholder-[#5E6562] focus:border-[#29B373] focus:ring-2 focus:ring-[#29B373]/15 focus:outline-none transition duration-200">
                            <p id="errRegName" class="hidden text-[11px] text-[#F2A6A6]"></p>
                        </div>

                        <div class="space-y-1">
                            <div class="flex items-center justify-between">
                                <label class="block text-[11px] font-semibold tracking-wide text-[#8E9491]">Nomor WhatsApp</label>
                            </div>
                            <input type="tel" id="regPhone" name="phone" value="{{ old('phone') }}" required
                                inputmode="numeric" autocomplete="tel" maxlength="15"
                                placeholder="Contoh: 081234567890"
                                class="w-full px-4 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#242927] hover:border-[#323936] text-sm text-[#F5F7F6] placeholder-[#5E6562] focus:border-[#29B373] focus:ring-2 focus:ring-[#29B373]/15 focus:outline-none transition duration-200 tabular-nums">
                            <p id="errRegPhone" class="hidden text-[11px] text-[#F2A6A6]"></p>
                        </div>

                        <div class="space-y-1">
                            <label class="block text-[11px] font-semibold tracking-wide text-[#8E9491]">Alamat Email</label>
                            <input type="email" id="regEmail" name="email" value="{{ old('email') }}" required
                                placeholder="nama@email.com"
                                class="w-full px-4 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#242927] hover:border-[#323936] text-sm text-[#F5F7F6] placeholder-[#5E6562] focus:border-[#29B373] focus:ring-2 focus:ring-[#29B373]/15 focus:outline-none transition duration-200">
                            <p id="errRegEmail" class="hidden text-[11px] text-[#F2A6A6]"></p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold tracking-wide text-[#8E9491]">Password</label>
                                <div class="relative">
                                    <input type="password" id="regPassword" name="password" required
                                        placeholder="Min. 6 karakter"
                                        class="w-full pl-3.5 pr-10 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#242927] hover:border-[#323936] text-sm text-[#F5F7F6] placeholder-[#5E6562] focus:border-[#29B373] focus:ring-2 focus:ring-[#29B373]/15 focus:outline-none transition duration-200">
                                    <button type="button" onclick="togglePassword('regPassword', 'eyeReg1')"
                                        class="absolute inset-y-0 right-3 flex items-center text-[#6E7572] hover:text-[#F5F7F6] transition cursor-pointer"
                                        aria-label="Lihat Password">
                                        <svg id="eyeReg1" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>
                                </div>
                                <p id="errRegPassword" class="hidden text-[11px] text-[#F2A6A6]"></p>
                            </div>

                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold tracking-wide text-[#8E9491]">Ulangi Password</label>
                                <div class="relative">
                                    <input type="password" id="regPasswordConfirm" name="password_confirmation" required
                                        placeholder="Ulangi password"
                                        class="w-full pl-3.5 pr-10 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#242927] hover:border-[#323936] text-sm text-[#F5F7F6] placeholder-[#5E6562] focus:border-[#29B373] focus:ring-2 focus:ring-[#29B373]/15 focus:outline-none transition duration-200">
                                    <button type="button" onclick="togglePassword('regPasswordConfirm', 'eyeReg2')"
                                        class="absolute inset-y-0 right-3 flex items-center text-[#6E7572] hover:text-[#F5F7F6] transition cursor-pointer"
                                        aria-label="Lihat Konfirmasi Password">
                                        <svg id="eyeReg2" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>
                                </div>
                                <p id="errRegConfirm" class="hidden text-[11px] text-[#F2A6A6]"></p>
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full py-3.5 rounded-xl bg-[#29B373] hover:bg-[#239B63] active:scale-[0.99] text-[#0B0C0C] font-extrabold text-sm tracking-wide transition duration-200 cursor-pointer shadow-lg shadow-[#29B373]/10 mt-1">
                            Daftar &amp; Mulai Pesan
                        </button>

                        <p class="text-center text-xs text-[#7C8380] pt-1">
                            Sudah punya akun?
                            <button type="button" onclick="switchTab('login')" class="text-[#29B373] font-semibold hover:underline cursor-pointer">
                                Masuk di sini
                            </button>
                        </p>
                    </form>

                </div>
            </div>

        </div>
    </main>

    <script>
        function switchTab(tab) {
            const formLogin = document.getElementById('formLogin');
            const formRegister = document.getElementById('formRegister');
            const btnLogin = document.getElementById('tabLoginBtn');
            const btnRegister = document.getElementById('tabRegisterBtn');
            const indicator = document.getElementById('tabIndicator');
            const subtitle = document.getElementById('formSubtitle');

            if (tab === 'login') {
                formRegister.classList.add('hidden');
                formLogin.classList.remove('hidden');
                formLogin.classList.remove('animate-tab');
                void formLogin.offsetWidth;
                formLogin.classList.add('animate-tab');

                indicator.classList.remove('translate-x-[calc(100%+4px)]');
                indicator.classList.add('translate-x-0');

                btnLogin.className = 'relative z-10 py-2.5 text-center transition-colors duration-300 cursor-pointer text-[#F5F7F6]';
                btnRegister.className = 'relative z-10 py-2.5 text-center transition-colors duration-300 cursor-pointer text-[#6E7572] hover:text-[#B5BCB9]';
                subtitle.textContent = 'Masuk untuk kelola pesanan & jadwal produksi';
            } else {
                formLogin.classList.add('hidden');
                formRegister.classList.remove('hidden');
                formRegister.classList.remove('animate-tab');
                void formRegister.offsetWidth;
                formRegister.classList.add('animate-tab');

                indicator.classList.remove('translate-x-0');
                indicator.classList.add('translate-x-[calc(100%+4px)]');

                btnRegister.className = 'relative z-10 py-2.5 text-center transition-colors duration-300 cursor-pointer text-[#F5F7F6]';
                btnLogin.className = 'relative z-10 py-2.5 text-center transition-colors duration-300 cursor-pointer text-[#6E7572] hover:text-[#B5BCB9]';
                subtitle.textContent = 'Buat akun untuk mulai booking jadwal sablon';
            }
        }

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

        // Helper Tampilan Error & Valid
        function setFieldState(inputEl, errorEl, message) {
            if (message) {
                inputEl.classList.remove('border-[#242927]', 'border-[#29B373]');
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

        // --- VALIDASI FORM LOGIN ---
        const loginEmail = document.getElementById('loginEmail');
        const loginPassword = document.getElementById('loginPassword');

        function validateLoginEmail() {
            const val = loginEmail.value.trim();
            if (!val) return setFieldState(loginEmail, document.getElementById('errLoginEmail'), 'Email wajib diisi.');
            if (!emailRegex.test(val)) return setFieldState(loginEmail, document.getElementById('errLoginEmail'), 'Format email tidak valid.');
            return setFieldState(loginEmail, document.getElementById('errLoginEmail'), '');
        }

        function validateLoginPass() {
            const val = loginPassword.value;
            if (!val) return setFieldState(loginPassword, document.getElementById('errLoginPassword'), 'Password wajib diisi.');
            return setFieldState(loginPassword, document.getElementById('errLoginPassword'), '');
        }

        loginEmail.addEventListener('input', validateLoginEmail);
        loginPassword.addEventListener('input', validateLoginPass);

        document.getElementById('formLogin').addEventListener('submit', function(e) {
            const ok1 = validateLoginEmail();
            const ok2 = validateLoginPass();
            if (!ok1 || !ok2) e.preventDefault();
        });

        // --- VALIDASI FORM REGISTER PELANGGAN ---
        const regName = document.getElementById('regName');
        const regPhone = document.getElementById('regPhone');
        const regEmail = document.getElementById('regEmail');
        const regPassword = document.getElementById('regPassword');
        const regConfirm = document.getElementById('regPasswordConfirm');

        // Paksa hanya angka pada No. WhatsApp
        regPhone.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            validateRegPhone();
        });

        function validateRegName() {
            const val = regName.value.trim();
            if (!val) return setFieldState(regName, document.getElementById('errRegName'), 'Nama lengkap wajib diisi.');
            if (val.length < 3) return setFieldState(regName, document.getElementById('errRegName'), 'Nama minimal 3 karakter.');
            if (!nameRegex.test(val)) return setFieldState(regName, document.getElementById('errRegName'), 'Nama hanya boleh berisi huruf.');
            return setFieldState(regName, document.getElementById('errRegName'), '');
        }

        function validateRegPhone() {
            const val = regPhone.value.trim();
            if (!val) return setFieldState(regPhone, document.getElementById('errRegPhone'), 'Nomor WhatsApp wajib diisi.');
            if (!phoneRegex.test(val)) return setFieldState(regPhone, document.getElementById('errRegPhone'), 'Awali dengan 08 atau 628 (10–15 digit).');
            return setFieldState(regPhone, document.getElementById('errRegPhone'), '');
        }

        function validateRegEmail() {
            const val = regEmail.value.trim();
            if (!val) return setFieldState(regEmail, document.getElementById('errRegEmail'), 'Email wajib diisi.');
            if (!emailRegex.test(val)) return setFieldState(regEmail, document.getElementById('errRegEmail'), 'Format email tidak valid.');
            return setFieldState(regEmail, document.getElementById('errRegEmail'), '');
        }

        function validateRegPassword() {
            const val = regPassword.value;
            if (!val) return setFieldState(regPassword, document.getElementById('errRegPassword'), 'Password wajib diisi.');
            if (val.length < 6) return setFieldState(regPassword, document.getElementById('errRegPassword'), 'Password minimal 6 karakter.');
            if (regConfirm.value) validateRegConfirm();
            return setFieldState(regPassword, document.getElementById('errRegPassword'), '');
        }

        function validateRegConfirm() {
            const val = regConfirm.value;
            if (!val) return setFieldState(regConfirm, document.getElementById('errRegConfirm'), 'Konfirmasi password wajib diisi.');
            if (val !== regPassword.value) return setFieldState(regConfirm, document.getElementById('errRegConfirm'), 'Password tidak cocok.');
            return setFieldState(regConfirm, document.getElementById('errRegConfirm'), '');
        }

        regName.addEventListener('input', validateRegName);
        regEmail.addEventListener('input', validateRegEmail);
        regPassword.addEventListener('input', validateRegPassword);
        regConfirm.addEventListener('input', validateRegConfirm);

        document.getElementById('formRegister').addEventListener('submit', function(e) {
            const v1 = validateRegName();
            const v2 = validateRegPhone();
            const v3 = validateRegEmail();
            const v4 = validateRegPassword();
            const v5 = validateRegConfirm();
            if (!v1 || !v2 || !v3 || !v4 || !v5) e.preventDefault();
        });
    </script>
</body>
</html>