<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Dashboard — InkVibe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#0B0C0C] text-[#F5F7F6] min-h-screen flex flex-col antialiased selection:bg-[#29B373] selection:text-[#0B0C0C]">

    {{-- Top Navbar --}}
    <header class="w-full border-b border-[#1D201F] bg-[#0B0C0C]/95 backdrop-blur sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('landing') }}" class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-[#29B373]/15 border border-[#29B373]/30 flex items-center justify-center text-[#29B373]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-extrabold tracking-[0.2em] uppercase">INKVIBE</span>
                </a>
                <span class="px-2.5 py-0.5 rounded-md bg-[#29B373]/15 border border-[#29B373]/30 text-[#29B373] text-[10px] font-extrabold tracking-wider">
                    SUPER ADMIN
                </span>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('landing') }}" target="_blank"
                    class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-[#131514] hover:bg-[#191C1B] border border-[#222625] text-xs font-medium text-[#8E9491] hover:text-[#F5F7F6] transition">
                    <span>Lihat Marketplace</span>
                    <span>&#8599;</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="px-3.5 py-1.5 rounded-lg bg-[#131514] hover:bg-[#C75D5D]/15 hover:text-[#F2A6A6] border border-[#222625] hover:border-[#C75D5D]/40 text-xs font-semibold transition cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    @php
        // Metrik Paket Toko Studio
        $activeTop750 = $shops->where('partner_tier', 'top_750')->count();
        $activeFeatured300 = $shops->where('partner_tier', 'featured_300')->count();

        // Metrik Paket Produk Jadi
        $activeProductTop450 = $shops->where('product_partner_tier', 'product_top_450')->count();
        $activeProductFeatured200 = $shops->where('product_partner_tier', 'product_featured_200')->count();

        // Metrik Fast-Track
        $activeFastTrack = $shops->where('fast_track_status', 'active')->count();

        $totalPaidPartners = $activeTop750 + $activeFeatured300 + $activeProductTop450 + $activeProductFeatured200 + $activeFastTrack;

        $pendingMonetization = $shops->filter(function ($s) {
            return ($s->fast_track_status === 'requested')
                || str_starts_with($s->partner_tier ?? '', 'pending_')
                || str_starts_with($s->product_partner_tier ?? '', 'pending_');
        })->count();

        $estimatedRevenue = ($activeTop750 * 750000)
            + ($activeFeatured300 * 300000)
            + ($activeProductTop450 * 450000)
            + ($activeProductFeatured200 * 200000)
            + ($activeFastTrack * 99000);
    @endphp

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-8 py-8 space-y-8">

        {{-- Header Section --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#29B373]">Panel Kendali Platform</p>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight mt-1">Verifikasi Mitra &amp; Paket Partner</h1>
                <p class="text-xs sm:text-sm text-[#8E9491] mt-1">Kelola persetujuan workshop baru, aktivasi Fast-Track Rp99rb, dan slot partner Toko Studio maupun Produk Jadi.</p>
            </div>

            @if ($pendingMonetization > 0 || ($stats['pending_shops'] ?? 0) > 0)
                <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-amber-400/10 border border-amber-400/30 text-xs text-amber-300 self-start">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                    <span>
                        <strong>{{ ($stats['pending_shops'] ?? 0) + $pendingMonetization }}</strong> pengajuan menunggu tindakan
                    </span>
                </div>
            @endif
        </div>

        @if (session('success'))
            <div class="p-4 rounded-xl bg-[#29B373]/15 border border-[#29B373]/40 text-xs font-medium text-[#7CE5B2] flex items-center justify-between">
                <span>&#10003; {{ session('success') }}</span>
            </div>
        @endif

        {{-- 5 Kartu Statistik Dashboard --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
            {{-- Card 1: Menunggu ACC --}}
            <div class="bg-[#131514] border border-[#222625] rounded-2xl p-5 flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-[#8E9491]">Menunggu ACC</span>
                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                </div>
                <div class="mt-3">
                    <p class="text-2xl sm:text-3xl font-extrabold text-amber-400 tabular-nums">{{ $stats['pending_shops'] }}</p>
                    <p class="text-[11px] text-[#6E7572] mt-1">Studio baru mendaftar</p>
                </div>
            </div>

            {{-- Card 2: Mitra Aktif --}}
            <div class="bg-[#131514] border border-[#222625] rounded-2xl p-5 flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-[#8E9491]">Mitra Aktif</span>
                    <span class="w-2 h-2 rounded-full bg-[#29B373]"></span>
                </div>
                <div class="mt-3">
                    <p class="text-2xl sm:text-3xl font-extrabold text-[#29B373] tabular-nums">{{ $stats['approved_shops'] }}</p>
                    <p class="text-[11px] text-[#6E7572] mt-1">Tayang di katalog publik</p>
                </div>
            </div>

            {{-- Card 3: Total Pelanggan --}}
            <div class="bg-[#131514] border border-[#222625] rounded-2xl p-5 flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-[#8E9491]">Total Pelanggan</span>
                    <svg class="w-4 h-4 text-[#6E7572]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div class="mt-3">
                    <p class="text-2xl sm:text-3xl font-extrabold text-[#F5F7F6] tabular-nums">{{ $stats['total_customers'] }}</p>
                    <p class="text-[11px] text-[#6E7572] mt-1">Akun pemesan terdaftar</p>
                </div>
            </div>

            {{-- Card 4: Total Order --}}
            <div class="bg-[#131514] border border-[#222625] rounded-2xl p-5 flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-[#8E9491]">Total Order</span>
                    <svg class="w-4 h-4 text-[#6E7572]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div class="mt-3">
                    <p class="text-2xl sm:text-3xl font-extrabold text-[#F5F7F6] tabular-nums">{{ $stats['total_orders'] }}</p>
                    <p class="text-[11px] text-[#6E7572] mt-1">Transaksi booking masuk</p>
                </div>
            </div>

            {{-- Card 5: Paket & Monetisasi --}}
            <div class="col-span-2 md:col-span-1 bg-gradient-to-b from-[#17221D] to-[#131514] border border-[#29B373]/40 rounded-2xl p-5 flex flex-col justify-between">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold text-[#29B373]">Paket &amp; Monetisasi</span>
                    @if ($pendingMonetization > 0)
                        <span class="px-2 py-0.5 rounded bg-amber-400/20 text-amber-300 text-[10px] font-extrabold">
                            +{{ $pendingMonetization }} Req
                        </span>
                    @else
                        <span class="text-[#29B373] text-xs font-extrabold">&#9733;</span>
                    @endif
                </div>
                <div class="mt-3">
                    <p class="text-xl sm:text-2xl font-extrabold text-[#F5F7F6] tabular-nums">
                        Rp {{ number_format($estimatedRevenue, 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-[#9AA19E] mt-1">
                        <strong class="text-[#29B373]">{{ $totalPaidPartners }}</strong> paket aktif
                        ({{ $activeTop750 + $activeFeatured300 }} Toko, {{ $activeProductTop450 + $activeProductFeatured200 }} Produk)
                    </p>
                </div>
            </div>
        </div>

        {{-- Toolbar Filter & Search Tabel --}}
        <div class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-1.5">
                    <button type="button" onclick="filterAdminRows('all', this)"
                        class="admin-filter-btn px-3.5 py-2 rounded-xl bg-[#F5F7F6] text-[#0B0C0C] text-xs font-extrabold transition cursor-pointer">
                        Semua ({{ $shops->count() }})
                    </button>
                    <button type="button" onclick="filterAdminRows('action_needed', this)"
                        class="admin-filter-btn px-3.5 py-2 rounded-xl bg-[#131514] hover:bg-[#191C1B] border border-[#222625] text-[#8E9491] hover:text-[#F5F7F6] text-xs font-semibold transition cursor-pointer">
                        Butuh Tindakan ({{ ($stats['pending_shops'] ?? 0) + $pendingMonetization }})
                    </button>
                    <button type="button" onclick="filterAdminRows('monetized', this)"
                        class="admin-filter-btn px-3.5 py-2 rounded-xl bg-[#131514] hover:bg-[#191C1B] border border-[#222625] text-[#8E9491] hover:text-[#F5F7F6] text-xs font-semibold transition cursor-pointer">
                        Paket Berbayar ({{ $totalPaidPartners }})
                    </button>
                </div>

                <div class="w-full sm:w-72">
                    <input type="text" id="adminSearchInput" onkeyup="searchAdminRows()"
                        placeholder="Cari nama studio, kota, atau owner..."
                        class="w-full px-4 py-2.5 rounded-xl bg-[#131514] border border-[#222625] text-xs text-[#F5F7F6] placeholder-[#6E7572] focus:border-[#29B373] focus:outline-none">
                </div>
            </div>

            {{-- Tabel Utama Mitra Studio --}}
            <div class="bg-[#131514] border border-[#222625] rounded-2xl overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[880px]">
                    <thead>
                        <tr class="border-b border-[#222625] text-[11px] uppercase tracking-wider text-[#8E9491] bg-[#0F1110]">
                            <th class="py-4 px-6 font-semibold">Nama Studio</th>
                            <th class="py-4 px-4 font-semibold">Pemilik &amp; WA</th>
                            <th class="py-4 px-4 font-semibold">Kota</th>
                            <th class="py-4 px-4 font-semibold">Status</th>
                            <th class="py-4 px-4 font-semibold">Paket &amp; Monetisasi</th>
                            <th class="py-4 px-6 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="adminShopTableBody" class="divide-y divide-[#1E2220] text-xs sm:text-sm">
                        @forelse ($shops as $shop)
                            @php
                                $isPendingShopPartner = str_starts_with($shop->partner_tier ?? '', 'pending_');
                                $isActiveShopPartner = in_array($shop->partner_tier, ['featured_300', 'top_750']);

                                $isPendingProductPartner = str_starts_with($shop->product_partner_tier ?? '', 'pending_');
                                $isActiveProductPartner = in_array($shop->product_partner_tier, ['product_featured_200', 'product_top_450']);

                                $needsAction = ($shop->status === 'pending')
                                    || ($shop->fast_track_status === 'requested')
                                    || $isPendingShopPartner
                                    || $isPendingProductPartner;

                                $isMonetized = $isActiveShopPartner
                                    || $isActiveProductPartner
                                    || ($shop->fast_track_status === 'active');

                                $hasAnyPackage = $isPendingShopPartner
                                    || $isActiveShopPartner
                                    || $isPendingProductPartner
                                    || $isActiveProductPartner
                                    || in_array($shop->fast_track_status, ['requested', 'active']);
                            @endphp
                            <tr data-needs-action="{{ $needsAction ? '1' : '0' }}"
                                data-monetized="{{ $isMonetized ? '1' : '0' }}"
                                data-search="{{ strtolower($shop->name . ' ' . $shop->city . ' ' . ($shop->owner->name ?? '')) }}"
                                class="shop-row hover:bg-[#171A19] transition">

                                {{-- Nama Studio --}}
                                <td class="py-4 px-6 align-top">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-[#F5F7F6]">{{ $shop->name }}</span>
                                        @if ($shop->status === 'approved')
                                            <a href="{{ route('shops.show', $shop->slug) }}" target="_blank" title="Buka Lapak"
                                                class="text-[11px] text-[#7C8380] hover:text-[#29B373]">&#8599;</a>
                                        @endif
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2 mt-1">
                                        <span class="text-[11px] text-[#7C8380]">Kuota: {{ $shop->default_daily_quota }} pcs/hr</span>
                                        @if ($shop->fast_track_status === 'active')
                                            <span class="text-[10px] text-[#29B373] font-bold">&#10003; Fast-Track Setup</span>
                                        @endif
                                    </div>
                                </td>

                                {{-- Pemilik & WA --}}
                                <td class="py-4 px-4 text-xs text-[#8E9491] align-top">
                                    <span class="block text-[#F5F7F6] font-semibold">{{ $shop->owner->name ?? '-' }}</span>
                                    <span class="block mt-0.5 tabular-nums">{{ $shop->whatsapp }}</span>
                                </td>

                                {{-- Kota --}}
                                <td class="py-4 px-4 align-top text-xs sm:text-sm text-[#C8CECB]">
                                    {{ $shop->city }}
                                </td>

                                {{-- Status Akun Studio --}}
                                <td class="py-4 px-4 text-xs font-semibold align-top">
                                    @if ($shop->status === 'approved')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#29B373]/15 border border-[#29B373]/30 text-[#29B373]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#29B373]"></span>
                                            Approved
                                        </span>
                                    @elseif ($shop->status === 'pending')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-400/15 border border-amber-400/30 text-amber-400">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                            Pending ACC
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#C75D5D]/15 border border-[#C75D5D]/30 text-[#F2A6A6]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#F2A6A6]"></span>
                                            Suspended
                                        </span>
                                    @endif
                                </td>

                                {{-- Kolom Status Tripwire, Paket Toko & Paket Produk --}}
                                <td class="py-4 px-4 text-xs align-top">
                                    <div class="flex flex-col items-start gap-1.5">
                                        {{-- 1. Status Tripwire Fast-Track --}}
                                        @if ($shop->fast_track_status === 'requested')
                                            <span class="inline-block px-2.5 py-1 rounded-lg bg-amber-500/15 border border-amber-500/40 text-amber-300 text-[11px] font-bold">
                                                Request Fast-Track Rp99rb
                                            </span>
                                        @elseif ($shop->fast_track_status === 'active')
                                            <span class="inline-block px-2.5 py-0.5 rounded-md bg-[#1C211F] border border-[#2A322E] text-[#8CE6BC] text-[11px] font-medium">
                                                Fast-Track Aktif
                                            </span>
                                        @endif

                                        {{-- 2. Status Paket Etalase Toko Studio --}}
                                        @if ($shop->partner_tier === 'pending_top_750')
                                            <span class="inline-block px-2.5 py-1 rounded-lg bg-amber-500/15 border border-amber-500/40 text-amber-300 text-[11px] font-bold">
                                                Request Top Toko #1 (Rp750rb/bln)
                                            </span>
                                        @elseif ($shop->partner_tier === 'pending_featured_300')
                                            <span class="inline-block px-2.5 py-1 rounded-lg bg-amber-500/15 border border-amber-500/40 text-amber-300 text-[11px] font-bold">
                                                Request Priority Toko (Rp300rb/bln)
                                            </span>
                                        @elseif ($shop->partner_tier === 'top_750')
                                            <span class="inline-block px-2.5 py-1 rounded-lg bg-[#29B373]/15 border border-[#29B373]/40 text-[#29B373] text-[11px] font-bold">
                                                &#9733; Top Toko #1 (s/d {{ $shop->partner_expires_at }})
                                            </span>
                                        @elseif ($shop->partner_tier === 'featured_300')
                                            <span class="inline-block px-2.5 py-1 rounded-lg bg-[#29B373]/15 border border-[#29B373]/40 text-[#29B373] text-[11px] font-bold">
                                                &#9733; Priority Toko (s/d {{ $shop->partner_expires_at }})
                                            </span>
                                        @endif

                                        {{-- 3. Status Paket Etalase Produk Jadi --}}
                                        @if ($shop->product_partner_tier === 'pending_product_top_450')
                                            <span class="inline-block px-2.5 py-1 rounded-lg bg-amber-500/15 border border-amber-500/40 text-amber-300 text-[11px] font-bold">
                                                Request Top Produk #1 (Rp450rb/bln)
                                            </span>
                                        @elseif ($shop->product_partner_tier === 'pending_product_featured_200')
                                            <span class="inline-block px-2.5 py-1 rounded-lg bg-amber-500/15 border border-amber-500/40 text-amber-300 text-[11px] font-bold">
                                                Request Priority Produk (Rp200rb/bln)
                                            </span>
                                        @elseif ($shop->product_partner_tier === 'product_top_450')
                                            <span class="inline-block px-2.5 py-1 rounded-lg bg-[#29B373]/15 border border-[#29B373]/40 text-[#29B373] text-[11px] font-bold">
                                                &#9733; Top Produk #1 (s/d {{ $shop->product_partner_expires_at }})
                                            </span>
                                        @elseif ($shop->product_partner_tier === 'product_featured_200')
                                            <span class="inline-block px-2.5 py-1 rounded-lg bg-[#29B373]/15 border border-[#29B373]/40 text-[#29B373] text-[11px] font-bold">
                                                &#9733; Priority Produk (s/d {{ $shop->product_partner_expires_at }})
                                            </span>
                                        @endif

                                        @if (!$hasAnyPackage)
                                            <span class="text-[#6E7572]">Reguler (Gratis)</span>
                                        @endif
                                    </div>
                                </td>

                                {{-- Aksi Admin --}}
                                <td class="py-4 px-6 text-right align-top">
                                    <div class="inline-flex flex-wrap justify-end gap-2">
                                        {{-- Tombol ACC Tripwire Fast-Track Rp99rb + Auto Setup Katalog --}}
                                        @if ($shop->fast_track_status === 'requested')
                                            <form method="POST" action="{{ route('admin.shops.fast-track', $shop->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg bg-amber-400 hover:bg-amber-300 text-[#0B0C0C] text-xs font-extrabold transition cursor-pointer">
                                                    ACC Fast-Track 99rb
                                                </button>
                                            </form>
                                        @endif

                                        {{-- Tombol Aktifkan Partner Etalase Toko Studio --}}
                                        @if ($isPendingShopPartner)
                                            <form method="POST" action="{{ route('admin.shops.top-partner', $shop->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="target" value="shop">
                                                <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] text-xs font-extrabold transition cursor-pointer">
                                                    Aktifkan Partner Toko
                                                </button>
                                            </form>
                                        @endif

                                        {{-- Tombol Aktifkan Partner Etalase Produk Jadi --}}
                                        @if ($isPendingProductPartner)
                                            <form method="POST" action="{{ route('admin.shops.top-partner', $shop->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="target" value="product">
                                                <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] text-xs font-extrabold transition cursor-pointer">
                                                    Aktifkan Partner Produk
                                                </button>
                                            </form>
                                        @endif

                                        {{-- Tombol ACC Reguler --}}
                                        @if ($shop->status !== 'approved')
                                            <form method="POST" action="{{ route('admin.shops.approve', $shop->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] text-xs font-bold transition cursor-pointer">
                                                    ACC Studio
                                                </button>
                                            </form>
                                        @endif

                                        @if ($shop->status !== 'suspended')
                                            <form method="POST" action="{{ route('admin.shops.suspend', $shop->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg bg-[#1A1E1C] hover:bg-[#C75D5D]/20 text-[#F2A6A6] border border-[#262B29] hover:border-[#C75D5D]/40 text-xs font-medium transition cursor-pointer">
                                                    Nonaktifkan
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-xs text-[#8E9491]">
                                    Belum ada mitra workshop yang mendaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        let currentAdminFilter = 'all';

        function filterAdminRows(type, btn) {
            currentAdminFilter = type;

            document.querySelectorAll('.admin-filter-btn').forEach(b => {
                b.className = 'admin-filter-btn px-3.5 py-2 rounded-xl bg-[#131514] hover:bg-[#191C1B] border border-[#222625] text-[#8E9491] hover:text-[#F5F7F6] text-xs font-semibold transition cursor-pointer';
            });
            btn.className = 'admin-filter-btn px-3.5 py-2 rounded-xl bg-[#F5F7F6] text-[#0B0C0C] text-xs font-extrabold transition cursor-pointer';

            applyAdminTableFilter();
        }

        function searchAdminRows() {
            applyAdminTableFilter();
        }

        function applyAdminTableFilter() {
            const keyword = (document.getElementById('adminSearchInput').value || '').toLowerCase().trim();
            const rows = document.querySelectorAll('.shop-row');

            rows.forEach(row => {
                const matchKeyword = !keyword || row.dataset.search.includes(keyword);
                let matchTab = true;

                if (currentAdminFilter === 'action_needed') {
                    matchTab = row.dataset.needsAction === '1';
                } else if (currentAdminFilter === 'monetized') {
                    matchTab = row.dataset.monetized === '1';
                }

                row.style.display = (matchKeyword && matchTab) ? '' : 'none';
            });
        }
    </script>
</body>
</html>