@extends('adminlte.layouts.app')

@section('title', 'Data Mahasiswa')

@section('content_header')
    <h1>Data Mahasiswa</h1>
@stop

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <button id="toggleFilterMhs" class="btn btn-primary" type="button">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <div class="btn-group">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadExcel">
                                <i class="fas fa-upload"></i> Unggah Excel
                            </button>
                            <a href="{{ route('download.template-mhs') }}" class="btn btn-primary">
                                <i class="fas fa-download"></i> Unduh Template
                            </a>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addNewMhs">
                                <i class="fas fa-plus"></i> Tambah Mahasiswa
                            </button>
                        </div>
                    </div>

                    <div id="filterMenu" class="card mb-3" style="display: none;">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-filter me-2"></i>Filter Data
                            </h5>
                        </div>
                        <form action="{{ route('manage.mhs') }}" method="GET">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">
                                                <i class="fas fa-school me-1"></i> Prodi
                                            </label>
                                            <select class="form-select" name="prodi">
                                                <option selected disabled>Pilih Prodi</option>
                                                @foreach ($listprodi as $prodi)
                                                    <option value="{{ $prodi->id_prodi }}" {{ request('prodi') == $prodi->id_prodi ? 'selected' : '' }}>
                                                        {{ $prodi->nama_prodi }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">
                                                <i class="fas fa-graduation-cap me-1"></i> Tahun Masuk
                                            </label>
                                            <select class="form-select" name="tahun_masuk">
                                                <option selected disabled>Pilih Tahun Masuk</option>
                                                @foreach ($mahasiswa->pluck('tahun_masuk')->unique()->sort() as $tahun)
                                                    <option value="{{ $tahun }}" {{ request('tahun_masuk') == $tahun ? 'selected' : '' }}>
                                                        {{ $tahun }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-end">
                                <button type="submit" class="btn btn-primary">Terapkan</button>
                                <a href="{{ route('manage.mhs') }}" class="btn btn-secondary">Bersihkan Filter</a>
                            </div>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table id="datatable" class="table table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>NIM</th>
                                    <th>Nama</th>
                                    <th>Prodi</th>
                                    <th>Kelas</th>
                                    <th>Tahun Masuk</th>
                                    <th>Tahun TA</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mahasiswa as $mhs)
                                    <tr>
                                        <td></td>
                                        <td>{{ $mhs->nim }}</td>
                                        <td>{{ $mhs->nama }}</td>
                                        <td>{{ $mhs->nama_prodi ?? '-' }}</td>
                                        <td>{{ $mhs->kelas }}</td>
                                        <td>{{ $mhs->tahun_masuk }}</td>
                                        <td>{{ $mhs->tahun_ta }}</td>
                                        <td>
                                            @if($mhs->status_user == 'aktif')
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-warning">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($mhs->status_user != 'nonaktif')
                                                <button class="btn btn-danger btn-sm btn-nonaktif-mhs"
                                                    title="Nonaktifkan" data-bs-toggle="modal" data-bs-target="#nonAktifMhs"
                                                    data-nim="{{ $mhs->nim }}" data-nama="{{ $mhs->nama }}">
                                                    <i class="fas fa-power-off"></i>
                                                </button>
                                            @else
                                                <button class="btn btn-success btn-sm btn-aktif-mhs" title="Aktifkan"
                                                    data-bs-toggle="modal" data-bs-target="#AktifMhs" 
                                                    data-nim="{{ $mhs->nim }}" data-nama="{{ $mhs->nama }}">
                                                    <i class="fas fa-power-off"></i>
                                                </button>
                                            @endif
                                            <button class="btn btn-warning btn-sm btn-update-mhs" title="Edit"
                                                data-bs-toggle="modal" data-bs-target="#updateMhs" 
                                                data-nim="{{ $mhs->nim }}" data-nama="{{ $mhs->nama }}" 
                                                data-email="{{ $mhs->email }}" data-no_whatsapp="{{ $mhs->no_whatsapp }}" 
                                                data-kelas="{{ $mhs->kelas }}" data-id_prodi="{{ $mhs->id_prodi }}" 
                                                data-tahun_masuk="{{ $mhs->tahun_masuk }}" data-tahun_ta="{{ $mhs->tahun_ta }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Update Mahasiswa -->
<div class="modal fade" id="updateMhs" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Mengubah Data Mahasiswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('mahasiswa.updateMhs') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" id="nama-update" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text" name="nim" id="nim-update" class="form-control" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tahun Masuk</label>
                        <input type="text" name="tahun_masuk" id="tahun_masuk-update" class="form-control" maxlength="4" pattern="\d{4}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tahun TA</label>
                        <input type="text" name="tahun_ta" id="tahun_ta-update" class="form-control" maxlength="4" pattern="\d{4}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kelas</label>
                        <select name="kelas" id="kelas-update" class="form-select" required>
                            <option value="">-Pilih Kelas-</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Prodi</label>
                        <select name="id_prodi" id="id_prodi-update" class="form-select" required>
                            <option value="">Pilih Prodi...</option>
                            @foreach ($listprodi as $prodi)
                                <option value="{{ $prodi->id_prodi }}">{{ $prodi->nama_prodi }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor WhatsApp</label>
                        <input type="text" name="no_wa" id="no_whatsapp-update" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" id="email-update" class="form-control" readonly>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Add Mahasiswa -->
<div class="modal fade" id="addNewMhs" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Menambah Mahasiswa Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('mahasiswa.addNewMhs') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text" name="nim" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tahun Masuk</label>
                        <input type="text" name="tahun_masuk" class="form-control" maxlength="4" pattern="\d{4}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kelas</label>
                        <select name="kelas" class="form-select" required>
                            <option value="">-Pilih Kelas-</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Prodi</label>
                        <select name="id_prodi" class="form-select" required>
                            <option value="">-Pilih Prodi-</option>
                            @foreach ($listprodi as $prodi)
                                <option value="{{ $prodi->id_prodi }}">{{ $prodi->nama_prodi }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor WhatsApp</label>
                        <input type="text" name="no_wa" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Upload Excel -->
<div class="modal fade" id="uploadExcel" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Akun Melalui Excel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('import-mhs') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Upload Excel</label>
                        <input type="file" name="file" class="form-control" accept=".xls,.xlsx,.csv" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Pratinjau</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Nonaktif -->
<div class="modal fade" id="nonAktifMhs" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Menonaktifkan Mahasiswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('nonaktif-mhs') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <h6 id="konfirmasi-pesan-nonaktif">Yakin ingin menonaktifkan Mahasiswa?</h6>
                    <input type="hidden" name="nim" id="nim-input-nonaktif">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Nonaktifkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Aktif -->
<div class="modal fade" id="AktifMhs" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Aktifkan Mahasiswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('aktif-mhs') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <h6 id="konfirmasi-pesan-aktif">Yakin ingin mengaktifkan Mahasiswa?</h6>
                    <input type="hidden" name="nim" id="nim-input-aktif">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Aktifkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
jQuery(document).ready(function($) {
    $('#datatable').DataTable({
        responsive: true,
        columnDefs: [
            { targets: [0, 8], orderable: false }
        ],
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            zeroRecords: "Data tidak ditemukan",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data tersedia",
        },
        drawCallback: function(settings) {
            let api = this.api();
            api.column(0, { page: 'current' }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
            });
        }
    });

    // Filter toggle
    var toggleFilterButton = document.getElementById("toggleFilterMhs");
    var filterOptionsDiv = document.getElementById("filterMenu");

    const urlParams = new URLSearchParams(window.location.search);
    let hasFilterParams = false;
    for (let p of urlParams.keys()) {
        if (p !== 'page') {
            hasFilterParams = true;
            break;
        }
    }

    if (hasFilterParams) {
        filterOptionsDiv.style.display = "block";
    }

    toggleFilterButton.addEventListener("click", function() {
        if (filterOptionsDiv.style.display === "none" || filterOptionsDiv.style.display === "") {
            filterOptionsDiv.style.display = "block";
        } else {
            filterOptionsDiv.style.display = "none";
        }
    });

    $(document).on('click', '.btn-update-mhs', function() {
        var data = $(this).data();
        $("#nim-update").val(data.nim);
        $("#nama-update").val(data.nama);
        $("#email-update").val(data.email);
        $("#no_whatsapp-update").val(data.no_whatsapp);
        $("#tahun_ta-update").val(data.tahun_ta);
        $("#id_prodi-update").val(data.id_prodi);
        $("#kelas-update").val(data.kelas);
        $("#tahun_masuk-update").val(data.tahun_masuk);
    });

    $(document).on('click', '.btn-nonaktif-mhs', function() {
        var data = $(this).data();
        $("#nim-input-nonaktif").val(data.nim);
        $("#konfirmasi-pesan-nonaktif").text(`Apakah Anda yakin ingin menonaktifkan mahasiswa ${data.nama}?`);
    });

    $(document).on('click', '.btn-aktif-mhs', function() {
        var data = $(this).data();
        $("#nim-input-aktif").val(data.nim);
        $("#konfirmasi-pesan-aktif").text(`Apakah Anda yakin ingin mengaktifkan mahasiswa ${data.nama}?`);
    });
});
</script>
@endpush
