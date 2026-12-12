@csrf
<div class="row g-3">
    @foreach (['posisi' => 'Posisi', 'perusahaan' => 'Perusahaan', 'lokasi_kerja' => 'Lokasi Kerja'] as $field => $label)
        <div class="col-md-6">
            <label for="{{ $field }}" class="form-label">{{ $label }} <span class="text-danger">*</span></label>
            <input type="text" id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $lowongan->$field) }}" class="form-control @error($field) is-invalid @enderror">
            @error($field) <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    @endforeach

    <div class="col-md-6">
        <label for="gaji" class="form-label">Gaji (Rp)</label>
        <input type="text" inputmode="numeric" id="gaji" name="gaji" value="{{ old('gaji', $lowongan->gaji) }}" class="form-control @error('gaji') is-invalid @enderror" placeholder="Contoh: 4500000">
        @error('gaji') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $lowongan->deskripsi) }}</textarea>
        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('lowongan.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</div>
