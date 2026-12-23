@extends('owner.layouts.app')

@section('title', 'Verifikasi DP')

@section('content')
    @php
        $pendingDpCount = $orders->where('dp_status', 'pending')->count();
        $verifiedDpCount = $orders->where('dp_status', 'verified')->count();
        $weekLockedPcs = $orders->whereBetween('production_date', [now()->startOfWeek()->toDateString(), now()->endOfWeek()->toDateString()])->sum('quantity');
        $inProductionCount = $orders->where('dp_status', 'verified')->where('production_stage', '<', 5)->count();
        $totalDpVerified = $orders->where('dp_status', 'verified')->sum('dp_amount');
    @endphp

    <div class="space-y-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-[#131514] border border-[#222625] rounded-2xl p-5 sm:p-6">
                <p class="text-xs text-[#8E9491]">Menunggu Verifikasi DP</p>
                <p class="text-2xl xl:text-3xl font-extrabold mt-2 whitespace-nowrap">{{ $pendingDpCount }}</p>
            </div>

            <div class="bg-[#131514] border border-[#222625] rounded-2xl p-5 sm:p-6">
                <p class="text-xs text-[#8E9491]">Kuota Terkunci Minggu Ini</p>
                <p class="text-2xl xl:text-3xl font-extrabold mt-2 whitespace-nowrap">{{ $weekLockedPcs }} Pcs</p>
            </div>

            <div class="bg-[#131514] border border-[#222625] rounded-2xl p-5 sm:p-6">
                <p class="text-xs text-[#8E9491]">Sedang Produksi</p>
                <p class="text-2xl xl:text-3xl font-extrabold mt-2 whitespace-nowrap">{{ $inProductionCount }} Order</p>
            </div>

            <div class="bg-[#131514] border border-[#222625] rounded-2xl p-5 sm:p-6">
                <p class="text-xs text-[#8E9491]">Total DP Masuk</p>
                <p class="text-2xl xl:text-3xl font-extrabold text-[#29B373] mt-2 whitespace-nowrap">Rp {{ number_format($totalDpVerified, 0, ',', '.') }}</p>
            </div>
        </div>

        <div>
            <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 mb-5">
                <h1 class="text-xl sm:text-2xl font-extrabold whitespace-nowrap">Daftar Pesanan &amp; Verifikasi DP</h1>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
                    <div class="inline-flex items-center p-1 rounded-xl bg-[#131514] border border-[#222625] self-start sm:self-auto shrink-0">
                        <button type="button" data-dp-filter="all" onclick="setDpFilter('all')"
                            class="dp-filter-btn px-3.5 py-1.5 rounded-lg bg-[#222625] text-[#F5F7F6] text-xs font-bold whitespace-nowrap transition cursor-pointer">
                            Semua ({{ $orders->count() }})
                        </button>
                        <button type="button" data-dp-filter="pending" onclick="setDpFilter('pending')"
                            class="dp-filter-btn px-3.5 py-1.5 rounded-lg text-[#8E9491] hover:text-[#F5F7F6] text-xs font-semibold whitespace-nowrap transition cursor-pointer">
                            Belum DP ({{ $pendingDpCount }})
                        </button>
                        <button type="button" data-dp-filter="verified" onclick="setDpFilter('verified')"
                            class="dp-filter-btn px-3.5 py-1.5 rounded-lg text-[#8E9491] hover:text-[#F5F7F6] text-xs font-semibold whitespace-nowrap transition cursor-pointer">
                            Sudah DP ({{ $verifiedDpCount }})
                        </button>
                    </div>

                    <div class="relative w-full sm:w-64">
                        <svg class="w-4 h-4 text-[#7C8380] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35" />
                        </svg>
                        <input type="text" id="dpSearchInput" oninput="filterDpOrders()"
                            placeholder="Cari invoice, nama, WA..."
                            class="w-full h-[38px] pl-9 pr-8 rounded-xl bg-[#131514] border border-[#222625] text-xs text-[#F5F7F6] placeholder-[#6E7572] focus:border-[#29B373] focus:outline-none transition">
                        <button type="button" id="dpSearchClearBtn" onclick="clearDpSearch()"
                            title="Hapus pencarian"
                            class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 text-[#7C8380] hover:text-[#F5F7F6] text-sm font-bold cursor-pointer">
                            &times;
                        </button>
                    </div>
                </div>
            </div>

            <div class="bg-[#131514] border border-[#222625] rounded-2xl overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[780px]">
                    <thead>
                        <tr class="border-b border-[#222625] text-xs text-[#8E9491]">
                            <th class="py-4 px-6 font-medium">Invoice</th>
                            <th class="py-4 px-4 font-medium">Pelanggan</th>
                            <th class="py-4 px-4 font-medium">Spesifikasi</th>
                            <th class="py-4 px-4 font-medium">Jadwal</th>
                            <th class="py-4 px-4 font-medium">DP (50%)</th>
                            <th class="py-4 px-4 font-medium">Status</th>
                            <th class="py-4 px-6 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1E2220] text-xs sm:text-sm">
                        @forelse ($orders as $order)
                            @php
                                $designUrl = null;
                                if ($order->design_notes && preg_match('/File Desain:\s*(https?:\/\/\S+)/i', $order->design_notes, $m)) {
                                    $designUrl = $m[1];
                                }
                                $dpProofUrl = null;
                                if ($order->design_notes && preg_match('/Bukti DP:\s*(https?:\/\/\S+)/i', $order->design_notes, $p)) {
                                    $dpProofUrl = $p[1];
                                }
                                $dpFormatted = 'Rp ' . number_format($order->dp_amount, 0, ',', '.');
                                $prodDateFormatted = \Carbon\Carbon::parse($order->production_date)->translatedFormat('d M Y');
                                $statusLabel = $order->dp_status === 'verified'
                                    ? ((int) $order->production_stage >= 5 ? 'Selesai' : 'Produksi')
                                    : ($order->dp_status === 'rejected' ? 'Ditolak' : 'Menunggu DP');

                                $waClean = preg_replace('/[^0-9]/', '', (string) $order->customer_whatsapp);
                                if (str_starts_with($waClean, '0')) {
                                    $waClean = '62' . substr($waClean, 1);
                                }

                                $searchHaystack = strtolower(
                                    $order->invoice_number . ' ' .
                                    $order->customer_name . ' ' .
                                    $order->customer_whatsapp . ' ' .
                                    ($order->printType->name ?? '') . ' ' .
                                    ($order->material->name ?? '') . ' ' .
                                    ($order->design_notes ?? '')
                                );

                                $detailPayload = [
                                    'invoice' => $order->invoice_number,
                                    'customer' => $order->customer_name,
                                    'whatsapp' => $order->customer_whatsapp,
                                    'waUrl' => $waClean ? 'https://wa.me/' . $waClean : null,
                                    'qty' => $order->quantity,
                                    'printType' => $order->printType->name ?? '-',
                                    'material' => $order->material->name ?? '-',
                                    'productionDate' => $prodDateFormatted,
                                    'dpFormatted' => $dpFormatted,
                                    'dpStatus' => $order->dp_status,
                                    'statusLabel' => $statusLabel,
                                    'designNotes' => $order->design_notes ?: 'Tidak ada catatan desain tambahan.',
                                    'designUrl' => $designUrl,
                                    'dpProofUrl' => $dpProofUrl,
                                    'dpActionUrl' => route('owner.orders.dp', $order->id),
                                ];
                            @endphp
                            <tr data-dp-status="{{ $order->dp_status }}" data-search="{{ $searchHaystack }}"
                                class="dp-order-row hover:bg-[#161918] transition">
                                <td class="py-4 px-6 align-top">
                                    <span class="block font-extrabold text-[#F5F7F6] leading-snug">{{ $order->invoice_number }}</span>
                                    @if ($designUrl)
                                        <a href="{{ $designUrl }}" target="_blank" class="inline-block mt-1 text-[11px] font-semibold text-[#29B373] hover:underline">
                                            Lihat File Desain &#8599;
                                        </a>
                                    @else
                                        <span class="block mt-1 text-[11px] text-[#6E7572]">Tanpa file desain</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 align-top text-[#C8CECB]">
                                    <span class="block font-medium text-[#F5F7F6]">{{ $order->customer_name }}</span>
                                    <span class="block text-[11px] text-[#7C8380] mt-0.5">{{ $order->customer_whatsapp }}</span>
                                </td>
                                <td class="py-4 px-4 align-top text-[#C8CECB]">
                                    {{ $order->quantity }} Pcs &bull; {{ $order->printType->name ?? '-' }}
                                    <span class="block text-[11px] text-[#7C8380] mt-0.5">{{ $order->material->name ?? '-' }}</span>
                                </td>
                                <td class="py-4 px-4 align-top text-[#C8CECB] whitespace-nowrap">
                                    {{ $prodDateFormatted }}
                                </td>
                                <td class="py-4 px-4 align-top font-bold text-[#F5F7F6] whitespace-nowrap">
                                    {{ $dpFormatted }}
                                </td>
                                <td class="py-4 px-4 align-top">
                                    @if ($order->dp_status === 'verified')
                                        <span class="inline-block px-3.5 py-1.5 rounded-full bg-[#29B373]/15 border border-[#29B373]/40 text-[#29B373] text-xs font-bold whitespace-nowrap">
                                            {{ $statusLabel }}
                                        </span>
                                        @if ($dpProofUrl)
                                            <a href="{{ $dpProofUrl }}" target="_blank" class="block mt-1 text-[10px] text-[#8E9491] hover:text-[#F5F7F6] underline">
                                                Bukti DP &#8599;
                                            </a>
                                        @endif
                                    @elseif ($order->dp_status === 'rejected')
                                        <span class="inline-block px-3.5 py-1.5 rounded-full bg-[#C75D5D]/15 border border-[#C75D5D]/40 text-[#F2A6A6] text-xs font-bold whitespace-nowrap">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="inline-block px-3.5 py-1.5 rounded-full bg-[#222625] border border-[#323836] text-[#C8CECB] text-xs font-semibold whitespace-nowrap">
                                            Menunggu DP
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 align-top text-right">
                                    <div class="flex flex-col sm:flex-row items-end sm:items-center justify-end gap-2">
                                        <button type="button"
                                            onclick='openOrderDetailModal(@json($detailPayload))'
                                            class="px-3.5 py-2 rounded-xl bg-[#1A1E1C] hover:bg-[#222625] border border-[#2B312F] text-[#F5F7F6] text-xs font-bold whitespace-nowrap transition cursor-pointer">
                                            Detail
                                        </button>

                                        @if ($order->dp_status === 'pending')
                                            <button type="button"
                                                onclick="openDpModal('{{ route('owner.orders.dp', $order->id) }}', '{{ $order->invoice_number }}', '{{ $dpFormatted }}')"
                                                class="px-4 py-2 rounded-xl bg-[#F5F7F6] hover:bg-[#E2E6E4] text-[#0B0C0C] text-xs font-extrabold leading-tight transition cursor-pointer whitespace-nowrap">
                                                Verifikasi DP
                                            </button>
                                        @else
                                            <span class="inline-block px-3.5 py-2 rounded-xl bg-[#1A1E1C] border border-[#262B29] text-[#6E7572] text-xs font-semibold whitespace-nowrap">
                                                Terverifikasi
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-xs text-[#8E9491]">
                                    Belum ada pesanan masuk ke studio Anda.
                                </td>
                            </tr>
                        @endforelse

                        <tr id="dpNoMatchRow" class="hidden">
                            <td colspan="7" class="py-10 text-center text-xs text-[#8E9491]">
                                Tidak ada pesanan yang cocok dengan filter atau kata kunci pencarian.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- MODAL DETAIL PESANAN --}}
    <div id="orderDetailModal" class="hidden fixed inset-0 z-50 bg-black/75 backdrop-blur-sm items-center justify-center p-4">
        <div class="bg-[#131514] border border-[#262B29] rounded-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="flex items-start justify-between gap-4 p-5 sm:p-6 border-b border-[#222625]">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#29B373]">Detail Pesanan</p>
                    <h2 id="odInvoice" class="text-lg font-extrabold text-[#F5F7F6] mt-0.5">-</h2>
                </div>
                <button type="button" onclick="closeOrderDetailModal()"
                    class="w-8 h-8 rounded-lg bg-[#1A1E1C] hover:bg-[#222625] text-[#8E9491] hover:text-[#F5F7F6] text-lg font-bold flex items-center justify-center cursor-pointer transition">
                    &times;
                </button>
            </div>

            <div class="p-5 sm:p-6 space-y-5 text-xs sm:text-sm">
                <div class="grid grid-cols-2 gap-4 p-4 rounded-xl bg-[#0D0E0E] border border-[#222625]">
                    <div>
                        <p class="text-[11px] text-[#7C8380]">Pelanggan</p>
                        <p id="odCustomer" class="font-bold text-[#F5F7F6] mt-0.5">-</p>
                        <a id="odWaLink" href="#" target="_blank" class="inline-block mt-1 text-[11px] font-semibold text-[#29B373] hover:underline">-</a>
                    </div>
                    <div>
                        <p class="text-[11px] text-[#7C8380]">Status &amp; Jadwal</p>
                        <p id="odStatus" class="font-bold text-[#29B373] mt-0.5">-</p>
                        <p id="odDate" class="text-[11px] text-[#C8CECB] mt-1">-</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="p-3.5 rounded-xl bg-[#0D0E0E] border border-[#222625]">
                        <p class="text-[11px] text-[#7C8380]">Spesifikasi</p>
                        <p id="odSpec" class="font-bold text-[#F5F7F6] mt-0.5">-</p>
                        <p id="odMaterial" class="text-[11px] text-[#8E9491] mt-0.5">-</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-[#0D0E0E] border border-[#222625]">
                        <p class="text-[11px] text-[#7C8380]">Nominal DP (50%)</p>
                        <p id="odDp" class="font-extrabold text-[#29B373] mt-0.5">-</p>
                    </div>
                </div>

                <div class="p-4 rounded-xl bg-[#0D0E0E] border border-[#222625]">
                    <p class="text-[11px] text-[#7C8380] mb-1.5">Catatan Desain &amp; Varian Lengkap</p>
                    <p id="odNotes" class="text-xs text-[#C8CECB] leading-relaxed whitespace-pre-line break-words">-</p>
                </div>

                <div id="odLinksBox" class="flex flex-wrap gap-2">
                    <a id="odDesignBtn" href="#" target="_blank"
                        class="hidden px-4 py-2 rounded-xl bg-[#29B373]/15 border border-[#29B373]/40 text-[#29B373] text-xs font-bold hover:bg-[#29B373]/25 transition">
                        Buka File Desain &#8599;
                    </a>
                    <a id="odProofBtn" href="#" target="_blank"
                        class="hidden px-4 py-2 rounded-xl bg-[#1A1E1C] border border-[#2B312F] text-[#F5F7F6] text-xs font-bold hover:bg-[#222625] transition">
                        Lihat Bukti DP &#8599;
                    </a>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 px-5 sm:px-6 py-4 border-t border-[#222625] bg-[#0F1110] rounded-b-2xl">
                <button type="button" onclick="closeOrderDetailModal()"
                    class="px-4 py-2 rounded-xl bg-[#1A1E1C] hover:bg-[#222625] border border-[#2B312F] text-[#F5F7F6] text-xs font-bold cursor-pointer transition">
                    Tutup
                </button>
                <button type="button" id="odVerifyBtn"
                    class="hidden px-4 py-2 rounded-xl bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] text-xs font-extrabold cursor-pointer transition">
                    Verifikasi DP &amp; Kunci Kuota
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let currentDpFilter = 'all';

        function openOrderDetailModal(data) {
            document.getElementById('odInvoice').innerText = data.invoice;
            document.getElementById('odCustomer').innerText = data.customer;

            const waLink = document.getElementById('odWaLink');
            if (data.waUrl) {
                waLink.href = data.waUrl;
                waLink.innerText = data.whatsapp + ' ↗';
                waLink.classList.remove('hidden');
            } else {
                waLink.classList.add('hidden');
            }

            document.getElementById('odStatus').innerText = data.statusLabel;
            document.getElementById('odDate').innerText = 'Produksi: ' + data.productionDate;
            document.getElementById('odSpec').innerText = data.qty + ' Pcs • ' + data.printType;
            document.getElementById('odMaterial').innerText = data.material;
            document.getElementById('odDp').innerText = data.dpFormatted;
            document.getElementById('odNotes').innerText = data.designNotes;

            const designBtn = document.getElementById('odDesignBtn');
            if (data.designUrl) {
                designBtn.href = data.designUrl;
                designBtn.classList.remove('hidden');
            } else {
                designBtn.classList.add('hidden');
            }

            const proofBtn = document.getElementById('odProofBtn');
            if (data.dpProofUrl) {
                proofBtn.href = data.dpProofUrl;
                proofBtn.classList.remove('hidden');
            } else {
                proofBtn.classList.add('hidden');
            }

            const verifyBtn = document.getElementById('odVerifyBtn');
            if (data.dpStatus === 'pending') {
                verifyBtn.classList.remove('hidden');
                verifyBtn.onclick = function () {
                    closeOrderDetailModal();
                    openDpModal(data.dpActionUrl, data.invoice, data.dpFormatted);
                };
            } else {
                verifyBtn.classList.add('hidden');
            }

            const modal = document.getElementById('orderDetailModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeOrderDetailModal() {
            const modal = document.getElementById('orderDetailModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('orderDetailModal').addEventListener('click', function (e) {
            if (e.target === this) closeOrderDetailModal();
        });

        function setDpFilter(status) {
            currentDpFilter = status;

            document.querySelectorAll('.dp-filter-btn').forEach(btn => {
                if (btn.dataset.dpFilter === status) {
                    btn.classList.remove('text-[#8E9491]', 'hover:text-[#F5F7F6]', 'font-semibold');
                    btn.classList.add('bg-[#222625]', 'text-[#F5F7F6]', 'font-bold');
                } else {
                    btn.classList.remove('bg-[#222625]', 'text-[#F5F7F6]', 'font-bold');
                    btn.classList.add('text-[#8E9491]', 'hover:text-[#F5F7F6]', 'font-semibold');
                }
            });

            filterDpOrders();
        }

        function filterDpOrders() {
            const input = document.getElementById('dpSearchInput');
            const clearBtn = document.getElementById('dpSearchClearBtn');
            const query = (input ? input.value : '').trim().toLowerCase();

            if (clearBtn) {
                clearBtn.classList.toggle('hidden', query.length === 0);
            }

            const rows = document.querySelectorAll('.dp-order-row');
            let visibleCount = 0;

            rows.forEach(row => {
                const rowStatus = row.dataset.dpStatus || '';
                const rowSearch = row.dataset.search || '';

                const matchesStatus = currentDpFilter === 'all' || rowStatus === currentDpFilter;
                const matchesQuery = query === '' || rowSearch.includes(query);

                if (matchesStatus && matchesQuery) {
                    row.classList.remove('hidden');
                    visibleCount++;
                } else {
                    row.classList.add('hidden');
                }
            });

            const noMatchRow = document.getElementById('dpNoMatchRow');
            if (noMatchRow && rows.length > 0) {
                noMatchRow.classList.toggle('hidden', visibleCount > 0);
            }
        }

        function clearDpSearch() {
            const input = document.getElementById('dpSearchInput');
            if (input) {
                input.value = '';
                input.focus();
            }
            filterDpOrders();
        }
    </script>
@endpush