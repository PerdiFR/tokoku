<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>@yield('title')</title>

    <link rel="icon" type="image/x-icon" href="{{asset('assets/img/favicon.png')}}">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
        integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css"
        integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">

    @if(Auth::check() && (Request::path() == '/' && Auth::user()->role_id == 1 || Request::path() == 'menu_produk' || Request::path() ==
    'produk_terjual' || Request::path() == 'bukti_pembayaran' || Request::path() == 'extract_screenshots'))
    <link rel="stylesheet" href="{{asset('assets/datatables.net-bs4/css/dataTables.bootstrap4.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/datatables.net-select-bs4/css/select.bootstrap4.min.css')}}">
    @endif

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/components.css')}}">

    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{config('midtrans.client_key')}}">
    </script>
</head>

<style>
    body { overflow-x: hidden; }

    /* --- SIDEBAR STYLE (GRADASI BIRU - HIJAU) --- */
    #sidebar-wrapper {
        position: fixed; top: 0; left: 0; height: 100vh; width: 250px;
        /* Gradasi Biru Laut ke Hijau Tosca */
        background: linear-gradient(180deg, #0052D4 0%, #20BDFF 50%, #51e2f5 100%);
        color: white; transition: all 0.3s ease;
        overflow-y: auto; box-shadow: 3px 0 10px rgba(0,0,0,0.2); z-index: 999;
    }
    #sidebar-wrapper.collapsed { left: -250px; }

    .sidebar-brand {
        padding: 20px; font-size: 1.4rem; text-align: center;
        font-weight: bold;
        background: rgba(0, 0, 0, 0.1); /* Transparan */
    }
    .sidebar-brand a { color: white !important; text-decoration: none; }

    .sidebar-menu li {
        list-style: none; padding: 12px 20px;
        border-bottom: 1px solid rgba(255,255,255,0.15); /* Border lebih halus */
    }

    .sidebar-menu li a {
        color: #e3e3e3; /* Teks putih agak abu agar enak dilihat */
        display: flex; align-items: center;
        text-decoration: none; transition: 0.2s;
    }
    .sidebar-menu li a:hover {
        color: #ffffff;
        padding-left: 5px;
        text-shadow: 0 0 10px rgba(255,255,255,0.5);
    }
    .sidebar-menu i { margin-right: 10px; }

    /* Menu Header Style */
    .sidebar-menu li.menu-header {
        color: #d1f2ff;
        font-size: 11px;
        text-transform: uppercase;
        font-weight: bold;
        letter-spacing: 1px;
        padding-bottom: 5px;
    }

    /* Active State */
    .sidebar-menu li.nav-item.active > a {
        color: #fff;
        font-weight: 700;
    }

    /* Main Content Layout */
    .main-navbar { margin-left: 250px; transition: all 0.3s ease; }
    .main-navbar.collapsed { margin-left: 0; }

    .main-content { margin-left: 250px; padding: 20px; transition: all 0.3s ease; }
    .main-content.collapsed { margin-left: 0; }

    #sidebarToggle { cursor: pointer; }
</style>

<body>
    <div id="app">
        <div class="main-wrapper">
            <div class="navbar-bg"></div>

            <nav class="navbar navbar-expand-lg main-navbar">

                <a href="{{url('/')}}" class="navbar-brand sidebar-gone-hide font-weight-bold mr-3"
   style="font-size: 1.4rem; color: #0052D4;">
    Zenith Store
</a>

                <form class="form-inline mr-auto" action="{{ url('menu_produk') }}" method="GET">
                    <ul class="navbar-nav mr-3">
                        <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg" id="sidebarToggle"><i
                                    class="fas fa-bars"></i></a></li>
                    </ul>

                    <div class="search-element">
                        <div class="input-group">
                            <input class="form-control" type="search" placeholder="Cari Produk..." aria-label="Search" name="search" value="{{ request('search') }}" style="min-width: 250px; border-radius: 5px 0 0 5px;">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                            </div>
                        </div>
                    </div>
                </form>

                <ul class="navbar-nav navbar-right">
                    @guest
                        <li>
                            <a href="{{ route('login') }}" class="btn btn-light text-primary font-weight-bold">
                                <i class="fas fa-sign-in-alt mr-1"></i> Masuk
                            </a>
                        </li>
                    @else
                        <li class="dropdown"><a href="#" data-toggle="dropdown"
                                class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                                <img alt="image" src="{{ asset('assets/img/avatar/' . session('profile_picture'))}}"
                                    class="rounded-circle mr-1">
                                <div class="d-sm-none d-lg-inline-block">Hi, {{ (Auth::user()->name == "" ?
                                    Auth::user()->email : Auth::user()->name ) }}</div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right">
                                <div class="dropdown-title">Akun Saya</div>
                                <a href="{{ (Auth::user()->role_id == 1 ? url('/') : url('profile_customer/' . Session::get('id'))) }}"
                                    class="dropdown-item has-icon">
                                    <i class="far fa-user"></i> Profile
                                </a>

                                <div class="dropdown-divider"></div>

                                <a href="#" data-toggle="modal" data-target="#exampleModal"
                                    class="dropdown-item has-icon text-danger">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a>
                            </div>
                        </li>
                    @endguest
                </ul>
            </nav>

            <div class="main-sidebar sidebar-style-2">
                <aside id="sidebar-wrapper">

                    <div class="sidebar-brand text-left pl-4 pt-3 pb-2">
                        </div>

                    <ul class="sidebar-menu">
                        @auth
                            @if(Auth::user()->role_id == 1)
                                <li class="menu-header">Dashboard</li>
                                <li class="nav-item {{Request::path() == '/' ? 'active' : ''}}"><a
                                        href="{{ url('/') }}" class="nav-link">
                                        <i class="bi bi-speedometer pl-3"></i><span>Dashboard</span></a>
                                </li>
                            @endif
                        @endauth

                        <li class="menu-header">Produk</li>

                        <li class="nav-item @if(Request::path() == '/' || Request::path() == 'menu_produk'
                            || Request::path() == 'menu_produk/create'
                            || Request::segment(1) == 'beli'  || Request::segment(1) == 'metode_pembayaran'
                            || Request::segment(1) == 'menu_produk' ) active @endif">

                            <a href="{{ Auth::check() ? url('/menu_produk') : url('/') }}" class="nav-link">
                                <i class="bi bi-cart-fill pl-3"></i>
                                <span>{{ Auth::check() ? 'Menu Produk' : 'Lihat Produk' }}</span>
                            </a>
                        </li>

                        @auth
                            @if(Auth::user()->role_id == 1)
                                <li class="nav-item @if(Request::path() == 'produk_terjual') active @endif"> <a
                                        href="{{url('produk_terjual')}}" class="nav-link"><i
                                            class="bi bi-cart-dash-fill pl-3"></i>
                                    <span>Produk Terjual</span></a></li>

                                <li class="nav-item @if(Request::path() == 'extract_screenshots') active @endif">
                                    <a href="{{url('extract_screenshots')}}" class="nav-link"><i
                                            class="bi bi-file-zip-fill pl-3"></i>
                                    <span>Extract Screenshots</span></a>
                                </li>
                            @endif

                            @if(Auth::user()->role_id == 2)
                                <li class="menu-header">Transaksi</li>
                                <li class="nav-item @if(Request::path() == 'bukti_pembayaran') active @endif">
                                    <a href="{{url('bukti_pembayaran')}}" class="nav-link"><i
                                            class="bi bi-credit-card-fill pl-3"></i>
                                    <span>Bukti Pembayaran</span></a>
                                </li>
                            @endif

                            <li class="menu-header">Pengaturan</li>

                            <li class="nav-item @if(Request::path() == 'ganti_password') active @endif">
                                <a href="{{url('ganti_password')}}" class="nav-link"><i
                                        class="bi bi-shield-lock-fill pl-3"></i>
                                    <span>Ganti Password</span></a>
                            </li>
                        @endauth
                    </ul>
                </aside>
            </div>

            <div class="main-content">
                <section class="section mt-4">
                    <div class="section-body">
                        @yield('content')
                    </div>
                </section>
            </div>
        </div>
    </div>

    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Logout</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <a href="{{ url('logout') }}" class="btn btn-danger">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
        integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous">
    </script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
        integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.nicescroll/3.7.6/jquery.nicescroll.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
    <script src="{{asset('assets/js/stisla.js')}}"></script>

    @if(Auth::check() && (Request::path() == '/' && Auth::user()->role_id == 1 || Request::path() == 'menu_produk' || Request::path() ==
    'produk_terjual' || Request::path() == 'bukti_pembayaran' || Request::path() == 'extract_screenshots'))
    <script src="{{asset('assets/datatables/media/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('assets/datatables.net-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
    <script src="{{asset('assets/datatables.net-select-bs4/js/select.bootstrap4.min.js')}}"></script>
    @endif

    <script src="{{asset('assets/js/scripts.js')}}"></script>
    <script src="{{asset('assets/js/custom.js')}}"></script>

    @if(Auth::check() && (Request::path() == '/' && Auth::user()->role_id == 1 || Request::path() == 'menu_produk' || Request::path() ==
    'produk_terjual' || Request::path() == 'bukti_pembayaran' || Request::path() == 'extract_screenshots'))
    <script src="{{asset('assets/js/page/modules-datatables.js')}}"></script>
    @endif

    @if(Request::path() == 'ganti_password')
    <script>
        let password_baru = document.querySelector('#password_baru');
        let konfirmasi_password_baru = document.querySelector('#konfirmasi_password_baru');
        let lihat_password = document.querySelector('#lihat_password');

        lihat_password.addEventListener('click', function(){
            if(password_baru.type == 'password' && konfirmasi_password_baru.type == 'password'){
                    password_baru.type = 'text';
                    konfirmasi_password_baru.type = 'text';
            }else{
                password_baru.type = 'password';
                konfirmasi_password_baru.type = 'password';
            }
        })
    </script>

    @elseif(Request::path() == 'extract_screenshots')
    <script>
        let produk_id = document.getElementById('produk_id');
        let nama_produk = document.getElementById('nama_produk');

        function btnPilih(namaProduk, idProduk){
            nama_produk.value = namaProduk;
            produk_id.value = idProduk;
        }
    </script>
    @endif

    @if (isset($snapToken) && isset($pathId) && Request::path() ==
    "metode_pembayaran/{$pathId}")
    <script>
        document.getElementById("pay-button").onclick = function () {
            snap.pay("{{ $snapToken }}", {
                onSuccess: function (result) {
                    const Toast = Swal.mixin({
                            toast: true,
                            position: "top-end",
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true,
                            didOpen: (toast) => {
                                toast.onmouseenter = Swal.stopTimer;
                                toast.onmouseleave = Swal.resumeTimer;
                            }
                            });
                            Toast.fire({
                            icon: "success",
                            title: "Pembayaran midtrans telah berhasil pada order id {{ $orderIdProduk ?? '' }}."
                            });

                    setTimeout(() => {
                        window.location.href = "{{ url('bukti_pembayaran') }}";
                    }, 3000);
                },
                onPending: function (result) {
                    Swal.fire({
                        title: "Pending",
                        text: "Pembayaran Anda pending.",
                        icon: "warning"
                    });
                },
                onError: function (result) {
                    Swal.fire({
                        title: "Gagal",
                        text: "Pembayaran Anda gagal.",
                        icon: "error"
                    });
                },
            });
        };
    </script>
    @endif

    <script>
        const toggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar-wrapper');
        const navbar = document.querySelector('.main-navbar');
        const content = document.querySelector('.main-content');

        if(toggle){
            toggle.addEventListener('click', (e) => {
                e.preventDefault();
                sidebar.classList.toggle('collapsed');
                navbar.classList.toggle('collapsed');
                content.classList.toggle('collapsed');
            });
        }
    </script>
</body>
</html>
