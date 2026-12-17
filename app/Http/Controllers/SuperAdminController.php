<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Http\Request;

class SuperAdminController extends Controller
{
    public function index()
    {
        $shops = Shop::with('owner')->latest()->get();

        $stats = [
            'pending_shops'   => Shop::where('status', 'pending')->count(),
            'approved_shops'  => Shop::where('status', 'approved')->count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'total_orders'    => Order::count(),
        ];

        return view('admin.dashboard', compact('shops', 'stats'));
    }

    public function approve(Shop $shop)
    {
        $shop->update(['status' => 'approved']);

        return back()->with('success', 'Toko "' . $shop->name . '" berhasil di-ACC.');
    }

    public function suspend(Shop $shop)
    {
        $shop->update(['status' => 'suspended']);

        return back()->with('success', 'Toko "' . $shop->name . '" berhasil dinonaktifkan.');
    }

    // Tripwire Rp99.000: Fast-Track Approved & Auto-Setup Katalog Standar
    public function approveFastTrack(Shop $shop)
    {
        $shop->update([
            'status'            => 'approved',
            'fast_track_status' => 'active',
        ]);

        if ($shop->materials()->count() === 0) {
            $shop->materials()->createMany([
                ['name' => 'Cotton Combed 30s', 'price' => 38000],
                ['name' => 'Cotton Combed 24s', 'price' => 43000],
                ['name' => 'Heavyweight Cotton 16s', 'price' => 55000],
            ]);
        }

        if ($shop->printTypes()->count() === 0) {
            $shop->printTypes()->createMany([
                ['name' => 'Rubber / GL', 'price' => 12000],
                ['name' => 'DTF (Direct to Film)', 'price' => 15000],
                ['name' => 'Plastisol Ink', 'price' => 18000],
            ]);
        }

        return back()->with('success', 'Fast-Track Rp99rb untuk "' . $shop->name . '" aktif! Studio langsung Approved & Katalog Standar terpasang.');
    }

    // Profit Maximizer: Aktifkan Sewa Lapak Toko Studio & Produk Jadi (30 Hari)
    public function activateTopPartner(Request $request, Shop $shop)
    {
        $target = $request->input('target');

        // 1. Jika yang di-ACC adalah paket Etalase Produk Jadi
        if ($target === 'product' || str_starts_with($shop->product_partner_tier ?? '', 'pending_product_')) {
            $productTier = str_replace('pending_', '', $shop->product_partner_tier ?? '');

            if (!in_array($productTier, ['product_featured_200', 'product_top_450'])) {
                $productTier = $request->input('tier', 'product_top_450');
            }

            $shop->update([
                'status'                     => 'approved',
                'product_partner_tier'       => $productTier,
                'product_partner_expires_at' => now()->addDays(30)->toDateString(),
            ]);

            $label = $productTier === 'product_top_450'
                ? 'Top Product Partner #1'
                : 'Verified Priority Produk';

            return back()->with('success', 'Paket ' . $label . ' untuk "' . $shop->name . '" aktif selama 30 hari!');
        }

        // 2. Paket Etalase Toko Studio
        $tier = str_replace('pending_', '', $shop->partner_tier ?? '');

        if (!in_array($tier, ['featured_300', 'top_750'])) {
            $tier = $request->input('tier', 'top_750');
        }

        $shop->update([
            'status'             => 'approved',
            'partner_tier'       => $tier,
            'partner_expires_at' => now()->addDays(30)->toDateString(),
        ]);

        $label = $tier === 'top_750'
            ? 'Top Verified Partner Toko #1'
            : 'Verified Priority Toko';

        return back()->with('success', 'Paket ' . $label . ' untuk "' . $shop->name . '" aktif selama 30 hari!');
    }
}