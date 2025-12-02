<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if tables exist
        if (!Schema::hasTable('users')) {
            $this->command->warn('Table users does not exist. Skipping UserSeeder.');
            return;
        }

        // Disable foreign key checks for safe truncate
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Truncate users table (will be recreated with fresh data)
        DB::table('users')->truncate();

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $this->command->info('Seeding users table...');

        // Seed Admin User (Coordinator)
        $this->seedAdminUsers();

        // Seed Dosen (Lecturers)
        $this->seedDosenUsers();

        // Seed Mahasiswa (Students) - Sample data from sipta
        $this->seedMahasiswaUsers();

        $this->command->info('Users table seeded successfully!');
    }

    /**
     * Seed admin users
     */
    private function seedAdminUsers(): void
    {
        $admins = [
            [
                'role' => 1,
                'nomor_induk' => 198608202019031014,
                'name' => 'Trisna Gelar, S.T., M.Kom.',
                'email' => 'trisna.gelar@polban.ac.id',
                'password' => Hash::make('tris123!#'),
                'no_whatsapp' => '081234567945',
                'photo' => 'trisna_gelar,_s.t.,_m.kom..png',
                'role_user' => 'admin',
                'status_user' => 'aktif',
            ],
            [
                'role' => 1,
                'nomor_induk' => 199106142019032000,
                'name' => 'Lia Rahmawati',
                'email' => 'lia.rahmawati@polban.ac.id',
                'password' => Hash::make('liar123!#'),
                'no_whatsapp' => '081234567950',
                'photo' => 'lia_rahmawati.png',
                'role_user' => 'admin',
                'status_user' => 'aktif',
            ],
        ];

        foreach ($admins as $admin) {
            User::create($admin);
        }

        $this->command->info('Admin users seeded.');
    }

    /**
     * Seed dosen users with real data
     */
    private function seedDosenUsers(): void
    {
        $dosenData = [
            [
                'nomor_induk' => 197602172001121001,
                'name' => 'Ade Chandra Nugraha, S.T., M.T.',
                'email' => 'ade.chandra@polban.ac.id',
                'password' => Hash::make('adec123!#'),
                'no_whatsapp' => '081234567910',
                'photo' => 'ade_chandra_nugraha,_s.t.,_m.t..png',
            ],
            [
                'nomor_induk' => 197804072003122002,
                'name' => 'Ani Rahmani, S.Si., M.T.',
                'email' => 'ani.rahmani@polban.ac.id',
                'password' => Hash::make('anir123!#'),
                'no_whatsapp' => '081234567911',
                'photo' => 'ani_rahmani,_s.si.,_m.t..png',
            ],
            [
                'nomor_induk' => 197012012008011018,
                'name' => 'Bambang Wisnuadhi, S.ST., M.T.',
                'email' => 'bambang.wisnuadhi@polban.ac.id',
                'password' => Hash::make('bamb123!#'),
                'no_whatsapp' => '081234567912',
                'photo' => 'bambang_wisnuadhi,_s.st.,_m.t..png',
            ],
            [
                'nomor_induk' => 196412271990031003,
                'name' => 'Didik Suwito Pribadi, DHET., M.T.',
                'email' => 'didik.suwito@polban.ac.id',
                'password' => Hash::make('didi123!#'),
                'no_whatsapp' => '081234567913',
                'photo' => 'didik_suwito_pribadi,_dhet.,_m.t..png',
            ],
            [
                'nomor_induk' => 197212182008121001,
                'name' => 'Eddy Soeryanto Soegoto, S.T., M.Kom., M.T.',
                'email' => 'eddy.soeryanto@polban.ac.id',
                'password' => Hash::make('eddy123!#'),
                'no_whatsapp' => '081234567914',
                'photo' => 'eddy_soeryanto_soegoto,_s.t.,_m.kom.,_m.t..png',
            ],
            [
                'nomor_induk' => 198109052008122002,
                'name' => 'Fitri Utaminingrum, S.Si., M.Cs.',
                'email' => 'fitri.utaminingrum@polban.ac.id',
                'password' => Hash::make('fitr123!#'),
                'no_whatsapp' => '081234567915',
                'photo' => 'fitri_utaminingrum,_s.si.,_m.cs..png',
            ],
            [
                'nomor_induk' => 198209132009121002,
                'name' => 'Ghifari Munawar, S.ST., M.Sc.',
                'email' => 'ghifari.munawar@polban.ac.id',
                'password' => Hash::make('ghif123!#'),
                'no_whatsapp' => '081234567916',
                'photo' => 'ghifari_munawar,_s.st.,_m.sc..png',
            ],
            [
                'nomor_induk' => 197311302001122001,
                'name' => 'Hj. Ade Hodijah, S.T., M.Cs.',
                'email' => 'ade.hodijah@polban.ac.id',
                'password' => Hash::make('adeh123!#'),
                'no_whatsapp' => '081234567917',
                'photo' => 'hj._ade_hodijah,_s.t.,_m.cs..png',
            ],
            [
                'nomor_induk' => 197601022002121002,
                'name' => 'Iwan Iwut Tricahyono, S.T., M.T.',
                'email' => 'iwan.iwut@polban.ac.id',
                'password' => Hash::make('iwan123!#'),
                'no_whatsapp' => '081234567918',
                'photo' => 'iwan_iwut_tricahyono,_s.t.,_m.t..png',
            ],
            [
                'nomor_induk' => 197810032002122003,
                'name' => 'Ida Suryani, S.Si., M.T.',
                'email' => 'ida.suryani@polban.ac.id',
                'password' => Hash::make('idas123!#'),
                'no_whatsapp' => '081234567919',
                'photo' => 'ida_suryani,_s.si.,_m.t..png',
            ],
            [
                'nomor_induk' => 197112141999031004,
                'name' => 'Irwan Taufiq Setiawan, S.T., M.T.',
                'email' => 'irwan.setiawan@polban.ac.id',
                'password' => Hash::make('irwa123!#'),
                'no_whatsapp' => '081234567920',
                'photo' => 'irwan_taufiq_setiawan,_s.t.,_m.t..png',
            ],
            [
                'nomor_induk' => 197403082006041001,
                'name' => 'Irawan Afrianto, S.T., M.T.',
                'email' => 'irawan.afrianto@polban.ac.id',
                'password' => Hash::make('iraw123!#'),
                'no_whatsapp' => '081234567921',
                'photo' => 'irawan_afrianto,_s.t.,_m.t..png',
            ],
            [
                'nomor_induk' => 198104072006041001,
                'name' => 'Dr. Priyanto Hidayatullah, ST., M.Sc.',
                'email' => 'priyanto.hidayatullah@polban.ac.id',
                'password' => Hash::make('dr.p123!#'),
                'no_whatsapp' => '081234567921',
                'photo' => 'dr._priyanto_hidayatullah,_st.,m.sc..png',
            ],
            [
                'nomor_induk' => 196210211993031002,
                'name' => 'Jonner Hutahaean, BSET., M.Info.Sys.',
                'email' => 'jonner.hutahaean@polban.ac.id',
                'password' => Hash::make('jonn123!#'),
                'no_whatsapp' => '081234567922',
                'photo' => 'jonner_hutahaean,_bset.,_m.info.sys..png',
            ],
            [
                'nomor_induk' => 196610181995121001,
                'name' => 'Joe Lian Min, M.Eng.',
                'email' => 'joe.lian@polban.ac.id',
                'password' => Hash::make('joel123!#'),
                'no_whatsapp' => '081234567923',
                'photo' => 'joe_lian_min,_m.eng..png',
            ],
            [
                'nomor_induk' => 196312131992012001,
                'name' => 'Dr. Nurjannah Syakrani, DRA., M.T.',
                'email' => 'nurjannah.syakrani@polban.ac.id',
                'password' => Hash::make('dr.n123!#'),
                'no_whatsapp' => '081234567924',
                'photo' => 'dr._nurjannah_syakrani,_dra.,_m.t..png',
            ],
            [
                'nomor_induk' => 197109031999032001,
                'name' => 'Santi Sundari, S.Si., M.T.',
                'email' => 'santi.sundari@polban.ac.id',
                'password' => Hash::make('sant123!#'),
                'no_whatsapp' => '081234567925',
                'photo' => 'santi_sundari,_s.si.,_m.t..png',
            ],
            [
                'nomor_induk' => 196303161995121001,
                'name' => 'Suprihanto, BSEE., M.Sc.',
                'email' => 'suprihanto@polban.ac.id',
                'password' => Hash::make('supr123!#'),
                'no_whatsapp' => '081234567926',
                'photo' => 'suprihanto,_bsee.,_m.sc..png',
            ],
            [
                'nomor_induk' => 196904041998031001,
                'name' => 'Setiadi Rachmat, M.Eng.',
                'email' => 'setiadi.rachmat@polban.ac.id',
                'password' => Hash::make('seti123!#'),
                'no_whatsapp' => '081234567927',
                'photo' => 'setiadi_rachmat,_m.eng..png',
            ],
            [
                'nomor_induk' => 196111091993032001,
                'name' => 'Dr. Transmissia Semiawan, BSCS., M.IT.',
                'email' => 'transmissia.semiawan@polban.ac.id',
                'password' => Hash::make('dr.t123!#'),
                'no_whatsapp' => '081234567928',
                'photo' => 'dr._transmissia_semiawan,_bscs.,_m.it..png',
            ],
            [
                'nomor_induk' => 196009281994031001,
                'name' => 'Urip Teguh Setijohatmo, BSCS., M.Kom.',
                'email' => 'urip.setijohatmo@polban.ac.id',
                'password' => Hash::make('urip123!#'),
                'no_whatsapp' => '081234567929',
                'photo' => 'urip_teguh_setijohatmo,_bscs.,_m.kom..png',
            ],
            [
                'nomor_induk' => 197912242008121001,
                'name' => 'Yadhi Adhitia P., S.T.',
                'email' => 'yadhi.adhitia@polban.ac.id',
                'password' => Hash::make('yadh123!#'),
                'no_whatsapp' => '081234567930',
                'photo' => 'yadhi_adhitia_p.,_s.t..png',
            ],
            [
                'nomor_induk' => 197407182001121002,
                'name' => 'Yudi Widhiyasana, S.Si., M.T.',
                'email' => 'yudi.widhiyasana@polban.ac.id',
                'password' => Hash::make('yudi123!#'),
                'no_whatsapp' => '081234567931',
                'photo' => 'yudi_widhiyasana,_s.si.,_m.t..png',
            ],
            [
                'nomor_induk' => 198604212018031001,
                'name' => 'Maisevli Harika, S.ST., M.T., M.Eng',
                'email' => 'maisevli.harika@polban.ac.id',
                'password' => Hash::make('mais123!#'),
                'no_whatsapp' => '081234567932',
                'photo' => 'maisevli_harika,_s.st.,_m.t.,_m.eng.png',
            ],
            [
                'nomor_induk' => 198801292015041003,
                'name' => 'Zulkifli Arsyad, S.T., M.T.',
                'email' => 'zulkifli.arsyad@polban.ac.id',
                'password' => Hash::make('zulk123!#'),
                'no_whatsapp' => '081234567933',
                'photo' => 'zulkifli_arsyad,_s.t.,_m.t..png',
            ],
            [
                'nomor_induk' => 198705172019031004,
                'name' => 'Akhmad Bakhrun, S.Kom, M.T.',
                'email' => 'akhmad.bakhrun@polban.ac.id',
                'password' => Hash::make('akhm123!#'),
                'no_whatsapp' => '081234567934',
                'photo' => 'akhmad_bakhrun,_s.kom,_m.t..png',
            ],
            [
                'nomor_induk' => 199304262019032028,
                'name' => 'Aprianti Nanda Sari, S.T., M.Kom.',
                'email' => 'aprianti.nanda@polban.ac.id',
                'password' => Hash::make('apri123!#'),
                'no_whatsapp' => '081234567935',
                'photo' => 'aprianti_nanda_sari,_s.t.,_m.kom..png',
            ],
            [
                'nomor_induk' => 198405122019031008,
                'name' => 'Ardhian Ekawijana, S.T., M.T.',
                'email' => 'ardhian.ekawijana@polban.ac.id',
                'password' => Hash::make('ardh123!#'),
                'no_whatsapp' => '081234567936',
                'photo' => 'ardhian_ekawijana,_s.t.,_m.t..png',
            ],
            [
                'nomor_induk' => 198906102019032019,
                'name' => 'Asri Maspupah, S.S.T., M.T.',
                'email' => 'asri.maspupah@polban.ac.id',
                'password' => Hash::make('asri123!#'),
                'no_whatsapp' => '081234567937',
                'photo' => 'asri_maspupah,_s.s.t.,_m.t..png',
            ],
            [
                'nomor_induk' => 198911032019031019,
                'name' => 'Beri Noviansyah, S.Kom., M.T.',
                'email' => 'beri.noviansyah@polban.ac.id',
                'password' => Hash::make('beri123!#'),
                'no_whatsapp' => '081234567938',
                'photo' => 'beri_noviansyah,_s.kom.,_m.t..png',
            ],
            [
                'nomor_induk' => 198409012019031008,
                'name' => 'Cholid Fauzi, S.T., M.T.',
                'email' => 'cholid.fauzi@polban.ac.id',
                'password' => Hash::make('chol123!#'),
                'no_whatsapp' => '081234567939',
                'photo' => 'cholid_fauzi,_s.t.,_m.t..png',
            ],
            [
                'nomor_induk' => 199210222019032018,
                'name' => 'Hashri Hayati, S.T., M.T.',
                'email' => 'hashri.hayati@polban.ac.id',
                'password' => Hash::make('hash123!#'),
                'no_whatsapp' => '081234567940',
                'photo' => 'hashri_hayati,_s.t.,_m.t..png',
            ],
            [
                'nomor_induk' => 199301062019031017,
                'name' => 'Lukmannul Hakim Firdaus, S.Kom., M.T.',
                'email' => 'lukmannul.hakim@polban.ac.id',
                'password' => Hash::make('lukm123!#'),
                'no_whatsapp' => '081234567941',
                'photo' => 'lukmannul_hakim_firdaus,_s.kom.,_m.t..png',
            ],
            [
                'nomor_induk' => 199105302019031019,
                'name' => 'Muhammad Rizqi Sholahuddin, S.Si., M.T.',
                'email' => 'muhammad.rizqi@polban.ac.id',
                'password' => Hash::make('muha123!#'),
                'no_whatsapp' => '081234567942',
                'photo' => 'muhammad_rizqi_sholahuddin,_s.si.,_m.t..png',
            ],
            [
                'nomor_induk' => 199112182019032014,
                'name' => 'Siti Dwi Setiarini, S.Si., M.T.',
                'email' => 'siti.setiarini@polban.ac.id',
                'password' => Hash::make('siti123!#'),
                'no_whatsapp' => '081234567943',
                'photo' => 'siti_dwi_setiarini,_s.si.,_m.t..png',
            ],
            [
                'nomor_induk' => 198903252019032023,
                'name' => 'Sri Ratna Wulan, S.Pd., M.T.',
                'email' => 'sri.ratna@polban.ac.id',
                'password' => Hash::make('srir123!#'),
                'no_whatsapp' => '081234567944',
                'photo' => 'sri_ratna_wulan,_s.pd.,_m.t..png',
            ],
            [
                'nomor_induk' => 198706302019031011,
                'name' => 'Wendi Wirasta, S.T., M.T.',
                'email' => 'wendi.wirasta@polban.ac.id',
                'password' => Hash::make('wend123!#'),
                'no_whatsapp' => '081234567946',
                'photo' => 'wendi_wirasta,_s.t.,_m.t..png',
            ],
            [
                'nomor_induk' => 199003022019032019,
                'name' => 'Rahil Jumiyani, S.ST., M.Sc.',
                'email' => 'rahil.jumiyani@polban.ac.id',
                'password' => Hash::make('rahi123!#'),
                'no_whatsapp' => '081234567947',
                'photo' => 'rahil_jumiyani,_s.st.,_m.sc..png',
            ],
            [
                'nomor_induk' => 199312282019031013,
                'name' => 'Djoko Cahyo Utomo Lieharyani, S.Kom., M.MT.',
                'email' => 'djoko.lieharyani@polban.ac.id',
                'password' => Hash::make('djok123!#'),
                'no_whatsapp' => '081234567948',
                'photo' => 'djoko_cahyo_utomo_lieharyani,_s.kom.,_m.mt..png',
            ],
            [
                'nomor_induk' => 199209092019031015,
                'name' => 'Muhammad Riza Alifi, S.T., M.T.',
                'email' => 'muhammad.riza@polban.ac.id',
                'password' => Hash::make('muha123!#'),
                'no_whatsapp' => '081234567949',
                'photo' => 'muhammad_riza_alifi,_s.t.,_m.t..png',
            ],
            [
                'nomor_induk' => 199106142019032022,
                'name' => 'Sofy Fitriani, S.S.T., M.Kom',
                'email' => 'sofy.fitriani@polban.ac.id',
                'password' => Hash::make('sofy123!#'),
                'no_whatsapp' => '081234567950',
                'photo' => 'sofy_fitriani,_s.s.t.,_m.kom.png',
            ],
        ];

        foreach ($dosenData as $dosen) {
            User::create([
                'role' => 2, // Dosen role
                'nomor_induk' => $dosen['nomor_induk'],
                'name' => $dosen['name'],
                'email' => $dosen['email'],
                'password' => $dosen['password'],
                'no_whatsapp' => $dosen['no_whatsapp'],
                'photo' => $dosen['photo'],
                'role_user' => 'dosen',
                'status_user' => 'aktif',
            ]);
        }

        $this->command->info('Dosen users seeded.');
    }

    /**
     * Seed mahasiswa users with sample data from sipta
     */
    private function seedMahasiswaUsers(): void
    {
        $mahasiswaData = [
            [
                'nomor_induk' => 221524033,
                'name' => 'Alisha Nara Chandrakirana',
                'email' => 'alisha.nara.tif422@polban.ac.id',
                'password' => Hash::make('alis123!#'),
                'no_whatsapp' => '081234567951',
                'photo' => 'alisha_nara_chandrakirana.png',
            ],
            [
                'nomor_induk' => 221524034,
                'name' => 'Arnanda Prasatya',
                'email' => 'arnanda.prasatya.tif422@polban.ac.id',
                'password' => Hash::make('arna123!#'),
                'no_whatsapp' => '081234567952',
                'photo' => 'arnanda_prasatya.png',
            ],
            [
                'nomor_induk' => 221524035,
                'name' => 'Asri Husnul Rosadi',
                'email' => 'asri.husnul.tif422@polban.ac.id',
                'password' => Hash::make('asri123!#'),
                'no_whatsapp' => '081234567953',
                'photo' => 'asri_husnul_rosadi.png',
            ],
            [
                'nomor_induk' => 221524036,
                'name' => 'Banteng Harisantoso',
                'email' => 'banteng.harisantoso.tif422@polban.ac.id',
                'password' => Hash::make('bant123!#'),
                'no_whatsapp' => '081234567954',
                'photo' => 'banteng_harisantoso.png',
            ],
            [
                'nomor_induk' => 221524037,
                'name' => 'Bhisma Chandra Yudha Setiawan',
                'email' => 'bhisma.chandra.tif422@polban.ac.id',
                'password' => Hash::make('bhis123!#'),
                'no_whatsapp' => '081234567955',
                'photo' => 'bhisma_chandra_yudha_setiawan.png',
            ],
            [
                'nomor_induk' => 221524039,
                'name' => 'Farhan Muhammad Luthfi',
                'email' => 'farhan.muhammad.tif422@polban.ac.id',
                'password' => Hash::make('farh123!#'),
                'no_whatsapp' => '081234567956',
                'photo' => 'farhan_muhammad_luthfi.png',
            ],
            [
                'nomor_induk' => 221524040,
                'name' => 'Faris Abulkhoir',
                'email' => 'faris.abulkhoir.tif422@polban.ac.id',
                'password' => Hash::make('fari123!#'),
                'no_whatsapp' => '081234567957',
                'photo' => 'faris_abulkhoir.png',
            ],
            [
                'nomor_induk' => 221524041,
                'name' => 'Ferdi Ahmad Ariesta',
                'email' => 'ferdi.ahmad.tif422@polban.ac.id',
                'password' => Hash::make('ferd123!#'),
                'no_whatsapp' => '081234567958',
                'photo' => 'ferdi_ahmad_ariesta.png',
            ],
            [
                'nomor_induk' => 221524042,
                'name' => 'Jeihan Ilham Kusumawardhana',
                'email' => 'jeihan.ilham.tif422@polban.ac.id',
                'password' => Hash::make('jeih123!#'),
                'no_whatsapp' => '081234567959',
                'photo' => 'jeihan_ilham_kusumawardhana.png',
            ],
            [
                'nomor_induk' => 221524043,
                'name' => 'Keanu Rayhan Harits',
                'email' => 'keanu.rayhan.tif422@polban.ac.id',
                'password' => Hash::make('kean123!#'),
                'no_whatsapp' => '081234567960',
                'photo' => 'keanu_rayhan_harits.png',
            ],
            [
                'nomor_induk' => 221524044,
                'name' => 'Mahardika Pratama',
                'email' => 'mahardika.pratama.tif422@polban.ac.id',
                'password' => Hash::make('maha123!#'),
                'no_whatsapp' => '081234567961',
                'photo' => 'mahardika_pratama.png',
            ],
            [
                'nomor_induk' => 221524045,
                'name' => 'Mochamad Fathur Rabbani',
                'email' => 'mochamad.fathur.tif422@polban.ac.id',
                'password' => Hash::make('moch123!#'),
                'no_whatsapp' => '081234567962',
                'photo' => 'mochamad_fathur_rabbani.png',
            ],
            [
                'nomor_induk' => 221524046,
                'name' => 'Muhamad Agim',
                'email' => 'muhamad.agim.tif422@polban.ac.id',
                'password' => Hash::make('muha123!#'),
                'no_whatsapp' => '081234567963',
                'photo' => 'muhamad_agim.png',
            ],
            [
                'nomor_induk' => 221524047,
                'name' => 'Muhamad Fahri Yuwan Dwi Putra',
                'email' => 'muhamad.fahri.tif422@polban.ac.id',
                'password' => Hash::make('muha123!#'),
                'no_whatsapp' => '081234567964',
                'photo' => 'muhamad_fahri_yuwan_dwi_putra.png',
            ],
            [
                'nomor_induk' => 221524049,
                'name' => 'Muhammad Daffa',
                'email' => 'muhammad.daffa.tif422@polban.ac.id',
                'password' => Hash::make('muha123!#'),
                'no_whatsapp' => '081234567965',
                'photo' => 'muhammad_daffa.png',
            ],
            [
                'nomor_induk' => 221524050,
                'name' => 'Muhammad Hanif',
                'email' => 'muhammad.hanif.tif422@polban.ac.id',
                'password' => Hash::make('muha123!#'),
                'no_whatsapp' => '081234567966',
                'photo' => 'muhammad_hanif.png',
            ],
            [
                'nomor_induk' => 221524051,
                'name' => 'Muhammad Rizki Nurmuttaqin',
                'email' => 'muhammad.rizki.tif422@polban.ac.id',
                'password' => Hash::make('muha123!#'),
                'no_whatsapp' => '081234567967',
                'photo' => 'muhammad_rizki_nurmuttaqin.png',
            ],
            [
                'nomor_induk' => 221524052,
                'name' => 'Naia Siti Az-Zahra',
                'email' => 'naia.siti.tif422@polban.ac.id',
                'password' => Hash::make('naia123!#'),
                'no_whatsapp' => '081234567968',
                'photo' => 'naia_siti_az-zahra.png',
            ],
            [
                'nomor_induk' => 221524053,
                'name' => 'Najib Alimudin Fajri',
                'email' => 'najib.alimudin.tif422@polban.ac.id',
                'password' => Hash::make('naji123!#'),
                'no_whatsapp' => '081234567969',
                'photo' => 'najib_alimudin_fajri.png',
            ],
            [
                'nomor_induk' => 221524054,
                'name' => 'Niqa Nabila Nur Ihsani',
                'email' => 'niqa.nabila.tif422@polban.ac.id',
                'password' => Hash::make('niqa123!#'),
                'no_whatsapp' => '081234567970',
                'photo' => 'niqa_nabila_nur_ihsani.png',
            ],
            [
                'nomor_induk' => 221524055,
                'name' => 'Rafif Shabi Prasetyo',
                'email' => 'rafif.shabi.tif422@polban.ac.id',
                'password' => Hash::make('rafi123!#'),
                'no_whatsapp' => '081234567971',
                'photo' => 'rafif_shabi_prasetyo.png',
            ],
            [
                'nomor_induk' => 221524056,
                'name' => 'Revandi Faudiamar Putra Sitepu',
                'email' => 'revandi.faudiamar.tif422@polban.ac.id',
                'password' => Hash::make('reva123!#'),
                'no_whatsapp' => '081234567972',
                'photo' => 'revandi_faudiamar_putra_sitepu.png',
            ],
            [
                'nomor_induk' => 221524057,
                'name' => 'Reza Maulana Aziz',
                'email' => 'reza.maulana.tif422@polban.ac.id',
                'password' => Hash::make('reza123!#'),
                'no_whatsapp' => '081234567973',
                'photo' => 'reza_maulana_aziz.png',
            ],
            [
                'nomor_induk' => 221524058,
                'name' => 'Salsabil Khoirunisa',
                'email' => 'salsabil.khoirunisa.tif422@polban.ac.id',
                'password' => Hash::make('sals123!#'),
                'no_whatsapp' => '081234567974',
                'photo' => 'salsabil_khoirunisa.png',
            ],
            [
                'nomor_induk' => 221524059,
                'name' => 'Sarah',
                'email' => 'sarah.tif422@polban.ac.id',
                'password' => Hash::make('sara123!#'),
                'no_whatsapp' => '081234567975',
                'photo' => 'sarah.png',
            ],
            [
                'nomor_induk' => 221524060,
                'name' => 'Septyana Agustina',
                'email' => 'septyana.agustina.tif422@polban.ac.id',
                'password' => Hash::make('sept123!#'),
                'no_whatsapp' => '081234567976',
                'photo' => 'septyana_agustina.png',
            ],
            [
                'nomor_induk' => 221524061,
                'name' => 'Thoriq Muhammad Fadhli',
                'email' => 'thoriq.muhammad.tif422@polban.ac.id',
                'password' => Hash::make('thor123!#'),
                'no_whatsapp' => '081234567977',
                'photo' => 'thoriq_muhammad_fadhli.png',
            ],
            [
                'nomor_induk' => 221524062,
                'name' => 'Yusuf',
                'email' => 'yusuf.tif422@polban.ac.id',
                'password' => Hash::make('yusu123!#'),
                'no_whatsapp' => '081234567978',
                'photo' => 'yusuf.png',
            ],
            [
                'nomor_induk' => 221524063,
                'name' => 'Zahran Anugerah Rizqullah',
                'email' => 'zahran.anugerah.tif422@polban.ac.id',
                'password' => Hash::make('zahr123!#'),
                'no_whatsapp' => '081234567979',
                'photo' => 'zahran_anugerah_rizqullah.png',
            ],
        ];

        foreach ($mahasiswaData as $mahasiswa) {
            User::create([
                'role' => 3, // Mahasiswa role
                'nomor_induk' => $mahasiswa['nomor_induk'],
                'name' => $mahasiswa['name'],
                'email' => $mahasiswa['email'],
                'password' => $mahasiswa['password'],
                'no_whatsapp' => $mahasiswa['no_whatsapp'],
                'photo' => $mahasiswa['photo'],
                'role_user' => 'mahasiswa',
                'status_user' => 'aktif',
            ]);
        }

        $this->command->info('Mahasiswa users seeded.');
    }

    /**
     * Generate dummy mahasiswa data
     * 
     * @param int $count Number of dummy mahasiswa to generate
     * @param int $startingNim Starting NIM (default: 221524100)
     * @param string $prodi Prodi code (default: tif422)
     */
    public function generateDummyMahasiswa(int $count = 50, int $startingNim = 221524100, string $prodi = 'tif422'): void
    {
        $this->command->info("Generating {$count} dummy mahasiswa...");

        for ($i = 0; $i < $count; $i++) {
            $nim = $startingNim + $i;
            User::create([
                'role' => 3, // Mahasiswa role
                'nomor_induk' => $nim,
                'name' => 'Mahasiswa Dummy ' . ($i + 1),
                'email' => 'mahasiswa.dummy.' . ($i + 1) . '.' . $prodi . '@polban.ac.id',
                'password' => Hash::make('dummy123!#'),
                'no_whatsapp' => '0812345678' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'photo' => 'default_avatar.png',
                'role_user' => 'mahasiswa',
                'status_user' => 'aktif',
            ]);
        }

        $this->command->info("Successfully generated {$count} dummy mahasiswa.");
    }
}
