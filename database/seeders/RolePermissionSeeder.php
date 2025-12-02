<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use App\Models\ProdiModel;
use App\Models\KbkModel;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run()
    {
        $this->seedProdi();
        $this->seedKbk();
        $this->command->info('RolePermissionSeeder completed successfully!');
    }

    private function seedProdi()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('tbl_prodi')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $prodi = [
            ['id_prodi' => 1, 'nama_prodi' => 'D3-Teknik Informatika'],
            ['id_prodi' => 2, 'nama_prodi' => 'D4-Teknik Informatika'],
        ];

        foreach ($prodi as $item) {
            ProdiModel::create($item);
        }

        $this->command->info('Prodi seeded successfully!');
    }

    private function seedKbk()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('tbl_kbk')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $kbk = [
            ['id_kbk' => 1, 'kbk' => 'SI & DB', 'deskripsi' => 'Sistem Informasi & Database'],
            ['id_kbk' => 2, 'kbk' => 'Rekayasa Perangkat Lunak', 'deskripsi' => 'Software Engineering'],
            ['id_kbk' => 3, 'kbk' => 'Multimedia', 'deskripsi' => 'Multimedia & Game Development'],
        ];

        foreach ($kbk as $item) {
            KbkModel::create($item);
        }

        $this->command->info('KBK seeded successfully!');
    }
}
