@extends('layouts.appMurid')

@section('title', $material->title . ' - Germ.id')
@section('page-title', 'Materi: ' . $material->title)

@section('content')
<div class="gc-material-wrapper">
    <!-- Back Navigation -->
    <div class="gc-nav-bar">
        <a href="{{ route('murid.kelas.kelasDetail', $kelasId) }}" class="gc-back-link">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            <span>Kembali ke {{ $kelas->name ?? 'Kelas' }}</span>
        </a>
    </div>

    <!-- Main Google Classroom Style Material Card -->
    <div class="gc-material-card">
        <!-- Header -->
        <div class="gc-material-header">
            <div class="gc-icon-badge">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
            </div>
            <div class="gc-header-info">
                <div class="gc-header-top-row">
                    <h1 class="gc-material-title">{{ $material->title }}</h1>
                    @if($material->category)
                        <span class="gc-category-pill">{{ $material->category->name }}</span>
                    @endif
                </div>
                <div class="gc-material-meta">
                    <span class="gc-meta-author">{{ $guru }}</span>
                    <span class="gc-meta-dot">•</span>
                    <span class="gc-meta-date">
                        Diposting {{ $material->published_at ? \Carbon\Carbon::parse($material->published_at)->translatedFormat('d M Y, H:i') : $material->created_at->translatedFormat('d M Y, H:i') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="gc-divider"></div>

        <!-- Description / Instructions -->
        <div class="gc-material-body">
            @if(!empty($material->description))
                <div class="gc-description-text">
                    {!! nl2br(e($material->description)) !!}
                </div>
            @endif

            @if(!empty($material->content))
                <div class="gc-content-text">
                    {!! nl2br(e($material->content)) !!}
                </div>
            @endif

            @if(empty($material->description) && empty($material->content))
                <p class="gc-empty-desc">Guru tidak menyertakan deskripsi teks tambahan.</p>
            @endif
        </div>

        <!-- YouTube Video Player Section (Jika ada materi video YouTube) -->
        @php
            $youtubeVideos = $material->mediaItems ? $material->mediaItems->filter(fn($m) => $m->isYoutube() && $m->getYoutubeEmbedUrl()) : collect();
            $otherMedia = $material->mediaItems ? $material->mediaItems->filter(fn($m) => !$m->isYoutube() && !empty($m->file_path)) : collect();
        @endphp

        @if($youtubeVideos->isNotEmpty())
            <div class="gc-video-section" style="margin-bottom: 24px;">
                <h3 class="gc-attachments-title" style="color: #A62103; display: flex; align-items: center; gap: 8px;">
                    <i class="bi bi-play-circle-fill"></i> Video Pembelajaran YouTube
                </h3>
                @foreach($youtubeVideos as $yVideo)
                    <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 12px; margin-top: 10px; background: #000; box-shadow: 0 4px 16px rgba(0,0,0,0.12);">
                        <iframe src="{{ $yVideo->getYoutubeEmbedUrl() }}" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0;" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Attachments (Lampiran Berkas ala Google Classroom) -->
        @if($otherMedia->isNotEmpty())
            <div class="gc-attachments-section">
                <h3 class="gc-attachments-title">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"></path>
                    </svg>
                    Lampiran Berkas ({{ $otherMedia->count() }})
                </h3>

                <div class="gc-attachment-grid">
                    @foreach($otherMedia as $media)
                        @php
                            $ext = strtolower(pathinfo($media->file_path ?? '', PATHINFO_EXTENSION));
                            $badgeColor = '#d93025'; // Default red (PDF)
                            $iconText = strtoupper($ext ?: 'FILE');

                            if (in_array($ext, ['ppt', 'pptx'])) {
                                $badgeColor = '#c53929'; // PowerPoint
                                $iconText = 'PPTX';
                            } elseif (in_array($ext, ['doc', 'docx'])) {
                                $badgeColor = '#1a73e8'; // Word
                                $iconText = 'DOCX';
                            } elseif (in_array($ext, ['xls', 'xlsx'])) {
                                $badgeColor = '#188038'; // Excel
                                $iconText = 'XLSX';
                            } elseif (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                                $badgeColor = '#e37400';
                                $iconText = 'IMG';
                            } elseif (in_array($ext, ['mp4', 'mkv', 'webm'])) {
                                $badgeColor = '#a142f4';
                                $iconText = 'VIDEO';
                            }

                            $fileUrl = $media->file_path ? asset('storage/' . $media->file_path) : ($media->url ?? '#');
                            $fileName = $media->title ?: basename($media->file_path ?: 'Lampiran Berkas');
                        @endphp

                        <a href="{{ $fileUrl }}" target="_blank" rel="noopener noreferrer" class="gc-attachment-card">
                            <div class="gc-attachment-icon-box" style="background-color: {{ $badgeColor }};">
                                <span>{{ $iconText }}</span>
                            </div>
                            <div class="gc-attachment-info">
                                <span class="gc-attachment-name" title="{{ $fileName }}">{{ $fileName }}</span>
                                <span class="gc-attachment-type">
                                    {{ strtoupper($ext ?: 'Berkas') }} &bull; Klik untuk membuka / mengunduh
                                </span>
                            </div>
                            <div class="gc-attachment-action">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                    <polyline points="15 3 21 3 21 9"></polyline>
                                    <line x1="10" y1="14" x2="21" y2="3"></line>
                                </svg>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Vocabularies (Hanya jika guru menginput kosakata asli) -->
        @if($material->vocabularies && $material->vocabularies->count() > 0)
            <div class="gc-vocab-section">
                <h3 class="gc-attachments-title"><i class="bi bi-translate me-2 icon-theme-gold"></i>Kosakata Terkait</h3>
                <div class="gc-vocab-grid">
                    @foreach($material->vocabularies as $vocab)
                        <div class="gc-vocab-card">
                            <div class="gc-vocab-content">
                                <strong>{{ $vocab->word_german }}</strong>
                                <span>{{ $vocab->word_indonesian }}</span>
                            </div>
                            <button type="button" class="gc-tts-btn" data-speak="{{ $vocab->word_german }}" title="Dengarkan pengucapan">
                                <i class="bi bi-volume-up-fill"></i>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Footer / Action Buttons -->
        <div class="gc-card-footer">
            <a href="{{ route('murid.kelas.kelasDetail', $kelasId) }}" class="gc-btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Kelas
            </a>
            @php $isCompleted = ($progress->progress_percent ?? 0) >= 100; @endphp
            @if ($isCompleted)
                <div class="gc-status-pill" id="materialDoneBadge">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Selesai Dipelajari (100%)</span>
                </div>
            @else
                <button type="button" class="btn btn-success rounded-pill px-4 fw-semibold d-inline-flex align-items-center gap-2" id="markMaterialDoneBtn">
                    <i class="bi bi-check2-circle"></i>
                    <span>Tandai Selesai</span>
                </button>
            @endif
        </div>
    </div>
</div>

<style>
/* ===================================================
   GOOGLE CLASSROOM STYLE FOR MATERI DETAIL
   =================================================== */
.gc-material-wrapper {
    max-width: 900px;
    margin: 0 auto;
    padding: 24px 20px 48px;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    color: #202124;
}

.gc-nav-bar {
    margin-bottom: 16px;
}

.gc-back-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #5f6368;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    padding: 6px 12px;
    border-radius: 6px;
    transition: background 0.15s, color 0.15s;
}

.gc-back-link:hover {
    background-color: #f1f3f4;
    color: #1a73e8;
}

.gc-material-card {
    background: #ffffff;
    border: 1px solid #dadce0;
    border-radius: 12px;
    padding: 28px 32px;
    box-shadow: 0 1px 3px rgba(60, 64, 67, 0.08);
}

.gc-material-header {
    display: flex;
    align-items: flex-start;
    gap: 18px;
}

.gc-icon-badge {
    flex-shrink: 0;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background-color: #fef7e0;
    color: #b06000;
    display: flex;
    align-items: center;
    justify-content: center;
}

.gc-header-info {
    flex: 1;
    min-width: 0;
}

.gc-header-top-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}

.gc-material-title {
    margin: 0;
    font-size: 26px;
    font-weight: 600;
    color: #202124;
    line-height: 1.3;
}

.gc-category-pill {
    font-size: 12px;
    font-weight: 600;
    color: #1967d2;
    background-color: #e8f0fe;
    padding: 4px 12px;
    border-radius: 16px;
    white-space: nowrap;
}

.gc-material-meta {
    margin-top: 8px;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #5f6368;
}

.gc-meta-author {
    font-weight: 600;
    color: #3c4043;
}

.gc-meta-dot {
    color: #dadce0;
}

.gc-divider {
    height: 1px;
    background-color: #e0e0e0;
    margin: 20px 0 24px;
}

.gc-material-body {
    font-size: 15px;
    line-height: 1.7;
    color: #3c4043;
}

.gc-description-text {
    margin-bottom: 16px;
    white-space: pre-line;
    font-size: 15px;
}

.gc-content-text {
    margin-top: 12px;
    padding: 16px;
    background-color: #f8f9fa;
    border-radius: 8px;
    border-left: 4px solid #f2bd1d;
    font-size: 14.5px;
}

.gc-empty-desc {
    color: #80868b;
    font-style: italic;
    margin: 0;
}

/* Attachments */
.gc-attachments-section {
    margin-top: 28px;
    padding-top: 24px;
    border-top: 1px solid #f1f3f4;
}

.gc-attachments-title {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 15px;
    font-weight: 600;
    color: #3c4043;
    margin: 0 0 16px;
}

.gc-attachment-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 14px;
}

.gc-attachment-card {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 12px 16px;
    border: 1px solid #dadce0;
    border-radius: 8px;
    text-decoration: none;
    background: #fff;
    transition: all 0.2s ease;
}

.gc-attachment-card:hover {
    border-color: #1a73e8;
    background-color: #f8fafd;
    box-shadow: 0 1px 4px rgba(26, 115, 232, 0.15);
    transform: translateY(-1px);
}

.gc-attachment-icon-box {
    width: 44px;
    height: 44px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.5px;
    flex-shrink: 0;
}

.gc-attachment-info {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
}

.gc-attachment-name {
    font-size: 14px;
    font-weight: 600;
    color: #1a73e8;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.gc-attachment-type {
    font-size: 12px;
    color: #5f6368;
    margin-top: 2px;
}

.gc-attachment-action {
    color: #5f6368;
    flex-shrink: 0;
    display: flex;
    align-items: center;
}

.gc-attachment-card:hover .gc-attachment-action {
    color: #1a73e8;
}

/* Vocabularies */
.gc-vocab-section {
    margin-top: 28px;
    padding-top: 24px;
    border-top: 1px solid #f1f3f4;
}

.gc-vocab-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 12px;
}

.gc-vocab-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 14px;
    background: #f8f9fa;
    border: 1px solid #e8eaed;
    border-radius: 8px;
}

.gc-vocab-content {
    display: flex;
    flex-direction: column;
}

.gc-vocab-content strong {
    font-size: 14px;
    color: #202124;
}

.gc-vocab-content span {
    font-size: 12px;
    color: #5f6368;
    margin-top: 2px;
}

.gc-tts-btn {
    background: none;
    border: none;
    font-size: 18px;
    cursor: pointer;
    padding: 4px;
    border-radius: 4px;
    transition: background 0.15s;
}

.gc-tts-btn:hover {
    background-color: #e8eaed;
}

/* Footer */
.gc-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 32px;
    padding-top: 20px;
    border-top: 1px solid #e0e0e0;
    flex-wrap: wrap;
    gap: 12px;
}

.gc-btn-secondary {
    display: inline-flex;
    align-items: center;
    padding: 8px 16px;
    font-size: 13.5px;
    font-weight: 500;
    color: #3c4043;
    background-color: #f1f3f4;
    border-radius: 6px;
    text-decoration: none;
    transition: background 0.15s;
}

.gc-btn-secondary:hover {
    background-color: #e8eaed;
}

.gc-status-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background-color: #e6f4ea;
    color: #137333;
    font-size: 13px;
    font-weight: 500;
    padding: 6px 14px;
    border-radius: 16px;
}

@media (max-width: 640px) {
    .gc-material-card {
        padding: 20px 18px;
    }
    .gc-material-title {
        font-size: 20px;
    }
    .gc-card-footer {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('[data-speak]').forEach(function(button) {
            button.addEventListener('click', function() {
                if (!('speechSynthesis' in window) || !('SpeechSynthesisUtterance' in window)) {
                    alert('Browser ini belum mendukung Text-to-Speech.');
                    return;
                }
                window.speechSynthesis.cancel();
                const utterance = new SpeechSynthesisUtterance(button.dataset.speak);
                utterance.lang = 'de-DE';
                utterance.rate = 0.85;
                const voices = window.speechSynthesis.getVoices();
                const germanVoice = voices.find(v => v.lang.toLowerCase().startsWith('de'));
                if (germanVoice) utterance.voice = germanVoice;
                window.speechSynthesis.speak(utterance);
            });
        });

        const markBtn = document.getElementById('markMaterialDoneBtn');
        if (markBtn) {
            markBtn.addEventListener('click', async function() {
                markBtn.disabled = true;
                try {
                    const res = await fetch("{{ route('murid.kelas.materi.progress', ['id' => $kelasId, 'materiId' => $material->id]) }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ progress_percent: 100 })
                    });
                    if (res.ok) {
                        const badge = document.createElement('div');
                        badge.className = 'gc-status-pill';
                        badge.id = 'materialDoneBadge';
                        badge.innerHTML = '<i class="bi bi-check-circle-fill"></i><span>Selesai Dipelajari (100%)</span>';
                        markBtn.replaceWith(badge);
                    } else {
                        markBtn.disabled = false;
                        alert('Gagal menyimpan progres materi.');
                    }
                } catch (e) {
                    markBtn.disabled = false;
                    alert('Terjadi kesalahan jaringan.');
                }
            });
        }
    });
</script>
@endpush
