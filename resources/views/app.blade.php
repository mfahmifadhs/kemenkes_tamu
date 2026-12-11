<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="theme-color" content="#168653">
    <meta name="description" content="Sistem Informasi Buku Tamu Kementerian Kesehatan Republik Indonesia">

    <title>@yield('title', 'Buku Tamu | Kementerian Kesehatan')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=nunito:400,500,600,700,800&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="{{ asset('dist/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Main CSS -->
    <link href="{{ asset('dist/css/main.css') }}" rel="stylesheet">

    <!-- Select2 -->
    <link href="{{ asset('dist/admin/plugins/select2/css/select2.min.css') }}" rel="stylesheet">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * {
            font-family: 'Nunito', sans-serif;
        }

        html,
        body {
            width: 100%;
            height: 100%;
            min-height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        body {
            background: #f4f8f6;
            color: #34483d;
            -webkit-font-smoothing: antialiased;
        }

        main {
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        /* Global color */
        :root {
            --primary: #168653;
            --primary-dark: #106b42;
            --background: #f4f8f6;
            --text: #34483d;
            --muted: #84928a;
        }

        /* Button */
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        /* Input */
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 .15rem rgba(22, 134, 83, .12);
        }

        /* Links */
        a {
            transition: .2s ease;
        }

        /* SweetAlert */
        .swal2-popup {
            border-radius: 15px !important;
            font-family: 'Nunito', sans-serif !important;
        }

        .swal2-confirm {
            background-color: var(--primary) !important;
            border-radius: 7px !important;
        }

        .swal2-cancel {
            border-radius: 7px !important;
        }

        /* Responsive */
        @media(max-width: 767px) {
            body {
                font-size: 14px;
            }
        }
    </style>

    @yield('css')
</head>

<body>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- jQuery -->
    <script src="{{ asset('dist/plugins/jquery/jquery.min.js') }}"></script>

    <!-- Bootstrap -->
    <script src="{{ asset('dist/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Select2 -->
    <script src="{{ asset('dist/admin/plugins/select2/js/select2.full.min.js') }}"></script>

    <!-- Session Notification -->
    @if (Session::has('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: @json(Session::get('success')),
            confirmButtonText: 'OK'
        });
    </script>
    @elseif (Session::has('pending'))
    <script>
        Swal.fire({
            icon: 'warning',
            title: @json(Session::get('pending')),
            confirmButtonText: 'OK'
        });
    </script>
    @elseif (Session::has('failed'))
    <script>
        Swal.fire({
            icon: 'error',
            title: @json(Session::get('failed')),
            confirmButtonText: 'OK'
        });
    </script>
    @endif

    <!-- Page JavaScript -->
    @yield('js')

</body>

</html>
