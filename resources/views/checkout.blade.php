
@extends('app')

@section('content')

<style>
    .visitor-page {
        min-height: 100vh;
        padding: 35px 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #106b42 0%, #168653 55%, #20a36a 100%);
    }

    .visitor-container {
        width: 100%;
        max-width: 650px;
        margin: auto;
    }

    .visitor-logo {
        display: block;
        width: 230px;
        max-width: 65%;
        height: auto;
        margin: 0 auto 35px;
    }

    .visitor-location {
        margin-bottom: 25px;
        color: #fff;
        text-align: center;
    }

    .visitor-location h4 {
        margin-bottom: 7px;
        font-size: 22px;
        font-weight: 700;
    }

    .visitor-location p {
        margin: 0;
        font-size: 14px;
        opacity: .85;
    }

    .visitor-card {
        padding: 35px;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, .15);
    }

    .visitor-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 65px;
        height: 65px;
        margin: 0 auto 18px;
        color: #168653;
        background: #eaf6ef;
        border-radius: 50%;
        font-size: 27px;
    }

    .visitor-card h3 {
        margin-bottom: 8px;
        color: #263238;
        font-size: 21px;
        font-weight: 700;
        text-align: center;
    }

    .visitor-description {
        margin-bottom: 25px;
        color: #667085;
        font-size: 13px;
        text-align: center;
        line-height: 1.6;
    }

    .visitor-label {
        display: block;
        margin-bottom: 9px;
        color: #344054;
        font-size: 13px;
        font-weight: 600;
    }

    .visitor-input {
        height: 52px;
        border: 1px solid #dce2e9;
        border-radius: 8px;
        font-size: 16px;
        box-shadow: none !important;
    }

    .visitor-input:focus {
        border-color: #168653;
        box-shadow: 0 0 0 3px rgba(22, 134, 83, .10) !important;
    }

    .visitor-input::placeholder {
        color: #a0a8b3;
        font-size: 13px;
    }

    .visitor-submit {
        width: 100%;
        height: 50px;
        margin-top: 20px;
        color: #fff !important;
        background: #168653;
        border: 0;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        transition: .2s;
    }

    .visitor-submit:hover {
        background: #106b42;
    }

    .visitor-footer {
        margin-top: 25px;
        color: rgba(255, 255, 255, .8);
        font-size: 12px;
        text-align: center;
    }

    @media (max-width: 576px) {
        .visitor-page {
            padding: 25px 15px;
        }

        .visitor-logo {
            width: 180px;
            margin-bottom: 25px;
        }

        .visitor-card {
            padding: 25px 20px;
        }

        .visitor-location h4 {
            font-size: 19px;
        }
    }
</style>

<section class="visitor-page">

    <div class="visitor-container">

        {{-- Logo Kemenkes --}}
        <img
            src="{{ asset('dist/img/logo-kemenkes.png') }}"
            alt="Logo Kementerian Kesehatan"
            class="visitor-logo"
        >

        {{-- Informasi Gedung --}}
        <div class="visitor-location">
            <h4>{{ optional($gedung)->nama_gedung ?? 'Kementerian Kesehatan' }}</h4>
            <p>
                <i class="fas fa-map-marker-alt mr-1"></i>
                Lokasi {{ $id }}
            </p>
        </div>

        {{-- Form Nomor Visitor --}}
        <div class="visitor-card">

            <div class="visitor-icon">
                <i class="fas fa-id-card"></i>
            </div>

            <h3>Nomor Visitor</h3>

            <p class="visitor-description">
                Selamat datang di Kementerian Kesehatan Republik Indonesia.
                Silakan masukkan nomor visitor untuk melanjutkan proses kunjungan.
            </p>

            <form action="{{ route('survei') }}" method="GET">

                <input
                    type="hidden"
                    name="lobi"
                    value="{{ $id }}"
                >

                <div class="form-group mb-0">

                    <label for="no_visitor" class="visitor-label">
                        Nomor Visitor
                    </label>

                    <input
                        type="text"
                        id="no_visitor"
                        name="no_visitor"
                        class="form-control visitor-input text-center"
                        placeholder="Masukkan nomor visitor Anda"
                        autocomplete="off"
                        required
                        autofocus
                    >

                </div>

                <button type="submit" class="visitor-submit">
                    <i class="fas fa-paper-plane mr-2"></i>
                    LANJUTKAN
                </button>

            </form>

        </div>

        <div class="visitor-footer">
            Kementerian Kesehatan Republik Indonesia
        </div>

    </div>

</section>

@endsection
