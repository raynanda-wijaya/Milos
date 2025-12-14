@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Visi & Misi</h1>
    <form action="{{ route('visimisi.update', $visimisi->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Visi</label>
            <textarea name="visi" class="form-control" required>{{ old('visi', $visimisi->visi) }}</textarea>
            @error('visi') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label>Misi</label>
            <textarea name="misi" class="form-control" required>{{ old('misi', $visimisi->misi) }}</textarea>
            @error('misi') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('visimisi.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
