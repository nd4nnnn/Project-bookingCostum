{{-- Header Katalog, Search Bar, Filter 100+ Pcs & Switcher Tab --}}
<div class="space-y-5 mb-7">
    {{-- Baris 1: Judul + Filter & Switcher --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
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
                <a href="{{ route('landing') }}#katalog-studio"
                    class="px-3.5 py-2 rounded-lg bg-[#131514] border border-[#262B29] hover:border-[#29B373] text-xs text-[#29B373] font-semibold transition">
                    &times; Reset
                </a>
            @endif
        </div>
    </div>

    {{-- Baris 2: Form Search + Pencarian Cepat (langsung ke halaman /cari) --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <form method="GET" action="{{ route('marketplace.search') }}"
            class="flex-1 flex flex-col sm:flex-row gap-2 p-1.5 rounded-2xl bg-[#131514] border border-[#262B29] focus-within:border-[#29B373]/70 transition max-w-2xl">
            <div class="relative flex-1 flex items-center">
                <svg class="w-4 h-4 text-[#6E7572] ml-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari studio, produk kaos, kota, atau tinta (mis: Bandung, Plastisol)..."
                    class="w-full px-3 py-2.5 bg-transparent text-xs sm:text-sm text-[#F5F7F6] placeholder-[#6E7572] focus:outline-none">
            </div>
            <button type="submit"
                class="px-5 py-2.5 rounded-xl bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] font-bold text-xs sm:text-sm transition cursor-pointer shrink-0">
                Cari Sekarang
            </button>
        </form>

        {{-- Filter Cepat --}}
        <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
            <span class="text-[11px] text-[#6E7572] mr-1">Pencarian cepat:</span>
            @foreach (['Bandung', 'Jakarta', 'Surabaya', 'Plastisol', 'DTF'] as $quick)
                <a href="{{ route('marketplace.search', ['search' => $quick]) }}"
                    class="px-2.5 py-1 rounded-lg bg-[#131514] hover:bg-[#191C1B] border {{ request('search') === $quick ? 'border-[#29B373] text-[#29B373]' : 'border-[#222625] text-[#A3AAA7] hover:border-[#29B373]/40 hover:text-[#F5F7F6]' }} text-[11px] font-medium transition">
                    {{ $quick }}
                </a>
            @endforeach
        </div>
    </div>
</div>