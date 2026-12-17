@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2>Riwayat Kuis Saya</h2>
    <p class="text-muted">
        Riwayat kuis psikologi yang telah kamu kerjakan.
    </p>

    <div class="card shadow-sm">
        <div class="card-body">
            <p>Riwayat kuis akan ditampilkan di bagian ini.</p>

            <a href="{{ route('dashboard') }}"
               class="btn btn-primary">
                Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>
@endsection