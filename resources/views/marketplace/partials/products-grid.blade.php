{{-- VIEW 2: GRID PRODUK JADI (GAMBAR BERSIH, INFO & DISKON DI BAWAH) --}}
<div id="gridViewProducts" class="hidden grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2.5 sm:gap-5">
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
            class="product-card-item bg-[#131514] border {{ $isProductTop450 ? 'border-[#29B373] ring-1 ring-[#29B373]/40 shadow-xl shadow-[#29B373]/10' : ($isProductFeatured200 ? 'border-[#29B373]/55 shadow-lg shadow-[#29B373]/5' : 'border-[#222625] hover:border-[#343B38]') }} rounded-xl sm:rounded-2xl overflow-hidden flex flex-col justify-between transition duration-300 group">
            <div>
                {{-- Gambar Produk Bersih --}}
                <div class="relative aspect-square sm:aspect-auto sm:h-52 bg-[#0D0E0E] border-b border-[#222625] overflow-hidden">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                        class="w-full h-full object-cover group-hover:scale-[1.04] transition duration-500">
                </div>

                {{-- Area Deskripsi: Nama Toko, Nama Produk, Bahan, Stok & Terjual --}}
                <div class="p-2.5 sm:p-4 space-y-1.5 sm:space-y-2">
                    <a href="{{ route('shops.show', $prodShop->slug) }}"
                        class="inline-flex items-center gap-1 text-[9px] sm:text-[11px] font-semibold text-[#8E9491] hover:text-[#29B373] transition max-w-full">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#29B373] shrink-0"></span>
                        <span class="truncate">{{ $prodShop->name }} &bull; {{ $prodShop->city }}</span>
                    </a>

                    <h3 class="text-[11px] sm:text-sm font-bold text-[#F5F7F6] group-hover:text-[#29B373] transition line-clamp-2 leading-snug">
                        {{ $product->name }}
                    </h3>

                    {{-- Badge Partner & Bahan/Kategori --}}
                    <div class="flex flex-wrap items-center gap-1">
                        @if ($isProductTop450)
                            <span class="px-1.5 py-0.5 rounded bg-gradient-to-r from-amber-300 to-yellow-500 text-[#0B0C0C] text-[8px] sm:text-[9px] font-extrabold uppercase tracking-wider">
                                &#9733; Top Partner
                            </span>
                        @elseif ($isProductFeatured200)
                            <span class="px-1.5 py-0.5 rounded bg-[#29B373] text-[#0B0C0C] text-[8px] sm:text-[9px] font-extrabold uppercase tracking-wider">
                                &#10003; Verified
                            </span>
                        @endif

                        @if ($product->category)
                            <span class="px-1.5 py-0.5 rounded bg-[#0D0E0E] border border-[#262B29] text-[9px] sm:text-[10px] font-semibold text-[#C8CECB]">
                                {{ $product->category }}
                            </span>
                        @endif
                    </div>

                    {{-- Info Stok & Terjual --}}
                    <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-[9px] sm:text-[11px] text-[#8E9491] tabular-nums">
                        <span>Stok: <strong class="text-[#C8CECB]">{{ $product->stock }}</strong></span>
                        <span>&bull;</span>
                        <span class="{{ $isProd100Plus ? 'text-[#7CE5B2] font-bold' : '' }}">
                            {{ $isProd100Plus ? '🔥 ' : '' }}{{ number_format($prodSoldPcs, 0, ',', '.') }} terjual
                        </span>
                    </div>
                </div>
            </div>

            {{-- Harga (dengan diskon di samping harga coret) & Tombol Pesan --}}
            <div class="px-2.5 py-2 sm:px-4 sm:py-3.5 bg-[#0F1110] border-t border-[#222625] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div class="min-w-0">
                    @if ($prodDiscount > 0)
                        <div class="flex items-center gap-1.5 mb-0.5">
                            <span class="text-[9px] sm:text-[10px] text-[#6E7572] line-through tabular-nums leading-none">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </span>
                            <span class="px-1 py-0.5 rounded bg-[#C75D5D]/20 text-[#F2A6A6] text-[8px] sm:text-[9px] font-extrabold leading-none">
                                -{{ $prodDiscount }}%
                            </span>
                        </div>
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
                    class="w-full sm:w-auto px-2.5 py-1.5 sm:px-3.5 sm:py-2 rounded-lg sm:rounded-xl {{ $isProductPartner ? 'bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C]' : 'bg-[#F5F7F6] hover:bg-[#29B373] text-[#0B0C0C]' }} text-[10px] sm:text-[11px] font-extrabold transition shrink-0 cursor-pointer text-center">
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