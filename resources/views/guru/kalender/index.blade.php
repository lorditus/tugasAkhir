@extends('layouts.app')

@section('title', 'Kalender')
@section('page-title', 'Kalender')

@section('content')
    <div class="kalender-page">
        <div class="kalender-header">
            <div>
                <span class="kalender-eyebrow">GERM.ID PLANNER</span>
                <h2>Kalender Pembelajaran</h2>
                <p>Atur jadwal dan pantau kegiatan pembelajaran bahasa Jermanmu.</p>
            </div>

            <button type="button" class="kalender-primary-btn" id="addAgendaButton">
                <span class="kalender-plus">+</span>
                Tambah Agenda
            </button>
        </div>

        <div class="kalender-stats">
            <div class="kalender-stat-card">
                <div class="kalender-stat-icon icon-yellow"><i class="bi bi-calendar3"></i></div>
                <div>
                    <span>Total Agenda</span>
                    <strong id="totalAgenda">0</strong>
                </div>
            </div>
            <div class="kalender-stat-card">
                <div class="kalender-stat-icon icon-green"><i class="bi bi-check-circle"></i></div>
                <div>
                    <span>Agenda Hari Ini</span>
                    <strong id="todayAgenda">0</strong>
                </div>
            </div>
            <div class="kalender-stat-card">
                <div class="kalender-stat-icon icon-blue"><i class="bi bi-clock"></i></div>
                <div>
                    <span>Agenda Bulan Ini</span>
                    <strong id="monthAgenda">0</strong>
                </div>
            </div>
        </div>

        <div class="kalender-layout">
            <section class="kalender-card kalender-month-card">
                <div class="kalender-month-toolbar">
                    <div>
                        <h3 id="calendarMonthTitle">Bulan Tahun</h3>
                        <p>Pilih tanggal untuk melihat agenda.</p>
                    </div>

                    <div class="kalender-month-actions">
                        <button type="button" id="todayButton" class="kalender-today-btn">
                            Hari Ini
                        </button>
                        <button type="button" id="prevMonth" class="kalender-nav-btn"
                            aria-label="Bulan sebelumnya">‹</button>
                        <button type="button" id="nextMonth" class="kalender-nav-btn"
                            aria-label="Bulan berikutnya">›</button>
                    </div>
                </div>

                <div class="kalender-weekdays">
                    <span>Min</span>
                    <span>Sen</span>
                    <span>Sel</span>
                    <span>Rab</span>
                    <span>Kam</span>
                    <span>Jum</span>
                    <span>Sab</span>
                </div>

                <div id="calendarGrid" class="kalender-grid"></div>

                <div class="kalender-legend">
                    <span><i class="legend-dot dot-materi"></i> Materi</span>
                    <span><i class="legend-dot dot-latihan"></i> Latihan</span>
                    <span><i class="legend-dot dot-kuis"></i> Kuis</span>
                    <span><i class="legend-dot dot-tugas"></i> Tugas</span>
                    <span><i class="legend-dot dot-lainnya"></i> Lainnya</span>
                </div>
            </section>

            <aside class="kalender-card kalender-agenda-card">
                <div class="kalender-agenda-heading">
                    <div>
                        <span class="kalender-eyebrow">DAFTAR KEGIATAN</span>
                        <h3 id="selectedDateTitle">Agenda Hari Ini</h3>
                    </div>
                    <span class="kalender-date-count" id="selectedDateCount">0</span>
                </div>

                <div class="kalender-filter-wrap">
                    <label for="agendaFilter">Filter kategori</label>
                    <select id="agendaFilter">
                        <option value="Semua">Semua kategori</option>
                        <option value="Materi">Materi</option>
                        <option value="Latihan">Latihan</option>
                        <option value="Kuis">Kuis</option>
                        <option value="Tugas">Tugas</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div id="agendaList" class="kalender-agenda-list"></div>

                <button type="button" id="addAgendaForDate" class="kalender-add-date-btn">
                    + Tambah agenda pada tanggal ini
                </button>
            </aside>
        </div>
    </div>

    <div class="kalender-modal-backdrop" id="agendaModal" aria-hidden="true">
        <div class="kalender-modal" role="dialog" aria-modal="true" aria-labelledby="agendaModalTitle">
            <div class="kalender-modal-header">
                <div>
                    <span class="kalender-eyebrow">GERM.ID PLANNER</span>
                    <h3 id="agendaModalTitle">Tambah Agenda</h3>
                    <p>Catat kegiatan pembelajaranmu.</p>
                </div>
                <button type="button" id="closeAgendaModal" class="kalender-close-btn"
                    aria-label="Tutup modal">&times;</button>
            </div>

            <form id="agendaForm">
                <input type="hidden" id="agendaId">

                <div class="kalender-form-group">
                    <label for="agendaTitle">Nama agenda <span>*</span></label>
                    <input type="text" id="agendaTitle" maxlength="100" placeholder="Contoh: Belajar kosakata keluarga"
                        required>
                </div>

                <div class="kalender-form-row">
                    <div class="kalender-form-group">
                        <label for="agendaDate">Tanggal <span>*</span></label>
                        <input type="date" id="agendaDate" required>
                    </div>
                    <div class="kalender-form-group">
                        <label for="agendaTime">Waktu</label>
                        <input type="time" id="agendaTime" value="09:00">
                    </div>
                </div>

                <div class="kalender-form-row">
                    <div class="kalender-form-group">
                        <label for="agendaCategory">Kategori</label>
                        <select id="agendaCategory">
                            <option value="Materi">Materi</option>
                            <option value="Latihan">Latihan</option>
                            <option value="Kuis">Kuis</option>
                            <option value="Tugas">Tugas</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="kalender-form-group">
                        <label for="agendaStatus">Status</label>
                        <select id="agendaStatus">
                            <option value="Terjadwal">Terjadwal</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>
                </div>

                <div class="kalender-form-group">
                    <label for="agendaDescription">Deskripsi</label>
                    <textarea id="agendaDescription" rows="3" placeholder="Tambahkan catatan agenda (opsional)"></textarea>
                </div>

                <div class="kalender-modal-actions">
                    <button type="button" id="cancelAgenda" class="kalender-cancel-btn">Batal</button>
                    <button type="submit" class="kalender-primary-btn" id="saveAgendaButton">Simpan Agenda</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const STORAGE_KEY = 'germid_calendar_manual_agendas_v1';
            const dbAgendas = @json($dbAgendas ?? []);
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            const pad = number => String(number).padStart(2, '0');
            const dateKey = date =>
                `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;

            const parseDate = key => {
                const [year, month, day] = key.split('-').map(Number);
                return new Date(year, month - 1, day);
            };

            const categoryClass = category => ({
                Materi: 'materi',
                Latihan: 'latihan',
                Kuis: 'kuis',
                Tugas: 'tugas',
                Lainnya: 'lainnya'
            } [category] || 'lainnya');

            const makeId = () =>
                `${Date.now()}-${Math.random().toString(36).slice(2, 8)}`;

            function loadAgendas() {
                let manualAgendas = [];
                try {
                    const saved = localStorage.getItem(STORAGE_KEY);
                    manualAgendas = saved ? JSON.parse(saved) : [];
                } catch (error) {
                    manualAgendas = [];
                }
                return [...dbAgendas, ...manualAgendas];
            }

            let agendas = loadAgendas();
            let currentMonth = new Date(today.getFullYear(), today.getMonth(), 1);
            let selectedDate = dateKey(today);

            const grid = document.getElementById('calendarGrid');
            const agendaList = document.getElementById('agendaList');
            const modal = document.getElementById('agendaModal');
            const form = document.getElementById('agendaForm');
            const filter = document.getElementById('agendaFilter');

            function saveAgendas() {
                try {
                    const manualOnly = agendas.filter(item => item.source !== 'db');
                    localStorage.setItem(STORAGE_KEY, JSON.stringify(manualOnly));
                } catch (error) {
                    alert('Browser tidak dapat menyimpan data agenda.');
                }
            }

            function renderStats() {
                const monthPrefix =
                    `${currentMonth.getFullYear()}-${pad(currentMonth.getMonth() + 1)}`;

                document.getElementById('totalAgenda').textContent = agendas.length;
                document.getElementById('todayAgenda').textContent =
                    agendas.filter(item => item.date === dateKey(today)).length;
                document.getElementById('monthAgenda').textContent =
                    agendas.filter(item => item.date.startsWith(monthPrefix)).length;
            }

            function renderCalendar() {
                document.getElementById('calendarMonthTitle').textContent =
                    currentMonth.toLocaleDateString('id-ID', {
                        month: 'long',
                        year: 'numeric'
                    });

                grid.replaceChildren();

                const year = currentMonth.getFullYear();
                const month = currentMonth.getMonth();
                const firstDay = new Date(year, month, 1).getDay();
                const daysInMonth = new Date(year, month + 1, 0).getDate();
                const previousMonthDays = new Date(year, month, 0).getDate();
                const totalCells = Math.ceil((firstDay + daysInMonth) / 7) * 7;

                for (let index = 0; index < totalCells; index++) {
                    let day;
                    let cellDate;
                    let outside = false;

                    if (index < firstDay) {
                        day = previousMonthDays - firstDay + index + 1;
                        cellDate = new Date(year, month - 1, day);
                        outside = true;
                    } else if (index >= firstDay + daysInMonth) {
                        day = index - firstDay - daysInMonth + 1;
                        cellDate = new Date(year, month + 1, day);
                        outside = true;
                    } else {
                        day = index - firstDay + 1;
                        cellDate = new Date(year, month, day);
                    }

                    const key = dateKey(cellDate);
                    const dayAgendas = agendas.filter(item => item.date === key);

                    const cell = document.createElement('button');
                    cell.type = 'button';
                    cell.className = 'kalender-day';
                    cell.setAttribute('aria-label', key);

                    if (outside) cell.classList.add('is-outside');
                    if (key === dateKey(today)) cell.classList.add('is-today');
                    if (key === selectedDate) cell.classList.add('is-selected');

                    const number = document.createElement('span');
                    number.className = 'kalender-day-number';
                    number.textContent = day;
                    cell.appendChild(number);

                    const dots = document.createElement('span');
                    dots.className = 'kalender-day-dots';

                    [...new Set(dayAgendas.map(item => categoryClass(item.category)))]
                    .slice(0, 4)
                        .forEach(category => {
                            const dot = document.createElement('i');
                            dot.className = `legend-dot dot-${category}`;
                            dots.appendChild(dot);
                        });

                    cell.appendChild(dots);

                    if (dayAgendas.length > 0) {
                        const count = document.createElement('span');
                        count.className = 'kalender-day-count';
                        count.textContent = dayAgendas.length;
                        cell.appendChild(count);
                    }

                    cell.addEventListener('click', () => {
                        selectedDate = key;
                        renderCalendar();
                        renderAgendaList();
                    });

                    grid.appendChild(cell);
                }

                renderStats();
            }

            function createAgendaCard(item) {
                const card = document.createElement('article');
                card.className = 'kalender-agenda-item';

                const marker = document.createElement('span');
                marker.className =
                    `kalender-agenda-marker marker-${categoryClass(item.category)}`;

                const content = document.createElement('div');
                content.className = 'kalender-agenda-info';

                const time = document.createElement('span');
                time.className = 'kalender-agenda-time';
                time.textContent = item.time || 'Waktu belum ditentukan';

                const title = document.createElement('h4');
                title.textContent = item.title;

                const category = document.createElement('span');
                category.className =
                    `kalender-category category-${categoryClass(item.category)}`;
                category.textContent = item.category;

                const status = document.createElement('span');
                status.className = 'kalender-status';
                status.textContent = item.status;

                content.append(time, title, category, status);

                if (item.description) {
                    const description = document.createElement('p');
                    description.className = 'kalender-agenda-description';
                    description.textContent = item.description;
                    content.appendChild(description);
                }

                const actions = document.createElement('div');
                actions.className = 'kalender-item-actions';
                actions.style.gridColumn = '2';

                if (item.source === 'db') {
                    if (item.url) {
                        const openLink = document.createElement('a');
                        openLink.href = item.url;
                        openLink.textContent = 'Buka →';
                        openLink.style.cssText = 'display:inline-block;padding:6px 12px;border-radius:8px;background:#0d090b;color:#f2bd1d;font-size:12px;font-weight:700;text-decoration:none;white-space:nowrap;';
                        actions.appendChild(openLink);
                    }
                } else {
                    const edit = document.createElement('button');
                    edit.type = 'button';
                    edit.textContent = 'Edit';
                    edit.addEventListener('click', () => openModal(item));

                    const remove = document.createElement('button');
                    remove.type = 'button';
                    remove.textContent = 'Hapus';
                    remove.addEventListener('click', () => {
                        if (!confirm(`Hapus agenda "${item.title}"?`)) return;

                        agendas = agendas.filter(agenda => agenda.id !== item.id);
                        saveAgendas();
                        renderAll();
                    });

                    actions.append(edit, remove);
                }

                card.append(marker, content, actions);

                return card;
            }

            function renderAgendaList() {
                document.getElementById('selectedDateTitle').textContent =
                    selectedDate === dateKey(today) ?
                    'Agenda Hari Ini' :
                    parseDate(selectedDate).toLocaleDateString('id-ID', {
                        day: 'numeric',
                        month: 'long'
                    });

                const items = agendas
                    .filter(item => item.date === selectedDate)
                    .filter(item =>
                        filter.value === 'Semua' || item.category === filter.value
                    )
                    .sort((a, b) =>
                        (a.time || '99:99').localeCompare(b.time || '99:99')
                    );

                document.getElementById('selectedDateCount').textContent = items.length;
                agendaList.replaceChildren();

                if (items.length === 0) {
                    const empty = document.createElement('div');
                    empty.className = 'kalender-empty-state';

                    const icon = document.createElement('span');
                    icon.className = 'kalender-empty-icon';
                    icon.textContent = '▦';

                    const heading = document.createElement('h4');
                    heading.textContent = 'Belum ada agenda';

                    const message = document.createElement('p');
                    message.textContent =
                        'Belum ada kegiatan pada tanggal ini. Tambahkan agenda baru agar jadwalmu lebih teratur.';

                    empty.append(icon, heading, message);
                    agendaList.appendChild(empty);
                } else {
                    items.forEach(item => agendaList.appendChild(createAgendaCard(item)));
                }

                renderStats();
            }

            function renderAll() {
                renderCalendar();
                renderAgendaList();
            }

            function openModal(item = null) {
                form.reset();

                document.getElementById('agendaId').value = item ? item.id : '';
                document.getElementById('agendaTitle').value = item ? item.title : '';
                document.getElementById('agendaDate').value = item ? item.date : selectedDate;
                document.getElementById('agendaTime').value = item ? item.time : '09:00';
                document.getElementById('agendaCategory').value =
                    item ? item.category : 'Materi';
                document.getElementById('agendaStatus').value =
                    item ? item.status : 'Terjadwal';
                document.getElementById('agendaDescription').value =
                    item ? item.description : '';

                document.getElementById('agendaModalTitle').textContent =
                    item ? 'Edit Agenda' : 'Tambah Agenda';

                document.getElementById('saveAgendaButton').textContent =
                    item ? 'Simpan Perubahan' : 'Simpan Agenda';

                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('kalender-modal-open');
                document.getElementById('agendaTitle').focus();
            }

            function closeModal() {
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('kalender-modal-open');
            }

            document.getElementById('addAgendaButton')
                .addEventListener('click', () => openModal());

            document.getElementById('addAgendaForDate')
                .addEventListener('click', () => openModal());

            document.getElementById('closeAgendaModal')
                .addEventListener('click', closeModal);

            document.getElementById('cancelAgenda')
                .addEventListener('click', closeModal);

            modal.addEventListener('click', event => {
                if (event.target === modal) closeModal();
            });

            document.addEventListener('keydown', event => {
                if (event.key === 'Escape' && modal.classList.contains('is-open')) {
                    closeModal();
                }
            });

            document.getElementById('prevMonth').addEventListener('click', () => {
                currentMonth = new Date(
                    currentMonth.getFullYear(),
                    currentMonth.getMonth() - 1,
                    1
                );
                renderCalendar();
            });

            document.getElementById('nextMonth').addEventListener('click', () => {
                currentMonth = new Date(
                    currentMonth.getFullYear(),
                    currentMonth.getMonth() + 1,
                    1
                );
                renderCalendar();
            });

            document.getElementById('todayButton').addEventListener('click', () => {
                currentMonth = new Date(today.getFullYear(), today.getMonth(), 1);
                selectedDate = dateKey(today);
                renderAll();
            });

            filter.addEventListener('change', renderAgendaList);

            form.addEventListener('submit', event => {
                event.preventDefault();

                const id = document.getElementById('agendaId').value;
                const existing = agendas.find(item => item.id === id);

                const item = {
                    id: id || makeId(),
                    title: document.getElementById('agendaTitle').value.trim(),
                    date: document.getElementById('agendaDate').value,
                    time: document.getElementById('agendaTime').value,
                    category: document.getElementById('agendaCategory').value,
                    status: document.getElementById('agendaStatus').value,
                    description: document.getElementById('agendaDescription').value.trim()
                };

                if (!item.title || !item.date) return;

                if (existing) {
                    agendas = agendas.map(agenda => agenda.id === id ? item : agenda);
                } else {
                    agendas.push(item);
                }

                selectedDate = item.date;

                const [year, month] = item.date.split('-').map(Number);
                currentMonth = new Date(year, month - 1, 1);

                saveAgendas();
                closeModal();
                renderAll();
            });

            renderAll();
        });
    </script>
@endpush
