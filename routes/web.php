<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OwnerDashboardController;
use App\Http\Controllers\SuperAdminController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman Utama Marketplace & Detail Studio
Route::get('/', [MarketplaceController::class, 'index'])->name('landing');
Route::get('/toko/{shop:slug}', [MarketplaceController::class, 'show'])->name('shops.show');

// Group Guest (Belum Login: 1 Login, 2 Register)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegisterCustomer'])->name('register');
    Route::post('/register', [AuthController::class, 'registerCustomer'])->name('register.post');

    Route::get('/register/mitra', [AuthController::class, 'showRegisterMitra'])->name('register.mitra');
    Route::post('/register/mitra', [AuthController::class, 'registerMitra'])->name('register.mitra.post');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Group Super Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [SuperAdminController::class, 'index'])->name('admin.dashboard');
    Route::patch('/admin/shops/{shop}/approve', [SuperAdminController::class, 'approve'])->name('admin.shops.approve');
    Route::patch('/admin/shops/{shop}/suspend', [SuperAdminController::class, 'suspend'])->name('admin.shops.suspend');

    // Aktivasi Tripwire (Fast-Track Rp99rb) & Profit Maximizer (Top Partner)
    Route::patch('/admin/shops/{shop}/fast-track', [SuperAdminController::class, 'approveFastTrack'])->name('admin.shops.fast-track');
    Route::patch('/admin/shops/{shop}/top-partner', [SuperAdminController::class, 'activateTopPartner'])->name('admin.shops.top-partner');
});

// Group Owner / Mitra Studio
Route::middleware(['auth', 'role:owner'])->group(function () {
    // Alias URL supaya /owner/pending tidak 404
    Route::redirect('/owner/pending', '/owner/menunggu-verifikasi');

    // Halaman ruang tunggu sebelum di-ACC Super Admin
    Route::get('/owner/menunggu-verifikasi', function () {
        $shop = \App\Models\Shop::where('user_id', Auth::id())->firstOrFail();
        if ($shop->status === 'approved') {
            return redirect()->route('owner.verifikasi');
        }
        return view('owner.pending', compact('shop'));
    })->name('owner.pending');

    // Endpoint cek status ACC via AJAX (tanpa reload penuh)
    Route::get('/owner/menunggu-verifikasi/check', function () {
        $shop = \App\Models\Shop::where('user_id', Auth::id())->first();
        $approved = $shop && $shop->status === 'approved';

        return response()->json([
            'status'   => $approved ? 'approved' : ($shop->status ?? 'pending'),
            'redirect' => $approved ? route('owner.verifikasi') : null,
        ]);
    })->name('owner.pending.check');

    // Request Tripwire Rp99.000 (bisa diklik bahkan saat status masih pending)
    Route::post('/owner/upgrade/fast-track', [OwnerDashboardController::class, 'requestFastTrack'])->name('owner.upgrade.fast-track');

    // Menu Dashboard Owner (Wajib sudah di-ACC Super Admin)
    Route::middleware('shop.approved')->group(function () {
        // Alias typo URL kalender
        Route::redirect('/owner/calender', '/owner/kalender');

        // 6 Halaman Terpisah sesuai Menu Sidebar
        Route::get('/owner/verifikasi', [OwnerDashboardController::class, 'dp'])->name('owner.verifikasi');
        Route::get('/owner/kalender', [OwnerDashboardController::class, 'calendar'])->name('owner.calendar');
        Route::get('/owner/produksi', [OwnerDashboardController::class, 'production'])->name('owner.production');
        Route::get('/owner/katalog', [OwnerDashboardController::class, 'catalog'])->name('owner.catalog');
        Route::get('/owner/profil', [OwnerDashboardController::class, 'profile'])->name('owner.profile');
        Route::get('/owner/upgrade', [OwnerDashboardController::class, 'upgrade'])->name('owner.upgrade');

        // Verifikasi DP, Custom Tahapan & Update Progres Produksi
        Route::patch('/owner/orders/{order}/dp', [OwnerDashboardController::class, 'verifyDp'])->name('owner.orders.dp');
        Route::patch('/owner/orders/{order}/stage', [OwnerDashboardController::class, 'updateStage'])->name('owner.orders.stage');
        Route::patch('/owner/production-stages', [OwnerDashboardController::class, 'updateProductionStages'])->name('owner.production-stages.update');

        // Kalender Kuota
        Route::post('/owner/quotas', [OwnerDashboardController::class, 'storeQuota'])->name('owner.quotas.store');

        // Katalog Bahan, Jenis Sablon, Portofolio & Produk Jadi
        Route::post('/owner/materials', [OwnerDashboardController::class, 'storeMaterial'])->name('owner.materials.store');
        Route::delete('/owner/materials/{material}', [OwnerDashboardController::class, 'destroyMaterial'])->name('owner.materials.destroy');

        Route::post('/owner/print-types', [OwnerDashboardController::class, 'storePrintType'])->name('owner.print-types.store');
        Route::delete('/owner/print-types/{printType}', [OwnerDashboardController::class, 'destroyPrintType'])->name('owner.print-types.destroy');

        Route::post('/owner/portfolios', [OwnerDashboardController::class, 'storePortfolio'])->name('owner.portfolios.store');
        Route::delete('/owner/portfolios/{portfolio}', [OwnerDashboardController::class, 'destroyPortfolio'])->name('owner.portfolios.destroy');

        Route::post('/owner/products', [OwnerDashboardController::class, 'storeProduct'])->name('owner.products.store');
        Route::patch('/owner/products/{product}', [OwnerDashboardController::class, 'updateProduct'])->name('owner.products.update');
        Route::delete('/owner/products/{product}', [OwnerDashboardController::class, 'destroyProduct'])->name('owner.products.destroy');

        // Profil Studio & Sewa Lapak Top Verified Partner
        Route::patch('/owner/shop', [OwnerDashboardController::class, 'updateShop'])->name('owner.shop.update');
        Route::post('/owner/upgrade/top-partner', [OwnerDashboardController::class, 'requestTopPartner'])->name('owner.upgrade.top-partner');
    });
});

// Group Customer / Pelanggan
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/dashboard', [OrderController::class, 'customerDashboard'])->name('customer.dashboard');
    Route::post('/toko/{shop:slug}/booking', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/pesanan/{order:invoice_number}/konfirmasi', [OrderController::class, 'confirmation'])->name('orders.confirmation');
    Route::patch('/dashboard/profil', [OrderController::class, 'updateProfile'])->name('customer.profile.update');
});