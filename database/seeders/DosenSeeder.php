<?php

namespace Database\Seeders;

use App\Models\DosenModel;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        
        // Truncate table
        if (Schema::hasTable('tbl_dosen')) {
            DB::table('tbl_dosen')->truncate();
        }
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Get all dosen users (role = 2)
        $dosenUsers = User::where('role', 2)->get();

        $dosenData = [
            ['nip' => '197602172001121001', 'id_dosen' => 'AC', 'kode_dosen' => 'KO001N', 'id_kbk' => 1, 'role_dosen' => 'dosen'],
            ['nip' => '197804072003122002', 'id_dosen' => 'AR', 'kode_dosen' => 'KO002N', 'id_kbk' => 2, 'role_dosen' => 'dosen'],
            ['nip' => '197012012008011018', 'id_dosen' => 'BW', 'kode_dosen' => 'KO003N', 'id_kbk' => 3, 'role_dosen' => 'dosen'],
            ['nip' => '196412271990031003', 'id_dosen' => 'DS', 'kode_dosen' => 'KO004N', 'id_kbk' => 1, 'role_dosen' => 'dosen'],
            ['nip' => '197212182008121001', 'id_dosen' => 'ES', 'kode_dosen' => 'KO005N', 'id_kbk' => 2, 'role_dosen' => 'dosen'],
            ['nip' => '198109052008122002', 'id_dosen' => 'FU', 'kode_dosen' => 'KO006N', 'id_kbk' => 1, 'role_dosen' => 'dosen'],
            ['nip' => '198209132009121002', 'id_dosen' => 'GM', 'kode_dosen' => 'KO007N', 'id_kbk' => 3, 'role_dosen' => 'dosen'],
            ['nip' => '197311302001122001', 'id_dosen' => 'AH', 'kode_dosen' => 'KO008N', 'id_kbk' => 2, 'role_dosen' => 'dosen'],
            ['nip' => '197601022002121002', 'id_dosen' => 'IT', 'kode_dosen' => 'KO009N', 'id_kbk' => 1, 'role_dosen' => 'dosen'],
            ['nip' => '197810032002122003', 'id_dosen' => 'IS', 'kode_dosen' => 'KO010N', 'id_kbk' => 2, 'role_dosen' => 'dosen'],
            ['nip' => '197112141999031004', 'id_dosen' => 'ITS', 'kode_dosen' => 'KO011N', 'id_kbk' => 3, 'role_dosen' => 'dosen'],
            ['nip' => '197403082006041001', 'id_dosen' => 'IA', 'kode_dosen' => 'KO012N', 'id_kbk' => 1, 'role_dosen' => 'dosen'],
            ['nip' => '198104072006041001', 'id_dosen' => 'PH', 'kode_dosen' => 'KO013N', 'id_kbk' => 2, 'role_dosen' => 'dosen'],
            ['nip' => '196210211993031002', 'id_dosen' => 'JH', 'kode_dosen' => 'KO014N', 'id_kbk' => 1, 'role_dosen' => 'dosen'],
            ['nip' => '196610181995121001', 'id_dosen' => 'JL', 'kode_dosen' => 'KO015N', 'id_kbk' => 2, 'role_dosen' => 'dosen'],
            ['nip' => '196312131992012001', 'id_dosen' => 'NS', 'kode_dosen' => 'KO016N', 'id_kbk' => 3, 'role_dosen' => 'dosen'],
            ['nip' => '197109031999032001', 'id_dosen' => 'SS', 'kode_dosen' => 'KO017N', 'id_kbk' => 1, 'role_dosen' => 'koordinator_ta'],
            ['nip' => '196303161995121001', 'id_dosen' => 'SP', 'kode_dosen' => 'KO018N', 'id_kbk' => 2, 'role_dosen' => 'dosen'],
            ['nip' => '196904041998031001', 'id_dosen' => 'SR', 'kode_dosen' => 'KO019N', 'id_kbk' => 1, 'role_dosen' => 'dosen'],
            ['nip' => '196111091993032001', 'id_dosen' => 'TS', 'kode_dosen' => 'KO020N', 'id_kbk' => 3, 'role_dosen' => 'dosen'],
            ['nip' => '196009281994031001', 'id_dosen' => 'UT', 'kode_dosen' => 'KO021N', 'id_kbk' => 2, 'role_dosen' => 'dosen'],
            ['nip' => '197912242008121001', 'id_dosen' => 'YA', 'kode_dosen' => 'KO022N', 'id_kbk' => 1, 'role_dosen' => 'dosen'],
            ['nip' => '197407182001121002', 'id_dosen' => 'YW', 'kode_dosen' => 'KO023N', 'id_kbk' => 3, 'role_dosen' => 'dosen'],
            ['nip' => '198604212018031001', 'id_dosen' => 'MH', 'kode_dosen' => 'KO024N', 'id_kbk' => 2, 'role_dosen' => 'dosen'],
            ['nip' => '198801292015041003', 'id_dosen' => 'ZA', 'kode_dosen' => 'KO025N', 'id_kbk' => 1, 'role_dosen' => 'dosen'],
            ['nip' => '198705172019031004', 'id_dosen' => 'AB', 'kode_dosen' => 'KO026N', 'id_kbk' => 2, 'role_dosen' => 'dosen'],
            ['nip' => '199304262019032028', 'id_dosen' => 'AN', 'kode_dosen' => 'KO027N', 'id_kbk' => 3, 'role_dosen' => 'dosen'],
            ['nip' => '198405122019031008', 'id_dosen' => 'AE', 'kode_dosen' => 'KO028N', 'id_kbk' => 1, 'role_dosen' => 'dosen'],
            ['nip' => '198906102019032019', 'id_dosen' => 'AM', 'kode_dosen' => 'KO029N', 'id_kbk' => 2, 'role_dosen' => 'dosen'],
            ['nip' => '198911032019031019', 'id_dosen' => 'BN', 'kode_dosen' => 'KO030N', 'id_kbk' => 3, 'role_dosen' => 'dosen'],
            ['nip' => '198409012019031008', 'id_dosen' => 'CF', 'kode_dosen' => 'KO031N', 'id_kbk' => 1, 'role_dosen' => 'dosen'],
            ['nip' => '199210222019032018', 'id_dosen' => 'HH', 'kode_dosen' => 'KO032N', 'id_kbk' => 2, 'role_dosen' => 'dosen'],
            ['nip' => '199301062019031017', 'id_dosen' => 'LH', 'kode_dosen' => 'KO033N', 'id_kbk' => 1, 'role_dosen' => 'dosen'],
            ['nip' => '199105302019031019', 'id_dosen' => 'MR', 'kode_dosen' => 'KO034N', 'id_kbk' => 3, 'role_dosen' => 'dosen'],
            ['nip' => '199112182019032014', 'id_dosen' => 'SD', 'kode_dosen' => 'KO035N', 'id_kbk' => 2, 'role_dosen' => 'dosen'],
            ['nip' => '198903252019032023', 'id_dosen' => 'SW', 'kode_dosen' => 'KO036N', 'id_kbk' => 1, 'role_dosen' => 'dosen'],
            ['nip' => '198706302019031011', 'id_dosen' => 'WW', 'kode_dosen' => 'KO037N', 'id_kbk' => 3, 'role_dosen' => 'dosen'],
            ['nip' => '199003022019032019', 'id_dosen' => 'RJ', 'kode_dosen' => 'KO038N', 'id_kbk' => 2, 'role_dosen' => 'dosen'],
            ['nip' => '199312282019031013', 'id_dosen' => 'DC', 'kode_dosen' => 'KO039N', 'id_kbk' => 1, 'role_dosen' => 'dosen'],
            ['nip' => '199209092019031015', 'id_dosen' => 'MA', 'kode_dosen' => 'KO040N', 'id_kbk' => 2, 'role_dosen' => 'dosen'],
            ['nip' => '199106142019032022', 'id_dosen' => 'SF', 'kode_dosen' => 'KO041N', 'id_kbk' => 3, 'role_dosen' => 'dosen'],
        ];

        foreach ($dosenData as $data) {
            // Get user data
            $user = User::where('nomor_induk', $data['nip'])->first();
            if ($user) {
                DosenModel::create([
                    'nip' => $data['nip'],
                    'nama' => $user->name,
                    'email' => $user->email,
                    'id_dosen' => $data['id_dosen'],
                    'kode_dosen' => $data['kode_dosen'],
                    'id_kbk' => $data['id_kbk'],
                    'role_dosen' => $data['role_dosen'],
                ]);
            }
        }

        $this->command->info('Dosen data seeded successfully!');
    }
}
