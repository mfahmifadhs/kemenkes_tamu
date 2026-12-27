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

@if (Session::has('failed'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'warning',
            title: 'Foto Belum Diambil',
            text: 'Silakan ambil foto terlebih dahulu sebelum mengirim formulir.',
            confirmButtonText: 'Mengerti'
        });
    });
</script>
@endif

<style>
    .visitor-page {
        min-height: 100vh;
        padding: 30px 15px 50px;
        background: #f4f7fb;
    }

    .visitor-logo {
        display: block;
        width: 175px;
        max-width: 60%;
        height: auto;
        margin: 0 auto 25px;
    }

    .visitor-card {
        max-width: 850px;
        margin: auto;
        overflow: visible;
        border: 0;
        border-radius: 14px;
        box-shadow: 0 5px 25px rgba(0, 0, 0, .07);
    }

    .visitor-header {
        padding: 24px 28px;
        color: #fff;
        background: #168653;
        border-radius: 14px 14px 0 0;
    }

    .visitor-header h4 {
        margin: 0 0 6px;
        font-size: 21px;
        font-weight: 700;
    }

    .visitor-header p {
        margin: 0;
        font-size: 13px;
        opacity: .9;
    }

    .visitor-body {
        padding: 28px;
    }

    .section-heading {
        margin: 5px 0 18px;
        padding-bottom: 10px;
        color: #168653;
        font-size: 14px;
        font-weight: 700;
        border-bottom: 1px solid #e9edf2;
    }

    .visitor-form .form-group {
        margin-bottom: 18px;
    }

    .visitor-form label {
        display: block;
        margin-bottom: 7px;
        color: #344054;
        font-size: 13px;
        font-weight: 600;
    }

    .visitor-form .form-control {
        min-height: 43px;
        padding: 10px 12px;
        border: 1px solid #dce2e9;
        border-radius: 7px;
        font-size: 13px;
        box-shadow: none;
    }

    .visitor-form textarea.form-control {
        min-height: 90px;
        resize: vertical;
    }

    .visitor-form .form-control:focus {
        border-color: #168653;
        box-shadow: 0 0 0 3px rgba(22, 134, 83, .10);
    }

    .required-mark {
        color: #dc3545;
    }

    .visitor-note {
        padding: 13px 15px;
        margin-bottom: 25px;
        color: #475467;
        background: #f0f8f4;
        border: 1px solid #d8eee2;
        border-radius: 8px;
        font-size: 13px;
        line-height: 1.6;
    }

    .photo-panel {
        padding: 18px;
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 10px;
        text-align: center;
    }

    .photo-preview {
        display: block;
        width: 100%;
        max-width: 480px;
        margin: 12px auto;
        overflow: hidden;
        border-radius: 8px;
    }

    #video,
    #canvas {
        width: 100%;
        max-width: 480px;
        height: auto;
        margin: 12px auto;
        border-radius: 8px;
        background: #111;
    }

    .camera-description {
        color: #667085;
        font-size: 12px;
    }

    .visitor-footer {
        padding: 20px 28px;
        background: #fff;
        border-top: 1px solid #edf0f3;
        border-radius: 0 0 14px 14px;
    }

    .btn-visitor {
        padding: 11px 25px;
        color: #fff;
        background: #168653;
        border: 0;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-visitor:hover {
        color: #fff;
        background: #106b42;
    }

    .select2-container {
        width: 100% !important;
    }

    .select2-container--default .select2-selection--single {
        height: 43px;
        border: 1px solid #dce2e9;
        border-radius: 7px;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 41px;
        padding-left: 12px;
        font-size: 13px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 41px;
        right: 7px;
    }

    @media (max-width: 576px) {
        .visitor-page {
            padding: 20px 10px 35px;
        }

        .visitor-body {
            padding: 20px 16px;
        }

        .visitor-header {
            padding: 20px;
        }

        .visitor-footer {
            padding: 16px;
        }

        .btn-visitor {
            width: 100%;
        }
    }
</style>

<section class="visitor-page">

    <img src="{{ asset('dist/img/logo-kemenkes.png') }}"
        alt="Logo Kementerian Kesehatan"
        class="visitor-logo">

    <div class="card visitor-card">

        <div class="visitor-header">
            <h4><i class="fas fa-user-edit mr-2"></i> Formulir Tamu</h4>
            <p>Silakan lengkapi data diri dan informasi kunjungan Anda.</p>
        </div>

        <form id="form"
            class="visitor-form"
            action="{{ route('tamu.store', $id) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <input type="hidden" name="lokasi_datang" value="{{ $lobi }}">

            <div class="visitor-body">

                <div class="visitor-note">
                    <i class="fas fa-info-circle mr-1"></i>
                    Mohon pastikan area atau lokasi pegawai/pejabat yang akan dikunjungi dengan menanyakan kepada resepsionis.
                    Pastikan seluruh data yang diisi sudah benar.
                </div>

                <h6 class="section-heading">
                    <i class="fas fa-id-card mr-2"></i> INFORMASI TAMU
                </h6>

                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nama Lengkap <span class="required-mark">*</span></label>
                            <input type="text" class="form-control" name="nama"
                                placeholder="Masukkan nama lengkap" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>NIK / NIP <span class="required-mark">*</span></label>
                            <input type="text" class="form-control number" name="nik_nip"
                                placeholder="Masukkan NIK atau NIP" required>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Alamat <span class="required-mark">*</span></label>
                            <textarea class="form-control" name="alamat"
                                placeholder="Masukkan alamat lengkap sesuai identitas"
                                required></textarea>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nomor Telepon <span class="required-mark">*</span></label>
                            <input type="text" class="form-control number" name="no_telp"
                                placeholder="Contoh: 081234567890" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Instansi <span class="required-mark">*</span></label>
                            <select name="instansi" class="form-control" required>
                                <option value="">-- Pilih Instansi --</option>
                                @foreach($instansi as $row)
                                <option value="{{ $row->id_instansi }}">
                                    {{ $row->instansi }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Nama Instansi / Perusahaan <span class="required-mark">*</span></label>
                            <input type="text" class="form-control" name="nama_instansi"
                                placeholder="Tulis (-) jika memilih instansi Pribadi" required>
                        </div>
                    </div>

                </div>

                <h6 class="section-heading mt-3">
                    <i class="fas fa-clipboard-list mr-2"></i> INFORMASI KUNJUNGAN
                </h6>

                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nama Pegawai / Pejabat yang Dituju <span class="required-mark">*</span></label>
                            <input type="text" class="form-control" name="nama_tujuan"
                                placeholder="Nama pegawai/pejabat yang dikunjungi" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Area Tujuan <span class="required-mark">*</span></label>
                            <select name="area_id" class="form-control" required>
                                <option value="">-- Pilih Area Tujuan --</option>
                                @foreach ($area as $row)
                                @if ($gedung == 1)
                                <option value="{{ $row->id_area }}">
                                    {{ $row->nama_lantai.' ('.$row->nama_ruang.') - '.$row->nama_sub_bagian }}
                                </option>
                                @else
                                <option value="{{ $row->id_area }}">
                                    {{ $row->nama_lantai.' - '.$row->nama_sub_bagian }}
                                </option>
                                @endif
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Keperluan Kunjungan <span class="required-mark">*</span></label>
                            <textarea class="form-control" name="keperluan"
                                placeholder="Jelaskan tujuan atau keperluan kunjungan Anda"
                                required></textarea>
                        </div>
                    </div>

                </div>

                <h6 class="section-heading mt-3">
                    <i class="fas fa-camera mr-2"></i> FOTO TAMU
                </h6>

                <div class="photo-panel">

                    <p class="camera-description mb-3">
                        Foto diperlukan sebagai dokumentasi kunjungan. Pastikan wajah terlihat jelas.
                    </p>

                    <button type="button" class="btn btn-outline-success btn-sm"
                        id="openCameraButton" onclick="openCamera()">
                        <i class="fas fa-camera mr-1"></i> Buka Kamera
                    </button>

                    <div id="captureForm" style="display:none;">

                        <video id="video" autoplay playsinline></video>

                        <div>
                            <button type="button" id="capture" onclick="captureImage()"
                                class="btn btn-success btn-sm text-dark">
                                <i class="fas fa-camera mr-1"></i> Ambil Foto
                            </button>

                            <button type="button" id="reload"
                                class="btn btn-outline-secondary btn-sm d-none"
                                onclick="reloadCapture()">
                                <i class="fas fa-redo mr-1"></i> Ulangi Foto
                            </button>
                        </div>

                        <canvas id="canvas" style="display:none;"></canvas>

                        <input type="hidden" name="capturedImage" id="capturedImage" required>

                    </div>

                    <div id="photoStatus" class="camera-description mt-3">
                        <i class="fas fa-image mr-1"></i> Belum ada foto yang diambil.
                    </div>

                </div>

            </div>

            <div class="visitor-footer text-right">
                <button type="submit" class="btn btn-visitor">
                    <i class="fas fa-paper-plane mr-1"></i> Kirim Formulir
                </button>
            </div>

        </form>

    </div>

</section>

@section('js')

<script>
    $(document).ready(function() {
        $('select[name="area_id"]').select2({
            placeholder: '-- Pilih Area Tujuan --',
            allowClear: true,
            width: '100%'
        });

        $('select[name="instansi"]').select2({
            placeholder: '-- Pilih Instansi --',
            allowClear: true,
            width: '100%'
        });
    });

    // Validasi dan konfirmasi pengiriman formulir
    $('#form').on('submit', function(e) {
        e.preventDefault();

        const form = this;

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        if (!document.getElementById('capturedImage').value) {
            Swal.fire({
                icon: 'warning',
                title: 'Foto Belum Diambil',
                text: 'Silakan ambil foto terlebih dahulu.'
            });
            return;
        }

        Swal.fire({
            title: 'Kirim Formulir?',
            text: 'Pastikan seluruh data yang Anda masukkan sudah benar.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Kirim',
            cancelButtonText: 'Periksa Kembali',
            buttonsStyling: false,
            customClass: {
                confirmButton: 'btn btn-primary text-dark me-5',
                cancelButton: 'btn btn-secondary text-dark'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });

    // Kamera
    const openCameraButton = document.getElementById('openCameraButton');
    const captureForm = document.getElementById('captureForm');
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const capturedImageInput = document.getElementById('capturedImage');

    let stream = null;

    async function openCamera() {
        try {
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                throw new Error('Browser tidak mendukung akses kamera.');
            }

            stream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: 'user'
                },
                audio: false
            });

            video.srcObject = stream;

            openCameraButton.style.display = 'none';
            captureForm.style.display = 'block';
            video.style.display = 'block';
            canvas.style.display = 'none';

        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Kamera Tidak Dapat Dibuka',
                text: 'Pastikan izin kamera telah diberikan dan halaman menggunakan HTTPS.'
            });

            console.error(error);
        }
    }

    function captureImage() {
        if (!video.videoWidth || !video.videoHeight) {
            Swal.fire({
                icon: 'warning',
                title: 'Kamera Belum Siap',
                text: 'Silakan tunggu beberapa saat, kemudian coba kembali.'
            });
            return;
        }

        const maxWidth = 640;
        const ratio = Math.min(1, maxWidth / video.videoWidth);

        canvas.width = Math.round(video.videoWidth * ratio);
        canvas.height = Math.round(video.videoHeight * ratio);

        const context = canvas.getContext('2d');
        context.drawImage(video, 0, 0, canvas.width, canvas.height);

        capturedImageInput.value = canvas.toDataURL('image/jpeg', 0.85);

        stopCamera();

        video.style.display = 'none';
        canvas.style.display = 'block';

        $('#capture').addClass('d-none');
        $('#reload').removeClass('d-none');

        document.getElementById('photoStatus').innerHTML =
            '<span class="text-success"><i class="fas fa-check-circle mr-1"></i> Foto berhasil diambil.</span>';
    }

    function stopCamera() {
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
            stream = null;
        }
    }

    function reloadCapture() {
        capturedImageInput.value = '';
        canvas.style.display = 'none';

        $('#capture').removeClass('d-none');
        $('#reload').addClass('d-none');

        document.getElementById('photoStatus').innerHTML =
            '<i class="fas fa-image mr-1"></i> Silakan ambil foto kembali.';

        openCamera();
    }

    window.addEventListener('beforeunload', stopCamera);
</script>

@endsection
@endsection
