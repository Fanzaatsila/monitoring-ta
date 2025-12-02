@extends('adminlte.layouts.app')

@section('title', 'Data Dosen')

@section('content_header')
    <h1>Data Dosen</h1>
@stop

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('successrole'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('successrole') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between flex-wrap mb-3">
                <div>
                    <button class="btn btn-primary mb-2 updateRoleBulk">
                        <i class="fa fa-check"></i> Tampilkan Centang
                    </button>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#uploadExcel">
                        <i class="fa fa-upload"></i> Unggah Excel
                    </button>
                    
                    <a href="{{ route('download.template-dosen') }}" class="btn btn-primary mb-2">
                        <i class="fa fa-download"></i> Unduh Format Excel
                    </a>
                    
                    <button class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#addNewDosen">
                        <i class="fa fa-plus"></i> Tambah Dosen
                    </button>
                </div>
            </div>

            <div id="role_section" style="display: none;">
                <div class="mb-3">
                    <label for="new_role" class="form-label">Pilih Peran Baru:</label>
                    <select id="new_role" class="form-select">
                        <option value="">-- Pilih Peran --</option>
                        <option value="dosen">Dosen</option>
                        <option value="koordinator_ta">Koordinator TA</option>
                    </select>
                </div>
                <div class="d-flex justify-content-end mb-3">
                    <button id="updateRoleButton" class="btn btn-success">Ubah Peran</button>
                </div>
            </div>

            <div class="table-responsive">
                <table id="datatable" class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th class="first_column"><input type="checkbox" id="select_all"></th>
                            <th>No</th>
                            <th>NIP</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Peran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dosen as $d)
                        <tr>
                            <td class="first_column">
                                @if ($d->role_dosen != 'kajur')
                                    <input type="checkbox" class="user_checkbox form-check-input" value="{{ $d->nip }}">
                                @endif
                            </td>
                            <td></td>
                            <td>{{ $d->nip }}</td>
                            <td>{{ $d->nama }}</td>
                            <td>{{ $d->email }}</td>
                            <td>
                                @if ($d->role_dosen == 'koordinator_ta')
                                    <span class="badge bg-primary">Koordinator TA</span>
                                @elseif ($d->role_dosen == 'kajur')
                                    <span class="badge bg-success">Ketua Jurusan</span>
                                @else
                                    <span class="badge bg-secondary">Dosen</span>
                                @endif
                            </td>
                            <td>    
                                @if($d->status_user != 'nonaktif')
                                    <button class="btn btn-danger btn-sm shadow-sm btn-nonaktif-dosen" 
                                            title="Nonaktifkan Dosen" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#nonAktifDosen" 
                                            data-nip="{{ $d->nip }}"
                                            data-nama="{{ $d->nama }}">
                                        <i class="fas fa-power-off"></i>
                                    </button>
                                @else
                                    <button class="btn btn-success btn-sm shadow-sm btn-aktif-dosen" 
                                            title="Aktifkan Dosen" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#aktifDosen" 
                                            data-nip="{{ $d->nip }}"
                                            data-nama="{{ $d->nama }}">
                                        <i class="fas fa-power-off"></i> 
                                    </button>
                                @endif

                                <button class="btn btn-warning btn-sm shadow-sm btn-update-dosen" 
                                        title="Edit Data" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#updateDosen"
                                        data-nip="{{ $d->nip }}"
                                        data-nama="{{ $d->nama }}"
                                        data-role="{{ $d->role_dosen }}"
                                        data-id_dosen="{{ $d->id_dosen }}"
                                        data-email="{{ $d->email }}"
                                        data-no_whatsapp="{{ $d->no_whatsapp }}"
                                        data-kode_dosen="{{ $d->kode_dosen }}"
                                        data-id_kbk="{{ $d->id_kbk }}">
                                    <i class="fas fa-edit"></i>
                                </button>

                                @if($d->role_dosen != 'kajur')
                                    <button class="btn btn-primary btn-sm shadow-sm btn-change-role" 
                                            title="Ubah Peran" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#changeRole"
                                            data-nip="{{ $d->nip }}"
                                            data-nama="{{ $d->nama }}"
                                            data-role="{{ $d->role_dosen }}">
                                        <i class="fas fa-user-cog"></i> 
                                    </button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Update Dosen -->
<div class="modal fade" id="updateDosen" tabindex="-1" aria-labelledby="updateDosenLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="updateDosenLabel">Mengubah Data Dosen</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('dosen.updateDosen') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="text-secondary border-bottom pb-2">Identitas Pribadi</p>
                    
                    <div class="mb-3">
                        <label for="nama-update" class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" name="nama" pattern="[A-Za-z\s.,]+" id="nama-update" class="form-control" placeholder="Nama Lengkap" required>
                    </div>

                    <div class="mb-3">
                        <label for="nip-update" class="form-label">NIP <span class="text-danger">*</span></label>
                        <input type="text" name="nip" id="nip-update" class="form-control" placeholder="NIP" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="id_dosen-update" class="form-label">ID Dosen <span class="text-danger">*</span></label>
                        <input type="text" name="id" id="id_dosen-update" class="form-control" placeholder="ID" required>
                    </div>

                    <div class="mb-3">
                        <label for="kode_dosen-update" class="form-label">Kode Dosen <span class="text-danger">*</span></label>
                        <input type="text" name="kode" id="kode_dosen-update" class="form-control" placeholder="Kode" required>
                    </div>

                    <div class="mb-3">
                        <label for="kbk-update" class="form-label">KBK <span class="text-danger">*</span></label>
                        <select name="id_kbk" id="kbk-update" class="form-select" required>
                            <option selected disabled>Pilih KBK ....</option>
                            @foreach($listkbk as $kbk)
                                <option value="{{ $kbk->id_kbk }}">{{ $kbk->kbk }}</option>
                            @endforeach
                        </select>
                    </div>

                    <p class="text-secondary border-bottom pb-2">Kontak</p>

                    <div class="mb-3">
                        <label for="no_whatsapp-update" class="form-label">Nomor Whatsapp <span class="text-danger">*</span></label>
                        <input type="text" name="no_wa" id="no_whatsapp-update" class="form-control" placeholder="Nomor Whatsapp" required>
                    </div>

                    <div class="mb-3">
                        <label for="email-update" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email-update" class="form-control" placeholder="Email" readonly>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Change Role -->
<div class="modal fade" id="changeRole" tabindex="-1" aria-labelledby="changeRoleLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="changeRoleLabel">Manajemen Peran Dosen</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('dosen.update_role') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nip-input" class="form-label">NIP</label>
                        <input type="text" name="nip" class="form-control" id="nip-input" placeholder="NIP" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="nama-input" class="form-label">Nama</label>
                        <input type="text" name="nama" pattern="[A-Za-z\s.,]+" class="form-control" id="nama-input" placeholder="Nama" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="role-input" class="form-label">Role Saat Ini</label>
                        <select class="form-select" id="role-input" name="role">
                            <option value="dosen">Dosen</option>
                            <option value="koordinator_ta">Koordinator TA</option>
                            <option value="kajur">Ketua Jurusan</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Add New Dosen -->
<div class="modal fade" id="addNewDosen" tabindex="-1" aria-labelledby="addNewDosenLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="addNewDosenLabel">Menambah Dosen Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('dosen.add_new_dosen') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="text-secondary border-bottom pb-2">Identitas Pribadi</p>

                    <div class="mb-3">
                        <label for="nama-add" class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" name="nama" pattern="[A-Za-z\s.,]+" id="nama-add" class="form-control" placeholder="Nama Lengkap" required>
                    </div>

                    <div class="mb-3">
                        <label for="nip-add" class="form-label">NIP <span class="text-danger">*</span></label>
                        <input type="text" name="nip" id="nip-add" class="form-control" placeholder="NIP" required>
                    </div>

                    <div class="mb-3">
                        <label for="id-add" class="form-label">ID Dosen <span class="text-danger">*</span></label>
                        <input type="text" name="id" id="id-add" class="form-control" placeholder="Misal: AE (sebagai Ardhian Ekawijana)" required>
                    </div>

                    <div class="mb-3">
                        <label for="kode-add" class="form-label">Kode Dosen <span class="text-danger">*</span></label>
                        <input type="text" name="kode" id="kode-add" class="form-control" placeholder="Misal: KO001N" required>
                    </div>

                    <div class="mb-3">
                        <label for="kbk-add" class="form-label">KBK <span class="text-danger">*</span></label>
                        <select name="id_kbk" id="kbk-add" class="form-select" required>
                            <option selected disabled>Pilih KBK ....</option>
                            @foreach($listkbk as $kbk)
                                <option value="{{ $kbk->id_kbk }}">{{ $kbk->kbk }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="status-add" class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status_dosen" id="status-add" class="form-select" required>
                            <option selected disabled>Pilih Status ....</option>
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Non Aktif</option>
                        </select>
                    </div>

                    <p class="text-secondary border-bottom pb-2">Kontak</p>

                    <div class="mb-3">
                        <label for="no_wa-add" class="form-label">Nomor Whatsapp <span class="text-danger">*</span></label>
                        <input type="text" name="no_wa" id="no_wa-add" class="form-control" placeholder="Nomor Whatsapp" required>
                    </div>

                    <div class="mb-3">
                        <label for="email-add" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email-add" class="form-control" placeholder="Email" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Upload Excel -->
<div class="modal fade" id="uploadExcel" tabindex="-1" aria-labelledby="uploadExcelLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="uploadExcelLabel">Tambah Akun Melalui Excel</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('import-dosen') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="file-upload" class="form-label">Upload Excel <span class="text-danger">*</span></label>
                        <input type="file" name="file" id="file-upload" class="form-control" accept=".xls,.xlsx,.csv" required>
                        <small class="form-text text-muted">Format file yang diizinkan: .xls, .xlsx, .csv</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-success">Pratinjau</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Nonaktif Dosen -->
<div class="modal fade" id="nonAktifDosen" tabindex="-1" aria-labelledby="nonAktifDosenLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="nonAktifDosenLabel">Menonaktifkan Dosen</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('nonaktif-dosen') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <h5 id="konfirmasi-pesan-nonaktif">Yakin ingin menonaktifkan Dosen?</h5>
                    <input type="hidden" name="nip" id="nip-input-nonaktif">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Nonaktifkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Aktif Dosen -->
<div class="modal fade" id="aktifDosen" tabindex="-1" aria-labelledby="aktifDosenLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="aktifDosenLabel">Aktifkan Dosen</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('aktif-dosen') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <h5 id="konfirmasi-pesan-aktif">Yakin ingin mengaktifkan Dosen?</h5>
                    <input type="hidden" name="nip" id="nip-input-aktif">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Aktifkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    .first_column {
        display: none;
    }
    
    .gap-2 {
        gap: 0.5rem;
    }
    
    .table-responsive {
        overflow-x: auto;
    }
    
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
</style>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Bootstrap 5 Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
jQuery(document).ready(function($) {
    // Initialize DataTable
    $('#datatable').DataTable({
        responsive: true,
        paging: false,
        dom: 't',
        columnDefs: [
            { targets: [1, 6], orderable: false }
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
        drawCallback: function (settings) {
            let api = this.api();
            api.column(1, { page: 'current' }).nodes().each(function (cell, i) {
                cell.innerHTML = i + 1;
            });
        }
    });

    // Toggle checkbox column visibility
    const button = document.querySelector('.updateRoleBulk');
    const columns = document.querySelectorAll('.first_column');

    if (button) {
        button.addEventListener('click', function() {
            if (columns[0].style.display === 'none' || columns[0].style.display === '') {
                document.querySelectorAll('.first_column').forEach(el => {
                    el.style.display = 'table-cell';
                });
                button.classList.remove('btn-primary');
                button.classList.add('btn-danger');
                button.innerHTML = '<i class="fa fa-times"></i> Sembunyikan Centang';
                $('#role_section').show();
            } else {
                document.querySelectorAll('.first_column').forEach(el => {
                    el.style.display = 'none';
                });
                button.classList.remove('btn-danger');
                button.classList.add('btn-primary');
                button.innerHTML = '<i class="fa fa-check"></i> Tampilkan Centang';
                $('#role_section').hide();
            }
        });
    }

    // Select all checkboxes
    $('#select_all').on('change', function () {
        $('.user_checkbox').prop('checked', this.checked);
    });

    // Update bulk role
    $('#updateRoleButton').on('click', function () {
        var selectedUsers = $('.user_checkbox:checked').map(function () {
            return $(this).val();
        }).get();

        var newRole = $('#new_role').val();

        if (selectedUsers.length === 0 || newRole === "") {
            Swal.fire({
                title: "Perhatian!",
                text: "Pilih satu / lebih user dan role baru!",
                icon: "warning",
                confirmButtonText: "OK"
            });
            return;
        }

        $.ajax({
            url: "{{ route('updateBulkRole') }}",
            type: "POST",
            data: {
                nip: selectedUsers,
                role_dosen: newRole,
                _token: "{{ csrf_token() }}"
            },
            success: function () {
                Swal.fire({
                    title: "Berhasil!",
                    text: "Peran dosen berhasil diperbarui!",
                    icon: "success",
                    confirmButtonText: "OK"
                }).then(() => {
                    location.reload();
                });
            },
            error: function () {
                Swal.fire({
                    title: "Error!",
                    text: "Terjadi kesalahan, coba lagi.",
                    icon: "error",
                    confirmButtonText: "OK"
                });
            }
        });
    });

    // File input validation
    const fileInput = document.querySelector('#file-upload');
    if (fileInput) {
        const allowedExtensions = ['xls', 'xlsx', 'csv'];

        fileInput.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;

            const fileExtension = file.name.split('.').pop().toLowerCase();
            if (!allowedExtensions.includes(fileExtension)) {
                Swal.fire({
                    title: "File Tidak Valid!",
                    text: "File harus berformat .xls, .xlsx, atau .csv!",
                    icon: "error",
                    confirmButtonText: "OK"
                });
                this.value = '';
            }
        });
    }

    // Modal data population - Change Role
    $(document).on('click', '.btn-change-role', function() {
        var data = $(this).data();
        $("#nip-input").val(data.nip);
        $("#nama-input").val(data.nama);
        $("#role-input").val(data.role);
    });

    // Modal data population - Update Dosen
    $(document).on('click', '.btn-update-dosen', function() {
        var data = $(this).data();
        $("#nip-update").val(data.nip);
        $("#nama-update").val(data.nama);
        $("#email-update").val(data.email);
        $("#no_whatsapp-update").val(data.no_whatsapp);
        $("#id_dosen-update").val(data.id_dosen);
        $("#kode_dosen-update").val(data.kode_dosen);
        $("#kbk-update").val(data.id_kbk);
    });

    // Modal data population - Nonaktif Dosen
    $(document).on('click', '.btn-nonaktif-dosen', function() {
        var data = $(this).data();
        $("#nip-input-nonaktif").val(data.nip);
        $("#konfirmasi-pesan-nonaktif").text(
            `Apakah Anda yakin ingin menonaktifkan dosen ${data.nama}?`
        );
    });

    // Modal data population - Aktif Dosen
    $(document).on('click', '.btn-aktif-dosen', function() {
        var data = $(this).data();
        $("#nip-input-aktif").val(data.nip);
        $("#konfirmasi-pesan-aktif").text(
            `Apakah Anda yakin ingin mengaktifkan dosen ${data.nama}?`
        );
    });
});
</script>
@endsection
