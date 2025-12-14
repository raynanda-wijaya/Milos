@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="row g-0">
                    <div class="col-md-5">
                        <img src="{{ $product->foto_produk ? asset('storage/' . $product->foto_produk) : 'https://placehold.co/400x400?text=No+Image' }}" 
                             alt="{{ $product->nama_produk }}" class="img-fluid rounded-start-4 w-100" style="object-fit:cover; height:100%">
                    </div>
                    <div class="col-md-7">
                        <div class="card-body p-4">
                            <h3 class="card-title fw-bold mb-2">{{ $product->nama_produk }}</h3>
                            <h5 class="text-primary mb-3">Rp {{ number_format($product->harga_produk, 0, ',', '.') }}</h5>
                            <p class="card-text mb-4">{{ $product->deskripsi_produk }}</p>
                            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Produk
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            {{-- (Opsional) Review customer lain bisa ditambahkan di sini jika ada --}}
        </div>
    </div>
</div>
@endsection

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary mb-3">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <div class="card shadow-sm border-0 rounded-4">
                <div class="row g-0">
                    <div class="col-md-5">
                        <img src="{{ $product->foto_produk ? asset('storage/' . $product->foto_produk) : 'https://placehold.co/400x400?text=No+Image' }}"
                             alt="{{ $product->nama_produk }}" class="img-fluid rounded-start-4 w-100" style="object-fit:cover; height:100%">
                    </div>
                    <div class="col-md-7">
                        <div class="card-body p-4">
                            <h3 class="card-title fw-bold mb-2">{{ $product->nama_produk }}</h3>
                            <h5 class="text-primary mb-3">Rp {{ number_format($product->harga_produk, 0, ',', '.') }}</h5>
                            <p class="card-text mb-4">{{ $product->deskripsi_produk }}</p>
                            @if(Auth::check() && (Auth::user()->role === 'admin' || Auth::user()->role === 'manager'))
                                <span class="badge bg-info">Stok: {{ $product->stok_produk }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            {{-- Review produk (jika ada) --}}
            @if(isset($reviews) && $reviews->count())
                <div class="card mt-4">
                    <div class="card-header bg-light fw-bold">Ulasan Produk</div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            @foreach($reviews as $review)
                                <li class="mb-3 border-bottom pb-2">
                                    <strong>{{ $review->user->name ?? 'User' }}</strong>
                                    <span class="badge bg-warning text-dark ms-2">{{ $review->rating }} <i class="bi bi-star-fill"></i></span>
                                    <br>
                                    <span class="text-muted small">{{ $review->komentar }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
