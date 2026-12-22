@extends('owner.layouts.app')

@section('title', 'Profil & Akun')

@section('content')
    <div class="space-y-6 max-w-4xl">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Profil Studio &amp; Akun Pemilik</h1>
                <p class="text-xs sm:text-sm text-[#8E9491] mt-1">Perbarui logo studio, nomor WhatsApp aktif, data studio, dan kontak pemilik kapan saja.</p>
            </div>

            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#29B373]/15 border border-[#29B373]/40 text-[#29B373] text-xs font-bold self-start">
                <span class="w-2 h-2 rounded-full bg-[#29B373]"></span>
                Status Mitra: Aktif
            </span>
        </div>

        {{-- Card Logo Studio --}}
        <div class="bg-[#131514] border border-[#222625] rounded-2xl p-6 space-y-5">
            <div>
                <h2 class="text-base font-bold text-[#F5F7F6]">Logo Studio</h2>
                <p class="text-xs text-[#8E9491] mt-0.5">Foto atau logo utama yang tampil sebagai sampul kartu studio Anda di halaman depan marketplace.</p>
            </div>

            <form method="POST" action="{{ route('owner.portfolios.store') }}" enctype="multipart/form-data"
                class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 relative">
                @csrf
                <input type="hidden" name="title" value="Logo Studio">
                <input type="hidden" name="category" value="Logo Studio">

                <input type="file" id="studioLogoInput" name="image" accept="image/*" required
                    onchange="previewUploadImage(this, 'studioLogoPreview', 'studioLogoPlaceholder', 'studioLogoFileName')"
                    class="sr-only">

                <label for="studioLogoInput"
                    class="flex-1 flex items-center gap-3 p-3 rounded-xl bg-[#0D0E0E] border border-dashed border-[#2C3230] hover:border-[#29B373] active:scale-[0.99] transition cursor-pointer">
                    <div class="w-11 h-11 rounded-lg bg-[#161918] border border-[#262B29] overflow-hidden flex items-center justify-center shrink-0">
                        <img id="studioLogoPreview" src="" alt="Preview Logo Studio" class="hidden w-full h-full object-cover">
                        <svg id="studioLogoPlaceholder" class="w-5 h-5 text-[#29B373]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                            <circle cx="12" cy="13" r="3"/>
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold text-[#F5F7F6]">Pilih Logo / Buka Kamera</p>
                        <p id="studioLogoFileName" class="text-[11px] text-[#7C8380] truncate mt-0.5">Galeri Foto, File Manager, atau Kamera Langsung</p>
                    </div>
                </label>

                <button type="submit"
                    class="py-3.5 px-6 rounded-xl bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] text-xs font-extrabold transition cursor-pointer shrink-0">
                    Upload Logo
                </button>
            </form>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @forelse ($shop->portfolios as $item)
                    <div class="bg-[#0D0E0E] border border-[#222625] rounded-xl overflow-hidden">
                        <img src="{{ asset('storage/' . $item->image) }}" alt="Logo Studio" class="w-full h-36 object-cover">
                        <div class="p-2.5 flex justify-end border-t border-[#1E2220]">
                            <button type="button"
                                onclick="openDeleteModal('{{ route('owner.portfolios.destroy', $item->id) }}', 'logo studio ini')"
                                class="text-[11px] font-semibold text-[#F2A6A6] hover:underline cursor-pointer">
                                Hapus
                            </button>
                        </div>
                    </div>
                @empty
                    <p class="col-span-full text-xs text-[#7C8380]">Belum ada logo studio yang diunggah.</p>
                @endforelse
            </div>
        </div>

        <form method="POST" action="{{ route('owner.shop.update') }}" class="space-y-6">
            @csrf
            @method('PATCH')
            <input type="hidden" name="default_daily_quota" value="{{ $shop->default_daily_quota }}">

            {{-- Card 1: Informasi Akun Pemilik --}}
            <div class="bg-[#131514] border border-[#222625] rounded-2xl p-6 space-y-4">
                <div>
                    <h2 class="text-base font-bold text-[#F5F7F6]">Data Akun Pemilik (Owner)</h2>
                    <p class="text-xs text-[#8E9491] mt-0.5">Identitas pengelola akun yang didaftarkan di InkVibe.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#C8CECB] mb-1.5">Nama Lengkap Pemilik</label>
                        <input type="text" name="owner_name" value="{{ old('owner_name', auth()->user()->name) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-xs sm:text-sm text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#C8CECB] mb-1.5">Email Login</label>
                        <input type="email" value="{{ auth()->user()->email }}" disabled
                            class="w-full px-3.5 py-2.5 rounded-xl bg-[#0D0E0E]/60 border border-[#1E2220] text-xs sm:text-sm text-[#6E7572] cursor-not-allowed">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#C8CECB] mb-1.5">No. HP / WA Pribadi</label>
                        <input type="text" name="owner_phone" value="{{ old('owner_phone', auth()->user()->phone) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-xs sm:text-sm text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                    </div>
                </div>
            </div>

            {{-- Card 2: Profil & Kontak WhatsApp Studio --}}
            <div class="bg-[#131514] border border-[#222625] rounded-2xl p-6 space-y-5">
                <div>
                    <h2 class="text-base font-bold text-[#F5F7F6]">Profil &amp; Kontak Studio Publik</h2>
                    <p class="text-xs text-[#8E9491] mt-0.5">Ganti nomor WhatsApp di bawah ini jika nomor admin lama sudah tidak aktif.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#C8CECB] mb-1.5">Nama Studio Sablon</label>
                        <input type="text" name="name" value="{{ old('name', $shop->name) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-xs sm:text-sm text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#C8CECB] mb-1.5">Kota / Lokasi Studio</label>
                        <input type="text" name="city" value="{{ old('city', $shop->city) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-xs sm:text-sm text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#29B373] mb-1.5">No. WhatsApp Admin Studio *</label>
                        <input type="text" name="whatsapp" value="{{ old('whatsapp', $shop->whatsapp) }}" placeholder="6281234567890" required
                            class="w-full px-3.5 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#29B373]/50 text-xs sm:text-sm font-bold text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                        <span class="block text-[10px] text-[#8E9491] mt-1">Tujuan chat otomatis saat pelanggan kirim bukti DP.</span>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#C8CECB] mb-1.5">Deskripsi Singkat Studio</label>
                    <textarea name="description" rows="3" placeholder="Ceritakan keunggulan sablon, minimal order, atau jam operasional studio..."
                        class="w-full px-3.5 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-xs sm:text-sm text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">{{ old('description', $shop->description) }}</textarea>
                </div>

                <div class="pt-2 flex items-center justify-between gap-4 border-t border-[#1E2220]">
                    <span class="text-[11px] text-[#7C8380]">Perubahan langsung tampil di halaman depan InkVibe.</span>
                    <button type="submit"
                        class="px-6 py-3 rounded-xl bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] text-xs sm:text-sm font-extrabold transition cursor-pointer">
                        Simpan Perubahan Profil
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection