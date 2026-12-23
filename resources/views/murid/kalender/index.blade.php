@extends('layouts.appMurid')

@section('title', 'Kalender Belajar')
@section('page-title', 'Kalender Belajar')

@section('content')
    <div class="kalender-page">
        <div class="kalender-header">
            <div>
                <span class="kalender-eyebrow">GERM.ID PLANNER</span>
                <h2>Kalender Belajar</h2>
                <p>Pantau jadwal materi, latihan, kuis, dan tenggat tugasmu.</p>
            </div>
        </div>

        <div class="kalender-stats">
            <div class="kalender-stat-card">
                <div class="kalender-stat-icon icon-yellow"><i class="bi bi-calendar3"></i></div>
                <div>
                    <span>Total Aktivitas</span>
                    <strong id="totalAgenda">0</strong>
                </div>
            </div>

            <div class="kalender-stat-card">
                <div class="kalender-stat-icon icon-green"><i class="bi bi-check-circle"></i></div>
                <div>
                    <span>Aktivitas Hari Ini</span>
                    <strong id="todayAgenda">0</strong>
                </div>
            </div>

            <div class="kalender-stat-card">
                <div class="kalender-stat-icon icon-blue"><i class="bi bi-clock"></i></div>
                <div>
                    <span>Aktivitas Bulan Ini</span>
                    <strong id="monthAgenda">0</strong>
                </div>
            </div>
        </div>

        <div class="kalender-layout">
            <section class="kalender-card kalender-month-card">
                <div class="kalender-month-toolbar">
                    <div>
                        <h3 id="calendarMonthTitle">Bulan Tahun</h3>
                        <p>Pilih tanggal untuk melihat aktivitas belajar.</p>
                    </div>

                    <div class="kalender-month-actions">
                        <button type="button" id="todayButton" class="kalender-today-btn">Hari Ini</button>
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
                        <span class="kalender-eyebrow">AKTIVITAS BELAJAR</span>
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
                        <option value="Pengumuman">Pengumuman</option>
                        <option value="Tugas">Tugas</option>
                    </select>
                </div>

                <div id="agendaList" class="kalender-agenda-list"></div>
            </aside>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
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
                Pengumuman: 'lainnya',
                Lainnya: 'lainnya'
            } [category] || 'lainnya');

            let agendas = @json($dbAgendas ?? []);
            let currentMonth = new Date(
                today.getFullYear(),
                today.getMonth(),
                1
            );
            let selectedDate = dateKey(today);

            const grid = document.getElementById('calendarGrid');
            const agendaList = document.getElementById('agendaList');
            const filter = document.getElementById('agendaFilter');

            function renderStats() {
                const monthPrefix =
                    `${currentMonth.getFullYear()}-${pad(currentMonth.getMonth() + 1)}`;

                document.getElementById('totalAgenda').textContent =
                    agendas.length;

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

                    [...new Set(dayAgendas.map(item =>
                        categoryClass(item.category)
                    ))].slice(0, 4).forEach(category => {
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

                    cell.addEventListener('click', function() {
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

                if (item.url || item.mark_read_url) {
                    const footerRow = document.createElement('div');
                    footerRow.style.cssText = 'display:flex;align-items:center;justify-content:flex-end;flex-wrap:wrap;gap:8px;margin-top:10px;';

                    const btnGroup = document.createElement('div');
                    btnGroup.style.cssText = 'display:inline-flex;align-items:center;gap:6px;';

                    if (item.mark_read_url) {
                        const markBtn = document.createElement('button');
                        markBtn.type = 'button';
                        markBtn.textContent = '✓ Tandai Sudah Dibaca';
                        markBtn.style.cssText = 'display:inline-flex;align-items:center;justify-content:center;padding:6px 12px;border-radius:8px;background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;font-size:12px;font-weight:700;cursor:pointer;white-space:nowrap;';
                        markBtn.addEventListener('click', async function() {
                            markBtn.disabled = true;
                            markBtn.textContent = 'Menyimpan...';
                            try {
                                const res = await fetch(item.mark_read_url, {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json',
                                    },
                                    body: JSON.stringify({ progress_percent: 100 }),
                                });
                                if (!res.ok) throw new Error('Gagal menyimpan');
                                agendas = agendas.filter(a => a.id !== item.id);
                                renderCalendar();
                                renderAgendaList();
                            } catch (e) {
                                markBtn.disabled = false;
                                markBtn.textContent = '✓ Tandai Sudah Dibaca';
                                alert('Gagal menandai materi sebagai sudah dibaca.');
                            }
                        });
                        btnGroup.appendChild(markBtn);
                    }

                    if (item.url) {
                        const openLink = document.createElement('a');
                        openLink.href = item.url;
                        openLink.textContent = 'Buka →';
                        openLink.style.cssText = 'display:inline-flex;align-items:center;justify-content:center;padding:6px 14px;border-radius:8px;background:#0d090b;color:#f2bd1d;font-size:12px;font-weight:700;text-decoration:none;white-space:nowrap;';
                        btnGroup.appendChild(openLink);
                    }

                    footerRow.appendChild(btnGroup);
                    content.appendChild(footerRow);
                }

                card.append(marker, content);
                return card;
            }

            function renderAgendaList() {
                const selectedDateObject = parseDate(selectedDate);

                document.getElementById('selectedDateTitle').textContent =
                    selectedDate === dateKey(today) ?
                    'Agenda Hari Ini' :
                    selectedDateObject.toLocaleDateString('id-ID', {
                        day: 'numeric',
                        month: 'long',
                        year: 'numeric'
                    });

                const items = agendas
                    .filter(item => item.date === selectedDate)
                    .filter(item =>
                        filter.value === 'Semua' ||
                        item.category === filter.value
                    )
                    .sort((a, b) =>
                        (a.time || '99:99').localeCompare(b.time || '99:99')
                    );

                document.getElementById('selectedDateCount').textContent =
                    items.length;

                agendaList.replaceChildren();

                if (items.length === 0) {
                    const empty = document.createElement('div');
                    empty.className = 'kalender-empty-state';

                    const icon = document.createElement('span');
                    icon.className = 'kalender-empty-icon';
                    icon.textContent = '▦';

                    const heading = document.createElement('h4');
                    heading.textContent = 'Belum ada aktivitas';

                    const message = document.createElement('p');
                    message.textContent =
                        'Tidak ada aktivitas untuk tanggal dan kategori ini. ' +
                        'Coba pilih tanggal lain untuk melihat jadwal belajarmu.';

                    empty.append(icon, heading, message);
                    agendaList.appendChild(empty);
                } else {
                    items.forEach(item => {
                        agendaList.appendChild(createAgendaCard(item));
                    });
                }

                renderStats();
            }

            document.getElementById('prevMonth').addEventListener('click', function() {
                currentMonth = new Date(
                    currentMonth.getFullYear(),
                    currentMonth.getMonth() - 1,
                    1
                );
                renderCalendar();
            });

            document.getElementById('nextMonth').addEventListener('click', function() {
                currentMonth = new Date(
                    currentMonth.getFullYear(),
                    currentMonth.getMonth() + 1,
                    1
                );
                renderCalendar();
            });

            document.getElementById('todayButton').addEventListener('click', function() {
                currentMonth = new Date(
                    today.getFullYear(),
                    today.getMonth(),
                    1
                );
                selectedDate = dateKey(today);
                renderCalendar();
                renderAgendaList();
            });

            filter.addEventListener('change', renderAgendaList);

            renderCalendar();
            renderAgendaList();
        });
    </script>
@endpush
