<?php

namespace App\Http\Controllers;

use App\Models\MahasiswaModel;
use App\Models\ProdiModel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ManageMahasiswaController extends Controller
{
    public function addNewMhs(Request $request){
        $request->validate([
            'nim' => 'required|unique:users,nomor_induk',
            'email' => [
                'required',
                'email',
                'unique:users,email',
                'regex:/^[a-zA-Z0-9._%+-]+@polban\.ac\.id$/'
            ],            
            'nama' => 'required|string',
            'id_prodi' => 'required',
            'tahun_masuk' => 'required',
            'kelas' => 'required',
            'no_wa' => ['required', 'between:1,15', 'regex:/^[0-9\-]+$/']
        ],[
            'nim.unique' => 'NIM sudah terdaftar, silahkan masukkan NIM yang lain',
            'email.unique' => 'Email sudah terdaftar, silahkan masukkan email yang lain',
            'no_wa.required' => 'Nomor WhatsApp wajib diisi. Jika kosong isi dengan -',
            'no_wa.between' => 'Nomor WhatsApp maksimal sampai 15 digit.',
            'no_wa.regex' => 'Nomor WhatsApp hanya boleh berisi angka / -.',
            'id_prodi.required' => 'Program Studi tidak terpilih, Harus dipilih.',
            'tahun_masuk.required' => 'Tahun Masuk tidak terpilih, Harus dipilih.',
            'kelas.required' => 'Kelas tidak terpilih, Harus dipilih.',
            'nama.required' => 'Nama tidak boleh kosong.',
            'email.required' => 'Email tidak boleh kosong.',
            'nim.required' => 'NIM tidak boleh kosong.',
            'email.email' => 'Format email tidak valid.',
            'email.regex' => 'Harap menggunakan email Polban dengan domain @polban.ac.id',
        ]);

        $password = Str::random(8);
        DB::beginTransaction();

        $prodi = ProdiModel::find($request->id_prodi);
        $prodiName = $prodi->nama_prodi;
        $prodiPrefix = substr($prodiName, 0, 2);

        if ($prodiPrefix === 'D3') {
            $tahunTA = $request->tahun_masuk + 3;
        } elseif ($prodiPrefix === 'D4') {
            $tahunTA = $request->tahun_masuk + 4;
        } else {
            $tahunTA = $request->tahun_masuk + 3; // default
        }

        try {
            User::create([
                'nomor_induk' => $request->nim,
                'email' => $request->email,
                'name' => $request->nama,
                'no_whatsapp' => $request->no_wa,
                'photo' => 'default.jpg',
                'role' => 1, // role mahasiswa
                'role_user' => 'mahasiswa',
                'status_user' => 'aktif',
                'password' => Hash::make($password)
            ]);
            
            MahasiswaModel::create([
                'nim' => $request->nim,
                'nama' => $request->nama,
                'email' => $request->email,
                'tahun_masuk' => $request->tahun_masuk,
                'kelas' => $request->kelas,
                'id_prodi' => $request->id_prodi,
                'status_ta' => 'mahasiswa_non_ta',
                'tahun_ta' => $tahunTA
            ]);

            DB::commit();
            return redirect()->route('manage.mhs')->with('success', "Mahasiswa berhasil ditambahkan!");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('manage.mhs')->with('error', 'Gagal menambah mahasiswa: ' . $e->getMessage());
        }
    }

    public function updateMhs(Request $request)
    {
        $user_updated = User::where('nomor_induk', $request->nim)->first();
        $request->validate([
            'nim' => [
                'required',
                Rule::unique('users', 'nomor_induk')->ignore($user_updated->id),
            ],
            'email' => [
               'required',
                'email',
                'regex:/^[a-zA-Z0-9._%+-]+@polban\.ac\.id$/',
                Rule::unique('users', 'email')->ignore($user_updated->id),
            ],
            'nama' => 'required|string',
            'tahun_ta' => 'required',
            'kelas' => 'required',
            'no_wa' => ['required', 'between:1,15', 'regex:/^[0-9\-]+$/'],
            'tahun_masuk' => 'required',
            'id_prodi' => 'required',
        ],[
            'nim.required' => 'NIM tidak boleh kosong.',
            'email.required' => 'Email tidak boleh kosong.',
            'email.email' => 'Format email tidak valid.',
            'email.regex' => 'Harap menggunakan email Polban dengan domain @polban.ac.id',
            'nim.unique' => 'NIM sudah terdaftar, silahkan masukkan NIM yang lain',
            'email.unique' => 'Email sudah terdaftar, silahkan masukkan email yang lain',
            'tahun_ta.required' => 'Tahun TA wajib diisi.',
            'no_wa.between' => 'Nomor WhatsApp maksimal sampai 15 digit.',
            'no_wa.regex' => 'Nomor WhatsApp hanya boleh berisi angka / -.'
        ]); 

        $nim = $request->nim;
        DB::beginTransaction();
        try {
            $user = User::where('nomor_induk', $nim)->first();
            $user->update([
                'name' => $request->nama,
                'no_whatsapp' => $request->no_wa,
            ]);
            
            $mahasiswa = MahasiswaModel::where('nim', $request->nim)->first();
            $mahasiswa->update([
                'nama' => $request->nama,
                'kelas' => $request->kelas,
                'tahun_masuk' => $request->tahun_masuk,
                'id_prodi' => $request->id_prodi,
                'tahun_ta' => $request->tahun_ta,
            ]);

            DB::commit();
            return redirect()->route('manage.mhs')->with('success', 'Data mahasiswa berhasil diubah!');           
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('manage.mhs')->with('error', 'Gagal mengubah mahasiswa: ' . $e->getMessage());
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        $file = $request->file('file');
        $spreadsheet = IOFactory::load($file->getPathname());
        $sheet = $spreadsheet->getActiveSheet();
        $columns = $sheet->toArray();

        array_shift($columns);
        
        $data = [];
        foreach ($columns as $col) {
            if (empty($col[0]) || empty($col[1]) || empty($col[2]) || empty($col[3])) {
                continue;
            }
            $isUsernameExisting = User::where('nomor_induk', $col[0])->exists();
            $isEmailExisting = User::where('email', $col[2])->exists();
            $data[] = [
                'username' => $col[0],
                'nama' => $col[1],
                'email' => $col[2],
                'tahun_masuk' => $col[3],
                'kelas' => $col[4],
                'no_wa' => $col[5],
                'emailExist' => $isEmailExisting,
                'usernameExist' => $isUsernameExisting,
            ];
        }
        
        return redirect()->route('previewDataMhs')->with('importedData', $data);
    }

    public function previewDataMhs()
    {
        $data = session('importedData', []);
        $prodi = ProdiModel::all();
        return view('user_management.preview-data-mhs', compact('data', 'prodi'));
    }

    public function inputBulk(Request $request){
        $validatedData = $request->validate([
            'data.*.username' => 'required|string|unique:users,nomor_induk|max:22',
            'data.*.nama' => 'required|string',
            'data.*.email' => 'required|email|unique:users,email|regex:/^[a-zA-Z0-9._%+-]+@polban\.ac\.id$/',
            'data.*.tahun_masuk' => 'required|integer',
            'data.*.kelas' => 'required|string',
            'data.*.no_wa' => ['required', 'between:1,15', 'regex:/^[0-9\-]+$/'],
            'data.*.id_prodi' => 'required|integer',
        ], [
            'data.*.username.required' => 'NIM tidak boleh kosong.',
            'data.*.username.max' => 'NIM melebihi batas maksimum.',
            'data.*.email.required' => 'Email tidak boleh kosong.',
            'data.*.email.email' => 'Format email tidak valid.',
            'data.*.email.regex' => 'Harap menggunakan email Polban dengan domain @polban.ac.id',
            'data.*.username.unique' => 'NIM sudah terdaftar, silahkan masukkan NIM yang lain',
            'data.*.email.unique' => 'Email sudah terdaftar, silahkan masukkan email yang lain',
            'data.*.no_wa.required' => 'Nomor WhatsApp wajib diisi. Jika kosong isi dengan -',
            'data.*.no_wa.between' => 'Nomor WhatsApp maksimal sampai 15 digit.',
            'data.*.no_wa.regex' => 'Nomor WhatsApp hanya boleh berisi angka / -.',
            'data.*.id_prodi.required' => 'Silakan pilih program studi.',
        ]);
        
        $usernames = array_column($validatedData['data'], 'username');
        $emails = array_column($validatedData['data'], 'email');
    
        if (count($usernames) !== count(array_unique($usernames))) {
            return back()->withErrors(['msg' => 'Terdapat username yang duplikat dalam file!']);
        }
    
        if (count($emails) !== count(array_unique($emails))) {
            return back()->withErrors(['msg' => 'Terdapat email yang duplikat dalam file!']);
        }

        $users = [];
        $mahasiswa = [];
        DB::beginTransaction();
        try {
            foreach ($validatedData['data'] as $userData) {
                $password = Str::random(8);    
                $users[] = [
                    'nomor_induk' => $userData['username'],
                    'email' => $userData['email'],
                    'name' => $userData['nama'],
                    'no_whatsapp' => $userData['no_wa'],
                    'photo' => 'default.jpg',
                    'role' => 1,
                    'role_user' => 'mahasiswa',
                    'status_user' => 'aktif',
                    'password' => Hash::make($password),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                $prodi = ProdiModel::find($userData['id_prodi']);
                $prodiName = $prodi->nama_prodi;
                $prodiPrefix = substr($prodiName, 0, 2);
                if ($prodiPrefix === 'D3') {
                    $tahunTA = $userData['tahun_masuk'] + 3;
                } elseif ($prodiPrefix === 'D4') {
                    $tahunTA = $userData['tahun_masuk'] + 4;
                } else {
                    $tahunTA = $userData['tahun_masuk'] + 3;
                }
        
                $mahasiswa[] = [
                    'nim' => $userData['username'],
                    'nama' => $userData['nama'],
                    'email' => $userData['email'],
                    'tahun_masuk' => $userData['tahun_masuk'],
                    'kelas' => $userData['kelas'],
                    'id_prodi' => $userData['id_prodi'],
                    'status_ta' => 'mahasiswa_non_ta',
                    'tahun_ta' => $tahunTA,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        
            User::insert($users);
            MahasiswaModel::insert($mahasiswa);
            DB::commit();  

            return redirect()->route('manage.mhs')->with('success', 'Data mahasiswa berhasil diimport!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('manage.mhs')->with('error', 'Gagal mengubah mahasiswa: ' . $e->getMessage());
        }
    }

    public function aktifkanAkun(Request $request)
    {
        $request->validate([
            'nim' => 'required',
        ]);

        DB::beginTransaction();
        try {
            User::where('nomor_induk', $request->nim)->update(['status_user' => 'aktif']);
            DB::commit();
            return redirect()->route('manage.mhs')->with('success', 'Mahasiswa berhasil diaktifkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('manage.mhs')->with('error', 'Gagal mengaktifkan Mahasiswa: ' . $e->getMessage());
        }
    }

    public function nonAktifkanAkun(Request $request)
    {
        $request->validate([
            'nim' => 'required',
        ]);
        DB::beginTransaction();
        try {
            User::where('nomor_induk', $request->nim)->update(['status_user' => 'nonaktif']);
            DB::commit();
            return redirect()->route('manage.mhs')->with('success', 'Mahasiswa berhasil dinonaktifkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('manage.mhs')->with('error', 'Gagal menonaktifkan Mahasiswa: ' . $e->getMessage());
        }
    }
}
