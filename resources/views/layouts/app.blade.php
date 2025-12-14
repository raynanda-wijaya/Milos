<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Cafe App</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 70px;
        }
        .navbar-brand {
            font-weight: bold;
            letter-spacing: 1px;
        }
        /* Style tambahan untuk dropdown */
        .dropdown-item {
            padding: 10px 20px;
            transition: all 0.2s;
        }
        .dropdown-item:hover {
            background-color: #f8f9fa;
            padding-left: 25px;
        }
        .dropdown-divider {
            margin: 5px 0;
        }
    </style>
</head>
<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            @if(Auth::check() && (Auth::user()->role === 'admin' || Auth::user()->role === 'manager'))
                <a class="navbar-brand text-primary" href="{{ route('dashboard') }}">
                    <i class="bi bi-cup-hot-fill"></i> ADMIN CAFE
                </a>
            @else
                <a class="navbar-brand text-primary" href="{{ route('home') }}">
                    <i class="bi bi-cup-hot-fill"></i> LAWSON CAFE
                </a>
            @endif
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                {{-- MENU KIRI --}}
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">
                            <i class="bi bi-house-door"></i> Menu
                        </a>
                    </li>
                    <li class="nav-item">
                        @if(Auth::check() && (Auth::user()->role === 'admin' || Auth::user()->role === 'manager'))
                            <a class="nav-link" href="{{ route('reservasi.admin') }}">
                                <i class="bi bi-calendar-check"></i> Reservasi
                            </a>
                        @else
                            <a class="nav-link" href="{{ route('reservasi.index') }}">
                                <i class="bi bi-calendar-check"></i> Reservasi
                            </a>
                        @endif
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('visimisi.index') }}">
                            <i class="bi bi-flag"></i> Visi dan Misi Coffee
                        </a>
                    </li>
                </ul>

                {{-- MENU KANAN --}}
                <ul class="navbar-nav ms-auto">
                    @auth
                        {{-- TOMBOL KERANJANG --}}
                        <li class="nav-item">
                            <a class="nav-link position-relative" href="{{ route('cart.index') }}">
                                <i class="bi bi-cart3 fs-5"></i> Keranjang
                                {{-- Badge jumlah item (opsional, bisa ditambah nanti) --}}
                            </a>
                        </li>

                        {{-- DROPDOWN PROFIL USER --}}
                        <li class="nav-item dropdown">
                            <a id="navbarDropdown" 
                               class="nav-link dropdown-toggle fw-bold" 
                               href="#" 
                               role="button" 
                               data-bs-toggle="dropdown" 
                               aria-expanded="false">
                                  <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&background=0D6EFD&color=fff' }}" 
                                      alt="Avatar" class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover;"> 
                                  {{ Auth::user()->name }}
                            </a>

                            {{-- ========== ISI DROPDOWN (INI YANG PENTING!) ========== --}}
                            <div class="dropdown-menu dropdown-menu-end shadow">
                                
                                {{-- 1. RIWAYAT PESANAN --}}
                                <a class="dropdown-item" href="{{ route('orders.index') }}">
                                    <i class="bi bi-bag-check text-primary"></i> Riwayat Pesanan
                                </a>

                                {{-- 2. RIWAYAT RESERVASI (BARU DITAMBAHKAN!) --}}
                                <a class="dropdown-item" href="{{ route('reservasi.history') }}">
                                    <i class="bi bi-calendar-check text-success"></i> Riwayat Reservasi
                                </a>


                                {{-- EDIT PROFILE --}}
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="bi bi-person-lines-fill text-info"></i> Edit Profile
                                </a>

                                {{-- GARIS PEMISAH --}}
                                <div class="dropdown-divider"></div>

                                {{-- 3. LOGOUT --}}
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right"></i> Logout
                                    </button>
                                </form>

                            </div>
                        </li>
                    @else
                        {{-- TOMBOL LOGIN (untuk tamu) --}}
                        <li class="nav-item">
                            <a class="nav-link btn btn-primary text-white px-3 rounded-pill btn-sm ms-2" 
                               href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    {{-- KONTEN HALAMAN --}}
    <main class="py-4">
        @yield('content')
    </main>

    {{-- JAVASCRIPT BOOTSTRAP --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>