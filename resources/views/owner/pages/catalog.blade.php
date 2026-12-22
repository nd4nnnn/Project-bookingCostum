@extends('owner.layouts.app')

@section('title', 'Produk & Harga')

@section('content')
    <div class="space-y-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold">Katalog Harga &amp; Produk Jadi</h1>
            <p class="text-xs sm:text-sm text-[#8E9491] mt-1">Atur promo diskon studio, daftar harga bahan kaos, jenis tinta sablon, serta produk kaos siap jual.</p>
        </div>

        {{-- Pengaturan Diskon Promo Studio --}}
        <div class="bg-[#131514] border border-[#222625] rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-base font-bold text-[#F5F7F6]">Promo Diskon Jasa Sablon Studio (%)</h2>
                    @if (($shop->discount_percent ?? 0) > 0)
                        <span class="px-2 py-0.5 rounded bg-[#29B373]/15 text-[#29B373] text-[10px] font-extrabold">
                            AKTIF {{ $shop->discount_percent }}%
                        </span>
                    @endif
                </div>
                <p class="text-xs text-[#8E9491] mt-1">
                    Menampilkan harga coret dan potongan diskon otomatis untuk pemesanan custom sablon studio. Isi <strong class="text-[#F5F7F6]">0</strong> untuk menonaktifkan.
                </p>
            </div>

            <form method="POST" action="{{ route('owner.shop.update') }}" class="flex items-center gap-2.5 shrink-0">
                @csrf
                @method('PATCH')
                <input type="hidden" name="name" value="{{ $shop->name }}">
                <input type="hidden" name="city" value="{{ $shop->city }}">
                <input type="hidden" name="whatsapp" value="{{ $shop->whatsapp }}">
                <input type="hidden" name="default_daily_quota" value="{{ $shop->default_daily_quota }}">
                <input type="hidden" name="description" value="{{ $shop->description }}">

                <div class="relative w-28">
                    <input type="number" name="discount_percent" value="{{ $shop->discount_percent ?? 0 }}" min="0" max="90" required
                        class="w-full pl-3.5 pr-8 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-sm font-bold text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-[#8E9491]">%</span>
                </div>

                <button type="submit"
                    class="px-4 py-2.5 rounded-xl bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] text-xs font-extrabold transition cursor-pointer">
                    Simpan Diskon
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Daftar Bahan Kaos --}}
            <div class="bg-[#131514] border border-[#222625] rounded-2xl p-6 space-y-4">
                <h2 class="text-base font-bold">Daftar Bahan Kaos</h2>

                <form method="POST" action="{{ route('owner.materials.store') }}" class="flex gap-2">
                    @csrf
                    <input type="text" name="name" placeholder="Nama bahan (mis. Combed 24s)" required
                        class="flex-1 px-3.5 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-xs text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                    <input type="number" name="price" placeholder="Harga" min="0" required
                        class="w-28 px-3.5 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-xs text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#29B373] text-[#0B0C0C] text-xs font-extrabold cursor-pointer">
                        Tambah
                    </button>
                </form>

                <div class="divide-y divide-[#1E2220]">
                    @forelse ($shop->materials as $mat)
                        <div class="py-3 flex items-center justify-between text-xs">
                            <div>
                                <span class="font-bold text-[#F5F7F6]">{{ $mat->name }}</span>
                                <span class="block text-[#8E9491]">Rp {{ number_format($mat->price, 0, ',', '.') }}</span>
                            </div>
                            <button type="button"
                                onclick="openDeleteModal('{{ route('owner.materials.destroy', $mat->id) }}', 'bahan kaos {{ addslashes($mat->name) }}')"
                                class="text-[#F2A6A6] hover:underline cursor-pointer">
                                Hapus
                            </button>
                        </div>
                    @empty
                        <p class="py-4 text-xs text-[#7C8380]">Belum ada bahan kaos.</p>
                    @endforelse
                </div>
            </div>

            {{-- Daftar Jenis Sablon --}}
            <div class="bg-[#131514] border border-[#222625] rounded-2xl p-6 space-y-4">
                <h2 class="text-base font-bold">Daftar Jenis Sablon</h2>

                <form method="POST" action="{{ route('owner.print-types.store') }}" class="flex gap-2">
                    @csrf
                    <input type="text" name="name" placeholder="Jenis sablon (mis. Plastisol)" required
                        class="flex-1 px-3.5 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-xs text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                    <input type="number" name="price" placeholder="Harga" min="0" required
                        class="w-28 px-3.5 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-xs text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#29B373] text-[#0B0C0C] text-xs font-extrabold cursor-pointer">
                        Tambah
                    </button>
                </form>

                <div class="divide-y divide-[#1E2220]">
                    @forelse ($shop->printTypes as $pt)
                        <div class="py-3 flex items-center justify-between text-xs">
                            <div>
                                <span class="font-bold text-[#F5F7F6]">{{ $pt->name }}</span>
                                <span class="block text-[#8E9491]">+Rp {{ number_format($pt->price, 0, ',', '.') }}</span>
                            </div>
                            <button type="button"
                                onclick="openDeleteModal('{{ route('owner.print-types.destroy', $pt->id) }}', 'jenis sablon {{ addslashes($pt->name) }}')"
                                class="text-[#F2A6A6] hover:underline cursor-pointer">
                                Hapus
                            </button>
                        </div>
                    @empty
                        <p class="py-4 text-xs text-[#7C8380]">Belum ada jenis sablon.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Card Produk Jadi Studio --}}
        <div class="bg-[#131514] border border-[#222625] rounded-2xl p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-[#F5F7F6]">Katalog Produk Jadi (Kaos + Sablon)</h2>
                    <p class="text-xs text-[#8E9491] mt-0.5">Tambahkan baju siap jual beserta pilihan warna dan diskon khusus produk agar tampil di etalase marketplace.</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-[#29B373]/15 border border-[#29B373]/35 text-[11px] font-bold text-[#29B373] self-start">
                    {{ $shop->products->count() }} Produk Aktif
                </span>
            </div>

            <form method="POST" action="{{ route('owner.products.store') }}" enctype="multipart/form-data"
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
                @csrf
                <div class="lg:col-span-4">
                    <label class="block text-[11px] text-[#8E9491] mb-1">Nama Produk *</label>
                    <input type="text" name="name" placeholder="Mis. Kaos Oversize Skull DTF" required
                        class="w-full px-3.5 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-xs text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                </div>

                <div class="lg:col-span-4">
                    <label class="block text-[11px] text-[#8E9491] mb-1">Model / Bahan</label>
                    <input type="text" name="category" placeholder="Mis. Combed 24s"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-xs text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                </div>

                <div class="lg:col-span-4">
                    <label class="block text-[11px] text-[#8E9491] mb-1">Pilihan Warna (pisahkan koma)</label>
                    <input type="text" name="colors" value="Hitam, Putih, Navy" placeholder="Hitam, Putih, Navy"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-xs text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                </div>

                <div class="lg:col-span-3">
                    <label class="block text-[11px] text-[#8E9491] mb-1">Harga Satuan (Rp) *</label>
                    <input type="number" name="price" placeholder="Mis. 95000" min="0" required
                        class="w-full px-3.5 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-xs text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                </div>

                <div class="lg:col-span-2">
                    <label class="block text-[11px] text-[#8E9491] mb-1">Diskon Produk (%)</label>
                    <input type="number" name="discount_percent" value="0" min="0" max="90"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-xs text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                </div>

                <div class="lg:col-span-2">
                    <label class="block text-[11px] text-[#8E9491] mb-1">Stok (Pcs) *</label>
                    <input type="number" name="stock" placeholder="Stok" min="1" value="10" required
                        class="w-full px-3.5 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-xs text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                </div>

                <div class="lg:col-span-3 relative">
                    <label class="block text-[11px] text-[#8E9491] mb-1">Foto Produk *</label>
                    <input type="file" id="productImageInput" name="image" accept="image/*" required
                        onchange="previewUploadImage(this, 'productImagePreview', 'productImagePlaceholder', 'productImageFileName')"
                        class="sr-only">
                    <label for="productImageInput"
                        class="flex items-center gap-2.5 px-3 py-1.5 rounded-xl bg-[#0D0E0E] border border-dashed border-[#2C3230] hover:border-[#29B373] active:scale-[0.99] transition cursor-pointer">
                        <div class="w-8 h-8 rounded-lg bg-[#161918] border border-[#262B29] overflow-hidden flex items-center justify-center shrink-0">
                            <img id="productImagePreview" src="" alt="Preview Foto Produk" class="hidden w-full h-full object-cover">
                            <svg id="productImagePlaceholder" class="w-4 h-4 text-[#29B373]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <circle cx="12" cy="13" r="3"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-[11px] font-bold text-[#F5F7F6] leading-tight">Pilih Foto / Kamera</p>
                            <p id="productImageFileName" class="text-[10px] text-[#7C8380] truncate">Galeri, File, atau Jepret</p>
                        </div>
                    </label>
                </div>

                <div class="lg:col-span-2 flex items-end">
                    <button type="submit"
                        class="w-full py-2.5 px-4 rounded-xl bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] text-xs font-extrabold transition cursor-pointer">
                        + Tambah Produk
                    </button>
                </div>
            </form>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @forelse ($shop->products as $product)
                    @php
                        $pDisc = (int) ($product->discount_percent ?? 0);
                        $pFinal = $pDisc > 0 ? round($product->price * (100 - $pDisc) / 100) : $product->price;
                    @endphp
                    <div class="bg-[#0D0E0E] border border-[#222625] rounded-xl overflow-hidden flex flex-col justify-between">
                        <div>
                            <div class="relative">
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-40 object-cover">
                                @if ($pDisc > 0)
                                    <span class="absolute top-2 right-2 px-2 py-0.5 rounded bg-[#C75D5D] text-[#F5F7F6] text-[10px] font-extrabold">
                                        -{{ $pDisc }}%
                                    </span>
                                @endif
                            </div>
                            <div class="p-3 space-y-1">
                                @if ($product->category)
                                    <span class="inline-block px-2 py-0.5 rounded bg-[#181C1A] text-[10px] text-[#8E9491]">{{ $product->category }}</span>
                                @endif
                                <p class="text-xs font-bold text-[#F5F7F6] line-clamp-1">{{ $product->name }}</p>
                                @if ($pDisc > 0)
                                    <p class="text-[10px] text-[#6E7572] line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                @endif
                                <p class="text-xs font-extrabold text-[#29B373]">Rp {{ number_format($pFinal, 0, ',', '.') }}</p>
                                <p class="text-[10px] text-[#7C8380]">Warna: {{ $product->colors ?: 'Hitam, Putih, Navy' }}</p>
                                <p class="text-[10px] text-[#7C8380]">Stok: {{ $product->stock }} pcs</p>
                            </div>
                        </div>
                        <div class="px-3 py-2 flex items-center justify-between border-t border-[#1E2220]">
                            <button type="button"
                                onclick="openEditProductModal(this)"
                                data-action="{{ route('owner.products.update', $product->id) }}"
                                data-name="{{ $product->name }}"
                                data-category="{{ $product->category }}"
                                data-colors="{{ $product->colors ?: 'Hitam, Putih, Navy' }}"
                                data-price="{{ $product->price }}"
                                data-discount="{{ $pDisc }}"
                                data-stock="{{ $product->stock }}"
                                data-image="{{ asset('storage/' . $product->image) }}"
                                class="text-[11px] font-bold text-[#29B373] hover:underline cursor-pointer">
                                Edit
                            </button>

                            <button type="button"
                                onclick="openDeleteModal('{{ route('owner.products.destroy', $product->id) }}', 'produk {{ addslashes($product->name) }}')"
                                class="text-[11px] font-semibold text-[#F2A6A6] hover:underline cursor-pointer">
                                Hapus
                            </button>
                        </div>
                    </div>
                @empty
                    <p class="col-span-full text-xs text-[#7C8380]">Belum ada produk kaos sablon yang ditambahkan.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection