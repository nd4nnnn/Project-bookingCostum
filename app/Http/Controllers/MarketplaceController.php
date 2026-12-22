<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductionQuota;
use App\Models\Shop;
use Illuminate\Http\Request;

class MarketplaceController extends Controller
{
    // Halaman Utama: Etalase Semua Studio Sablon & Produk Jadi yang Sudah Approved
    public function index(Request $request)
    {
        $today = now()->toDateString();
        $minBestSellerPcs = 100;

        // Ambil semua produk dulu untuk bantu pencocokan order produk jadi
        $allProducts = Product::with('shop')
            ->whereHas('shop', fn($q) => $q->where('status', 'approved'))
            ->latest()
            ->get();

        // Kelompokkan produk berdasarkan shop_id (urutkan nama terpanjang dulu agar pencocokan akurat)
        $productsByShop = $allProducts->groupBy('shop_id')->map(function ($items) {
            return $items->sortByDesc(fn($p) => mb_strlen((string) $p->name))->values();
        });

        // Hitung total pcs yang sudah dipesan per Toko & per Produk
        $shopSoldMap = [];
        $productSoldMap = [];

        $validOrders = Order::all()->reject(function ($ord) {
            $st = strtolower((string) ($ord->order_status ?? $ord->status ?? $ord->dp_status ?? ''));
            return in_array($st, ['cancelled', 'rejected', 'batal', 'ditolak']);
        });

        foreach ($validOrders as $ord) {
            $qtyVal = (int) ($ord->quantity ?? $ord->qty ?? 0);
            if ($qtyVal <= 0) {
                continue;
            }

            if (!empty($ord->shop_id)) {
                $shopSoldMap[$ord->shop_id] = ($shopSoldMap[$ord->shop_id] ?? 0) + $qtyVal;
            }

            // 1. Jika tabel orders punya kolom & isi product_id
            if (!empty($ord->product_id)) {
                $productSoldMap[$ord->product_id] = ($productSoldMap[$ord->product_id] ?? 0) + $qtyVal;
            }
            // 2. Fallback: Cocokkan nama produk jadi di design_notes untuk toko tersebut
            elseif (!empty($ord->shop_id) && !empty($ord->design_notes) && isset($productsByShop[$ord->shop_id])) {
                foreach ($productsByShop[$ord->shop_id] as $prod) {
                    if (!empty($prod->name) && stripos($ord->design_notes, $prod->name) !== false) {
                        $productSoldMap[$prod->id] = ($productSoldMap[$prod->id] ?? 0) + $qtyVal;
                        break;
                    }
                }
            }
        }

        // 1. Query Toko Studio
        $query = Shop::where('status', 'approved')
            ->with(['materials', 'printTypes', 'portfolios']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('city', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        // Urutkan Toko: Top Toko #1 (>=100 pcs -> <100 pcs) -> Priority Toko -> Reguler, lalu adu pcs terbanyak
        $shops = $query->latest()->get()->sort(function ($a, $b) use ($today, $shopSoldMap, $minBestSellerPcs) {
            $aPcs = (int) ($shopSoldMap[$a->id] ?? 0);
            $bPcs = (int) ($shopSoldMap[$b->id] ?? 0);

            $aValid = !$a->partner_expires_at || $a->partner_expires_at >= $today;
            $bValid = !$b->partner_expires_at || $b->partner_expires_at >= $today;

            $aRank = match (true) {
                $aValid && $a->partner_tier === 'top_750' && $aPcs >= $minBestSellerPcs => 1,
                $aValid && $a->partner_tier === 'top_750' => 2,
                $aValid && $a->partner_tier === 'featured_300' => 3,
                default => 4,
            };

            $bRank = match (true) {
                $bValid && $b->partner_tier === 'top_750' && $bPcs >= $minBestSellerPcs => 1,
                $bValid && $b->partner_tier === 'top_750' => 2,
                $bValid && $b->partner_tier === 'featured_300' => 3,
                default => 4,
            };

            return $aRank !== $bRank ? ($aRank <=> $bRank) : ($bPcs <=> $aPcs);
        })->values();

        // 2. Filter Produk Jadi (Kaos + Sablon)
        $filteredProducts = $allProducts;

        if ($request->filled('search')) {
            $search = mb_strtolower($request->search);
            $filteredProducts = $allProducts->filter(function ($prod) use ($search) {
                $inName = str_contains(mb_strtolower((string) $prod->name), $search);
                $inCat = str_contains(mb_strtolower((string) $prod->category), $search);
                $inShop = str_contains(mb_strtolower((string) ($prod->shop->name ?? '')), $search);
                $inCity = str_contains(mb_strtolower((string) ($prod->shop->city ?? '')), $search);

                return $inName || $inCat || $inShop || $inCity;
            });
        }

        // Urutkan Produk: Top Produk #1 (>=100 pcs -> <100 pcs) -> Priority Produk -> Reguler, lalu adu pcs terbanyak
        $products = $filteredProducts->sort(function ($a, $b) use ($today, $productSoldMap, $minBestSellerPcs) {
            $aPcs = (int) ($productSoldMap[$a->id] ?? 0);
            $bPcs = (int) ($productSoldMap[$b->id] ?? 0);

            $shA = $a->shop;
            $shB = $b->shop;

            $aValid = $shA && (!$shA->product_partner_expires_at || $shA->product_partner_expires_at >= $today);
            $bValid = $shB && (!$shB->product_partner_expires_at || $shB->product_partner_expires_at >= $today);

            $aTier = $shA->product_partner_tier ?? null;
            $bTier = $shB->product_partner_tier ?? null;

            $aRank = match (true) {
                $aValid && $aTier === 'product_top_450' && $aPcs >= $minBestSellerPcs => 1,
                $aValid && $aTier === 'product_top_450' => 2,
                $aValid && $aTier === 'product_featured_200' => 3,
                default => 4,
            };

            $bRank = match (true) {
                $bValid && $bTier === 'product_top_450' && $bPcs >= $minBestSellerPcs => 1,
                $bValid && $bTier === 'product_top_450' => 2,
                $bValid && $bTier === 'product_featured_200' => 3,
                default => 4,
            };

            return $aRank !== $bRank ? ($aRank <=> $bRank) : ($bPcs <=> $aPcs);
        })->values();

        return view('marketplace.index', compact('shops', 'products', 'shopSoldMap', 'productSoldMap'));
    }

    // Halaman Detail Toko: Kalkulator Harga, Kalender Kuota, & Form Booking (Custom / Produk Jadi)
    public function show(Request $request, Shop $shop)
    {
        if ($shop->status !== 'approved') {
            abort(404);
        }

        $shop->load(['materials', 'printTypes', 'portfolios', 'products']);

        $selectedProduct = null;
        if ($request->filled('product')) {
            $selectedProduct = $shop->products->firstWhere('id', (int) $request->product);
        }

        $quotas = ProductionQuota::where('shop_id', $shop->id)
            ->where('date', '>=', now()->toDateString())
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        return view('marketplace.show', compact('shop', 'quotas', 'selectedProduct'));
    }

    // Halaman Khusus Hasil Pencarian (ala Shopee)
    public function search(Request $request)
    {
        $keyword = trim((string) $request->search);
        $today = now()->toDateString();
        $minBestSellerPcs = 100;

        $allProducts = Product::with('shop')
            ->whereHas('shop', fn($q) => $q->where('status', 'approved'))
            ->latest()
            ->get();

        $productsByShop = $allProducts->groupBy('shop_id')->map(function ($items) {
            return $items->sortByDesc(fn($p) => mb_strlen((string) $p->name))->values();
        });

        $shopSoldMap = [];
        $productSoldMap = [];

        $validOrders = Order::all()->reject(function ($ord) {
            $st = strtolower((string) ($ord->order_status ?? $ord->status ?? $ord->dp_status ?? ''));
            return in_array($st, ['cancelled', 'rejected', 'batal', 'ditolak']);
        });

        foreach ($validOrders as $ord) {
            $qtyVal = (int) ($ord->quantity ?? $ord->qty ?? 0);
            if ($qtyVal <= 0) continue;

            if (!empty($ord->shop_id)) {
                $shopSoldMap[$ord->shop_id] = ($shopSoldMap[$ord->shop_id] ?? 0) + $qtyVal;
            }

            if (!empty($ord->product_id)) {
                $productSoldMap[$ord->product_id] = ($productSoldMap[$ord->product_id] ?? 0) + $qtyVal;
            } elseif (!empty($ord->shop_id) && !empty($ord->design_notes) && isset($productsByShop[$ord->shop_id])) {
                foreach ($productsByShop[$ord->shop_id] as $prod) {
                    if (!empty($prod->name) && stripos($ord->design_notes, $prod->name) !== false) {
                        $productSoldMap[$prod->id] = ($productSoldMap[$prod->id] ?? 0) + $qtyVal;
                        break;
                    }
                }
            }
        }

        // Filter Toko Studio
        $shopQuery = Shop::where('status', 'approved')
            ->with(['materials', 'printTypes', 'portfolios']);

        if ($keyword !== '') {
            $shopQuery->where(function ($q) use ($keyword) {
                $q->where('name', 'like', '%' . $keyword . '%')
                    ->orWhere('city', 'like', '%' . $keyword . '%')
                    ->orWhere('description', 'like', '%' . $keyword . '%')
                    ->orWhereHas('printTypes', fn($pt) => $pt->where('name', 'like', '%' . $keyword . '%'));
            });
        }

        $shops = $shopQuery->latest()->get()->sort(function ($a, $b) use ($today, $shopSoldMap, $minBestSellerPcs) {
            $aPcs = (int) ($shopSoldMap[$a->id] ?? 0);
            $bPcs = (int) ($shopSoldMap[$b->id] ?? 0);
            $aValid = !$a->partner_expires_at || $a->partner_expires_at >= $today;
            $bValid = !$b->partner_expires_at || $b->partner_expires_at >= $today;

            $aRank = match (true) {
                $aValid && $a->partner_tier === 'top_750' && $aPcs >= $minBestSellerPcs => 1,
                $aValid && $a->partner_tier === 'top_750' => 2,
                $aValid && $a->partner_tier === 'featured_300' => 3,
                default => 4,
            };
            $bRank = match (true) {
                $bValid && $b->partner_tier === 'top_750' && $bPcs >= $minBestSellerPcs => 1,
                $bValid && $b->partner_tier === 'top_750' => 2,
                $bValid && $b->partner_tier === 'featured_300' => 3,
                default => 4,
            };

            return $aRank !== $bRank ? ($aRank <=> $bRank) : ($bPcs <=> $aPcs);
        })->values();

        // Filter Produk Jadi
        $products = $allProducts;
        if ($keyword !== '') {
            $kw = mb_strtolower($keyword);
            $products = $allProducts->filter(function ($prod) use ($kw) {
                return str_contains(mb_strtolower((string) $prod->name), $kw)
                    || str_contains(mb_strtolower((string) $prod->category), $kw)
                    || str_contains(mb_strtolower((string) ($prod->shop->name ?? '')), $kw)
                    || str_contains(mb_strtolower((string) ($prod->shop->city ?? '')), $kw);
            });
        }

        $products = $products->sort(function ($a, $b) use ($today, $productSoldMap, $minBestSellerPcs) {
            $aPcs = (int) ($productSoldMap[$a->id] ?? 0);
            $bPcs = (int) ($productSoldMap[$b->id] ?? 0);
            $shA = $a->shop;
            $shB = $b->shop;
            $aValid = $shA && (!$shA->product_partner_expires_at || $shA->product_partner_expires_at >= $today);
            $bValid = $shB && (!$shB->product_partner_expires_at || $shB->product_partner_expires_at >= $today);
            $aTier = $shA->product_partner_tier ?? null;
            $bTier = $shB->product_partner_tier ?? null;

            $aRank = match (true) {
                $aValid && $aTier === 'product_top_450' && $aPcs >= $minBestSellerPcs => 1,
                $aValid && $aTier === 'product_top_450' => 2,
                $aValid && $aTier === 'product_featured_200' => 3,
                default => 4,
            };
            $bRank = match (true) {
                $bValid && $bTier === 'product_top_450' && $bPcs >= $minBestSellerPcs => 1,
                $bValid && $bTier === 'product_top_450' => 2,
                $bValid && $bTier === 'product_featured_200' => 3,
                default => 4,
            };

            return $aRank !== $bRank ? ($aRank <=> $bRank) : ($bPcs <=> $aPcs);
        })->values();

        return view('marketplace.search', compact('shops', 'products', 'shopSoldMap', 'productSoldMap', 'keyword'));
    }
}