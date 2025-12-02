@extends('adminlte.layouts.app')

@section('content')
<div class="content-wrapper p-4">
    <h3 class="mb-4">Data Dosen</h3>
    <hr>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('successrole'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('successrole') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-3">
                <div>
                    <button class="btn btn-primary updateRoleBulk">
                        <i class="fa fa-check"></i> Tampilkan Centang
                    </button>
                </div>
                <div style="gap: 0.5rem;">
                    <button class="btn btn-primary" data-toggle="modal" data-target="#uploadExcel">
                        <i class="fa fa-upload"></i> Unggah Excel
                    </button>
                    
                    <a href="{{ route('download.template-dosen') }}" class="btn btn-primary">
                        <i class="fa fa-download"></i> Unduh Format Excel
                    </a>
                    
                    <button class="btn btn-primary" data-toggle="modal" data-target="#addNewDosen">
                        <i class="fa fa-plus"></i> Tambah Dosen
                    </button>
                </div>
            </div>

            <div id="role_section" style="display: none;">
                <div class="mb-3">
                    <label for="new_role">Pilih Peran Baru:</label>
                    <select id="new_role" class="form-control">
                        <option value="">-- Pilih Peran --</option>
                        <option value="dosen">Dosen</option>
                        <option value="koordinator_ta">Koordinator TA</option>
                    </select>
                </div>
                <div class="d-flex justify-content-end mb-3">
                    <button id="updateRoleButton" class="btn btn-success">Ubah Peran</button>
                </div>
            </div>

            <table id="datatable" class="table table-striped">
                <thead class="bg-dark text-white">
                    <tr>
                        <th class="first_column"><input type="checkbox" id="select_all"></th>
                        <th>No</th>
                        <th>NIP</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>KBK</th>
                        <th>Peran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dosen as $d)
                    <tr>
                        <td class="first_column">
                            @if ($d->role_dosen != 'kajur')
                                <input type="checkbox" class="user_checkbox" value="{{ $d->nip }}">
                            @endif
                        </td>
                        <td></td>
                        <td>{{ $d->nip }}</td>
                        <td>{{ $d->nama }}</td>
                        <td>{{ $d->email }}</td>
                        <td>{{ $d->kbk ?? '-' }}</td>
                        <td>
                            @if ($d->role_dosen == 'koordinator_ta')
                                <span class="badge badge-primary">Koordinator TA</span>
                            @elseif ($d->role_dosen == 'kajur')
                                <span class="badge badge-success">Ketua Jurusan</span>
                            @else
                                <span class="badge badge-secondary">Dosen</span>
                            @endif
                        </td>
                        <td>
                            @if($d->status_user != 'nonaktif')
                                <button class="btn btn-danger btn-xs shadow btn-nonaktif-dosen" 
                                        title="Nonaktifkan Dosen" 
                                        data-toggle="modal" 
                                        data-target="#nonAktifDosen" 
                                        data-nip="{{ $d->nip }}"
                                        data-nama="{{ $d->nama }}">
                                    <i class="fas fa-power-off"></i>
                                </button>
                            @else
                                <button class="btn btn-success btn-xs shadow btn-aktif-dosen" 
                                        title="Aktifkan Dosen" 
                                        data-toggle="modal" 
                                        data-target="#AktifDosen" 
                                        data-nip="{{ $d->nip }}"
                                        data-nama="{{ $d->nama }}">
                                    <i class="fas fa-power-off"></i>
                                </button>
                            @endif

                            <button class="btn btn-warning btn-xs shadow btn-update-dosen" 
                                    title="Edit Data" 
                                    data-toggle="modal" 
                                    data-target="#updateDosen"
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
                                <button class="btn btn-primary btn-xs shadow btn-change-role" 
                                        title="Ubah Peran" 
                                        data-toggle="modal" 
                                        data-target="#changeRole"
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

            <!-- Modal Update Dosen -->
            <div class="modal fade" id="updateDosen" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-primary">
                            <h5 class="modal-title">Mengubah Data Dosen</h5>
                            <button type="button" class="close" data-dismiss="modal">
                                <span>&times;</span>
                            </button>
                        </div>
                        <form action="{{ route('dosen.updateDosen') }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <p class="text-secondary border-bottom pb-2">Identitas Pribadi</p>
                                
                                <div class="form-group">
                                    <label>Nama <span class="text-danger">*</span></label>
                                    <input type="text" name="nama" id="nama-update" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>NIP <span class="text-danger">*</span></label>
                                    <input type="text" name="nip" id="nip-update" class="form-control" readonly>
                                </div>

                                <div class="form-group">
                                    <label>ID Dosen <span class="text-danger">*</span></label>
                                    <input type="text" name="id" id="id_dosen-update" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>Kode Dosen <span class="text-danger">*</span></label>
                                    <input type="text" name="kode" id="kode_dosen-update" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>KBK <span class="text-danger">*</span></label>
                                    <select name="id_kbk" id="kbk-update" class="form-control" required>
                                        <option disabled>Pilih KBK</option>
                                        @foreach($listkbk as $kbk)
                                            <option value="{{ $kbk->id_kbk }}">{{ $kbk->kbk }}</option>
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

            <!-- Modal Change Role -->
            <div class="modal fade" id="changeRole" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-primary">
                            <h5 class="modal-title">Manajemen Peran Dosen</h5>
                            <button type="button" class="close" data-dismiss="modal">
                                <span>&times;</span>
                            </button>
                        </div>
                        <form action="{{ route('dosen.update_role') }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>NIP</label>
                                    <input type="text" name="nip" id="nip-input" class="form-control" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Nama</label>
                                    <input type="text" name="nama" id="nama-input" class="form-control" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Role Saat Ini</label>
                                    <select class="form-control" id="role-input" name="role">
                                        <option value="dosen">Dosen</option>
                                        <option value="koordinator_ta">Koordinator TA</option>
                                        <option value="kajur">Ketua Jurusan</option>
                                    </select>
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

            <!-- Modal Add New Dosen -->
            <div class="modal fade" id="addNewDosen" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-primary">
                            <h5 class="modal-title">Menambah Dosen Baru</h5>
                            <button type="button" class="close" data-dismiss="modal">
                                <span>&times;</span>
                            </button>
                        </div>
                        <form action="{{ route('dosen.add_new_dosen') }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <p class="text-secondary border-bottom pb-2">Identitas Pribadi</p>
                                
                                <div class="form-group">
                                    <label>Nama <span class="text-danger">*</span></label>
                                    <input type="text" name="nama" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>NIP <span class="text-danger">*</span></label>
                                    <input type="text" name="nip" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>ID Dosen <span class="text-danger">*</span></label>
                                    <input type="text" name="id" class="form-control" placeholder="Misal: AE (sebagai Ardhian Ekawijana)" required>
                                </div>

                                <div class="form-group">
                                    <label>Kode Dosen <span class="text-danger">*</span></label>
                                    <input type="text" name="kode" class="form-control" placeholder="Misal: KO001N" required>
                                </div>

                                <div class="form-group">
                                    <label>KBK <span class="text-danger">*</span></label>
                                    <select name="id_kbk" class="form-control" required>
                                        <option selected disabled>Pilih KBK</option>
                                        @foreach($listkbk as $kbk)
                                            <option value="{{ $kbk->id_kbk }}">{{ $kbk->kbk }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Status <span class="text-danger">*</span></label>
                                    <select name="status_dosen" class="form-control" required>
                                        <option selected disabled>Pilih Status</option>
                                        <option value="aktif">Aktif</option>
                                        <option value="nonaktif">Non Aktif</option>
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

            <!-- Modal Nonaktifkan -->
            <div class="modal fade" id="nonAktifDosen" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-danger">
                            <h5 class="modal-title text-white">Menonaktifkan Dosen</h5>
                            <button type="button" class="close text-white" data-dismiss="modal">
                                <span>&times;</span>
                            </button>
                        </div>
                        <form action="{{ route('nonaktif-dosen') }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <h5 id="konfirmasi-pesan-nonaktif">Yakin ingin menonaktifkan dosen?</h5>
                                <input type="hidden" name="nip" id="nip-input-nonaktif">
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
            <div class="modal fade" id="AktifDosen" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-success">
                            <h5 class="modal-title text-white">Mengaktifkan Dosen</h5>
                            <button type="button" class="close text-white" data-dismiss="modal">
                                <span>&times;</span>
                            </button>
                        </div>
                        <form action="{{ route('aktif-dosen') }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <h5 id="konfirmasi-pesan-aktif">Yakin ingin mengaktifkan dosen?</h5>
                                <input type="hidden" name="nip" id="nip-input-aktif">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success">Aktifkan</button>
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
                        </div>
                        <form action="{{ route('import-dosen') }}" method="POST" enctype="multipart/form-data">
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
        </div>
    </div>
</div>
@stop

@section('css')
    <link rel="stylesheet" href="//cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css">
@stop

@section('js')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script src="//cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js"></script>

<script>
jQuery(document).ready(function($) {
    // Initialize DataTable
    var table = $('#datatable').DataTable({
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
            api.column(1, {page: 'current'}).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
            });
        }
    });

    // Toggle bulk role update section
    $('.updateRoleBulk').on('click', function() {
        $('#role_section').toggle();
        $('.first_column').toggle();
    });

    // Select all checkboxes
    $('#select_all').on('click', function() {
        $('.user_checkbox').prop('checked', this.checked);
    });

    // Modal handlers
    $(document).on('click', '.btn-update-dosen', function() {
        $('#nip-update').val($(this).data('nip'));
        $('#nama-update').val($(this).data('nama'));
        $('#id_dosen-update').val($(this).data('id_dosen'));
        $('#kode_dosen-update').val($(this).data('kode_dosen'));
        $('#kbk-update').val($(this).data('id_kbk'));
        $('#no_whatsapp-update').val($(this).data('no_whatsapp'));
        $('#email-update').val($(this).data('email'));
    });

    $(document).on('click', '.btn-change-role', function() {
        $('#nip-input').val($(this).data('nip'));
        $('#nama-input').val($(this).data('nama'));
        $('#role-input').val($(this).data('role'));
    });

    $(document).on('click', '.btn-nonaktif-dosen', function() {
        var nama = $(this).data('nama');
        $('#nip-input-nonaktif').val($(this).data('nip'));
        $('#konfirmasi-pesan-nonaktif').text('Apakah Anda yakin ingin menonaktifkan dosen ' + nama + '?');
    });

    $(document).on('click', '.btn-aktif-dosen', function() {
        var nama = $(this).data('nama');
        $('#nip-input-aktif').val($(this).data('nip'));
        $('#konfirmasi-pesan-aktif').text('Apakah Anda yakin ingin mengaktifkan dosen ' + nama + '?');
    });

    // Bulk role update
    $('#updateRoleButton').on('click', function() {
        var selectedNips = [];
        $('.user_checkbox:checked').each(function() {
            selectedNips.push($(this).val());
        });

        var newRole = $('#new_role').val();

        if (selectedNips.length === 0) {
            alert('Pilih setidaknya satu dosen');
            return;
        }

        if (!newRole) {
            alert('Pilih peran terlebih dahulu');
            return;
        }

        $.ajax({
            url: '{{ route("updateBulkRole") }}',
            type: 'POST',
            data: {
                nips: selectedNips,
                role: newRole,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                alert('Berhasil mengubah peran');
                location.reload();
            },
            error: function(xhr) {
                alert('Gagal mengubah peran');
            }
        });
    });
});
</script>
@stop
