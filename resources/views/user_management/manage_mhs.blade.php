@extends('adminlte.layouts.app')

@section('content')
<div class="content-wrapper p-4">
    <h3 class="mb-4">Data Mahasiswa</h3>
    <hr>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-3" style="gap: 0.5rem;">
                <button id="toggleFilterMhs" class="btn btn-primary btn-md" type="button">
                    <i class="fas fa-filter"></i> 
                </button>
                <div>
                    <button class="btn btn-primary" data-toggle="modal" data-target="#uploadExcel">
                        <i class="fa fa-upload"></i> Unggah Excel
                    </button>
                    <a href="{{ route('download.template-mhs') }}" class="btn btn-primary">
                        <i class="fa fa-download"></i> Unduh Format Excel
                    </a>
                    <button class="btn btn-primary" data-toggle="modal" data-target="#addNewMhs">
                        <i class="fa fa-plus"></i> Tambah Mahasiswa
                    </button>
                </div>
            </div>

            <div id="filterMenu" class="card mx-3 mt-3" style="display: none;">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-filter mr-2"></i>Filter Data
                    </h3>
                </div>
                <form action="{{ route('manage.mhs') }}" method="GET">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group text-secondary">
                                    <label>
                                        <i class="fas fa-school mr-1"></i> Prodi
                                    </label>
                                    <select class="form-control" name="prodi" style="width: 100%;">
                                        <option selected disabled>Pilih Prodi</option>
                                        @foreach ($listprodi as $prodi)
                                            <option value="{{ $prodi->id_prodi }}" {{ request('prodi') == $prodi->id_prodi ? 'selected' : '' }}>{{ $prodi->nama_prodi }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group text-secondary">
                                    <label>
                                        <i class="fas fa-graduation-cap mr-1"></i>
                                        Tahun Masuk
                                    </label>
                                    <select class="form-control" name="tahun_masuk" style="width: 100%;">
                                        <option selected disabled>Pilih Tahun Masuk</option>
                                        @foreach ($mahasiswa->pluck('tahun_masuk')->unique()->sort() as $tahun)
                                            <option value="{{ $tahun }}" {{ request('tahun_masuk') == $tahun ? 'selected' : '' }}>{{ $tahun }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-primary">
                            Terapkan
                        </button>
                        <a href="{{ route('manage.mhs') }}" class="btn btn-secondary ml-2">
                            Bersihkan Filter
                        </a>
                    </div>
                </form>
            </div>

            <table id="datatable" class="table table-striped">
                <thead class="bg-dark text-white">
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Prodi</th>
                        <th>Kelas</th>
                        <th>Tahun Masuk</th>
                        <th>Tahun TA</th>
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
                                @if ($mhs->status_user != 'nonaktif')
                                    <button class="btn btn-danger btn-xs shadow btn-nonaktif-mhs"
                                        title="Nonaktifkan Mahasiswa" data-toggle="modal" data-target="#nonAktifMhs"
                                        data-nim="{{ $mhs->nim }}" data-nama="{{ $mhs->nama }}">
                                        <i class="fas fa-power-off"></i>
                                    </button>
                                @else
                                    <button class="btn btn-success btn-xs shadow btn-aktif-mhs" 
                                        title="Aktifkan Mahasiswa"
                                        data-toggle="modal" data-target="#AktifMhs" data-nim="{{ $mhs->nim }}"
                                        data-nama="{{ $mhs->nama }}">
                                        <i class="fas fa-power-off"></i>
                                    </button>
                                @endif
                                
                                <button class="btn btn-warning btn-xs shadow btn-update-mhs" title="Edit"
                                    data-toggle="modal" data-target="#updateMhs" data-nim="{{ $mhs->nim }}"
                                    data-nama="{{ $mhs->nama }}" data-email="{{ $mhs->email }}"
                                    data-no_whatsapp="{{ $mhs->no_whatsapp }}" data-kelas="{{ $mhs->kelas }}"
                                    data-id_prodi="{{ $mhs->id_prodi }}" data-tahun_masuk="{{ $mhs->tahun_masuk }}"
                                    data-tahun_ta="{{ $mhs->tahun_ta }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Modal Update Mahasiswa -->
            <div class="modal fade" id="updateMhs" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-primary">
                            <h5 class="modal-title">Mengubah Data Mahasiswa</h5>
                            <button type="button" class="close" data-dismiss="modal">
                                <span>&times;</span>
                            </button>
                        </div>
                        <form action="{{ route('mahasiswa.updateMhs') }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <p class="text-secondary border-bottom pb-2">Identitas Pribadi</p>

                                <div class="form-group">
                                    <label>Nama <span class="text-danger">*</span></label>
                                    <input type="text" name="nama" id="nama-update" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>NIM <span class="text-danger">*</span></label>
                                    <input type="text" name="nim" id="nim-update" class="form-control" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Tahun Masuk <span class="text-danger">*</span></label>
                                    <input type="text" name="tahun_masuk" id="tahun_masuk-update" class="form-control" maxlength="4" pattern="\d{4}" required>
                                </div>

                                <div class="form-group">
                                    <label>Tahun TA <span class="text-danger">*</span></label>
                                    <input type="text" name="tahun_ta" id="tahun_ta-update" class="form-control" maxlength="4" pattern="\d{4}" required>
                                </div>

                                <div class="form-group">
                                    <label>Kelas <span class="text-danger">*</span></label>
                                    <select name="kelas" id="kelas-update" class="form-control" required>
                                        <option disabled>-Pilih Kelas-</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Prodi <span class="text-danger">*</span></label>
                                    <select name="id_prodi" id="id_prodi-update" class="form-control" required>
                                        <option disabled>Pilih Prodi</option>
                                        @foreach ($listprodi as $prodi)
                                            <option value="{{ $prodi->id_prodi }}">{{ $prodi->nama_prodi }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <p class="text-secondary border-bottom pb-2 mt-3">Kontak</p>

                                <div class="form-group">
                                    <label>Nomor WhatsApp <span class="text-danger">*</span></label>
                                    <input type="text" name="no_wa" id="no_whatsapp-update" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" id="email-update" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                <button type="submit" class="btn btn-success">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal Add New Mahasiswa -->
            <div class="modal fade" id="addNewMhs" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-primary">
                            <h5 class="modal-title">Menambah Mahasiswa Baru</h5>
                            <button type="button" class="close" data-dismiss="modal">
                                <span>&times;</span>
                            </button>
                        </div>
                        <form action="{{ route('mahasiswa.addNewMhs') }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <p class="text-secondary border-bottom pb-2">Identitas Pribadi</p>
                                
                                <div class="form-group">
                                    <label>Nama <span class="text-danger">*</span></label>
                                    <input type="text" name="nama" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>NIM <span class="text-danger">*</span></label>
                                    <input type="text" name="nim" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>Tahun Masuk <span class="text-danger">*</span></label>
                                    <input type="text" name="tahun_masuk" class="form-control" maxlength="4" pattern="\d{4}" required>
                                </div>

                                <div class="form-group">
                                    <label>Kelas <span class="text-danger">*</span></label>
                                    <select name="kelas" class="form-control" required>
                                        <option selected disabled>-Pilih Kelas-</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Prodi <span class="text-danger">*</span></label>
                                    <select name="id_prodi" class="form-control" required>
                                        <option selected disabled>-Pilih Prodi-</option>
                                        @foreach ($listprodi as $prodi)
                                            <option value="{{ $prodi->id_prodi }}">{{ $prodi->nama_prodi }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <p class="text-secondary border-bottom pb-2 mt-3">Kontak</p>

                                <div class="form-group">
                                    <label>Nomor WhatsApp <span class="text-danger">*</span></label>
                                    <input type="text" name="no_wa" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                <button type="submit" class="btn btn-success">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal Upload Excel -->
            <div class="modal fade" id="uploadExcel" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-primary">
                            <h5 class="modal-title">Tambah Akun Melalui Excel</h5>
                            <button type="button" class="close" data-dismiss="modal">
                                <span>&times;</span>
                            </button>
                        </form>
                        <form action="{{ route('import-mhs') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Upload Excel</label>
                                    <input type="file" name="file" class="form-control" accept=".xls,.xlsx,.csv" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                <button type="submit" class="btn btn-success">Pratinjau</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal Nonaktifkan -->
            <div class="modal fade" id="nonAktifMhs" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-danger">
                            <h5 class="modal-title text-white">Menonaktifkan Mahasiswa</h5>
                            <button type="button" class="close text-white" data-dismiss="modal">
                                <span>&times;</span>
                            </button>
                        </div>
                        <form action="{{ route('nonaktif-mhs') }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <h5 id="konfirmasi-pesan-nonaktif">Yakin ingin menonaktifkan Mahasiswa?</h5>
                                <input type="hidden" name="nim" id="nim-input-nonaktif">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-danger">Nonaktifkan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal Aktifkan -->
            <div class="modal fade" id="AktifMhs" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-success">
                            <h5 class="modal-title text-white">Aktifkan Mahasiswa</h5>
                            <button type="button" class="close text-white" data-dismiss="modal">
                                <span>&times;</span>
                            </button>
                        </div>
                        <form action="{{ route('aktif-mhs') }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <h5 id="konfirmasi-pesan-aktif">Yakin ingin mengaktifkan Mahasiswa?</h5>
                                <input type="hidden" name="nim" id="nim-input-aktif">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success">Aktifkan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
    <link rel="stylesheet" href="//cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css">
@stop

@section('js')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="//cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js"></script>

<script>
jQuery(document).ready(function($) {
    // Initialize DataTable
    $('#datatable').DataTable({
        responsive: true,
        columnDefs: [
            { targets: [0, -1], orderable: false }
        ],
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            zeroRecords: "Data tidak ditemukan",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data tersedia",
            infoFiltered: "(difilter dari total _MAX_ data)",
            paginate: {
                first: "<<",
                last: ">>",
                next: ">",
                previous: "<"
            }
        },
        drawCallback: function(settings) {
            let api = this.api();
            api.column(0, {page: 'current'}).nodes().each(function(cell, i) {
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
        if (p !== 'page' && p !== 'draw' && p !== 'start' && p !== 'length' && p !== 'order' && p !== 'columns' && p !== 'search') {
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

    // Modal handlers
    $(document).on('click', '.btn-update-mhs', function() {
        $('#nim-update').val($(this).data('nim'));
        $('#nama-update').val($(this).data('nama'));
        $('#email-update').val($(this).data('email'));
        $('#no_whatsapp-update').val($(this).data('no_whatsapp'));
        $('#tahun_ta-update').val($(this).data('tahun_ta'));
        $('#id_prodi-update').val($(this).data('id_prodi'));
        $('#kelas-update').val($(this).data('kelas'));
        $('#tahun_masuk-update').val($(this).data('tahun_masuk'));
    });

    $(document).on('click', '.btn-nonaktif-mhs', function() {
        var nama = $(this).data('nama');
        $('#nim-input-nonaktif').val($(this).data('nim'));
        $('#konfirmasi-pesan-nonaktif').text('Apakah Anda yakin ingin menonaktifkan mahasiswa ' + nama + '?');
    });

    $(document).on('click', '.btn-aktif-mhs', function() {
        var nama = $(this).data('nama');
        $('#nim-input-aktif').val($(this).data('nim'));
        $('#konfirmasi-pesan-aktif').text('Apakah Anda yakin ingin mengaktifkan mahasiswa ' + nama + '?');
    });
});
</script>
@stop
