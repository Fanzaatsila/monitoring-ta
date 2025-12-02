<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tbl_mahasiswa', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_mahasiswa', 'tahun_masuk')) {
                $table->year('tahun_masuk')->nullable()->after('nim');
            }
            if (!Schema::hasColumn('tbl_mahasiswa', 'kelas')) {
                $table->string('kelas', 4)->nullable()->after('tahun_masuk');
            }
            if (!Schema::hasColumn('tbl_mahasiswa', 'id_prodi')) {
                $table->unsignedBigInteger('id_prodi')->nullable()->after('kelas');
            }
            if (!Schema::hasColumn('tbl_mahasiswa', 'status_ta')) {
                $table->enum('status_ta', ['mahasiswa_ta', 'mahasiswa_non_ta'])->default('mahasiswa_non_ta')->after('id_prodi');
            }
            if (!Schema::hasColumn('tbl_mahasiswa', 'tahun_ta')) {
                $table->year('tahun_ta')->nullable()->after('status_ta');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tbl_mahasiswa', function (Blueprint $table) {
            if (Schema::hasColumn('tbl_mahasiswa', 'tahun_masuk')) {
                $table->dropColumn('tahun_masuk');
            }
            if (Schema::hasColumn('tbl_mahasiswa', 'kelas')) {
                $table->dropColumn('kelas');
            }
            if (Schema::hasColumn('tbl_mahasiswa', 'id_prodi')) {
                $table->dropColumn('id_prodi');
            }
            if (Schema::hasColumn('tbl_mahasiswa', 'status_ta')) {
                $table->dropColumn('status_ta');
            }
            if (Schema::hasColumn('tbl_mahasiswa', 'tahun_ta')) {
                $table->dropColumn('tahun_ta');
            }
        });
    }
};
