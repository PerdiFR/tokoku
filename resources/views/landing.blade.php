<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tokoku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #ffffff;
        }

        .navbar-custom {
            background: linear-gradient(to right, #ff0101, #FFD700);
        }

        .sidebar {
            height: 100vh;
            background-color: #f8f9fa;
            padding: 20px;
            border-right: 1px solid #ddd;
        }

        .product-card:hover {
            transform: scale(1.03);
            transition: 0.3s;
            cursor: pointer;
        }

        .search-box {
            width: 55%;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-custom shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand text-white fw-bold" href="{{ url('/') }}">
                Tokoku
            </a>

            <form class="mx-auto search-box d-none d-md-block">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Cari barang...">
                    <button class="btn btn-light"><i class="bi bi-search"></i></button>
                </div>
            </form>

            <div>
                <a href="#" class="text-white me-3 fs-5"><i class="bi bi-cart3"></i></a>

                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-light">Dashboard</a>
                @else
                    <a href="{{ url('/login') }}" class="btn btn-light">Masuk</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">

            <!-- SIDEBAR -->
            @auth
                <div class="col-md-2 sidebar">
                    <h5 class="fw-bold mb-4">Menu</h5>

                    <p><strong>👤 Profil</strong><br>
                        {{ Auth::user()->name }} <br>
                        {{ Auth::user()->email }}
                    </p>
                    <hr>

                    <p><strong>🛒 Keranjang</strong><br>
                    {{-- {{ $keranjang->count() ?? 0 }} barang --}}
                    </p>
                    <hr>

                    <p><strong>📦 Pesanan</strong><br>
                        {{-- {{ $pesanan->count() ?? 0 }} pesanan --}}
                    </p>
                </div>
            @endauth


            <!-- MAIN CONTENT -->
            <div class="@auth col-md-10 @else col-md-12 @endauth">

                <!-- BANNER -->
                <div id="carouselPromo" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="{{ asset('assets/banner1.jpg') }}" class="d-block w-100" height="380">
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('assets/banner2.jpg') }}" class="d-block w-100" height="380">
                        </div>
                    </div>
                </div>

                {{-- <!-- FLASH SALE -->
                <div class="container mt-5">
                    <h4 class="fw-bold mb-3">Flash Sale</h4>
                    < class="row">
                        @forelse($produk as $item)
                                    <img src="{{ asset('images/'.$item->gambar) }}" class="card-img-top" height="140"
                                        style="object-fit: cover;">

                                    <div class="card-body p-2">
                                        <h6 class="card-title">{{ Str::limit($item->nama_produk, 30) }}</h6>
                                        <p class="text-danger fw-bold mb-1">Rp{{ number_format($item->harga, 0, ',', '.') }}</p>
                                        <small class="text-muted">Terjual {{ rand(10,200) }}</small>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-center">Belum ada produk tersedia.</p>
                        @endforelse
                    </div>
                </div> --}}

            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            &copy; 2024 Tokoku. All rights reserved.
        </div>
    </footer>
