{{-- Navbar Utama (Responsif Mobile & Desktop) --}}
<header class="w-full border-b border-[#1D201F] bg-[#0B0C0C]/90 backdrop-blur-md sticky top-0 z-40">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
        <a href="{{ route('landing') }}" class="flex items-center gap-2.5 sm:gap-3 shrink-0 group">
            <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-[#29B373]/15 border border-[#29B373]/35 group-hover:bg-[#29B373]/25 flex items-center justify-center text-[#29B373] transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6h-5v6H4a1 1 0 01-1-1v-9.5z"/>
                </svg>
            </div>
            <span class="text-sm font-extrabold tracking-[0.22em] text-[#F5F7F6]">INK<span class="text-[#29B373]">VIBE</span></span>
        </a>

        {{-- Navigasi Cepat Desktop --}}
        <nav class="hidden md:flex items-center gap-6 text-xs font-medium text-[#8E9491]">
            <a href="#cara-kerja" class="hover:text-[#F5F7F6] transition">Cara Kerja</a>
            <a href="#katalog-studio" class="hover:text-[#F5F7F6] transition">Katalog Studio</a>
            <a href="#keunggulan" class="hover:text-[#F5F7F6] transition">Keunggulan</a>
            <a href="#faq" class="hover:text-[#F5F7F6] transition">FAQ</a>
        </nav>

        {{-- Tombol Auth --}}
        <div class="flex items-center gap-2 sm:gap-2.5">
            @guest
                <a href="{{ route('register.mitra') }}"
                    class="px-2.5 sm:px-3.5 py-1.5 sm:py-2 rounded-lg bg-[#29B373]/10 hover:bg-[#29B373]/20 border border-[#29B373]/30 text-[#29B373] text-[11px] sm:text-xs font-semibold transition whitespace-nowrap">
                    <span class="hidden sm:inline">Mitra Studio • </span>Gratis Daftar
                </a>
                <a href="{{ route('login') }}"
                    class="px-3.5 sm:px-4 py-1.5 sm:py-2 rounded-lg bg-[#F5F7F6] hover:bg-[#E2E6E4] text-[#0B0C0C] text-[11px] sm:text-xs font-bold transition whitespace-nowrap">
                    Login
                </a>
            @else
                @php
                    $dashboardRoute = match(auth()->user()->role) {
                        'admin' => route('admin.dashboard'),
                        'owner' => route('owner.verifikasi'),
                        default => route('customer.dashboard'),
                    };
                @endphp
                <a href="{{ $dashboardRoute }}"
                    class="px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-lg bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] text-[11px] sm:text-xs font-bold transition whitespace-nowrap">
                    Dashboard Saya
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-lg bg-[#161918] hover:bg-[#C75D5D]/20 hover:text-[#F2A6A6] border border-[#2A302D] text-[11px] sm:text-xs font-semibold transition cursor-pointer">
                        Logout
                    </button>
                </form>
            @endguest
        </div>
    </div>
</header>