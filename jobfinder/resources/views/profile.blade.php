@extends('layouts.main')

@section('title', 'Profile')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="h4">Profile</h2>
                <p class="text-body-secondary">Role: <span class="badge text-bg-secondary">{{ $user->role }}</span></p>
                <form method="POST" action="{{ route('profile.update') }}" novalidate>
                    @csrf
                    @method('PUT')
                    @foreach (['name' => ['Nama', 'text', $user->name], 'email' => ['Email', 'email', $user->email], 'password' => ['Password Baru (opsional)', 'password', ''], 'password_confirmation' => ['Ulangi Password Baru', 'password', '']] as $field => [$label, $tipe, $nilai])
                        <div class="mb-3">
                            <label for="{{ $field }}" class="form-label">{{ $label }}</label>
                            <input type="{{ $tipe }}" id="{{ $field }}" name="{{ $field }}" value="{{ $tipe === 'password' ? '' : old($field, $nilai) }}" class="form-control @error($field) is-invalid @enderror">
                            @error($field) <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    @endforeach
                    <button class="btn btn-primary">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
