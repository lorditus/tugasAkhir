@extends('layouts.app')

@section('title', 'Kelas')

@section('page-title', 'Kelas')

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

    {{-- PAGE HEADER --}}
    <section class="material-page-header d-flex flex-column flex-lg-row align-items-start align-items-lg-end justify-content-between gap-3 mb-4">

        <div>
            <span class="section-label">PEMBELAJARAN</span>

            <h2>
                Kelas Saya
            </h2>

            <p>
                Kelola kelas, materi, pengumuman, dan latihan
                pembelajaran bahasa Jerman.
            </p>
        </div>

        <div class="material-header-actions d-flex flex-wrap gap-2">

            <button type="button" class="secondary-button btn btn-outline-secondary" onclick="openJoinClassModal()">
                <span>+</span>
                Gabung Kelas
            </button>

            <button type="button" class="primary-button btn btn-dark" onclick="openCreateClassModal()">
                <span>+</span>
                Buat Kelas
            </button>

        </div>

    </section>


    {{-- CLASS GRID --}}
    <section class="class-section">

        <div class="class-grid">

            @foreach ($classes as $class)
                <article class="class-card card h-100">

                    {{-- COVER --}}
                    <div class="class-card-cover {{ $class['color'] }}">

                        <div class="class-cover-pattern"></div>

                        <span class="class-language">DEUTSCH</span>

                        <strong>{{ $class['name'] }}</strong>

                    </div>


                    {{-- BODY --}}
                    <div class="class-card-body card-body d-flex flex-column">

                        <div class="class-card-title">

                            <div>
                                <h3>
                                    {{ $class['name'] }}
                                </h3>

                                <p>
                                    {{ $class['description'] }}
                                </p>
                            </div>

                        </div>


                        {{-- CLASS INFO --}}
                        <div class="class-info">

                            <div class="class-info-item">

                                <span class="class-info-icon">
                                    <i class="bi bi-mortarboard-fill icon-theme-brown"></i>
                                </span>

                                <div>
                                    <strong>
                                        {{ $class->class_members_count ?? (is_array($class) ? ($class['students'] ?? 0) : $class->classMembers->count()) }}
                                    </strong>

                                    <span>
                                        Peserta didik
                                    </span>
                                </div>

                            </div>


                            <div class="class-info-item">

                                <span class="class-info-icon">
                                    <i class="bi bi-book-fill icon-theme-dark"></i>
                                </span>

                                <div>
                                    <strong>
                                        {{ $class->materials_count ?? (is_array($class) ? ($class['materials'] ?? 0) : $class->materials->count()) }}
                                    </strong>

                                    <span>
                                        Materi
                                    </span>
                                </div>

                            </div>

                        </div>


                        {{-- CODE --}}
                        <div class="class-code">

                            <span>
                                Kode kelas
                            </span>

                            <strong>
                                {{ $class['code'] }}
                            </strong>

                        </div>


                        {{-- FOOTER --}}
                        <div class="class-card-footer mt-auto">

                            <a href="{{ route('guru.kelas.detail', $class['id']) }}" class="class-open-button">
                                Buka Kelas
                                <i class="bi bi-arrow-right ms-1"></i>
                            </a>

                        </div>

                    </div>

                </article>
            @endforeach


            {{-- ADD CLASS CARD --}}
            <button type="button" class="add-class-card" onclick="openCreateClassModal()">

                <div class="add-class-icon">
                    +
                </div>

                <strong>Buat Kelas Baru</strong>
                <span>Buat ruang pembelajaran untuk peserta didik Anda.</span>

            </button>

        </div>

    </section>


    {{-- CREATE CLASS MODAL --}}
    <div class="modal-overlay" id="createClassModal" onclick="closeModalOnOverlay(event, 'createClassModal')">

        <div class="modal-card">

            <button type="button" class="modal-close" onclick="closeCreateClassModal()">
                ×
            </button>


            <div class="modal-header">

                <div class="modal-icon">
                    <i class="bi bi-journal-plus icon-theme-brown"></i>
                </div>

                <div>
                    <h2>
                        Buat Kelas
                    </h2>

                    <p>
                        Buat kelas baru untuk pembelajaran.
                    </p>
                </div>

            </div>


            <form action="{{ route('guru.kelas.simpan') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="className">Nama Kelas</label>
                    <input type="text" id="className" name="name" class="form-control" placeholder="Contoh: Deutsch A1" required>
                </div>

                <div class="form-group">
                    <label for="classLevel">Level CEFR</label>
                    <select id="classLevel" name="level" class="form-select">
                        <option value="A1">A1 — Pemula</option>
                        <option value="A2">A2 — Dasar</option>
                        <option value="B1">B1 — Menengah</option>
                        <option value="B2">B2 — Lanjutan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="classDescription">Deskripsi</label>
                    <textarea id="classDescription" name="description" class="form-control" rows="4" placeholder="Jelaskan kelas ini..." required></textarea>
                </div>


                <div class="modal-info-box">

                    <span><i class="bi bi-info-circle-fill icon-theme-gold"></i></span>

                    <p>
                        Kode kelas akan dibuat secara otomatis
                        setelah kelas dibuat.
                    </p>

                </div>


                <div class="modal-actions">

                    <button type="button" class="secondary-button" onclick="closeCreateClassModal()">
                        Batal
                    </button>

                    <button type="submit" class="primary-button">
                        Buat Kelas
                    </button>

                </div>

            </form>

        </div>

    </div>


    {{-- JOIN CLASS MODAL --}}
    <div class="modal-overlay" id="joinClassModal" onclick="closeModalOnOverlay(event, 'joinClassModal')">

        <div class="modal-card join-modal">

            <button type="button" class="modal-close" onclick="closeJoinClassModal()">
                ×
            </button>


            <div class="modal-header">

                <div class="modal-icon">
                    <i class="bi bi-link-45deg icon-theme-brown"></i>
                </div>

                <div>
                    <h2>
                        Gabung Kelas
                    </h2>

                    <p>
                        Masukkan kode kelas yang diberikan guru.
                    </p>
                </div>

            </div>


            <form action="{{ route('guru.kelas.join') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="classCode">
                        Kode Kelas
                    </label>
                    <input type="text" id="classCode" name="class_code" class="class-code-input form-control" placeholder="Contoh: DEU-A1-8K4P"
                        maxlength="15" required>
                </div>


                <div class="modal-info-box">

                    <span><i class="bi bi-lightbulb-fill icon-theme-gold"></i></span>

                    <p>
                        Pastikan kode kelas yang Anda masukkan
                        sesuai dengan kode yang diberikan guru.
                    </p>

                </div>


                <div class="modal-actions">

                    <button type="button" class="secondary-button" onclick="closeJoinClassModal()">
                        Batal
                    </button>

                    <button type="submit" class="primary-button">
                        Gabung Kelas
                    </button>

                </div>

            </form>

        </div>

    </div>


@endsection


@push('scripts')
    <script>
        function openCreateClassModal() {
            document
                .getElementById('createClassModal')
                .classList.add('show');

            document.body.classList.add('modal-open');
        }


        function closeCreateClassModal() {
            document
                .getElementById('createClassModal')
                .classList.remove('show');

            document.body.classList.remove('modal-open');
        }


        function openJoinClassModal() {
            document
                .getElementById('joinClassModal')
                .classList.add('show');

            document.body.classList.add('modal-open');
        }


        function closeJoinClassModal() {
            document
                .getElementById('joinClassModal')
                .classList.remove('show');

            document.body.classList.remove('modal-open');
        }


        function closeModalOnOverlay(event, modalId) {

            if (event.target.id === modalId) {

                document
                    .getElementById(modalId)
                    .classList.remove('show');

                document.body.classList.remove('modal-open');
            }

        }


        function createDummyClass(event) {

            event.preventDefault();

            alert(
                'Kelas berhasil dibuat!\n\n' +
                'Untuk sementara fitur ini masih menggunakan dummy data.'
            );

            closeCreateClassModal();

        }


        function joinDummyClass(event) {

            event.preventDefault();

            const code =
                document
                .getElementById('classCode')
                .value
                .trim()
                .toUpperCase();

            if (!code) {
                return;
            }

            alert(
                'Kode kelas: ' + code +
                '\n\nUntuk sementara fitur ini masih menggunakan dummy data.'
            );

            closeJoinClassModal();

        }


        document.addEventListener('keydown', function(event) {

            if (event.key === 'Escape') {

                closeCreateClassModal();
                closeJoinClassModal();

            }

        });
    </script>
@endpush
