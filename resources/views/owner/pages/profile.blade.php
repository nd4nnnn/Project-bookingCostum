<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Profil Studio &amp; Akun Pemilik — InkVibe</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-[#0B0C0C] text-[#F5F7F6] min-h-screen font-sans antialiased">

@php
    $user = auth()->user();
    $userName = old('owner_name', data_get($user, 'name') ?? 'Budi Santoso');
    $userEmail = data_get($user, 'email') ?? 'budi@elvorn.id';
    $userPhone = old('owner_phone', data_get($user, 'phone') ?? '081234567890');

    $shop = $shop ?? (data_get($user, 'shop') ?? null);
    $shopBrand = data_get($shop, 'name') ?? data_get($shop, 'nama_studio') ?? 'ELVORN STUDIO';
    $shopName = old('name', $shopBrand);
    $shopCity = old('city', data_get($shop, 'city') ?? data_get($shop, 'kota') ?? 'Bandung');
    $shopWa = old('whatsapp', data_get($shop, 'whatsapp') ?? data_get($shop, 'whatsapp_bisnis') ?? '6281234567890');
    $shopDesc = old('description', data_get($shop, 'description') ?? 'Spesialis sablon plastisol manual & DTF high-density untuk brand clothing dan komunitas.');
    $shopSlug = data_get($shop, 'slug');

    $shopStatusRaw = data_get($shop, 'status') ?? 'approved';
    $mitraBadgeText = match ($shopStatusRaw) {
        'approved', 'active' => 'Status Mitra: Aktif',
        'suspended'          => 'Status Mitra: Ditangguhkan',
        default              => 'Status Mitra: Menunggu ACC',
    };

    $landingUrl = \Illuminate\Support\Facades\Route::has('landing') ? route('landing') : url('/');
    $publicShopUrl = ($shopSlug && \Illuminate\Support\Facades\Route::has('shops.show'))
        ? route('shops.show', ['shop' => $shopSlug])
        : $landingUrl;

    $dpUrl = \Illuminate\Support\Facades\Route::has('owner.verifikasi') ? route('owner.verifikasi') : url('/owner/verifikasi');
    $calendarUrl = \Illuminate\Support\Facades\Route::has('owner.calendar') ? route('owner.calendar') : url('/owner/kalender');
    $productionUrl = \Illuminate\Support\Facades\Route::has('owner.production') ? route('owner.production') : url('/owner/produksi');
    $catalogUrl = \Illuminate\Support\Facades\Route::has('owner.catalog') ? route('owner.catalog') : url('/owner/katalog');
    $profileUrl = \Illuminate\Support\Facades\Route::has('owner.profile') ? route('owner.profile') : url('/owner/profil');
    $upgradeUrl = \Illuminate\Support\Facades\Route::has('owner.upgrade') ? route('owner.upgrade') : url('/owner/upgrade');
    $logoutUrl = \Illuminate\Support\Facades\Route::has('logout') ? route('logout') : url('/logout');
    $updateShopUrl = \Illuminate\Support\Facades\Route::has('owner.shop.update') ? route('owner.shop.update') : url('/owner/shop');
@endphp

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="hidden lg:flex w-[280px] shrink-0 bg-[#101412] border border-[#242927] rounded-2xl m-4 p-5 flex-col fixed top-0 bottom-0">

        <div class="flex items-center gap-3 mb-8">
            <div class="w-12 h-12 rounded-xl bg-[#29B373]/20 flex items-center justify-center text-[#29B373] text-2xl">
                ⚡
            </div>

            <div class="min-w-0">
                <h1 class="font-extrabold text-lg truncate">{{ strtoupper($shopBrand) }}</h1>
                <span class="text-[10px] font-bold text-[#29B373] bg-[#29B373]/10 px-2 py-1 rounded">
                    INKVIBE MITRA
                </span>
            </div>
        </div>

        <a href="{{ $publicShopUrl }}" class="bg-[#29B373]/20 text-[#29B373] hover:bg-[#29B373]/30 rounded-xl py-3 px-4 text-sm font-bold mb-5 transition">
            Lihat Lapak Publik ↗
        </a>

        <div class="border-t border-[#242927] mb-4"></div>

        <nav class="space-y-2 text-sm">

            <a href="{{ $dpUrl }}" class="flex items-center gap-3 p-3 text-[#89918D] hover:bg-[#1B211E] hover:text-white rounded-xl transition">
                ◉ Verifikasi DP
            </a>

            <a href="{{ $calendarUrl }}" class="flex items-center gap-3 p-3 text-[#89918D] hover:bg-[#1B211E] hover:text-white rounded-xl transition">
                ▦ Kelola Kalender
            </a>

            <a href="{{ $productionUrl }}" class="flex items-center gap-3 p-3 text-[#89918D] hover:bg-[#1B211E] hover:text-white rounded-xl transition">
                ⟳ Update Produksi
            </a>

            <a href="{{ $catalogUrl }}" class="flex items-center gap-3 p-3 text-[#89918D] hover:bg-[#1B211E] hover:text-white rounded-xl transition">
                ▣ Portofolio &amp; Harga
            </a>

            <a href="{{ $profileUrl }}" class="flex items-center gap-3 p-3 bg-[#242927] text-white rounded-xl font-semibold">
                ♙ Profil &amp; Akun
            </a>

            <a href="{{ $upgradeUrl }}" class="flex items-center gap-3 p-3 text-[#89918D] hover:bg-[#1B211E] hover:text-white rounded-xl transition">
                ◈ Upgrade Lapak
                <span class="ml-auto bg-[#29B373] text-black text-[10px] px-2 py-1 rounded font-bold">PRO</span>
            </a>

        </nav>

        <form method="POST" action="{{ $logoutUrl }}" class="mt-auto">
            @csrf
            <button type="submit" class="w-full text-left text-sm text-[#89918D] hover:text-white py-2 transition">
                Keluar ({{ data_get($user, 'name') ?? 'Budi Santoso' }})
            </button>
        </form>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 lg:ml-[312px] p-4 sm:p-6 lg:p-8 min-w-0">

        <!-- HEADER -->
        <div class="flex flex-wrap items-start justify-between gap-4 mb-7">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                    Profil Studio &amp; Akun Pemilik
                </h2>
                <p class="text-sm text-[#858D89] mt-2">
                    Perbarui nomor WhatsApp aktif, data studio, dan kontak pemilik kapan saja.
                </p>
            </div>

            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-semibold bg-[#132920] text-[#34D399] border border-[#236B49]">
                {{ $mitraBadgeText }}
            </span>
        </div>

        @if (session('success'))
            <div class="mb-5 rounded-xl border border-[#29B373]/40 bg-[#29B373]/15 px-4 py-3 text-sm font-medium text-[#45D995]">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-red-500/40 bg-red-500/15 px-4 py-3 text-sm text-red-200">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ $updateShopUrl }}" class="space-y-6">
            @csrf
            @method('PATCH')

            <!-- CARD 1: DATA AKUN PEMILIK -->
            <section class="bg-[#101412] border border-[#242927] rounded-2xl p-6 sm:p-7">
                <h3 class="text-base font-bold text-white mb-5">
                    Data Akun Pemilik (Owner)
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="owner_name" class="block text-xs text-[#929A96] mb-2">
                            Nama Lengkap Pemilik
                        </label>
                        <input id="owner_name" name="owner_name" type="text" value="{{ $userName }}"
                            class="w-full bg-[#0C0F0E] border border-[#262C29] focus:border-[#29B373] rounded-xl px-4 py-3 text-sm text-white outline-none transition">
                    </div>

                    <div>
                        <label for="owner_email" class="block text-xs text-[#929A96] mb-2">
                            Email Login
                        </label>
                        <input id="owner_email" type="email" value="{{ $userEmail }}" readonly
                            class="w-full bg-[#0C0F0E]/70 border border-[#222724] rounded-xl px-4 py-3 text-sm text-[#9BA39F] outline-none cursor-not-allowed">
                    </div>

                    <div>
                        <label for="owner_phone" class="block text-xs text-[#929A96] mb-2">
                            No. HP / WA Pribadi
                        </label>
                        <input id="owner_phone" name="owner_phone" type="text" value="{{ $userPhone }}"
                            class="w-full bg-[#0C0F0E] border border-[#262C29] focus:border-[#29B373] rounded-xl px-4 py-3 text-sm text-white outline-none transition">
                    </div>
                </div>
            </section>

            <!-- CARD 2: PROFIL & KONTAK STUDIO PUBLIK -->
            <section class="bg-[#101412] border border-[#242927] rounded-2xl p-6 sm:p-7">
                <h3 class="text-base font-bold text-white mb-5">
                    Profil &amp; Kontak Studio Publik
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
                    <div>
                        <label for="name" class="block text-xs text-[#929A96] mb-2">
                            Nama Studio Sablon
                        </label>
                        <input id="name" name="name" type="text" value="{{ $shopName }}" required
                            class="w-full bg-[#0C0F0E] border border-[#262C29] focus:border-[#29B373] rounded-xl px-4 py-3 text-sm text-white outline-none transition">
                    </div>

                    <div>
                        <label for="city" class="block text-xs text-[#929A96] mb-2">
                            Kota / Lokasi Studio
                        </label>
                        <input id="city" name="city" type="text" value="{{ $shopCity }}" required
                            class="w-full bg-[#0C0F0E] border border-[#262C29] focus:border-[#29B373] rounded-xl px-4 py-3 text-sm text-white outline-none transition">
                    </div>

                    <div>
                        <label for="whatsapp" class="block text-xs text-[#34D399] font-medium mb-2">
                            No. WhatsApp Admin Studio *
                        </label>
                        <input id="whatsapp" name="whatsapp" type="text" value="{{ $shopWa }}" required
                            class="w-full bg-[#0C0F0E] border border-[#228B5B] focus:border-[#29B373] rounded-xl px-4 py-3 text-sm text-white outline-none transition">
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-xs text-[#929A96] mb-2">
                        Deskripsi Singkat Studio
                    </label>
                    <textarea id="description" name="description" rows="4"
                        class="w-full bg-[#0C0F0E] border border-[#262C29] focus:border-[#29B373] rounded-xl px-4 py-3 text-sm text-white outline-none transition resize-y">{{ $shopDesc }}</textarea>
                </div>

                <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
                    <p class="text-xs text-[#858D89] flex items-center gap-2">
                        <span>📄</span>
                        <span>Perubahan langsung tampil di halaman depan InkVibe.</span>
                    </p>

                    <button type="submit"
                        class="bg-[#199D63] hover:bg-[#22B373] text-white font-bold rounded-xl px-6 py-3 text-sm transition shadow-sm">
                        Simpan Perubahan Profil
                    </button>
                </div>
            </section>
        </form>

    </main>

</div>

</body>
</html>