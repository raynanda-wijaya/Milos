@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Edit Profil</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="card shadow-sm border-0 rounded-4 p-4" style="max-width: 500px;">
        @csrf

        <div class="mb-3 text-center">
            <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=0D6EFD&color=fff' }}"
                 alt="Avatar" class="rounded-circle shadow mb-2" style="width: 110px; height: 110px; object-fit: cover;">
            <div>
                <label for="avatar" class="form-label">Ganti Foto Profil</label>
                <input type="file" name="avatar" id="avatar" class="form-control" accept="image/*">
                <small class="text-muted">Format: jpg, jpeg, png, webp. Maks 2MB.</small>
            </div>
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Nama</label>
            <input type="text" name="name" id="name" class="form-control" required value="{{ old('name', $user->name) }}">
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" required value="{{ old('email', $user->email) }}">
        </div>
        <div class="mb-3">
            <label for="phone" class="form-label">Telepon</label>
            <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
        </div>
        <div class="d-flex justify-content-between">
            <a href="{{ route('profile.show') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary px-4">Simpan</button>
        </div>
    </form>
</div>
@endsection
