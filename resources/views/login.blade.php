@extends('app')

@section('content')

@if (Session::has('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: @json(Session::get('success')),
        confirmButtonColor: '#168653'
    });
</script>
@elseif (Session::has('failed'))
<script>
    Swal.fire({
        icon: 'error',
        title: @json(Session::get('failed')),
        confirmButtonColor: '#168653'
    });
</script>
@endif

<style>
    body {
        background: #f4f8f6;
        font-family: 'Nunito', sans-serif;
    }

    .login-wrapper {
        width: 100%;
        height: 100vh;
        height: 100dvh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        overflow: hidden;
        background:
            radial-gradient(circle at top right, rgba(22, 134, 83, .08), transparent 35%),
            #f4f8f6;
    }

    .login-container {
        width: 100%;
        max-width: 1050px;
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 15px 50px rgba(22, 65, 45, .10);
    }

    .login-info {
        min-height: 570px;
        padding: 55px 45px;
        color: #fff;
        background: linear-gradient(145deg, #168653, #106b42);
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        overflow: hidden;
    }

    .login-info:before,
    .login-info:after {
        content: '';
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .07);
    }

    .login-info:before {
        width: 300px;
        height: 300px;
        right: -120px;
        top: -100px;
    }

    .login-info:after {
        width: 250px;
        height: 250px;
        left: -100px;
        bottom: -100px;
    }

    .login-info-content {
        position: relative;
        z-index: 2;
    }

    .login-logo {
        width: 230px;
        max-width: 100%;
        background: #fff;
        padding: 12px 18px;
        border-radius: 10px;
    }

    .login-info h1 {
        font-size: 32px;
        font-weight: 800;
        line-height: 1.4;
        margin-top: 65px;
    }

    .login-info p {
        color: rgba(255, 255, 255, .85);
        font-size: 15px;
        line-height: 1.8;
    }

    .login-feature {
        margin-top: 35px;
    }

    .login-feature-item {
        display: flex;
        align-items: center;
        margin-bottom: 18px;
        font-size: 14px;
    }

    .login-feature-item i {
        width: 35px;
        height: 35px;
        background: rgba(255, 255, 255, .15);
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
    }

    .login-form-wrapper {
        padding: 55px 55px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-height: 570px;
    }

    .login-heading {
        margin-bottom: 35px;
    }

    .login-heading h2 {
        color: #253b30;
        font-size: 26px;
        font-weight: 800;
    }

    .login-heading p {
        color: #84928a;
        font-size: 14px;
    }

    .form-label-custom {
        color: #34483d;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .login-input {
        height: 48px;
        border: 1px solid #e1eae4;
        border-radius: 9px;
        font-size: 14px;
        box-shadow: none !important;
    }

    .login-input:focus {
        border-color: #168653;
    }

    .input-group-text {
        background: #fff;
        border-color: #e1eae4;
        border-radius: 0 9px 9px 0;
        cursor: pointer;
    }

    .input-group .login-input {
        border-radius: 9px 0 0 9px;
    }

    .btn-login {
        height: 49px;
        background: #168653;
        color: #fff;
        border-radius: 9px;
        font-size: 14px;
        font-weight: 700;
        border: none;
        transition: .2s;
    }

    .btn-login:hover {
        background: #106b42;
        color: #fff;
        transform: translateY(-1px);
    }

    .login-footer {
        margin-top: 45px;
        padding-top: 20px;
        border-top: 1px solid #edf1ee;
        display: flex;
        justify-content: space-between;
        color: #9aa69f;
        font-size: 12px;
    }

    .password-group {
        display: flex;
        align-items: stretch;
    }

    .password-group .login-input {
        height: 48px;
        border-radius: 9px 0 0 9px !important;
    }

    .password-group .input-group-append {
        display: flex;
    }

    .password-group .password-toggle {
        height: 48px;
        min-width: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 1px solid #e1eae4;
        border-left: 0;
        border-radius: 0 9px 9px 0;
        background: #fff;
        cursor: pointer;
    }

    .password-group .password-toggle i {
        font-size: 15px;
        color: #84928a;
    }

    @media(max-width: 767px) {
        .login-wrapper {
            padding: 15px;
        }

        .login-info {
            min-height: auto;
            padding: 30px;
        }

        .login-info h1 {
            font-size: 24px;
            margin-top: 30px;
        }

        .login-feature {
            display: none;
        }

        .login-form-wrapper {
            min-height: auto;
            padding: 35px 25px;
        }

        .login-logo {
            width: 180px;
        }
    }
</style>

<div class="login-wrapper">

    <div class="login-container">
        <div class="row no-gutters">

            <!-- PANEL INFORMASI -->
            <div class="col-md-6">
                <div class="login-info">

                    <div class="login-info-content">

                        <a href="{{ route('home') }}">
                            <img src="{{ asset('dist/img/logo-kemenkes.png') }}"
                                alt="Logo Kementerian Kesehatan"
                                class="login-logo">
                        </a>

                        <h1>
                            Selamat Datang
                            <br>
                            di Buku Tamu
                            <br>
                            Kementerian Kesehatan
                        </h1>

                        <p class="mt-3">
                            Sistem informasi layanan buku tamu
                            untuk mendukung pencatatan dan pengelolaan
                            kunjungan secara tertib, mudah, dan terintegrasi.
                        </p>

                        <div class="login-feature">

                            <div class="login-feature-item">
                                <i class="fas fa-clipboard-list"></i>
                                Pencatatan kunjungan secara digital
                            </div>

                            <div class="login-feature-item">
                                <i class="fas fa-users"></i>
                                Pengelolaan data tamu terpusat
                            </div>

                            <div class="login-feature-item">
                                <i class="fas fa-shield-alt"></i>
                                Mendukung administrasi layanan
                            </div>

                        </div>
                    </div>

                    <div class="login-info-content">
                        <small>
                            Kementerian Kesehatan Republik Indonesia
                        </small>
                    </div>

                </div>
            </div>

            <!-- PANEL LOGIN -->
            <div class="col-md-6">
                <div class="login-form-wrapper">

                    <div class="login-heading">
                        <h2>Login</h2>
                        <p>Silakan masuk menggunakan akun Anda.</p>
                    </div>

                    <form id="form" action="{{ route('post.login') }}" method="POST">
                        @csrf

                        <div class="form-group mb-4">
                            <label class="form-label-custom">
                                Username
                            </label>

                            <input type="text"
                                class="form-control login-input"
                                name="username"
                                placeholder="Masukkan username"
                                autocomplete="username"
                                required>
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label-custom">
                                Password
                            </label>

                            <div class="input-group password-group">
                                <input type="password"
                                    class="form-control login-input"
                                    id="password"
                                    name="password"
                                    placeholder="Masukkan password"
                                    autocomplete="current-password"
                                    required>

                                <div class="input-group-append">
                                    <span class="input-group-text password-toggle"
                                        id="toggle-password">
                                        <i class="fas fa-eye-slash" id="eye-icon-pass"></i>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <button type="submit"
                            class="btn btn-login btn-block mt-4">

                            <i class="fas fa-sign-in-alt mr-2"></i>
                            Masuk ke Sistem

                        </button>

                    </form>

                    <div class="login-footer">
                        <span>Biro Umum</span>
                        <span>Versi 1.0</span>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection

@section('js')
<script>
    $(document).ready(function() {

        // Toggle password
        $('#toggle-password').on('click', function() {

            var password = $('#password');
            var icon = $('#eye-icon-pass');

            if (password.attr('type') === 'password') {
                password.attr('type', 'text');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            } else {
                password.attr('type', 'password');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            }

        });

    });
</script>
@endsection
