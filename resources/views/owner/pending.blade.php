<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menunggu Konfirmasi Admin — InkVibe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#0B0C0C] text-[#F5F7F6] min-h-screen flex flex-col">

    {{-- Navbar --}}
    <header class="w-full border-b border-[#1D201F] bg-[#0B0C0C]">
        <div class="max-w-5xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="{{ route('landing') }}" class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-[#29B373]/15 border border-[#29B373]/30 flex items-center justify-center text-[#29B373]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6h-5v6H4a1 1 0 01-1-1v-9.5z"/>
                    </svg>
                </div>
                <span class="text-sm font-extrabold tracking-[0.22em]">INKVIBE</span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="px-4 py-1.5 rounded-lg bg-[#161918] hover:bg-[#C75D5D]/20 hover:text-[#F2A6A6] border border-[#2A302D] text-xs font-semibold transition cursor-pointer">
                    Logout
                </button>
            </form>
        </div>
    </header>

    {{-- Konten Utama --}}
    <main class="flex-1 flex items-center justify-center px-4 py-12">
        @php
            $shop = $shop ?? auth()->user()->shop;
        @endphp

        <div class="w-full max-w-2xl space-y-6">

            @if (session('success'))
                <div class="p-3.5 rounded-xl bg-[#29B373]/15 border border-[#29B373]/40 text-xs text-[#7CE5B2]">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Card Status Verifikasi --}}
            <div class="bg-[#131514] border border-[#222625] rounded-3xl p-8 text-center shadow-2xl">
                @if ($shop && $shop->status === 'suspended')
                    <div class="w-14 h-14 rounded-2xl bg-[#C75D5D]/15 border border-[#C75D5D]/30 text-[#F2A6A6] flex items-center justify-center mx-auto mb-5">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                        </svg>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-[#C75D5D]/15 text-[#F2A6A6] text-xs font-bold">
                        AKUN STUDIO DINONAKTIFKAN
                    </span>
                    <h1 class="text-2xl font-bold mt-4">Akses Studio Ditangguhkan</h1>
                    <p class="text-sm text-[#8E9491] mt-2 leading-relaxed">
                        Toko <strong class="text-[#F5F7F6]">{{ $shop->name }}</strong> saat ini sedang dinonaktifkan oleh Super Admin. Silakan hubungi pengelola platform untuk informasi lebih lanjut.
                    </p>
                @else
                    <div class="w-14 h-14 rounded-2xl bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center mx-auto mb-5">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-amber-500/15 text-amber-400 text-xs font-bold">
                        MENUNGGU VERIFIKASI ADMIN
                    </span>
                    <h1 class="text-2xl font-bold mt-4">Pendaftaran Studio Sedang Ditinjau</h1>
                    <p class="text-sm text-[#8E9491] mt-2 leading-relaxed">
                        Terima kasih telah mendaftarkan <strong class="text-[#F5F7F6]">{{ $shop->name ?? 'Studio Anda' }}</strong> ({{ $shop->city ?? '-' }}). Super Admin sedang memverifikasi data workshop Anda sebelum etalase toko dan dashboard dibuka.
                    </p>

                    <div class="mt-6 p-4 rounded-2xl bg-[#0D0E0E] border border-[#222625] text-left text-xs space-y-2 text-[#9AA19E]">
                        <div class="flex justify-between">
                            <span>Nama Studio:</span>
                            <span class="text-[#F5F7F6] font-semibold">{{ $shop->name ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Kota / Daerah:</span>
                            <span class="text-[#F5F7F6] font-semibold">{{ $shop->city ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>WhatsApp Bisnis:</span>
                            <span class="text-[#F5F7F6] font-semibold">{{ $shop->whatsapp ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Status:</span>
                            <span class="text-amber-400 font-semibold">Pending ACC</span>
                        </div>
                    </div>
                @endif

                <div class="mt-6 flex items-center justify-center gap-3">
                    <a href="{{ route('owner.verifikasi') }}"
                        class="px-5 py-2.5 rounded-xl bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] text-xs font-bold transition">
                        Cek Status ACC Sekarang
                    </a>
                    <a href="{{ route('landing') }}"
                        class="px-5 py-2.5 rounded-xl bg-[#1A1E1C] hover:bg-[#242927] text-[#F5F7F6] text-xs font-semibold border border-[#2A302D] transition">
                        Ke Beranda
                    </a>
                </div>
            </div>

            {{-- TRIPWIRE Rp99.000: FAST-TRACK APPROVED & SETUP KATALOG (KHUSUS SAAT PENDING) --}}
            @if ($shop && $shop->status === 'pending')
                <div class="bg-gradient-to-br from-[#161E1A] to-[#131514] border border-[#29B373]/45 rounded-3xl p-6 sm:p-7 flex flex-col sm:flex-row sm:items-center justify-between gap-6 shadow-xl">
                    <div class="space-y-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-1 rounded-full bg-[#29B373]/15 border border-[#29B373]/40 text-[#29B373] text-[10px] font-extrabold uppercase">
                                Fast-Track Hari Pertama &bull; Sekali Bayar
                            </span>
                            @if ($shop->fast_track_status === 'requested')
                                <span class="px-2.5 py-1 rounded-full bg-amber-500/20 text-amber-300 text-[10px] font-bold">
                                    Menunggu Konfirmasi Admin
                                </span>
                            @endif
                        </div>

                        <h2 class="text-lg font-extrabold text-[#F5F7F6]">
                            Fast-Track Approved &amp; Setup Katalog Otomatis
                        </h2>
                        <p class="text-xs text-[#9AA19E] leading-relaxed">
                            Nggak mau nunggu antrean verifikasi dan malas input katalog dari nol? Aktifkan Fast-Track supaya studio langsung di-ACC dan otomatis terisi daftar bahan kaos &amp; jenis sablon standar—langsung siap terima DP 50% hari ini!
                        </p>
                    </div>

                    <div class="bg-[#0D0E0E] border border-[#222625] rounded-2xl p-4 shrink-0 sm:w-60 space-y-3">
                        <div>
                            <span class="text-[11px] text-[#8E9491]">Biaya Setup Instan</span>
                            <p class="text-2xl font-extrabold text-[#F5F7F6]">Rp 99.000 <span class="text-xs font-normal text-[#7C8380]">/ sekali</span></p>
                        </div>

                        @if ($shop->fast_track_status === 'requested')
                            <a href="https://wa.me/6281234567890?text={{ urlencode('Halo Admin InkVibe, saya ingin konfirmasi pembayaran Fast-Track Rp99.000 untuk studio ' . $shop->name) }}" target="_blank"
                                class="block w-full py-2.5 px-4 rounded-xl bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] text-center text-xs font-extrabold transition">
                                Kirim Bukti Transfer WA &#8599;
                            </a>
                        @else
                            <form method="POST" action="{{ route('owner.upgrade.fast-track') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full py-2.5 px-4 rounded-xl bg-[#F5F7F6] hover:bg-[#E2E6E4] text-[#0B0C0C] text-xs font-extrabold transition cursor-pointer">
                                    Aktifkan Fast-Track Rp99rb
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endif

        </div>
    </main>

</body>
</html>