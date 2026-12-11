
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="theme-color" content="#168653">
    <meta name="description" content="Sistem Informasi Buku Tamu Kementerian Kesehatan Republik Indonesia">

    <title>@yield('title', 'Dashboard | Buku Tamu Kemenkes')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="{{ asset('dist/admin/css/adminlte.css') }}">

    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('dist/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dist/admin/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">

    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('dist/admin/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dist/admin/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary: #168653;
            --primary-dark: #106b42;
            --primary-light: #eaf5ef;
            --background: #f4f8f6;
            --text: #34483d;
            --muted: #84928a;
            --border: #edf1ee;
        }

        * {
            font-family: 'Nunito', sans-serif;
        }

        body {
            background: var(--background);
            color: var(--text);
            font-size: 14px;
            -webkit-font-smoothing: antialiased;
        }

        /* =================================
           NAVBAR
        ================================= */

        .main-header {
            border-bottom: 1px solid var(--border);
            box-shadow: 0 2px 12px rgba(30, 70, 45, .04);
        }

        .navbar-white {
            background: #fff;
        }

        .main-header .container-fluid {
            padding-left: 25px;
            padding-right: 25px;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            padding: 8px 0;
            margin-right: 35px;
        }

        .navbar-brand img {
            width: 190px;
            max-height: 55px;
            object-fit: contain;
            object-position: left center;
        }

        .navbar-nav .nav-link {
            color: #66756c !important;
            font-weight: 700;
            font-size: 14px;
            padding: 12px 17px !important;
            margin: 0 3px;
            border-radius: 8px;
            transition: all .2s ease;
        }

        .navbar-nav .nav-link:hover {
            color: var(--primary) !important;
            background: var(--primary-light);
        }

        .navbar-nav .nav-link.active {
            color: var(--primary) !important;
            background: var(--primary-light);
            font-weight: 800;
        }

        .navbar-toggler {
            border: 1px solid var(--border);
            border-radius: 8px;
        }

        /* User menu */

        .user-nav {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .user-nav .nav-link {
            padding: 9px 13px !important;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--text) !important;
            background: #f8faf9;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            background: var(--primary-light);
            color: var(--primary);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .logout-link {
            color: #dc3545 !important;
        }

        .logout-link:hover {
            background: #fff0f0 !important;
            color: #bd2130 !important;
        }

        /* =================================
           CONTENT
        ================================= */

        .content-wrapper {
            background: var(--background);
        }

        .content-header {
            padding: 20px 0 10px;
        }

        .content {
            padding-bottom: 25px;
        }

        .content-header h1 {
            color: #253b30;
            font-size: 23px;
            font-weight: 800;
        }

        /* Global card */

        .card {
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(30, 70, 45, .04);
            overflow: hidden;
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid var(--border);
        }

        .card-title {
            color: #34483d;
            font-weight: 800;
        }

        /* Buttons */

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .btn-success {
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-success:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        /* Form */

        .form-control {
            border-color: #e1eae4;
            border-radius: 7px;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 .15rem rgba(22, 134, 83, .12);
        }

        label {
            font-weight: 700;
            color: #46584d;
        }

        /* Select2 */

        .select2-container--bootstrap4 .select2-selection {
            border-color: #e1eae4;
            border-radius: 7px;
        }

        /* Tables */

        table.dataTable {
            border-collapse: collapse !important;
        }

        .table thead th {
            background: #f7faf8;
            color: #526258;
            font-weight: 800;
            border-bottom: 1px solid var(--border);
        }

        /* SweetAlert */

        .swal2-popup {
            border-radius: 14px !important;
            font-family: 'Nunito', sans-serif !important;
        }

        .swal2-confirm {
            background: var(--primary) !important;
            border-radius: 7px !important;
        }

        /* =================================
           FOOTER
        ================================= */

        .main-footer {
            background: #fff;
            border-top: 1px solid var(--border);
            padding: 17px 25px;
            color: #84928a;
            font-size: 12px;
        }

        .main-footer strong {
            color: var(--primary);
            font-weight: 800;
        }

        .main-footer a {
            color: var(--primary);
            font-weight: 700;
        }

        /* =================================
           RESPONSIVE
        ================================= */

        @media(max-width: 767px) {

            .main-header .container-fluid {
                padding-left: 15px;
                padding-right: 15px;
            }

            .navbar-brand {
                margin-right: 10px;
            }

            .navbar-brand img {
                width: 150px;
            }

            .navbar-nav .nav-link {
                margin: 3px 0;
            }

            .user-nav {
                display: flex;
                flex-direction: row;
                margin-top: 10px;
                padding-bottom: 10px;
            }

            .content-header h1 {
                font-size: 19px;
            }

            .main-footer {
                padding: 15px;
            }
        }
    </style>

    @yield('css')

</head>

<body class="hold-transition layout-top-nav">

    <div class="wrapper">

        <!-- NAVBAR -->
        <nav class="main-header navbar navbar-expand-md navbar-white navbar-light">

            <div class="container-fluid">

                <!-- Logo -->
                <a href="{{ route('dashboard') }}" class="navbar-brand">
                    <img src="{{ asset('dist/admin/img/logo-kemenkes.png') }}"
                        alt="Logo Kementerian Kesehatan">
                </a>

                <!-- Mobile Toggle -->
                <button class="navbar-toggler order-1"
                    type="button"
                    data-toggle="collapse"
                    data-target="#navbarCollapse"
                    aria-controls="navbarCollapse"
                    aria-expanded="false"
                    aria-label="Toggle navigation">

                    <span class="navbar-toggler-icon"></span>

                </button>

                <!-- MENU -->
                <div class="collapse navbar-collapse order-3" id="navbarCollapse">

                    <ul class="navbar-nav">

                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}"
                                class="nav-link {{ request()->is('dashboard*') ? 'active' : '' }}">

                                <i class="fas fa-home mr-1"></i>
                                Beranda

                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('tamu.show') }}"
                                class="nav-link {{ request()->is('tamu*') ? 'active' : '' }}">

                                <i class="fas fa-users mr-1"></i>
                                Tamu

                            </a>
                        </li>

                        @if (Auth::user()->role_id == 1)

                            <li class="nav-item">
                                <a href="{{ route('user.show') }}"
                                    class="nav-link {{ request()->is('user*') ? 'active' : '' }}">

                                    <i class="fas fa-user-cog mr-1"></i>
                                    Pengguna

                                </a>
                            </li>

                        @elseif (Auth::user()->role_id != 2)

                            <li class="nav-item">
                                <a href="{{ route('pegawai.show') }}"
                                    class="nav-link {{ request()->is('pegawai*') ? 'active' : '' }}">

                                    <i class="fas fa-id-card mr-1"></i>
                                    Pegawai

                                </a>
                            </li>

                        @endif

                    </ul>

                    <!-- USER MENU -->
                    <ul class="navbar-nav ml-auto user-nav">

                        <li class="nav-item">
                            <a class="nav-link user-profile"
                                href="{{ route('user.detail', Auth::user()->id) }}"
                                title="Profil Pengguna">

                                <span class="user-avatar">
                                    <i class="fas fa-user"></i>
                                </span>

                                <span>
                                    {{ Auth::user()->username }}
                                </span>

                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link logout-link"
                                href="{{ route('keluar') }}"
                                title="Keluar dari aplikasi">

                                <i class="fas fa-sign-out-alt mr-1"></i>
                                Keluar

                            </a>
                        </li>

                    </ul>

                </div>

            </div>

        </nav>
        <!-- /.NAVBAR -->


        <!-- CONTENT -->
        @yield('content')
        <!-- /.CONTENT -->


        <!-- FOOTER -->
        <footer class="main-footer">

            <div class="float-right d-none d-sm-inline">
                <span>Versi 1.0</span>
            </div>

            <strong>
                Copyright &copy; {{ date('Y') }}
                <a href="#">Biro Umum</a>.
            </strong>

            <span>
                Kementerian Kesehatan Republik Indonesia
            </span>

        </footer>
        <!-- /.FOOTER -->

    </div>


    <!-- =================================
         JAVASCRIPT LIBRARIES
    ================================= -->

    <!-- jQuery -->
    <script src="{{ asset('dist/admin/plugins/jquery/jquery.min.js') }}"></script>

    <!-- Bootstrap -->
    <script src="{{ asset('dist/admin/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- AdminLTE -->
    <script src="{{ asset('dist/admin/js/adminlte.min.js') }}"></script>

    <!-- DataTables -->
    <script src="{{ asset('dist/admin/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('dist/admin/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('dist/admin/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('dist/admin/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>

    <!-- Select2 -->
    <script src="{{ asset('dist/admin/plugins/select2/js/select2.full.min.js') }}"></script>

    <!-- Chart.js -->
    <script src="{{ asset('dist/admin/plugins/chart.js/Chart.min.js') }}"></script>


    <!-- PAGE JAVASCRIPT -->
    @yield('js')


    <!-- GLOBAL JAVASCRIPT -->
    <script>

        $(document).ready(function() {

            // DataTables
            if ($('#table').length && !$.fn.DataTable.isDataTable('#table')) {

                $('#table').DataTable({

                    responsive: true,
                    lengthChange: true,
                    autoWidth: false,
                    info: true,
                    paging: true,
                    searching: true,

                    language: {
                        emptyTable: "Tidak ada data tersedia",
                        info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                        infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                        infoFiltered: "(difilter dari _MAX_ total data)",
                        lengthMenu: "Tampilkan _MENU_ data",
                        loadingRecords: "Memuat data...",
                        processing: "Memproses...",
                        search: "Cari:",
                        zeroRecords: "Data tidak ditemukan",
                        paginate: {
                            first: "Pertama",
                            last: "Terakhir",
                            next: "Selanjutnya",
                            previous: "Sebelumnya"
                        }
                    }

                });

            }


            // Select2
            if ($.fn.select2) {

                $('.select2').each(function() {

                    if (!$(this).hasClass('select2-hidden-accessible')) {
                        $(this).select2({
                            theme: 'bootstrap4',
                            width: '100%'
                        });
                    }

                });

            }


            // Waktu Live
            function updateTimestamp() {

                if ($('#timestamp').length) {

                    $.ajax({
                        url: "{{ route('dashboard.time') }}",
                        type: 'GET',
                        cache: false,

                        success: function(response) {
                            $('#timestamp').html(response);
                        }

                    });

                }

            }

            updateTimestamp();

            setInterval(updateTimestamp, 1000);

        });

    </script>

</body>
</html>
