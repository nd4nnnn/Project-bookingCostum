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