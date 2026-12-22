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