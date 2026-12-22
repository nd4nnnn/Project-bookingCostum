{{-- Hero Section (2 Kolom di Desktop, Stacked di Mobile) --}}
<section class="relative border-b border-[#1D201F] bg-[#0D0E0E] bg-grid-ink overflow-hidden">
    {{-- Ambient Emerald Glow --}}
    <div class="pointer-events-none absolute -top-28 right-0 w-[460px] h-[460px] rounded-full bg-[#29B373]/10 blur-[120px]"></div>
    <div class="pointer-events-none absolute -bottom-32 -left-20 w-[360px] h-[360px] rounded-full bg-[#29B373]/5 blur-[100px]"></div>

    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 py-12 sm:py-16 lg:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8 items-center">
            
            {{-- Kolom Kiri: Headline & Tombol CTA --}}
            <div class="lg:col-span-7">
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-[#F5F7F6] leading-[1.15]">
                    Booking Jadwal Sablon Custom <span class="text-[#29B373]">Tanpa Antre</span> &amp; Transparan.
                </h1>
                <p class="text-xs sm:text-base text-[#8E9491] max-w-2xl mt-4 leading-relaxed">
                    Bandingkan studio terkurasi di kotamu, hitung estimasi bahan &amp; tinta secara langsung, atau pilih produk kaos sablon siap order dari mitra studio.
                </p>

                {{-- Tombol CTA --}}
                <div class="flex flex-wrap items-center gap-3 mt-7">
                    <a href="#katalog-studio"
                        class="px-6 py-3 rounded-xl bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] font-bold text-xs sm:text-sm transition">
                        Jelajahi Studio &amp; Produk &darr;
                    </a>
                    <a href="#cara-kerja"
                        class="px-6 py-3 rounded-xl bg-[#131514] hover:bg-[#191C1B] border border-[#262B29] text-[#F5F7F6] font-semibold text-xs sm:text-sm transition">
                        Lihat Cara Kerja
                    </a>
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