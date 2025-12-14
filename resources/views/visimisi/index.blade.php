@extends('layouts.app')

@section('content')
<style>
    .cafe-bg {
        background: #f7f5f2;
        min-height: 100vh;
        padding-bottom: 3rem;
    }
    .cafe-title {
        font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
        font-size: 2.5rem;
        font-weight: 700;
        color: #3e2723;
        letter-spacing: -1px;
        margin-bottom: 2.5rem;
    }
    .cafe-card {
        background: #fffdfa;
        border-radius: 1.5rem;
        box-shadow: 0 4px 24px rgba(60, 40, 20, 0.08);
        padding: 2.5rem 2rem 2rem 2rem;
        transition: transform 0.18s cubic-bezier(.4,2,.6,1), box-shadow 0.18s;
        border: none;
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 100%;
        justify-content: space-between;
    }
    .cafe-card:hover {
        transform: scale(1.025);
        box-shadow: 0 8px 32px rgba(60, 40, 20, 0.16);
    }
    .cafe-icon {
        font-size: 2.2rem;
        color: #a67c52;
        margin-bottom: 1rem;
    }
    .cafe-section-title {
        font-size: 1.35rem;
        font-weight: 600;
        color: #6d4c41;
        margin-bottom: 0.7rem;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .cafe-content {
        font-size: 1.08rem;
        font-weight: 400;
        line-height: 1.7;
        color: #3e2723;
        margin-bottom: 1.5rem;
        font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
    }
    .cafe-img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 1.2rem 1.2rem 0 0;
        margin-bottom: 1.2rem;
        background: #e0d6c3;
    }
    .cafe-actions {
        margin-top: 1.2rem;
    }
    @media (max-width: 991.98px) {
        .cafe-card {
            padding: 1.5rem 1rem 1rem 1rem;
        }
        .cafe-title {
            font-size: 2rem;
        }
    }
</style>

<div class="cafe-bg">
    <div class="container py-5">
        <h1 class="text-center cafe-title">Visi dan Misi Coffee</h1>
        <div class="row g-4 justify-content-center">
            @foreach($data as $item)
                <!-- Card Visi -->
                <div class="col-12 col-md-6 d-flex">
                    <div class="cafe-card w-100 my-auto">
                        @if(!empty($item->foto_visi))
                            <img src="{{ asset('storage/' . $item->foto_visi) }}" class="cafe-img" alt="Foto Visi">
                        @else
                            <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=600&q=80" class="cafe-img" alt="Default Visi">
                        @endif
                        <div class="cafe-section-title">
                            <i class="bi bi-eye cafe-icon"></i> Visi
                        </div>
                        <div class="cafe-content">{{ $item->visi }}</div>
                        @if(Auth::user() && Auth::user()->role === 'admin')
                        <div class="cafe-actions d-flex gap-2">
                            <a href="{{ route('visimisi.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('visimisi.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                        @endif
                    </div>
                </div>
                <!-- Card Misi -->
                <div class="col-12 col-md-6 d-flex">
                    <div class="cafe-card w-100 my-auto">
                        @if(!empty($item->foto_misi))
                            <img src="{{ asset('storage/' . $item->foto_misi) }}" class="cafe-img" alt="Foto Misi">
                        @else
                            <img src="https://images.unsplash.com/photo-1464983953574-0892a716854b?auto=format&fit=crop&w=600&q=80" class="cafe-img" alt="Default Misi">
                        @endif
                        <div class="cafe-section-title">
                            <i class="bi bi-flag cafe-icon"></i> Misi
                        </div>
                        <div class="cafe-content">{{ $item->misi }}</div>
                        @if(Auth::user() && Auth::user()->role === 'admin')
                        <div class="cafe-actions d-flex gap-2">
                            <a href="{{ route('visimisi.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('visimisi.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
