<?php

namespace App\Http\Controllers;

use App\Models\KbkModel;
use App\Models\ProdiModel;
use App\Models\MahasiswaModel;
use App\Models\DosenModel;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public function manage_dosen()
    {   
        $now = now();
        $missingDosenUsers = User::query()
            ->where('role', 2)
            ->whereNotIn('nomor_induk', function ($query) {
                $query->select('nip')->from('tbl_dosen');
            })
            ->whereNotIn('email', function ($query) {
                $query->select('email')->from('tbl_dosen');
            })
            ->select(['nomor_induk', 'name', 'email'])
            ->get();

        if ($missingDosenUsers->isNotEmpty()) {
            DB::table('tbl_dosen')->insert(
                $missingDosenUsers
                    ->map(function ($user) use ($now) {
                        return [
                            'nip' => (string) $user->nomor_induk,
                            'nama' => $user->name,
                            'email' => $user->email,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    })
                    ->all()
            );
        }

        $dosen = DB::table('tbl_dosen')
            ->join('users', 'tbl_dosen.nip', '=', 'users.nomor_induk')
            ->leftJoin('tbl_kbk', 'tbl_dosen.id_kbk', '=', 'tbl_kbk.id_kbk')
            ->select(
                'tbl_dosen.*', 
                'users.name as nama', 
                'users.email', 
                'users.no_whatsapp',
                'users.status_user',
                'tbl_kbk.kbk'
            )
            ->get();
        $listkbk = KbkModel::all();
        return view('user_management.manage_dosen', compact('dosen', 'listkbk'));
    }

    public function manage_mhs(Request $request)
    {
        $now = now();
        $missingMahasiswaUsers = User::query()
            ->where('role', 3)
            ->whereNotIn('nomor_induk', function ($query) {
                $query->select('nim')->from('tbl_mahasiswa');
            })
            ->whereNotIn('email', function ($query) {
                $query->select('email')->from('tbl_mahasiswa');
            })
            ->select(['nomor_induk', 'name', 'email'])
            ->get();

        if ($missingMahasiswaUsers->isNotEmpty()) {
            DB::table('tbl_mahasiswa')->insert(
                $missingMahasiswaUsers
                    ->map(function ($user) use ($now) {
                        return [
                            'nim' => (string) $user->nomor_induk,
                            'nama' => $user->name,
                            'email' => $user->email,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    })
                    ->all()
            );
        }

        $query = DB::table('tbl_mahasiswa')
            ->join('users', 'tbl_mahasiswa.nim', '=', 'users.nomor_induk')
            ->leftJoin('tbl_prodi', 'tbl_mahasiswa.id_prodi', '=', 'tbl_prodi.id_prodi')
            ->select(
                'tbl_mahasiswa.*', 
                'users.name as nama', 
                'tbl_prodi.nama_prodi', 
                'users.email', 
                'users.no_whatsapp', 
                'users.status_user'
            );

        if ($request->filled('prodi')) {
            $query->where('tbl_mahasiswa.id_prodi', $request->input('prodi'));
        }

        if ($request->filled('tahun_masuk')) {
            $query->where('tbl_mahasiswa.tahun_masuk', $request->input('tahun_masuk'));
        }
        
        $mahasiswa = $query->get();
        $listprodi = ProdiModel::all();
        return view('user_management.manage_mhs', compact('mahasiswa', 'listprodi'));
    }

    // KBK Management
    public function manage_kbk()
    {
        $kbk = KbkModel::withCount('dosen')->get();
        return view('user_management.manage_kbk', compact('kbk'));
    }

    public function store_kbk(Request $request)
    {
        $request->validate([
            'kbk' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        KbkModel::create([
            'kbk' => $request->kbk,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->back()->with('success', 'KBK berhasil ditambahkan');
    }

    public function update_kbk(Request $request, $id)
    {
        $request->validate([
            'kbk' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        $kbk = KbkModel::findOrFail($id);
        $kbk->update([
            'kbk' => $request->kbk,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->back()->with('success', 'KBK berhasil diupdate');
    }

    public function delete_kbk($id)
    {
        $kbk = KbkModel::findOrFail($id);
        
        // Check if KBK has associated dosen
        if ($kbk->dosen()->count() > 0) {
            return redirect()->back()->with('error', 'KBK tidak dapat dihapus karena masih memiliki dosen terkait');
        }

        $kbk->delete();
        return redirect()->back()->with('success', 'KBK berhasil dihapus');
    }

    // Prodi Management
    public function manage_prodi()
    {
        $prodi = ProdiModel::withCount('mahasiswa')->get();
        return view('user_management.manage_prodi', compact('prodi'));
    }

    public function store_prodi(Request $request)
    {
        $request->validate([
            'nama_prodi' => 'required|string|max:100',
            'kode_prodi' => 'required|string|max:20',
        ]);

        ProdiModel::create([
            'nama_prodi' => $request->nama_prodi,
            'kode_prodi' => $request->kode_prodi,
        ]);

        return redirect()->back()->with('success', 'Prodi berhasil ditambahkan');
    }

    public function update_prodi(Request $request, $id)
    {
        $request->validate([
            'nama_prodi' => 'required|string|max:100',
            'kode_prodi' => 'required|string|max:20',
        ]);

        $prodi = ProdiModel::findOrFail($id);
        $prodi->update([
            'nama_prodi' => $request->nama_prodi,
            'kode_prodi' => $request->kode_prodi,
        ]);

        return redirect()->back()->with('success', 'Prodi berhasil diupdate');
    }

    public function delete_prodi($id)
    {
        $prodi = ProdiModel::findOrFail($id);
        
        // Check if Prodi has associated mahasiswa
        if ($prodi->mahasiswa()->count() > 0) {
            return redirect()->back()->with('error', 'Prodi tidak dapat dihapus karena masih memiliki mahasiswa terkait');
        }

        $prodi->delete();
        return redirect()->back()->with('success', 'Prodi berhasil dihapus');
    }
}
