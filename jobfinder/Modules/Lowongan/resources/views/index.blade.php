@extends('layouts.main')

@section('title', 'Lowongan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h2 class="h4 mb-0">Daftar Lowongan</h2>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('lowongan.create') }}" class="btn btn-primary">+ Tambah Lowongan</a>
    @endif
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="GET" action="{{ route('lowongan.index') }}" class="input-group mb-3">
            <input type="search" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari posisi, perusahaan, atau lokasi..." aria-label="Cari lowongan">
            <button class="btn btn-outline-primary">Cari</button>
            @if ($cari !== '')
                <a href="{{ route('lowongan.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th><th>Posisi</th><th>Perusahaan</th><th>Lokasi</th><th>Gaji</th><th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lowongans as $lowongan)
                        <tr>
                            <td>{{ $lowongans->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $lowongan->posisi }}</td>
                            <td>{{ $lowongan->perusahaan }}</td>
                            <td>{{ $lowongan->lokasi_kerja }}</td>
                            <td class="text-nowrap">{{ $lowongan->gaji === null ? '-' : 'Rp '.number_format($lowongan->gaji, 0, ',', '.') }}</td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#detail-{{ $lowongan->id }}">Detail</button>
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('lowongan.edit', $lowongan) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <button type="button" class="btn btn-sm btn-danger btn-hapus"
                                        data-url="{{ route('lowongan.destroy', $lowongan) }}" data-nama="{{ $lowongan->posisi }}">Hapus</button>
                                @else
                                    <a href="{{ route('lamaran.index', ['lowongan' => $lowongan->id]) }}" class="btn btn-sm btn-primary">Lamar</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-body-secondary py-4">Lowongan tidak ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $lowongans->links() }}
    </div>
</div>

@foreach ($lowongans as $lowongan)
    <div class="modal fade" id="detail-{{ $lowongan->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $lowongan->posisi }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="text-body-secondary">{{ $lowongan->perusahaan }} &middot; {{ $lowongan->lokasi_kerja }}</p>
                    <p style="white-space: pre-line">{{ $lowongan->deskripsi ?: 'Belum ada deskripsi.' }}</p>
                </div>
            </div>
        </div>
    </div>
@endforeach

@if (auth()->user()->isAdmin())
    <div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" class="modal-content" id="formHapus">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    Hapus lowongan <strong id="namaHapus"></strong>? Semua lamaran pada lowongan ini juga akan terhapus.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-danger">Ya, hapus</button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
    $('.btn-hapus').on('click', function () {
        $('#formHapus').attr('action', $(this).data('url'));
        $('#namaHapus').text($(this).data('nama'));
        bootstrap.Modal.getOrCreateInstance('#modalHapus').show();
    });
</script>
@endpush
