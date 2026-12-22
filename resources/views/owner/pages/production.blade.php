@extends('owner.layouts.app')

@section('title', 'Update Produksi')

@section('content')
    @php
        $stagesList = $shop->stages_list;
        $totalStages = count($stagesList);
        $stageOptions = [];
        foreach ($stagesList as $idx => $label) {
            $stageOptions[$idx + 1] = $label;
        }
    @endphp

    <div class="space-y-6">
        {{-- Header & Tombol Buka Pengaturan Tahapan --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold">Update Tahapan Produksi &amp; Pelunasan</h1>
                <p class="text-xs sm:text-sm text-[#8E9491] mt-1">Pilih tahap pengerjaan terbaru atau sesuaikan jumlah tahapan produksi khusus studio Anda.</p>
            </div>

            <button type="button" onclick="toggleStageBuilder()"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#181C1A] hover:bg-[#222725] border border-[#2C3230] text-xs font-bold text-[#F5F7F6] transition cursor-pointer shrink-0">
                <svg class="w-4 h-4 text-[#29B373]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                </svg>
                <span>Atur Tahapan ({{ $totalStages }} Tahap)</span>
            </button>
        </div>

        {{-- PANEL PENGATURAN TAHAPAN PRODUKSI (DISATUKAN DI HALAMAN PRODUCTION) --}}
        <div id="stageBuilderPanel" class="hidden bg-[#131514] border border-[#29B373]/40 rounded-2xl p-6 space-y-5 shadow-xl">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded bg-[#29B373]/15 text-[#29B373] text-[10px] font-extrabold uppercase tracking-wider">
                        Kustomisasi Alur Kerja Studio
                    </span>
                    <h2 class="text-base sm:text-lg font-extrabold text-[#F5F7F6] mt-1">Atur Jumlah &amp; Nama Tahapan Produksi</h2>
                    <p class="text-xs text-[#8E9491] mt-0.5">
                        Tahap 1 di halaman pelanggan otomatis <strong class="text-[#F5F7F6]">Menunggu Konfirmasi DP</strong>, lalu diikuti daftar tahapan produksi di bawah ini (minimal 2, maksimal 10 tahap).
                    </p>
                </div>
                <button type="button" onclick="toggleStageBuilder()"
                    class="w-8 h-8 rounded-lg hover:bg-[#1F2422] text-[#8E9491] hover:text-[#F5F7F6] flex items-center justify-center text-lg cursor-pointer">
                    &times;
                </button>
            </div>

            <form method="POST" action="{{ route('owner.production-stages.update') }}" class="space-y-4">
                @csrf
                @method('PATCH')

                {{-- Preview Step 1 (Fixed: Menunggu Konfirmasi DP) --}}
                <div class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-[#0D0E0E]/60 border border-[#222625] opacity-75">
                    <span class="w-6 h-6 rounded-full bg-[#262B29] text-[#9AA19E] text-xs font-extrabold flex items-center justify-center shrink-0">
                        1
                    </span>
                    <span class="text-xs font-semibold text-[#9AA19E] flex-1">Menunggu Konfirmasi DP</span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#7C8380]">Otomatis Awal</span>
                </div>

                {{-- Daftar Tahapan Produksi yang Bisa Diedit / Tambah / Hapus --}}
                <div id="stagesContainer" class="space-y-2.5">
                    @foreach ($stagesList as $index => $stageName)
                        <div class="stage-row flex items-center gap-2.5">
                            <span class="stage-step-badge w-6 h-6 rounded-full bg-[#29B373]/15 border border-[#29B373]/40 text-[#29B373] text-xs font-extrabold flex items-center justify-center shrink-0">
                                {{ $index + 2 }}
                            </span>
                            <input type="text" name="stages[]" value="{{ $stageName }}" required maxlength="60"
                                placeholder="Nama tahapan (mis. Proses Sablon)"
                                class="flex-1 px-3.5 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-xs sm:text-sm text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                            <button type="button" onclick="removeStageRow(this)" title="Hapus tahap ini"
                                class="px-3 py-2.5 rounded-xl bg-[#1A1E1C] hover:bg-[#C75D5D]/20 border border-[#262B29] hover:border-[#C75D5D]/50 text-xs font-bold text-[#F2A6A6] transition cursor-pointer">
                                Hapus
                            </button>
                        </div>
                    @endforeach
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2 border-t border-[#1E2220]">
                    <button type="button" onclick="addStageRow()"
                        class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#1A1E1C] hover:bg-[#242927] border border-dashed border-[#29B373]/50 text-xs font-bold text-[#29B373] transition cursor-pointer">
                        <span>+ Tambah Tahapan</span>
                    </button>

                    <div class="flex items-center gap-2.5">
                        <button type="button" onclick="resetDefaultStages()"
                            class="px-4 py-2.5 rounded-xl bg-[#1A1E1C] hover:bg-[#242927] border border-[#2C3230] text-xs font-semibold text-[#9AA19E] transition cursor-pointer">
                            Reset Default (5 Tahap)
                        </button>
                        <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] text-xs font-extrabold transition cursor-pointer">
                            Simpan Alur Tahapan
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- DAFTAR ORDER & UPDATE PROGRES --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @forelse ($orders as $order)
                @php
                    $isDpVerified = $order->dp_status === 'verified';
                    $currentStage = min((int) $order->production_stage, $totalStages);
                    $isCompleted = $isDpVerified && $currentStage >= $totalStages;
                @endphp
                <div class="bg-[#131514] border border-[#222625] rounded-2xl p-6 space-y-5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-extrabold">{{ $order->invoice_number }}</h2>
                            <p class="text-xs text-[#C8CECB] mt-1">{{ $order->customer_name }} &bull; {{ $order->quantity }} Pcs</p>
                            <p class="text-[11px] text-[#7C8380] mt-0.5">
                                Jadwal: {{ \Carbon\Carbon::parse($order->production_date)->translatedFormat('d M Y') }} &bull; Total: Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </p>
                        </div>

                        @if ($isCompleted)
                            <span class="px-3 py-1 rounded-full bg-[#29B373]/15 border border-[#29B373]/40 text-[#29B373] text-xs font-bold">
                                {{ $stageOptions[$totalStages] ?? 'Selesai' }}
                            </span>
                        @elseif ($isDpVerified)
                            <span class="px-3 py-1 rounded-full bg-sky-500/15 border border-sky-500/40 text-sky-300 text-xs font-bold">
                                Tahap {{ $currentStage }}/{{ $totalStages }}
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full bg-amber-400/15 border border-amber-400/40 text-amber-300 text-xs font-bold">
                                Menunggu DP
                            </span>
                        @endif
                    </div>

                    @if ($isDpVerified)
                        <form method="POST" action="{{ route('owner.orders.stage', $order->id) }}" class="space-y-3">
                            @csrf
                            @method('PATCH')

                            <div>
                                <label class="block text-xs text-[#8E9491] mb-2">Tahap Produksi Saat Ini:</label>
                                <select name="production_stage"
                                    class="w-full px-4 py-3 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-sm text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
                                    @foreach ($stageOptions as $val => $label)
                                        <option value="{{ $val }}" {{ $currentStage === $val ? 'selected' : '' }}>
                                            {{ $val }}. {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit"
                                class="w-full py-3 rounded-xl bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] text-xs sm:text-sm font-extrabold transition cursor-pointer">
                                Simpan &amp; Update Progres
                            </button>
                        </form>
                    @else
                        <div class="p-4 rounded-xl bg-[#0D0E0E] border border-[#242927] space-y-3">
                            <p class="text-xs text-[#9AA19E] leading-relaxed">
                                DP pesanan ini belum diverifikasi. Verifikasi DP terlebih dahulu di halaman <strong class="text-[#F5F7F6]">Verifikasi DP</strong> agar progres produksi tampil di halaman pelanggan.
                            </p>
                            <a href="{{ route('owner.verifikasi') }}"
                                class="block text-center w-full py-2.5 rounded-xl bg-[#1A1E1C] hover:bg-[#242927] border border-[#2C3230] text-[#F5F7F6] text-xs font-bold transition">
                                Ke Halaman Verifikasi DP &rarr;
                            </a>
                        </div>
                    @endif
                </div>
            @empty
                <div class="col-span-full bg-[#131514] border border-[#222625] rounded-2xl p-10 text-center text-xs text-[#8E9491]">
                    Belum ada order untuk diperbarui tahap produksinya.
                </div>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function toggleStageBuilder() {
        const panel = document.getElementById('stageBuilderPanel');
        panel.classList.toggle('hidden');
    }

    function refreshStageBadges() {
        const rows = document.querySelectorAll('#stagesContainer .stage-row');
        rows.forEach((row, index) => {
            const badge = row.querySelector('.stage-step-badge');
            if (badge) badge.innerText = index + 2;
        });
    }

    function addStageRow(defaultValue = '') {
        const container = document.getElementById('stagesContainer');
        const currentCount = container.querySelectorAll('.stage-row').length;
        if (currentCount >= 10) {
            alert('Maksimal 10 tahapan produksi.');
            return;
        }

        const row = document.createElement('div');
        row.className = 'stage-row flex items-center gap-2.5';
        row.innerHTML = `
            <span class="stage-step-badge w-6 h-6 rounded-full bg-[#29B373]/15 border border-[#29B373]/40 text-[#29B373] text-xs font-extrabold flex items-center justify-center shrink-0">
                ${currentCount + 2}
            </span>
            <input type="text" name="stages[]" value="${defaultValue}" required maxlength="60"
                placeholder="Nama tahapan baru..."
                class="flex-1 px-3.5 py-2.5 rounded-xl bg-[#0D0E0E] border border-[#262B29] text-xs sm:text-sm text-[#F5F7F6] focus:border-[#29B373] focus:outline-none">
            <button type="button" onclick="removeStageRow(this)" title="Hapus tahap ini"
                class="px-3 py-2.5 rounded-xl bg-[#1A1E1C] hover:bg-[#C75D5D]/20 border border-[#262B29] hover:border-[#C75D5D]/50 text-xs font-bold text-[#F2A6A6] transition cursor-pointer">
                Hapus
            </button>
        `;
        container.appendChild(row);
        refreshStageBadges();
    }

    function removeStageRow(btn) {
        const container = document.getElementById('stagesContainer');
        if (container.querySelectorAll('.stage-row').length <= 2) {
            alert('Minimal harus ada 2 tahapan produksi.');
            return;
        }
        btn.closest('.stage-row').remove();
        refreshStageBadges();
    }

    function resetDefaultStages() {
        const defaults = ['Antrean Produksi', 'Setting Film', 'Proses Sablon', 'Finishing & QC', 'Selesai'];
        const container = document.getElementById('stagesContainer');
        container.innerHTML = '';
        defaults.forEach(name => addStageRow(name));
    }
</script>
@endpush