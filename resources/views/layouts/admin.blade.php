<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'Admin Panel') — Orca Daily</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('asset/img/LOGO ORCA DAILY.jpg') }}">

    <link href="{{ asset('sb-admin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="{{ asset('sb-admin/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <style>
        :root {
            --orca-emerald: #0F5132;
            --orca-emerald-dark: #0B3B24;
            --orca-lime: #B8F26B;
            --orca-mint: #E8F5EE;
            --orca-surface: #F4FBF8;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--orca-surface);
            color: #1F2937;
        }

        h1,
        h2,
        h3,
        .h3,
        .sidebar-brand-text {
            font-family: 'Bricolage Grotesque', 'Plus Jakarta Sans', sans-serif;
        }

        .sidebar.orca-sidebar {
            background: linear-gradient(180deg, var(--orca-emerald) 0%, var(--orca-emerald-dark) 100%);
        }

        @media (min-width: 768px) {
            .sidebar.orca-sidebar:not(.toggled) {
                width: 265px !important;
                min-width: 265px !important;
            }
        }

        .orca-sidebar .sidebar-brand {
            padding: 1.15rem 1rem;
            height: auto;
        }

        .orca-sidebar .sidebar-heading {
            color: #CFEFE0;
            font-size: 0.7rem;
            letter-spacing: 0.06em;
            padding: 0 1rem;
            margin-top: 0.25rem;
        }

        .orca-sidebar .nav-item .nav-link {
            display: flex;
            align-items: center;
            color: rgba(255, 255, 255, 0.9);
            border-radius: 12px;
            margin: 0 12px 4px;
            padding: 10px 16px;
            font-size: 0.875rem;
            white-space: nowrap;
            width: auto !important;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .orca-sidebar .nav-item .nav-link i {
            width: 20px;
            text-align: center;
            margin-right: 10px;
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        .orca-sidebar .nav-item .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #ffffff;
        }

        .orca-sidebar .nav-item.active .nav-link {
            background-color: #B8F16E;
            color: #0B3822;
            font-weight: 600;
            border-radius: 12px;
        }

        .orca-sidebar .nav-item.active .nav-link i {
            color: #0B3822;
        }

        .orca-sidebar hr.sidebar-divider {
            border-top: 1px solid rgba(255, 255, 255, 0.14);
        }

        #content-wrapper {
            background-color: var(--orca-surface);
        }

        .btn-primary {
            background-color: var(--orca-emerald);
            border-color: var(--orca-emerald);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: var(--orca-emerald-dark);
            border-color: var(--orca-emerald-dark);
        }

        .text-primary {
            color: var(--orca-emerald) !important;
        }

        .border-left-primary {
            border-left-color: var(--orca-emerald) !important;
        }

        .card {
            border: 1px solid #E5E7EB;
            border-radius: 0.85rem;
        }

        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #E5E7EB;
            border-top-left-radius: 0.85rem !important;
            border-top-right-radius: 0.85rem !important;
        }

        .page-item.active .page-link {
            background-color: var(--orca-emerald);
            border-color: var(--orca-emerald);
        }

        .page-link {
            color: var(--orca-emerald);
        }
    </style>
    @stack('styles')
</head>

<body id="page-top">
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav orca-sidebar sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-start"
                href="{{ route('admin.dashboard') }}">
                <img src="{{ asset('asset/img/LOGO ORCA DAILY.jpg') }}" alt="Logo Orca Daily"
                    style="width: 38px; height: 38px; border-radius: 50%; object-fit: cover; flex-shrink: 0;">
                <div class="sidebar-brand-text mx-2 text-left">
                    Orca Daily
                    <small class="d-block font-weight-normal" style="font-size: 0.68rem; color: #CFEFE0;">Panel Admin
                        UMKM</small>
                </div>
            </a>

            <hr class="sidebar-divider my-1">

            <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard Overview</span>
                </a>
            </li>

            <hr class="sidebar-divider">
            <div class="sidebar-heading">Master Data</div>

            <li class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.users.index') }}">
                    <i class="fas fa-fw fa-users"></i>
                    <span>Manajemen User</span>
                </a>
            </li>

            <li class="nav-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.products.index') }}">
                    <i class="fas fa-fw fa-box"></i>
                    <span>Kategori &amp; Produk</span>
                </a>
            </li>
            <hr class="sidebar-divider">
            <div class="sidebar-heading">Transaksi</div>

            <li class="nav-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.orders.index') }}">
                    <i class="fas fa-fw fa-shopping-cart"></i>
                    <span>Pesanan &amp; Invoice</span>
                </a>
            </li>
            <li class="nav-item {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.payments.index') }}">
                    <i class="fas fa-fw fa-credit-card"></i>
                    <span>Konfirmasi Pembayaran</span>
                </a>
            </li>

            <hr class="sidebar-divider">
            <div class="sidebar-heading">Promosi &amp; Ulasan</div>

            <li class="nav-item {{ request()->routeIs('admin.promotions.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.promotions.index') }}">
                    <i class="fas fa-fw fa-bolt"></i>
                    <span>Promo &amp; Flash Sale</span>
                </a>
            </li>
            <li class="nav-item {{ request()->routeIs('admin.vouchers.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.vouchers.index') }}">
                    <i class="fas fa-fw fa-ticket-alt"></i>
                    <span>Kode Voucher</span>
                </a>
            </li>
            <li class="nav-item {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.reviews.index') }}">
                    <i class="fas fa-fw fa-star"></i>
                    <span>Moderasi Ulasan</span>
                </a>
            </li>

            <hr class="sidebar-divider">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('home') }}">
                    <i class="fas fa-fw fa-store"></i>
                    <span>Lihat Toko Depan</span>
                </a>
            </li>

            <div class="text-center d-none d-md-inline mt-3">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>
        <!-- End of Sidebar -->

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top border-bottom">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3 text-primary">
                        <i class="fa fa-bars"></i>
                    </button>

                    <span class="d-none d-sm-inline-block font-weight-bold text-gray-700 small">
                        Operasional Harian Orca Daily Batam
                    </span>

                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item d-flex align-items-center mr-2">
                            <a href="{{ route('promo.index') }}"
                                class="btn btn-sm btn-outline-success rounded-pill px-3" target="_blank">
                                <i class="fas fa-bolt fa-sm mr-1"></i> Halaman Promo
                            </a>
                        </li>
                        <div class="topbar-divider d-none d-sm-block"></div>
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-700 small font-weight-bold">
                                    {{ auth()->user()->name }} (Admin)
                                </span>
                                <img class="img-profile rounded-circle"
                                    src="{{ asset('sb-admin/img/undraw_profile.svg') }}">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="{{ route('admin.users.show', auth()->id()) }}">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i> Profil Saya
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Logout
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>
                <!-- End of Topbar -->

                <div class="container-fluid">
                    @yield('content')
                </div>

            </div>

            <footer class="sticky-footer bg-white border-top">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; UMKM Orca Daily Batam {{ date('Y') }}</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Logout Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Yakin ingin keluar?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Klik tombol "Logout" di bawah untuk mengakhiri sesi admin Anda.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('sb-admin/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('sb-admin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('sb-admin/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('sb-admin/js/sb-admin-2.min.js') }}"></script>
    @stack('scripts')
</body>

</html>