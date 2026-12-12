@extends('layouts.main')

@section('title', 'Tambah Lowongan')

@section('content')
<h2 class="h4 mb-3">Tambah Lowongan</h2>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('lowongan.store') }}" novalidate>
            @include('lowongan::form')
        </form>
    </div>
</div>
@endsection
