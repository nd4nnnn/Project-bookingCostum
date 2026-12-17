<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemantauan Progres Pesanan — InkVibe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        @keyframes fadeSlide {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-slide {
            animation: fadeSlide 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</head>
<body class="bg-[#0B0C0C] text-[#F5F7F6] min-h-screen flex flex-col lg:flex-row antialiased selection:bg-[#29B373] selection:text-[#0B0C0C]">

    {{-- Backdrop Gelap Mobile saat Menu Terbuka --}}
    <div id="mobileMenuBackdrop" onclick="closeMobileMenu()"
        class="fixed inset-0 bg-black/70 backdrop-blur-xs z-30 hidden lg:hidden transition-opacity"></div>

    {{-- Sidebar Kiri (Desktop Sticky + Mobile Hamburger Drawer) --}}
    <aside class="w-full lg:w-64 lg:sticky lg:top-0 lg:h-screen bg-[#0F1110] border-b lg:border-b-0 lg:border-r border-[#1E2220] flex flex-col justify-between shrink-0 z-40 sticky top-0">
        <div>
            {{-- Top Bar: Brand Logo + Tombol Hamburger Mobile --}}
            <div class="px-5 sm:px-6 h-16 lg:h-20 flex items-center justify-between">
                <a href="{{ route('landing') }}" class="flex items-center gap-2.5 group">
                    <div class="w-8 h-8 rounded-lg bg-[#29B373]/15 border border-[#29B373]/30 flex items-center justify-center text-[#29B373] font-extrabold text-xs">
                        IV
                    </div>
                    <span class="text-base sm:text-lg font-extrabold tracking-[0.2em] text-[#F5F7F6]">
                        INK<span class="text-[#29B373]">VIBE</span>
                    </span>
                </a>

                {{-- Info Singkat & Tombol Garis Tiga (Mobile Only) --}}
                <div class="flex items-center gap-3 lg:hidden">
                    <span class="text-xs text-[#8E9491] max-w-[110px] truncate">{{ auth()->user()->name }}</span>
                    <button type="button" id="hamburgerBtn" onclick="toggleMobileMenu()"
                        aria-label="Buka Menu Navigasi" aria-expanded="false"
                        class="w-10 h-10 rounded-xl bg-[#161918] hover:bg-[#1E2220] border border-[#262B29] flex items-center justify-center text-[#F5F7F6] transition cursor-pointer">
                        {{-- Ikon Garis Tiga --}}
                        <svg id="iconHamburger" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        {{-- Ikon Tutup (X) --}}
                        <svg id="iconCloseMenu" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Drawer Navigasi (Tersembunyi di Mobile sampai tombol garis tiga diklik, Selalu Tampil di Desktop) --}}
            <div id="mobileNavDrawer" class="hidden lg:flex flex-col justify-between bg-[#0F1110] border-t lg:border-t-0 border-[#1E2220] px-4 pt-3 pb-4 lg:py-2">
                <nav class="flex flex-col gap-2">
                    {{-- 1. Pesanan Saya --}}
                    <button type="button" id="navOrdersBtn" onclick="switchTab('orders'); closeMobileMenu();"
                        class="w-full flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-[#181B1A] border border-[#262B29] text-xs sm:text-sm font-semibold text-[#F5F7F6] transition cursor-pointer">
                        <span class="flex items-center gap-3">
                            <svg class="w-4 h-4 text-[#29B373]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                            Pesanan Saya
                        </span>
                        <span id="navOrdersDot" class="w-1.5 h-1.5 rounded-full bg-[#29B373]"></span>
                    </button>

                    {{-- 2. Buat Order Baru --}}
                    <a href="{{ route('landing') }}"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-xs sm:text-sm font-medium text-[#8E9491] hover:text-[#F5F7F6] hover:bg-[#151817] transition">
                        <span class="w-4 text-center text-base leading-none font-bold text-[#29B373]">+</span>
                        <span>Buat Order Baru</span>
                    </a>

                    {{-- 3. Profil --}}
                    <button type="button" id="navProfileBtn" onclick="switchTab('profile'); closeMobileMenu();"
                        class="w-full flex items-center justify-between gap-3 px-4 py-3 rounded-xl text-xs sm:text-sm font-medium text-[#8E9491] hover:text-[#F5F7F6] hover:bg-[#151817] transition cursor-pointer">
                        <span class="flex items-center gap-3">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Profil
                        </span>
                        <span id="navProfileDot" class="hidden w-1.5 h-1.5 rounded-full bg-[#29B373]"></span>
                    </button>

                    {{-- 4. Keluar (Versi Mobile di dalam Hamburger Menu) --}}
                    <div class="lg:hidden pt-2 mt-2 border-t border-[#1E2220]">
                        <button type="button" onclick="closeMobileMenu(); openLogoutModal();"
                            class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-xs font-semibold text-[#F2A6A6] hover:bg-[#C75D5D]/15 transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Keluar ({{ auth()->user()->name }})</span>
                        </button>
                    </div>
                </nav>
            </div>
        </div>

        {{-- Footer Sidebar Desktop: Keluar --}}
        <div class="hidden lg:block p-6 border-t border-[#1E2220]">
            <form id="customerLogoutForm" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="button" onclick="openLogoutModal()"
                    class="flex items-center gap-2.5 text-xs font-medium text-[#8E9491] hover:text-[#F2A6A6] transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Keluar ({{ auth()->user()->name }})</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Konten Utama --}}
    <main class="flex-1 px-4 sm:px-8 lg:px-10 py-6 sm:py-8 max-w-6xl w-full">

        @if (session('success'))
            <div id="customerToastAlert"
                class="mb-6 p-3.5 rounded-xl bg-[#29B373]/15 border border-[#29B373]/40 text-xs text-[#7CE5B2] flex items-center justify-between gap-3 transition-opacity duration-500 animate-fade-slide">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="font-bold opacity-75 hover:opacity-100 cursor-pointer">&times;</button>
            </div>
        @endif

        {{-- TAB 1: PESANAN SAYA --}}
        <div id="tabOrders" class="animate-fade-slide">
            {{-- Header & Breadcrumb --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-6">
                <div>
                    <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#F5F7F6]">Pemantauan Progres Pesanan</h1>
                    <p class="text-xs text-[#8E9491] mt-0.5">Pantau status verifikasi DP dan tahapan pengerjaan sablon Anda.</p>
                </div>
                <div class="text-xs text-[#8E9491]">
                    <a href="{{ route('landing') }}" class="hover:text-[#F5F7F6] transition">Beranda</a>
                    <span class="mx-1.5">&gt;</span>
                    <span class="text-[#F5F7F6] font-medium">Pesanan saya</span>
                </div>
            </div>

            @if ($orders->isNotEmpty())
                @php
                    $defaultShopStages = ['Antrean Produksi', 'Setting Film', 'Proses Sablon', 'Finishing & QC', 'Selesai'];

                    $totalOrders = $orders->count();
                    $inProductionCount = $orders->filter(function ($o) use ($defaultShopStages) {
                        $maxS = count($o->shop?->stages_list ?? $defaultShopStages);
                        return $o->dp_status === 'verified' && (int) $o->production_stage < $maxS;
                    })->count();

                    $completedCount = $orders->filter(function ($o) use ($defaultShopStages) {
                        $maxS = count($o->shop?->stages_list ?? $defaultShopStages);
                        return $o->dp_status === 'verified' && (int) $o->production_stage >= $maxS;
                    })->count();
                @endphp

                {{-- Strip Ringkasan Aktivitas Pesanan --}}
                <div class="grid grid-cols-3 gap-3 sm:gap-4 mb-6">
                    <div class="bg-[#131514] border border-[#222625] rounded-2xl p-3.5 sm:p-4">
                        <span class="block text-[10px] sm:text-xs text-[#8E9491]">Total Pesanan</span>
                        <span class="block text-lg sm:text-2xl font-extrabold text-[#F5F7F6] mt-1 tabular-nums">{{ $totalOrders }}</span>
                    </div>
                    <div class="bg-[#131514] border border-[#222625] rounded-2xl p-3.5 sm:p-4">
                        <span class="block text-[10px] sm:text-xs text-[#8E9491]">Sedang Produksi</span>
                        <span class="block text-lg sm:text-2xl font-extrabold text-sky-300 mt-1 tabular-nums">{{ $inProductionCount }}</span>
                    </div>
                    <div class="bg-[#131514] border border-[#222625] rounded-2xl p-3.5 sm:p-4">
                        <span class="block text-[10px] sm:text-xs text-[#8E9491]">Produksi Selesai</span>
                        <span class="block text-lg sm:text-2xl font-extrabold text-[#29B373] mt-1 tabular-nums">{{ $completedCount }}</span>
                    </div>
                </div>

                {{-- Kartu Sorotan Pesanan Aktif --}}
                @foreach ($orders as $idx => $order)
                    @php
                        $sisaPelunasan = max(0, $order->total_price - $order->dp_amount);
                        $formattedDate = \Carbon\Carbon::parse($order->production_date)->translatedFormat('d M Y');
                        $createdStamp = $order->created_at->translatedFormat('d M H:i');

                        // Tahapan dinamis mengikuti pengaturan masing-masing studio mitra
                        $shopStages = $order->shop?->stages_list ?? $defaultShopStages;
                        $maxProdStage = count($shopStages);

                        $stages = [1 => 'Menunggu Konfirmasi DP'];
                        foreach ($shopStages as $sIdx => $sLabel) {
                            $stages[$sIdx + 2] = $sLabel;
                        }
                        $totalSteps = count($stages);

                        $activeStep = $order->dp_status === 'verified'
                            ? min($totalSteps, max(2, (int) $order->production_stage + 1))
                            : 1;

                        $isOrderCompleted = $order->dp_status === 'verified' && (int) $order->production_stage >= $maxProdStage;
                        $currentStageLabel = $shopStages[min(max(1, (int) $order->production_stage), $maxProdStage) - 1] ?? 'Produksi';

                        $thumbUrl = null;
                        if ($order->design_notes && preg_match('/File Desain:\s*(https?:\/\/\S+\.(?:png|jpg|jpeg))/i', $order->design_notes, $m)) {
                            $thumbUrl = $m[1];
                        } elseif ($order->shop?->portfolios?->first()?->image) {
                            $thumbUrl = asset('storage/' . $order->shop->portfolios->first()->image);
                        }
                    @endphp

                    <div id="order-detail-{{ $order->id }}" class="order-detail-panel {{ $idx === 0 ? '' : 'hidden' }} space-y-4 sm:space-y-5 mb-9 animate-fade-slide">

                        {{-- Card Info Invoice --}}
                        <div class="bg-[#131514] border border-[#222625] rounded-2xl p-5 sm:p-7 flex flex-col sm:flex-row sm:items-center justify-between gap-5">
                            <div class="space-y-3">
                                <div class="flex items-center gap-2.5 flex-wrap">
                                    <h2 class="text-lg sm:text-2xl font-extrabold tracking-tight text-[#F5F7F6]">
                                        Invoice: {{ $order->invoice_number }}
                                    </h2>

                                    @if ($isOrderCompleted)
                                        <span class="px-3 py-1 rounded-full bg-[#29B373]/15 border border-[#29B373]/40 text-[#29B373] text-xs font-bold">
                                            {{ $shopStages[$maxProdStage - 1] ?? 'Produksi Selesai' }}
                                        </span>
                                    @elseif ($order->dp_status === 'verified')
                                        <span class="px-3 py-1 rounded-full bg-sky-500/15 border border-sky-500/40 text-sky-300 text-xs font-bold">
                                            {{ $currentStageLabel }}
                                        </span>
                                    @elseif ($order->dp_status === 'rejected')
                                        <span class="px-3 py-1 rounded-full bg-[#C75D5D]/15 border border-[#C75D5D]/40 text-[#F2A6A6] text-xs font-bold">
                                            DP Ditolak
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full bg-amber-400/15 border border-amber-400/40 text-amber-300 text-xs font-bold">
                                            Menunggu DP
                                        </span>
                                    @endif

                                    <span class="px-2.5 py-1 rounded-lg bg-[#1A1E1C] border border-[#262B29] text-[11px] text-[#B5BCB9] font-semibold">
                                        {{ $order->shop->name ?? 'Studio Mitra' }}
                                    </span>
                                </div>

                                <div class="flex flex-col sm:flex-row sm:flex-wrap gap-x-8 gap-y-1.5 text-xs sm:text-sm text-[#8E9491]">
                                    <span>Tanggal Booking: <strong class="text-[#F5F7F6]">{{ $formattedDate }}</strong></span>
                                    <span>Spesifikasi: <strong class="text-[#F5F7F6]">{{ $order->quantity }} Pcs ({{ $order->material->name ?? '-' }} • {{ $order->printType->name ?? '-' }})</strong></span>
                                </div>

                                <div class="flex flex-wrap items-center gap-4 pt-1">
                                    <span class="text-xs sm:text-sm text-[#8E9491]">
                                        Sisa Pelunasan: <strong class="text-[#F5F7F6] tabular-nums">Rp {{ number_format($sisaPelunasan, 0, ',', '.') }}</strong>
                                    </span>

                                    <a href="{{ route('orders.confirmation', $order->invoice_number) }}"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#29B373]/10 hover:bg-[#29B373]/20 border border-[#29B373]/30 text-xs text-[#29B373] font-semibold transition">
                                        Lihat Invoice &amp; Konfirmasi WA &rarr;
                                    </a>
                                </div>
                            </div>

                            {{-- Thumbnail Desain / Studio --}}
                            <div class="w-full sm:w-28 h-28 rounded-2xl bg-[#0D0E0E] border border-[#262B29] overflow-hidden shrink-0 flex items-center justify-center">
                                @if ($thumbUrl)
                                    <img src="{{ $thumbUrl }}" alt="Preview Desain" class="w-full h-full object-cover">
                                @else
                                    <div class="text-center px-3">
                                        <span class="block text-xs font-extrabold tracking-widest text-[#29B373]">{{ strtoupper(substr($order->shop->name ?? 'IV', 0, 8)) }}</span>
                                        <span class="block text-[11px] text-[#6E7572] mt-1">{{ $order->quantity }} pcs</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Card Stepper Dinamis (Vertikal di Mobile, Horizontal di Desktop) --}}
                        <div class="bg-[#131514] border border-[#222625] rounded-2xl p-5 sm:p-8 overflow-x-auto">
                            {{-- Tampilan Mobile: Vertical Timeline --}}
                            <div class="md:hidden space-y-4">
                                @foreach ($stages as $step => $label)
                                    @php
                                        $isCurrent = $activeStep === $step;
                                        $isPassed = $activeStep > $step;
                                    @endphp

                                    <div class="flex items-start gap-3.5 relative">
                                        @if ($step < $totalSteps)
                                            <div class="absolute left-3.5 top-7 bottom-[-16px] w-[2px] {{ $isPassed ? 'bg-[#29B373]' : 'bg-[#242927]' }}"></div>
                                        @endif

                                        @if ($isCurrent)
                                            <div class="w-7 h-7 rounded-full bg-[#F5F7F6] text-[#0B0C0C] font-extrabold text-xs flex items-center justify-center shrink-0 shadow-[0_0_12px_rgba(245,247,246,0.45)] z-10">
                                                {{ $step }}
                                            </div>
                                        @elseif ($isPassed)
                                            <div class="w-7 h-7 rounded-full bg-[#29B373] text-[#0B0C0C] font-extrabold text-xs flex items-center justify-center shrink-0 z-10">
                                                &#10003;
                                            </div>
                                        @else
                                            <div class="w-7 h-7 rounded-full bg-[#222625] text-[#7C8380] font-bold text-xs flex items-center justify-center shrink-0 z-10">
                                                {{ $step }}
                                            </div>
                                        @endif

                                        <div class="pt-0.5">
                                            <p class="text-xs {{ ($isCurrent || $isPassed) ? 'text-[#F5F7F6] font-bold' : 'text-[#6E7572] font-medium' }}">
                                                {{ $label }}
                                            </p>
                                            @if ($step === 1)
                                                <span class="block text-[10px] text-[#6E7572] mt-0.5">{{ $createdStamp }}</span>
                                            @elseif ($isCurrent)
                                                <span class="block text-[10px] text-[#29B373] font-semibold mt-0.5">Tahap saat ini</span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Tampilan Desktop: Horizontal Stepper --}}
                            <div class="hidden md:flex items-start justify-between relative min-w-[640px]">
                                @foreach ($stages as $step => $label)
                                    @php
                                        $isCurrent = $activeStep === $step;
                                        $isPassed = $activeStep > $step;
                                    @endphp

                                    <div class="flex-1 flex flex-col items-center text-center relative z-10 px-1">
                                        @if ($step < $totalSteps)
                                            <div class="absolute top-4 left-1/2 w-full h-[2px] -z-10 {{ $isPassed ? 'bg-[#29B373]' : 'bg-[#242927]' }}"></div>
                                        @endif

                                        @if ($isCurrent)
                                            <div class="w-8 h-8 rounded-full bg-[#F5F7F6] text-[#0B0C0C] font-extrabold text-xs flex items-center justify-center shadow-[0_0_16px_rgba(245,247,246,0.45)]">
                                                {{ $step }}
                                            </div>
                                        @elseif ($isPassed)
                                            <div class="w-8 h-8 rounded-full bg-[#29B373] text-[#0B0C0C] font-extrabold text-xs flex items-center justify-center">
                                                &#10003;
                                            </div>
                                        @else
                                            <div class="w-8 h-8 rounded-full bg-[#222625] text-[#7C8380] font-bold text-xs flex items-center justify-center">
                                                {{ $step }}
                                            </div>
                                        @endif

                                        <span class="mt-3 text-xs leading-snug max-w-[115px] {{ ($isCurrent || $isPassed) ? 'text-[#F5F7F6] font-bold' : 'text-[#6E7572] font-medium' }}">
                                            {{ $label }}
                                        </span>

                                        @if ($step === 1)
                                            <span class="mt-1 text-[10px] text-[#6E7572]">{{ $createdStamp }}</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>

                    </div>
                @endforeach

                {{-- Daftar / Tabel Riwayat Pesanan Saya --}}
                <div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 mb-4">
                        <h2 class="text-base sm:text-lg font-bold">Riwayat Pesanan Saya</h2>
                        <span class="text-[11px] text-[#8E9491]">Ketuk pesanan untuk melihat detail progres di atas</span>
                    </div>

                    {{-- Tampilan Kartu Mobile (< md) --}}
                    <div class="md:hidden space-y-3">
                        @foreach ($orders as $idx => $order)
                            @php
                                $rowShopStages = $order->shop?->stages_list ?? $defaultShopStages;
                                $rowMaxStage = count($rowShopStages);
                                $rowDone = $order->dp_status === 'verified' && (int) $order->production_stage >= $rowMaxStage;
                                $rowStageText = $rowShopStages[min(max(1, (int) $order->production_stage), $rowMaxStage) - 1] ?? 'Produksi';
                            @endphp
                            <div onclick="selectOrder({{ $order->id }}, this, true)"
                                class="order-card-mobile rounded-2xl bg-[#131514] border {{ $idx === 0 ? 'border-[#29B373]/60 bg-[#171B19]' : 'border-[#222625]' }} p-4 space-y-3 transition cursor-pointer">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-sm font-extrabold text-[#F5F7F6]">{{ $order->invoice_number }}</span>
                                    @if ($rowDone)
                                        <span class="px-2.5 py-0.5 rounded-full bg-[#29B373]/15 border border-[#29B373]/40 text-[#29B373] text-[11px] font-bold">{{ $rowStageText }}</span>
                                    @elseif ($order->dp_status === 'verified')
                                        <span class="px-2.5 py-0.5 rounded-full bg-sky-500/15 border border-sky-500/40 text-sky-300 text-[11px] font-bold">{{ $rowStageText }}</span>
                                    @elseif ($order->dp_status === 'rejected')
                                        <span class="px-2.5 py-0.5 rounded-full bg-[#C75D5D]/15 border border-[#C75D5D]/40 text-[#F2A6A6] text-[11px] font-bold">DP Ditolak</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full bg-amber-400/15 border border-amber-400/40 text-amber-300 text-[11px] font-bold">Menunggu DP</span>
                                    @endif
                                </div>

                                <div class="text-xs text-[#8E9491] space-y-1">
                                    <p class="text-[#C8CECB] font-semibold">{{ $order->shop->name ?? '-' }}</p>
                                    <p>{{ \Carbon\Carbon::parse($order->production_date)->translatedFormat('d M Y') }} • {{ $order->printType->name ?? '-' }} ({{ $order->quantity }} pcs)</p>
                                </div>

                                <div class="pt-2 border-t border-[#1E2220] flex items-center justify-between text-xs">
                                    <span class="text-[#8E9491]">Total Biaya</span>
                                    <span class="font-bold text-[#F5F7F6] tabular-nums">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Tampilan Tabel Desktop (md ke atas) --}}
                    <div class="hidden md:block bg-[#131514] border border-[#222625] rounded-2xl overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-[#222625] text-xs text-[#8E9491]">
                                    <th class="py-4 px-6 font-medium">Invoice</th>
                                    <th class="py-4 px-4 font-medium">Studio</th>
                                    <th class="py-4 px-4 font-medium">Tanggal</th>
                                    <th class="py-4 px-4 font-medium">Tipe Sablon</th>
                                    <th class="py-4 px-4 font-medium">Jumlah</th>
                                    <th class="py-4 px-4 font-medium">Total Biaya</th>
                                    <th class="py-4 px-6 font-medium text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#1E2220] text-xs sm:text-sm">
                                @foreach ($orders as $idx => $order)
                                    @php
                                        $rowShopStages = $order->shop?->stages_list ?? $defaultShopStages;
                                        $rowMaxStage = count($rowShopStages);
                                        $rowDone = $order->dp_status === 'verified' && (int) $order->production_stage >= $rowMaxStage;
                                        $rowStageText = $rowShopStages[min(max(1, (int) $order->production_stage), $rowMaxStage) - 1] ?? 'Produksi';
                                    @endphp
                                    <tr onclick="selectOrder({{ $order->id }}, this, false)"
                                        class="order-row transition cursor-pointer {{ $idx === 0 ? 'bg-[#181C1A]' : 'hover:bg-[#161918]' }}">
                                        <td class="py-4 px-6 font-bold text-[#F5F7F6]">{{ $order->invoice_number }}</td>
                                        <td class="py-4 px-4 text-[#C8CECB]">{{ $order->shop->name ?? '-' }}</td>
                                        <td class="py-4 px-4 text-[#C8CECB]">{{ \Carbon\Carbon::parse($order->production_date)->translatedFormat('d M Y') }}</td>
                                        <td class="py-4 px-4 text-[#C8CECB]">{{ $order->printType->name ?? '-' }}</td>
                                        <td class="py-4 px-4 text-[#C8CECB] tabular-nums">{{ $order->quantity }}</td>
                                        <td class="py-4 px-4 font-semibold text-[#F5F7F6] tabular-nums">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                        <td class="py-4 px-6 text-right">
                                            @if ($rowDone)
                                                <span class="inline-block px-3 py-1 rounded-full bg-[#29B373]/15 border border-[#29B373]/40 text-[#29B373] text-xs font-bold">
                                                    {{ $rowStageText }}
                                                </span>
                                            @elseif ($order->dp_status === 'verified')
                                                <span class="inline-block px-3 py-1 rounded-full bg-sky-500/15 border border-sky-500/40 text-sky-300 text-xs font-bold">
                                                    {{ $rowStageText }}
                                                </span>
                                            @elseif ($order->dp_status === 'rejected')
                                                <span class="inline-block px-3 py-1 rounded-full bg-[#C75D5D]/15 border border-[#C75D5D]/40 text-[#F2A6A6] text-xs font-bold">
                                                    DP Ditolak
                                                </span>
                                            @else
                                                <span class="inline-block px-3 py-1 rounded-full bg-amber-400/15 border border-amber-400/40 text-amber-300 text-xs font-bold">
                                                    Menunggu DP
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="bg-[#131514] border border-[#222625] rounded-2xl p-10 sm:p-12 text-center">
                    <p class="text-base font-bold">Belum ada pesanan sablon</p>
                    <p class="text-xs text-[#8E9491] mt-1 mb-5">Pilih studio mitra dan mulai booking jadwal produksi pertama Anda.</p>
                    <a href="{{ route('landing') }}"
                        class="inline-block px-5 py-2.5 rounded-xl bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] text-xs font-bold transition">
                        + Buat Order Baru
                    </a>
                </div>
            @endif
        </div>

        {{-- TAB 2: PROFIL PELANGGAN --}}
        <div id="tabProfile" class="hidden max-w-xl animate-fade-slide">
            <div class="mb-6">
                <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight">Profil Pelanggan</h1>
                <p class="text-xs text-[#8E9491] mt-1">Data nama &amp; WhatsApp ini digunakan otomatis saat Anda membuat pesanan baru.</p>
            </div>

            <form id="profileForm" method="POST" action="{{ route('customer.profile.update') }}"
                class="bg-[#131514] border border-[#222625] rounded-2xl p-5 sm:p-6 space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block text-xs font-semibold text-[#C8CECB] mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required
                        class="w-full px-4 py-3 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-sm text-[#F5F7F6] focus:border-[#29B373] focus:outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#C8CECB] mb-1.5">Email Akun</label>
                    <input type="email" value="{{ auth()->user()->email }}" disabled
                        class="w-full px-4 py-3 rounded-xl bg-[#0D0E0E]/60 border border-[#1E2220] text-sm text-[#6E7572] cursor-not-allowed">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-semibold text-[#C8CECB]">Nomor WhatsApp</label>
                        <span class="text-[10px] text-[#6E7572]">Angka saja</span>
                    </div>
                    <input type="tel" id="profilePhone" name="phone" value="{{ old('phone', auth()->user()->phone) }}"
                        inputmode="numeric" maxlength="15" required
                        class="w-full px-4 py-3 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-sm text-[#F5F7F6] focus:border-[#29B373] focus:outline-none transition tabular-nums">
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full sm:w-auto px-6 py-3 rounded-xl bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] text-xs font-extrabold transition cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

    </main>

    {{-- MODAL POP-UP KONFIRMASI KELUAR --}}
    <div id="logoutConfirmModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 backdrop-blur-sm px-4">
        <div class="w-full max-w-sm bg-[#141716] border border-[#2A2F2D] rounded-2xl p-6 shadow-2xl space-y-5 animate-fade-slide">
            <div class="flex items-start justify-between gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#C75D5D]/15 border border-[#C75D5D]/30 flex items-center justify-center text-[#F2A6A6]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </div>
                <button type="button" onclick="closeLogoutModal()"
                    class="w-8 h-8 rounded-lg hover:bg-[#1F2422] text-[#8E9491] hover:text-[#F5F7F6] flex items-center justify-center text-lg transition cursor-pointer">
                    &times;
                </button>
            </div>

            <div>
                <h3 class="text-lg font-extrabold text-[#F5F7F6]">Yakin ingin keluar?</h3>
                <p class="text-xs text-[#9AA19E] mt-1 leading-relaxed">
                    Anda akan keluar dari sesi akun <strong class="text-[#F5F7F6]">{{ auth()->user()->name }}</strong> dan perlu login kembali untuk memantau pesanan.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-1">
                <button type="button" onclick="closeLogoutModal()"
                    class="py-3 px-4 rounded-xl bg-[#1A1E1C] hover:bg-[#242927] border border-[#2C3230] text-[#C8CECB] text-xs font-bold transition cursor-pointer">
                    Batal
                </button>
                <button type="button" onclick="document.getElementById('customerLogoutForm').submit()"
                    class="py-3 px-4 rounded-xl bg-[#C75D5D] hover:bg-[#B54E4E] text-[#F5F7F6] text-xs font-extrabold transition cursor-pointer">
                    Ya, Keluar
                </button>
            </div>
        </div>
    </div>

    <script>
        // --- AUTO-HIDE ALERT ---
        document.addEventListener('DOMContentLoaded', function () {
            const toast = document.getElementById('customerToastAlert');
            if (toast) {
                setTimeout(() => {
                    toast.classList.add('opacity-0');
                    setTimeout(() => toast.remove(), 500);
                }, 3500);
            }
        });

        // --- HAMBURGER MENU MOBILE ---
        function toggleMobileMenu() {
            const drawer = document.getElementById('mobileNavDrawer');
            const isHidden = drawer.classList.contains('hidden');
            if (isHidden) {
                openMobileMenu();
            } else {
                closeMobileMenu();
            }
        }

        function openMobileMenu() {
            const drawer = document.getElementById('mobileNavDrawer');
            const backdrop = document.getElementById('mobileMenuBackdrop');
            const iconOpen = document.getElementById('iconHamburger');
            const iconClose = document.getElementById('iconCloseMenu');
            const btn = document.getElementById('hamburgerBtn');

            drawer.classList.remove('hidden');
            drawer.classList.add('animate-fade-slide');
            backdrop.classList.remove('hidden');
            iconOpen.classList.add('hidden');
            iconClose.classList.remove('hidden');
            btn.setAttribute('aria-expanded', 'true');
        }

        function closeMobileMenu() {
            const drawer = document.getElementById('mobileNavDrawer');
            const backdrop = document.getElementById('mobileMenuBackdrop');
            const iconOpen = document.getElementById('iconHamburger');
            const iconClose = document.getElementById('iconCloseMenu');
            const btn = document.getElementById('hamburgerBtn');

            drawer.classList.add('hidden');
            backdrop.classList.add('hidden');
            iconOpen.classList.remove('hidden');
            iconClose.classList.add('hidden');
            btn.setAttribute('aria-expanded', 'false');
        }

        // --- MODAL LOGOUT ---
        function openLogoutModal() {
            const modal = document.getElementById('logoutConfirmModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeLogoutModal() {
            const modal = document.getElementById('logoutConfirmModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('logoutConfirmModal').addEventListener('click', function (e) {
            if (e.target === this) closeLogoutModal();
        });

        // --- PILIH PESANAN AKTIF ---
        function selectOrder(orderId, el, isMobileCard) {
            document.querySelectorAll('.order-detail-panel').forEach(panel => panel.classList.add('hidden'));
            const target = document.getElementById('order-detail-' + orderId);
            if (target) {
                target.classList.remove('hidden');
                target.classList.remove('animate-fade-slide');
                void target.offsetWidth;
                target.classList.add('animate-fade-slide');
            }

            if (isMobileCard) {
                document.querySelectorAll('.order-card-mobile').forEach(c => {
                    c.classList.remove('border-[#29B373]/60', 'bg-[#171B19]');
                    c.classList.add('border-[#222625]');
                });
                el.classList.remove('border-[#222625]');
                el.classList.add('border-[#29B373]/60', 'bg-[#171B19]');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                document.querySelectorAll('.order-row').forEach(r => {
                    r.classList.remove('bg-[#181C1A]');
                    r.classList.add('hover:bg-[#161918]');
                });
                el.classList.add('bg-[#181C1A]');
                el.classList.remove('hover:bg-[#161918]');
            }
        }

        // --- PINDAH TAB PESANAN / PROFIL ---
        function switchTab(tab) {
            const tabOrders = document.getElementById('tabOrders');
            const tabProfile = document.getElementById('tabProfile');
            const btnOrders = document.getElementById('navOrdersBtn');
            const btnProfile = document.getElementById('navProfileBtn');
            const dotOrders = document.getElementById('navOrdersDot');
            const dotProfile = document.getElementById('navProfileDot');

            const activeClass = 'w-full flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-[#181B1A] border border-[#262B29] text-xs sm:text-sm font-semibold text-[#F5F7F6] transition cursor-pointer';
            const inactiveClass = 'w-full flex items-center justify-between gap-3 px-4 py-3 rounded-xl text-xs sm:text-sm font-medium text-[#8E9491] hover:text-[#F5F7F6] hover:bg-[#151817] transition cursor-pointer';

            if (tab === 'orders') {
                tabOrders.classList.remove('hidden');
                tabProfile.classList.add('hidden');
                btnOrders.className = activeClass;
                btnProfile.className = inactiveClass;
                dotOrders.classList.remove('hidden');
                dotProfile.classList.add('hidden');
            } else {
                tabOrders.classList.add('hidden');
                tabProfile.classList.remove('hidden');
                btnProfile.className = activeClass;
                btnOrders.className = inactiveClass;
                dotProfile.classList.remove('hidden');
                dotOrders.classList.add('hidden');
            }
        }

        // Filter angka saja untuk No. WA di Tab Profil
        const profilePhone = document.getElementById('profilePhone');
        if (profilePhone) {
            profilePhone.addEventListener('input', function () {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        }
    </script>
</body>
</html>