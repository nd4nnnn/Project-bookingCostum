<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pencarian {{ $keyword ? '"'.$keyword.'"' : '' }} — INKVIBE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#0B0C0C] text-[#F5F7F6] min-h-screen flex flex-col antialiased selection:bg-[#29B373] selection:text-[#0B0C0C]">

    {{-- Navbar dihapus sesuai request (tanpa menu, Dashboard Saya, & Logout) --}}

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

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-6 sm:py-8">

        {{-- Bar Pencarian Atas --}}
        <div class="mb-5 space-y-3">
            <div class="flex items-center justify-between gap-2 text-xs text-[#8E9491]">
                <a href="{{ route('landing') }}" class="hover:text-[#F5F7F6] transition">&larr; Kembali ke Beranda</a>
                <span class="text-[#29B373] font-semibold">Hasil Pencarian</span>
            </div>

            <form method="GET" action="{{ route('marketplace.search') }}"
                class="flex flex-col sm:flex-row gap-2 p-1.5 rounded-2xl bg-[#131514] border border-[#262B29] focus-within:border-[#29B373]/70 transition">
                <div class="relative flex-1 flex items-center">
                    <svg class="w-4 h-4 text-[#6E7572] ml-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                    </svg>
                    <input type="text" name="search" value="{{ $keyword }}"
                        placeholder="Cari studio, produk kaos, kota, atau tinta (mis: Bandung, Plastisol)..."
                        class="w-full px-3 py-2.5 bg-transparent text-xs sm:text-sm text-[#F5F7F6] placeholder-[#6E7572] focus:outline-none">
                </div>
                <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] font-bold text-xs sm:text-sm transition cursor-pointer shrink-0">
                    Cari Sekarang
                </button>
            </form>

            {{-- Filter Cepat --}}
            <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                <span class="text-[11px] text-[#6E7572] mr-1">Pencarian cepat:</span>
                @foreach (['Bandung', 'Jakarta', 'Surabaya', 'Plastisol', 'DTF'] as $quick)
                    <a href="{{ route('marketplace.search', ['search' => $quick]) }}"
                        class="px-2.5 py-1 rounded-lg bg-[#131514] hover:bg-[#191C1B] border {{ $keyword === $quick ? 'border-[#29B373] text-[#29B373]' : 'border-[#222625] text-[#A3AAA7] hover:border-[#29B373]/40 hover:text-[#F5F7F6]' }} text-[11px] font-medium transition">
                        {{ $quick }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Filter & Tab Switcher saja (tanpa judul Katalog Produk & sub-judul) --}}
        <div class="flex flex-wrap items-center justify-between gap-2.5 mb-6 pb-4 border-b border-[#1D201F]">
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
        </div>

        @include('marketplace.partials.shops-grid')
        @include('marketplace.partials.products-grid')

    </main>

    @include('marketplace.partials.product-modal')
    @include('marketplace.partials.footer')
    @include('marketplace.partials.scripts')

    <script>
        @if ($shops->count() === 0 && $products->count() > 0)
            switchMarketplaceView('products');
        @endif
    </script>

</body>
</html>