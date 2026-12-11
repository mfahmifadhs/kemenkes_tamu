@extends('app')

@section('title', 'Beranda | Buku Tamu Kementerian Kesehatan')

@section('content')

<style>
    .welcome-wrapper {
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

    .welcome-container {
        width: 100%;
        max-width: 850px;
        max-height: 100%;
        background: #fff;
        border-radius: 20px;
        padding: 35px 50px;
        text-align: center;
        box-shadow: 0 15px 50px rgba(22, 65, 45, .10);
    }

    .welcome-logo {
        width: 300px;
        max-width: 80%;
        height: auto;
        margin-bottom: 45px;
    }

    .welcome-icon {
        width: 85px;
        height: 85px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        background: rgba(22, 134, 83, .09);
        color: #168653;
        border-radius: 22px;
        font-size: 35px;
    }

    .welcome-title {
        font-size: 29px;
        font-weight: 800;
        color: #253b30;
        margin-bottom: 12px;
    }

    .welcome-description {
        font-size: 15px;
        color: #84928a;
        line-height: 1.8;
        max-width: 520px;
        margin: 0 auto;
    }

    .welcome-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 200px;
        height: 52px;
        padding: 0 30px;
        margin-top: 35px;
        background: #168653;
        color: #fff !important;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        text-decoration: none !important;
        transition: all .25s ease;
        box-shadow: 0 6px 15px rgba(22, 134, 83, .18);
    }

    .welcome-button:hover {
        background: #106b42;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(22, 134, 83, .22);
    }

    .welcome-footer {
        margin-top: 55px;
        padding-top: 22px;
        border-top: 1px solid #edf1ee;
        display: flex;
        justify-content: space-between;
        color: #9aa69f;
        font-size: 12px;
    }

    .welcome-footer strong {
        color: #168653;
        font-weight: 700;
    }

    @media(max-width: 767px) {
        .welcome-container {
            padding: 40px 25px;
        }

        .welcome-logo {
            width: 230px;
            margin-bottom: 35px;
        }

        .welcome-title {
            font-size: 23px;
        }

        .welcome-description {
            font-size: 13px;
        }

        .welcome-footer {
            margin-top: 40px;
        }
    }
</style>

<div class="welcome-wrapper">

    <div class="welcome-container">

        <!-- Logo Kemenkes -->
        <div>
            <img src="{{ asset('dist/img/logo-kemenkes.png') }}"
                alt="Logo Kementerian Kesehatan"
                class="welcome-logo">
        </div>

        <!-- Icon -->
        <div class="welcome-icon">
            <i class="fas fa-clipboard-list"></i>
        </div>

        <!-- Judul -->
        <h1 class="welcome-title">
            Buku Tamu Kementerian Kesehatan
        </h1>

        <p class="welcome-description">
            Selamat datang di Sistem Informasi Buku Tamu
            Kementerian Kesehatan Republik Indonesia.
            Silakan masuk untuk melanjutkan ke layanan
            pengelolaan buku tamu.
        </p>

        <!-- Tombol Masuk -->
        <a href="{{ route('login') }}" class="welcome-button">
            <i class="fas fa-sign-in-alt mr-2"></i>
            Masuk ke Sistem
        </a>

        <!-- Footer -->
        <div class="welcome-footer">
            <span>
                <strong>Biro Umum</strong>
                <br>
                Kementerian Kesehatan RI
            </span>

            <span>
                Versi 1.0
            </span>
        </div>

    </div>

</div>

@endsection
