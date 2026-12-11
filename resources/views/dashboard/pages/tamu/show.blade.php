@extends('dashboard.layout.app')

@section('content')

@if (Session::has('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: '{{ Session::get("success") }}',
    });
</script>
@endif

@section('css')
<style>
    .table-modern {
        border-collapse: separate;
        border-spacing: 0;
        font-size: 12px;
    }

    .table-modern thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        border-top: 1px solid #edf0f4;
        border-bottom: 1px solid #edf0f4;
        padding: 14px 10px;
        vertical-align: middle;
        white-space: nowrap;
    }

    .table-modern tbody td {
        padding: 13px 10px;
        vertical-align: middle;
        border-top: 1px solid #f0f2f5;
        color: #475569;
        line-height: 1.6;
    }

    .table-modern tbody tr:hover {
        background: #f8fafc;
    }

    .table-modern .badge {
        font-weight: 600;
        border-radius: 5px;
    }

    .table-modern .btn {
        border-radius: 5px;
    }
</style>
@endsection


<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        <small>Daftar Tamu</small>
                    </h1>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Beranda</a></li>
                        <li class="breadcrumb-item active">Daftar Tamu</li>
                    </ol>
                </div>
                @if (Auth::user()->role_id != 2)
                <div class="col-sm-6 text-right mt-4">
                    <a id="downloadButton" onclick="downloadFile('excel')" class="btn btn-csv bg-success border-success" target="__blank">
                        <span class="btn btn-success btn-sm"><i class="fas fa-download"></i></span>
                        <span id="downloadSpinner" class="spinner-border spinner-border-sm" style="display: none;" role="status" aria-hidden="true"></span>
                        <small>Download Excel</small>
                    </a>
                    <a id="downloadButton" onclick="downloadFile('pdf')" class="btn btn-csv bg-danger border-danger" target="__blank">
                        <span class="btn btn-danger btn-sm"><i class="fas fa-print"></i></span>
                        <span id="downloadSpinner" class="spinner-border spinner-border-sm" style="display: none;" role="status" aria-hidden="true"></span>
                        <small>Cetak</small>
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="card w-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="font-weight-bold mb-1">Daftar Kunjungan Tamu</h5>
                            <small class="text-muted">
                                Menampilkan {{ $tamu->firstItem() ?? 0 }} -
                                {{ $tamu->lastItem() ?? 0 }}
                                dari {{ $tamu->total() }} data
                            </small>
                        </div>

                        <span class="badge badge-light px-3 py-2">
                            <i class="fas fa-database mr-1"></i>
                            {{ number_format($tamu->total()) }} Kunjungan
                        </span>
                    </div>



                    <form id="form" action="{{ route('tamu.show') }}" method="GET">

                        <div class="row align-items-end">

                            <!-- Pencarian -->
                            <div class="form-group col-md-4">
                                <label class="col-form-label text-xs">Cari Tamu</label>
                                <div class="input-group input-group-sm">
                                    <input type="text"
                                        name="q"
                                        class="form-control"
                                        placeholder="Nama, NIK, instansi..."
                                        value="{{ $search }}">

                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Tanggal -->
                            <div class="form-group col-md-2">
                                <label class="col-form-label text-xs">Tanggal</label>
                                <select name="tanggal"
                                    class="form-control form-control-sm"
                                    onchange="this.form.submit()">

                                    <option value="">Seluruh Tanggal</option>

                                    @foreach(range(1, 31) as $dateNumber)
                                    <option value="{{ sprintf('%02d', $dateNumber) }}"
                                        {{ (string)$tanggal === sprintf('%02d', $dateNumber) ? 'selected' : '' }}>
                                        {{ sprintf('%02d', $dateNumber) }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Bulan -->
                            <div class="form-group col-md-2">
                                <label class="col-form-label text-xs">Bulan</label>
                                <select name="bulan"
                                    class="form-control form-control-sm"
                                    onchange="this.form.submit()">

                                    <option value="">Seluruh Bulan</option>

                                    @foreach(range(1, 12) as $monthNumber)
                                    @php
                                    $rowBulan = Carbon\Carbon::create()->month($monthNumber);
                                    $nilaiBulan = sprintf('%02d', $monthNumber);
                                    @endphp

                                    <option value="{{ $nilaiBulan }}"
                                        {{ (string)$bulan === $nilaiBulan ? 'selected' : '' }}>
                                        {{ $rowBulan->isoFormat('MMMM') }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Tahun -->
                            <div class="form-group col-md-2">
                                <label class="col-form-label text-xs">Tahun</label>
                                <select name="tahun"
                                    class="form-control form-control-sm"
                                    onchange="this.form.submit()">

                                    <option value="">Seluruh Tahun</option>

                                    @foreach(range(2024, 2030) as $yearNumber)
                                    <option value="{{ $yearNumber }}"
                                        {{ (string)$tahun === (string)$yearNumber ? 'selected' : '' }}>
                                        {{ $yearNumber }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Gedung -->
                            <div class="form-group col-md-2">
                                <label class="col-form-label text-xs">Gedung</label>
                                <select name="gedung"
                                    class="form-control form-control-sm"
                                    onchange="this.form.submit()">

                                    <option value="">Seluruh Gedung</option>

                                    @foreach($dataGedung as $row)
                                    <option value="{{ $row->id_gedung }}"
                                        {{ (string)$gedung === (string)$row->id_gedung ? 'selected' : '' }}>
                                        {{ $row->nama_gedung }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Sub Bagian -->
                            <div class="form-group col-md-4">
                                <label class="col-form-label text-xs">Sub Bagian</label>
                                <select name="area"
                                    class="form-control form-control-sm"
                                    onchange="this.form.submit()">

                                    <option value="">Seluruh Sub Bagian</option>

                                    @foreach($dataArea as $row)
                                    <option value="{{ $row->id_area }}"
                                        {{ (string)$area === (string)$row->id_area ? 'selected' : '' }}>

                                        {{ $row->nama_lantai }}
                                        - {{ $row->nama_ruang }}
                                        - {{ $row->nama_sub_bagian }}

                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Tombol -->
                            <div class="form-group col-md-8 text-right">
                                <a href="{{ route('tamu.show') }}"
                                    class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-sync-alt mr-1"></i>
                                    Reset Filter
                                </a>

                                <button type="submit" class="btn btn-sm btn-primary">
                                    <i class="fas fa-filter mr-1"></i>
                                    Terapkan Filter
                                </button>
                            </div>

                        </div>
                    </form>



                    <div class="table-responsive">
                        <table class="table table-hover table-modern mb-0">
                            <thead>
                                <tr>
                                    <th width="45">No.</th>
                                    <th width="160">Waktu Kunjungan</th>
                                    <th width="240">Identitas Tamu</th>
                                    <th width="170">Pegawai Tujuan</th>
                                    <th>Keperluan</th>
                                    <th width="210">Lokasi Tujuan</th>
                                    <th width="100">Visitor</th>
                                    <th width="90" class="text-center">Foto</th>
                                    @if(Auth::user()->role_id != 3)
                                    <th width="80" class="text-center">Aksi</th>
                                    @endif
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($tamu as $row)
                                @php
                                $lokasi = [
                                'lobi-a' => 'Lobi A, Adhyatma',
                                'lobi-c' => 'Lobi C, Adhyatma',
                                'lobi' => 'Lobi Sujudi'
                                ];

                                $foto = asset('storage/foto_tamu/' . $row->foto_tamu);
                                @endphp

                                <tr>
                                    <td class="text-muted">
                                        {{ $tamu->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        <div class="font-weight-bold text-dark">
                                            {{ $row->jam_masuk
                                ? \Carbon\Carbon::parse($row->jam_masuk)->format('d/m/Y')
                                : '-' }}
                                        </div>

                                        <small class="text-muted d-block">
                                            <i class="fas fa-sign-in-alt mr-1"></i>
                                            {{ $row->jam_masuk
                                ? \Carbon\Carbon::parse($row->jam_masuk)->format('H:i')
                                : '-' }}
                                        </small>

                                        <small class="text-muted d-block">
                                            <i class="fas fa-sign-out-alt mr-1"></i>
                                            {{ $row->jam_keluar
                                ? \Carbon\Carbon::parse($row->jam_keluar)->format('H:i')
                                : 'Belum keluar' }}
                                        </small>

                                        <small class="text-muted d-block mt-1">
                                            <i class="fas fa-building mr-1"></i>
                                            {{ $lokasi[$row->lokasi_datang] ?? '-' }}
                                        </small>

                                        @if($row->survei == 'puas')
                                        <span class="badge badge-success mt-1">Puas</span>
                                        @elseif($row->survei == 'tidak')
                                        <span class="badge badge-danger mt-1">Tidak Puas</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="font-weight-bold text-dark">
                                            <i class="fas fa-user text-muted mr-1"></i>
                                            {{ $row->nama_tamu }}
                                        </div>

                                        <small class="text-muted d-block">
                                            <i class="fas fa-id-card mr-1"></i>
                                            @if(Auth::user()->role_id == 2)
                                            {{ substr($row->nik_nip, 0, 5) . '*********' . substr($row->nik_nip, -2) }}
                                            @else
                                            {{ $row->nik_nip }}
                                            @endif
                                        </small>

                                        <small class="text-muted d-block">
                                            <i class="fas fa-phone mr-1"></i>
                                            @if(Auth::user()->role_id == 2)
                                            {{ substr($row->no_telpon, 0, 5) . '*****' . substr($row->no_telpon, -2) }}
                                            @else
                                            {{ $row->no_telpon }}
                                            @endif
                                        </small>

                                        <small class="text-muted d-block">
                                            <i class="fas fa-building-user mr-1"></i>
                                            {{ $row->instansi?->instansi ?? '-' }}
                                        </small>

                                        <small class="text-muted d-block">
                                            {{ $row->nama_instansi }}
                                        </small>
                                    </td>

                                    <td>
                                        <span class="text-dark">
                                            {{ $row->nama_tujuan }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="text-dark">
                                            {{ $row->keperluan }}
                                        </div>
                                    </td>

                                    <td>
                                        @if($row->area)
                                        <div class="font-weight-bold text-dark">
                                            {{ $row->area->gedung?->nama_gedung ?? '-' }}
                                        </div>
                                        <small class="text-muted d-block">
                                            {{ $row->area->nama_lantai }}
                                            - {{ $row->area->nama_ruang }}
                                        </small>
                                        <small class="text-muted d-block">
                                            {{ $row->area->nama_sub_bagian }}
                                        </small>
                                        @else
                                        <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="badge badge-light px-2 py-2">
                                            {{ $row->nomor_visitor ?? '-' }}
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        @if($row->foto_tamu)
                                        <button type="button"
                                            class="btn btn-light btn-sm"
                                            data-toggle="modal"
                                            data-target="#fotoModal"
                                            data-foto="{{ $foto }}">
                                            <i class="fas fa-image text-primary"></i>
                                            Lihat
                                        </button>
                                        @else
                                        <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    @if(Auth::user()->role_id != 3)
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="{{ route('tamu.edit', $row->id_tamu) }}"
                                                class="btn btn-sm btn-light"
                                                title="Edit">
                                                <i class="fas fa-pen text-primary"></i>
                                            </a>

                                            <button type="button"
                                                class="btn btn-sm btn-light"
                                                onclick="confirmRemove(event, '{{ route('tamu.delete', ['id' => $row->id_tamu]) }}')"
                                                title="Hapus">
                                                <i class="fas fa-trash text-danger"></i>
                                            </button>
                                        </div>
                                    </td>
                                    @endif
                                </tr>

                                @empty
                                <tr>
                                    <td colspan="{{ Auth::user()->role_id != 3 ? 9 : 8 }}"
                                        class="text-center py-5">
                                        <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                                        <h6 class="font-weight-bold">Data tidak ditemukan</h6>
                                        <small class="text-muted">
                                            Belum ada data kunjungan sesuai filter yang dipilih.
                                        </small>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    if ($search !== '') {
                    $query->where(function ($q) use ($search) {
                    $q->where('nama_tamu', 'like', "%{$search}%")
                    ->orWhere('nik_nip', 'like', "%{$search}%")
                    ->orWhere('no_telpon', 'like', "%{$search}%")
                    ->orWhere('nama_tujuan', 'like', "%{$search}%")
                    ->orWhere('keperluan', 'like', "%{$search}%")
                    ->orWhere('nama_instansi', 'like', "%{$search}%")
                    ->orWhere('nomor_visitor', 'like', "%{$search}%");
                    });
                    }

                    <div class="d-flex justify-content-between align-items-center flex-wrap mt-4">
                        <small class="text-muted mb-2">
                            Halaman {{ $tamu->currentPage() }} dari {{ $tamu->lastPage() }}
                        </small>

                        <div>
                            {{ $tamu->links('pagination::bootstrap-4') }}
                        </div>
                    </div>

                </div>

                <!-- Modal Foto Bersama -->
                <div class="modal fade" id="fotoModal" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content border-0">
                            <div class="modal-header">
                                <h6 class="modal-title font-weight-bold">
                                    Foto Tamu
                                </h6>
                                <button type="button" class="close" data-dismiss="modal">
                                    <span>&times;</span>
                                </button>
                            </div>

                            <div class="modal-body text-center">
                                <img id="fotoPreview"
                                    src=""
                                    class="img-fluid rounded"
                                    style="max-height: 75vh;"
                                    alt="Foto tamu">
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div><br>
</div>

@section('js')
<script>
    $('[name="area"]').select2()

    function confirmRemove(event, url) {
        event.preventDefault();

        Swal.fire({
            title: 'Hapus ?',
            text: 'Hapus data tamu ini',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    }

    $(function() {
        var dataSelected = '{{  $gedung }}';
        var select = $('[name="gedung"]');

        $.ajax({
            url: "{{ route('gedung.select') }}",
            type: "GET",
            dataType: 'json',
            success: function(response) {
                select.empty();
                $.each(response, function(key, val) {
                    var selected = dataSelected == val.id ? 'selected' : '';
                    select.append('<option value="' + val.id + '" ' + selected + '>' + val.text + '</option>');
                });

                if (dataSelected) {
                    select.val(dataSelected);
                }
            },
            error: function(error) {
                console.error("Error fetching data:", error);
            }
        });
    });

    function downloadFile(downloadFile) {
        var form = document.getElementById('form');
        var downloadButton = document.getElementById('downloadButton');
        var downloadSpinner = document.getElementById('downloadSpinner');

        downloadSpinner.style.display = 'inline-block';

        var existingDownloadFile = form.querySelector('[name="downloadFile"]');
        if (existingDownloadFile) {
            existingDownloadFile.remove();
        }

        var downloadFileInput = document.createElement('input');
        downloadFileInput.type = 'hidden';
        downloadFileInput.name = 'downloadFile';
        downloadFileInput.value = downloadFile;
        form.appendChild(downloadFileInput);

        downloadButton.disabled = true;
        form.target = '_blank';

        form.submit();
        location.reload();
    }
</script>

<script>
    $('#fotoModal').on('show.bs.modal', function(event) {
        let button = $(event.relatedTarget);
        let foto = button.data('foto');

        $('#fotoPreview').attr('src', foto);
    });

    $('#fotoModal').on('hidden.bs.modal', function() {
        $('#fotoPreview').attr('src', '');
    });
</script>
@endsection
@endsection
