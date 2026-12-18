<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Update Tahapan Produksi &amp; Pelunasan — InkVibe</title>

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
    $userName = data_get($user, 'name') ?? 'Budi Santoso';
    $shop = $shop ?? (data_get($user, 'shop') ?? null);
    $shopName = data_get($shop, 'name') ?? data_get($shop, 'nama_studio') ?? 'ELVORN STUDIO';
    $shopSlug = data_get($shop, 'slug');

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

    $stages = $productionStages ?? [
        'Antrean Desain',
        'Persiapan Film & Screen',
        'Proses Sablon',
        'Curing & Finishing',
        'Quality Control',
        'Siap Kirim / Selesai',
    ];

    $ordersList = $orders ?? [
        [
            'id' => 1,
            'invoice_number' => 'INV-2026-0042',
            'customer_name' => 'Andi Wijaya',
            'qty' => 30,
            'schedule_label' => '14 Des 2026',
            'total_price' => 2100000,
            'dp_status' => 'verified',
            'badge' => 'Produksi',
            'production_stage' => 3,
        ],
        [
            'id' => 2,
            'invoice_number' => 'INV-2026-0045',
            'customer_name' => 'Rizky Pratama',
            'qty' => 50,
            'schedule_label' => '12 Des 2026',
            'total_price' => 3750000,
            'dp_status' => 'pending',
            'badge' => 'Menunggu DP',
            'production_stage' => 1,
        ],
    ];
@endphp

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="hidden lg:flex w-[280px] shrink-0 bg-[#101412] border border-[#242927] rounded-2xl m-4 p-5 flex-col fixed top-0 bottom-0">

        <div class="flex items-center gap-3 mb-8">
            <div class="w-12 h-12 rounded-xl bg-[#29B373]/20 flex items-center justify-center text-[#29B373] text-2xl">
                ⚡
            </div>

            <div class="min-w-0">
                <h1 class="font-extrabold text-lg truncate">{{ $shopName }}</h1>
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

            <a href="{{ $productionUrl }}" class="flex items-center gap-3 p-3 bg-[#242927] text-white rounded-xl font-semibold">
                ⟳ Update Produksi
            </a>

            <a href="{{ $catalogUrl }}" class="flex items-center gap-3 p-3 text-[#89918D] hover:bg-[#1B211E] hover:text-white rounded-xl transition">
                ▣ Portofolio &amp; Harga
            </a>

            <a href="{{ $profileUrl }}" class="flex items-center gap-3 p-3 text-[#89918D] hover:bg-[#1B211E] hover:text-white rounded-xl transition">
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
                Keluar ({{ $userName }})
            </button>
        </form>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 lg:ml-[312px] p-4 sm:p-6 lg:p-8 min-w-0">

        <!-- HEADER -->
        <div class="mb-7">
            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                Update Tahapan Produksi &amp; Pelunasan
            </h2>
            <p class="text-sm text-[#858D89] mt-2">
                Pilih tahap pengerjaan terbaru agar pelanggan bisa memantau progres secara langsung.
            </p>
        </div>

        @if (session('success'))
            <div class="mb-5 rounded-xl border border-[#29B373]/40 bg-[#29B373]/15 px-4 py-3 text-sm font-medium text-[#45D995]">
                {{ session('success') }}
            </div>
        @endif

        @if (session('status'))
            <div class="mb-5 rounded-xl border border-[#29B373]/40 bg-[#29B373]/15 px-4 py-3 text-sm font-medium text-[#45D995]">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-red-500/40 bg-red-500/15 px-4 py-3 text-sm text-red-200">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- GRID KARTU PESANAN -->
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-5 items-start">
            @foreach ($ordersList as $order)
                @php
                    $orderId = data_get($order, 'id');
                    $invoice = data_get($order, 'invoice_number') ?? data_get($order, 'invoice') ?? 'INV-0000';
                    $customer = data_get($order, 'customer_name') ?? data_get($order, 'customer') ?? 'Pelanggan';
                    $qty = data_get($order, 'qty') ?? 0;
                    $scheduleLabel = data_get($order, 'schedule_label') ?? data_get($order, 'production_date') ?? '-';
                    $total = (int) (data_get($order, 'total_price') ?? data_get($order, 'total') ?? 0);

                    $dpStatus = data_get($order, 'dp_status');
                    $dpVerified = is_array($order)
                        ? (bool) (data_get($order, 'dp_verified') ?? ($dpStatus === 'verified'))
                        : ($dpStatus === 'verified');

                    $badgeText = data_get($order, 'badge') ?? ($dpVerified ? 'Produksi' : 'Menunggu DP');
                    $currentStageIndex = (int) (data_get($order, 'production_stage') ?? 1);

                    $stageActionUrl = ($orderId && \Illuminate\Support\Facades\Route::has('owner.orders.stage'))
                        ? route('owner.orders.stage', ['order' => $orderId])
                        : url("/owner/orders/{$orderId}/stage");
                @endphp

                <div class="bg-[#101412] border border-[#242927] rounded-2xl p-6 flex flex-col justify-between gap-6">

                    <!-- HEADER KARTU -->
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <h3 class="text-lg font-extrabold tracking-tight text-white">
                                {{ $invoice }}
                            </h3>
                            <p class="text-sm text-[#929A96] mt-1">
                                {{ $customer }} • {{ $qty }} Pcs
                            </p>
                            <p class="text-xs text-[#7D8581] mt-1">
                                Jadwal: {{ $scheduleLabel }} • Total: Rp {{ number_format($total, 0, ',', '.') }}
                            </p>
                        </div>

                        @if ($dpVerified)
                            <span class="shrink-0 px-3 py-1 rounded-full text-xs font-semibold bg-[#182B42] text-[#7DB2F5] border border-[#2A496E]">
                                {{ $badgeText }}
                            </span>
                        @else
                            <span class="shrink-0 px-3 py-1 rounded-full text-xs font-semibold bg-[#2E2210] text-[#E5A93C] border border-[#5A421C]">
                                {{ $badgeText }}
                            </span>
                        @endif
                    </div>

                    <!-- BODY KARTU -->
                    @if ($dpVerified)
                        <form method="POST" action="{{ $stageActionUrl }}" class="space-y-5">
                            @csrf
                            @method('PATCH')

                            <div>
                                <label for="stage-{{ $invoice }}" class="block text-xs font-medium text-[#929A96] mb-2">
                                    Tahap Produksi Saat Ini:
                                </label>
                                <div class="relative">
                                    <select id="stage-{{ $invoice }}" name="production_stage"
                                        class="w-full appearance-none bg-[#0D100F] border border-[#2A302D] focus:border-[#29B373] rounded-xl px-4 py-3 pr-10 text-sm text-white outline-none transition">
                                        @foreach ($stages as $index => $stage)
                                            @php $stageNumber = $index + 1; @endphp
                                            <option value="{{ $stageNumber }}" @selected($currentStageIndex === $stageNumber)>
                                                {{ $stage }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-[#858D89] text-xs">
                                        ▾
                                    </span>
                                </div>
                            </div>

                            <button type="submit"
                                class="w-full bg-[#1C9B63] hover:bg-[#22B373] text-[#07110C] font-extrabold rounded-xl py-3 px-4 text-sm transition">
                                Simpan &amp; Update Progres
                            </button>
                        </form>
                    @else
                        <div class="space-y-5">
                            <div class="bg-[#151917] border border-[#252B28] rounded-xl p-4 text-xs sm:text-sm text-[#9BA39F] leading-relaxed">
                                DP pesanan ini belum diverifikasi. Verifikasi DP terlebih dahulu di tab <span class="text-white font-semibold">Verifikasi DP</span> agar progres produksi tampil di halaman pelanggan.
                            </div>

                            <a href="{{ $dpUrl }}"
                                class="w-full inline-flex items-center justify-center gap-2 bg-[#161B18] hover:bg-[#1E2521] border border-[#2B322E] text-white font-semibold rounded-xl py-3 px-4 text-sm transition">
                                Ke Tab Verifikasi DP →
                            </a>
                        </div>
                    @endif

                </div>
            @endforeach
        </div>

    </main>

</div>

</body>
</html>