
@extends('app')

@section('content')
<style>
    .checkout-page {
        min-height: 100vh;
        padding: 40px 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #f4f9f6 0%, #eaf4ee 100%);
    }

    .checkout-container {
        width: 100%;
        max-width: 850px;
        margin: auto;
    }

    .checkout-logo {
        width: 190px;
        max-width: 70%;
        height: auto;
        margin: 0 auto 30px;
        display: block;
    }

    .checkout-heading {
        text-align: center;
        color: #245b40;
        margin-bottom: 35px;
    }

    .checkout-heading h2 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .checkout-heading p {
        color: #718078;
        font-size: 15px;
        margin: 0;
    }

    .survey-card {
        background: #fff;
        border: 1px solid #e7eee9;
        border-radius: 18px;
        padding: 35px;
        box-shadow: 0 12px 35px rgba(28, 74, 48, 0.07);
    }

    .survey-option {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 250px;
        padding: 25px 15px;
        border: 1px solid #edf1ee;
        border-radius: 15px;
        text-decoration: none !important;
        color: #263b30 !important;
        transition: all .25s ease;
        background: #fff;
    }

    .survey-option:hover {
        transform: translateY(-5px);
        border-color: #168653;
        box-shadow: 0 10px 25px rgba(22, 134, 83, .10);
    }

    .survey-option img {
        width: 145px;
        height: 145px;
        object-fit: contain;
        margin-bottom: 18px;
    }

    .survey-option h3 {
        font-size: 18px;
        font-weight: 700;
        margin: 0;
        letter-spacing: .3px;
    }

    .survey-option.puas h3 {
        color: #168653;
    }

    .survey-option.tidak-puas h3 {
        color: #dc5555;
    }

    .checkout-footer {
        text-align: center;
        color: #89958e;
        font-size: 12px;
        margin-top: 25px;
    }

    @media (max-width: 767px) {
        .checkout-page {
            padding: 30px 15px;
        }

        .checkout-heading h2 {
            font-size: 23px;
        }

        .survey-card {
            padding: 20px;
        }

        .survey-option {
            min-height: 210px;
        }

        .survey-option img {
            width: 120px;
            height: 120px;
        }
    }
</style>

<div class="checkout-page">
    <div class="checkout-container">

        <img
            src="{{ asset('dist/img/logo-kemenkes.png') }}"
            alt="Logo Kementerian Kesehatan"
            class="checkout-logo"
        >

        <div class="checkout-heading">
            <h2>Terima Kasih Telah Berkunjung</h2>
            <p>Bagaimana pengalaman kunjungan Anda hari ini?</p>
        </div>

        <div class="survey-card">
            <div class="row">

                <div class="col-md-6 mb-3 mb-md-0">
                    <a
                        href="{{ route('checkout.store', [
                            'survei' => 'puas',
                            'id' => $tamu->id_tamu
                        ]) }}"
                        class="survey-option puas"
                        onclick="confirmCheckout(event)"
                    >
                        <img
                            src="{{ asset('dist/img/puas.png') }}"
                            alt="Puas"
                        >
                        <h3>PUAS</h3>
                    </a>
                </div>

                <div class="col-md-6">
                    <a
                        href="{{ route('checkout.store', [
                            'survei' => 'tidak',
                            'id' => $tamu->id_tamu
                        ]) }}"
                        class="survey-option tidak-puas"
                        onclick="confirmCheckout(event)"
                    >
                        <img
                            src="{{ asset('dist/img/tidak-puas.png') }}"
                            alt="Tidak Puas"
                        >
                        <h3>TIDAK PUAS</h3>
                    </a>
                </div>

            </div>
        </div>

        <div class="checkout-footer">
            Kementerian Kesehatan Republik Indonesia
        </div>

    </div>
</div>
@endsection

@section('js')
<script>
    function confirmCheckout(event) {
        event.preventDefault();

        const url = event.currentTarget.href;

        Swal.fire({
            title: 'Terima Kasih!',
            text: 'Sampai jumpa di kunjungan berikutnya.',
            imageUrl: 'https://upload.wikimedia.org/wikipedia/commons/thumb/b/b2/383-waving-hand-1.svg/1200px-383-waving-hand-1.svg.png',
            imageWidth: 110,
            imageHeight: 110,
            showConfirmButton: false,
            timer: 1500,
            timerProgressBar: true,
            allowOutsideClick: false
        }).then(() => {
            window.location.href = url;
        });
    }
</script>
@endsection
