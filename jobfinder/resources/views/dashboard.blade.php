@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')
<h2 class="h4 mb-3">Halo, {{ auth()->user()->name }}</h2>

@if (auth()->user()->isAdmin())
    <div class="row g-3">
        <div class="col-sm-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-body-secondary">Jumlah Lowongan</div>
                    <div class="display-5 fw-bold text-primary">{{ $jumlahLowongan }}</div>
                    <a href="{{ route('lowongan.index') }}">Kelola lowongan</a>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-body-secondary">Jumlah Lamaran</div>
                    <div class="display-5 fw-bold text-success">{{ $jumlahLamaran }}</div>
                    <a href="{{ route('lamaran.index') }}">Lihat semua lamaran</a>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="h5">Lamaran Saya</h3>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Posisi</th><th>Perusahaan</th><th>Tanggal</th><th>CV</th></tr></thead>
                    <tbody>
                        @forelse ($lamaranSaya as $lamaran)
                            <tr>
                                <td>{{ $lamaran->lowongan->posisi }}</td>
                                <td>{{ $lamaran->lowongan->perusahaan }}</td>
                                <td class="text-nowrap">{{ $lamaran->created_at->format('d-m-Y') }}</td>
                                <td>
                                    @if ($lamaran->cv_file)
                                        <a href="{{ asset('storage/'.$lamaran->cv_file) }}" target="_blank" rel="noopener">Lihat CV</a>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-body-secondary py-4">Belum ada lamaran. <a href="{{ route('lowongan.index') }}">Cari lowongan</a></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
@endsection
