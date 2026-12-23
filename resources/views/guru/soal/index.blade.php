@extends('layouts.app')

@section('title', 'Bank Soal')

@section('page-title', 'Bank Soal')

@section('content')

    <section class="page-header">

        <div>

            <span class="section-label">
                BANK SOAL
            </span>

            <h2>
                Bank Soal
            </h2>

            <p>
                Kelola kelompok soal yang dapat digunakan kembali dalam berbagai latihan.
            </p>

        </div>


        <a href="{{ route('guru.soal.buat') }}" class="primary-button">
            + Buat Bank Soal
        </a>

    </section>


    {{-- ==========================================
         SEARCH
    =========================================== --}}

    <section class="question-bank-toolbar">

        <div class="search-wrapper">

            <span>
                <i class="bi bi-search text-muted"></i>
            </span>

            <input type="text" id="searchBankSoal" placeholder="Cari bank soal...">

        </div>

    </section>


    {{-- ==========================================
         BANK SOAL LIST
    =========================================== --}}

    <section class="question-bank-list" id="questionBankList">
        @foreach ($banks as $bank)
            <article class="question-card" data-title="{{ strtolower($bank['title']) }}" data-category="{{ strtolower($bank['category']) }}">
                <div class="question-card-header">
                    <div>
                        <span class="question-category">
                            {{ $bank['category'] }}
                        </span>
                        <h3>
                            {{ $bank['title'] }}
                        </h3>
                    </div>
                    <span class="question-type">
                        {{ $bank['total_questions'] ?? count($bank['questions'] ?? []) }} Soal
                    </span>
                </div>

                <p class="question-preview">
                    {{ $bank['description'] }}
                </p>

                <div class="question-bank-meta">
                    <span>
                        {{ $bank['types'] ?? 'Pilihan Ganda & Jawaban Singkat' }}
                    </span>
                </div>

                <div class="question-card-footer">
                    <span>
                        {{ $bank['used'] }}
                    </span>

                    <a href="{{ route('guru.soal.detail', $bank['id']) }}" class="question-detail-link">
                        Lihat Bank Soal <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </article>
        @endforeach
    </section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('searchBankSoal');
        const cards = document.querySelectorAll('.question-card');

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const query = this.value.trim().toLowerCase();
                cards.forEach(function (card) {
                    const title = card.getAttribute('data-title') || '';
                    const category = card.getAttribute('data-category') || '';
                    if (title.includes(query) || category.includes(query)) {
                        card.style.display = '';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        }
    });
</script>
@endpush
