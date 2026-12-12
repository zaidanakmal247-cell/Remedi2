@extends('layouts.main')

@section('title', 'Edit Lowongan')

@section('content')
<h2 class="h4 mb-3">Edit Lowongan</h2>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('lowongan.update', $lowongan) }}" novalidate>
            @method('PUT')
            @include('lowongan::form')
        </form>
    </div>
</div>
@endsection
