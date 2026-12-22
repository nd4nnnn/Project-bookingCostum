@extends('owner.layouts.app')

@section('title', 'Upgrade Lapak')

@section('content')
    @php
        $isNotExpired = !$shop->partner_expires_at || $shop->partner_expires_at >= now()->toDateString();
        $isFeaturedActive = $shop->partner_tier === 'featured_300' && $isNotExpired;
        $isTopActive = $shop->partner_tier === 'top_750' && $isNotExpired;
        $expiresLabel = $shop->partner_expires_at
            ? \Carbon\Carbon::parse($shop->partner_expires_at)->translatedFormat('d M Y')
            : 'Aktif';

        $productTier = $shop->product_partner_tier ?? null;
        $productExpiresAt = $shop->product_partner_expires_at ?? null;
        $isProductNotExpired = !$productExpiresAt || $productExpiresAt >= now()->toDateString();
        $isProductFeaturedActive = $productTier === 'product_featured_200' && $isProductNotExpired;
        $isProductTopActive = $productTier === 'product_top_450' && $isProductNotExpired;
        $productExpiresLabel = $productExpiresAt
            ? \Carbon\Carbon::parse($productExpiresAt)->translatedFormat('d M Y')
            : 'Aktif';
    @endphp

    <div class="space-y-10">
        <div>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#29B373]">SEWA LAPAK STRATEGIS</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight mt-1">Upgrade Etalase Toko &amp; Produk</h1>
            <p class="text-xs sm:text-sm text-[#8E9491] mt-1">
                Pilih paket promosi terpisah sesuai kebutuhan: naikkan visibilitas <strong class="text-[#F5F7F6]">Toko Studio Sablon</strong> atau dorong penjualan <strong class="text-[#F5F7F6]">Produk Jadi</strong> di halaman utama InkVibe.
            </p>
        </div>

        {{-- Bagian 1: Langganan Etalase Toko Studio --}}
        <div class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2 border-b border-[#1E2220]">
                <div>
                    <h2 class="text-lg font-extrabold text-[#F5F7F6]">1. Langganan Etalase Toko Studio</h2>
                    <p class="text-xs text-[#8E9491] mt-0.5">Khusus menaikkan posisi &amp; tampilan kartu studio jasa sablon Anda di tab <strong class="text-[#F5F7F6]">Toko Studio</strong>.</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-[#181C1A] border border-[#262B29] text-[11px] font-bold text-[#C8CECB] self-start">
                    Tab Toko Studio
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Toko Paket 1: Rp300.000 / bulan --}}
                <div class="bg-[#131514] border {{ $isFeaturedActive ? 'border-[#29B373]/60' : 'border-[#222625]' }} rounded-2xl p-6 flex flex-col justify-between space-y-6">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-3 py-1 rounded-full bg-[#1C211F] border border-[#2C3330] text-xs font-bold text-[#C8CECB]">
                                Verified Priority Toko
                            </span>
                            @if ($isFeaturedActive)
                                <span class="px-2.5 py-1 rounded-full bg-[#29B373]/15 border border-[#29B373]/40 text-[11px] font-extrabold text-[#29B373]">
                                    &#10003; Aktif s/d {{ $expiresLabel }}
                                </span>
                            @endif
                        </div>

                        <div>
                            <p class="text-3xl font-extrabold">Rp 300.000 <span class="text-xs font-normal text-[#8E9491]">/ bulan</span></p>
                            <p class="text-xs text-[#8E9491] mt-1">Cocok untuk studio sablon yang ingin tampil lebih atas dari studio reguler.</p>
                        </div>

                        <ul class="space-y-2.5 text-xs text-[#C8CECB] pt-3 border-t border-[#1E2220]">
                            <li>&#10003; Posisi prioritas di atas studio reguler</li>
                            <li>&#10003; Badge <strong class="text-[#F5F7F6]">Verified Partner</strong> di kartu studio</li>
                            <li>&#10003; Tampil di rekomendasi pencarian kota</li>
                        </ul>
                    </div>

                    @if ($isTopActive)
                        <div class="w-full py-3 px-4 rounded-xl bg-[#181C1A] border border-[#262B29] text-center text-xs font-semibold text-[#7C8380]">
                            Sudah Termasuk dalam Paket Top Toko #1
                        </div>
                    @elseif ($isFeaturedActive)
                        <button type="button"
                            onclick="openUpgradeModal('featured_300', 'Etalase Toko Studio', 'Perpanjang Verified Priority Toko (+1 Bulan)', 'Rp 300.000 / bulan')"
                            class="w-full py-3 rounded-xl bg-[#1A1E1C] hover:bg-[#242927] border border-[#29B373]/40 text-[#29B373] text-xs font-extrabold transition cursor-pointer">
                            Perpanjang Paket Toko (+1 Bulan &mdash; Rp300rb)
                        </button>
                    @else
                        <button type="button"
                            onclick="openUpgradeModal('featured_300', 'Etalase Toko Studio', 'Verified Priority Toko', 'Rp 300.000 / bulan')"
                            class="w-full py-3 rounded-xl bg-[#1A1E1C] hover:bg-[#242927] border border-[#2E3532] text-[#F5F7F6] text-xs font-extrabold transition cursor-pointer">
                            {{ $shop->partner_tier === 'pending_featured_300' ? 'Menunggu Konfirmasi Admin (Kirim Ulang WA)' : 'Sewa Priority Toko (Rp300rb/bln)' }}
                        </button>
                    @endif
                </div>

                {{-- Toko Paket 2: Rp750.000 / bulan --}}
                <div class="bg-gradient-to-b from-[#17201C] to-[#131514] border border-[#29B373]/60 rounded-2xl p-6 flex flex-col justify-between space-y-6 relative shadow-xl shadow-[#29B373]/5">
                    @if ($isTopActive)
                        <span class="absolute top-5 right-5 px-3 py-1 rounded-full bg-[#29B373]/20 border border-[#29B373]/50 text-[#29B373] text-[10px] font-extrabold uppercase">
                            &#10003; Paket Aktif (1 Bulan)
                        </span>
                    @else
                        <span class="absolute top-5 right-5 px-3 py-1 rounded-full bg-[#29B373] text-[#0B0C0C] text-[10px] font-extrabold uppercase">
                            Slot Paling Strategis
                        </span>
                    @endif

                    <div class="space-y-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-3 py-1 rounded-full bg-[#29B373]/15 border border-[#29B373]/40 text-xs font-bold text-[#29B373]">
                                &#9733; Top Verified Partner Toko
                            </span>
                        </div>

                        <div>
                            <p class="text-3xl font-extrabold text-[#F5F7F6]">Rp 750.000 <span class="text-xs font-normal text-[#8E9491]">/ bulan</span></p>
                            @if ($isTopActive)
                                <p class="text-xs font-semibold text-[#29B373] mt-1">
                                    Masa aktif berlaku hingga {{ $expiresLabel }}
                                </p>
                            @else
                                <p class="text-xs text-[#C8CECB] mt-1">Lapak etalase #1 khusus jasa sablon untuk incar orderan besar brand clothing &amp; event.</p>
                            @endif
                        </div>

                        <ul class="space-y-2.5 text-xs text-[#E2E6E4] pt-3 border-t border-[#222B27]">
                            <li>&#10003; <strong class="text-[#29B373]">Pinned Posisi Teratas (#1)</strong> di halaman Toko Studio</li>
                            <li>&#10003; Bingkai highlight hijau eksklusif pada kartu studio</li>
                            <li>&#10003; Badge emas <strong class="text-[#F5F7F6]">Top Verified Partner</strong> di kartu toko</li>
                        </ul>
                    </div>

                    @if ($isTopActive)
                        <button type="button"
                            onclick="openUpgradeModal('top_750', 'Etalase Toko Studio', 'Perpanjang Top Verified Partner Toko #1 (+1 Bulan)', 'Rp 750.000 / bulan')"
                            class="w-full py-3 rounded-xl bg-[#1A2420] hover:bg-[#22302A] border border-[#29B373]/50 text-[#29B373] text-xs font-extrabold transition cursor-pointer">
                            Perpanjang Paket Toko (+1 Bulan &mdash; Rp750rb)
                        </button>
                    @else
                        <button type="button"
                            onclick="openUpgradeModal('top_750', 'Etalase Toko Studio', 'Top Verified Partner Toko #1', 'Rp 750.000 / bulan')"
                            class="w-full py-3 rounded-xl bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] text-xs font-extrabold transition cursor-pointer">
                            {{ $shop->partner_tier === 'pending_top_750' ? 'Menunggu Konfirmasi Admin (Kirim Ulang WA)' : 'Ambil Slot #1 Top Toko (Rp750rb/bln)' }}
                        </button>
                    @endif
                </div>
            </div>
        </div>

        {{-- Bagian 2: Langganan Etalase Produk Jadi --}}
        <div class="space-y-4 pt-2">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2 border-b border-[#1E2220]">
                <div>
                    <h2 class="text-lg font-extrabold text-[#F5F7F6]">2. Langganan Etalase Produk Jadi</h2>
                    <p class="text-xs text-[#8E9491] mt-0.5">Khusus menaikkan posisi &amp; tampilan katalog baju siap jual Anda di tab <strong class="text-[#F5F7F6]">Produk Jadi</strong>.</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-[#29B373]/15 border border-[#29B373]/35 text-[11px] font-bold text-[#29B373] self-start">
                    Tab Produk Jadi
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Produk Paket 1: Rp200.000 / bulan --}}
                <div class="bg-[#131514] border {{ $isProductFeaturedActive ? 'border-[#29B373]/60' : 'border-[#222625]' }} rounded-2xl p-6 flex flex-col justify-between space-y-6">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-3 py-1 rounded-full bg-[#1C211F] border border-[#2C3330] text-xs font-bold text-[#C8CECB]">
                                Verified Priority Produk
                            </span>
                            @if ($isProductFeaturedActive)
                                <span class="px-2.5 py-1 rounded-full bg-[#29B373]/15 border border-[#29B373]/40 text-[11px] font-extrabold text-[#29B373]">
                                    &#10003; Aktif s/d {{ $productExpiresLabel }}
                                </span>
                            @endif
                        </div>

                        <div>
                            <p class="text-3xl font-extrabold">Rp 200.000 <span class="text-xs font-normal text-[#8E9491]">/ bulan</span></p>
                            <p class="text-xs text-[#8E9491] mt-1">Cocok untuk mendorong katalog kaos siap jual agar lebih sering dilihat pembeli.</p>
                        </div>

                        <ul class="space-y-2.5 text-xs text-[#C8CECB] pt-3 border-t border-[#1E2220]">
                            <li>&#10003; Posisi prioritas di atas produk reguler</li>
                            <li>&#10003; Badge <strong class="text-[#F5F7F6]">Verified Product</strong> di kartu katalog</li>
                            <li>&#10003; Prioritas tampil di filter &amp; pencarian produk</li>
                        </ul>
                    </div>

                    @if ($isProductTopActive)
                        <div class="w-full py-3 px-4 rounded-xl bg-[#181C1A] border border-[#262B29] text-center text-xs font-semibold text-[#7C8380]">
                            Sudah Termasuk dalam Paket Top Produk #1
                        </div>
                    @elseif ($isProductFeaturedActive)
                        <button type="button"
                            onclick="openUpgradeModal('product_featured_200', 'Etalase Produk Jadi', 'Perpanjang Verified Priority Produk (+1 Bulan)', 'Rp 200.000 / bulan')"
                            class="w-full py-3 rounded-xl bg-[#1A1E1C] hover:bg-[#242927] border border-[#29B373]/40 text-[#29B373] text-xs font-extrabold transition cursor-pointer">
                            Perpanjang Paket Produk (+1 Bulan &mdash; Rp200rb)
                        </button>
                    @else
                        <button type="button"
                            onclick="openUpgradeModal('product_featured_200', 'Etalase Produk Jadi', 'Verified Priority Produk', 'Rp 200.000 / bulan')"
                            class="w-full py-3 rounded-xl bg-[#1A1E1C] hover:bg-[#242927] border border-[#2E3532] text-[#F5F7F6] text-xs font-extrabold transition cursor-pointer">
                            {{ $productTier === 'pending_product_featured_200' ? 'Menunggu Konfirmasi Admin (Kirim Ulang WA)' : 'Sewa Priority Produk (Rp200rb/bln)' }}
                        </button>
                    @endif
                </div>

                {{-- Produk Paket 2: Rp450.000 / bulan --}}
                <div class="bg-gradient-to-b from-[#17201C] to-[#131514] border border-[#29B373]/60 rounded-2xl p-6 flex flex-col justify-between space-y-6 relative shadow-xl shadow-[#29B373]/5">
                    @if ($isProductTopActive)
                        <span class="absolute top-5 right-5 px-3 py-1 rounded-full bg-[#29B373]/20 border border-[#29B373]/50 text-[#29B373] text-[10px] font-extrabold uppercase">
                            &#10003; Paket Aktif (1 Bulan)
                        </span>
                    @else
                        <span class="absolute top-5 right-5 px-3 py-1 rounded-full bg-[#29B373] text-[#0B0C0C] text-[10px] font-extrabold uppercase">
                            Etalase Produk #1
                        </span>
                    @endif

                    <div class="space-y-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-3 py-1 rounded-full bg-[#29B373]/15 border border-[#29B373]/40 text-xs font-bold text-[#29B373]">
                                &#9733; Top Product Partner
                            </span>
                        </div>

                        <div>
                            <p class="text-3xl font-extrabold text-[#F5F7F6]">Rp 450.000 <span class="text-xs font-normal text-[#8E9491]">/ bulan</span></p>
                            @if ($isProductTopActive)
                                <p class="text-xs font-semibold text-[#29B373] mt-1">
                                    Masa aktif berlaku hingga {{ $productExpiresLabel }}
                                </p>
                            @else
                                <p class="text-xs text-[#C8CECB] mt-1">Kunci baris paling atas di tab Produk Jadi untuk memaksimalkan checkout produk siap pakai.</p>
                            @endif
                        </div>

                        <ul class="space-y-2.5 text-xs text-[#E2E6E4] pt-3 border-t border-[#222B27]">
                            <li>&#10003; <strong class="text-[#29B373]">Pinned Posisi Teratas (#1)</strong> di halaman Produk Jadi</li>
                            <li>&#10003; Bingkai highlight hijau eksklusif pada kartu produk</li>
                            <li>&#10003; Badge emas <strong class="text-[#F5F7F6]">Top Product Partner</strong> di kartu produk</li>
                        </ul>
                    </div>

                    @if ($isProductTopActive)
                        <button type="button"
                            onclick="openUpgradeModal('product_top_450', 'Etalase Produk Jadi', 'Perpanjang Top Product Partner #1 (+1 Bulan)', 'Rp 450.000 / bulan')"
                            class="w-full py-3 rounded-xl bg-[#1A2420] hover:bg-[#22302A] border border-[#29B373]/50 text-[#29B373] text-xs font-extrabold transition cursor-pointer">
                            Perpanjang Paket Produk (+1 Bulan &mdash; Rp450rb)
                        </button>
                    @else
                        <button type="button"
                            onclick="openUpgradeModal('product_top_450', 'Etalase Produk Jadi', 'Top Product Partner #1', 'Rp 450.000 / bulan')"
                            class="w-full py-3 rounded-xl bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] text-xs font-extrabold transition cursor-pointer">
                            {{ $productTier === 'pending_product_top_450' ? 'Menunggu Konfirmasi Admin (Kirim Ulang WA)' : 'Ambil Slot #1 Top Produk (Rp450rb/bln)' }}
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection