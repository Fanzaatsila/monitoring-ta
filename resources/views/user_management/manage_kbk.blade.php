@extends('adminlte.layouts.app')

@section('content')
<div class="content-wrapper p-4">
    <h3>Manajemen Kelompok Bidang Keahlian (KBK)</h3>

    <div class="card mt-3">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Daftar KBK</h5>
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalTambahKBK">
                    <i class="fas fa-plus"></i> Tambah KBK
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

            <table id="tableKBK" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="25%">Nama KBK</th>
                        <th width="45%">Deskripsi</th>
                        <th width="10%">Jumlah Dosen</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kbk as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->kbk }}</td>
                        <td>{{ $item->deskripsi ?? '-' }}</td>
                        <td class="text-center">{{ $item->dosen_count }}</td>
                        <td>
                            <button type="button" class="btn btn-sm btn-warning" 
                                    data-toggle="modal" 
                                    data-target="#modalEditKBK{{ $item->id_kbk }}"
                                    title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" 
                                    onclick="confirmDelete({{ $item->id_kbk }})"
                                    title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                            <form id="delete-form-{{ $item->id_kbk }}" 
                                  action="{{ route('kbk.delete', $item->id_kbk) }}" 
                                  method="POST" 
                                  style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada data KBK</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah KBK -->
<div class="modal fade" id="modalTambahKBK" tabindex="-1" role="dialog" aria-labelledby="modalTambahKBKLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('kbk.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahKBKLabel">Tambah KBK Baru</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="kbk">Nama KBK <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="kbk" name="kbk" required>
                    </div>
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"></textarea>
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

<!-- Modal Edit KBK -->
@foreach($kbk as $item)
<div class="modal fade" id="modalEditKBK{{ $item->id_kbk }}" tabindex="-1" role="dialog" aria-labelledby="modalEditKBKLabel{{ $item->id_kbk }}" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('kbk.update', $item->id_kbk) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditKBKLabel{{ $item->id_kbk }}">Edit KBK</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="kbk_edit{{ $item->id_kbk }}">Nama KBK <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="kbk_edit{{ $item->id_kbk }}" name="kbk" value="{{ $item->kbk }}" required>
                    </div>
                    <div class="form-group">
                        <label for="deskripsi_edit{{ $item->id_kbk }}">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi_edit{{ $item->id_kbk }}" name="deskripsi" rows="3">{{ $item->deskripsi }}</textarea>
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
    $('#tableKBK').DataTable({
        "responsive": true,
        "lengthChange": true,
        "autoWidth": false,
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
        }
    });
});

function confirmDelete(id) {
    if (confirm('Apakah Anda yakin ingin menghapus KBK ini?')) {
        document.getElementById('delete-form-' + id).submit();
    }
}
</script>
@endsection
