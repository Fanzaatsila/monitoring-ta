@extends('adminlte.layouts.app')

@section('content')
<div class="content-wrapper p-4">
    <h3>Manajemen Program Studi (Prodi)</h3>

    <div class="card mt-3">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Daftar Prodi</h5>
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalTambahProdi">
                    <i class="fas fa-plus"></i> Tambah Prodi
                </button>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <table id="tableProdi" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="20%">Kode Prodi</th>
                        <th width="45%">Nama Prodi</th>
                        <th width="15%">Jumlah Mahasiswa</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($prodi as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->kode_prodi }}</td>
                        <td>{{ $item->nama_prodi }}</td>
                        <td class="text-center">{{ $item->mahasiswa_count }}</td>
                        <td>
                            <button type="button" class="btn btn-sm btn-warning" 
                                    data-toggle="modal" 
                                    data-target="#modalEditProdi{{ $item->id_prodi }}"
                                    title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" 
                                    onclick="confirmDelete({{ $item->id_prodi }})"
                                    title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                            <form id="delete-form-{{ $item->id_prodi }}" 
                                  action="{{ route('prodi.delete', $item->id_prodi) }}" 
                                  method="POST" 
                                  style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada data Prodi</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Prodi -->
<div class="modal fade" id="modalTambahProdi" tabindex="-1" role="dialog" aria-labelledby="modalTambahProdiLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('prodi.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahProdiLabel">Tambah Prodi Baru</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="kode_prodi">Kode Prodi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="kode_prodi" name="kode_prodi" placeholder="Contoh: D3-TI" required>
                    </div>
                    <div class="form-group">
                        <label for="nama_prodi">Nama Prodi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_prodi" name="nama_prodi" placeholder="Contoh: D3 Teknik Informatika" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Prodi -->
@foreach($prodi as $item)
<div class="modal fade" id="modalEditProdi{{ $item->id_prodi }}" tabindex="-1" role="dialog" aria-labelledby="modalEditProdiLabel{{ $item->id_prodi }}" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('prodi.update', $item->id_prodi) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditProdiLabel{{ $item->id_prodi }}">Edit Prodi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="kode_prodi_edit{{ $item->id_prodi }}">Kode Prodi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="kode_prodi_edit{{ $item->id_prodi }}" name="kode_prodi" value="{{ $item->kode_prodi }}" required>
                    </div>
                    <div class="form-group">
                        <label for="nama_prodi_edit{{ $item->id_prodi }}">Nama Prodi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_prodi_edit{{ $item->id_prodi }}" name="nama_prodi" value="{{ $item->nama_prodi }}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

@endsection

@section('js')
<script>
$(document).ready(function() {
    $('#tableProdi').DataTable({
        "responsive": true,
        "lengthChange": true,
        "autoWidth": false,
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
        }
    });
});

function confirmDelete(id) {
    if (confirm('Apakah Anda yakin ingin menghapus Prodi ini?')) {
        document.getElementById('delete-form-' + id).submit();
    }
}
</script>
@endsection
