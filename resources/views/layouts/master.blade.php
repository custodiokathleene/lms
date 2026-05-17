<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('APP-TITLE') | {{ env('APP_NAME') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('dist/img/AdminLTELogo.png') }}">

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">

    <!-- Data Table -->
    <link rel="stylesheet" href="{{ asset('plugins/data-table/css/bootstrap-table.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/data-table/css/bootstrap-table-filter-control.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/data-table/css/bootstrap-table-fixed-columns.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/data-table/css/bootstrap-table-page-jump-to.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/data-table/css/bootstrap-table-sticky-header.css') }}">

    <!-- Toastr -->
    <link rel="stylesheet" href="{{ asset('plugins/toastr/toastr.min.css') }}">

    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.css') }}">

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="{{ asset('plugins/sweetalert2/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.css') }}">

    <!-- Bootstrap Fileinput -->
    <link rel="stylesheet" href="{{ asset('plugins/bootstrap-fileinput/css/fileinput.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">

    <style>
        /* ==============================
       PROFESSIONAL TEAL THEME
    ============================== */

        :root {
            --primary-teal: #0f766e;
            --teal-light: #14b8a6;
            --teal-soft: #0d9488;
            --dark-bg: #0f172a;
            --card-bg: #1e293b;
            --text-soft: #cbd5e1;
            --border-soft: rgba(255, 255, 255, 0.05);
        }

        body {
            background-color: var(--dark-bg);
        }

        /* NAVBAR */
        .main-header {
            background: linear-gradient(90deg, #0f766e, #0d9488);
            border-bottom: none;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.2);
        }

        .main-header .nav-link {
            color: #fff !important;
            transition: 0.3s ease;
        }

        .main-header .nav-link:hover {
            color: #e0f2f1 !important;
            transform: scale(1.05);
        }

        /* SIDEBAR */
        .main-sidebar {
            background-color: #0f172a;
        }

        .brand-link {
            background-color: #0f766e;
            border-bottom: 1px solid var(--border-soft);
            text-align: center;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .brand-link .brand-text {
            font-size: 1.1rem;
        }

        .nav-sidebar .nav-link {
            color: var(--text-soft);
            border-radius: 8px;
            margin: 4px 10px;
            transition: all 0.2s ease-in-out;
        }

        .nav-sidebar .nav-link:hover {
            background-color: rgba(20, 184, 166, 0.15);
            color: #fff;
        }

        .nav-sidebar .nav-link.active {
            background: linear-gradient(90deg, #0f766e, #14b8a6);
            color: #fff;
            box-shadow: 0 0 10px rgba(20, 184, 166, 0.4);
        }

        .nav-header {
            color: #94a3b8 !important;
            font-size: 0.75rem;
            letter-spacing: 1px;
        }

        /* CONTENT AREA */
        .content-wrapper {
            background-color: #0f172a;
        }

        /* CARDS */
        .card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border-soft);
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .card-title {
            color: #ffffff;
        }

        .card-body {
            color: var(--text-soft);
        }

        /* BREADCRUMB */
        .breadcrumb {
            background: transparent;
        }

        .breadcrumb-item a {
            color: var(--teal-light);
        }

        /* BUTTONS */
        .btn-primary {
            background: linear-gradient(90deg, #0f766e, #14b8a6);
            border: none;
            border-radius: 8px;
        }

        .btn-primary:hover {
            background: linear-gradient(90deg, #0d9488, #2dd4bf);
        }

        /* TABLE IMPROVEMENT */
        .table {
            color: var(--text-soft);
        }

        .table thead th {
            border-bottom: 1px solid var(--border-soft);
            color: #ffffff;
        }

        .table td {
            border-color: var(--border-soft);
        }

        /* FOOTER */
        .main-footer {
            background-color: #0f172a;
            border-top: 1px solid var(--border-soft);
            color: #94a3b8;
        }

        /* Smooth transitions globally */
        * {
            transition: background 0.2s ease, color 0.2s ease;
        }
    </style>
    <style>
        /* ==============================
       FLOATING LAUNDRY BUBBLES
    ============================== */

        .content {
            min-height: 85vh;
            position: relative;
        }

        .bubble-container {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
            pointer-events: none;
        }

        .bubble {
            position: absolute;
            bottom: -150px;
            background: radial-gradient(circle at 30% 30%, rgba(255, 255, 255, 0.6), rgba(20, 184, 166, 0.1));
            border-radius: 50%;
            opacity: 0.15;
            animation: floatUp linear infinite;
        }

        /* Random sizes & positions */
        .bubble:nth-child(1) {
            left: 10%;
            width: 40px;
            height: 40px;
            animation-duration: 18s;
        }

        .bubble:nth-child(2) {
            left: 25%;
            width: 60px;
            height: 60px;
            animation-duration: 22s;
        }

        .bubble:nth-child(3) {
            left: 40%;
            width: 30px;
            height: 30px;
            animation-duration: 15s;
        }

        .bubble:nth-child(4) {
            left: 55%;
            width: 70px;
            height: 70px;
            animation-duration: 25s;
        }

        .bubble:nth-child(5) {
            left: 70%;
            width: 35px;
            height: 35px;
            animation-duration: 17s;
        }

        .bubble:nth-child(6) {
            left: 80%;
            width: 50px;
            height: 50px;
            animation-duration: 20s;
        }

        .bubble:nth-child(7) {
            left: 90%;
            width: 25px;
            height: 25px;
            animation-duration: 14s;
        }

        .bubble:nth-child(8) {
            left: 5%;
            width: 55px;
            height: 55px;
            animation-duration: 23s;
        }

        @keyframes floatUp {
            0% {
                transform: translateY(0) scale(1);
            }

            100% {
                transform: translateY(-120vh) scale(1.2);
            }
        }

        /* Make sure card stays above bubbles */
        .content-card {
            position: relative;
            z-index: 2;
            backdrop-filter: blur(6px);
        }
    </style>
    <style>
        /* ==============================
       GLASS CARD EFFECT (DARK MODE)
    ============================== */

        .card {
            background: rgba(30, 41, 59, 0.60) !important;
            /* semi transparent dark */
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.35);
        }

        .card-header {
            background: transparent !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .card-body {
            color: #e2e8f0;
        }

        /* Optional: Slight glow for premium feel */
        .card:hover {
            box-shadow: 0 10px 35px rgba(20, 184, 166, 0.15);
        }
    </style>
    @yield('APP-STYLES')

</head>

<body class="sidebar-mini layout-fixed control-sidebar-slide-open  layout-footer-fixed layout-navbar-fixed dark-mode">
    <!-- Site wrapper -->
    <div class="wrapper">
        <!-- Navbar -->
        @include('layouts.navbar')
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar elevation-4 sidebar-dark-teal sidebar-no-expand">
            <!-- Brand Logo -->
            <a href="#" class="brand-link">
                <i class="bi bi-droplet-half mr-2"></i> NORA LAUNDRY
            </a>

            <!-- Sidebar -->
            @if (auth()->user()->role == 'Admin')
                @include('admin.sidebar')
            @endif
            @if (auth()->user()->role == 'Staff')
                @include('staff.sidebar')
            @endif
            @if (auth()->user()->role == 'Owner')
                @include('owner.sidebar')
            @endif
            <!-- /.sidebar -->
        </aside>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>@yield('APP-TITLE')</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">@yield('APP-TITLE')</li>
                            </ol>
                        </div>
                    </div>
                </div><!-- /.container-fluid -->
            </section>

            <!-- Main content -->
            <section class="content position-relative overflow-hidden">

                <!-- Floating Bubbles Background -->
                <div class="bubble-container">
                    <span class="bubble"></span>
                    <span class="bubble"></span>
                    <span class="bubble"></span>
                    <span class="bubble"></span>
                    <span class="bubble"></span>
                    <span class="bubble"></span>
                    <span class="bubble"></span>
                    <span class="bubble"></span>
                </div>

                <!-- Default box -->
                <div class="card content-card">
                    <div class="card-header">
                        <h3 class="card-title">@yield('APP-SUBTITLE')</h3>
                    </div>
                    <div class="card-body">
                        @yield('APP-CONTENT')
                    </div>
                </div>

            </section>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->

        <footer class="main-footer">
            <div class="float-right d-none d-sm-block">
                <b>Version</b> 1.0.0
            </div>
            <strong>Copyright &copy; 2014-2021 <a href="#">{{ env('APP_NAME') }}</a>.</strong> All rights
            reserved.
        </footer>
    </div>
    <!-- ./wrapper -->

    <!-- jQuery -->
    <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
    <!-- Bootstrap 4 -->
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Data Table -->
    <script src="{{ asset('plugins/data-table/js/bootstrap-table.js') }}"></script>
    <script src="{{ asset('plugins/data-table/js/bootstrap-table-addrbar.js') }}"></script>
    <script src="{{ asset('plugins/data-table/js/bootstrap-table-auto-refresh.js') }}"></script>
    <script src="{{ asset('plugins/data-table/js/bootstrap-table-custom-view.js') }}"></script>
    <script src="{{ asset('plugins/data-table/js/bootstrap-table-defer-url.js') }}"></script>
    <script src="{{ asset('plugins/data-table/js/bootstrap-table-editable.js') }}"></script>
    <script src="{{ asset('plugins/data-table/js/bootstrap-table-export.js') }}"></script>
    <script src="{{ asset('plugins/data-table/js/bootstrap-table-filter-control.js') }}"></script>
    <script src="{{ asset('plugins/data-table/js/bootstrap-table-fixed-columns.js') }}"></script>
    <script src="{{ asset('plugins/data-table/js/bootstrap-table-mobile.js') }}"></script>
    <script src="{{ asset('plugins/data-table/js/bootstrap-table-multiple-sort.js') }}"></script>
    <script src="{{ asset('plugins/data-table/js/bootstrap-table-page-jump-to.js') }}"></script>
    <script src="{{ asset('plugins/data-table/js/bootstrap-table-pipeline.js') }}"></script>
    <script src="{{ asset('plugins/data-table/js/bootstrap-table-print.js') }}"></script>
    <script src="{{ asset('plugins/data-table/js/bootstrap-table-resizable.js') }}"></script>
    <script src="{{ asset('plugins/data-table/js/bootstrap-table-sticky-header.js') }}"></script>
    <script src="{{ asset('plugins/data-table/js/bootstrap-table-toolbar.js') }}"></script>
    <script src="{{ asset('plugins/data-table/js/utils.js') }}"></script>

    <!-- Toastr -->
    <script src="{{ asset('plugins/toastr/toastr.min.js') }}"></script>

    <!-- jquery-validation -->
    <script src="{{ asset('plugins/jquery-validation/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('plugins/jquery-validation/additional-methods.min.js') }}"></script>

    <!-- Select2 -->
    <script src="{{ asset('plugins/select2/js/select2.js') }}"></script>

    <!-- SweetAlert2 -->
    <script src="{{ asset('plugins/sweetalert2/sweetalert2.all.js') }}"></script>

    <!-- Bootstrap Fileinput -->
    <script src="{{ asset('plugins/bootstrap-fileinput/js/fileinput.min.js') }}"></script>
    <script src="{{ asset('plugins/bootstrap-fileinput/themes/fa5/theme.min.js') }}"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            // CSRF token setup for AJAX requests
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            toastr.options = {
                closeButton: true,
                progressBar: true,
                positionClass: 'toast-top-right',
                timeOut: 5000
            };

            $('#signOut').click(function(event) {
                event.preventDefault();

                $.ajax({
                    method: 'POST',
                    url: '{{ route('logout') }}',
                    dataType: 'JSON',
                    cache: false,
                    success: function(response) {
                        toastr.success(response.message);
                        location.href = "{{ route('signIn') }}";
                    },
                    error: function(xhr) {
                        let message = 'Unable to logout.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        toastr.error(message);
                    }
                });
            });
        });
    </script>
    @yield('APP-SCRIPT')
</body>

</html>
