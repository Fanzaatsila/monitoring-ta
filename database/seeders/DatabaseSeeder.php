<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(3)->create();
        $this->call([
            RolePermissionSeeder::class, // Run first to setup basic data
            DosenSeeder::class,
            MahasiswaSeeder::class,
            UserSeeder::class,
            MasterTahapanProgresSeeder::class,
            KotaSeeder::class,
            MasterArtefakSeeder::class,
            ArtefakSeeder::class,
            ResumeBimbinganSeeder::class,
            //KotaHasUserSeeder::class,
            KotaHasArtefakSeeder::class,
            // JadwalKegiatanSeeder::class,
            TimelineSeeder::class,
            TimelineHasArtefakSeeder::class,
            MasterMetodologiSeeder::class,
            JadwalKesediaanPengujiSeeder::class,
            KotaHasArtefakSeeder::class,
            YudisiumSeeder::class,
            YudisiumLogSeeder::class,
            KoorHasKelasSeeder::class,
        ]);
    }
}
