@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Profil Saya</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm border-0 rounded-4 p-4" style="max-width: 500px;">
        <div class="d-flex align-items-center mb-4">
            <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=0D6EFD&color=fff' }}"
                 alt="Avatar" class="rounded-circle shadow" style="width: 70px; height: 70px; object-fit: cover;">
            <div class="ms-4">
                <h4 class="mb-1">{{ $user->name }}</h4>
                <div class="text-muted">{{ $user->email }}</div>
                <div class="text-muted">{{ $user->phone ?? '-' }}</div>
            </div>
        </div>
        <div class="mt-4 text-center">
            <a href="{{ route('profile.edit') }}" class="btn btn-primary px-4">Edit Profil</a>
        </div>
    </div>
</div>
@endsection
