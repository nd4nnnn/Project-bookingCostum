<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Studio') — {{ $shop->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#0B0C0C] text-[#F5F7F6] min-h-screen flex flex-col lg:flex-row">

    {{-- Sidebar Kiri --}}
    <aside class="w-full lg:w-64 lg:sticky lg:top-0 lg:h-screen bg-[#0F1110] border-b lg:border-b-0 lg:border-r border-[#1E2220] flex flex-col justify-between shrink-0 z-30">
        <div>
            {{-- Header Logo Studio --}}
            <div class="px-6 h-20 flex items-center justify-between">
                <a href="{{ route('landing') }}" class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-[#29B373]/15 border border-[#29B373]/30 flex items-center justify-center text-[#29B373]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="block text-sm font-extrabold tracking-[0.16em] uppercase leading-tight">{{ $shop->name }}</span>
                        <span class="block text-[10px] text-[#29B373] font-semibold">INKVIBE MITRA</span>
                    </div>
                </a>
            </div>

            {{-- Pintasan Ngintip Lapak Publik Studio --}}
            <div class="px-4 mb-3">
                <a href="{{ route('shops.show', $shop->slug) }}" target="_blank"
                    class="flex items-center justify-between px-4 py-2.5 rounded-xl bg-[#29B373]/10 hover:bg-[#29B373]/20 border border-[#29B373]/30 text-xs font-bold text-[#29B373] transition">
                    <span>Lihat Lapak Publik</span>
                    <span>&#8599;</span>
                </a>
            </div>

            {{-- Navigasi Menu Sidebar (Tiap Menu Punya Route Sendiri) --}}
            @php
                $navMenus = [
                    ['route' => 'owner.verifikasi', 'label' => 'Verifikasi DP'],
                    ['route' => 'owner.calendar',   'label' => 'Kelola Kalender'],
                    ['route' => 'owner.production', 'label' => 'Update Produksi'],
                    ['route' => 'owner.catalog',    'label' => 'Produk & Harga'],
                    ['route' => 'owner.profile',    'label' => 'Profil & Akun'],
                    ['route' => 'owner.upgrade',    'label' => 'Upgrade Lapak', 'badge' => 'PRO'],
                ];
            @endphp

            <nav class="px-4 py-2 flex lg:flex-col gap-1.5 overflow-x-auto">
                @foreach ($navMenus as $menu)
                    @php
                        $isActive = request()->routeIs($menu['route']);
                    @endphp
                    <a href="{{ route($menu['route']) }}"
                        class="flex items-center justify-between gap-2 px-4 py-3 rounded-xl text-xs sm:text-sm transition whitespace-nowrap {{ $isActive ? 'bg-[#181B1A] border border-[#262B29] font-semibold text-[#F5F7F6]' : 'font-medium text-[#8E9491] hover:text-[#F5F7F6] hover:bg-[#151817]' }}">
                        <span>{{ $menu['label'] }}</span>
                        @if (!empty($menu['badge']))
                            <span class="px-2 py-0.5 rounded-full bg-[#29B373]/15 text-[#29B373] text-[10px] font-extrabold">
                                {{ $menu['badge'] }}
                            </span>
                        @endif
                    </a>
                @endforeach
            </nav>
        </div>

        {{-- Footer Sidebar: Keluar --}}
        <div class="p-4 lg:p-6 border-t border-[#1E2220] lg:border-t-0">
            <form id="ownerLogoutForm" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="button" onclick="openLogoutModal()"
                    class="text-xs text-[#8E9491] hover:text-[#F2A6A6] transition cursor-pointer">
                    Keluar ({{ auth()->user()->name }})
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <main class="flex-1 px-5 sm:px-8 xl:px-10 py-8 max-w-7xl w-full">
        {{-- Pop-up Toast Notifikasi Otomatis Hilang dalam 3.5 Detik --}}
        @if (session('success') || $errors->any())
            <div id="ownerToastAlert"
                class="fixed top-5 right-5 z-50 max-w-sm w-[calc(100%-2.5rem)] flex items-start justify-between gap-3 px-4 py-3.5 rounded-2xl shadow-2xl border backdrop-blur-md transition-all duration-500 {{ session('success') ? 'bg-[#121916]/95 border-[#29B373]/50 text-[#7CE5B2]' : 'bg-[#1D1313]/95 border-[#C75D5D]/50 text-[#F2A6A6]' }}">
                <div class="flex items-start gap-2.5 text-xs font-semibold leading-relaxed">
                    <span class="mt-0.5 text-sm font-extrabold">
                        {{ session('success') ? '✓' : '!' }}
                    </span>
                    <span>{{ session('success') ?? $errors->first() }}</span>
                </div>
                <button type="button" onclick="dismissOwnerToast()"
                    class="text-sm font-bold opacity-70 hover:opacity-100 leading-none cursor-pointer">
                    &times;
                </button>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Semua Pop-up Modal Global --}}
    @include('owner.partials.modals')

    {{-- Helper Preview Gambar & Auto-Hide Toast --}}
    <script>
        function dismissOwnerToast() {
            const toast = document.getElementById('ownerToastAlert');
            if (!toast) return;
            toast.classList.add('opacity-0', '-translate-y-2', 'pointer-events-none');
            setTimeout(() => toast.remove(), 500);
        }

        document.addEventListener('DOMContentLoaded', function () {
            if (document.getElementById('ownerToastAlert')) {
                setTimeout(dismissOwnerToast, 3500);
            }
        });

        function previewUploadImage(input, imgId, placeholderId, labelId) {
            const img = document.getElementById(imgId);
            const placeholder = document.getElementById(placeholderId);
            const label = document.getElementById(labelId);

            if (input.files && input.files[0]) {
                label.innerText = input.files[0].name;
                const reader = new FileReader();
                reader.onload = function (e) {
                    img.src = e.target.result;
                    img.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

    @stack('scripts')
</body>
</html>