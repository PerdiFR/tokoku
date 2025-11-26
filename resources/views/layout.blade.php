<link rel="stylesheet" href="{{ asset('assets/css/skins/reverse.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/skins/reverse.css.map') }}">

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>@yield('title')</title>

    <link rel="icon" type="image/x-icon" href="{{asset('assets/img/favicon.png')}}">

    <!-- General CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css">

    <!-- DataTables (Conditional) -->
    @if(
        (Request::path() === '/' && Auth::user()->role_id == 1) ||
        in_array(Request::path(), ['menu_produk', 'produk_terjual', 'bukti_pembayaran', 'extract_screenshots'])
    )
        <link rel="stylesheet" href="{{asset('assets/datatables.net-bs4/css/dataTables.bootstrap4.min.css')}}">
        <link rel="stylesheet" href="{{asset('assets/datatables.net-select-bs4/css/select.bootstrap4.min.css')}}">
    @endif

    <!-- Sweetalert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Template CSS -->
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/components.css')}}">

    <!-- Midtrans -->
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{config('midtrans.client_key')}}"></script>
</head>

<body>
<div id="app">
    <div class="main-wrapper">

        {{-- Navbar --}}
        <div class="navbar-bg"></div>
        <nav class="navbar navbar-expand-lg main-navbar">
            <form class="form-inline mr-auto">
                <ul class="navbar-nav mr-3">
                    <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars"></i></a></li>
                </ul>
            </form>
            <ul class="navbar-nav navbar-right">
                <li class="dropdown">
                    <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                        <img alt="image" src="{{ asset('assets/img/avatar/' . session('profile_picture'))}}" class="rounded-circle mr-1">
                        <div class="d-sm-none d-lg-inline-block">
                            Hi, {{ Auth::user()->name ?: Auth::user()->email }}
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a href="#" data-toggle="modal" data-target="#exampleModal" class="dropdown-item has-icon text-danger">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </div>
                </li>
            </ul>
        </nav>

        {{-- Sidebar --}}
        <div class="main-sidebar sidebar-style-2">
            <aside id="sidebar-wrapper">

                <div class="sidebar-brand">
                    <a href="{{url('/landing')}}">Tokoku</a>
                </div>

                <div class="sidebar-brand sidebar-brand-sm">
                    <a href="{{url('/landing')}}">TK</a>
                </div>

                <ul class="sidebar-menu">

                    {{-- Header --}}
                    <li class="menu-header">
                        {{ Auth::user()->role_id == 1 ? 'Dashboard' : 'Profile' }}
                    </li>

                    {{-- Dashboard / Profile --}}
                    <li class="nav-item {{ Request::path() == '/' || Request::is('profile_customer/*') ? 'active' : '' }}">
                        <a href="{{ Auth::user()->role_id == 1 ? url('/') : url('profile_customer/' . Session::get('id')) }}" class="nav-link">
                            <i class="bi {{ Auth::user()->role_id == 1 ? 'bi-speedometer' : 'bi-person-fill' }} pl-3"></i>
                            <span>{{ Auth::user()->role_id == 1 ? 'Dashboard' : 'Profile' }}</span>
                        </a>
                    </li>

                    {{-- Produk --}}
                    <li class="menu-header">Produk</li>
                    <li class="nav-item {{ Request::is('menu_produk*') || Request::is('beli*') || Request::is('metode_pembayaran*') ? 'active' : '' }}">
                        <a href="{{url('/menu_produk')}}" class="nav-link">
                            <i class="bi bi-cart-fill pl-3"></i><span>Menu Produk</span>
                        </a>
                    </li>

                    @if(Auth::user()->role_id == 1)
                        <li class="nav-item {{ Request::is('produk_terjual') ? 'active' : '' }}">
                            <a href="{{url('produk_terjual')}}" class="nav-link">
                                <i class="bi bi-cart-dash-fill pl-3"></i><span>Produk Terjual</span>
                            </a>
                        </li>
                    @endif

                    {{-- Pembayaran --}}
                    @if(Auth::user()->role_id == 2)
                        <li class="menu-header">Pembayaran</li>
                        <li class="nav-item {{ Request::is('bukti_pembayaran') ? 'active' : '' }}">
                            <a href="{{url('bukti_pembayaran')}}" class="nav-link">
                                <i class="bi bi-credit-card-fill pl-3"></i><span>Bukti Pembayaran</span>
                            </a>
                        </li>
                    @endif

                    {{-- Pengaturan --}}
                    <li class="menu-header">Pengaturan</li>
                    <li class="nav-item {{ Request::is('ganti_password') ? 'active' : '' }}">
                        <a href="{{url('ganti_password')}}" class="nav-link">
                            <i class="bi bi-shield-lock-fill pl-3"></i><span>Ganti Password</span>
                        </a>
                    </li>

                    @if(Auth::user()->role_id == 1)
                        <li class="nav-item {{ Request::is('extract_screenshots') ? 'active' : '' }}">
                            <a href="{{url('extract_screenshots')}}" class="nav-link">
                                <i class="bi bi-file-zip-fill pl-3"></i><span>Extract Screenshots</span>
                            </a>
                        </li>
                    @endif

                </ul>
            </aside>
        </div>

        {{-- Main Content --}}
        <div class="main-content">
            <section class="section mt-4">
                <div class="section-body">
                    @yield('content')
                </div>
            </section>
        </div>

    </div>
</div>

{{-- Logout Modal --}}
<div class="modal fade" id="exampleModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Logout</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin keluar?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <a href="{{ url('logout') }}" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
<script src="{{asset('assets/js/stisla.js')}}"></script>
<script src="{{asset('assets/js/scripts.js')}}"></script>
<script src="{{asset('assets/js/custom.js')}}"></script>

{{-- Conditional Scripts --}}
@if(
    (Request::path() === '/' && Auth::user()->role_id == 1) ||
    in_array(Request::path(), ['menu_produk','produk_terjual','bukti_pembayaran','extract_screenshots'])
)
    <script src="{{asset('assets/datatables/media/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('assets/datatables.net-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
@endif

</body>
</html>
    <script>
        function showLoginAlert() {
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian',
                text: 'Silakan masuk terlebih dahulu untuk melanjutkan.',
                confirmButtonText: 'OK'
            });
        }
    </script>
