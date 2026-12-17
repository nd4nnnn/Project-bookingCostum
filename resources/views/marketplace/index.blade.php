<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INKVIBE — Marketplace Studio Sablon & Konveksi Custom</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-grid-ink {
            background-size: 36px 36px;
            background-image: 
                linear-gradient(to right, rgba(255, 255, 255, 0.025) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.025) 1px, transparent 1px);
        }
    </style>
</head>
<body class="bg-[#0B0C0C] text-[#F5F7F6] min-h-screen flex flex-col antialiased selection:bg-[#29B373] selection:text-[#0B0C0C]">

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

    {{-- Hero Section (2 Kolom di Desktop, Stacked di Mobile) --}}
    <section class="relative border-b border-[#1D201F] bg-[#0D0E0E] bg-grid-ink overflow-hidden">
        {{-- Ambient Emerald Glow --}}
        <div class="pointer-events-none absolute -top-28 right-0 w-[460px] h-[460px] rounded-full bg-[#29B373]/10 blur-[120px]"></div>
        <div class="pointer-events-none absolute -bottom-32 -left-20 w-[360px] h-[360px] rounded-full bg-[#29B373]/5 blur-[100px]"></div>

        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 py-12 sm:py-16 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8 items-center">
                
                {{-- Kolom Kiri: Headline, Search & Quick Filter --}}
                <div class="lg:col-span-7">
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-[#F5F7F6] leading-[1.15]">
                        Booking Jadwal Sablon Custom <span class="text-[#29B373]">Tanpa Antre</span> &amp; Transparan.
                    </h1>
                    <p class="text-xs sm:text-base text-[#8E9491] max-w-2xl mt-4 leading-relaxed">
                        Bandingkan studio terkurasi di kotamu, hitung estimasi bahan &amp; tinta secara langsung, atau pilih produk kaos sablon siap order dari mitra studio.
                    </p>

                    {{-- Form Pencarian Studio & Produk --}}
                    <div class="mt-7">
                        <form method="GET" action="{{ route('landing') }}" class="flex flex-col sm:flex-row gap-2.5 p-1.5 rounded-2xl bg-[#131514] border border-[#262B29] focus-within:border-[#29B373]/70 transition">
                            <div class="relative flex-1 flex items-center">
                                <svg class="w-4 h-4 text-[#6E7572] ml-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                                </svg>
                                <input type="text" name="search" value="{{ request('search') }}"
                                    placeholder="Cari studio, produk kaos, kota, atau tinta (mis: Bandung, Plastisol)..."
                                    class="w-full px-3 py-3 bg-transparent text-xs sm:text-sm text-[#F5F7F6] placeholder-[#6E7572] focus:outline-none">
                            </div>
                            <button type="submit"
                                class="px-6 py-3 rounded-xl bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] font-bold text-xs sm:text-sm transition cursor-pointer shrink-0">
                                Cari Sekarang
                            </button>
                        </form>

                        {{-- Filter Cepat --}}
                        <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 mt-3.5">
                            <span class="text-[11px] text-[#6E7572] mr-1">Pencarian cepat:</span>
                            @foreach (['Bandung', 'Jakarta', 'Surabaya', 'Plastisol', 'DTF'] as $quick)
                                <a href="{{ route('landing', ['search' => $quick]) }}"
                                    class="px-2.5 py-1 rounded-lg bg-[#131514] hover:bg-[#191C1B] border {{ request('search') === $quick ? 'border-[#29B373] text-[#29B373]' : 'border-[#222625] text-[#A3AAA7] hover:border-[#29B373]/40 hover:text-[#F5F7F6]' }} text-[11px] font-medium transition">
                                    {{ $quick }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    {{-- Mini Metrik Kepercayaan --}}
                    <div class="grid grid-cols-3 gap-4 mt-8 pt-6 border-t border-[#1D201F]">
                        <div>
                            <p class="text-lg sm:text-xl font-extrabold text-[#F5F7F6] tabular-nums">{{ $shops->count() }}+</p>
                            <p class="text-[11px] text-[#7C8380] mt-0.5">Studio Terkurasi</p>
                        </div>
                        <div>
                            <p class="text-lg sm:text-xl font-extrabold text-[#29B373] tabular-nums">DP 50%</p>
                            <p class="text-[11px] text-[#7C8380] mt-0.5">Kunci Slot Instan</p>
                        </div>
                        <div>
                            <p class="text-lg sm:text-xl font-extrabold text-[#F5F7F6] tabular-nums">6 Tahap</p>
                            <p class="text-[11px] text-[#7C8380] mt-0.5">Live Tracking Order</p>
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan: Preview Live Kuota & Tracking Card --}}
                <div class="lg:col-span-5">
                    <div class="rounded-2xl bg-[#131514] border border-[#222625] p-5 sm:p-6 shadow-2xl">
                        <div class="flex items-center justify-between pb-4 border-b border-[#1D201F]">
                            <div class="flex items-center gap-2.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#29B373]"></span>
                                <span class="text-xs font-bold tracking-wide text-[#F5F7F6]">SIMULASI SLOT &amp; TRACKING</span>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-md bg-[#29B373]/15 border border-[#29B373]/30 text-[10px] font-bold text-[#29B373]">
                                REAL-TIME
                            </span>
                        </div>

                        {{-- Contoh Status Kuota Harian --}}
                        <div class="mt-4 p-3.5 rounded-xl bg-[#0D0E0E] border border-[#222625]">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-[#8E9491]">Kapasitas Produksi Hari Ini</span>
                                <span class="font-bold text-[#29B373] tabular-nums">Tersedia 85 Pcs</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-[#1A1E1C] mt-2.5 overflow-hidden">
                                <div class="h-full bg-[#29B373] rounded-full w-[65%]"></div>
                            </div>
                            <div class="flex items-center justify-between text-[11px] text-[#6E7572] mt-2">
                                <span>Combed 24s + Plastisol</span>
                                <span>Estimasi 4–6 Hari Kerja</span>
                            </div>
                        </div>

                        {{-- Mini Stepper 6 Tahap Produksi --}}
                        <div class="mt-4 space-y-2.5">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7C8380]">Alur Status Pesanan Pelanggan</p>
                            <div class="grid grid-cols-2 gap-2 text-[11px]">
                                <div class="flex items-center gap-2 px-3 py-2 rounded-lg bg-[#0D0E0E] border border-[#29B373]/40 text-[#F5F7F6]">
                                    <span class="w-4 h-4 rounded-full bg-[#29B373] text-[#0B0C0C] font-extrabold flex items-center justify-center text-[9px]">✓</span>
                                    <span class="truncate font-medium">1. Verifikasi DP 50%</span>
                                </div>
                                <div class="flex items-center gap-2 px-3 py-2 rounded-lg bg-[#0D0E0E] border border-[#29B373]/40 text-[#F5F7F6]">
                                    <span class="w-4 h-4 rounded-full bg-[#29B373] text-[#0B0C0C] font-extrabold flex items-center justify-center text-[9px]">✓</span>
                                    <span class="truncate font-medium">2. Antrean Kuota</span>
                                </div>
                                <div class="flex items-center gap-2 px-3 py-2 rounded-lg bg-[#0D0E0E] border border-[#29B373] text-[#29B373]">
                                    <span class="w-4 h-4 rounded-full bg-[#29B373]/20 border border-[#29B373] font-extrabold flex items-center justify-center text-[9px]">3</span>
                                    <span class="truncate font-bold">3. Proses Sablon</span>
                                </div>
                                <div class="flex items-center gap-2 px-3 py-2 rounded-lg bg-[#0D0E0E] border border-[#1D201F] text-[#7C8380]">
                                    <span class="w-4 h-4 rounded-full bg-[#1A1E1C] font-bold flex items-center justify-center text-[9px]">4</span>
                                    <span class="truncate">4. Finishing &amp; QC</span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-3.5 border-t border-[#1D201F] flex items-center justify-between text-[11px]">
                            <span class="text-[#8E9491]">Tanpa takut jadwal bentrok</span>
                            <a href="#katalog-studio" class="font-bold text-[#29B373] hover:underline">Pilih Studio &darr;</a>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Strip Kartu Alur 1-2-3 --}}
            <div id="cara-kerja" class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5 mt-12 pt-10 border-t border-[#1D201F]">
                <div class="p-5 rounded-2xl bg-[#131514] border border-[#222625] hover:border-[#29B373]/40 transition">
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2.5 py-1 rounded-md bg-[#29B373]/15 text-[#29B373] text-xs font-extrabold tabular-nums">LANGKAH 01</span>
                        <svg class="w-4 h-4 text-[#29B373]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-[#F5F7F6]">Pilih Spek &amp; Tanggal Kuota</h3>
                    <p class="text-xs text-[#8E9491] mt-1.5 leading-relaxed">Atur bahan kaos, tinta, dan jumlah pcs pada tanggal yang slot produksinya masih tersedia.</p>
                </div>

                <div class="p-5 rounded-2xl bg-[#131514] border border-[#222625] hover:border-[#29B373]/40 transition">
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2.5 py-1 rounded-md bg-[#29B373]/15 text-[#29B373] text-xs font-extrabold tabular-nums">LANGKAH 02</span>
                        <svg class="w-4 h-4 text-[#29B373]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-[#F5F7F6]">Kunci Jadwal dengan DP 50%</h3>
                    <p class="text-xs text-[#8E9491] mt-1.5 leading-relaxed">Konfirmasi invoice langsung ke admin studio. Slot produksi otomatis terkunci tanpa bentrok.</p>
                </div>

                <div class="p-5 rounded-2xl bg-[#131514] border border-[#222625] hover:border-[#29B373]/40 transition">
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2.5 py-1 rounded-md bg-[#29B373]/15 text-[#29B373] text-xs font-extrabold tabular-nums">LANGKAH 03</span>
                        <svg class="w-4 h-4 text-[#29B373]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-[#F5F7F6]">Pantau Tahapan Produksi</h3>
                    <p class="text-xs text-[#8E9491] mt-1.5 leading-relaxed">Status update real-time dari Antrean, Setting Film, Sablon, QC, hingga Selesai.</p>
                </div>
            </div>
        </div>
    </section>

    @php
        $todayStr = now()->toDateString();
        $minBestSellerPcs = 100;

        $shopSoldMap = $shopSoldMap ?? [];
        $productSoldMap = $productSoldMap ?? [];

        $sortedShops = $shops;
        $sortedProducts = $products;

        $bestSellerShopsCount = $sortedShops->filter(fn($s) => ($shopSoldMap[$s->id] ?? 0) >= $minBestSellerPcs)->count();
        $bestSellerProductsCount = $sortedProducts->filter(fn($p) => ($productSoldMap[$p->id] ?? 0) >= $minBestSellerPcs)->count();
    @endphp

    {{-- Grid Etalase Mitra Studio & Produk Jadi --}}
    <main id="katalog-studio" class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-12 sm:py-16">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-7">
            <div>
                <div class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-[#29B373] mb-1">
                    <span>ETALASE WORKSHOP &amp; PRODUK</span>
                </div>
                <h2 id="marketplaceHeading" class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#F5F7F6]">Mitra Studio Siap Produksi</h2>
                <p id="marketplaceSubheading" class="text-xs text-[#8E9491] mt-1">
                    Diurutkan otomatis berdasarkan <span class="text-[#29B373] font-semibold">Partner &amp; Total Pcs Terjual</span> ({{ $shops->count() }} studio)
                    @if (request('search'))
                        untuk kata kunci <span class="text-[#29B373] font-semibold">"{{ request('search') }}"</span>
                    @endif
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 self-start md:self-auto">
                {{-- Filter Performa Penjualan (Semua vs 100+ Pcs) --}}
                <div class="inline-flex items-center p-1 rounded-xl bg-[#131514] border border-[#222625]">
                    <button type="button" id="btnFilterAllPcs" onclick="setPcsFilter('all')"
                        class="px-3 py-2 rounded-lg bg-[#F5F7F6] text-[#0B0C0C] text-[11px] font-extrabold transition cursor-pointer">
                        Semua
                    </button>
                    <button type="button" id="btnFilter100Pcs" onclick="setPcsFilter('100plus')"
                        class="px-3 py-2 rounded-lg text-[#8E9491] hover:text-[#F5F7F6] text-[11px] font-bold transition cursor-pointer flex items-center gap-1">
                        <span>&#128293; Terlaris 100+ Pcs</span>
                        <span id="bestSellerBadgeCount" class="px-1.5 py-0.5 rounded bg-[#29B373]/20 text-[#29B373] text-[10px] font-extrabold tabular-nums">
                            {{ $bestSellerShopsCount }}
                        </span>
                    </button>
                </div>

                {{-- 2 Tombol Switcher: Toko Studio vs Produk Jadi --}}
                <div class="inline-flex items-center p-1 rounded-xl bg-[#131514] border border-[#222625]">
                    <button type="button" id="btnViewShops" onclick="switchMarketplaceView('shops')"
                        class="px-4 py-2 rounded-lg bg-[#29B373] text-[#0B0C0C] text-xs font-extrabold transition cursor-pointer">
                        Toko Studio ({{ $shops->count() }})
                    </button>
                    <button type="button" id="btnViewProducts" onclick="switchMarketplaceView('products')"
                        class="px-4 py-2 rounded-lg text-[#8E9491] hover:text-[#F5F7F6] text-xs font-bold transition cursor-pointer">
                        Produk Jadi ({{ $products->count() }})
                    </button>
                </div>

                @if (request('search'))
                    <a href="{{ route('landing') }}"
                        class="px-3.5 py-2 rounded-lg bg-[#131514] border border-[#262B29] hover:border-[#29B373] text-xs text-[#29B373] font-semibold transition">
                        &times; Reset Pencarian
                    </a>
                @endif
            </div>
        </div>

        {{-- VIEW 1: GRID TOKO STUDIO (LANGGANAN ETALASE TOKO + RANKING PCS) --}}
        <div id="gridViewShops" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
            @forelse ($sortedShops as $shop)
                @php
                    $minMaterial = $shop->materials->min('price') ?? 0;
                    $minPrint = $shop->printTypes->min('price') ?? 0;
                    $startingPrice = $minMaterial + $minPrint;
                    $cover = $shop->portfolios->first()?->image;

                    $soldPcs = (int) ($shopSoldMap[$shop->id] ?? 0);
                    $is100Plus = $soldPcs >= $minBestSellerPcs;

                    $isShopValid = !$shop->partner_expires_at || $shop->partner_expires_at >= $todayStr;
                    $isShopTop750 = $shop->partner_tier === 'top_750' && $isShopValid;
                    $isShopFeatured300 = $shop->partner_tier === 'featured_300' && $isShopValid;
                    $isTopPartner = $isShopTop750 || $isShopFeatured300;

                    $discountPercent = (int) ($shop->discount_percent ?? 0);
                    $finalPrice = $discountPercent > 0
                        ? round($startingPrice * (100 - $discountPercent) / 100)
                        : $startingPrice;
                @endphp

                <div data-sold-pcs="{{ $soldPcs }}"
                    class="shop-card-item bg-[#131514] border {{ $isShopTop750 ? 'border-[#29B373] ring-1 ring-[#29B373]/40 shadow-xl shadow-[#29B373]/10' : ($isShopFeatured300 ? 'border-[#29B373]/55 shadow-lg shadow-[#29B373]/5' : 'border-[#222625] hover:border-[#343B38]') }} rounded-2xl overflow-hidden flex flex-col justify-between transition duration-300 group">
                    <div>
                        <div class="relative h-44 sm:h-48 bg-[#0D0E0E] border-b border-[#222625] overflow-hidden flex items-center justify-center">
                            @if ($cover)
                                <img src="{{ asset('storage/' . $cover) }}" alt="{{ $shop->name }}"
                                    class="w-full h-full object-cover group-hover:scale-[1.04] transition duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0B0C0C]/70 via-transparent to-transparent"></div>
                            @else
                                <span class="text-sm font-extrabold tracking-[0.24em] text-[#3A403D] px-4 text-center">{{ strtoupper($shop->name) }}</span>
                            @endif

                            <div class="absolute top-3 left-3 flex flex-wrap items-center gap-1.5 max-w-[68%]">
                                <span class="px-2.5 py-1 rounded-md bg-[#0B0C0C]/90 backdrop-blur border border-[#262B29] text-[11px] font-semibold text-[#F5F7F6]">
                                    {{ $shop->city }}
                                </span>

                                @if ($isShopTop750)
                                    <span class="px-2.5 py-1 rounded-md bg-gradient-to-r from-amber-300 to-yellow-500 text-[#0B0C0C] text-[10px] font-extrabold uppercase tracking-wider shadow">
                                        &#9733; Top Verified Partner
                                    </span>
                                @elseif ($isShopFeatured300)
                                    <span class="px-2.5 py-1 rounded-md bg-[#29B373] text-[#0B0C0C] text-[10px] font-extrabold uppercase tracking-wider">
                                        &#10003; Verified Partner
                                    </span>
                                @endif
                            </div>

                            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-md bg-[#0B0C0C]/90 backdrop-blur border border-[#29B373]/35 text-[11px] font-bold text-[#29B373] tabular-nums">
                                {{ $shop->default_daily_quota }} pcs/hari
                            </span>

                            <div class="absolute bottom-2.5 left-3 right-3 flex items-center justify-between gap-2">
                                <div class="flex items-center gap-1.5 px-2 py-0.5 rounded bg-[#0B0C0C]/85 backdrop-blur border border-[#222625] text-[10px] text-[#C8CECB]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#29B373]"></span>
                                    <span>Jadwal Aktif</span>
                                </div>

                                <div class="px-2 py-0.5 rounded {{ $is100Plus ? 'bg-[#29B373]/20 border border-[#29B373]/50 text-[#7CE5B2] font-bold' : 'bg-[#0B0C0C]/85 border border-[#222625] text-[#9AA19E]' }} backdrop-blur text-[10px] tabular-nums">
                                    {{ $is100Plus ? '🔥 ' : '' }}Terjual {{ number_format($soldPcs, 0, ',', '.') }} pcs
                                </div>
                            </div>
                        </div>

                        <div class="p-5">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="text-base font-bold text-[#F5F7F6] group-hover:text-[#29B373] transition line-clamp-1">
                                    {{ $shop->name }}
                                </h3>
                                @if ($is100Plus)
                                    <span class="px-2 py-0.5 rounded bg-amber-400/15 border border-amber-400/30 text-[10px] font-extrabold text-amber-300 shrink-0">100+ Pcs</span>
                                @elseif ($isTopPartner)
                                    <span class="px-2 py-0.5 rounded bg-[#29B373]/10 text-[10px] font-bold text-[#29B373] shrink-0">Prioritas</span>
                                @endif
                            </div>

                            <p class="text-xs text-[#8E9491] mt-1.5 line-clamp-2 leading-relaxed">
                                {{ $shop->description }}
                            </p>

                            <div class="flex flex-wrap gap-1.5 mt-4">
                                @foreach ($shop->printTypes->take(3) as $pt)
                                    <span class="px-2.5 py-0.5 rounded-md bg-[#0D0E0E] border border-[#242927] text-[11px] text-[#B5BCB9]">
                                        {{ $pt->name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="px-5 py-4 bg-[#0F1110] border-t border-[#222625] flex items-center justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-1.5">
                                <span class="text-[10px] uppercase tracking-wider text-[#7C8380]">Mulai Dari</span>
                                @if ($discountPercent > 0 && $startingPrice > 0)
                                    <span class="px-1.5 py-0.5 rounded bg-[#C75D5D]/15 text-[#F2A6A6] text-[9px] font-extrabold">
                                        DISKON {{ $discountPercent }}%
                                    </span>
                                @endif
                            </div>

                            @if ($discountPercent > 0 && $startingPrice > 0)
                                <span class="block text-[11px] text-[#6E7572] line-through tabular-nums mt-0.5">
                                    Rp {{ number_format($startingPrice, 0, ',', '.') }}
                                </span>
                            @endif

                            <span class="text-sm font-extrabold {{ $discountPercent > 0 ? 'text-[#29B373]' : 'text-[#F5F7F6]' }} tabular-nums">
                                Rp {{ number_format($finalPrice, 0, ',', '.') }} <span class="text-xs font-normal text-[#8E9491]">/pcs</span>
                            </span>
                        </div>

                        <a href="{{ route('shops.show', $shop->slug) }}"
                            class="px-4 py-2.5 rounded-xl {{ $isTopPartner ? 'bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C]' : 'bg-[#F5F7F6] hover:bg-[#29B373] text-[#0B0C0C]' }} text-xs font-bold transition shrink-0">
                            Cek &amp; Booking &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-[#131514] border border-[#222625] rounded-2xl p-12 text-center">
                    <p class="text-base font-bold text-[#F5F7F6]">Belum ada studio yang ditemukan</p>
                    <p class="text-xs text-[#8E9491] mt-1">Coba kata kunci kota lain atau daftarkan studio sablon Anda sekarang.</p>
                </div>
            @endforelse

            <div id="emptyFilterShops" class="hidden col-span-full bg-[#131514] border border-[#222625] rounded-2xl p-12 text-center">
                <p class="text-base font-bold text-[#F5F7F6]">Belum ada studio dengan pesanan 100+ pcs</p>
                <p class="text-xs text-[#8E9491] mt-1">Klik tombol "Semua" untuk melihat seluruh mitra studio aktif.</p>
            </div>
        </div>

        {{-- VIEW 2: GRID PRODUK JADI (LANGGANAN ETALASE PRODUK + RANKING PCS) --}}
        <div id="gridViewProducts" class="hidden grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @forelse ($sortedProducts as $product)
                @php
                    $prodShop = $product->shop;
                    $prodSoldPcs = (int) ($productSoldMap[$product->id] ?? 0);
                    $isProd100Plus = $prodSoldPcs >= $minBestSellerPcs;

                    $prodDiscount = (int) ($product->discount_percent ?? 0);
                    $prodFinalPrice = $prodDiscount > 0
                        ? round($product->price * (100 - $prodDiscount) / 100)
                        : $product->price;

                    $isProductValid = !$prodShop->product_partner_expires_at || $prodShop->product_partner_expires_at >= $todayStr;
                    $isProductTop450 = ($prodShop->product_partner_tier ?? null) === 'product_top_450' && $isProductValid;
                    $isProductFeatured200 = ($prodShop->product_partner_tier ?? null) === 'product_featured_200' && $isProductValid;
                    $isProductPartner = $isProductTop450 || $isProductFeatured200;

                    $productColors = $product->colors ?: 'Hitam, Putih, Navy';
                @endphp

                <div data-sold-pcs="{{ $prodSoldPcs }}"
                    class="product-card-item bg-[#131514] border {{ $isProductTop450 ? 'border-[#29B373] ring-1 ring-[#29B373]/40 shadow-xl shadow-[#29B373]/10' : ($isProductFeatured200 ? 'border-[#29B373]/55 shadow-lg shadow-[#29B373]/5' : 'border-[#222625] hover:border-[#343B38]') }} rounded-2xl overflow-hidden flex flex-col justify-between transition duration-300 group">
                    <div>
                        <div class="relative h-52 bg-[#0D0E0E] border-b border-[#222625] overflow-hidden">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                class="w-full h-full object-cover group-hover:scale-[1.04] transition duration-500">

                            {{-- Badge Kiri Atas: Kategori + Badge Paket Produk --}}
                            <div class="absolute top-3 left-3 flex flex-col items-start gap-1.5 max-w-[75%]">
                                @if ($isProductTop450)
                                    <span class="px-2.5 py-1 rounded-md bg-gradient-to-r from-amber-300 to-yellow-500 text-[#0B0C0C] text-[10px] font-extrabold uppercase tracking-wider shadow">
                                        &#9733; Top Product Partner
                                    </span>
                                @elseif ($isProductFeatured200)
                                    <span class="px-2.5 py-1 rounded-md bg-[#29B373] text-[#0B0C0C] text-[10px] font-extrabold uppercase tracking-wider">
                                        &#10003; Verified Product
                                    </span>
                                @endif

                                @if ($product->category)
                                    <span class="px-2.5 py-1 rounded-md bg-[#0B0C0C]/90 backdrop-blur border border-[#262B29] text-[10px] font-semibold text-[#F5F7F6]">
                                        {{ $product->category }}
                                    </span>
                                @endif
                            </div>

                            @if ($prodDiscount > 0)
                                <span class="absolute top-3 right-3 px-2 py-0.5 rounded-md bg-[#C75D5D] text-[#F5F7F6] text-[10px] font-extrabold">
                                    -{{ $prodDiscount }}%
                                </span>
                            @endif

                            <div class="absolute bottom-2.5 left-3 right-3 flex items-center justify-between gap-1.5">
                                <span class="px-2 py-0.5 rounded bg-[#0B0C0C]/85 backdrop-blur border border-[#222625] text-[10px] text-[#C8CECB] tabular-nums">
                                    Stok: {{ $product->stock }}
                                </span>
                                <span class="px-2 py-0.5 rounded {{ $isProd100Plus ? 'bg-[#29B373]/20 border border-[#29B373]/50 text-[#7CE5B2] font-bold' : 'bg-[#0B0C0C]/85 border border-[#222625] text-[#9AA19E]' }} backdrop-blur text-[10px] tabular-nums">
                                    {{ $isProd100Plus ? '🔥 ' : '' }}{{ number_format($prodSoldPcs, 0, ',', '.') }} terjual
                                </span>
                            </div>
                        </div>

                        <div class="p-4 space-y-2">
                            <a href="{{ route('shops.show', $prodShop->slug) }}"
                                class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-[#8E9491] hover:text-[#29B373] transition max-w-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#29B373] shrink-0"></span>
                                <span class="truncate">{{ $prodShop->name }} &bull; {{ $prodShop->city }}</span>
                            </a>

                            <h3 class="text-sm font-bold text-[#F5F7F6] group-hover:text-[#29B373] transition line-clamp-2 leading-snug">
                                {{ $product->name }}
                            </h3>
                        </div>
                    </div>

                    <div class="px-4 py-3.5 bg-[#0F1110] border-t border-[#222625] flex items-center justify-between gap-2">
                        <div>
                            @if ($prodDiscount > 0)
                                <span class="block text-[10px] text-[#6E7572] line-through tabular-nums">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </span>
                            @endif
                            <span class="text-sm font-extrabold text-[#29B373] tabular-nums">
                                Rp {{ number_format($prodFinalPrice, 0, ',', '.') }}
                            </span>
                        </div>

                        <button type="button"
                            onclick="openProductPickerModal({
                                showUrl: '{{ route('shops.show', $prodShop->slug) }}',
                                productId: {{ $product->id }},
                                name: @js($product->name),
                                shopName: @js($prodShop->name),
                                category: @js($product->category ?: 'Kaos Sablon Studio'),
                                image: '{{ asset('storage/' . $product->image) }}',
                                rawPrice: {{ (int) $product->price }},
                                finalPrice: {{ (int) $prodFinalPrice }},
                                discount: {{ $prodDiscount }},
                                stock: {{ (int) $product->stock }},
                                colors: @js($productColors)
                            })"
                            class="px-3.5 py-2 rounded-xl {{ $isProductPartner ? 'bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C]' : 'bg-[#F5F7F6] hover:bg-[#29B373] text-[#0B0C0C]' }} text-[11px] font-extrabold transition shrink-0 cursor-pointer">
                            Pesan &rarr;
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-[#131514] border border-[#222625] rounded-2xl p-12 text-center">
                    <p class="text-base font-bold text-[#F5F7F6]">Belum ada produk kaos sablon tersedia</p>
                    <p class="text-xs text-[#8E9491] mt-1">Mitra studio belum menambahkan katalog produk jadi.</p>
                </div>
            @endforelse

            <div id="emptyFilterProducts" class="hidden col-span-full bg-[#131514] border border-[#222625] rounded-2xl p-12 text-center">
                <p class="text-base font-bold text-[#F5F7F6]">Belum ada produk dengan penjualan 100+ pcs</p>
                <p class="text-xs text-[#8E9491] mt-1">Klik tombol "Semua" untuk melihat seluruh katalog produk.</p>
            </div>
        </div>

        {{-- Section Keunggulan Platform --}}
        <section id="keunggulan" class="mt-16 pt-14 border-t border-[#1D201F]">
            <div class="max-w-2xl">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#29B373]">KENAPA INKVIBE?</span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#F5F7F6] mt-1">
                    Standar Baru Pesan Sablon untuk Brand, Event &amp; Komunitas
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-7">
                <div class="p-5 rounded-2xl bg-[#131514] border border-[#222625]">
                    <h3 class="text-sm font-bold text-[#F5F7F6]">Anti Overbook Kuota</h3>
                    <p class="text-xs text-[#8E9491] mt-1.5 leading-relaxed">Setiap studio punya batas kapasitas harian otomatis sehingga pesananmu tidak keteteran.</p>
                </div>

                <div class="p-5 rounded-2xl bg-[#131514] border border-[#222625]">
                    <h3 class="text-sm font-bold text-[#F5F7F6]">Kalkulasi Harga Jelas</h3>
                    <p class="text-xs text-[#8E9491] mt-1.5 leading-relaxed">Total biaya dan nominal DP 50% terhitung otomatis dari kombinasi bahan kaos dan jenis tinta.</p>
                </div>

                <div class="p-5 rounded-2xl bg-[#131514] border border-[#222625]">
                    <h3 class="text-sm font-bold text-[#F5F7F6]">Tracking 6 Tahapan</h3>
                    <p class="text-xs text-[#8E9491] mt-1.5 leading-relaxed">Pantau progres dari validasi DP, setting film, sablon, hingga QC lewat satu dashboard.</p>
                </div>

                <div class="p-5 rounded-2xl bg-[#131514] border border-[#222625]">
                    <h3 class="text-sm font-bold text-[#F5F7F6]">Terhubung Langsung WA</h3>
                    <p class="text-xs text-[#8E9491] mt-1.5 leading-relaxed">Kirim bukti transfer DP dan koordinasi file desain langsung ke WhatsApp admin studio.</p>
                </div>
            </div>
        </section>

        {{-- Section FAQ Singkat --}}
        <section id="faq" class="mt-14 pt-12 border-t border-[#1D201F]">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <div class="lg:col-span-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#29B373]">PERTANYAAN UMUM</span>
                    <h2 class="text-xl font-extrabold text-[#F5F7F6] mt-1">Sering Ditanyakan</h2>
                    <p class="text-xs text-[#8E9491] mt-2 leading-relaxed">
                        Informasi singkat seputar sistem kunci kuota, pembayaran DP, dan pendaftaran mitra studio.
                    </p>
                </div>

                <div class="lg:col-span-8 space-y-3">
                    <details class="group rounded-2xl bg-[#131514] border border-[#222625] open:border-[#29B373]/50 p-4 sm:p-5 transition" open>
                        <summary class="flex items-center justify-between gap-3 text-xs sm:text-sm font-bold text-[#F5F7F6] cursor-pointer list-none">
                            <span>Bagaimana cara mengunci tanggal produksi di studio pilihan?</span>
                            <span class="text-[#29B373] font-extrabold group-open:rotate-45 transition-transform">+</span>
                        </summary>
                        <p class="text-xs text-[#8E9491] mt-3 leading-relaxed">
                            Pilih studio atau produk jadi, tentukan ukuran, jumlah, serta tanggal jadwal yang masih tersedia. Setelah invoice terbit, lakukan transfer DP 50% dan konfirmasi via WhatsApp agar admin studio mengunci kuotamu.
                        </p>
                    </details>
                </div>
            </div>
        </section>
    </main>

    {{-- ========================================================= --}}
    {{-- POP-UP MODAL PILIH VARIAN PRODUK ALA SHOPEE               --}}
    {{-- ========================================================= --}}
    <div id="productVariantModal" class="fixed inset-0 z-50 hidden items-end sm:items-center justify-center bg-black/80 backdrop-blur-sm p-0 sm:p-4">
        <div class="w-full max-w-lg bg-[#141716] border border-[#2A2F2D] rounded-t-3xl sm:rounded-3xl overflow-hidden shadow-2xl max-h-[92vh] flex flex-col">

            {{-- Header Produk --}}
            <div class="p-5 border-b border-[#222625] flex items-start gap-4">
                <img id="pvImage" src="" alt="Produk" class="w-20 h-20 rounded-2xl object-cover border border-[#2A2F2D] shrink-0">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2">
                        <span id="pvShopName" class="text-[11px] font-bold text-[#29B373] truncate"></span>
                        <span id="pvDiscountBadge" class="hidden px-1.5 py-0.5 rounded bg-[#C75D5D] text-[#F5F7F6] text-[10px] font-extrabold"></span>
                    </div>
                    <h3 id="pvName" class="text-base font-extrabold text-[#F5F7F6] mt-0.5 truncate"></h3>
                    <div class="flex items-baseline gap-2 mt-1">
                        <span id="pvFinalPrice" class="text-lg font-extrabold text-[#29B373] tabular-nums"></span>
                        <span id="pvRawPrice" class="hidden text-xs text-[#6E7572] line-through tabular-nums"></span>
                    </div>
                    <p id="pvStock" class="text-[11px] text-[#8E9491] mt-0.5"></p>
                </div>

                <button type="button" onclick="closeProductPickerModal()"
                    class="w-8 h-8 rounded-full bg-[#1E2220] hover:bg-[#2A2F2D] text-[#8E9491] hover:text-[#F5F7F6] flex items-center justify-center text-lg transition cursor-pointer shrink-0">
                    &times;
                </button>
            </div>

            {{-- Body Pilihan Varian --}}
            <div class="p-5 overflow-y-auto space-y-5 text-xs">

                {{-- 1. Pilih Warna --}}
                <div>
                    <label class="block font-bold text-[#C8CECB] mb-2">Pilih Warna Kaos</label>
                    <div id="pvColorOptions" class="flex flex-wrap gap-2"></div>
                </div>

                {{-- 2. Model Lengan (Pendek / Panjang) --}}
                <div>
                    <label class="block font-bold text-[#C8CECB] mb-2">Model Lengan</label>
                    <div class="grid grid-cols-2 gap-2.5">
                        <button type="button" data-sleeve="Lengan Pendek" onclick="selectPvSleeve('Lengan Pendek')"
                            class="pv-sleeve-btn py-2.5 px-3 rounded-xl bg-[#29B373]/15 border border-[#29B373] text-[#29B373] font-extrabold transition cursor-pointer">
                            Lengan Pendek
                        </button>
                        <button type="button" data-sleeve="Lengan Panjang" onclick="selectPvSleeve('Lengan Panjang')"
                            class="pv-sleeve-btn py-2.5 px-3 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-[#8E9491] hover:text-[#F5F7F6] font-semibold transition cursor-pointer">
                            Lengan Panjang
                        </button>
                    </div>
                </div>

                {{-- 3. Ukuran Standar + Lingkar Dada & Panjang Baju --}}
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="font-bold text-[#C8CECB]">Ukuran &amp; Detail Dimensi (cm)</label>
                        <span class="text-[10px] text-[#7C8380]">Otomatis terisi atau sesuaikan manual</span>
                    </div>

                    <div class="grid grid-cols-4 gap-2 mb-3">
                        @foreach ([
                            'S'  => ['ld' => 96,  'pb' => 67],
                            'M'  => ['ld' => 100, 'pb' => 70],
                            'L'  => ['ld' => 104, 'pb' => 73],
                            'XL' => ['ld' => 110, 'pb' => 75],
                        ] as $sz => $dim)
                            <button type="button" data-size="{{ $sz }}" onclick="selectPvSize('{{ $sz }}', {{ $dim['ld'] }}, {{ $dim['pb'] }})"
                                class="pv-size-btn py-2.5 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-[#C8CECB] font-extrabold transition cursor-pointer">
                                {{ $sz }}
                            </button>
                        @endforeach
                    </div>

                    <div class="grid grid-cols-2 gap-3 p-3 rounded-xl bg-[#0D0E0E] border border-[#222625]">
                        <div>
                            <label class="block text-[11px] text-[#8E9491] mb-1">Lingkar Dada (cm)</label>
                            <input type="number" id="pvChestInput" value="100" min="60" max="160"
                                class="w-full px-3 py-2 rounded-lg bg-[#141716] border border-[#262B29] text-xs font-bold text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] text-[#8E9491] mb-1">Panjang Baju (cm)</label>
                            <input type="number" id="pvLengthInput" value="70" min="40" max="120"
                                class="w-full px-3 py-2 rounded-lg bg-[#141716] border border-[#262B29] text-xs font-bold text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                        </div>
                    </div>
                </div>

                {{-- 4. Jumlah Pesanan --}}
                <div class="flex items-center justify-between pt-2 border-t border-[#222625]">
                    <div>
                        <span class="block font-bold text-[#F5F7F6]">Jumlah Pesanan</span>
                        <span class="text-[11px] text-[#8E9491]">Minimal 1 pcs</span>
                    </div>

                    <div class="flex items-center gap-2 bg-[#0D0E0E] border border-[#262B29] rounded-xl p-1">
                        <button type="button" onclick="adjustPvQty(-1)"
                            class="w-8 h-8 rounded-lg hover:bg-[#1C201E] text-sm font-extrabold text-[#F5F7F6] cursor-pointer">
                            &minus;
                        </button>
                        <input type="number" id="pvQtyInput" value="1" min="1" oninput="updatePvSubtotal()"
                            class="w-12 bg-transparent text-center text-sm font-extrabold text-[#F5F7F6] focus:outline-none">
                        <button type="button" onclick="adjustPvQty(1)"
                            class="w-8 h-8 rounded-lg hover:bg-[#1C201E] text-sm font-extrabold text-[#F5F7F6] cursor-pointer">
                            +
                        </button>
                    </div>
                </div>
            </div>

            {{-- Footer Submit ke Halaman Show --}}
            <div class="p-5 bg-[#0F1110] border-t border-[#222625] flex items-center justify-between gap-4">
                <div>
                    <span class="block text-[11px] text-[#8E9491]">Subtotal Produk</span>
                    <span id="pvSubtotal" class="text-base font-extrabold text-[#29B373] tabular-nums">Rp 0</span>
                </div>

                <button type="button" onclick="proceedToShowBooking()"
                    class="px-5 py-3 rounded-xl bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] text-xs font-extrabold transition cursor-pointer">
                    Lanjut Pilih Jadwal &rarr;
                </button>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <footer class="border-t border-[#1D201F] bg-[#0B0C0C] py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#5C6360]">
            <div class="flex items-center gap-2">
                <span class="font-extrabold tracking-[0.2em] text-[#F5F7F6]">INK<span class="text-[#29B373]">VIBE</span></span>
                <span>• Custom Apparel &amp; Screen Printing Marketplace</span>
            </div>
            <p>&copy; {{ date('Y') }} INKVIBE. All rights reserved.</p>
        </div>
    </footer>

    <script>
        let currentMarketplaceTab = 'shops';
        let currentPcsFilter = 'all';
        const bestSellerShopsCount = {{ $bestSellerShopsCount }};
        const bestSellerProductsCount = {{ $bestSellerProductsCount }};

        let pvState = {
            showUrl: '',
            productId: null,
            finalPrice: 0,
            stock: 1,
            color: 'Hitam',
            sleeve: 'Lengan Pendek',
            size: 'M'
        };

        function formatRupiahId(num) {
            return 'Rp ' + num.toLocaleString('id-ID');
        }

        function openProductPickerModal(data) {
            pvState.showUrl = data.showUrl;
            pvState.productId = data.productId;
            pvState.finalPrice = data.finalPrice;
            pvState.stock = data.stock;

            document.getElementById('pvImage').src = data.image;
            document.getElementById('pvShopName').innerText = data.shopName;
            document.getElementById('pvName').innerText = data.name;
            document.getElementById('pvFinalPrice').innerText = formatRupiahId(data.finalPrice);
            document.getElementById('pvStock').innerText = 'Stok tersedia: ' + data.stock + ' pcs';

            const discBadge = document.getElementById('pvDiscountBadge');
            const rawEl = document.getElementById('pvRawPrice');
            if (data.discount > 0) {
                discBadge.innerText = '-' + data.discount + '%';
                discBadge.classList.remove('hidden');
                rawEl.innerText = formatRupiahId(data.rawPrice);
                rawEl.classList.remove('hidden');
            } else {
                discBadge.classList.add('hidden');
                rawEl.classList.add('hidden');
            }

            // Render tombol pilihan warna
            const colorList = data.colors.split(',').map(c => c.trim()).filter(Boolean);
            const colorBox = document.getElementById('pvColorOptions');
            colorBox.innerHTML = '';
            colorList.forEach((col, idx) => {
                if (idx === 0) pvState.color = col;
                colorBox.innerHTML += `
                    <button type="button" data-color="${col}" onclick="selectPvColor('${col.replace(/'/g, "\\'")}')"
                        class="pv-color-btn px-3.5 py-2 rounded-xl border text-xs font-bold transition cursor-pointer ${idx === 0 ? 'bg-[#29B373]/15 border-[#29B373] text-[#29B373]' : 'bg-[#0D0E0E] border-[#262B29] text-[#C8CECB]'}">
                        ${col}
                    </button>
                `;
            });

            selectPvSleeve('Lengan Pendek');
            selectPvSize('M', 100, 70);

            const qtyInput = document.getElementById('pvQtyInput');
            qtyInput.value = 1;
            qtyInput.max = data.stock;
            updatePvSubtotal();

            const modal = document.getElementById('productVariantModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeProductPickerModal() {
            const modal = document.getElementById('productVariantModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('productVariantModal').addEventListener('click', function (e) {
            if (e.target === this) closeProductPickerModal();
        });

        function selectPvColor(color) {
            pvState.color = color;
            document.querySelectorAll('.pv-color-btn').forEach(btn => {
                if (btn.dataset.color === color) {
                    btn.className = 'pv-color-btn px-3.5 py-2 rounded-xl border text-xs font-bold transition cursor-pointer bg-[#29B373]/15 border-[#29B373] text-[#29B373]';
                } else {
                    btn.className = 'pv-color-btn px-3.5 py-2 rounded-xl border text-xs font-bold transition cursor-pointer bg-[#0D0E0E] border-[#262B29] text-[#C8CECB]';
                }
            });
        }

        function selectPvSleeve(sleeve) {
            pvState.sleeve = sleeve;
            document.querySelectorAll('.pv-sleeve-btn').forEach(btn => {
                if (btn.dataset.sleeve === sleeve) {
                    btn.className = 'pv-sleeve-btn py-2.5 px-3 rounded-xl bg-[#29B373]/15 border border-[#29B373] text-[#29B373] font-extrabold transition cursor-pointer';
                } else {
                    btn.className = 'pv-sleeve-btn py-2.5 px-3 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-[#8E9491] hover:text-[#F5F7F6] font-semibold transition cursor-pointer';
                }
            });
        }

        function selectPvSize(size, ld, pb) {
            pvState.size = size;
            document.getElementById('pvChestInput').value = ld;
            document.getElementById('pvLengthInput').value = pb;

            document.querySelectorAll('.pv-size-btn').forEach(btn => {
                if (btn.dataset.size === size) {
                    btn.className = 'pv-size-btn py-2.5 rounded-xl bg-[#29B373]/15 border border-[#29B373] text-[#29B373] font-extrabold transition cursor-pointer';
                } else {
                    btn.className = 'pv-size-btn py-2.5 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-[#C8CECB] font-extrabold transition cursor-pointer';
                }
            });
        }

        function adjustPvQty(delta) {
            const input = document.getElementById('pvQtyInput');
            const current = parseInt(input.value) || 1;
            const next = Math.min(pvState.stock, Math.max(1, current + delta));
            input.value = next;
            updatePvSubtotal();
        }

        function updatePvSubtotal() {
            const input = document.getElementById('pvQtyInput');
            let qty = parseInt(input.value) || 1;
            if (qty > pvState.stock) {
                qty = pvState.stock;
                input.value = qty;
            }
            document.getElementById('pvSubtotal').innerText = formatRupiahId(pvState.finalPrice * qty);
        }

        function proceedToShowBooking() {
            const qty = Math.max(1, parseInt(document.getElementById('pvQtyInput').value) || 1);
            const ld = document.getElementById('pvChestInput').value || 100;
            const pb = document.getElementById('pvLengthInput').value || 70;

            const params = new URLSearchParams({
                product: pvState.productId,
                color: pvState.color,
                sleeve: pvState.sleeve,
                size: pvState.size,
                chest: ld,
                length: pb,
                qty: qty
            });

            window.location.href = `${pvState.showUrl}?${params.toString()}`;
        }

        function setPcsFilter(filterMode) {
            currentPcsFilter = filterMode;
            const btnAll = document.getElementById('btnFilterAllPcs');
            const btn100 = document.getElementById('btnFilter100Pcs');

            if (filterMode === '100plus') {
                btn100.className = 'px-3 py-2 rounded-lg bg-[#F5F7F6] text-[#0B0C0C] text-[11px] font-extrabold transition cursor-pointer flex items-center gap-1';
                btnAll.className = 'px-3 py-2 rounded-lg text-[#8E9491] hover:text-[#F5F7F6] text-[11px] font-bold transition cursor-pointer';
            } else {
                btnAll.className = 'px-3 py-2 rounded-lg bg-[#F5F7F6] text-[#0B0C0C] text-[11px] font-extrabold transition cursor-pointer';
                btn100.className = 'px-3 py-2 rounded-lg text-[#8E9491] hover:text-[#F5F7F6] text-[11px] font-bold transition cursor-pointer flex items-center gap-1';
            }

            applyPcsVisibility();
        }

        function applyPcsVisibility() {
            const only100 = currentPcsFilter === '100plus';

            const shopCards = document.querySelectorAll('.shop-card-item');
            let visibleShops = 0;
            shopCards.forEach(card => {
                const pcs = parseInt(card.dataset.soldPcs || '0', 10);
                const show = !only100 || pcs >= 100;
                card.style.display = show ? '' : 'none';
                if (show) visibleShops++;
            });
            const emptyShops = document.getElementById('emptyFilterShops');
            if (emptyShops) {
                emptyShops.classList.toggle('hidden', !(shopCards.length > 0 && visibleShops === 0));
            }

            const prodCards = document.querySelectorAll('.product-card-item');
            let visibleProds = 0;
            prodCards.forEach(card => {
                const pcs = parseInt(card.dataset.soldPcs || '0', 10);
                const show = !only100 || pcs >= 100;
                card.style.display = show ? '' : 'none';
                if (show) visibleProds++;
            });
            const emptyProds = document.getElementById('emptyFilterProducts');
            if (emptyProds) {
                emptyProds.classList.toggle('hidden', !(prodCards.length > 0 && visibleProds === 0));
            }
        }

        function switchMarketplaceView(view) {
            currentMarketplaceTab = view;
            const shopsGrid = document.getElementById('gridViewShops');
            const productsGrid = document.getElementById('gridViewProducts');
            const btnShops = document.getElementById('btnViewShops');
            const btnProducts = document.getElementById('btnViewProducts');
            const heading = document.getElementById('marketplaceHeading');
            const subheading = document.getElementById('marketplaceSubheading');
            const badgeCount = document.getElementById('bestSellerBadgeCount');

            if (view === 'products') {
                shopsGrid.classList.add('hidden');
                productsGrid.classList.remove('hidden');
                productsGrid.classList.add('grid');

                btnProducts.classList.add('bg-[#29B373]', 'text-[#0B0C0C]', 'font-extrabold');
                btnProducts.classList.remove('text-[#8E9491]', 'font-bold');

                btnShops.classList.remove('bg-[#29B373]', 'text-[#0B0C0C]', 'font-extrabold');
                btnShops.classList.add('text-[#8E9491]', 'font-bold');

                heading.innerText = 'Katalog Produk Kaos & Sablon';
                subheading.innerHTML = 'Diurutkan otomatis berdasarkan <span class="text-[#29B373] font-semibold">Partner &amp; Total Pcs Terjual</span> ({{ $products->count() }} produk)';
                if (badgeCount) badgeCount.innerText = bestSellerProductsCount;
            } else {
                productsGrid.classList.add('hidden');
                productsGrid.classList.remove('grid');
                shopsGrid.classList.remove('hidden');

                btnShops.classList.add('bg-[#29B373]', 'text-[#0B0C0C]', 'font-extrabold');
                btnShops.classList.remove('text-[#8E9491]', 'font-bold');

                btnProducts.classList.remove('bg-[#29B373]', 'text-[#0B0C0C]', 'font-extrabold');
                btnProducts.classList.add('text-[#8E9491]', 'font-bold');

                heading.innerText = 'Mitra Studio Siap Produksi';
                subheading.innerHTML = 'Diurutkan otomatis berdasarkan <span class="text-[#29B373] font-semibold">Partner &amp; Total Pcs Terjual</span> ({{ $shops->count() }} studio)';
                if (badgeCount) badgeCount.innerText = bestSellerShopsCount;
            }

            applyPcsVisibility();
        }
    </script>
</body>
</html>