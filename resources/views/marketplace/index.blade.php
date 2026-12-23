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

    @include('marketplace.partials.navbar')
    @include('marketplace.partials.hero')

    @php
        $todayStr = now()->toDateString();
        $minBestSellerPcs = 100;

        $shopSoldMap = $shopSoldMap ?? [];
        $productSoldMap = $productSoldMap ?? [];

        $sortedShops = $shops;
        $sortedProducts = $products;
    @endphp

    <main id="katalog-studio" class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-12 sm:py-16 space-y-16">

        {{-- SEARCH BAR RINGKAS (LANGSUNG KE HALAMAN /cari) --}}
        <div class="bg-[#131514]/80 border border-[#222625] rounded-2xl p-3 sm:p-4 backdrop-blur-sm shadow-xl shadow-black/25 space-y-3">
            <form method="GET" action="{{ route('marketplace.search') }}"
                class="flex flex-col sm:flex-row gap-2 p-1.5 rounded-xl bg-[#0D0E0E] border border-[#262B29] focus-within:border-[#29B373]/80 focus-within:ring-2 focus-within:ring-[#29B373]/15 transition">
                <div class="relative flex-1 flex items-center">
                    <svg class="w-4 h-4 text-[#6E7572] ml-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari studio, produk kaos, kota, atau tinta (mis: Bandung, Plastisol)..."
                        class="w-full px-3 py-2.5 bg-transparent text-xs sm:text-sm text-[#F5F7F6] placeholder-[#6E7572] focus:outline-none">
                </div>
                <button type="submit"
                    class="px-6 py-2.5 rounded-lg bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] font-extrabold text-xs sm:text-sm transition cursor-pointer shrink-0 shadow-md shadow-[#29B373]/15">
                    Cari Sekarang
                </button>
            </form>

            <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 px-1">
                <span class="text-[11px] font-medium text-[#6E7572] mr-1">Pencarian cepat:</span>
                @foreach (['Bandung', 'Jakarta', 'Surabaya', 'Plastisol', 'DTF'] as $quick)
                    <a href="{{ route('marketplace.search', ['search' => $quick]) }}"
                        class="px-3 py-1 rounded-full bg-[#0D0E0E] hover:bg-[#191C1B] border border-[#222625] hover:border-[#29B373]/45 text-[#A3AAA7] hover:text-[#29B373] text-[11px] font-medium transition">
                        {{ $quick }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- PREVIEW 1: REKOMENDASI TOKO STUDIO (3 KARTU TERATAS) --}}
        <section>
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-7 pb-4 border-b border-[#1E2220]">
                <div>
                    <div class="inline-flex items-center gap-2 text-[11px] font-extrabold uppercase tracking-[0.14em] text-[#29B373] mb-1.5">
                        <span class="w-4 h-0.5 rounded-full bg-[#29B373]"></span>
                        <span>Mitra Teratas</span>
                    </div>
                    <h2 class="text-xl sm:text-2xl lg:text-3xl font-extrabold tracking-tight text-[#F5F7F6]">
                        Rekomendasi Toko Studio
                    </h2>
                    <p class="text-xs sm:text-sm text-[#8E9491] mt-1">
                        3 studio teratas berdasarkan <span class="text-[#29B373] font-semibold">Partner &amp; Total Pcs Terjual</span>
                    </p>
                </div>

                <a href="{{ route('marketplace.search') }}"
                    class="self-start sm:self-auto px-4 py-2 rounded-full bg-[#131514] hover:bg-[#29B373] border border-[#262B29] hover:border-[#29B373] text-xs font-bold text-[#F5F7F6] hover:text-[#0B0C0C] transition shrink-0">
                    Lihat Semua ({{ $sortedShops->count() }})
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                @forelse ($sortedShops->take(3) as $shop)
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

                    <div class="bg-[#131514] border {{ $isShopTop750 ? 'border-[#29B373] ring-1 ring-[#29B373]/35 shadow-xl shadow-[#29B373]/10' : ($isShopFeatured300 ? 'border-[#29B373]/55 shadow-lg shadow-[#29B373]/5' : 'border-[#222625] hover:border-[#343B38]') }} rounded-2xl overflow-hidden flex flex-col justify-between transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-black/40 group">
                        <div>
                            <div class="relative h-48 bg-[#0D0E0E] border-b border-[#222625] overflow-hidden flex items-center justify-center">
                                @if ($cover)
                                    <img src="{{ asset('storage/' . $cover) }}" alt="{{ $shop->name }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500 ease-out">
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#0B0C0C]/85 via-[#0B0C0C]/15 to-transparent"></div>
                                @else
                                    <span class="text-sm font-extrabold tracking-[0.24em] text-[#3A403D] px-4 text-center">{{ strtoupper($shop->name) }}</span>
                                @endif

                                <div class="absolute top-3 left-3 flex flex-wrap items-center gap-1.5 max-w-[68%]">
                                    <span class="px-2.5 py-1 rounded-full bg-[#0B0C0C]/85 backdrop-blur-md border border-[#262B29] text-[10px] font-semibold text-[#F5F7F6]">
                                        {{ $shop->city }}
                                    </span>

                                    @if ($isShopTop750)
                                        <span class="px-2.5 py-1 rounded-full bg-gradient-to-r from-amber-300 to-yellow-500 text-[#0B0C0C] text-[10px] font-extrabold uppercase tracking-wider shadow">
                                            &#9733; Top Verified Partner
                                        </span>
                                    @elseif ($isShopFeatured300)
                                        <span class="px-2.5 py-1 rounded-full bg-[#29B373] text-[#0B0C0C] text-[10px] font-extrabold uppercase tracking-wider">
                                            &#10003; Verified Partner
                                        </span>
                                    @endif
                                </div>

                                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-[#0B0C0C]/85 backdrop-blur-md border border-[#29B373]/40 text-[10px] font-bold text-[#29B373] tabular-nums">
                                    {{ $shop->default_daily_quota }} pcs/hari
                                </span>

                                <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#0B0C0C]/85 backdrop-blur-md border border-[#222625] text-[10px] font-medium text-[#C8CECB]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#29B373] animate-pulse"></span>
                                        <span>Jadwal Aktif</span>
                                    </div>

                                    <div class="px-2.5 py-1 rounded-full {{ $is100Plus ? 'bg-[#29B373]/20 border border-[#29B373]/50 text-[#7CE5B2] font-bold' : 'bg-[#0B0C0C]/85 border border-[#222625] text-[#9AA19E]' }} backdrop-blur-md text-[10px] tabular-nums">
                                        {{ $is100Plus ? '🔥 ' : '' }}Terjual {{ number_format($soldPcs, 0, ',', '.') }} pcs
                                    </div>
                                </div>
                            </div>

                            <div class="p-5">
                                <div class="flex items-start justify-between gap-2">
                                    <h3 class="text-base font-extrabold text-[#F5F7F6] group-hover:text-[#29B373] transition line-clamp-1">
                                        {{ $shop->name }}
                                    </h3>
                                    @if ($is100Plus)
                                        <span class="px-2 py-0.5 rounded-md bg-amber-400/15 border border-amber-400/30 text-[10px] font-extrabold text-amber-300 shrink-0">100+ Pcs</span>
                                    @elseif ($isTopPartner)
                                        <span class="px-2 py-0.5 rounded-md bg-[#29B373]/10 border border-[#29B373]/25 text-[10px] font-bold text-[#29B373] shrink-0">Prioritas</span>
                                    @endif
                                </div>

                                <p class="text-xs text-[#8E9491] mt-2 line-clamp-2 leading-relaxed">
                                    {{ $shop->description }}
                                </p>

                                <div class="flex flex-wrap gap-1.5 mt-4">
                                    @foreach ($shop->printTypes->take(3) as $pt)
                                        <span class="px-2.5 py-1 rounded-lg bg-[#0D0E0E] border border-[#242927] text-[11px] font-medium text-[#B5BCB9]">
                                            {{ $pt->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="px-5 py-4 bg-[#0F1110] border-t border-[#222625] flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <span class="text-[10px] font-medium uppercase tracking-wider text-[#7C8380]">Mulai Dari</span>
                                    @if ($discountPercent > 0 && $startingPrice > 0)
                                        <span class="px-1.5 py-0.5 rounded bg-[#C75D5D]/15 border border-[#C75D5D]/30 text-[#F2A6A6] text-[9px] font-extrabold">
                                            -{{ $discountPercent }}%
                                        </span>
                                    @endif
                                </div>

                                @if ($discountPercent > 0 && $startingPrice > 0)
                                    <span class="block text-[11px] text-[#6E7572] line-through tabular-nums mt-0.5 leading-none">
                                        Rp {{ number_format($startingPrice, 0, ',', '.') }}
                                    </span>
                                @endif

                                <span class="block text-sm font-extrabold {{ $discountPercent > 0 ? 'text-[#29B373]' : 'text-[#F5F7F6]' }} tabular-nums mt-0.5">
                                    Rp {{ number_format($finalPrice, 0, ',', '.') }} <span class="text-[11px] font-normal text-[#8E9491]">/pcs</span>
                                </span>
                            </div>

                            <a href="{{ route('shops.show', $shop->slug) }}"
                                class="px-4 py-2.5 rounded-xl {{ $isTopPartner ? 'bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] shadow-md shadow-[#29B373]/15' : 'bg-[#F5F7F6] hover:bg-[#29B373] text-[#0B0C0C]' }} text-xs font-extrabold transition shrink-0">
                                Cek &amp; Booking
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-[#131514] border border-dashed border-[#2A2F2D] rounded-2xl p-12 text-center">
                        <p class="text-base font-bold text-[#F5F7F6]">Belum ada studio tersedia</p>
                        <p class="text-xs text-[#8E9491] mt-1">Silakan cek kembali beberapa saat lagi.</p>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- PREVIEW 2: PRODUK JADI TERLARIS (4 KARTU, 2 KOLOM DI MOBILE) --}}
        <section>
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-7 pb-4 border-b border-[#1E2220]">
                <div>
                    <div class="inline-flex items-center gap-2 text-[11px] font-extrabold uppercase tracking-[0.14em] text-[#29B373] mb-1.5">
                        <span class="w-4 h-0.5 rounded-full bg-[#29B373]"></span>
                        <span>Siap Order</span>
                    </div>
                    <h2 class="text-xl sm:text-2xl lg:text-3xl font-extrabold tracking-tight text-[#F5F7F6]">
                        Produk Jadi Terlaris
                    </h2>
                    <p class="text-xs sm:text-sm text-[#8E9491] mt-1">
                        4 produk teratas paling banyak diminati dari mitra studio kami.
                    </p>
                </div>

                <a href="{{ route('marketplace.search') }}"
                    class="self-start sm:self-auto px-4 py-2 rounded-full bg-[#131514] hover:bg-[#29B373] border border-[#262B29] hover:border-[#29B373] text-xs font-bold text-[#F5F7F6] hover:text-[#0B0C0C] transition shrink-0">
                    Lihat Semua ({{ $sortedProducts->count() }})
                </a>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
                @forelse ($sortedProducts->take(4) as $product)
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

                    <div class="bg-[#131514] border {{ $isProductTop450 ? 'border-[#29B373] ring-1 ring-[#29B373]/35 shadow-xl shadow-[#29B373]/10' : ($isProductFeatured200 ? 'border-[#29B373]/55 shadow-lg shadow-[#29B373]/5' : 'border-[#222625] hover:border-[#343B38]') }} rounded-xl sm:rounded-2xl overflow-hidden flex flex-col justify-between transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-black/40 group">
                        <div>
                            <div class="relative aspect-square sm:aspect-auto sm:h-52 bg-[#0D0E0E] border-b border-[#222625] overflow-hidden">
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500 ease-out">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0B0C0C]/70 via-transparent to-transparent"></div>

                                <div class="absolute top-2 left-2 sm:top-3 sm:left-3 flex flex-col items-start gap-1 max-w-[78%]">
                                    @if ($isProductTop450)
                                        <span class="px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full bg-gradient-to-r from-amber-300 to-yellow-500 text-[#0B0C0C] text-[8px] sm:text-[10px] font-extrabold uppercase tracking-wider shadow truncate max-w-full">
                                            &#9733; Top Partner
                                        </span>
                                    @elseif ($isProductFeatured200)
                                        <span class="px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full bg-[#29B373] text-[#0B0C0C] text-[8px] sm:text-[10px] font-extrabold uppercase tracking-wider truncate max-w-full">
                                            &#10003; Verified
                                        </span>
                                    @endif

                                    @if ($product->category)
                                        <span class="px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full bg-[#0B0C0C]/85 backdrop-blur-md border border-[#262B29] text-[8px] sm:text-[10px] font-semibold text-[#F5F7F6] truncate max-w-full">
                                            {{ $product->category }}
                                        </span>
                                    @endif
                                </div>

                                @if ($prodDiscount > 0)
                                    <span class="absolute top-2 right-2 sm:top-3 sm:right-3 px-1.5 py-0.5 sm:px-2 sm:py-0.5 rounded-full bg-[#C75D5D] text-[#F5F7F6] text-[9px] sm:text-[10px] font-extrabold shadow">
                                        -{{ $prodDiscount }}%
                                    </span>
                                @endif

                                <div class="absolute bottom-2 left-2 right-2 sm:bottom-2.5 sm:left-3 sm:right-3 flex items-center justify-between gap-1">
                                    <span class="px-2 py-0.5 rounded-full bg-[#0B0C0C]/85 backdrop-blur-md border border-[#222625] text-[8px] sm:text-[10px] font-medium text-[#C8CECB] tabular-nums">
                                        Stok: {{ $product->stock }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded-full {{ $isProd100Plus ? 'bg-[#29B373]/20 border border-[#29B373]/50 text-[#7CE5B2] font-bold' : 'bg-[#0B0C0C]/85 border border-[#222625] text-[#9AA19E]' }} backdrop-blur-md text-[8px] sm:text-[10px] tabular-nums truncate">
                                        {{ $isProd100Plus ? '🔥 ' : '' }}{{ number_format($prodSoldPcs, 0, ',', '.') }} terjual
                                    </span>
                                </div>
                            </div>

                            <div class="p-3 sm:p-4 space-y-1.5 sm:space-y-2">
                                <a href="{{ route('shops.show', $prodShop->slug) }}"
                                    class="inline-flex items-center gap-1.5 text-[9px] sm:text-[11px] font-semibold text-[#8E9491] hover:text-[#29B373] transition max-w-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#29B373] shrink-0"></span>
                                    <span class="truncate">{{ $prodShop->name }} &bull; {{ $prodShop->city }}</span>
                                </a>

                                <h3 class="text-xs sm:text-sm font-bold text-[#F5F7F6] group-hover:text-[#29B373] transition line-clamp-2 leading-snug">
                                    {{ $product->name }}
                                </h3>
                            </div>
                        </div>

                        <div class="px-3 py-2.5 sm:px-4 sm:py-3.5 bg-[#0F1110] border-t border-[#222625] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div class="min-w-0">
                                @if ($prodDiscount > 0)
                                    <span class="block text-[9px] sm:text-[10px] text-[#6E7572] line-through tabular-nums leading-none mb-0.5">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </span>
                                @endif
                                <span class="text-xs sm:text-sm font-extrabold text-[#29B373] tabular-nums">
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
                                class="w-full sm:w-auto px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg sm:rounded-xl {{ $isProductPartner ? 'bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C]' : 'bg-[#F5F7F6] hover:bg-[#29B373] text-[#0B0C0C]' }} text-[10px] sm:text-[11px] font-extrabold transition shrink-0 cursor-pointer text-center">
                                Pesan
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-[#131514] border border-dashed border-[#2A2F2D] rounded-2xl p-12 text-center">
                        <p class="text-base font-bold text-[#F5F7F6]">Belum ada produk kaos sablon tersedia</p>
                        <p class="text-xs text-[#8E9491] mt-1">Produk siap order dari mitra akan tampil di sini.</p>
                    </div>
                @endforelse
            </div>
        </section>

        @include('marketplace.partials.info-sections')
    </main>

    @include('marketplace.partials.product-modal')
    @include('marketplace.partials.footer')
    @include('marketplace.partials.scripts')

</body>
</html>