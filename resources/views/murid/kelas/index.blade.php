@extends('layouts.appMurid')

@section('title', 'Kelas Saya - Germ.id')
@section('page-title', 'Kelas Saya')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <span class="fw-semibold">{{ session('success') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 rounded-3 mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <span class="fw-semibold">{{ session('error') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('info'))
        <div class="alert alert-info alert-dismissible fade show d-flex align-items-center gap-2 rounded-3 mb-4" role="alert">
            <i class="bi bi-info-circle-fill fs-5"></i>
            <span class="fw-semibold">{{ session('info') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="murid-dashboard murid-kelas-page">

        {{-- Header halaman --}}
        <section class="murid-welcome">
            <div>
                <span class="murid-eyebrow">PEMBELAJARAN SAYA</span>
                <h2>Kelas Saya</h2>
                <p>
                    Temukan kelas yang kamu ikuti dan lanjutkan
                    perjalanan belajar bahasa Jerman.
                </p>
            </div>

            <div style="display: flex; align-items: center; gap: 16px;">
                <button type="button" onclick="openJoinModal()" class="primary-button"
                    style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 20px; font-weight: 600; font-size: 14px; border-radius: 10px; cursor: pointer; border: none; background: #f2bd1d; color: #000000; box-shadow: 0 4px 12px rgba(37,99,235,0.2);">
                    <span>+</span>
                    Gabung Kelas
                </button>
                <div class="murid-welcome-icon" style="margin: 0;"><i class="bi bi-translate icon-theme-gold"></i></div>
            </div>
        </section>

        {{-- Ringkasan kelas dari Database --}}
        @php
            $totalMateri = $kelasList->sum('materials_count');
            $totalAktivitas = $kelasList->sum('assessments_count') + $kelasList->sum('assignments_count');
        @endphp
        <section class="kelas-summary">
            <div class="kelas-summary-card">
                <span class="kelas-summary-icon"><i class="bi bi-journal-bookmark icon-theme-brown"></i></span>
                <div>
                    <span class="kelas-summary-label">Kelas Diikuti</span>
                    <h3>{{ $kelasList->count() }} Kelas</h3>
                </div>
            </div>

            <div class="kelas-summary-card">
                <span class="kelas-summary-icon"><i class="bi bi-book icon-theme-gold"></i></span>
                <div>
                    <span class="kelas-summary-label">Total Materi</span>
                    <h3>{{ $totalMateri }} Materi</h3>
                </div>
            </div>

            <div class="kelas-summary-card">
                <span class="kelas-summary-icon"><i class="bi bi-pencil-square icon-theme-red"></i></span>
                <div>
                    <span class="kelas-summary-label">Aktivitas Belajar</span>
                    <h3>{{ $totalAktivitas }} Aktivitas</h3>
                </div>
            </div>
        </section>

        {{-- Daftar kelas dari Database --}}
        <section class="kelas-list-section">
            <div class="kelas-section-heading">
                <div>
                    <h3>Daftar Kelas</h3>
                    <p>Kelas yang sedang kamu ikuti.</p>
                </div>

                <div style="display: flex; align-items: center; gap: 12px;">
                    <span class="kelas-total-badge">{{ $kelasList->count() }} Kelas</span>
                </div>
            </div>

            <div class="kelas-card-grid">
                @forelse ($kelasList as $kelas)
                    @php
                        $guru =
                            $kelas->classTeachers->first()?->teacher?->teacherProfile?->full_name ??
                            ($kelas->classTeachers->first()?->teacher?->username ?? 'Guru Pengajar');
                        $guruInitial = collect(explode(' ', $guru))
                            ->map(fn($w) => strtoupper(substr($w, 0, 1)))
                            ->take(2)
                            ->join('');
                    @endphp

                    <article class="kelas-card">
                        <div class="kelas-card-banner {{ $kelas->color ?? 'kelas-banner-german' }}">
                            <span class="kelas-level-badge">CEFR {{ $kelas->level ?? 'A1' }}</span>
                        </div>

                        <div class="kelas-card-body">
                            <span class="kelas-card-category">
                                {{ strtoupper($kelas->level ?? 'A1') }} — KELAS AKTIF
                            </span>

                            <h4>{{ $kelas->name }}</h4>

                            <p class="kelas-card-description">
                                {{ $kelas->description ?? 'Kelas pembelajaran bahasa Jerman.' }}
                            </p>

                            <div class="kelas-teacher">
                                <div class="kelas-teacher-avatar">{{ $guruInitial ?: 'G' }}</div>
                                <div>
                                    <span class="kelas-meta-label">Pengajar</span>
                                    <strong>{{ $guru }}</strong>
                                </div>
                            </div>

                            <div class="kelas-card-divider"></div>

                            <div class="kelas-card-meta">
                                <span><i class="bi bi-book me-1"></i> {{ $kelas->materials_count ?? $kelas->materials->count() }} Materi</span>
                                <span><i class="bi bi-pencil-square me-1"></i> {{ ($kelas->assessments_count ?? 0) + ($kelas->assignments_count ?? 0) }}
                                    Aktivitas</span>
                            </div>

                            <a href="{{ route('murid.kelas.kelasDetail', $kelas->id) }}" class="kelas-detail-button"
                                aria-label="Lihat detail kelas {{ $kelas->name }}">
                                Lihat Kelas
                                <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </article>
                @empty
                    <div
                        style="grid-column: 1 / -1; text-align: center; padding: 48px; background: #fff; border-radius: 16px; border: 1px dashed #E8E3DC;">
                        <i class="bi bi-building fs-1 icon-theme-gold"></i>
                        <h4 style="margin-top: 12px; font-size: 18px; color: #1e293b;">Belum ada kelas yang kamu ikuti</h4>
                        <p style="color: #64748b; font-size: 14px; margin-top: 4px;">Punya kode kelas dari gurumu? Klik
                            tombol di bawah untuk bergabung!</p>
                        <button type="button" onclick="openJoinModal()" class="primary-button"
                            style="margin-top: 16px; display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; font-weight: 600; border-radius: 8px;">
                            <span>+</span> Gabung Kelas
                        </button>
                    </div>
                @endforelse
            </div>
        </section>

    </div>

    {{-- MODAL GABUNG KELAS UNTUK MURID --}}
    <div class="modal-overlay" id="joinClassModal" aria-hidden="true" style="display: none;" onclick="closeModalOnOverlay(event, 'joinClassModal')">
        <div class="modal-card join-modal"
            style="background:#fff; border-radius:16px; max-width:440px; width:90%; padding:24px; position:relative; box-shadow:0 20px 40px rgba(0,0,0,0.15);">
            <button type="button" class="modal-close" onclick="closeJoinModal()"
                style="position:absolute; top:18px; right:18px; background:none; border:none; font-size:20px; cursor:pointer; color:#64748b;">
                &times;
            </button>

            <div class="modal-header" style="display:flex; gap:14px; margin-bottom:20px; align-items:flex-start;">
                <div class="modal-icon"
                    style="width:44px; height:44px; border-radius:12px; background:#fff7d9; color:#591202; display:flex; align-items:center; justify-content:center; font-size:22px;">
                    <i class="bi bi-link-45deg"></i>
                </div>
                <div>
                    <h2 style="font-size:18px; font-weight:700; color:#1e293b; margin:0;">Gabung Kelas</h2>
                    <p style="font-size:13px; color:#64748b; margin-top:4px;">Masukkan kode kelas yang diberikan oleh
                        gurumu.</p>
                </div>
            </div>

            <form action="{{ route('murid.kelas.join') }}" method="POST">
                @csrf
                <div class="form-group" style="margin-bottom:18px;">
                    <label for="classCode"
                        style="display:block; font-size:13px; font-weight:600; color:#334155; margin-bottom:6px;">
                        Kode Kelas
                    </label>
                    <input type="text" id="classCode" name="class_code" class="class-code-input"
                        placeholder="Contoh: GRM-A1-001 atau DEU-A1-XXXX" maxlength="15" required
                        style="width:100%; padding:12px 14px; font-size:15px; font-weight:600; letter-spacing:1px; text-transform:uppercase; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
                </div>

                <div class="modal-info-box"
                    style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:12px; display:flex; gap:10px; margin-bottom:20px;">
                    <span style="font-size:18px;"><i class="bi bi-lightbulb-fill icon-theme-gold"></i></span>
                    <p style="font-size:12px; color:#64748b; margin:0; line-height:1.5;">
                        Kode kelas terdiri dari kombinasi huruf dan angka (misal: <code>GRM-A1-001</code>). Minta kode kelas
                        kepada guru pengajar Anda.
                    </p>
                </div>

                <div class="modal-actions" style="display:flex; justify-content:flex-end; gap:10px;">
                    <button type="button" class="secondary-button" onclick="closeJoinModal()"
                        style="padding:10px 18px; border:1px solid #cbd5e1; border-radius:8px; background:#fff; font-weight:600; cursor:pointer;">
                        Batal
                    </button>
                    <button type="submit" class="primary-button"
                        style="padding:10px 20px; border:none; border-radius:8px; background:#f2bd1d; color:#000000; font-weight:600; cursor:pointer;">
                        Gabung Kelas
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function openJoinModal() {
            const modal = document.getElementById('joinClassModal');
            if (modal) {
                modal.classList.add('show');
                modal.style.position = 'fixed';
                modal.style.inset = '0';
                modal.style.zIndex = '1100';
                modal.style.display = 'flex';
                modal.style.alignItems = 'center';
                modal.style.justifyContent = 'center';
                modal.style.padding = '20px';
                modal.style.overflowY = 'auto';
                modal.style.background = 'rgba(15, 23, 42, 0.6)';
                modal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('modal-open');
                document.getElementById('classCode')?.focus();
            }
        }

        function closeJoinModal() {
            const modal = document.getElementById('joinClassModal');
            if (modal) {
                modal.classList.remove('show');
                modal.style.display = 'none';
                modal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('modal-open');
            }
        }

        function closeModalOnOverlay(event, modalId) {
            if (event.target.id === modalId) {
                closeJoinModal();
            }
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeJoinModal();
            }
        });
    </script>
@endpush
