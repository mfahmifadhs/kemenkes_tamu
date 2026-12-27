
@extends('tamu.layout.app')

@section('content')

@if (Session::has('success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success',
            title: 'Pendaftaran Berhasil',
            text: 'Selamat datang! Silakan masuk dan konfirmasi kepada resepsionis.',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    });
</script>
@endif

<style>
    .visitor-confirm-page {
        min-height: 100vh;
        padding: 35px 15px 50px;
        background: #f4f7fb;
    }

    .visitor-logo {
        display: block;
        width: 175px;
        max-width: 65%;
        margin: 0 auto 28px;
    }

    .confirm-card {
        max-width: 520px;
        margin: auto;
        overflow: hidden;
        border: 0;
        border-radius: 14px;
        box-shadow: 0 5px 25px rgba(0, 0, 0, .07);
    }

    .confirm-header {
        padding: 25px 20px;
        color: #fff;
        background: #168653;
        text-align: center;
    }

    .confirm-header h5 {
        margin-bottom: 6px;
        font-size: 19px;
        font-weight: 700;
    }

    .confirm-header p {
        margin: 0;
        font-size: 13px;
        opacity: .9;
    }

    .confirm-body {
        padding: 25px;
    }

    .info-title {
        margin-bottom: 15px;
        color: #344054;
        font-size: 13px;
        font-weight: 700;
    }

    .visitor-info {
        padding: 17px;
        margin-bottom: 25px;
        background: #f8fafc;
        border: 1px solid #e8edf2;
        border-radius: 9px;
    }

    .info-row {
        display: flex;
        align-items: flex-start;
        padding: 7px 0;
        font-size: 13px;
    }

    .info-label {
        width: 90px;
        flex-shrink: 0;
        color: #667085;
    }

    .info-separator {
        margin-right: 8px;
        color: #98a2b3;
    }

    .info-value {
        color: #344054;
        font-weight: 500;
        word-break: break-word;
    }

    .visitor-confirm-page label {
        margin-bottom: 8px;
        color: #344054;
        font-size: 13px;
        font-weight: 600;
    }

    .visitor-confirm-page .form-control {
        height: 50px;
        border: 1px solid #dce2e9;
        border-radius: 8px;
        box-shadow: none;
        font-size: 15px;
    }

    .visitor-confirm-page .form-control:focus {
        border-color: #168653;
        box-shadow: 0 0 0 3px rgba(22, 134, 83, .10);
    }

    .visitor-confirm-page .form-control::placeholder {
        color: #a0a8b3;
        font-size: 13px;
    }

    .visitor-hint {
        display: block;
        margin-top: 8px;
        color: #667085;
        font-size: 12px;
    }

    .btn-confirm-visitor {
        height: 48px;
        color: #fff !important;
        background: #168653;
        border: 0;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        transition: .2s;
    }

    .btn-confirm-visitor:hover {
        color: #fff !important;
        background: #106b42;
    }

    .confirm-footer {
        padding: 17px;
        background: #fff;
        border-top: 1px solid #edf0f3;
        text-align: center;
    }

    .confirm-footer small {
        color: #98a2b3;
        font-size: 11px;
    }

    @media (max-width: 576px) {
        .visitor-confirm-page {
            padding: 25px 12px 35px;
        }

        .confirm-body {
            padding: 20px 17px;
        }

        .confirm-header {
            padding: 22px 15px;
        }
    }
</style>

<section class="visitor-confirm-page">

    <div class="container-fluid">

        <img
            src="{{ asset('dist/img/logo-kemenkes.png') }}"
            alt="Logo Kementerian Kesehatan"
            class="visitor-logo"
        >

        <div class="card confirm-card">

            <div class="confirm-header">
                <h5>
                    <i class="fas fa-id-card mr-2"></i>
                    KONFIRMASI NOMOR VISITOR
                </h5>
                <p>Silakan masukkan nomor visitor Anda</p>
            </div>

            <div class="confirm-body">

                <h6 class="info-title">
                    <i class="fas fa-user-circle mr-2 text-success"></i>
                    INFORMASI TAMU
                </h6>

                <div class="visitor-info">

                    <div class="info-row">
                        <div class="info-label">Kode</div>
                        <div class="info-separator">:</div>
                        <div class="info-value">{{ $tamu->id_tamu }}</div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Tanggal</div>
                        <div class="info-separator">:</div>
                        <div class="info-value">
                            {{ Carbon\Carbon::parse($tamu->tanggal_datang)->locale('id')->translatedFormat('d F Y') }}
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Jam</div>
                        <div class="info-separator">:</div>
                        <div class="info-value">
                            {{ Carbon\Carbon::parse($tamu->jam_masuk)->format('H:i:s') }}
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Nama</div>
                        <div class="info-separator">:</div>
                        <div class="info-value">{{ $tamu->nama_tamu }}</div>
                    </div>

                </div>

                <h6 class="info-title">
                    <i class="fas fa-ticket-alt mr-2 text-success"></i>
                    NOMOR VISITOR
                </h6>

                <form
                    id="form"
                    action="{{ route('tamu.no_visitor', [
                        'gedung' => $gedung,
                        'lobi' => $lobi,
                        'id' => $id
                    ]) }}"
                    method="POST"
                >
                    @csrf

                    <div class="form-group mb-3">
                        <label for="no_visitor">
                            Nomor Visitor <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            id="no_visitor"
                            name="no_visitor"
                            class="form-control text-center number"
                            placeholder="Masukkan Nomor Visitor"
                            autocomplete="off"
                            required
                        >

                        <small class="visitor-hint">
                            Pastikan nomor visitor yang dimasukkan sudah benar.
                        </small>
                    </div>

                    <button
                        type="submit"
                        id="btnSubmit"
                        class="btn btn-confirm-visitor btn-block mt-4"
                    >
                        <i class="fas fa-paper-plane mr-2"></i>
                        KIRIM KONFIRMASI
                    </button>

                </form>

            </div>

            <div class="confirm-footer">
                <small>
                    Kementerian Kesehatan Republik Indonesia
                </small>
            </div>

        </div>

    </div>

</section>

@endsection

@section('js')

<script>
    $(document).ready(function () {

        const form = document.getElementById('form');
        const button = document.getElementById('btnSubmit');

        form.addEventListener('submit', function (event) {

            event.preventDefault();

            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            Swal.fire({
                title: 'Konfirmasi Pengiriman',
                text: 'Apakah nomor visitor sudah sesuai?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Kirim',
                cancelButtonText: 'Periksa Kembali',
                focusCancel: false,
                customClass: {
                    confirmButton: 'btn btn-success text-dark me-3',
                    cancelButton: 'btn btn-secondary text-dark'
                }
            }).then((result) => {

                if (result.isConfirmed) {

                    button.disabled = true;
                    button.innerHTML = `
                        <span class="spinner-border spinner-border-sm mr-2"></span>
                        Mengirim...
                    `;

                    form.submit();
                }

            });

        });

    });
</script>

@endsection
