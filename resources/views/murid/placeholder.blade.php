@extends('layouts.appMurid')

@section('title', $pageTitle . ' - Germ.id')
@section('page-title', $pageTitle)

@section('content')
    <section class="murid-dashboard">
        <div class="murid-panel">
            <span class="murid-eyebrow">PEMBELAJARAN MURID</span>

            <h2>{{ $pageTitle }}</h2>

            <p>{{ $pageDescription }}</p>

            <p>
                Halaman ini sedang disiapkan. Konten dan fitur akan
                kita buat pada tahap berikutnya.
            </p>

            <a href="{{ route('murid.dashboard') }}" class="murid-primary-button">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
            </a>
        </div>
    </section>
@endsection
