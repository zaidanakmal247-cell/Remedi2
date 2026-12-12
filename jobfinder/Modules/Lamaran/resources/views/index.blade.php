@extends('layouts.main')

@section('title', 'Lamaran')

@section('content')
@php($admin = auth()->user()->isAdmin())

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h2 class="h4 mb-0">{{ $admin ? 'Semua Lamaran' : 'Lamaran Saya' }}</h2>
    @unless ($admin)
        <button type="button" class="btn btn-primary" id="btnTambah">+ Kirim Lamaran</button>
    @endunless
</div>

<div id="pesan"></div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        @if ($admin) <th>Pelamar</th> @endif
                        <th>Lowongan</th><th>Deskripsi</th><th>CV</th><th>Tanggal</th><th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody id="isiTabel"></tbody>
            </table>
        </div>
    </div>
</div>

@unless ($admin)
<div class="modal fade" id="modalForm" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" id="formLamaran" enctype="multipart/form-data" data-ajax novalidate>
            <div class="modal-header">
                <h5 class="modal-title" id="judulModal">Kirim Lamaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="lamaran_id">
                <div class="mb-3">
                    <label for="lowongan_id" class="form-label">Pilih Lowongan</label>
                    <select name="lowongan_id" id="lowongan_id" class="form-select">
                        <option value="">-- Pilih lowongan --</option>
                        @foreach ($lowongans as $lowongan)
                            <option value="{{ $lowongan->id }}">{{ $lowongan->posisi }} - {{ $lowongan->perusahaan }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback" data-error="lowongan_id"></div>
                </div>
                <div class="mb-3">
                    <label for="deskripsi_lamaran" class="form-label">Deskripsi Singkat</label>
                    <textarea name="deskripsi_lamaran" id="deskripsi_lamaran" rows="4" class="form-control"></textarea>
                    <div class="invalid-feedback" data-error="deskripsi_lamaran"></div>
                </div>
                <div>
                    <label for="cv_file" class="form-label">Upload CV (pdf/doc/docx, maks. 2 MB)</label>
                    <input type="file" name="cv_file" id="cv_file" class="form-control" accept=".pdf,.doc,.docx">
                    <div class="invalid-feedback" data-error="cv_file"></div>
                    <div class="form-text" id="infoCv"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary" id="btnSimpan">
                    <span class="spinner-border spinner-border-sm d-none" aria-hidden="true"></span> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endunless

<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">Yakin ingin menghapus lamaran <strong id="namaHapus"></strong>?</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="btnKonfirmasiHapus">Ya, hapus</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    const isAdmin = @json($admin);
    const urlDasar = @json(url('lamaran'));
    const jumlahKolom = isAdmin ? 7 : 6;
    let daftar = [];
    let idHapus = null;

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        dataType: 'json'
    });

    function barisInfo(isi) {
        $('#isiTabel').html($('<tr>').append($('<td class="text-center text-body-secondary py-4">').attr('colspan', jumlahKolom).append(isi)));
    }

    function pesan(teks, jenis) {
        const alert = $('<div class="alert alert-dismissible fade show" role="alert">').addClass('alert-' + jenis).text(teks);
        alert.append('<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>');
        $('#pesan').html(alert);
    }

    function pesanGagal(xhr) {
        if (xhr.status === 419 || xhr.status === 401) return 'Sesi berakhir. Muat ulang halaman lalu login kembali.';
        if (xhr.status === 413) return 'Ukuran file terlalu besar.';
        return (xhr.responseJSON && xhr.responseJSON.message) || 'Terjadi kesalahan. Coba lagi.';
    }

    // Semua nilai dimasukkan lewat .text() / .attr() agar aman dari XSS.
    function render() {
        if (!daftar.length) return barisInfo('Belum ada lamaran.');

        const tbody = $('#isiTabel').empty();
        daftar.forEach(function (item, i) {
            const tr = $('<tr>').append($('<td>').text(i + 1));
            if (isAdmin) tr.append($('<td>').text(item.pelamar));

            tr.append($('<td>').append($('<div class="fw-semibold">').text(item.posisi), $('<small class="text-body-secondary">').text(item.perusahaan)));
            tr.append($('<td class="deskripsi">').text(item.deskripsi_lamaran));

            const cv = $('<td>');
            if (item.cv_url) {
                cv.append($('<a target="_blank" rel="noopener">Lihat CV</a>').attr('href', item.cv_url), $('<small class="d-block text-body-secondary text-break">').text(item.nama_cv));
            } else {
                cv.text('-');
            }
            tr.append(cv, $('<td class="text-nowrap">').text(item.tanggal));

            const aksi = $('<td class="text-end text-nowrap">');
            if (!isAdmin) aksi.append($('<button type="button" class="btn btn-sm btn-warning btn-edit me-1">Edit</button>').data('id', item.id));
            aksi.append($('<button type="button" class="btn btn-sm btn-danger btn-hapus">Hapus</button>').data('id', item.id));
            tbody.append(tr.append(aksi));
        });
    }

    // READ
    function muatData() {
        barisInfo('<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Memuat...</span></div>');
        $.ajax({ url: urlDasar + '/data', method: 'GET' })
            .done(function (res) { daftar = res.data; render(); })
            .fail(function (xhr) { barisInfo(document.createTextNode(pesanGagal(xhr))); });
    }

    function bukaForm(item) {
        const form = $('#formLamaran');
        form[0].reset();
        form.find('.is-invalid').removeClass('is-invalid');
        form.find('[data-error]').text('');
        $('#lamaran_id').val(item ? item.id : '');
        $('#judulModal').text(item ? 'Ubah Lamaran' : 'Kirim Lamaran');
        $('#infoCv').text(item && item.nama_cv ? 'CV saat ini: ' + item.nama_cv + '. Kosongkan jika tidak ingin mengganti.' : '');
        if (item) {
            $('#lowongan_id').val(item.lowongan_id);
            $('#deskripsi_lamaran').val(item.deskripsi_lamaran);
        }
        bootstrap.Modal.getOrCreateInstance('#modalForm').show();
    }

    $('#btnTambah').on('click', function () { bukaForm(null); });
    $('#isiTabel').on('click', '.btn-edit', function () {
        const id = $(this).data('id');
        bukaForm(daftar.find(function (item) { return item.id === id; }));
    });

    // CREATE & UPDATE
    $('#formLamaran').on('submit', function (e) {
        e.preventDefault();
        const form = $(this);
        const id = $('#lamaran_id').val();
        const data = new FormData(this);
        // PHP tidak membaca file pada request PUT, jadi dipakai POST + _method.
        if (id) data.append('_method', 'PUT');

        form.find('.is-invalid').removeClass('is-invalid');
        form.find('[data-error]').text('');
        $('#btnSimpan').prop('disabled', true).find('.spinner-border').removeClass('d-none');

        $.ajax({
            url: id ? urlDasar + '/' + id : urlDasar,
            method: 'POST',
            data: data,
            processData: false,
            contentType: false
        })
            .done(function (res) {
                bootstrap.Modal.getOrCreateInstance('#modalForm').hide();
                pesan(res.message, 'success');
                muatData();
            })
            .fail(function (xhr) {
                if (xhr.status === 422) {
                    $.each(xhr.responseJSON.errors, function (field, teks) {
                        $('#' + field).addClass('is-invalid');
                        $('[data-error="' + field + '"]').text(teks[0]);
                    });
                } else {
                    bootstrap.Modal.getOrCreateInstance('#modalForm').hide();
                    pesan(pesanGagal(xhr), 'danger');
                }
            })
            .always(function () {
                $('#btnSimpan').prop('disabled', false).find('.spinner-border').addClass('d-none');
            });
    });

    // DELETE
    $('#isiTabel').on('click', '.btn-hapus', function () {
        idHapus = $(this).data('id');
        const item = daftar.find(function (x) { return x.id === idHapus; });
        $('#namaHapus').text(item.posisi);
        bootstrap.Modal.getOrCreateInstance('#modalHapus').show();
    });

    $('#btnKonfirmasiHapus').on('click', function () {
        const tombol = $(this).prop('disabled', true).text('Menghapus...');
        $.ajax({ url: urlDasar + '/' + idHapus, method: 'DELETE' })
            .done(function (res) { pesan(res.message, 'success'); muatData(); })
            .fail(function (xhr) { pesan(pesanGagal(xhr), 'danger'); })
            .always(function () {
                bootstrap.Modal.getOrCreateInstance('#modalHapus').hide();
                tombol.prop('disabled', false).text('Ya, hapus');
            });
    });

    muatData();

    // Tombol "Lamar" di halaman lowongan langsung membuka form.
    const dipilih = new URLSearchParams(location.search).get('lowongan');
    if (dipilih && !isAdmin) {
        bukaForm(null);
        $('#lowongan_id').val(dipilih);
        history.replaceState(null, '', location.pathname);
    }
});
</script>
@endpush
