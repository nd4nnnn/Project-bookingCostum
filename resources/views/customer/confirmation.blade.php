<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil Dibuat — {{ $order->invoice_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#0B0C0C] text-[#F5F7F6] min-h-screen flex flex-col">

    {{-- Top Navbar --}}
    <header class="w-full border-b border-[#1D201F] bg-[#0B0C0C]/95 backdrop-blur sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('landing') }}" class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-[#29B373]/15 border border-[#29B373]/30 flex items-center justify-center text-[#29B373]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <span class="text-sm font-extrabold tracking-[0.22em] uppercase">{{ $order->shop->name }}</span>
            </a>

            <a href="{{ route('customer.dashboard') }}"
                class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-lg bg-[#151817] border border-[#262B29] text-xs font-semibold">
                <span class="w-2 h-2 rounded-full bg-[#29B373]"></span>
                {{ auth()->user()->name }}
            </a>
        </div>
    </header>

    {{-- Progress Stepper Atas (Step 1 & 2 Centang Hijau, Step 3 Aktif) --}}
    <div class="max-w-3xl w-full mx-auto px-4 pt-8 pb-4">
        <div class="flex items-center justify-between text-xs font-semibold">
            <div class="flex items-center gap-2 text-[#8E9491]">
                <span class="w-5 h-5 rounded-full bg-[#29B373]/20 text-[#29B373] flex items-center justify-center font-bold">&#10003;</span>
                <span>1. Pilih Jadwal</span>
            </div>

            <div class="flex-1 h-[1px] bg-[#29B373]/50 mx-4"></div>

            <div class="flex items-center gap-2 text-[#8E9491]">
                <span class="w-5 h-5 rounded-full bg-[#29B373]/20 text-[#29B373] flex items-center justify-center font-bold">&#10003;</span>
                <span>2. Detail &amp; Desain</span>
            </div>

            <div class="flex-1 h-[1px] bg-[#29B373]/50 mx-4"></div>

            <div class="flex items-center gap-2.5 text-[#F5F7F6]">
                <span class="w-6 h-6 rounded-full bg-[#29B373]/20 border border-[#29B373] flex items-center justify-center">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#F5F7F6]"></span>
                </span>
                <span>3. Konfirmasi &amp; WA</span>
            </div>
        </div>
    </div>

    @php
        $formattedDate = \Carbon\Carbon::parse($order->production_date)->translatedFormat('d M Y');
        $specLine = ($order->material->name ?? '-') . ' • ' . ($order->printType->name ?? '-') . ' • ' . $order->quantity . ' Pcs';

        $waMessage = "Halo Admin {$order->shop->name}, saya ingin konfirmasi pesanan:\n\n"
            . "No. Invoice: {$order->invoice_number}\n"
            . "| Pemesan: {$order->customer_name}\n"
            . "| Jadwal: {$formattedDate}\n"
            . "| Spesifikasi: {$specLine}\n"
            . "| Total: Rp " . number_format($order->total_price, 0, ',', '.') . "\n"
            . "| DP (50%): Rp " . number_format($order->dp_amount, 0, ',', '.');

        $waPhone = preg_replace('/[^0-9]/', '', $order->shop->whatsapp);
        $waUrl = "https://wa.me/{$waPhone}?text=" . urlencode($waMessage);
    @endphp

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-8 py-6">
        <div class="mb-8">
            <h1 class="text-2xl sm:text-3xl font-extrabold">Pesanan Berhasil Dibuat!</h1>
            <p class="text-xs sm:text-sm text-[#8E9491] mt-1.5">
                Silakan lanjutkan konfirmasi desain &amp; pembayaran DP melalui WhatsApp Admin
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            {{-- Kolom Kiri: Detail Invoice & Pembayaran --}}
            <div class="lg:col-span-7 bg-[#131514] border border-[#222625] rounded-2xl p-6 sm:p-8">
                <h2 class="text-base font-bold mb-5">Detail Invoice &amp; Pembayaran</h2>

                <div class="flex items-center gap-3 flex-wrap mb-6">
                    <span class="text-xl sm:text-2xl font-extrabold tracking-tight">
                        Invoice: {{ $order->invoice_number }}
                    </span>
                    <span class="px-3 py-1 rounded-full bg-amber-400/15 border border-amber-400/40 text-amber-300 text-xs font-bold">
                        Menunggu DP
                    </span>
                </div>

                <div class="space-y-3 text-xs sm:text-sm pb-5 border-b border-[#222625]">
                    <div class="flex justify-between gap-4">
                        <span class="text-[#8E9491]">Tanggal Booking:</span>
                        <span class="font-bold">{{ $formattedDate }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-[#8E9491]">Spesifikasi:</span>
                        <span class="font-bold text-right">{{ $specLine }}</span>
                    </div>
                    @if ($order->design_notes)
                        <div class="flex justify-between gap-4">
                            <span class="text-[#8E9491]">Detail Tambahan:</span>
                            <span class="text-xs text-[#C8CECB] text-right max-w-xs">{{ $order->design_notes }}</span>
                        </div>
                    @endif
                </div>

                <div class="space-y-3 text-xs sm:text-sm py-5">
                    <div class="flex justify-between gap-4">
                        <span class="text-[#8E9491]">Total Harga:</span>
                        <span class="font-extrabold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-[#8E9491]">Nominal DP (50%):</span>
                        <span class="font-extrabold text-[#29B373]">Rp {{ number_format($order->dp_amount, 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- Metode Pembayaran Manual --}}
                <div class="p-4 sm:p-5 rounded-xl bg-[#0F1110] border border-[#222625] text-xs space-y-1.5">
                    <p class="font-bold text-[#F5F7F6]">Metode Pembayaran Manual</p>
                    <p class="text-[#9AA19E]">Hubungi WhatsApp Studio (<strong class="text-[#F5F7F6]">{{ $order->shop->whatsapp }}</strong>) untuk nomor rekening tujuan &amp; kirim bukti transfer DP.</p>
                </div>
            </div>

            {{-- Kolom Kanan: Preview Pesan Otomatis WhatsApp --}}
            <div class="lg:col-span-5 bg-[#131514] border border-[#222625] rounded-2xl p-6 sm:p-8">
                <h2 class="text-base font-bold mb-5">Preview Pesan Otomatis WhatsApp</h2>

                <div class="p-5 rounded-xl bg-[#181D1B] border border-[#262D2A] text-xs leading-relaxed text-[#E2E6E4] whitespace-pre-line font-mono">{{ $waMessage }}</div>

                <div class="mt-6 space-y-3">
                    <a href="{{ $waUrl }}" target="_blank"
                        class="block w-full py-3.5 px-4 rounded-xl bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] text-center font-extrabold text-xs sm:text-sm transition">
                        Buka WhatsApp &amp; Kirim Bukti DP
                    </a>

                    <a href="{{ route('customer.dashboard') }}"
                        class="block w-full py-3 px-4 rounded-xl bg-[#161918] hover:bg-[#1E2220] border border-[#262B29] text-[#F5F7F6] text-center font-semibold text-xs transition">
                        Pantau Status Produksi di Dashboard
                    </a>

                    <a href="{{ route('landing') }}"
                        class="block w-full py-2.5 px-4 text-[#8E9491] hover:text-[#F5F7F6] text-center text-xs transition">
                        Kembali ke Beranda
                    </a>
                </div>
            </div>

        </div>
    </main>

</body>
</html>