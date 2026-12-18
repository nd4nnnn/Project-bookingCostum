<?php

session_start();

$studio = [
    'nama'     => 'Kroma Ink Workshop',
    'kota'     => 'Bandung',
    'whatsapp' => '6281234567890',
    'status'   => 'Pending ACC'
];

$fast_track_price = 'Rp 99.000';
$fast_track_btn   = 'Rp99rb';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Studio Sedang Ditinjau - INKVIBE</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#111315] text-white min-h-screen flex flex-col font-sans antialiased">

    <!-- Navbar -->
    <header class="w-full px-6 md:px-10 py-5 flex items-center justify-between">
        <!-- Logo -->
        <a href="index.php" class="flex items-center gap-3 group">
            <div class="w-9 h-9 rounded-lg bg-[#16382b] border border-[#225c46] flex items-center justify-center">
                <!-- Ikon T-Shirt / Home SVG -->
                <svg class="w-5 h-5 text-[#22c55e]" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 3l8 6v11a1 1 0 01-1 1h-4v-6a1 1 0 00-1-1h-4a1 1 0 00-1 1v6H5a1 1 0 01-1-1V9l8-6z"/>
                </svg>
            </div>
            <span class="text-lg font-extrabold tracking-[0.2em] text-white">INKVIBE</span>
        </a>

        <!-- Tombol Logout -->
        <a href="logout.php" class="px-5 py-2 rounded-lg border border-[#2c3035] bg-[#1a1d21]/60 hover:bg-[#24282e] text-sm font-medium text-gray-200 transition-colors">
            Logout
        </a>
    </header>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col items-center justify-center px-4 pb-12 pt-2 gap-5">

        <!-- Card Utama: Status Pendaftaran -->
        <div class="w-full max-w-[780px] bg-[#181b1f] border border-[#282c32] rounded-2xl p-8 md:p-11 flex flex-col items-center text-center shadow-2xl">
            
            <!-- Ikon Jam -->
            <div class="w-16 h-16 rounded-2xl bg-[#2f2314] border border-[#593c14] flex items-center justify-center mb-6">
                <svg class="w-8 h-8 text-[#f59e0b]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9"></circle>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"></path>
                </svg>
            </div>

            <!-- Badge Status -->
            <div class="inline-flex items-center px-4 py-1.5 rounded-full bg-[#2f2314] border border-[#614217] mb-5">
                <span class="text-[11px] font-bold tracking-wider text-[#f59e0b] uppercase">
                    Menunggu Verifikasi Admin
                </span>
            </div>

            <!-- Judul -->
            <h1 class="text-2xl md:text-[28px] font-bold text-white tracking-tight mb-3">
                Pendaftaran Studio Sedang Ditinjau
            </h1>

            <!-- Deskripsi -->
            <p class="text-[#949ca6] text-sm md:text-[15px] leading-relaxed max-w-[560px] mb-8">
                Terima kasih telah mendaftarkan <?= htmlspecialchars($studio['nama']); ?> (<?= htmlspecialchars($studio['kota']); ?>). Super Admin sedang memverifikasi data workshop Anda sebelum etalase toko dan dashboard dibuka.
            </p>

            <!-- Kotak Detail Info Studio -->
            <div class="w-full max-w-[540px] bg-[#131518] border border-[#24282e] rounded-xl p-6 mb-8 text-left">
                <div class="grid grid-cols-12 gap-y-3.5 text-sm md:text-[15px]">
                    <div class="col-span-5 text-[#9ca3af]">Nama Studio:</div>
                    <div class="col-span-7 text-gray-100 font-medium"><?= htmlspecialchars($studio['nama']); ?></div>

                    <div class="col-span-5 text-[#9ca3af]">Kota / Daerah:</div>
                    <div class="col-span-7 text-gray-100 font-medium"><?= htmlspecialchars($studio['kota']); ?></div>

                    <div class="col-span-5 text-[#9ca3af]">WhatsApp Bisnis:</div>
                    <div class="col-span-7 text-gray-100 font-medium"><?= htmlspecialchars($studio['whatsapp']); ?></div>

                    <div class="col-span-5 text-[#9ca3af]">Status:</div>
                    <div class="col-span-7 text-[#f59e0b] font-semibold"><?= htmlspecialchars($studio['status']); ?></div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex flex-wrap items-center justify-center gap-3">
                <button onclick="window.location.reload();" class="px-6 py-2.5 rounded-lg bg-[#169156] hover:bg-[#19a864] text-white text-sm font-semibold transition-colors shadow-sm">
                    Cek Status ACC Sekarang
                </button>
                <a href="index.php" class="px-6 py-2.5 rounded-lg bg-[#23272d] hover:bg-[#2d323a] border border-[#32373f] text-gray-200 text-sm font-semibold transition-colors">
                    Ke Beranda
                </a>
            </div>
        </div>

        <!-- Card Upsell: Fast-Track -->
        <div class="w-full max-w-[780px] rounded-2xl border border-[#236b49] bg-gradient-to-r from-[#162721] via-[#1c4031] to-[#235c43] p-6 md:p-7 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 shadow-xl">
            
            <!-- Bagian Kiri: Teks Promo -->
            <div class="flex-1">
                <!-- Badge -->
                <div class="inline-flex items-center px-3 py-1 rounded-full bg-[#132920]/80 border border-[#2b7a55] mb-3.5">
                    <span class="text-[10px] md:text-[11px] font-bold tracking-wider text-[#34d399] uppercase">
                        Fast-Track Hari Pertama • Sekali Bayar
                    </span>
                </div>

                <!-- Judul Promo -->
                <h2 class="text-lg md:text-[20px] font-bold text-white mb-2">
                    Fast-Track Approved &amp; Setup Katalog Otomatis
                </h2>

                <!-- Deskripsi Promo -->
                <p class="text-[#c1d1cb] text-xs md:text-[13.5px] leading-relaxed max-w-[460px]">
                    Nggak mau nunggu antrean verifikasi dan malas input katalog dari nol? Aktifkan Fast-Track supaya studio langsung di-ACC dan otomatis terisi daftar bahan kaos &amp; jenis sablon standar—langsung siap terima DP 50% hari ini!
                </p>
            </div>

            <!-- Bagian Kanan: Box Harga & Tombol -->
            <div class="w-full md:w-auto min-w-[230px] bg-[#0e1714]/70 border border-[#254739] rounded-xl p-5 flex flex-col items-center text-center">
                <span class="text-xs text-[#a3b5ae] mb-1">Biaya Setup Instan</span>
                <div class="mb-4">
                    <span class="text-xl font-extrabold text-white"><?= $fast_track_price; ?></span>
                    <span class="text-xs text-[#a3b5ae] font-medium"> / sekali</span>
                </div>
                <a href="checkout-fast-track.php" class="w-full py-2.5 px-5 rounded-lg bg-white hover:bg-gray-100 text-[#0f172a] text-sm font-bold transition-colors">
                    Aktifkan Fast-Track <?= $fast_track_btn; ?>
                </a>
            </div>

        </div>

    </main>

</body>
</html>