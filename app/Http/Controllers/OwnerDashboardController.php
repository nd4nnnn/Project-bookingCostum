<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Order;
use App\Models\Portfolio;
use App\Models\PrintType;
use App\Models\Product;
use App\Models\ProductionQuota;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;

class OwnerDashboardController extends Controller
{
    private function getOwnerShop(): Shop
    {
        return Shop::where('user_id', Auth::id())->firstOrFail();
    }

    public function index()
    {
        return $this->dp();
    }

    // Halaman 1: Verifikasi DP & Statistik
    public function dp()
    {
        $shop =$this->getOwnerShop();
        $orders = Order::where('shop_id',$shop->id)
            ->with(['material', 'printType'])
            ->latest()
            ->get();

        return view('owner.pages.dp', compact('shop', 'orders'));
    }

    // Halaman 2: Kontrol Kuota Kalender
    public function calendar()
    {
        $shop =$this->getOwnerShop();
        $quotas = ProductionQuota::where('shop_id',$shop->id)
            ->get()
            ->keyBy('date');

        $schedules = ProductionQuota::where('shop_id',$shop->id)
            ->orderBy('date')
            ->get()
            ->map(function ($q) {
                $type =$q->is_closed ? 'deadline' : 'production';
                $label =$q->is_closed
                    ? "Tutup Kuota ({$q->used_quota}/{$q->max_quota} Pcs)"
                    : "Kuota {$q->used_quota}/{$q->max_quota} Pcs";

                return [
                    'date' => (string) $q->date,
                    'name' => $label,
                    'type' => $type,
                ];
            })
            ->values()
            ->all();

        $usedQuota = (int) ProductionQuota::where('shop_id',$shop->id)->sum('used_quota');

        $viewName = View::exists('owner.pages.calendar')
            ? 'owner.pages.calendar'
            : 'owner.pages.calender';

        return view($viewName, compact('shop', 'quotas', 'schedules', 'usedQuota'));
    }

    // Halaman 3: Update Tahapan Produksi
    public function production()
    {
        $shop =$this->getOwnerShop();
        $orders = Order::where('shop_id',$shop->id)
            ->latest()
            ->get();
        $productionStages =$shop->stages_list;

        return view('owner.pages.production', compact('shop', 'orders', 'productionStages'));
    }

    // Halaman 4: Katalog Bahan, Jenis Sablon, Diskon & Produk Jadi
    public function catalog()
    {
        $shop = Shop::where('user_id', Auth::id())
            ->with(['materials', 'printTypes', 'products'])
            ->firstOrFail();

        return view('owner.pages.catalog', compact('shop'));
    }

    // Halaman 5: Profil Studio, Logo & Akun Owner
    public function profile()
    {
        $shop = Shop::where('user_id', Auth::id())
            ->with(['portfolios'])
            ->firstOrFail();

        return view('owner.pages.profile', compact('shop'));
    }

    // Halaman 6: Upgrade Lapak Toko & Produk Jadi
    public function upgrade()
    {
        $shop =$this->getOwnerShop();

        return view('owner.pages.upgrade', compact('shop'));
    }

    // 1. Verifikasi / Tolak DP Order (plus metode bayar & bukti transfer)
    public function verifyDp(Request $request, Order$order)
    {
        $shop =$this->getOwnerShop();
        if ($order->shop_id !==$shop->id) {
            abort(403);
        }

        $validated =$request->validate([
            'dp_status'      => ['required', 'in:verified,rejected'],
            'payment_method' => ['nullable', 'string', 'max:50'],
            'dp_proof'       => ['nullable', 'image', 'max:5120'],
        ]);

        $extraNotes = [];
        if (!empty($validated['payment_method'])) {
            $extraNotes[] = 'Metode DP: ' .$validated['payment_method'];
        }
        if ($request->hasFile('dp_proof')) {$proofPath = $request->file('dp_proof')->store('dp_proofs', 'public');$extraNotes[] = 'Bukti DP: ' . asset('storage/' . $proofPath);
        }

        $updatedNotes =$order->design_notes;
        if (!empty($extraNotes)) {
            $updatedNotes = trim(($updatedNotes ? $updatedNotes . ' \vert{} ' : '') . implode(' \vert{} ', $extraNotes));
        }

        $order->update([
            'dp_status'    => $validated['dp_status'],
            'design_notes' => $updatedNotes,
        ]);

        return back()->with('success', 'Pembayaran DP invoice ' . $order->invoice_number . ' berhasil diverifikasi & kuota dikunci.');
    }

    // 2. Update Tahap Produksi Order (Dinamis sesuai tahapan milik studio)
    public function updateStage(Request $request, Order$order)
    {
        $shop =$this->getOwnerShop();
        if ($order->shop_id !==$shop->id) {
            abort(403);
        }

        $stages =$shop->stages_list;
        $maxStage = count($stages);

        $request->validate([
            'production_stage' => ['required', 'integer', 'min:1', 'max:' . $maxStage],
        ]);

        $stageIndex = (int)$request->production_stage;
        $stageName =$stages[$stageIndex - 1] ?? ('Tahap ' .$stageIndex);

        $order->update([
            'production_stage' => $stageIndex,
        ]);

        return back()->with('success', 'Progres ' . $order->invoice_number . ' diperbarui ke: ' .$stageName . '.');
    }

    // 2B. Simpan Custom Alur Tahapan Produksi Studio (Tanpa Migration)
    public function updateProductionStages(Request $request)
    {
        $shop =$this->getOwnerShop();

        $validated =$request->validate([
            'stages'   => ['required', 'array', 'min:2', 'max:10'],
            'stages.*' => ['required', 'string', 'max:60'],
        ], [
            'stages.min'        => 'Minimal harus ada 2 tahapan produksi.',
            'stages.max'        => 'Maksimal 10 tahapan produksi.',
            'stages.*.required' => 'Nama tahapan tidak boleh kosong.',
        ]);

        $cleanStages = array_values(array_map('trim',$validated['stages']));

        Storage::disk('local')->put(
            "shop_stages/shop_{$shop->id}.json",
            json_encode($cleanStages, JSON_PRETTY_PRINT)
        );

        return back()->with('success', 'Alur tahapan produksi studio (' . count($cleanStages) . ' tahap) berhasil disimpan!');
    }

    // 3. Simpan / Update Kuota Tanggal Tertentu (termasuk klik toggle dari kalender)
    public function storeQuota(Request $request)
    {
        $shop =$this->getOwnerShop();

        if ($request->boolean('quick_toggle')) {$request->validate(['date' => ['required', 'date']]);

            $quota = ProductionQuota::firstOrCreate(
                ['shop_id' => $shop->id, 'date' =>$request->date],
                ['max_quota' => $shop->default_daily_quota, 'used_quota' => 0, 'is_closed' => false]
            );

            $quota->update(['is_closed' => !$quota->is_closed]);

            return back()->with('success', 'Status kuota tanggal ' . $request->date . ' diperbarui.');
        }

        $validated =$request->validate([
            'date'      => ['required', 'date'],
            'max_quota' => ['required', 'integer', 'min:0'],
            'is_closed' => ['nullable', 'boolean'],
        ]);

        ProductionQuota::updateOrCreate(
            [
                'shop_id' => $shop->id,
                'date'    => $validated['date'],
            ],
            [
                'max_quota' => $validated['max_quota'],
                'is_closed' => $request->boolean('is_closed'),
            ]
        );

        return back()->with('success', 'Jadwal kuota tanggal ' . $validated['date'] . ' berhasil disimpan.');
    }

    // 4. Tambah & Hapus Bahan Kaos
    public function storeMaterial(Request $request)
    {
        $shop =$this->getOwnerShop();

        $validated =$request->validate([
            'name'  => ['required', 'string', 'max:100'],
            'price' => ['required', 'integer', 'min:0'],
        ]);

        $shop->materials()->create($validated);

        return back()->with('success', 'Bahan kaos berhasil ditambahkan.');
    }

    public function destroyMaterial(Material $material)
    {
        if ($material->shop_id !==$this->getOwnerShop()->id) {
            abort(403);
        }

        $material->delete();
        return back()->with('success', 'Bahan kaos dihapus.');
    }

    // 5. Tambah & Hapus Jenis Sablon
    public function storePrintType(Request $request)
    {
        $shop =$this->getOwnerShop();

        $validated =$request->validate([
            'name'  => ['required', 'string', 'max:100'],
            'price' => ['required', 'integer', 'min:0'],
        ]);

        $shop->printTypes()->create($validated);

        return back()->with('success', 'Jenis sablon berhasil ditambahkan.');
    }

    public function destroyPrintType(PrintType $printType)
    {
        if ($printType->shop_id !==$this->getOwnerShop()->id) {
            abort(403);
        }

        $printType->delete();
        return back()->with('success', 'Jenis sablon dihapus.');
    }

    // 6. Tambah & Hapus Portofolio / Logo Studio
    public function storePortfolio(Request $request)
    {
        $shop =$this->getOwnerShop();

        $validated =$request->validate([
            'title'       => ['required', 'string', 'max:120'],
            'category'    => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:400'],
            'image'       => ['required', 'image', 'max:2048'],
        ]);

        $path =$request->file('image')->store('portfolios', 'public');

        $shop->portfolios()->create([
            'title'       => $validated['title'],
            'category'    => $validated['category'] ?? 'Custom Sablon',
            'description' => $validated['description'] ?? null,
            'image'       => $path,
        ]);

        return back()->with('success', 'Foto berhasil diunggah.');
    }

    public function destroyPortfolio(Portfolio $portfolio)
    {
        if ($portfolio->shop_id !==$this->getOwnerShop()->id) {
            abort(403);
        }

        if ($portfolio->image) {
            Storage::disk('public')->delete($portfolio->image);
        }

        $portfolio->delete();
        return back()->with('success', 'Item dihapus.');
    }

    // 6B. Tambah, Edit & Hapus Produk Jadi (Kaos + Sablon, Warna, Stok & Diskon Khusus Produk)
    public function storeProduct(Request $request)
    {
        $shop =$this->getOwnerShop();

        $validated =$request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'category'         => ['nullable', 'string', 'max:100'],
            'colors'           => ['nullable', 'string', 'max:150'],
            'price'            => ['required', 'integer', 'min:0'],
            'discount_percent' => ['nullable', 'integer', 'min:0', 'max:90'],
            'stock'            => ['required', 'integer', 'min:1'],
            'image'            => ['required', 'image', 'max:3072'],
            'description'      => ['nullable', 'string', 'max:500'],
        ]);

        $path =$request->file('image')->store('products', 'public');

        $shop->products()->create([
            'name'             => $validated['name'],
            'category'         => $validated['category'] ?? null,
            'colors'           => $validated['colors'] ?? 'Hitam, Putih, Navy',
            'price'            => $validated['price'],
            'discount_percent' => (int) ($validated['discount_percent'] ?? 0), 'stock'            =>$validated['stock'],
            'image'            => $path,
            'description'      => $validated['description'] ?? null,
        ]);

        return back()->with('success', 'Produk berhasil ditambahkan ke katalog!');
    }

    public function updateProduct(Request $request, Product$product)
    {
        if ($product->shop_id !==$this->getOwnerShop()->id) {
            abort(403);
        }

        $validated =$request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'category'         => ['nullable', 'string', 'max:100'],
            'colors'           => ['nullable', 'string', 'max:150'],
            'price'            => ['required', 'integer', 'min:0'],
            'discount_percent' => ['nullable', 'integer', 'min:0', 'max:90'],
            'stock'            => ['required', 'integer', 'min:0'],
            'image'            => ['nullable', 'image', 'max:3072'],
        ]);

        $imagePath =$product->image;
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath =$request->file('image')->store('products', 'public');
        }

        $product->update([
            'name'             => $validated['name'],
            'category'         => $validated['category'] ?? null,
            'colors'           => $validated['colors'] ?: 'Hitam, Putih, Navy',
            'price'            => $validated['price'],
            'discount_percent' => (int) ($validated['discount_percent'] ?? 0), 'stock'            =>$validated['stock'],
            'image'            => $imagePath,
        ]);

        return back()->with('success', 'Produk "' . $product->name . '" berhasil diperbarui!');
    }

    public function destroyProduct(Product $product)
    {
        if ($product->shop_id !==$this->getOwnerShop()->id) {
            abort(403);
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }

    // 7. Update Profil Akun Pemilik, Kuota Harian, Diskon Toko & Profil Studio
    public function updateShop(Request $request)
    {
        $shop =$this->getOwnerShop();

        /** @var \App\Models\User $user */$user = Auth::user();

        $validated =$request->validate([
            'owner_name'          => ['nullable', 'string', 'max:100'],
            'owner_phone'         => ['nullable', 'string', 'max:20'],
            'name'                => ['required', 'string', 'max:100'],
            'city'                => ['required', 'string', 'max:100'],
            'whatsapp'            => ['required', 'string', 'max:20'],
            'default_daily_quota' => ['nullable', 'integer', 'min:1'],
            'discount_percent'    => ['nullable', 'integer', 'min:0', 'max:90'],
            'description'         => ['nullable', 'string', 'max:500'],
        ]);

        if (!empty($validated['owner_name']) || !empty($validated['owner_phone'])) {$user->update([
                'name'  => $validated['owner_name'] ?? $user->name,
                'phone' => $validated['owner_phone'] ?? $user->phone,
            ]);
        }

        $shop->update([
            'name'                => $validated['name'],
            'city'                => $validated['city'],
            'whatsapp'            => $validated['whatsapp'],
            'default_daily_quota' => $validated['default_daily_quota'] ?? $shop->default_daily_quota,
            'discount_percent'    => $request->has('discount_percent') ? (int) $validated['discount_percent'] :$shop->discount_percent,
            'description'         => $validated['description'] ?? $shop->description,
        ]);

        return back()->with('success', 'Pengaturan studio berhasil diperbarui.');
    }

    // 8. Tripwire Rp99.000: Request Fast-Track Approved & Auto-Setup Katalog
    public function requestFastTrack(Request $request)
    {
        $shop =$this->getOwnerShop();

        $shop->update([
            'fast_track_status' => 'requested',
        ]);

        return back()->with('success', 'Permintaan Fast-Track Approved & Setup Katalog (Rp99.000) terkirim! Silakan konfirmasi pembayaran ke Admin InkVibe.');
    }

    // 9. Profit Maximizer: Request Sewa Lapak Toko Studio & Produk Jadi
    public function requestTopPartner(Request $request)
    {
        $shop =$this->getOwnerShop();

        $validated =$request->validate([
            'package' => ['required', 'in:featured_300,top_750,product_featured_200,product_top_450'],
        ]);

        $pkg =$validated['package'];
        $isProductPkg = str_starts_with($pkg, 'product_');

        if ($isProductPkg) {
            if (Schema::hasColumn('shops', 'product_partner_tier')) {
                $shop->forceFill([
                    'product_partner_tier' => 'pending_' . $pkg,
                ])->save();
            } else {
                $shop->update([
                    'partner_tier' => 'pending_' . $pkg,
                ]);
            }
        } else {
            $shop->update([
                'partner_tier' => 'pending_' . $pkg,
            ]);
        }

        $packageLabels = [
            'featured_300'         => 'Verified Priority Toko (Rp300.000/bulan)',
            'top_750'              => 'Top Verified Partner Toko #1 (Rp750.000/bulan)',
            'product_featured_200' => 'Verified Priority Produk (Rp200.000/bulan)',
            'product_top_450'      => 'Top Product Partner #1 (Rp450.000/bulan)',
        ];

        $label =$packageLabels[$pkg] ?? $pkg;

        return back()->with('success', 'Pengajuan paket ' . $label . ' berhasil dibuat! Selesaikan pembayaran agar etalase langsung naik ke posisi teratas.');
    }
}