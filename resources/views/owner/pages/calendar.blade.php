@extends('owner.layouts.app')

@section('title', 'Kelola Kalender')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Kontrol Kuota Kalender</h1>
                <p class="text-xs sm:text-sm text-[#8E9491] mt-1">Klik tanggal pada kalender untuk membuka atau menutup slot produksi secara instan.</p>
            </div>

            <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-[#131514] border border-[#222625] text-xs self-start">
                <span class="w-2 h-2 rounded-full bg-[#29B373]"></span>
                <span class="text-[#8E9491]">Default:</span>
                <strong class="text-[#F5F7F6]">{{ $shop->default_daily_quota }} Pcs/Hari</strong>
            </div>
        </div>

        <form id="quickToggleCalendarForm" method="POST" action="{{ route('owner.quotas.store') }}" class="hidden">
            @csrf
            <input type="hidden" name="quick_toggle" value="1">
            <input type="hidden" name="date" id="quickToggleDateInput">
        </form>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-7 bg-[#131514] border border-[#222625] rounded-2xl p-5 sm:p-6">
                <div class="flex items-center justify-between mb-5">
                    <h2 id="ownerCalMonthTitle" class="text-base sm:text-lg font-extrabold tracking-tight"></h2>
                    <div class="flex items-center gap-1.5">
                        <button type="button" onclick="shiftOwnerCal(-1)"
                            class="w-8 h-8 rounded-xl bg-[#1A1E1C] hover:bg-[#242927] border border-[#262B29] text-xs font-bold transition cursor-pointer">
                            &lsaquo;
                        </button>
                        <button type="button" onclick="shiftOwnerCal(1)"
                            class="w-8 h-8 rounded-xl bg-[#1A1E1C] hover:bg-[#242927] border border-[#262B29] text-xs font-bold transition cursor-pointer">
                            &rsaquo;
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-7 gap-1.5 text-center text-[11px] font-semibold text-[#7C8380] mb-2">
                    <span>Mg</span><span>Sn</span><span>Sl</span><span>Rb</span><span>Km</span><span>Jm</span><span>Sb</span>
                </div>

                <div id="ownerCalGrid" class="grid grid-cols-7 gap-1.5"></div>

                <div class="mt-5 pt-4 border-t border-[#1E2220] flex flex-wrap items-center justify-between gap-3 text-[11px] text-[#8E9491]">
                    <div class="flex items-center gap-4">
                        <span class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-md bg-[#29B373]/30 border border-[#29B373]/60"></span>
                            Tersedia
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-md bg-[#C75D5D]/30 border border-[#C75D5D]/60"></span>
                            Penuh / Tutup
                        </span>
                    </div>
                    <span class="text-[#6E7572]">Klik tanggal untuk toggle status</span>
                </div>
            </div>

            <div class="lg:col-span-5 space-y-5">
                <div class="bg-[#131514] border border-[#222625] rounded-2xl p-5 sm:p-6 space-y-4">
                    <div>
                        <h3 class="text-sm font-bold text-[#F5F7F6]">Batas Kuota Harian Default</h3>
                        <p class="text-[11px] text-[#8E9491] mt-0.5">Kapasitas maksimal kaos per hari untuk semua tanggal normal.</p>
                    </div>

                    <form method="POST" action="{{ route('owner.shop.update') }}" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="name" value="{{ $shop->name }}">
                        <input type="hidden" name="city" value="{{ $shop->city }}">
                        <input type="hidden" name="whatsapp" value="{{ $shop->whatsapp }}">
                        <input type="hidden" name="description" value="{{ $shop->description }}">

                        <div class="flex items-center justify-between bg-[#0D0E0E] border border-[#262B29] rounded-xl px-3 py-1.5">
                            <button type="button" onclick="adjustDailyQuota(-10)"
                                class="w-9 h-9 rounded-lg hover:bg-[#1A1E1C] text-base font-bold text-[#8E9491] hover:text-[#F5F7F6] transition cursor-pointer">
                                &minus;
                            </button>
                            <div class="flex items-baseline gap-1.5">
                                <input type="number" name="default_daily_quota" id="dailyQuotaInput" value="{{ $shop->default_daily_quota }}" min="1" required
                                    class="w-16 bg-transparent text-center text-base font-extrabold text-[#F5F7F6] focus:outline-none">
                                <span class="text-xs text-[#8E9491]">Pcs / Hari</span>
                            </div>
                            <button type="button" onclick="adjustDailyQuota(10)"
                                class="w-9 h-9 rounded-lg hover:bg-[#1A1E1C] text-base font-bold text-[#8E9491] hover:text-[#F5F7F6] transition cursor-pointer">
                                +
                            </button>
                        </div>

                        <button type="submit"
                            class="w-full py-2.5 rounded-xl bg-[#F5F7F6] hover:bg-[#E2E6E4] text-[#0B0C0C] text-xs font-extrabold transition cursor-pointer">
                            Simpan Kuota Harian
                        </button>
                    </form>
                </div>

                <div class="bg-[#131514] border border-[#222625] rounded-2xl p-5 sm:p-6 space-y-4">
                    <div>
                        <h3 class="text-sm font-bold text-[#F5F7F6]">Custom Kuota Tanggal Tertentu</h3>
                        <p class="text-[11px] text-[#8E9491] mt-0.5">Ubah kapasitas khusus di tanggal sibuk atau hari libur produksi.</p>
                    </div>

                    <form method="POST" action="{{ route('owner.quotas.store') }}" class="space-y-3">
                        @csrf
                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label class="block text-[11px] text-[#8E9491] mb-1">Pilih Tanggal</label>
                                <input type="date" name="date" value="{{ now()->toDateString() }}" required
                                    class="w-full px-3 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-xs text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-[11px] text-[#8E9491] mb-1">Maksimal (Pcs)</label>
                                <input type="number" name="max_quota" placeholder="Mis. 50" min="0" required
                                    class="w-full px-3 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-xs text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full py-2.5 rounded-xl bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] text-xs font-extrabold transition cursor-pointer">
                            Terapkan ke Tanggal
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @php
        $ownerQuotaMap = $quotas->mapWithKeys(function ($q) {
            return [$q->date => [
                'max' => $q->max_quota,
                'used' => $q->used_quota,
                'closed' => (bool) $q->is_closed,
            ]];
        });
    @endphp

    <script>
        const ownerDefaultQuota = {{ (int) $shop->default_daily_quota }};
        const ownerQuotas = @json($ownerQuotaMap);
        const ownerToday = "{{ now()->toDateString() }}";

        let oYear = {{ now()->year }};
        let oMonth = {{ now()->month - 1 }};

        const enMonths = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];

        function renderOwnerCalendar() {
            document.getElementById('ownerCalMonthTitle').innerText = `${enMonths[oMonth]} ${oYear}`;
            const grid = document.getElementById('ownerCalGrid');
            grid.innerHTML = '';

            const firstDay = new Date(oYear, oMonth, 1).getDay();
            const daysInMonth = new Date(oYear, oMonth + 1, 0).getDate();

            for (let i = 0; i < firstDay; i++) {
                grid.innerHTML += `<div class="h-14 rounded-xl bg-[#0E100F]/60"></div>`;
            }

            for (let d = 1; d <= daysInMonth; d++) {
                const mm = String(oMonth + 1).padStart(2, '0');
                const dd = String(d).padStart(2, '0');
                const dateStr = `${oYear}-${mm}-${dd}`;

                const q = ownerQuotas[dateStr];
                const max = q ? q.max : ownerDefaultQuota;
                const used = q ? q.used : 0;
                const isFull = q ? (q.closed || used >= max) : false;
                const isToday = dateStr === ownerToday;

                const tileStyle = isFull
                    ? 'bg-[#C75D5D]/12 border-[#C75D5D]/35 hover:bg-[#C75D5D]/20 text-[#F2A6A6]'
                    : 'bg-[#29B373]/10 border-[#29B373]/25 hover:bg-[#29B373]/20 text-[#8CE6BC]';

                const todayRing = isToday ? 'ring-1 ring-[#F5F7F6]/70' : '';
                const subText = isFull ? 'FULL' : `${used}/${max}`;

                grid.innerHTML += `
                    <button type="button" onclick="toggleCalendarDate('${dateStr}')"
                        title="Klik untuk ubah status tanggal ${dateStr}"
                        class="h-14 px-1 py-1.5 rounded-xl border ${tileStyle} ${todayRing} flex flex-col items-center justify-center gap-0.5 transition cursor-pointer">
                        <span class="text-xs font-extrabold text-[#F5F7F6] leading-none">${d}</span>
                        <span class="text-[10px] font-semibold tracking-tight leading-none opacity-90">${subText}</span>
                    </button>
                `;
            }
        }

        function shiftOwnerCal(delta) {
            oMonth += delta;
            if (oMonth < 0) {
                oMonth = 11;
                oYear--;
            } else if (oMonth > 11) {
                oMonth = 0;
                oYear++;
            }
            renderOwnerCalendar();
        }

        function toggleCalendarDate(dateStr) {
            document.getElementById('quickToggleDateInput').value = dateStr;
            document.getElementById('quickToggleCalendarForm').submit();
        }

        function adjustDailyQuota(step) {
            const input = document.getElementById('dailyQuotaInput');
            const nextVal = Math.max(1, (parseInt(input.value) || 0) + step);
            input.value = nextVal;
        }

        renderOwnerCalendar();
    </script>
@endpush