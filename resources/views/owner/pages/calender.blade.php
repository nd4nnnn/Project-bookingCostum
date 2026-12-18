<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kalender — InkVibe</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background: #0B0C0C;
        }

        .calendar-cell {
            min-height: 115px;
            border-right: 1px solid #242927;
            border-bottom: 1px solid #242927;
            padding: 10px;
            transition: .2s;
            cursor: pointer;
        }

        .calendar-cell:hover {
            background: #171C19;
        }

        .calendar-cell.selected {
            background: #14251C;
            box-shadow: inset 0 0 0 1px #29B373;
        }

        .event {
            font-size: 10px;
            font-weight: 600;
            padding: 6px 7px;
            border-radius: 5px;
            margin-top: 7px;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .production {
            background: rgba(41,179,115,.16);
            color: #45D995;
        }

        .deadline {
            background: rgba(226,177,73,.15);
            color: #E9C16D;
        }

        .meeting {
            background: rgba(105,139,230,.15);
            color: #9BB7FF;
        }

        .today-number {
            background: #29B373;
            color: #0B0C0C;
            width: 28px;
            height: 28px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            font-weight: 800;
        }

        .modal {
            display: none;
            background: rgba(0,0,0,.75);
        }

        .modal.show {
            display: flex;
        }

        @media(max-width: 700px) {
            .calendar-cell {
                min-height: 78px;
                padding: 5px;
            }

            .event {
                font-size: 8px;
                padding: 4px;
            }

            .calendar-cell .date-number {
                font-size: 11px;
            }
        }
    </style>
</head>

<body class="text-[#F5F7F6] min-h-screen antialiased">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="hidden lg:flex w-[280px] shrink-0 bg-[#101412] border border-[#242927] rounded-2xl m-4 p-5 flex-col fixed top-0 bottom-0">

        <div class="flex items-center gap-3 mb-8">
            <div class="w-12 h-12 rounded-xl bg-[#29B373]/20 flex items-center justify-center text-[#29B373] text-2xl">
                ⚡
            </div>

            <div>
                <h1 class="font-extrabold text-lg">ELVORN STUDIO</h1>
                <span class="text-[10px] font-bold text-[#29B373] bg-[#29B373]/10 px-2 py-1 rounded">
                    INKVIBE MITRA
                </span>
            </div>
        </div>

        <a href="#" class="bg-[#29B373]/20 text-[#29B373] rounded-xl py-3 px-4 text-sm font-bold mb-5">
            ↗ Lihat Lapak Publik
        </a>

        <div class="border-t border-[#242927] mb-4"></div>

        <nav class="space-y-2 text-sm">

            <a href="#" class="flex items-center gap-3 p-3 text-[#89918D] hover:bg-[#1B211E] rounded-xl">
                ◉ Verifikasi DP
            </a>

            <a href="#" class="flex items-center gap-3 p-3 bg-[#242927] text-white rounded-xl font-semibold">
                ▦ Kelola Kalender
            </a>

            <a href="#" class="flex items-center gap-3 p-3 text-[#89918D] hover:bg-[#1B211E] rounded-xl">
                ⟳ Update Produksi
            </a>

            <a href="#" class="flex items-center gap-3 p-3 text-[#89918D] hover:bg-[#1B211E] rounded-xl">
                ▣ Portofolio & Harga
            </a>

            <a href="#" class="flex items-center gap-3 p-3 text-[#89918D] hover:bg-[#1B211E] rounded-xl">
                ♙ Profil & Akun
            </a>

            <a href="#" class="flex items-center gap-3 p-3 text-[#89918D] hover:bg-[#1B211E] rounded-xl">
                ◈ Upgrade Lapak
                <span class="ml-auto bg-[#29B373] text-black text-[10px] px-2 py-1 rounded font-bold">PRO</span>
            </a>

        </nav>

        <div class="mt-auto text-sm text-[#89918D]">
            ↪ Keluar
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 lg:ml-[312px] p-4 sm:p-6 lg:p-8 min-w-0">

        <!-- HEADER -->
        <div class="flex flex-wrap justify-between items-center gap-4 mb-7">

            <div>
                <h2 class="text-2xl font-extrabold">Kelola Kalender</h2>
                <p class="text-sm text-[#858D89] mt-2">
                    Atur jadwal produksi dan kuota pesanan workshop.
                </p>
            </div>

            <button onclick="openModal()"
                class="bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] px-5 py-3 rounded-xl text-sm font-extrabold transition">
                + Tambah Jadwal
            </button>

        </div>

        <!-- STATISTIK -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">

            <div class="bg-[#101412] border border-[#292F2C] rounded-xl p-5">
                <p class="text-sm text-[#929A96]">Total Jadwal Bulan Ini</p>
                <h3 id="totalEvents" class="text-3xl font-extrabold mt-2">0</h3>
            </div>

            <div class="bg-[#101412] border border-[#292F2C] rounded-xl p-5">
                <p class="text-sm text-[#929A96]">Sedang Produksi</p>
                <h3 id="productionCount" class="text-3xl font-extrabold text-[#29B373] mt-2">0</h3>
            </div>

            <div class="bg-[#101412] border border-[#292F2C] rounded-xl p-5">
                <p class="text-sm text-[#929A96]">Deadline</p>
                <h3 id="deadlineCount" class="text-3xl font-extrabold text-[#E9C16D] mt-2">0</h3>
            </div>

            <div class="bg-[#101412] border border-[#292F2C] rounded-xl p-5">
                <p class="text-sm text-[#929A96]">Total Kuota Terpakai</p>
                <h3 class="text-3xl font-extrabold mt-2">140 <span class="text-base">Pcs</span></h3>
            </div>

        </div>

        <!-- CALENDAR -->
        <section class="bg-[#101412] border border-[#292F2C] rounded-2xl overflow-hidden">

            <div class="p-5 flex flex-wrap justify-between items-center gap-4 border-b border-[#292F2C]">

                <div>
                    <h3 class="text-lg font-extrabold">Kalender Produksi</h3>
                    <p class="text-xs text-[#858D89] mt-1">
                        Pilih tanggal untuk melihat detail jadwal.
                    </p>
                </div>

                <div class="flex items-center gap-3">

                    <button onclick="changeMonth(-1)"
                        class="w-9 h-9 rounded-lg border border-[#303935] hover:bg-[#242927]">
                        ‹
                    </button>

                    <h3 id="monthYear" class="font-bold text-sm min-w-[130px] text-center"></h3>

                    <button onclick="changeMonth(1)"
                        class="w-9 h-9 rounded-lg border border-[#303935] hover:bg-[#242927]">
                        ›
                    </button>

                    <button onclick="goToday()"
                        class="px-3 py-2 text-xs font-bold rounded-lg bg-[#29B373]/15 text-[#29B373]">
                        Hari Ini
                    </button>

                </div>

            </div>

            <!-- LEGEND -->
            <div class="flex flex-wrap gap-5 px-5 py-4 text-xs text-[#929A96]">

                <span><i class="inline-block w-2 h-2 rounded-full bg-[#29B373] mr-2"></i>Produksi</span>

                <span><i class="inline-block w-2 h-2 rounded-full bg-[#E9C16D] mr-2"></i>Deadline</span>

                <span><i class="inline-block w-2 h-2 rounded-full bg-[#9BB7FF] mr-2"></i>Pertemuan</span>

            </div>

            <!-- DAYS -->
            <div class="grid grid-cols-7 bg-[#151B18] border-t border-[#292F2C]">

                <div class="text-center py-4 text-xs font-bold text-[#858D89]">MIN</div>
                <div class="text-center py-4 text-xs font-bold text-[#858D89]">SEN</div>
                <div class="text-center py-4 text-xs font-bold text-[#858D89]">SEL</div>
                <div class="text-center py-4 text-xs font-bold text-[#858D89]">RAB</div>
                <div class="text-center py-4 text-xs font-bold text-[#858D89]">KAM</div>
                <div class="text-center py-4 text-xs font-bold text-[#858D89]">JUM</div>
                <div class="text-center py-4 text-xs font-bold text-[#858D89]">SAB</div>

            </div>

            <div id="calendarGrid" class="grid grid-cols-7"></div>

            <!-- DETAIL JADWAL -->
            <div class="border-t border-[#292F2C] p-5">

                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-extrabold">Detail Jadwal</h3>
                    <span id="selectedDate" class="text-xs text-[#29B373]"></span>
                </div>

                <div id="scheduleList" class="space-y-3">
                    <p class="text-sm text-[#858D89]">Pilih tanggal pada kalender.</p>
                </div>

            </div>

        </section>

    </main>

</div>

<!-- MODAL TAMBAH JADWAL -->
<div id="scheduleModal" class="modal fixed inset-0 z-50 items-center justify-center p-4">

    <div class="bg-[#131816] border border-[#303935] rounded-2xl p-6 w-full max-w-md">

        <div class="flex justify-between items-center mb-6">
            <h3 class="font-extrabold text-lg">Tambah Jadwal</h3>
            <button onclick="closeModal()" class="text-[#929A96] text-xl">✕</button>
        </div>

        <form id="scheduleForm" class="space-y-4">

            <div>
                <label class="text-xs text-[#929A96] block mb-2">Nama Jadwal</label>
                <input id="eventName" type="text" required placeholder="Contoh: Produksi Rizky"
                    class="w-full bg-[#0B0C0C] border border-[#303935] rounded-xl p-3 text-sm outline-none focus:border-[#29B373]">
            </div>

            <div>
                <label class="text-xs text-[#929A96] block mb-2">Tanggal</label>
                <input id="eventDate" type="date" required
                    class="w-full bg-[#0B0C0C] border border-[#303935] rounded-xl p-3 text-sm outline-none focus:border-[#29B373]">
            </div>

            <div>
                <label class="text-xs text-[#929A96] block mb-2">Jenis Jadwal</label>
                <select id="eventType"
                    class="w-full bg-[#0B0C0C] border border-[#303935] rounded-xl p-3 text-sm outline-none focus:border-[#29B373]">
                    <option value="production">Produksi</option>
                    <option value="deadline">Deadline</option>
                    <option value="meeting">Pertemuan</option>
                </select>
            </div>

            <button type="submit"
                class="w-full bg-[#29B373] hover:bg-[#239B63] text-[#0B0C0C] font-extrabold rounded-xl py-3 text-sm">
                Simpan Jadwal
            </button>

        </form>

    </div>

</div>

<script>
    let currentDate = new Date();
    let selectedDate = new Date();

    let schedules = [
        { date: '2026-12-12', name: 'Produksi Rizky Pratama', type: 'production' },
        { date: '2026-12-14', name: 'Produksi Andi Wijaya', type: 'production' },
        { date: '2026-12-18', name: 'Deadline Order Kaos', type: 'deadline' },
        { date: '2026-12-21', name: 'Pertemuan Pelanggan', type: 'meeting' },
        { date: '2026-12-25', name: 'Produksi Custom', type: 'production' }
    ];

    const monthNames = [
        'Januari', 'Februari', 'Maret', 'April',
        'Mei', 'Juni', 'Juli', 'Agustus',
        'September', 'Oktober', 'November', 'Desember'
    ];

    function dateString(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    }

    function renderCalendar() {

        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();

        const firstDay = new Date(year, month, 1).getDay();
        const lastDay = new Date(year, month + 1, 0).getDate();

        document.getElementById('monthYear').textContent =
            `${monthNames[month]} ${year}`;

        const grid = document.getElementById('calendarGrid');

        grid.innerHTML = '';

        for (let i = 0; i < firstDay; i++) {
            grid.innerHTML += `
                <div class="calendar-cell bg-[#0D100F]"></div>
            `;
        }

        const today = dateString(new Date());

        for (let day = 1; day <= lastDay; day++) {

            const date = new Date(year, month, day);
            const key = dateString(date);

            const events = schedules.filter(item => item.date === key);

            const isToday = key === today;
            const isSelected = key === dateString(selectedDate);

            let eventHTML = '';

            events.slice(0, 2).forEach(event => {
                eventHTML += `
                    <div class="event ${event.type}">
                        ${event.name}
                    </div>
                `;
            });

            if (events.length > 2) {
                eventHTML += `<p class="text-[9px] text-[#29B373] mt-1">+${events.length - 2} lainnya</p>`;
            }

            const cell = document.createElement('div');

            cell.className = `calendar-cell ${isSelected ? 'selected' : ''}`;

            cell.innerHTML = `
                <div class="${isToday ? 'today-number' : 'date-number'} text-sm">
                    ${day}
                </div>
                ${eventHTML}
            `;

            cell.addEventListener('click', () => {
                selectedDate = new Date(year, month, day);
                renderCalendar();
            });

            grid.appendChild(cell);
        }

        updateStatistics();
        renderSchedule();
    }

    function updateStatistics() {

        const month = currentDate.getMonth();
        const year = currentDate.getFullYear();

        const monthlyEvents = schedules.filter(item => {
            const date = new Date(item.date + 'T00:00:00');
            return date.getMonth() === month && date.getFullYear() === year;
        });

        document.getElementById('totalEvents').textContent = monthlyEvents.length;

        document.getElementById('productionCount').textContent =
            monthlyEvents.filter(item => item.type === 'production').length;

        document.getElementById('deadlineCount').textContent =
            monthlyEvents.filter(item => item.type === 'deadline').length;
    }

    function renderSchedule() {

        const list = document.getElementById('scheduleList');

        const key = dateString(selectedDate);

        document.getElementById('selectedDate').textContent =
            selectedDate.toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });

        const events = schedules.filter(item => item.date === key);

        if (!events.length) {
            list.innerHTML = `
                <div class="text-center py-8 text-sm text-[#858D89]">
                    Belum ada jadwal pada tanggal ini.
                </div>
            `;
            return;
        }

        list.innerHTML = events.map((event, index) => {

            const labels = {
                production: 'Produksi',
                deadline: 'Deadline',
                meeting: 'Pertemuan'
            };

            return `
                <div class="flex justify-between items-center gap-3 bg-[#171D19] border border-[#292F2C] rounded-xl p-4">

                    <div>
                        <p class="font-bold text-sm">${event.name}</p>
                        <span class="text-xs text-[#858D89]">${labels[event.type]}</span>
                    </div>

                    <button onclick="deleteSchedule(${schedules.indexOf(event)})"
                        class="text-xs text-red-400 hover:text-red-300">
                        Hapus
                    </button>

                </div>
            `;
        }).join('');
    }

    function changeMonth(value) {
        currentDate = new Date(
            currentDate.getFullYear(),
            currentDate.getMonth() + value,
            1
        );

        selectedDate = new Date(
            currentDate.getFullYear(),
            currentDate.getMonth(),
            1
        );

        renderCalendar();
    }

    function goToday() {
        currentDate = new Date();
        selectedDate = new Date();
        renderCalendar();
    }

    function openModal() {
        document.getElementById('scheduleModal').classList.add('show');

        document.getElementById('eventDate').value =
            dateString(selectedDate);
    }

    function closeModal() {
        document.getElementById('scheduleModal').classList.remove('show');
    }

    document.getElementById('scheduleForm').addEventListener('submit', function(e) {

        e.preventDefault();

        const name = document.getElementById('eventName').value.trim();
        const date = document.getElementById('eventDate').value;
        const type = document.getElementById('eventType').value;

        if (!name || !date) return;

        schedules.push({
            name: name,
            date: date,
            type: type
        });

        selectedDate = new Date(date + 'T00:00:00');

        currentDate = new Date(
            selectedDate.getFullYear(),
            selectedDate.getMonth(),
            1
        );

        this.reset();
        closeModal();
        renderCalendar();
    });

    function deleteSchedule(index) {

        if (!confirm('Yakin ingin menghapus jadwal ini?')) return;

        schedules.splice(index, 1);
        renderCalendar();
    }

    renderCalendar();
</script>

</body>
</html>