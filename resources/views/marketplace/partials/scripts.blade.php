<script>
    let currentMarketplaceTab = 'shops';
    let currentPcsFilter = 'all';
    const bestSellerShopsCount = {{ $bestSellerShopsCount ?? 0 }};
    const bestSellerProductsCount = {{ $bestSellerProductsCount ?? 0 }};

    let pvState = {
        showUrl: '',
        productId: null,
        finalPrice: 0,
        stock: 1,
        color: 'Hitam',
        sleeve: 'Lengan Pendek',
        size: 'M'
    };

    function formatRupiahId(num) {
        return 'Rp ' + num.toLocaleString('id-ID');
    }

    function openProductPickerModal(data) {
        pvState.showUrl = data.showUrl;
        pvState.productId = data.productId;
        pvState.finalPrice = data.finalPrice;
        pvState.stock = data.stock;

        document.getElementById('pvImage').src = data.image;
        document.getElementById('pvShopName').innerText = data.shopName;
        document.getElementById('pvName').innerText = data.name;
        document.getElementById('pvFinalPrice').innerText = formatRupiahId(data.finalPrice);
        document.getElementById('pvStock').innerText = 'Stok tersedia: ' + data.stock + ' pcs';

        const discBadge = document.getElementById('pvDiscountBadge');
        const rawEl = document.getElementById('pvRawPrice');
        if (data.discount > 0) {
            discBadge.innerText = '-' + data.discount + '%';
            discBadge.classList.remove('hidden');
            rawEl.innerText = formatRupiahId(data.rawPrice);
            rawEl.classList.remove('hidden');
        } else {
            discBadge.classList.add('hidden');
            rawEl.classList.add('hidden');
        }

        // Render tombol pilihan warna
        const colorList = data.colors.split(',').map(c => c.trim()).filter(Boolean);
        const colorBox = document.getElementById('pvColorOptions');
        colorBox.innerHTML = '';
        colorList.forEach((col, idx) => {
            if (idx === 0) pvState.color = col;
            colorBox.innerHTML += `
                <button type="button" data-color="${col}" onclick="selectPvColor('${col.replace(/'/g, "\\'")}')"
                    class="pv-color-btn px-3.5 py-2 rounded-xl border text-xs font-bold transition cursor-pointer ${idx === 0 ? 'bg-[#29B373]/15 border-[#29B373] text-[#29B373]' : 'bg-[#0D0E0E] border-[#262B29] text-[#C8CECB]'}">
                    ${col}
                </button>
            `;
        });

        selectPvSleeve('Lengan Pendek');
        selectPvSize('M', 100, 70);

        const qtyInput = document.getElementById('pvQtyInput');
        qtyInput.value = 1;
        qtyInput.max = data.stock;
        updatePvSubtotal();

        const modal = document.getElementById('productVariantModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeProductPickerModal() {
        const modal = document.getElementById('productVariantModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('productVariantModal').addEventListener('click', function (e) {
        if (e.target === this) closeProductPickerModal();
    });

    function selectPvColor(color) {
        pvState.color = color;
        document.querySelectorAll('.pv-color-btn').forEach(btn => {
            if (btn.dataset.color === color) {
                btn.className = 'pv-color-btn px-3.5 py-2 rounded-xl border text-xs font-bold transition cursor-pointer bg-[#29B373]/15 border-[#29B373] text-[#29B373]';
            } else {
                btn.className = 'pv-color-btn px-3.5 py-2 rounded-xl border text-xs font-bold transition cursor-pointer bg-[#0D0E0E] border-[#262B29] text-[#C8CECB]';
            }
        });
    }

    function selectPvSleeve(sleeve) {
        pvState.sleeve = sleeve;
        document.querySelectorAll('.pv-sleeve-btn').forEach(btn => {
            if (btn.dataset.sleeve === sleeve) {
                btn.className = 'pv-sleeve-btn py-2.5 px-3 rounded-xl bg-[#29B373]/15 border border-[#29B373] text-[#29B373] font-extrabold transition cursor-pointer';
            } else {
                btn.className = 'pv-sleeve-btn py-2.5 px-3 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-[#8E9491] hover:text-[#F5F7F6] font-semibold transition cursor-pointer';
            }
        });
    }

    function selectPvSize(size, ld, pb) {
        pvState.size = size;
        document.getElementById('pvChestInput').value = ld;
        document.getElementById('pvLengthInput').value = pb;

        document.querySelectorAll('.pv-size-btn').forEach(btn => {
            if (btn.dataset.size === size) {
                btn.className = 'pv-size-btn py-2.5 rounded-xl bg-[#29B373]/15 border border-[#29B373] text-[#29B373] font-extrabold transition cursor-pointer';
            } else {
                btn.className = 'pv-size-btn py-2.5 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-[#C8CECB] font-extrabold transition cursor-pointer';
            }
        });
    }

    function adjustPvQty(delta) {
        const input = document.getElementById('pvQtyInput');
        const current = parseInt(input.value) || 1;
        const next = Math.min(pvState.stock, Math.max(1, current + delta));
        input.value = next;
        updatePvSubtotal();
    }

    function updatePvSubtotal() {
        const input = document.getElementById('pvQtyInput');
        let qty = parseInt(input.value) || 1;
        if (qty > pvState.stock) {
            qty = pvState.stock;
            input.value = qty;
        }
        document.getElementById('pvSubtotal').innerText = formatRupiahId(pvState.finalPrice * qty);
    }

    function proceedToShowBooking() {
        const qty = Math.max(1, parseInt(document.getElementById('pvQtyInput').value) || 1);
        const ld = document.getElementById('pvChestInput').value || 100;
        const pb = document.getElementById('pvLengthInput').value || 70;

        const params = new URLSearchParams({
            product: pvState.productId,
            color: pvState.color,
            sleeve: pvState.sleeve,
            size: pvState.size,
            chest: ld,
            length: pb,
            qty: qty
        });

        window.location.href = `${pvState.showUrl}?${params.toString()}`;
    }

    function setPcsFilter(filterMode) {
        currentPcsFilter = filterMode;
        const btnAll = document.getElementById('btnFilterAllPcs');
        const btn100 = document.getElementById('btnFilter100Pcs');

        if (filterMode === '100plus') {
            btn100.className = 'px-3 py-2 rounded-lg bg-[#F5F7F6] text-[#0B0C0C] text-[11px] font-extrabold transition cursor-pointer flex items-center gap-1';
            btnAll.className = 'px-3 py-2 rounded-lg text-[#8E9491] hover:text-[#F5F7F6] text-[11px] font-bold transition cursor-pointer';
        } else {
            btnAll.className = 'px-3 py-2 rounded-lg bg-[#F5F7F6] text-[#0B0C0C] text-[11px] font-extrabold transition cursor-pointer';
            btn100.className = 'px-3 py-2 rounded-lg text-[#8E9491] hover:text-[#F5F7F6] text-[11px] font-bold transition cursor-pointer flex items-center gap-1';
        }

        applyPcsVisibility();
    }

    function applyPcsVisibility() {
        const only100 = currentPcsFilter === '100plus';

        const shopCards = document.querySelectorAll('.shop-card-item');
        let visibleShops = 0;
        shopCards.forEach(card => {
            const pcs = parseInt(card.dataset.soldPcs || '0', 10);
            const show = !only100 || pcs >= 100;
            card.style.display = show ? '' : 'none';
            if (show) visibleShops++;
        });
        const emptyShops = document.getElementById('emptyFilterShops');
        if (emptyShops) {
            emptyShops.classList.toggle('hidden', !(shopCards.length > 0 && visibleShops === 0));
        }

        const prodCards = document.querySelectorAll('.product-card-item');
        let visibleProds = 0;
        prodCards.forEach(card => {
            const pcs = parseInt(card.dataset.soldPcs || '0', 10);
            const show = !only100 || pcs >= 100;
            card.style.display = show ? '' : 'none';
            if (show) visibleProds++;
        });
        const emptyProds = document.getElementById('emptyFilterProducts');
        if (emptyProds) {
            emptyProds.classList.toggle('hidden', !(prodCards.length > 0 && visibleProds === 0));
        }
    }

    function switchMarketplaceView(view) {
        currentMarketplaceTab = view;
        const shopsGrid = document.getElementById('gridViewShops');
        const productsGrid = document.getElementById('gridViewProducts');
        const btnShops = document.getElementById('btnViewShops');
        const btnProducts = document.getElementById('btnViewProducts');
        const heading = document.getElementById('marketplaceHeading');
        const subheading = document.getElementById('marketplaceSubheading');
        const badgeCount = document.getElementById('bestSellerBadgeCount');

        if (view === 'products') {
            shopsGrid.classList.add('hidden');
            productsGrid.classList.remove('hidden');
            productsGrid.classList.add('grid');

            btnProducts.classList.add('bg-[#29B373]', 'text-[#0B0C0C]', 'font-extrabold');
            btnProducts.classList.remove('text-[#8E9491]', 'font-bold');

            btnShops.classList.remove('bg-[#29B373]', 'text-[#0B0C0C]', 'font-extrabold');
            btnShops.classList.add('text-[#8E9491]', 'font-bold');

            if (heading) heading.innerText = 'Katalog Produk Kaos & Sablon';
            if (subheading) subheading.innerHTML = 'Diurutkan otomatis berdasarkan <span class="text-[#29B373] font-semibold">Partner &amp; Total Pcs Terjual</span> ({{ $products->count() }} produk)';
            if (badgeCount) badgeCount.innerText = bestSellerProductsCount;
        } else {
            productsGrid.classList.add('hidden');
            productsGrid.classList.remove('grid');
            shopsGrid.classList.remove('hidden');

            btnShops.classList.add('bg-[#29B373]', 'text-[#0B0C0C]', 'font-extrabold');
            btnShops.classList.remove('text-[#8E9491]', 'font-bold');

            btnProducts.classList.remove('bg-[#29B373]', 'text-[#0B0C0C]', 'font-extrabold');
            btnProducts.classList.add('text-[#8E9491]', 'font-bold');

            if (heading) heading.innerText = 'Mitra Studio Siap Produksi';
            if (subheading) subheading.innerHTML = 'Diurutkan otomatis berdasarkan <span class="text-[#29B373] font-semibold">Partner &amp; Total Pcs Terjual</span> ({{ $shops->count() }} studio)';
            if (badgeCount) badgeCount.innerText = bestSellerShopsCount;
        }

        applyPcsVisibility();
    }
</script>