{{-- MODAL 1: VERIFIKASI PEMBAYARAN DP --}}
<div id="dpVerifyModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 backdrop-blur-sm px-4">
    <div class="w-full max-w-md bg-[#141716] border border-[#2A2F2D] rounded-2xl p-6 shadow-2xl space-y-5">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-extrabold text-[#F5F7F6]">Verifikasi Pembayaran DP</h3>
                <p id="dpModalInvoiceLabel" class="text-[11px] text-[#8E9491] mt-0.5"></p>
            </div>
            <button type="button" onclick="closeDpModal()"
                class="w-8 h-8 rounded-lg hover:bg-[#1F2422] text-[#8E9491] hover:text-[#F5F7F6] flex items-center justify-center text-lg transition cursor-pointer">
                &times;
            </button>
        </div>

        <form id="dpVerifyForm" method="POST" action="" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PATCH')
            <input type="hidden" name="dp_status" value="verified">

            <div>
                <label class="block text-xs font-medium text-[#9AA19E] mb-1.5">Nominal DP Diterima</label>
                <input type="text" id="dpModalAmountInput" readonly
                    class="w-full px-4 py-3 rounded-xl bg-[#1A1E1C] border border-[#2C3230] text-sm font-bold text-[#F5F7F6] focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-medium text-[#9AA19E] mb-1.5">Metode Pembayaran</label>
                <select name="payment_method"
                    class="w-full px-4 py-3 rounded-xl bg-[#1A1E1C] border border-[#2C3230] text-sm font-medium text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                    <option value="Transfer Bank">Transfer Bank</option>
                    <option value="DANA">DANA</option>
                    <option value="Tunai">Tunai</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-[#9AA19E] mb-2">Bukti Transfer</label>
                <div class="flex items-center gap-3.5">
                    <label for="dpProofInput"
                        class="w-16 h-16 rounded-xl bg-[#1A1E1C] border border-[#2C3230] hover:border-[#29B373] overflow-hidden flex items-center justify-center cursor-pointer transition shrink-0 relative group">
                        <img id="dpProofPreviewImg" src="" alt="Preview Bukti" class="hidden w-full h-full object-cover">
                        <div id="dpProofPlaceholder" class="text-center text-[#8E9491] group-hover:text-[#F5F7F6]">
                            <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                    </label>

                    <div class="text-xs">
                        <label for="dpProofInput" class="font-semibold text-[#F5F7F6] hover:text-[#29B373] cursor-pointer underline">
                            Upload Screenshot Struk
                        </label>
                        <p id="dpProofFileName" class="text-[11px] text-[#7C8380] mt-0.5">Opsional &bull; Format JPG/PNG (Maks 5MB)</p>
                    </div>

                    <input type="file" name="dp_proof" id="dpProofInput" accept="image/*" onchange="previewDpProof(this)" class="hidden">
                </div>
            </div>

            <div class="pt-2">
                <button type="submit"
                    class="w-full py-3.5 px-4 rounded-xl bg-[#F5F7F6] hover:bg-[#E2E6E4] text-[#0B0C0C] text-xs sm:text-sm font-extrabold transition cursor-pointer">
                    Konfirmasi &amp; Kunci Kuota Kalender
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL 2: KONFIRMASI UPGRADE LAPAK & REDIRECT WA --}}
@php
    $adminWhatsappNumber = preg_replace('/[^0-9]/', '', env('ADMIN_WHATSAPP', '6281234567890'));
@endphp
<div id="upgradeConfirmModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 backdrop-blur-sm px-4">
    <div class="w-full max-w-md bg-[#141716] border border-[#2A2F2D] rounded-2xl p-6 shadow-2xl space-y-5">
        <div class="flex items-start justify-between gap-3">
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded bg-[#29B373]/15 text-[#29B373] text-[10px] font-extrabold uppercase tracking-wider">
                    Konfirmasi Slot Partner
                </span>
                <h3 class="text-lg font-extrabold text-[#F5F7F6] mt-1.5">Lanjutkan Pengajuan Paket?</h3>
            </div>
            <button type="button" onclick="closeUpgradeModal()"
                class="w-8 h-8 rounded-lg hover:bg-[#1F2422] text-[#8E9491] hover:text-[#F5F7F6] flex items-center justify-center text-lg transition cursor-pointer">
                &times;
            </button>
        </div>

        <div class="p-4 rounded-xl bg-[#1A1E1C] border border-[#2C3230] space-y-2 text-xs">
            <div class="flex justify-between gap-2">
                <span class="text-[#8E9491]">Studio:</span>
                <span class="font-bold text-[#F5F7F6]">{{ $shop->name }} ({{ $shop->city }})</span>
            </div>
            <div class="flex justify-between gap-2">
                <span class="text-[#8E9491]">Kategori:</span>
                <span id="upgradeModalPkgCategory" class="font-bold text-[#C8CECB]">-</span>
            </div>
            <div class="flex justify-between gap-2">
                <span class="text-[#8E9491]">Paket Dipilih:</span>
                <span id="upgradeModalPkgName" class="font-bold text-[#29B373] text-right">-</span>
            </div>
            <div class="flex justify-between gap-2 pt-2 border-t border-[#262B29]">
                <span class="text-[#8E9491]">Biaya Sewa:</span>
                <span id="upgradeModalPkgPrice" class="font-extrabold text-[#F5F7F6]">-</span>
            </div>
        </div>

        <p class="text-xs text-[#9AA19E] leading-relaxed">
            Dengan klik <strong class="text-[#F5F7F6]">Lanjutkan</strong>, pengajuan akan langsung masuk ke antrean ACC Super Admin dan Anda akan diarahkan ke <strong class="text-[#29B373]">WhatsApp Admin InkVibe</strong> untuk konfirmasi pembayaran.
        </p>

        <form id="upgradePackageForm" method="POST" action="{{ route('owner.upgrade.top-partner') }}" class="grid grid-cols-2 gap-3 pt-1">
            @csrf
            <input type="hidden" name="package" id="upgradePackageInput" value="">

            <button type="button" onclick="closeUpgradeModal()"
                class="py-3 px-4 rounded-xl bg-[#1A1E1C] hover:bg-[#242927] border border-[#2C3230] text-[#C8CECB] text-xs font-bold transition cursor-pointer">
                Batal
            </button>

            <button type="button" onclick="confirmUpgradeAndWa()"
                class="py-3 px-4 rounded-xl bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] text-xs font-extrabold transition cursor-pointer">
                Lanjutkan &rarr; WA
            </button>
        </form>
    </div>
</div>

{{-- MODAL 3: KONFIRMASI HAPUS ITEM KATALOG/LOGO/PRODUK --}}
<div id="deleteConfirmModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 backdrop-blur-sm px-4">
    <div class="w-full max-w-sm bg-[#141716] border border-[#2A2F2D] rounded-2xl p-6 shadow-2xl space-y-5">
        <div class="flex items-start justify-between gap-3">
            <div class="w-10 h-10 rounded-xl bg-[#C75D5D]/15 border border-[#C75D5D]/30 flex items-center justify-center text-[#F2A6A6]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
            <button type="button" onclick="closeDeleteModal()"
                class="w-8 h-8 rounded-lg hover:bg-[#1F2422] text-[#8E9491] hover:text-[#F5F7F6] flex items-center justify-center text-lg transition cursor-pointer">
                &times;
            </button>
        </div>

        <div>
            <h3 class="text-lg font-extrabold text-[#F5F7F6]">Hapus item ini?</h3>
            <p class="text-xs text-[#9AA19E] mt-1 leading-relaxed">
                Anda yakin ingin menghapus <strong id="deleteModalItemName" class="text-[#F5F7F6]">item ini</strong>? Tindakan ini tidak dapat dibatalkan.
            </p>
        </div>

        <form id="deleteConfirmForm" method="POST" action="" class="grid grid-cols-2 gap-3 pt-1">
            @csrf
            @method('DELETE')

            <button type="button" onclick="closeDeleteModal()"
                class="py-3 px-4 rounded-xl bg-[#1A1E1C] hover:bg-[#242927] border border-[#2C3230] text-[#C8CECB] text-xs font-bold transition cursor-pointer">
                Batal
            </button>
            <button type="submit"
                class="py-3 px-4 rounded-xl bg-[#C75D5D] hover:bg-[#B54E4E] text-[#F5F7F6] text-xs font-extrabold transition cursor-pointer">
                Ya, Hapus
            </button>
        </form>
    </div>
</div>

{{-- MODAL 4: KONFIRMASI KELUAR AKUN --}}
<div id="logoutConfirmModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 backdrop-blur-sm px-4">
    <div class="w-full max-w-sm bg-[#141716] border border-[#2A2F2D] rounded-2xl p-6 shadow-2xl space-y-5">
        <div class="flex items-start justify-between gap-3">
            <div class="w-10 h-10 rounded-xl bg-[#C75D5D]/15 border border-[#C75D5D]/30 flex items-center justify-center text-[#F2A6A6]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
            </div>
            <button type="button" onclick="closeLogoutModal()"
                class="w-8 h-8 rounded-lg hover:bg-[#1F2422] text-[#8E9491] hover:text-[#F5F7F6] flex items-center justify-center text-lg transition cursor-pointer">
                &times;
            </button>
        </div>

        <div>
            <h3 class="text-lg font-extrabold text-[#F5F7F6]">Yakin ingin keluar?</h3>
            <p class="text-xs text-[#9AA19E] mt-1 leading-relaxed">
                Anda akan keluar dari dashboard studio <strong class="text-[#F5F7F6]">{{ $shop->name }}</strong> ({{ auth()->user()->name }}) dan perlu login kembali untuk mengelola pesanan.
            </p>
        </div>

        <div class="grid grid-cols-2 gap-3 pt-1">
            <button type="button" onclick="closeLogoutModal()"
                class="py-3 px-4 rounded-xl bg-[#1A1E1C] hover:bg-[#242927] border border-[#2C3230] text-[#C8CECB] text-xs font-bold transition cursor-pointer">
                Batal
            </button>
            <button type="button" onclick="document.getElementById('ownerLogoutForm').submit()"
                class="py-3 px-4 rounded-xl bg-[#C75D5D] hover:bg-[#B54E4E] text-[#F5F7F6] text-xs font-extrabold transition cursor-pointer">
                Ya, Keluar
            </button>
        </div>
    </div>
</div>

{{-- MODAL 5: EDIT PRODUK JADI --}}
<div id="editProductModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 backdrop-blur-sm px-4">
    <div class="w-full max-w-lg bg-[#141716] border border-[#2A2F2D] rounded-2xl p-6 shadow-2xl space-y-5 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between">
            <div>
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#29B373]">Edit Katalog</span>
                <h3 class="text-lg font-extrabold text-[#F5F7F6]">Ubah Data &amp; Stok Produk</h3>
            </div>
            <button type="button" onclick="closeEditProductModal()"
                class="w-8 h-8 rounded-lg hover:bg-[#1F2422] text-[#8E9491] hover:text-[#F5F7F6] flex items-center justify-center text-lg transition cursor-pointer">
                &times;
            </button>
        </div>

        <form id="editProductForm" method="POST" action="" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-[#9AA19E] mb-1">Nama Produk *</label>
                    <input type="text" name="name" id="editProdName" required
                        class="w-full px-3.5 py-2.5 rounded-xl bg-[#1A1E1C] border border-[#2C3230] text-xs sm:text-sm text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-[#9AA19E] mb-1">Model / Bahan</label>
                    <input type="text" name="category" id="editProdCategory" placeholder="Mis. Combed 24s"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-[#1A1E1C] border border-[#2C3230] text-xs sm:text-sm text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-[#9AA19E] mb-1">Pilihan Warna</label>
                    <input type="text" name="colors" id="editProdColors" placeholder="Hitam, Putih, Navy"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-[#1A1E1C] border border-[#2C3230] text-xs sm:text-sm text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-[#9AA19E] mb-1">Harga Satuan (Rp) *</label>
                    <input type="number" name="price" id="editProdPrice" min="0" required
                        class="w-full px-3.5 py-2.5 rounded-xl bg-[#1A1E1C] border border-[#2C3230] text-xs sm:text-sm font-bold text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-xs font-medium text-[#9AA19E] mb-1">Diskon (%)</label>
                        <input type="number" name="discount_percent" id="editProdDiscount" min="0" max="90"
                            class="w-full px-3 py-2.5 rounded-xl bg-[#1A1E1C] border border-[#2C3230] text-xs sm:text-sm text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#29B373] mb-1">Stok (Pcs) *</label>
                        <input type="number" name="stock" id="editProdStock" min="0" required
                            class="w-full px-3 py-2.5 rounded-xl bg-[#1A1E1C] border border-[#29B373]/50 text-xs sm:text-sm font-extrabold text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-[#9AA19E] mb-1.5">Ganti Foto Produk (Opsional)</label>
                <div class="flex items-center gap-3.5">
                    <img id="editProdPreviewImg" src="" alt="Foto Produk"
                        class="w-16 h-16 rounded-xl bg-[#1A1E1C] border border-[#2C3230] object-cover shrink-0">
                    <div class="flex-1 min-w-0">
                        <label for="editProdImageInput"
                            class="inline-block px-3.5 py-2 rounded-xl bg-[#1A1E1C] hover:bg-[#242927] border border-[#2C3230] text-xs font-bold text-[#F5F7F6] cursor-pointer transition">
                            Pilih Foto Baru
                        </label>
                        <p id="editProdFileName" class="text-[11px] text-[#7C8380] truncate mt-1">Biarkan kosong jika tidak ingin mengganti foto.</p>
                        <input type="file" name="image" id="editProdImageInput" accept="image/*" onchange="previewEditProductImg(this)" class="hidden">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-2">
                <button type="button" onclick="closeEditProductModal()"
                    class="py-3 px-4 rounded-xl bg-[#1A1E1C] hover:bg-[#242927] border border-[#2C3230] text-[#C8CECB] text-xs font-bold transition cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="py-3 px-4 rounded-xl bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] text-xs font-extrabold transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const adminWaPhone = "{{ $adminWhatsappNumber }}";
    const studioName = @json($shop->name);
    const studioCity = @json($shop->city);
    const studioWa = @json($shop->whatsapp);

    let selectedUpgradeCategory = '';
    let selectedUpgradeName = '';
    let selectedUpgradePrice = '';

    function openLogoutModal() {
        const modal = document.getElementById('logoutConfirmModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeLogoutModal() {
        const modal = document.getElementById('logoutConfirmModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('logoutConfirmModal').addEventListener('click', function (e) {
        if (e.target === this) closeLogoutModal();
    });

    function openDeleteModal(actionUrl, itemLabel) {
        document.getElementById('deleteConfirmForm').action = actionUrl;
        document.getElementById('deleteModalItemName').innerText = itemLabel;
        const modal = document.getElementById('deleteConfirmModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDeleteModal() {
        const modal = document.getElementById('deleteConfirmModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('deleteConfirmModal').addEventListener('click', function (e) {
        if (e.target === this) closeDeleteModal();
    });

    function openUpgradeModal(pkgKey, pkgCategory, pkgName, pkgPrice) {
        selectedUpgradeCategory = pkgCategory;
        selectedUpgradeName = pkgName;
        selectedUpgradePrice = pkgPrice;

        document.getElementById('upgradePackageInput').value = pkgKey;
        document.getElementById('upgradeModalPkgCategory').innerText = pkgCategory;
        document.getElementById('upgradeModalPkgName').innerText = pkgName;
        document.getElementById('upgradeModalPkgPrice').innerText = pkgPrice;

        const modal = document.getElementById('upgradeConfirmModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeUpgradeModal() {
        const modal = document.getElementById('upgradeConfirmModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function confirmUpgradeAndWa() {
        const waText = `Halo Admin InkVibe, saya ingin mengajukan paket lapak partner:\n\n`
            + `• Nama Studio: ${studioName} (${studioCity})\n`
            + `• No. WA Studio: ${studioWa}\n`
            + `• Kategori: ${selectedUpgradeCategory}\n`
            + `• Paket: ${selectedUpgradeName}\n`
            + `• Biaya: ${selectedUpgradePrice}\n\n`
            + `Mohon info rekening pembayaran dan aktivasi slot lapak saya. Terima kasih!`;

        const waUrl = `https://wa.me/${adminWaPhone}?text=${encodeURIComponent(waText)}`;
        window.open(waUrl, '_blank');

        document.getElementById('upgradePackageForm').submit();
    }

    document.getElementById('upgradeConfirmModal').addEventListener('click', function (e) {
        if (e.target === this) closeUpgradeModal();
    });

    function openDpModal(actionUrl, invoiceNumber, dpFormatted) {
        const modal = document.getElementById('dpVerifyModal');
        document.getElementById('dpVerifyForm').action = actionUrl;
        document.getElementById('dpModalInvoiceLabel').innerText = 'Invoice: ' + invoiceNumber;
        document.getElementById('dpModalAmountInput').value = dpFormatted;

        document.getElementById('dpProofInput').value = '';
        document.getElementById('dpProofPreviewImg').classList.add('hidden');
        document.getElementById('dpProofPlaceholder').classList.remove('hidden');
        document.getElementById('dpProofFileName').innerText = 'Opsional • Format JPG/PNG (Maks 5MB)';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDpModal() {
        const modal = document.getElementById('dpVerifyModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function previewDpProof(input) {
        const img = document.getElementById('dpProofPreviewImg');
        const placeholder = document.getElementById('dpProofPlaceholder');
        const label = document.getElementById('dpProofFileName');

        if (input.files && input.files[0]) {
            label.innerText = input.files[0].name;
            const reader = new FileReader();
            reader.onload = function (e) {
                img.src = e.target.result;
                img.classList.remove('hidden');
                placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    document.getElementById('dpVerifyModal').addEventListener('click', function (e) {
        if (e.target === this) closeDpModal();
    });

    function openEditProductModal(btn) {
        document.getElementById('editProductForm').action = btn.dataset.action;
        document.getElementById('editProdName').value = btn.dataset.name || '';
        document.getElementById('editProdCategory').value = btn.dataset.category || '';
        document.getElementById('editProdColors').value = btn.dataset.colors || 'Hitam, Putih, Navy';
        document.getElementById('editProdPrice').value = btn.dataset.price || 0;
        document.getElementById('editProdDiscount').value = btn.dataset.discount || 0;
        document.getElementById('editProdStock').value = btn.dataset.stock || 0;
        document.getElementById('editProdPreviewImg').src = btn.dataset.image || '';
        document.getElementById('editProdImageInput').value = '';
        document.getElementById('editProdFileName').innerText = 'Biarkan kosong jika tidak ingin mengganti foto.';

        const modal = document.getElementById('editProductModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditProductModal() {
        const modal = document.getElementById('editProductModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function previewEditProductImg(input) {
        if (input.files && input.files[0]) {
            document.getElementById('editProdFileName').innerText = input.files[0].name;
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('editProdPreviewImg').src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    document.getElementById('editProductModal').addEventListener('click', function (e) {
        if (e.target === this) closeEditProductModal();
    });
</script>