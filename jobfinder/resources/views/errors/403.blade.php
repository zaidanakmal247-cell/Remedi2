@extends('layouts.main')

@section('title', '403 Akses Ditolak')

@section('content')
<div class="card shadow-sm text-center">
    <div class="card-body py-5">
        <div class="display-1 fw-bold text-danger">403</div>
        <h2 class="h4">Akses Ditolak</h2>
        <p class="text-body-secondary">{{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses ke halaman ini.' }}</p>
        <a href="{{ route('dashboard') }}" class="btn btn-primary">Kembali ke Dashboard</a>
    </div>
</div>
@endsection
