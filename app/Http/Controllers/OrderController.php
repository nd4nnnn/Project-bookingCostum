<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Order;
use App\Models\PrintType;
use App\Models\Product;
use App\Models\ProductionQuota;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    // Halaman Dashboard Pelanggan (Tracking 5 Tahap Produksi)
    public function customerDashboard()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with(['shop', 'material', 'printType'])
            ->latest()
            ->get();

        return view('customer.dashboard', compact('orders'));
    }

    // Update Profil Pelanggan
    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    // Halaman Step 3: Pesanan Berhasil Dibuat & Preview WA
    public function confirmation(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load(['shop', 'material', 'printType']);

        return view('customer.confirmation', compact('order'));
    }

    // Proses Booking Jadwal & Pembuatan Invoice Order (Custom Sablon & Produk Jadi)
    public function store(Request $request, Shop $shop)
    {
        if ($shop->status !== 'approved') {
            abort(404);
        }

        $isProductOrder = $request->filled('product_id');

        $validated = $request->validate([
            'product_id'      => ['nullable', 'exists:products,id'],
            'variant_detail'  => ['nullable', 'string', 'max:255'],
            'order_mode'      => ['required', 'in:preorder,sample'],
            'material_id'     => [$isProductOrder ? 'nullable' : 'required', 'exists:materials,id'],
            'print_type_id'   => [$isProductOrder ? 'nullable' : 'required', 'exists:print_types,id'],
            'production_date' => ['required', 'date', 'after_or_equal:today'],
            'qty_s'           => ['nullable', 'integer', 'min:0'],
            'qty_m'           => ['nullable', 'integer', 'min:0'],
            'qty_l'           => ['nullable', 'integer', 'min:0'],
            'qty_xl'          => ['nullable', 'integer', 'min:0'],
            'qty_xxl'         => ['nullable', 'integer', 'min:0'],
            'is_express'      => ['nullable', 'boolean'],
            'design_file'     => ['nullable', 'file', 'mimes:png,jpg,jpeg,pdf,cdr', 'max:10240'],
            'design_notes'    => ['nullable', 'string', 'max:500'],
        ]);

        $product = null;
        $material = null;
        $printType = null;

        if ($isProductOrder) {
            $product = Product::where('shop_id', $shop->id)->findOrFail($validated['product_id']);
            // Fallback relasi material & printType jika tersedia di studio
            $material = Material::where('shop_id', $shop->id)->first();
            $printType = PrintType::where('shop_id', $shop->id)->first();
        } else {
            $material = Material::where('shop_id', $shop->id)->findOrFail($validated['material_id']);
            $printType = PrintType::where('shop_id', $shop->id)->findOrFail($validated['print_type_id']);
        }

        $isSample = !$isProductOrder && ($validated['order_mode'] === 'sample');
        $qtyS   = $isSample ? 0 : (int) ($validated['qty_s'] ?? 0);
        $qtyM   = $isSample ? 1 : (int) ($validated['qty_m'] ?? 0);
        $qtyL   = $isSample ? 0 : (int) ($validated['qty_l'] ?? 0);
        $qtyXl  = $isSample ? 0 : (int) ($validated['qty_xl'] ?? 0);
        $qtyXxl = $isSample ? 0 : (int) ($validated['qty_xxl'] ?? 0);

        $totalQty = $isSample ? 1 : ($qtyS + $qtyM + $qtyL + $qtyXl + $qtyXxl);

        if ($totalQty < 1) {
            return back()
                ->withInput()
                ->withErrors(['quantity' => 'Minimal pemesanan adalah 1 pcs. Silakan isi jumlah ukuran kaos.']);
        }

        if ($product && $product->stock < $totalQty) {
            return back()
                ->withInput()
                ->withErrors(['quantity' => 'Stok produk "' . $product->name . '" tidak mencukupi (Tersisa: ' . $product->stock . ' pcs).']);
        }

        $designPath = null;
        if ($request->hasFile('design_file')) {
            $designPath = $request->file('design_file')->store('designs', 'public');
        }

        return DB::transaction(function () use ($shop, $product, $material, $printType, $validated, $isSample, $qtyS, $qtyM, $qtyL, $qtyXl, $qtyXxl, $totalQty, $designPath, $request) {
            $quota = ProductionQuota::firstOrCreate(
                [
                    'shop_id' => $shop->id,
                    'date'    => $validated['production_date'],
                ],
                [
                    'max_quota'  => $shop->default_daily_quota,
                    'used_quota' => 0,
                    'is_closed'  => false,
                ]
            );

            $remaining = $quota->max_quota - $quota->used_quota;

            if ($quota->is_closed || $remaining < $totalQty) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'production_date' => 'Kuota jadwal tanggal ' . $validated['production_date'] . ' tidak mencukupi (Sisa: ' . max(0, $remaining) . ' pcs). Pilih tanggal lain.',
                    ]);
            }

            $quota->increment('used_quota', $totalQty);

            if ($product) {
                $product->decrement('stock', $totalQty);
            }

            // Hitung harga satuan setelah diskon (diskon produk untuk produk jadi, diskon toko untuk custom sablon)
            $rawUnitPrice = $product
                ? (int) $product->price
                : ($material->price + $printType->price);

            $discountPercent = $product
                ? (int) ($product->discount_percent ?? 0)
                : (int) ($shop->discount_percent ?? 0);

            $unitPrice = $discountPercent > 0
                ? (int) round($rawUnitPrice * (100 - $discountPercent) / 100)
                : $rawUnitPrice;

            $isExpress = $request->boolean('is_express');
            $expressFee = $isExpress ? 350000 : 0;

            $totalPrice = ($unitPrice * $totalQty) + $expressFee;
            $dpAmount = (int) ceil($totalPrice * 0.5);

            $sizeParts = [];
            if ($qtyS > 0) $sizeParts[] = "S:{$qtyS}";
            if ($qtyM > 0) $sizeParts[] = "M:{$qtyM}";
            if ($qtyL > 0) $sizeParts[] = "L:{$qtyL}";
            if ($qtyXl > 0) $sizeParts[] = "XL:{$qtyXl}";
            if ($qtyXxl > 0) $sizeParts[] = "XXL:{$qtyXxl}";

            $sizeSummary = $isSample
                ? 'Sample Satuan (1 Pcs - Size M)'
                : implode(', ', $sizeParts);

            if ($product) {
                $notesArray = [
                    'Tipe: Produk Jadi (' . $product->name . ')',
                ];
                if (!empty($validated['variant_detail'])) {
                    $notesArray[] = 'Varian: ' . $validated['variant_detail'];
                } else {
                    $notesArray[] = 'Ukuran: ' . $sizeSummary;
                }
            } else {
                $notesArray = [
                    'Tipe: ' . ($isSample ? 'Sample Satuan' : 'Pre-Order Komunitas'),
                    'Ukuran: ' . $sizeSummary,
                ];
            }

            if ($discountPercent > 0) {
                $notesArray[] = ($product ? 'Diskon Produk: ' : 'Promo Diskon Studio: ') . $discountPercent . '%';
            }
            if ($isExpress) {
                $notesArray[] = 'Add-on: Express 3 Hari & Kemasan Premium (+Rp 350.000)';
            }
            if ($designPath) {
                $notesArray[] = 'File Desain: ' . asset('storage/' . $designPath);
            }
            if (!empty($validated['design_notes'])) {
                $notesArray[] = 'Catatan: ' . $validated['design_notes'];
            }

            $prefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $shop->name), 0, 3)) ?: 'INV';
            $invoice = $prefix . '-' . now()->format('Ymd') . '-' . strtoupper(Str::random(3));

            $user = Auth::user();

            $order = Order::create([
                'invoice_number'    => $invoice,
                'user_id'           => $user->id,
                'shop_id'           => $shop->id,
                'material_id'       => $material?->id,
                'print_type_id'     => $printType?->id,
                'customer_name'     => $user->name,
                'customer_whatsapp' => $user->phone ?? '-',
                'quantity'          => $totalQty,
                'production_date'   => $validated['production_date'],
                'unit_price'        => $unitPrice,
                'total_price'       => $totalPrice,
                'dp_amount'         => $dpAmount,
                'dp_status'         => 'pending',
                'production_stage'  => 1,
                'design_notes'      => implode(' | ', $notesArray),
            ]);

            return redirect()->route('orders.confirmation', $order->invoice_number);
        });
    }
}