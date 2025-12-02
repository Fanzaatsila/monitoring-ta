<?php

namespace Database\Seeders;

use App\Models\MahasiswaModel;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        
        // Truncate table
        if (Schema::hasTable('tbl_mahasiswa')) {
            DB::table('tbl_mahasiswa')->truncate();
        }
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $mahasiswaData = [
            ['nim' => '221524033', 'id_prodi' => 2, 'kelas' => 'A', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524034', 'id_prodi' => 2, 'kelas' => 'A', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524035', 'id_prodi' => 2, 'kelas' => 'A', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524036', 'id_prodi' => 2, 'kelas' => 'A', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524037', 'id_prodi' => 2, 'kelas' => 'A', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524039', 'id_prodi' => 2, 'kelas' => 'A', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524040', 'id_prodi' => 2, 'kelas' => 'A', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524041', 'id_prodi' => 2, 'kelas' => 'A', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524042', 'id_prodi' => 2, 'kelas' => 'B', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524043', 'id_prodi' => 2, 'kelas' => 'B', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524044', 'id_prodi' => 2, 'kelas' => 'B', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524045', 'id_prodi' => 2, 'kelas' => 'B', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524046', 'id_prodi' => 2, 'kelas' => 'B', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524047', 'id_prodi' => 2, 'kelas' => 'B', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524049', 'id_prodi' => 2, 'kelas' => 'B', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524050', 'id_prodi' => 2, 'kelas' => 'B', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524051', 'id_prodi' => 2, 'kelas' => 'C', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524052', 'id_prodi' => 2, 'kelas' => 'C', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524053', 'id_prodi' => 2, 'kelas' => 'C', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524054', 'id_prodi' => 2, 'kelas' => 'C', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524055', 'id_prodi' => 2, 'kelas' => 'C', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524056', 'id_prodi' => 2, 'kelas' => 'C', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524057', 'id_prodi' => 2, 'kelas' => 'C', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524058', 'id_prodi' => 2, 'kelas' => 'C', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524059', 'id_prodi' => 1, 'kelas' => 'D', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524060', 'id_prodi' => 1, 'kelas' => 'D', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524061', 'id_prodi' => 1, 'kelas' => 'D', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524062', 'id_prodi' => 1, 'kelas' => 'D', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
            ['nim' => '221524063', 'id_prodi' => 1, 'kelas' => 'D', 'tahun_masuk' => 2022, 'tahun_ta' => 2025],
        ];

        foreach ($mahasiswaData as $data) {
            // Get user data
            $user = User::where('nomor_induk', $data['nim'])->first();
            if ($user) {
                MahasiswaModel::create([
                    'nim' => $data['nim'],
                    'nama' => $user->name,
                    'email' => $user->email,
                    'id_prodi' => $data['id_prodi'],
                    'kelas' => $data['kelas'],
                    'tahun_masuk' => $data['tahun_masuk'],
                    'tahun_ta' => $data['tahun_ta'],
                ]);
            }
        }

        $this->command->info('Mahasiswa data seeded successfully!');
    }
}
