<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $selectedProduct ? 'Pesan Produk: ' . $selectedProduct->name : 'Booking Produksi' }} — {{ $shop->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#0B0C0C] text-[#F5F7F6] min-h-screen flex flex-col">

    @php
        $pickedColor  = request('color', 'Hitam');
        $pickedSleeve = request('sleeve', 'Lengan Pendek');
        $pickedSize   = strtolower(request('size', 'm'));
        $pickedChest  = (int) request('chest', 100);
        $pickedLength = (int) request('length', 70);
        $pickedQty    = max(1, (int) request('qty', 1));

        $activeDiscount = $selectedProduct
            ? (int) ($selectedProduct->discount_percent ?? 0)
            : (int) ($shop->discount_percent ?? 0);

        $variantSummaryText = "Warna: {$pickedColor} | {$pickedSleeve} | Ukuran: " . strtoupper($pickedSize) . " (LD {$pickedChest}cm x PB {$pickedLength}cm) | Qty: {$pickedQty} pcs";
    @endphp

    {{-- Top Navbar --}}
    <header class="w-full border-b border-[#1D201F] bg-[#0B0C0C]/95 backdrop-blur sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('landing') }}" class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-[#29B373]/15 border border-[#29B373]/30 flex items-center justify-center text-[#29B373]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <span class="text-sm font-extrabold tracking-[0.22em] uppercase">{{ $shop->name }}</span>
            </a>

            <div class="flex items-center gap-3">
                <a href="{{ route('landing') }}" class="hidden sm:inline-block text-xs text-[#8E9491] hover:text-[#F5F7F6] transition mr-2">
                    &larr; Marketplace
                </a>

                @auth
                    <a href="{{ auth()->user()->role === 'customer' ? route('customer.dashboard') : route('landing') }}"
                        class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-lg bg-[#151817] border border-[#262B29] text-xs font-semibold">
                        <span class="w-2 h-2 rounded-full bg-[#29B373]"></span>
                        {{ auth()->user()->name }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-1.5 rounded-lg bg-[#F5F7F6] text-[#0B0C0C] text-xs font-bold">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Progress Stepper Atas --}}
    <div class="max-w-3xl w-full mx-auto px-4 pt-8 pb-2">
        <div class="flex items-center justify-between text-xs font-semibold">
            <div class="flex items-center gap-2.5 text-[#F5F7F6]">
                <span class="w-6 h-6 rounded-full bg-[#29B373]/20 border border-[#29B373] flex items-center justify-center">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#F5F7F6]"></span>
                </span>
                <span>1. Pilih Jadwal</span>
            </div>

            <div class="flex-1 h-[1px] bg-[#262B29] mx-4"></div>

            <div class="flex items-center gap-2.5 text-[#8E9491]">
                <span class="w-2.5 h-2.5 rounded-full bg-[#3A403D]"></span>
                <span>{{ $selectedProduct ? '2. Konfirmasi Varian' : '2. Detail & Desain' }}</span>
            </div>

            <div class="flex-1 h-[1px] bg-[#262B29] mx-4"></div>

            <div class="flex items-center gap-2.5 text-[#8E9491]">
                <span class="w-2.5 h-2.5 rounded-full bg-[#3A403D]"></span>
                <span>3. Konfirmasi &amp; WA</span>
            </div>
        </div>
    </div>

    {{-- Main 3-Column Booking Form --}}
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-8 py-8">
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-[#C75D5D]/15 border border-[#C75D5D]/40 text-xs text-[#F2A6A6]">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('orders.store', $shop->slug) }}" enctype="multipart/form-data"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            @csrf

            <input type="hidden" name="production_date" id="productionDateInput" value="{{ old('production_date') }}" required>
            <input type="hidden" name="order_mode" id="orderModeInput" value="{{ old('order_mode', 'preorder') }}">

            @if ($selectedProduct)
                <input type="hidden" name="product_id" value="{{ $selectedProduct->id }}">
                <input type="hidden" name="variant_detail" value="{{ $variantSummaryText }}">
                <input type="hidden" name="material_id" value="{{ $shop->materials->first()?->id }}">
                <input type="hidden" name="print_type_id" value="{{ $shop->printTypes->first()?->id }}">

                {{-- Hidden Qty otomatis sesuai pilihan dari Pop-Up (1 desain 1 ukuran) --}}
                @foreach (['s', 'm', 'l', 'xl', 'xxl'] as $sz)
                    <input type="hidden" name="qty_{{ $sz }}" id="qty_{{ $sz }}" value="{{ $sz === $pickedSize ? $pickedQty : 0 }}">
                @endforeach
            @endif

            {{-- KOLOM 1: 1. Pilih Tanggal Produksi / Pengiriman --}}
            <div class="lg:col-span-4 space-y-4">
                <h2 class="text-xl font-bold">
                    {{ $selectedProduct ? '1. Pilih Tanggal Pengiriman' : '1. Pilih Tanggal Produksi' }}
                </h2>

                <div class="bg-[#131514] border border-[#222625] rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-5">
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="changeMonth(-1)" class="w-7 h-7 rounded-lg bg-[#1A1E1C] hover:bg-[#242927] text-xs font-bold cursor-pointer">&lsaquo;</button>
                            <span id="calendarMonthLabel" class="text-sm font-bold min-w-[125px] text-center"></span>
                            <button type="button" onclick="changeMonth(1)" class="w-7 h-7 rounded-lg bg-[#1A1E1C] hover:bg-[#242927] text-xs font-bold cursor-pointer">&rsaquo;</button>
                        </div>
                        <span id="selectedDateBadge" class="text-xs font-semibold text-[#29B373]">Belum dipilih</span>
                    </div>

                    <div class="grid grid-cols-7 text-center text-[11px] font-semibold text-[#7C8380] mb-3">
                        <span>Mg</span><span>Sn</span><span>Sl</span><span>Rb</span><span>Km</span><span>Jm</span><span>Sb</span>
                    </div>

                    <div id="calendarGrid" class="grid grid-cols-7 gap-y-2 text-center text-xs"></div>

                    <div class="mt-5 pt-4 border-t border-[#1F2322] flex items-center gap-5 text-xs text-[#8E9491]">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#29B373]"></span>
                            <span>Tersedia</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#C75D5D]"></span>
                            <span>Penuh / Lewat</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KOLOM 2: 2. Detail Pesanan --}}
            <div class="lg:col-span-5 space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-xl font-bold">2. Detail Pesanan</h2>
                    @if ($selectedProduct)
                    @endif
                </div>

                @if ($selectedProduct)
                    {{-- MODE A: PESAN PRODUK JADI (SUDAH DIPILIH DARI POP-UP, TANPA INPUT ULANG UKURAN/QTY) --}}
                    <div class="p-4 rounded-2xl bg-[#131514] border border-[#29B373]/40 space-y-3">
                        <div class="flex items-center gap-4">
                            <img src="{{ asset('storage/' . $selectedProduct->image) }}" alt="{{ $selectedProduct->name }}"
                                class="w-20 h-20 rounded-xl object-cover border border-[#262B29] shrink-0">
                            <div class="min-w-0 flex-1">
                                <span class="inline-block px-2 py-0.5 rounded bg-[#29B373]/15 text-[#29B373] text-[10px] font-extrabold uppercase tracking-wider">
                                    Produk Siap Order
                                </span>
                                <h3 class="text-sm sm:text-base font-extrabold text-[#F5F7F6] mt-1 truncate">
                                    {{ $selectedProduct->name }}
                                </h3>
                                <p class="text-xs text-[#8E9491] mt-0.5">
                                    {{ $selectedProduct->category ?: 'Kaos Sablon Studio' }} &bull; Stok: <strong class="text-[#F5F7F6]">{{ $selectedProduct->stock }} pcs</strong>
                                </p>
                            </div>
                        </div>

                        {{-- Ringkasan Varian Terkunci dari Pop-up --}}
                        <div class="pt-3 border-t border-[#222625] flex flex-wrap gap-2 text-[11px]">
                            <span class="px-2.5 py-1 rounded-lg bg-[#0D0E0E] border border-[#262B29] text-[#F5F7F6] font-semibold">
                                Warna: <strong class="text-[#29B373]">{{ $pickedColor }}</strong>
                            </span>
                            <span class="px-2.5 py-1 rounded-lg bg-[#0D0E0E] border border-[#262B29] text-[#F5F7F6] font-semibold">
                                {{ $pickedSleeve }}
                            </span>
                            <span class="px-2.5 py-1 rounded-lg bg-[#0D0E0E] border border-[#29B373]/40 text-[#29B373] font-extrabold">
                                Ukuran {{ strtoupper($pickedSize) }} &bull; {{ $pickedQty }} Pcs
                            </span>
                            <span class="px-2.5 py-1 rounded-lg bg-[#0D0E0E] border border-[#262B29] text-[#F5F7F6] font-semibold">
                                LD {{ $pickedChest }} cm &times; PB {{ $pickedLength }} cm
                            </span>
                        </div>
                    </div>
                @else
                    {{-- MODE B: CUSTOM SABLON (DESAIN DARI CUSTOMER) --}}
                    <div class="grid grid-cols-2 gap-1.5 p-1.5 rounded-2xl bg-[#131514] border border-[#222625]">
                        <button type="button" id="btnModePreorder" onclick="setOrderMode('preorder')"
                            class="py-3 px-3 rounded-xl bg-[#F5F7F6] text-[#0B0C0C] text-xs font-bold transition cursor-pointer">
                            Pre-Order Komunitas
                        </button>
                        <button type="button" id="btnModeSample" onclick="setOrderMode('sample')"
                            class="py-3 px-3 rounded-xl text-[#8E9491] hover:text-[#F5F7F6] text-xs font-semibold transition cursor-pointer">
                            Sample Satuan 1 Pcs
                        </button>
                    </div>

                    {{-- Bahan Kaos --}}
                    <div>
                        <label class="block text-xs font-semibold text-[#9AA19E] mb-2">Bahan Kaos</label>
                        <select name="material_id" id="materialSelect" onchange="recalculate()" required
                            class="w-full px-4 py-3.5 rounded-xl bg-[#131514] border border-[#262B29] text-sm text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                            @foreach ($shop->materials as $mat)
                                <option value="{{ $mat->id }}" data-name="{{ $mat->name }}" data-price="{{ $mat->price }}" {{ old('material_id') == $mat->id ? 'selected' : '' }}>
                                    {{ $mat->name }} (Rp {{ number_format($mat->price, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Jenis Sablon --}}
                    <div>
                        <label class="block text-xs font-semibold text-[#9AA19E] mb-2">Jenis Sablon</label>
                        <select name="print_type_id" id="printSelect" onchange="recalculate()" required
                            class="w-full px-4 py-3.5 rounded-xl bg-[#131514] border border-[#262B29] text-sm text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                            @foreach ($shop->printTypes as $pt)
                                <option value="{{ $pt->id }}" data-name="{{ $pt->name }}" data-price="{{ $pt->price }}" {{ old('print_type_id') == $pt->id ? 'selected' : '' }}>
                                    {{ $pt->name }} (+Rp {{ number_format($pt->price, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Jumlah & Ukuran (S, M, L, XL) --}}
                    <div id="sizeMatrixBox">
                        <label class="block text-xs font-semibold text-[#9AA19E] mb-2">Jumlah &amp; Ukuran</label>
                        <div class="grid grid-cols-4 gap-3">
                            @foreach (['s' => 2, 'm' => 10, 'l' => 8, 'xl' => 4] as $sz => $defaultVal)
                                <div class="space-y-2">
                                    <div class="h-12 rounded-xl bg-[#131514] border border-[#262B29] flex items-center justify-center text-sm font-bold uppercase">
                                        {{ $sz }}
                                    </div>
                                    <input type="number" name="qty_{{ $sz }}" id="qty_{{ $sz }}"
                                        value="{{ old('qty_' . $sz, $defaultVal) }}" min="0" oninput="recalculate()"
                                        class="w-full px-2.5 py-2 rounded-lg bg-[#131514] border border-[#262B29] text-center text-xs font-bold text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Upload File Desain (Opsional) --}}
                    <div>
                        <label class="block text-xs font-semibold text-[#9AA19E] mb-2">Upload File Desain (Opsional)</label>
                        <label for="designFileInput"
                            class="flex flex-col items-center justify-center p-6 rounded-2xl bg-[#131514] border border-dashed border-[#2A302D] hover:border-[#29B373] cursor-pointer transition text-center">
                            <svg class="w-7 h-7 text-[#8E9491] mb-2" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span id="designFileName" class="text-xs font-bold text-[#F5F7F6]">Upload File Desain</span>
                            <span class="text-[11px] text-[#7C8380] mt-1">Format .PNG, .JPG, .CDR, .PDF (Maks 10MB)</span>
                            <input type="file" name="design_file" id="designFileInput" accept=".png,.jpg,.jpeg,.pdf,.cdr"
                                onchange="document.getElementById('designFileName').innerText = this.files[0]?.name || 'Upload File Desain'"
                                class="hidden">
                        </label>
                    </div>
                @endif

                {{-- Checkbox Upgrade Express --}}
                <label class="flex items-start gap-3.5 p-4 rounded-2xl bg-[#131514] border border-[#262B29] hover:border-[#29B373]/50 cursor-pointer transition">
                    <input type="checkbox" name="is_express" id="expressCheckbox" value="1" onchange="recalculate()"
                        {{ old('is_express') ? 'checked' : '' }}
                        class="mt-1 w-4 h-4 rounded accent-[#29B373]">
                    <div>
                        <span class="block text-xs sm:text-sm font-bold text-[#F5F7F6]">
                            Upgrade Express 3 Hari &amp; Kemasan Premium (+Rp 350.000)
                        </span>
                        <span class="block text-[11px] text-[#8E9491] mt-1 leading-relaxed">
                            Prioritas jalur pengiriman/produksi cepat + kemasan ziplock eksklusif + stiker brand.
                        </span>
                    </div>
                </label>

                {{-- Catatan Tambahan --}}
                <div>
                    <input type="text" name="design_notes" value="{{ old('design_notes') }}"
                        placeholder="{{ $selectedProduct ? 'Catatan pengiriman / alamat singkat (opsional)...' : 'Catatan posisi sablon / warna kaos (opsional)...' }}"
                        class="w-full px-4 py-3 rounded-xl bg-[#131514] border border-[#262B29] text-xs text-[#F5F7F6] placeholder-[#6E7572] focus:border-[#29B373] focus:outline-none">
                </div>
            </div>

            {{-- KOLOM 3: Ringkasan Biaya (Sticky Card) --}}
            <div class="lg:col-span-3">
                <div class="bg-[#131514] border border-[#222625] rounded-2xl overflow-hidden sticky top-24">
                    <div class="h-3 bg-[#1F2322]"></div>

                    <div class="p-6">
                        <div class="flex items-center justify-between mb-5">
                            <h3 class="text-lg font-bold">Ringkasan Biaya</h3>
                            @if ($activeDiscount > 0)
                                <span class="px-2 py-0.5 rounded bg-[#C75D5D]/15 text-[#F2A6A6] text-[10px] font-extrabold">
                                    DISKON {{ $activeDiscount }}%
                                </span>
                            @endif
                        </div>

                        <div class="space-y-3.5 text-xs pb-5 border-b border-[#222625]">
                            @if ($selectedProduct)
                                <div class="flex justify-between gap-3">
                                    <span class="text-[#8E9491]">Produk:</span>
                                    <span class="font-bold text-right">{{ $selectedProduct->name }}</span>
                                </div>
                                <div class="flex justify-between gap-3">
                                    <span class="text-[#8E9491]">Varian:</span>
                                    <span class="font-bold text-right">{{ $pickedColor }} &bull; {{ $pickedSleeve }}</span>
                                </div>
                                <div class="flex justify-between gap-3">
                                    <span class="text-[#8E9491]">Ukuran &amp; Dimensi:</span>
                                    <span class="font-bold text-right">{{ strtoupper($pickedSize) }} (LD {{ $pickedChest }} &times; PB {{ $pickedLength }}cm)</span>
                                </div>
                            @else
                                <div class="flex justify-between gap-3">
                                    <span class="text-[#8E9491]">Bahan:</span>
                                    <span id="summaryMaterial" class="font-bold text-right">-</span>
                                </div>
                                <div class="flex justify-between gap-3">
                                    <span class="text-[#8E9491]">Sablon:</span>
                                    <span id="summaryPrint" class="font-bold text-right">-</span>
                                </div>
                            @endif

                            <div class="flex justify-between gap-3">
                                <span class="text-[#8E9491]">Harga / Pcs:</span>
                                <div class="text-right">
                                    @if ($activeDiscount > 0)
                                        <span id="summaryRawUnit" class="block text-[11px] text-[#6E7572] line-through tabular-nums">Rp 0</span>
                                    @endif
                                    <span id="summaryUnitPrice" class="font-bold {{ $activeDiscount > 0 ? 'text-[#29B373]' : 'text-[#F5F7F6]' }} tabular-nums">Rp 0</span>
                                </div>
                            </div>
                            <div class="flex justify-between gap-3">
                                <span class="text-[#8E9491]">Jumlah:</span>
                                <span id="summaryQty" class="font-bold text-right leading-relaxed">-</span>
                            </div>
                            <div id="summaryExpressRow" class="hidden justify-between gap-3 text-[#29B373]">
                                <span>Express 3 Hari:</span>
                                <span class="font-bold">+Rp 350.000</span>
                            </div>
                        </div>

                        <div class="py-5 text-center">
                            <span class="block text-xs text-[#8E9491] mb-1">Total Harga:</span>
                            @if ($activeDiscount > 0)
                                <span id="summaryRawTotal" class="block text-xs text-[#6E7572] line-through tabular-nums mb-0.5">Rp 0</span>
                            @endif
                            <span id="summaryTotal" class="block text-2xl sm:text-3xl font-extrabold tracking-tight tabular-nums">Rp 0</span>

                            <div class="mt-4 py-2.5 px-3 rounded-xl bg-[#181C1A] border border-[#262B29] text-xs">
                                <span class="text-[#8E9491]">Nominal DP (50%):</span>
                                <strong id="summaryDp" class="text-[#F5F7F6] ml-1 tabular-nums">Rp 0</strong>
                            </div>
                        </div>

                        @auth
                            @if (auth()->user()->role === 'customer')
                                <button type="submit"
                                    class="w-full py-3.5 px-4 rounded-xl bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] font-extrabold text-xs sm:text-sm leading-snug transition cursor-pointer">
                                    Konfirmasi &amp; Lanjut ke WhatsApp
                                </button>
                            @else
                                <div class="p-3 rounded-xl bg-[#181C1A] border border-[#262B29] text-center text-[11px] text-[#8E9491]">
                                    Login menggunakan akun Pelanggan untuk memesan.
                                </div>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                                class="block w-full py-3.5 px-4 rounded-xl bg-[#F5F7F6] hover:bg-[#E2E6E4] text-[#0B0C0C] text-center font-extrabold text-xs sm:text-sm transition">
                                Login untuk Booking
                            </a>
                        @endauth
                    </div>
                </div>
            </div>

        </form>
    </main>

    @php
        $quotaMap = $quotas->mapWithKeys(function ($q) {
            return [$q->date => [
                'max' => $q->max_quota,
                'used' => $q->used_quota,
                'closed' => (bool) $q->is_closed,
            ]];
        });
    @endphp

    <script>
        const defaultDailyQuota = {{ (int) $shop->default_daily_quota }};
        const activeDiscountPercent = {{ $activeDiscount }};
        const isProductMode = {{ $selectedProduct ? 'true' : 'false' }};
        const fixedProductPrice = {{ (int) ($selectedProduct->price ?? 0) }};
        const pickedProductQty = {{ $pickedQty }};
        const pickedProductSizeLabel = "{{ strtoupper($pickedSize) }}";
        const quotaData = @json($quotaMap);
        const todayStr = "{{ now()->toDateString() }}";

        let currentYear = {{ now()->year }};
        let currentMonth = {{ now()->month - 1 }};
        let selectedDate = document.getElementById('productionDateInput').value || todayStr;
        let orderMode = document.getElementById('orderModeInput').value || 'preorder';

        const monthNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        function formatRupiah(num) {
            return 'Rp ' + num.toLocaleString('id-ID');
        }

        function renderCalendar() {
            const label = document.getElementById('calendarMonthLabel');
            const grid = document.getElementById('calendarGrid');
            label.innerText = `${monthNames[currentMonth]} ${currentYear}`;
            grid.innerHTML = '';

            const firstDay = new Date(currentYear, currentMonth, 1).getDay();
            const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();

            for (let i = 0; i < firstDay; i++) {
                grid.innerHTML += `<div></div>`;
            }

            for (let day = 1; day <= daysInMonth; day++) {
                const mm = String(currentMonth + 1).padStart(2, '0');
                const dd = String(day).padStart(2, '0');
                const dateStr = `${currentYear}-${mm}-${dd}`;

                const q = quotaData[dateStr];
                const max = q ? q.max : defaultDailyQuota;
                const used = q ? q.used : 0;
                const closed = q ? q.closed : false;
                const remaining = max - used;

                const isPast = dateStr < todayStr;
                const isAvailable = !isPast && !closed && remaining > 0;
                const isSelected = dateStr === selectedDate;

                const dotColor = isAvailable ? 'bg-[#29B373]' : 'bg-[#C75D5D]/60';
                const textStyle = isSelected
                    ? 'bg-[#29B373]/20 border border-[#29B373] text-[#F5F7F6] font-extrabold'
                    : (isAvailable
                        ? 'text-[#F5F7F6] hover:bg-[#1C211F] font-semibold cursor-pointer'
                        : 'text-[#555C59] cursor-not-allowed');

                const clickAttr = isAvailable ? `onclick="pickDate('${dateStr}')"` : '';

                grid.innerHTML += `
                    <button type="button" ${clickAttr}
                        class="flex flex-col items-center justify-center py-2 rounded-xl transition ${textStyle}">
                        <span>${day}</span>
                        <span class="w-1.5 h-1.5 rounded-full mt-1 ${dotColor}"></span>
                    </button>
                `;
            }

            updateSelectedBadge();
        }

        function changeMonth(delta) {
            currentMonth += delta;
            if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            } else if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            }
            renderCalendar();
        }

        function pickDate(dateStr) {
            selectedDate = dateStr;
            document.getElementById('productionDateInput').value = dateStr;
            renderCalendar();
        }

        function updateSelectedBadge() {
            const badge = document.getElementById('selectedDateBadge');
            if (!selectedDate) {
                badge.innerText = 'Belum dipilih';
                return;
            }
            const [y, m, d] = selectedDate.split('-');
            badge.innerText = `${parseInt(d)} ${monthNames[parseInt(m) - 1].slice(0, 3)} ${y}`;
        }

        function setOrderMode(mode) {
            if (isProductMode) return;
            orderMode = mode;
            document.getElementById('orderModeInput').value = mode;

            const btnPre = document.getElementById('btnModePreorder');
            const btnSam = document.getElementById('btnModeSample');
            const sizeBox = document.getElementById('sizeMatrixBox');

            if (mode === 'preorder') {
                btnPre.className = 'py-3 px-3 rounded-xl bg-[#F5F7F6] text-[#0B0C0C] text-xs font-bold transition cursor-pointer';
                btnSam.className = 'py-3 px-3 rounded-xl text-[#8E9491] hover:text-[#F5F7F6] text-xs font-semibold transition cursor-pointer';
                sizeBox.classList.remove('opacity-40', 'pointer-events-none');
            } else {
                btnSam.className = 'py-3 px-3 rounded-xl bg-[#F5F7F6] text-[#0B0C0C] text-xs font-bold transition cursor-pointer';
                btnPre.className = 'py-3 px-3 rounded-xl text-[#8E9491] hover:text-[#F5F7F6] text-xs font-semibold transition cursor-pointer';
                sizeBox.classList.add('opacity-40', 'pointer-events-none');
            }
            recalculate();
        }

        function recalculate() {
            let rawUnitPrice = 0;

            if (isProductMode) {
                rawUnitPrice = fixedProductPrice;
            } else {
                const matSel = document.getElementById('materialSelect');
                const printSel = document.getElementById('printSelect');

                const matOpt = matSel.options[matSel.selectedIndex];
                const printOpt = printSel.options[printSel.selectedIndex];

                const matPrice = parseInt(matOpt?.dataset.price || 0);
                const printPrice = parseInt(printOpt?.dataset.price || 0);

                rawUnitPrice = matPrice + printPrice;

                const sumMat = document.getElementById('summaryMaterial');
                const sumPrt = document.getElementById('summaryPrint');
                if (sumMat) sumMat.innerText = matOpt?.dataset.name || '-';
                if (sumPrt) sumPrt.innerText = printOpt?.dataset.name || '-';
            }

            const discountedUnitPrice = activeDiscountPercent > 0
                ? Math.round(rawUnitPrice * (100 - activeDiscountPercent) / 100)
                : rawUnitPrice;

            let totalQty = 0;
            let qtyLabel = '';

            if (isProductMode) {
                totalQty = pickedProductQty;
                qtyLabel = `${totalQty} Pcs (Ukuran ${pickedProductSizeLabel})`;
            } else if (orderMode === 'sample') {
                totalQty = 1;
                qtyLabel = '1 Pcs (Sample)';
            } else {
                const s = parseInt(document.getElementById('qty_s').value) || 0;
                const m = parseInt(document.getElementById('qty_m').value) || 0;
                const l = parseInt(document.getElementById('qty_l').value) || 0;
                const xl = parseInt(document.getElementById('qty_xl').value) || 0;
                totalQty = s + m + l + xl;
                qtyLabel = `${totalQty} Pcs (S:${s}, M:${m}, L:${l}, XL:${xl})`;
            }

            const isExpress = document.getElementById('expressCheckbox').checked;
            const expressFee = isExpress ? 350000 : 0;

            const rawTotal = (rawUnitPrice * totalQty) + expressFee;
            const total = (discountedUnitPrice * totalQty) + expressFee;
            const dp = Math.ceil(total * 0.5);

            document.getElementById('summaryUnitPrice').innerText = formatRupiah(discountedUnitPrice);
            document.getElementById('summaryQty').innerText = qtyLabel;
            document.getElementById('summaryTotal').innerText = formatRupiah(total);
            document.getElementById('summaryDp').innerText = formatRupiah(dp);

            const rawUnitEl = document.getElementById('summaryRawUnit');
            if (rawUnitEl) {
                rawUnitEl.innerText = formatRupiah(rawUnitPrice);
            }

            const rawTotalEl = document.getElementById('summaryRawTotal');
            if (rawTotalEl) {
                rawTotalEl.innerText = formatRupiah(rawTotal);
            }

            const expRow = document.getElementById('summaryExpressRow');
            if (isExpress) {
                expRow.classList.remove('hidden');
                expRow.classList.add('flex');
            } else {
                expRow.classList.add('hidden');
                expRow.classList.remove('flex');
            }
        }

        document.getElementById('productionDateInput').value = selectedDate;
        renderCalendar();
        recalculate();
    </script>
</body>
</html>