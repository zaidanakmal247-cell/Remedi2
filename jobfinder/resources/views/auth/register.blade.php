@extends('layouts.main')

@section('title', 'Daftar')

@section('content')
<div class="row justify-content-center">
    <div class="col-sm-9 col-md-7 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="h4 mb-3">Daftar Akun Pelamar</h2>
                <form method="POST" action="{{ route('register') }}" novalidate>
                    @csrf
                    @foreach (['name' => ['Nama', 'text'], 'email' => ['Email', 'email'], 'password' => ['Password', 'password'], 'password_confirmation' => ['Ulangi Password', 'password']] as $field => [$label, $tipe])
                        <div class="mb-3">
                            <label for="{{ $field }}" class="form-label">{{ $label }}</label>
                            <input type="{{ $tipe }}" id="{{ $field }}" name="{{ $field }}" value="{{ $tipe === 'password' ? '' : old($field) }}" class="form-control @error($field) is-invalid @enderror">
                            @error($field) <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    @endforeach
                    <button class="btn btn-primary w-100">Daftar</button>
                </form>
                <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
