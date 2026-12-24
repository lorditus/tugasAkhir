@extends('layouts.app')

@section('title', $class['name'])

@section('page-title', 'Kelas')

@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <span class="fw-semibold">{{ session('success') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->has('media_file'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 rounded-3 mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <span class="fw-semibold">Gagal menyimpan materi: {{ $errors->first('media_file') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- CLASS HEADER --}}
    <section class="class-detail-header d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between gap-3 mb-4">

        <div class="class-detail-heading">

            <a href="{{ route('guru.kelas.index') }}" class="back-button btn btn-light d-inline-flex align-items-center justify-content-center">
                <i class="bi bi-arrow-left"></i>
            </a>

            <div>

                <span class="section-label">
                    KELAS
                </span>

                <h2>
                    {{ $class['name'] }}
                </h2>

                <p>
                    {{ $class['description'] }}
                </p>

            </div>

        </div>


        <div class="class-detail-code card border-0 shadow-sm">

            <span>
                KODE KELAS
            </span>

            <strong>
                {{ $class['code'] }}
            </strong>

        </div>

    </section>


    {{-- CLASS NAVIGATION --}}
    <nav class="class-tabs nav nav-tabs flex-wrap" aria-label="Navigasi kelas">

        <a href="#" class="class-tab nav-link active" onclick="switchTab(event, 'forumTab', this)">
            <span><i class="bi bi-chat-square-text"></i></span>
            Stream
        </a>

        <a href="#" class="class-tab nav-link" onclick="switchTab(event, 'materialTab', this)">
            <span><i class="bi bi-journal-bookmark"></i></span>
            Materi
        </a>

        <a href="#" class="class-tab nav-link" onclick="switchTab(event, 'memberTab', this)">
            <span><i class="bi bi-people"></i></span>
            Anggota
        </a>

    </nav>


    {{-- ==========================================
         FORUM
    =========================================== --}}
    <section id="forumTab" class="class-tab-content active">

        {{-- SHARE BOX --}}
        <button type="button" class="share-box btn btn-light w-100" onclick="openPostModal()">

            <div class="share-avatar">
                DY
            </div>

            <div class="share-placeholder">
                Bagikan sesuatu kepada kelas...
            </div>

            <span class="share-plus">
                +
            </span>

        </button>

                <div id="dynamicPosts"></div>

        @php
            if (!isset($activities)) {
                $activities = collect();
                foreach ($announcements as $ann) $activities->push((object)['type' => 'announcement', 'created_at' => $ann->created_at, 'data' => $ann]);
                foreach ($class->materials as $mat) $activities->push((object)['type' => 'material', 'created_at' => $mat->created_at, 'data' => $mat]);
                foreach ($class->assessments as $ex) $activities->push((object)['type' => 'exercise', 'created_at' => $ex->created_at, 'data' => $ex]);
                foreach ($class->assignments as $task) $activities->push((object)['type' => 'assignment', 'created_at' => $task->created_at, 'data' => $task]);
                $activities = $activities->sortByDesc('created_at')->values();
            }
        @endphp

        {{-- FEED SEMUA KEGIATAN KELAS (URUT DARI YANG PALING BARU) --}}
        @foreach ($activities as $act)
            @if ($act->type === 'announcement')
                @php $ann = $act->data; @endphp
                {{-- CARD PENGUMUMAN --}}
                <article class="post-card announcement-post">
                    <div class="post-header" style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;">
                        <div class="post-author">
                            <div class="post-avatar" style="background:#fff7d9;color:#D99B00;font-size:16px;">
                                <i class="bi bi-megaphone-fill"></i>
                            </div>
                            <div>
                                <strong>Pengumuman Kelas</strong>
                                <span>{{ \Carbon\Carbon::parse($ann->created_at)->format('d M Y, H:i') }}</span>
                            </div>
                        </div>
                        <form action="{{ route('guru.kelas.stream.destroy', ['id' => $class->id, 'type' => 'announcement', 'itemId' => $ann->id]) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?')" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" title="Hapus pengumuman" style="background:#fef2f2;color:#A62103;border:1px solid #fecaca;border-radius:8px;padding:5px 10px;font-size:12px;font-weight:600;cursor:pointer;"><i class="bi bi-trash3 me-1"></i> Hapus</button>
                        </form>
                    </div>

                    <div class="post-content">
                        <div class="post-type announcement-type">
                            <i class="bi bi-megaphone me-1"></i> Pengumuman
                        </div>
                        <h3>{{ $ann->clean_title ?? trim(preg_replace('/^\[Kelas #\d+\]\s*/', '', $ann->title)) }}</h3>
                        <p>{!! nl2br(e($ann->message)) !!}</p>
                    </div>
                </article>

            @elseif ($act->type === 'material')
                @php $mat = $act->data; @endphp
                {{-- CARD MATERI --}}
                <article class="post-card">
                    <div class="post-header" style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;">
                        <div class="post-author">
                            <div class="post-avatar">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>
                            <div>
                                <strong>{{ $class->teachers->first()?->teacherProfile?->full_name ?? 'Guru Pengajar' }}</strong>
                                <span>Teacher · {{ \Carbon\Carbon::parse($mat->created_at)->format('d M Y') }}</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            @php
                                $matYoutubeUrl = $mat->mediaItems?->first(fn($m) => $m->isYoutube())?->url ?? '';
                            @endphp
                            <button type="button"
                                onclick="openEditMaterialModal(this)"
                                data-action="{{ route('guru.kelas.materi.update', ['id' => $class->id, 'materiId' => $mat->id]) }}"
                                data-title="{{ $mat->title }}"
                                data-description="{{ $mat->description ?? '' }}"
                                data-category="{{ $mat->category->name ?? 'Grammatik' }}"
                                data-youtube="{{ $matYoutubeUrl }}"
                                title="Edit materi"
                                style="background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;border-radius:8px;padding:5px 10px;font-size:12px;font-weight:600;cursor:pointer;">
                                <i class="bi bi-pencil-square me-1"></i> Edit
                            </button>
                            <form action="{{ route('guru.kelas.stream.destroy', ['id' => $class->id, 'type' => 'material', 'itemId' => $mat->id]) }}" method="POST" onsubmit="return confirm('Hapus materi ini beserta file dan kosakata terkait?')" style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Hapus materi" style="background:#fef2f2;color:#A62103;border:1px solid #fecaca;border-radius:8px;padding:5px 10px;font-size:12px;font-weight:600;cursor:pointer;"><i class="bi bi-trash3 me-1"></i> Hapus</button>
                            </form>
                        </div>
                    </div>

                    <div class="post-content">
                        <div class="post-type material-type">
                            <i class="bi bi-file-earmark-text me-1"></i> {{ $mat->category->name ?? 'Materi' }}
                        </div>

                        <h3>{{ $mat->title }}</h3>
                        <p>{{ $mat->description }}</p>

                        @if ($mat->mediaItems && $mat->mediaItems->count() > 0)
                            @foreach ($mat->mediaItems as $media)
                                @if ($media->isYoutube() && $media->getYoutubeEmbedUrl())
                                    <div class="teacher-post-video-frame">
                                        <iframe src="{{ $media->getYoutubeEmbedUrl() }}" title="Video materi: {{ $mat->title }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy"></iframe>
                                    </div>
                                @elseif ($media->file_path)
                                    <div class="file-preview">
                                        <div class="file-icon">
                                            {{ strtoupper(pathinfo($media->file_path, PATHINFO_EXTENSION) ?: 'FILE') }}
                                        </div>
                                        <div class="file-info">
                                            <strong>{{ $media->title ?? $mat->title }}</strong>
                                            <span>{{ basename($media->file_path) }}</span>
                                        </div>
                                        <a href="{{ asset('storage/' . $media->file_path) }}" target="_blank" class="file-action" style="text-decoration:none;">
                                            <i class="bi bi-download"></i>
                                        </a>
                                    </div>
                                @elseif ($media->url)
                                    <div class="file-preview">
                                        <div class="file-icon" style="background:#fef2f2;color:#A62103;">
                                            <i class="bi bi-link-45deg"></i>
                                        </div>
                                        <div class="file-info">
                                            <strong>{{ $media->title ?? $mat->title }}</strong>
                                            <span>{{ $media->url }}</span>
                                        </div>
                                        <a href="{{ $media->url }}" target="_blank" rel="noopener noreferrer" class="file-action" style="text-decoration:none;">
                                            <i class="bi bi-box-arrow-up-right"></i>
                                        </a>
                                    </div>
                                @endif
                            @endforeach
                        @endif
                    </div>
                </article>

            @elseif ($act->type === 'exercise')
                @php $ex = $act->data; @endphp
                {{-- CARD LATIHAN / SOAL --}}
                <article class="post-card">
                    <div class="post-header" style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;">
                        <div class="post-author">
                            <div class="post-avatar">
                                <i class="bi bi-pencil-square"></i>
                            </div>
                            <div>
                                <strong>{{ $class->teachers->first()?->teacherProfile?->full_name ?? 'Guru Pengajar' }}</strong>
                                <span>Teacher · {{ \Carbon\Carbon::parse($ex->created_at)->format('d M Y') }}</span>
                            </div>
                        </div>
                        <form action="{{ route('guru.kelas.stream.destroy', ['id' => $class->id, 'type' => 'exercise', 'itemId' => $ex->id]) }}" method="POST" onsubmit="return confirm('Hapus latihan/kuis ini beserta seluruh riwayat jawaban murid?')" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" title="Hapus latihan" style="background:#fef2f2;color:#A62103;border:1px solid #fecaca;border-radius:8px;padding:5px 10px;font-size:12px;font-weight:600;cursor:pointer;"><i class="bi bi-trash3 me-1"></i> Hapus</button>
                        </form>
                    </div>

                    <div class="post-content">
                        <div class="post-type exercise-type">
                            <i class="bi bi-pencil-square me-1"></i> {{ strtoupper($ex->activity_type) }}
                        </div>

                        <h3>{{ $ex->title }}</h3>
                        <p>{{ $ex->description }}</p>

                        <div class="exercise-info">
                            <div>
                                <span>Tenggat Waktu</span>
                                <strong style="color: {{ $ex->deadline ? '#b91c1c' : '#343943' }};">
                                    {{ $ex->deadline ? \Carbon\Carbon::parse($ex->deadline)->format('d M Y, H:i') : 'Tidak Ada' }}
                                </strong>
                            </div>

                            <div>
                                <span>Soal</span>
                                <strong>{{ $ex->assessment_questions_count ?? $ex->assessmentQuestions->count() }} Soal</strong>
                            </div>

                            <div>
                                <span>Total Poin</span>
                                <strong style="color: #15803d;">{{ round($ex->total_points) }} Poin</strong>
                            </div>

                            <div>
                                <span>Durasi</span>
                                <strong>{{ $ex->duration_minutes ? $ex->duration_minutes . ' Menit' : 'Bebas' }}</strong>
                            </div>

                            <div>
                                <span>Percobaan</span>
                                <strong>{{ $ex->max_attempts ? $ex->max_attempts . 'x Kesempatan' : 'Bisa Diulang' }}</strong>
                            </div>
                        </div>

                        <div class="exercise-footer" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                            <div>
                                <span style="font-weight:600;color:#252a34;">{{ $ex->activity_type_label }}</span>
                                <span style="margin-left:10px; font-size:11.5px; font-weight:600; padding:2px 8px; border-radius:4px; {{ $ex->show_correct_answers ? 'background:#dcfce7;color:#15803d;' : 'background:#fee2e2;color:#b91c1c;' }}">
                                    <i class="bi {{ $ex->show_correct_answers ? 'bi-check-lg' : 'bi-x-lg' }} me-1"></i>{{ $ex->show_correct_answers ? 'Kunci Jawaban Dibuka' : 'Kunci Jawaban Ditutup' }}
                                </span>
                            </div>
                            <button type="button" 
                                    onclick="openLatihanSettingsModal({{ $ex->id }}, '{{ addslashes($ex->title) }}', {{ (int)$ex->max_attempts }}, {{ $ex->show_correct_answers ? 1 : 0 }})"
                                    class="btn-latihan-settings" 
                                    style="display:inline-flex; align-items:center; gap:6px; padding:6px 14px; background:#f4f5f7; border:1px solid #d1d5db; border-radius:6px; font-size:12px; font-weight:600; color:#374151; cursor:pointer; transition:all 0.15s ease;">
                                <i class="bi bi-gear"></i> Atur Kesempatan & Kunci
                            </button>
                        </div>
                    </div>
                </article>

            @elseif ($act->type === 'assignment')
                @php $task = $act->data; @endphp
                {{-- CARD TUGAS BERKAS --}}
                <article class="post-card">
                    <div class="post-header" style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;">
                        <div class="post-author">
                            <div class="post-avatar" style="background:#fef2f2;color:#A62103;border-radius:10px;font-size:16px;">
                                <i class="bi bi-clipboard-check"></i>
                            </div>
                            <div>
                                <strong>{{ $class->teachers->first()?->teacherProfile?->full_name ?? 'Guru Pengajar' }}</strong>
                                <span>Teacher · {{ \Carbon\Carbon::parse($task->created_at)->format('d M Y') }}</span>
                            </div>
                        </div>
                        <form action="{{ route('guru.kelas.stream.destroy', ['id' => $class->id, 'type' => 'assignment', 'itemId' => $task->id]) }}" method="POST" onsubmit="return confirm('Hapus tugas ini beserta seluruh berkas pengumpulan murid?')" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" title="Hapus tugas" style="background:#fef2f2;color:#A62103;border:1px solid #fecaca;border-radius:8px;padding:5px 10px;font-size:12px;font-weight:600;cursor:pointer;"><i class="bi bi-trash3 me-1"></i> Hapus</button>
                        </form>
                    </div>

                    <div class="post-content">
                        <div class="post-type" style="background:#fef2f2;color:#A62103;font-weight:700;display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:6px;font-size:12px;margin-bottom:12px;">
                            <i class="bi bi-clipboard-check"></i> TUGAS BERKAS
                        </div>

                        <h3>{{ $task->title }}</h3>
                        <p>{{ $task->description }}</p>

                        <div class="exercise-info assignment-info">
                            <div>
                                <span>Tenggat Waktu</span>
                                <strong style="color: #b91c1c; font-size: 13px;">
                                    {{ $task->deadline ? \Carbon\Carbon::parse($task->deadline)->format('d M Y, H:i') : 'Tidak Ada' }}
                                </strong>
                            </div>
                            <div>
                                <span>Nilai Maksimal</span>
                                <strong style="color: #15803d;">
                                    {{ round($task->max_points) }} Poin
                                </strong>
                            </div>
                            <div>
                                <span>Format File</span>
                                <strong style="font-size: 12px; color: #4b5563;">
                                    {{ $task->allowed_file_types ?? 'SEMUA FORMAT' }}
                                </strong>
                            </div>
                            <div>
                                <span>Batas Ukuran</span>
                                <strong>
                                    {{ $task->max_file_size_mb ?? 10 }} MB
                                </strong>
                            </div>
                        </div>

                        <div class="exercise-footer">
                            <span>Status: Terbuka untuk Pengumpulan</span>
                            <a href="{{ route('guru.kelas.tugas.detail', ['id' => $class->id, 'tugasId' => $task->id]) }}" class="view-exercise-button" style="text-decoration:none;display:inline-flex;align-items:center;">
                                Periksa Pengumpulan Murid ({{ $task->submissions_count ?? $task->submissions->count() }}) <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @endif
        @endforeach

        @if ($activities->isEmpty())
            <div style="padding: 3rem 1.5rem; text-align: center; background: #fff; border-radius: 14px; border: 1px dashed #dcdfe4; margin-top: 1rem;">
                <p style="color: #6c757d; font-size: 15px; margin: 0 0 1rem;">Belum ada pengumuman, materi, atau aktivitas di kelas ini.</p>
                <button type="button" class="primary-button" onclick="openPostModal()">Mulai Buat Postingan</button>
            </div>
        @endif

    </section>

    {{-- ==========================================
         MATERI
    =========================================== --}}
    <section id="materialTab" class="class-tab-content">

        {{-- HEADER --}}
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
            <div>
                <span class="section-label">PEMBELAJARAN</span>
                <h2 class="h4 fw-bold text-dark mt-1 mb-1">Materi Pembelajaran</h2>
                <p class="text-secondary small mb-0">Semua materi yang tersedia di kelas ini.</p>
            </div>
            <button type="button" class="primary-button btn btn-warning flex-shrink-0" onclick="openPostModal()"><i class="bi bi-plus-lg me-1"></i> Tambah Materi</button>
        </div>

        {{-- LIST MATERI --}}
        <div class="d-flex flex-column gap-3">
            @forelse ($class->materials as $mat)
                @php
                    $youtubeMedia = $mat->mediaItems?->first(fn($m) => $m->isYoutube());
                    $fileMedia    = $mat->mediaItems?->first(fn($m) => !empty($m->file_path));
                    $ext          = $fileMedia ? strtoupper(pathinfo($fileMedia->file_path, PATHINFO_EXTENSION) ?: 'FILE') : '';
                    $extColors    = ['PDF'=>['#fee2e2','#dc2626'],'PPTX'=>['#fff7ed','#ea580c'],'DOCX'=>['#eff6ff','#2563eb'],'MP3'=>['#f0fdf4','#16a34a'],'WAV'=>['#f0fdf4','#16a34a'],'JPG'=>['#fdf4ff','#9333ea'],'PNG'=>['#fdf4ff','#9333ea']];
                    $ec           = $extColors[$ext] ?? ['#f3f4f6','#4b5563'];
                @endphp

                <div style="border:1px solid #e5e7eb;border-radius:14px;background:#fff;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,0.04);">

                    {{-- BARIS HEADER KARTU --}}
                    <div onclick="toggleMaterialDetail('mat-detail-{{ $mat->id }}', this)"
                         style="display:flex;align-items:center;gap:14px;padding:16px 18px;cursor:pointer;user-select:none;">

                        {{-- IKON TIPE --}}
                        @if($youtubeMedia)
                            <div style="width:44px;height:44px;border-radius:12px;background:#fef2f2;color:#A62103;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;"><i class="bi bi-play-circle-fill"></i></div>
                        @elseif($fileMedia)
                            <div style="width:44px;height:44px;border-radius:12px;background:{{ $ec[0] }};color:{{ $ec[1] }};display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:800;flex-shrink:0;letter-spacing:0.3px;">{{ $ext }}</div>
                        @else
                            <div style="width:44px;height:44px;border-radius:12px;background:#FAF7F2;color:#591202;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;"><i class="bi bi-file-earmark-text"></i></div>
                        @endif

                        {{-- INFO --}}
                        <div style="flex:1;min-width:0;">
                            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:3px;">
                                <strong style="font-size:14px;color:#111827;">{{ $mat->title }}</strong>
                                @if($youtubeMedia)
                                    <span style="background:#fef2f2;color:#A62103;font-size:10px;font-weight:700;padding:2px 8px;border-radius:20px;"><i class="bi bi-play-fill"></i> YouTube</span>
                                @elseif($fileMedia)
                                    <span style="background:{{ $ec[0] }};color:{{ $ec[1] }};font-size:10px;font-weight:700;padding:2px 8px;border-radius:20px;">{{ $ext }}</span>
                                @endif
                            </div>
                            <span style="font-size:12px;color:#9ca3af;">
                                {{ $mat->category->name ?? 'Materi' }}
                                &nbsp;·&nbsp;
                                {{ \Carbon\Carbon::parse($mat->created_at)->translatedFormat('d M Y') }}
                            </span>
                        </div>

                        {{-- PANAH EXPAND --}}
                        <span class="material-arrow" style="color:#d1d5db;font-size:13px;transition:transform 0.25s;flex-shrink:0;">▼</span>
                    </div>

                    {{-- DETAIL (tersembunyi default) --}}
                    <div id="mat-detail-{{ $mat->id }}" style="display:none;border-top:1px solid #f3f4f6;padding:18px 18px 20px;background:#fafafa;">

                        @if(!empty($mat->description))
                            <p style="margin:0 0 14px;font-size:13.5px;color:#374151;line-height:1.65;">{{ $mat->description }}</p>
                        @endif

                        @if ($youtubeMedia && $youtubeMedia->getYoutubeEmbedUrl())
                            <div style="margin-bottom:4px;">
                                <div style="font-size:12px;font-weight:700;color:#A62103;margin-bottom:8px;display:flex;align-items:center;gap:6px;">
                                    <i class="bi bi-play-circle-fill"></i> Video Pembelajaran
                                </div>
                                <div class="teacher-material-video-frame">
                                    <iframe src="{{ $youtubeMedia->getYoutubeEmbedUrl() }}"
                                            title="Video materi: {{ $mat->title }}"
                                            allow="accelerometer;autoplay;clipboard-write;encrypted-media;gyroscope;picture-in-picture;web-share"
                                            allowfullscreen loading="lazy"></iframe>
                                </div>
                            </div>
                        @endif

                        @if ($fileMedia)
                            <div style="display:flex;align-items:center;gap:14px;background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:12px 16px;">
                                <div style="width:40px;height:40px;border-radius:8px;background:{{ $ec[0] }};color:{{ $ec[1] }};display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:800;flex-shrink:0;">{{ $ext }}</div>
                                <div style="flex:1;min-width:0;">
                                    <strong style="font-size:13px;color:#111827;display:block;margin-bottom:2px;">{{ $fileMedia->title ?? $mat->title }}</strong>
                                    <span style="font-size:11px;color:#9ca3af;display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ basename($fileMedia->file_path) }}</span>
                                </div>
                                <a href="{{ asset('storage/' . $fileMedia->file_path) }}" target="_blank"
                                   style="flex-shrink:0;background:#111827;color:#fff;text-decoration:none;font-size:12px;font-weight:600;padding:7px 16px;border-radius:8px;white-space:nowrap;">
                                    <i class="bi bi-download me-1"></i> Unduh
                                </a>
                            </div>
                        @endif

                        @if(!$youtubeMedia && !$fileMedia && empty($mat->description))
                            <p style="margin:0;font-size:13px;color:#9ca3af;text-align:center;padding:8px 0;">Tidak ada lampiran atau deskripsi tambahan.</p>
                        @endif

                        <div class="d-flex justify-content-end gap-2 mt-3 pt-2 border-top">
                            <button type="button"
                                onclick="openEditMaterialModal(this)"
                                data-action="{{ route('guru.kelas.materi.update', ['id' => $class->id, 'materiId' => $mat->id]) }}"
                                data-title="{{ $mat->title }}"
                                data-description="{{ $mat->description ?? '' }}"
                                data-category="{{ $mat->category->name ?? 'Grammatik' }}"
                                data-youtube="{{ $youtubeMedia?->url ?? '' }}"
                                class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil-square me-1"></i> Edit Materi
                            </button>
                        </div>
                    </div>

                </div>
            @empty
                <div style="padding:3rem;text-align:center;background:#fff;border-radius:14px;border:1px dashed #e5e7eb;">
                    <div style="font-size:32px;margin-bottom:12px;"><i class="bi bi-journal-text icon-theme-muted"></i></div>
                    <p style="margin:0 0 14px;color:#6b7280;font-size:14px;">Belum ada materi pembelajaran di kelas ini.</p>
                    <button type="button" class="primary-button" onclick="openPostModal()">+ Tambah Materi Pertama</button>
                </div>
            @endforelse
        </div>
    </section>


    {{-- ==========================================
         ANGGOTA
    =========================================== --}}
    <section id="memberTab" class="class-tab-content">
        <div class="member-header d-flex flex-column flex-sm-row align-items-sm-end justify-content-between gap-2 mb-3">
            <div>
                <span class="section-label">KELAS</span>
                <h2>Anggota Kelas</h2>
                <p>{{ $class->students->count() }} peserta didik terdaftar</p>
            </div>
        </div>

        {{-- PENGAJAR --}}
        <div class="member-card card border-0 shadow-sm mb-3">
            <div class="member-section-title">Pengajar</div>
            @forelse ($class->teachers as $teacher)
                @php
                    $tName = $teacher->teacherProfile->full_name ?? $teacher->username;
                    $tInit = collect(explode(' ', $tName))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                @endphp
                <div class="member-item">
                    <div class="member-avatar">{{ $tInit ?: 'GR' }}</div>
                    <div>
                        <strong>{{ $tName }}</strong>
                        <span>Pengajar Bahasa Jerman</span>
                    </div>
                </div>
            @empty
                <div style="padding: 1rem 1.5rem; color: #6b7280;">Belum ada pengajar.</div>
            @endforelse
        </div>

        {{-- MURID GRID + MODAL --}}
        <div class="member-card card border-0 shadow-sm">
            <div class="member-section-title">Peserta Didik ({{ $class->students->count() }})</div>
            <div class="row g-3 p-3">
                @forelse ($class->students as $student)
                    @php
                        $profile     = $student->studentProfile;
                        $sName       = $profile?->full_name ?? $student->username;
                        $sInit       = collect(explode(' ', $sName))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                        $sPhone      = $profile?->phone ?? '';
                        $sBio        = $profile?->bio ?? '';
                        $sPhoto      = $profile?->photo ? asset('storage/'.$profile->photo) : '';
                        $sCefrId     = $profile?->cefr_level_id ?? 1;
                        $sCefrCode   = $profile?->cefrLevel?->code ?? 'A1';
                        $sJoined     = isset($memberMap[$student->id])
                                        ? \Carbon\Carbon::parse($memberMap[$student->id])->format('d M Y')
                                        : \Carbon\Carbon::parse($student->created_at)->format('d M Y');
                    @endphp
                    <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                    <button type="button"
                        onclick="openStudentModal(
                            {{ $student->id }},
                            '{{ addslashes($sName) }}',
                            '{{ addslashes($student->username) }}',
                            '{{ addslashes($student->email) }}',
                            '{{ addslashes($sPhone) }}',
                            '{{ addslashes($sBio) }}',
                            '{{ addslashes($sPhoto) }}',
                            '{{ $sJoined }}',
                            {{ $sCefrId }},
                            '{{ $sCefrCode }}'
                        )"
                        class="student-member-card card h-100 w-100 border text-center p-3"
                    >
                        @if ($sPhoto)
                            <img src="{{ $sPhoto }}" alt="Foto profil {{ $sName }}"
                                 class="member-avatar mx-auto mb-2"
                                 style="width:48px;height:48px;object-fit:cover;font-size:16px;">
                        @else
                            <span class="member-avatar mx-auto mb-2" style="width:48px;height:48px;font-size:16px;">{{ $sInit ?: 'MD' }}</span>
                        @endif
                        <strong class="small text-dark text-break">{{ $sName }}</strong>
                        <span class="small text-secondary">{{ $student->username }}</span>
                        <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis align-self-center mt-2">CEFR {{ $sCefrCode }}</span>
                        <span class="small text-secondary mt-1">Bergabung {{ $sJoined }}</span>
                    </button>
                    </div>
                @empty
                    <div class="col-12 py-4 text-center text-secondary">Belum ada peserta didik di kelas ini.</div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- STUDENT PROFILE MODAL --}}
    <div class="modal-overlay" id="studentProfileModal" onclick="closeModalOnOverlay(event, 'studentProfileModal')" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);z-index:9999;align-items:center;justify-content:center;">
        <div class="modal-card" style="max-width:440px;width:90%;padding:28px;border-radius:16px;background:#fff;position:relative;box-shadow:0 10px 30px rgba(0,0,0,0.18);">
            <button type="button" onclick="closeStudentModal()" style="position:absolute;top:14px;right:16px;background:transparent;border:none;font-size:22px;cursor:pointer;color:#6b7280;line-height:1;">×</button>
            <div style="text-align:center;margin-bottom:20px;">
                <div id="spAvatar" style="width:72px;height:72px;border-radius:50%;background:#f2bd1d;color:#1a1617;font-size:26px;font-weight:700;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;"></div>
                <img id="spPhoto" src="" alt="Foto profil" style="display:none;width:72px;height:72px;border-radius:50%;object-fit:cover;margin:0 auto 12px;">
                <h3 id="spName" style="margin:0;font-size:18px;font-weight:700;color:#111827;"></h3>
                <span id="spUsername" style="font-size:13px;color:#6b7280;display:block;"></span>
                <span id="spCefrBadge" style="display:inline-block;margin-top:6px;padding:3px 10px;border-radius:999px;background:#fef3c7;color:#92400e;font-size:11px;font-weight:700;">CEFR A1</span>
            </div>
            <div style="display:flex;flex-direction:column;gap:11px;font-size:13.5px;">
                <div style="display:flex;gap:10px;align-items:flex-start;">
                    <span style="color:#9ca3af;min-width:80px;padding-top:1px;">Email</span>
                    <strong id="spEmail" style="color:#111827;word-break:break-all;"></strong>
                </div>
                <div style="display:flex;gap:10px;align-items:flex-start;">
                    <span style="color:#9ca3af;min-width:80px;padding-top:1px;">Telepon</span>
                    <strong id="spPhone" style="color:#111827;"></strong>
                </div>
                <div style="display:flex;gap:10px;align-items:flex-start;">
                    <span style="color:#9ca3af;min-width:80px;padding-top:1px;">Bio</span>
                    <span id="spBio" style="color:#374151;line-height:1.5;"></span>
                </div>
                <div style="display:flex;gap:10px;align-items:flex-start;">
                    <span style="color:#9ca3af;min-width:80px;padding-top:1px;">Bergabung</span>
                    <strong id="spJoined" style="color:#111827;"></strong>
                </div>
            </div>
        </div>
    </div>

    {{-- ==========================================
         POST MODAL
    =========================================== --}}
    <div class="modal-overlay" id="postModal" onclick="closeModalOnOverlay(event, 'postModal')">

        <div class="modal-card post-type-modal">

            <button type="button" class="modal-close" onclick="closePostModal()">
                ×
            </button>


            <div class="modal-header">

                <div class="modal-icon">
                    +
                </div>

                <div>

                    <h2>
                        Bagikan kepada kelas
                    </h2>

                    <p>
                        Pilih jenis konten yang ingin dibuat.
                    </p>

                </div>

            </div>


            <div class="post-type-options">

                {{-- PENGUMUMAN --}}
                <button type="button" class="post-type-option" onclick="openAnnouncementModal()">

                    <span class="post-option-icon announcement-option">
                        <i class="bi bi-megaphone"></i>
                    </span>

                    <span>
                        <strong>
                            Pengumuman
                        </strong>

                        <small>
                            Berikan informasi kepada kelas
                        </small>
                    </span>

                    <b>
                        <i class="bi bi-arrow-right"></i>
                    </b>

                </button>


                {{-- MATERI --}}
                <button type="button" class="post-type-option" onclick="openMaterialModal()">

                    <span class="post-option-icon material-option">
                        <i class="bi bi-file-earmark-text"></i>
                    </span>

                    <span>
                        <strong>
                            Materi
                        </strong>

                        <small>
                            Upload bahan pembelajaran
                        </small>
                    </span>

                    <b>
                        <i class="bi bi-arrow-right"></i>
                    </b>

                </button>


                {{-- LATIHAN --}}
                {{-- LATIHAN --}}
                <a href="{{ route('guru.kelas.latihan.buat', $class['id']) }}" class="post-type-option" style="text-decoration: none; color: inherit;">

                    <span class="post-option-icon exercise-option">
                        <i class="bi bi-pencil-square"></i>
                    </span>

                    <span>
                        <strong>
                            Latihan
                        </strong>

                        <small>
                            Pilih soal dari Bank Soal & atur bobot nilai
                        </small>
                    </span>

                    <b>
                        <i class="bi bi-arrow-right"></i>
                    </b>
                </a>

                {{-- TUGAS --}}
                <button type="button" class="post-type-option" onclick="openAssignmentModal()">

                    <span class="post-option-icon" style="background:#fef2f2;color:#A62103;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;width:44px;height:44px;">
                        <i class="bi bi-clipboard-check"></i>
                    </span>

                    <span>
                        <strong>
                            Tugas (Upload Berkas)
                        </strong>

                        <small>
                            Tugas dengan pengumpulan file (PDF, Dokumen, Audio, Gambar)
                        </small>
                    </span>

                    <b>
                        <i class="bi bi-arrow-right"></i>
                    </b>
                </button>

            </div>

        </div>

    </div>

    {{-- ASSIGNMENT MODAL (BUAT TUGAS BARU) --}}
    <div class="modal-overlay" id="assignmentModal" onclick="closeModalOnOverlay(event, 'assignmentModal')">
        <div class="modal-card assignment-modal" style="max-width: 620px; width: 90%; background: #fff; border-radius: 16px; padding: 28px; box-shadow: 0 10px 25px rgba(0,0,0,0.15);">
            <button type="button" class="modal-close" onclick="closeAssignmentModal()" style="background:transparent;border:none;font-size:22px;cursor:pointer;float:right;line-height:1;">×</button>
            
            <div class="modal-header" style="display:flex;align-items:center;gap:14px;margin-bottom:20px;">
                <div class="modal-icon" style="width:48px;height:48px;background:#fef2f2;color:#A62103;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;">
                    <i class="bi bi-clipboard-check"></i>
                </div>
                <div>
                    <h3 style="margin:0;font-size:18px;font-weight:700;color:#111827;">Buat Tugas Baru</h3>
                    <p style="margin:4px 0 0;font-size:13.5px;color:#6b7280;">Tentukan instruksi pengerjaan dan format berkas yang harus diunggah murid.</p>
                </div>
            </div>

            <form action="{{ route('guru.kelas.tugas.simpan', $class['id']) }}" method="POST">
                @csrf
                <div class="modal-body" style="display:flex;flex-direction:column;gap:16px;">
                    <div>
                        <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;color:#374151;">Judul Tugas <span style="color:#ef4444;">*</span></label>
                        <input class="form-control" type="text" name="title" required placeholder="Contoh: Tugas Menulis Paragraf Perkenalan Diri" style="width:100%;box-sizing:border-box;">
                    </div>

                    <div>
                        <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;color:#374151;">Instruksi & Petunjuk Pengerjaan <span style="color:#ef4444;">*</span></label>
                        <textarea class="form-control" name="description" required rows="4" placeholder="Tuliskan petunjuk pengerjaan tugas secara rinci untuk murid..." style="width:100%;box-sizing:border-box;"></textarea>
                    </div>

                    <div class="assignment-fields-row">
                        <div>
                            <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;color:#374151;">Tenggat Waktu (Deadline) <span style="color:#ef4444;">*</span></label>
                            <input class="form-control" type="datetime-local" id="assignmentDeadline" name="deadline" required style="width:100%;box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;color:#374151;">Nilai Maksimal (Bobot)</label>
                            <input class="form-control" type="number" name="total_points" value="100" min="10" max="1000" style="width:100%;box-sizing:border-box;">
                        </div>
                    </div>

                    <div>
                        <label style="display:block;font-size:13px;font-weight:600;margin-bottom:8px;color:#374151;">Format File yang Diperbolehkan</label>
                        <div style="display:flex;flex-wrap:wrap;gap:14px;font-size:13px;color:#4b5563;">
                            <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                                <input type="checkbox" name="allowed_types[]" value="PDF" checked> Dokumen PDF (.pdf)
                            </label>
                            <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                                <input type="checkbox" name="allowed_types[]" value="DOCX" checked> Dokumen Word (.docx)
                            </label>
                            <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                                <input type="checkbox" name="allowed_types[]" value="MP3"> Audio Suara (.mp3, .wav)
                            </label>
                            <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                                <input type="checkbox" name="allowed_types[]" value="JPG/PNG"> Gambar/Foto (.jpg, .png)
                            </label>
                        </div>
                    </div>

                    <div>
                        <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;color:#374151;">Batas Ukuran Maksimal Berkas</label>
                        <select class="form-select" name="max_file_size" style="width:100%;box-sizing:border-box;">
                            <option value="5 MB">5 MB</option>
                            <option value="10 MB" selected>10 MB</option>
                            <option value="25 MB">25 MB (Cocok untuk berkas Audio Suara)</option>
                            <option value="50 MB">50 MB</option>
                        </select>
                    </div>
                </div>

                <div class="modal-actions" style="display:flex;align-items:center;justify-content:flex-end;gap:12px;margin-top:24px;padding-top:16px;border-top:1px solid #f3f4f6;">
                    <button type="button" class="secondary-button btn btn-outline-secondary" onclick="closeAssignmentModal()" style="border:1px solid #d1d5db;background:#fff;color:#374151;border-radius:8px;padding:10px 18px;font-size:14px;font-weight:600;cursor:pointer;line-height:1.4;display:inline-flex;align-items:center;justify-content:center;box-sizing:border-box;">Batal</button>
                    <button type="submit" class="primary-button btn btn-dark" style="background:#252a34;color:#fff;border:1px solid #252a34;border-radius:8px;padding:10px 22px;font-size:14px;font-weight:600;cursor:pointer;line-height:1.4;display:inline-flex;align-items:center;justify-content:center;box-sizing:border-box;">Terbitkan Tugas</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ANNOUNCEMENT MODAL --}}
        <div class="modal-overlay" id="announcementModal" onclick="closeModalOnOverlay(event, 'announcementModal')">
        <div class="modal-card announcement-modal">
            <button type="button" class="modal-close" onclick="closeAnnouncementModal()">×</button>
            <div class="modal-header">
                <div class="modal-icon"><i class="bi bi-megaphone icon-theme-gold"></i></div>
                <div>
                    <h2>Buat Pengumuman</h2>
                    <p>Bagikan informasi kepada seluruh murid di kelas.</p>
                </div>
            </div>
            <form action="{{ route('guru.kelas.pengumuman.simpan', $class->id) }}" method="POST">
                @csrf
                <div class="announcement-form">
                    <div class="form-group">
                        <label for="announcementTitle">Judul Pengumuman</label>
                        <input type="text" id="announcementTitle" name="title" required placeholder="Masukkan judul pengumuman...">
                    </div>
                    <div class="form-group">
                        <label for="announcementContent">Isi Pengumuman</label>
                        <textarea id="announcementContent" name="content" required rows="7" placeholder="Tulis pengumuman untuk kelas..."></textarea>
                    </div>
                </div>
                <div class="modal-actions announcement-modal-footer">
                    <button type="button" class="secondary-button" onclick="closeAnnouncementModal()">Batal</button>
                    <button type="submit" class="primary-button">Posting Pengumuman</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MATERIAL MODAL --}}
    <div class="modal-overlay" id="materialModal" onclick="closeModalOnOverlay(event, 'materialModal')">
        <div class="modal-card material-modal">
            <button type="button" class="modal-close" onclick="closeMaterialModal()">
                &times;
            </button>

            <div class="modal-header">
                <div class="modal-icon">
                    <i class="bi bi-file-earmark-text icon-theme-brown"></i>
                </div>
                <div>
                    <h2>Tambah Materi</h2>
                    <p>Bagikan bahan pembelajaran kepada kelas.</p>
                </div>
            </div>

            <form action="{{ route('guru.kelas.materi.simpan', $class->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="materialTitle">Judul Materi</label>
                    <input type="text" id="materialTitle" name="title" placeholder="Contoh: Grundlagen der Grammatik" required>
                </div>

                <div class="form-group">
                    <label for="materialDescription">Deskripsi</label>
                    <textarea id="materialDescription" name="description" rows="3" placeholder="Jelaskan isi atau tujuan materi..."></textarea>
                </div>

                <div class="form-group">
                    <label for="materialCategory">Kategori Materi</label>
                    <select id="materialCategory" name="category" required>
                        <option value="">Pilih kategori</option>
                        <option value="Grammatik">Grammatik</option>
                        <option value="Wortschatz">Wortschatz</option>
                        <option value="Lesen">Lesen</option>
                        <option value="Hören">Hören</option>
                        <option value="Sprechen">Sprechen</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="materialFile">File Materi (opsional)</label>
                    <div class="file-upload-box" id="materialUploadBox" style="transition: all 0.2s ease;">
                        <input type="file" id="materialFile" name="media_file" accept=".pdf,.doc,.docx,.ppt,.pptx">
                        <div class="file-upload-content">
                            <span class="file-upload-icon" id="materialUploadIcon"><i class="bi bi-cloud-arrow-up"></i></span>
                            <strong id="materialUploadTitle">Pilih file materi</strong>
                            <small id="materialUploadSub">PDF, DOC, DOCX, PPT, atau PPTX</small>
                        </div>
                    </div>
                    <div id="materialFileActions" style="display:none;margin-top:8px;justify-content:space-between;align-items:center;font-size:12px;">
                        <span style="color:#065f46;font-weight:700;"><i class="bi bi-check-lg me-1"></i> Berkas siap diupload</span>
                        <button type="button" onclick="clearMaterialFile()" style="background:transparent;border:none;color:#A62103;font-weight:600;cursor:pointer;padding:0;"><i class="bi bi-x-lg me-1"></i> Batalkan file</button>
                    </div>
                </div>

                <div class="form-group" style="margin-top: 14px;">
                    <label for="materialYoutubeUrl" style="display:flex;align-items:center;gap:6px;">
                        <i class="bi bi-play-circle-fill icon-theme-red"></i> Link Video YouTube (opsional)
                    </label>
                    <div style="position: relative; display: flex; align-items: center;">
                        <input type="url" id="materialYoutubeUrl" name="media_url" placeholder="Contoh: https://www.youtube.com/watch?v=... atau https://youtu.be/..." style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1.5px solid #e5e7eb; border-radius: 8px; font-size: 13.5px; outline: none;">
                    </div>
                    <small style="display: block; margin-top: 5px; font-size: 12px; color: #6b7280;">Video YouTube dapat diputar langsung di dalam materi oleh guru dan murid.</small>
                </div>

                <div class="modal-actions">
                    <button type="button" class="secondary-button" onclick="closeMaterialModal()">
                        Batal
                    </button>
                    <button type="submit" id="btnSubmitMaterial" class="primary-button">
                        Upload Materi
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- EDIT MATERIAL MODAL --}}
    <div class="modal-overlay" id="editMaterialModal" onclick="closeModalOnOverlay(event, 'editMaterialModal')">
        <div class="modal-card material-modal">
            <button type="button" class="modal-close" onclick="closeEditMaterialModal()">×</button>
            <div class="modal-header">
                <div class="modal-icon"><i class="bi bi-pencil-square icon-theme-blue"></i></div>
                <div>
                    <h2>Edit Materi</h2>
                    <p>Perbarui judul, deskripsi, kategori, atau lampiran materi.</p>
                </div>
            </div>

            <form id="editMaterialForm" action="" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="editMaterialTitle">Judul Materi</label>
                    <input type="text" id="editMaterialTitle" name="title" required>
                </div>

                <div class="form-group">
                    <label for="editMaterialDescription">Deskripsi</label>
                    <textarea id="editMaterialDescription" name="description" rows="3"></textarea>
                </div>

                <div class="form-group">
                    <label for="editMaterialCategory">Kategori Materi</label>
                    <select id="editMaterialCategory" name="category" required>
                        <option value="Grammatik">Grammatik</option>
                        <option value="Wortschatz">Wortschatz</option>
                        <option value="Lesen">Lesen</option>
                        <option value="Hören">Hören</option>
                        <option value="Sprechen">Sprechen</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="editMaterialFile">Ganti File Materi (opsional)</label>
                    <input type="file" id="editMaterialFile" name="media_file" accept=".pdf,.doc,.docx,.ppt,.pptx" class="form-control">
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengganti file yang sudah ada.</small>
                </div>

                <div class="form-group" style="margin-top: 14px;">
                    <label for="editMaterialYoutubeUrl" style="display:flex;align-items:center;gap:6px;">
                        <i class="bi bi-play-circle-fill icon-theme-red"></i> Link Video YouTube (opsional)
                    </label>
                    <input type="url" id="editMaterialYoutubeUrl" name="media_url" placeholder="https://www.youtube.com/watch?v=..." class="form-control">
                </div>

                <div class="modal-actions">
                    <button type="button" class="secondary-button" onclick="closeEditMaterialModal()">Batal</button>
                    <button type="submit" class="primary-button">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- EXERCISE MODAL --}}
    <div class="modal-overlay" id="exerciseModal" onclick="closeModalOnOverlay(event, 'exerciseModal')">

        <div class="modal-card exercise-modal">

            <button type="button" class="modal-close" onclick="closeExerciseModal()">
                ×
            </button>

            <div class="modal-header">

                <div class="modal-icon">
                    <i class="bi bi-pencil-square icon-theme-red"></i>
                </div>

                <div>
                    <h2>
                        Buat Latihan
                    </h2>

                    <p>
                        Buat latihan untuk peserta didik.
                    </p>
                </div>

            </div>


            <div class="form-group">

                <label for="exerciseTitle">
                    Judul Latihan
                </label>

                <input type="text" id="exerciseTitle" placeholder="Contoh: Übungen: Begrüßung">

            </div>


            <div class="form-group">

                <label for="exerciseDescription">
                    Instruksi
                </label>

                <textarea id="exerciseDescription" rows="4" placeholder="Tuliskan instruksi atau penjelasan latihan..."></textarea>

            </div>


            <div class="exercise-form-row">

                <div class="form-group">

                    <label for="exerciseType">
                        Jenis
                    </label>

                    <select id="exerciseType">

                        <option value="">
                            Pilih jenis
                        </option>

                        <option value="Exercise">
                            Exercise
                        </option>

                        <option value="Quiz">
                            Quiz
                        </option>

                        <option value="Assessment">
                            Assessment
                        </option>

                    </select>

                </div>


                <div class="form-group">

                    <label for="exerciseDuration">
                        Durasi (dalam menit)
                    </label>

                    <div style="display:flex;align-items:center;gap:8px;">
                        <input type="number" id="exerciseDuration" min="1" max="300" step="1" value="30" placeholder="30" style="flex:1;">
                        <span style="font-size:13px;font-weight:600;color:#6b7280;white-space:nowrap;">menit</span>
                    </div>

                </div>

            </div>


            <div class="form-group">

                <label for="exerciseAttempts">
                    Kesempatan Mengerjakan
                </label>

                <select id="exerciseAttempts">

                    <option value="">
                        Pilih kesempatan
                    </option>

                    <option value="Tidak terbatas">
                        Tidak terbatas
                    </option>

                    <option value="1 kali">
                        1 kali
                    </option>

                    <option value="2 kali">
                        2 kali
                    </option>

                    <option value="3 kali">
                        3 kali
                    </option>

                </select>

            </div>


            <div class="modal-actions">

                <button type="button" class="secondary-button" onclick="closeExerciseModal()">
                    Batal
                </button>

                <button type="button" class="primary-button" onclick="submitExercise()">
                    Buat Latihan
                </button>

            </div>

        </div>

    </div>

    {{-- PENGATURAN LATIHAN MODAL (GURU) --}}
    <div class="modal-overlay" id="latihanSettingsModal" onclick="closeModalOnOverlay(event, 'latihanSettingsModal')">
        <div class="modal-card" style="max-width: 480px; width: 92%; padding: 28px; border-radius: 14px; background: #fff;">
            <button type="button" class="modal-close" onclick="closeLatihanSettingsModal()" style="font-size: 24px; cursor: pointer; border: none; background: transparent; color: #9ca3af;">×</button>
            <div class="modal-header" style="display: flex; gap: 14px; align-items: flex-start; margin-bottom: 20px;">
                <div class="modal-icon" style="display: grid; place-items: center; width: 44px; height: 44px; border-radius: 10px; background: #fef3c7; color: #b45309; font-size: 22px; flex-shrink: 0;">⚙️</div>
                <div>
                    <h2 id="settingsModalTitle" style="font-size: 17px; font-weight: 700; color: #111827; margin: 0 0 4px;">Pengaturan Latihan</h2>
                    <p style="font-size: 12.5px; color: #6b7280; margin: 0; line-height: 1.4;">Atur batas kesempatan dan tampilkan atau sembunyikan kunci jawaban bagi murid.</p>
                </div>
            </div>

            <form id="latihanSettingsForm" method="POST" action="">
                @csrf
                <div class="form-group" style="margin-bottom: 18px;">
                    <label for="modalMaxAttempts" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 7px; color: #374151;">
                        Kesempatan Mengerjakan
                    </label>
                    <select name="max_attempts" id="modalMaxAttempts" style="width: 100%; padding: 10px 12px; border: 1.5px solid #d1d5db; border-radius: 8px; font-size: 13.5px; background: #fff; outline: none;">
                        <option value="0">Tidak terbatas (bisa diulang kapan saja)</option>
                        <option value="1">1 kali kesempatan</option>
                        <option value="2">2 kali kesempatan</option>
                        <option value="3">3 kali kesempatan</option>
                        <option value="5">5 kali kesempatan</option>
                        <option value="10">10 kali kesempatan</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 24px;">
                    <label for="modalShowCorrect" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 7px; color: #374151;">
                        Tampilkan Jawaban Benar
                    </label>
                    <select name="show_correct_answers" id="modalShowCorrect" style="width: 100%; padding: 10px 12px; border: 1.5px solid #d1d5db; border-radius: 8px; font-size: 13.5px; background: #fff; outline: none;">
                        <option value="1">Ya, tampilkan jawaban benar saat murid review</option>
                        <option value="0">Tidak, murid hanya bisa review tanpa melihat jawaban benar</option>
                    </select>
                </div>

                <div class="modal-actions" style="display: flex; align-items: center; justify-content: flex-end; gap: 12px; margin-top: 24px; padding-top: 16px; border-top: 1px solid #f3f4f6;">
                    <button type="button" class="secondary-button" onclick="closeLatihanSettingsModal()" style="padding: 10px 18px; border-radius: 8px; border: 1px solid #d1d5db; background: #f3f4f6; color: #374151; font-size: 14px; font-weight: 600; cursor: pointer; line-height: 1.4; display: inline-flex; align-items: center; justify-content: center; box-sizing: border-box;">
                        Batal
                    </button>
                    <button type="submit" class="primary-button" style="padding: 10px 20px; border-radius: 8px; background: #f2bd1d; color: #1a1617; border: 1px solid #f2bd1d; font-size: 14px; font-weight: 700; cursor: pointer; line-height: 1.4; display: inline-flex; align-items: center; justify-content: center; box-sizing: border-box;">
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection


@push('scripts')
    <script>
        function openLatihanSettingsModal(assessmentId, title, maxAttempts, showCorrect) {
            document.getElementById('settingsModalTitle').textContent = 'Pengaturan: ' + title;
            document.getElementById('modalMaxAttempts').value = maxAttempts || 0;
            document.getElementById('modalShowCorrect').value = showCorrect ? 1 : 0;
            document.getElementById('latihanSettingsForm').action = '/guru/kelas/{{ $class->id }}/latihan/' + assessmentId + '/pengaturan';
            document.getElementById('latihanSettingsModal').classList.add('show');
            document.body.classList.add('modal-open');
        }

        function closeLatihanSettingsModal() {
            document.getElementById('latihanSettingsModal').classList.remove('show');
            document.body.classList.remove('modal-open');
        }

        function openExerciseModal() {

            closePostModal();

            document
                .getElementById('exerciseModal')
                .classList.add('show');

            document.body.classList.add('modal-open');
        }


        function closeExerciseModal() {

            document
                .getElementById('exerciseModal')
                .classList.remove('show');

            document.body.classList.remove('modal-open');
        }


        function submitExercise() {

            const title = document
                .getElementById('exerciseTitle')
                .value
                .trim();

            const description = document
                .getElementById('exerciseDescription')
                .value
                .trim();

            const type = document
                .getElementById('exerciseType')
                .value;

            const duration = document
                .getElementById('exerciseDuration')
                .value;

            const attempts = document
                .getElementById('exerciseAttempts')
                .value;


            if (!title) {
                alert('Judul latihan harus diisi.');
                document.getElementById('exerciseTitle').focus();
                return;
            }


            if (!description) {
                alert('Instruksi latihan harus diisi.');
                document.getElementById('exerciseDescription').focus();
                return;
            }


            if (!type) {
                alert('Jenis latihan harus dipilih.');
                document.getElementById('exerciseType').focus();
                return;
            }


            if (!attempts) {
                alert('Kesempatan mengerjakan harus dipilih.');
                document.getElementById('exerciseAttempts').focus();
                return;
            }


            const dynamicPosts =
                document.getElementById('dynamicPosts');

            const post =
                document.createElement('article');

            post.className = 'post-card';


            const attemptText =
                type === 'Exercise' ?
                'Tidak terbatas' :
                '1 kali';


            post.innerHTML = `
        <div class="post-header">

            <div class="post-author">

                <div class="post-avatar">
                    DY
                </div>

                <div>
                    <strong>
                        Daniel Yang
                    </strong>

                    <span>
                        Teacher · Baru saja
                    </span>
                </div>

            </div>

            <button type="button" class="post-menu">
                ⋮
            </button>

        </div>


        <div class="post-content">

            <div class="post-type exercise-type">
                ✏️ ${escapeHtml(type)}
            </div>


            <h3>
                ${escapeHtml(title)}
            </h3>


            <p>
                ${escapeHtml(description)}
            </p>


            <div class="exercise-info">

                <div>
                    <span>
                        Soal
                    </span>

                    <strong>
                        Belum ditambahkan
                    </strong>
                </div>


                <div>
                    <span>
                        Durasi
                    </span>

                    <strong>
                        ${escapeHtml(duration)} menit
                    </strong>
                </div>


                <div>
                    <span>
                        Percobaan
                    </span>

                    <strong>
                        ${escapeHtml(attemptText)}
                    </strong>
                </div>

            </div>


            <div class="exercise-footer">

                <span>
                    ${escapeHtml(type)}
                </span>

                <button type="button"
                        class="view-exercise-button">
                    Lihat Latihan →
                </button>

            </div>

        </div>
    `;


            dynamicPosts.prepend(post);

            closeExerciseModal();


            document.getElementById('exerciseTitle').value = '';

            document.getElementById('exerciseDescription').value = '';

            document.getElementById('exerciseType').value = '';

            document.getElementById('exerciseDuration').value = '30';

            document.getElementById('exerciseAttempts').value = '';
        }

        // ===== STUDENT PROFILE MODAL =====
        function openStudentModal(studentId, name, username, email, phone, bio, photo, joinedAt, cefrLevelId, cefrCode) {
            const init = name.split(' ').map(w => (w[0] || '').toUpperCase()).slice(0, 2).join('');
            document.getElementById('spAvatar').textContent  = init || 'MD';
            document.getElementById('spName').textContent    = name;
            document.getElementById('spUsername').textContent = '@' + username;
            document.getElementById('spEmail').textContent   = email || '-';
            document.getElementById('spPhone').textContent   = phone || '-';
            document.getElementById('spBio').textContent     = bio || 'Belum ada bio.';
            document.getElementById('spJoined').textContent  = joinedAt;
            document.getElementById('spCefrBadge').textContent = 'CEFR ' + (cefrCode || 'A1');

            const photoEl  = document.getElementById('spPhoto');
            const avatarEl = document.getElementById('spAvatar');
            if (photo) {
                photoEl.src = photo;
                photoEl.style.display  = 'block';
                avatarEl.style.display = 'none';
            } else {
                photoEl.style.display  = 'none';
                avatarEl.style.display = 'flex';
            }

            const modal = document.getElementById('studentProfileModal');
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeStudentModal() {
            document.getElementById('studentProfileModal').style.display = 'none';
            document.body.style.overflow = '';
        }

        function switchTab(event, tabId, tabEl) {
            if (event) event.preventDefault();

            const clickedTab = tabEl || (event && event.target ? event.target.closest('.class-tab') : null);

            document
                .querySelectorAll('.class-tab')
                .forEach(function(tab) {
                    tab.classList.remove('active');
                });

            document
                .querySelectorAll('.class-tab-content')
                .forEach(function(content) {
                    content.classList.remove('active');
                });

            if (clickedTab) {
                clickedTab.classList.add('active');
            }

            const targetContent = document.getElementById(tabId);
            if (targetContent) {
                targetContent.classList.add('active');
            }
        }


        function openPostModal() {

            document
                .getElementById('postModal')
                .classList.add('show');

            document.body.classList.add('modal-open');

        }

        function openEditMaterialModal(btn) {
            document.getElementById('editMaterialForm').action = btn.dataset.action || '';
            document.getElementById('editMaterialTitle').value = btn.dataset.title || '';
            document.getElementById('editMaterialDescription').value = btn.dataset.description || '';
            document.getElementById('editMaterialCategory').value = btn.dataset.category || 'Grammatik';
            document.getElementById('editMaterialYoutubeUrl').value = btn.dataset.youtube || '';
            document.getElementById('editMaterialFile').value = '';
            document.getElementById('editMaterialModal').classList.add('show');
            document.body.classList.add('modal-open');
        }

        function closeEditMaterialModal() {
            document.getElementById('editMaterialModal').classList.remove('show');
            document.body.classList.remove('modal-open');
        }


        function closePostModal() {

            document
                .getElementById('postModal')
                .classList.remove('show');

            document.body.classList.remove('modal-open');

        }

        function openAnnouncementModal() {
            closePostModal();

            document
                .getElementById('announcementModal')
                .classList.add('show');

            document.body.classList.add('modal-open');
        }


        function closeAnnouncementModal() {
            document
                .getElementById('announcementModal')
                .classList.remove('show');

            document.body.classList.remove('modal-open');
        }

        function openAssignmentModal() {
            closePostModal();

            const deadlineInput = document.getElementById('assignmentDeadline');
            if (deadlineInput) {
                const earliest = new Date();
                earliest.setMinutes(earliest.getMinutes() + 1);
                earliest.setSeconds(0, 0);
                const pad = value => String(value).padStart(2, '0');
                deadlineInput.min = `${earliest.getFullYear()}-${pad(earliest.getMonth() + 1)}-${pad(earliest.getDate())}T${pad(earliest.getHours())}:${pad(earliest.getMinutes())}`;
            }

            document
                .getElementById('assignmentModal')
                .classList.add('show');

            document.body.classList.add('modal-open');
        }

        function closeAssignmentModal() {
            document
                .getElementById('assignmentModal')
                .classList.remove('show');

            document.body.classList.remove('modal-open');
        }


        function submitAnnouncement() {

            const title = document
                .getElementById('announcementTitle')
                .value
                .trim();

            const content = document
                .getElementById('announcementContent')
                .value
                .trim();

            if (!title) {
                alert('Judul pengumuman harus diisi.');
                document.getElementById('announcementTitle').focus();
                return;
            }

            if (!content) {
                alert('Isi pengumuman harus diisi.');
                document.getElementById('announcementContent').focus();
                return;
            }

            const dynamicPosts = document.getElementById('dynamicPosts');

            const post = document.createElement('article');

            post.className = 'post-card announcement-post';

            post.innerHTML = `
                    <div class="post-header">

                        <div class="post-author">

                            <div class="post-avatar">
                                DY
                            </div>

                            <div>
                                <strong>
                                    Daniel Yang
                                </strong>

                                <span>
                                    Teacher · Baru saja
                                </span>
                            </div>

                        </div>

                        <button type="button" class="post-menu">
                            ⋮
                        </button>

                    </div>

                    <div class="post-content">

                        <div class="post-type announcement-type">
                            📢 Pengumuman
                        </div>

                        <h3>
                            ${escapeHtml(title)}
                        </h3>

                        <p>
                            ${escapeHtml(content).replace(/\n/g, '<br>')}
                        </p>

                    </div>
                `;

            dynamicPosts.prepend(post);

            closeAnnouncementModal();

            document.getElementById('announcementTitle').value = '';
            document.getElementById('announcementContent').value = '';
        }


        function closeModalOnOverlay(event, modalId) {

            if (event.target.id === modalId) {

                document
                    .getElementById(modalId)
                    .classList.remove('show');

                document.body.classList.remove('modal-open');

            }

        }

        function escapeHtml(text) {

            const div = document.createElement('div');

            div.textContent = text;

            return div.innerHTML;
        }

        function openMaterialModal() {

            closePostModal();

            document
                .getElementById('materialModal')
                .classList.add('show');

            document.body.classList.add('modal-open');
        }


        function closeMaterialModal() {

            document
                .getElementById('materialModal')
                .classList.remove('show');

            document.body.classList.remove('modal-open');
        }

        function updateMaterialFilePreview(file) {
            const box = document.getElementById('materialUploadBox');
            const icon = document.getElementById('materialUploadIcon');
            const title = document.getElementById('materialUploadTitle');
            const sub = document.getElementById('materialUploadSub');
            const actions = document.getElementById('materialFileActions');
            if (!box || !icon || !title || !sub) return;

            if (file) {
                const sizeText = file.size >= 1024 * 1024
                    ? (file.size / (1024 * 1024)).toFixed(2) + ' MB'
                    : Math.max(1, Math.round(file.size / 1024)) + ' KB';

                box.style.borderColor = '#10b981';
                box.style.background = '#ecfdf5';
                icon.textContent = '✓';
                icon.style.background = '#d1fae5';
                icon.style.color = '#065f46';
                title.textContent = file.name;
                title.style.color = '#065f46';
                sub.textContent = `Ukuran: ${sizeText} · Klik kotak ini untuk mengganti file`;
                sub.style.color = '#047857';
                if (actions) actions.style.display = 'flex';
            } else {
                box.style.borderColor = '';
                box.style.background = '';
                icon.textContent = '↑';
                icon.style.background = '';
                icon.style.color = '';
                title.textContent = 'Pilih file materi';
                title.style.color = '';
                sub.textContent = 'PDF, DOC, DOCX, PPT, atau PPTX';
                sub.style.color = '';
                if (actions) actions.style.display = 'none';
            }
        }

        function clearMaterialFile() {
            const input = document.getElementById('materialFile');
            if (input) input.value = '';
            updateMaterialFilePreview(null);
        }

        document.addEventListener('DOMContentLoaded', function() {
            const materialFileInput = document.getElementById('materialFile');
            if (materialFileInput) {
                materialFileInput.addEventListener('change', function() {
                    updateMaterialFilePreview(this.files && this.files[0] ? this.files[0] : null);
                });
            }

            const materialForm = document.querySelector('#materialModal form');
            const submitBtn = document.getElementById('btnSubmitMaterial');
            if (materialForm && submitBtn) {
                materialForm.addEventListener('submit', function() {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Mengupload...';
                });
            }
        });


        function submitMaterial() {

            const title = document
                .getElementById('materialTitle')
                .value
                .trim();

            const description = document
                .getElementById('materialDescription')
                .value
                .trim();

            const category = document
                .getElementById('materialCategory')
                .value;

            const fileInput = document
                .getElementById('materialFile');

            if (!title) {
                alert('Judul materi harus diisi.');
                document.getElementById('materialTitle').focus();
                return;
            }

            if (!description) {
                alert('Deskripsi materi harus diisi.');
                document.getElementById('materialDescription').focus();
                return;
            }

            if (!category) {
                alert('Kategori materi harus dipilih.');
                document.getElementById('materialCategory').focus();
                return;
            }

            if (fileInput.files.length === 0) {
                alert('File materi harus dipilih.');
                return;
            }

            const file = fileInput.files[0];

            const dynamicPosts = document.getElementById('dynamicPosts');

            const post = document.createElement('article');

            post.className = 'post-card';

            post.innerHTML = `
        <div class="post-header">

            <div class="post-author">

                <div class="post-avatar">
                    DY
                </div>

                <div>
                    <strong>
                        Daniel Yang
                    </strong>

                    <span>
                        Teacher · Baru saja
                    </span>
                </div>

            </div>

            <button type="button" class="post-menu">
                ⋮
            </button>

        </div>

        <div class="post-content">

            <div class="post-type material-type">
                📄 Materi
            </div>

            <h3>
                ${escapeHtml(title)}
            </h3>

            <p>
                ${escapeHtml(description)}
            </p>

            <div class="file-preview">

                <div class="file-icon">
                    ${getFileExtension(file.name)}
                </div>

                <div class="file-info">

                    <strong>
                        ${escapeHtml(file.name)}
                    </strong>

                    <span>
                        ${escapeHtml(category)} ·
                        ${formatFileSize(file.size)}
                    </span>

                </div>

                <button type="button"
                        class="file-action">
                    ↓
                </button>

            </div>

        </div>
    `;

            dynamicPosts.prepend(post);

            closeMaterialModal();

            document.getElementById('materialTitle').value = '';
            document.getElementById('materialDescription').value = '';
            document.getElementById('materialCategory').value = '';
            document.getElementById('materialFile').value = '';
        }

        function getFileExtension(filename) {

            const parts = filename.split('.');

            if (parts.length < 2) {
                return 'FILE';
            }

            return parts.pop().toUpperCase();
        }


        function formatFileSize(bytes) {

            if (bytes < 1024) {
                return bytes + ' B';
            }

            if (bytes < 1024 * 1024) {
                return (bytes / 1024).toFixed(1) + ' KB';
            }

            return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
        }


        function toggleMaterialDetail(id, headerEl) {
            const el = document.getElementById(id);
            if (!el) return;
            const arrow = headerEl.querySelector('.material-arrow');
            if (el.style.display === 'none' || el.style.display === '') {
                el.style.display = 'block';
                if (arrow) arrow.style.transform = 'rotate(180deg)';
            } else {
                el.style.display = 'none';
                if (arrow) arrow.style.transform = 'rotate(0deg)';
            }
        }

        document.addEventListener('keydown', function(event) {

            if (event.key === 'Escape') {
                closePostModal();
                closeAnnouncementModal();
                closeAssignmentModal();
            }

        });
    </script>
@endpush
