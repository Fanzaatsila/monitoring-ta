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
        Schema::table('tbl_dosen', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_dosen', 'id_dosen')) {
                $table->string('id_dosen', 10)->nullable()->after('nip');
            }
            if (!Schema::hasColumn('tbl_dosen', 'kode_dosen')) {
                $table->string('kode_dosen', 20)->nullable()->after('id_dosen');
            }
            if (!Schema::hasColumn('tbl_dosen', 'status_dosen')) {
                $table->enum('status_dosen', ['aktif', 'nonaktif'])->default('aktif')->after('kode_dosen');
            }
            if (!Schema::hasColumn('tbl_dosen', 'role_dosen')) {
                $table->enum('role_dosen', ['dosen', 'koordinator_ta', 'kajur'])->default('dosen')->after('status_dosen');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tbl_dosen', function (Blueprint $table) {
            if (Schema::hasColumn('tbl_dosen', 'id_dosen')) {
                $table->dropColumn('id_dosen');
            }
            if (Schema::hasColumn('tbl_dosen', 'kode_dosen')) {
                $table->dropColumn('kode_dosen');
            }
            if (Schema::hasColumn('tbl_dosen', 'status_dosen')) {
                $table->dropColumn('status_dosen');
            }
            if (Schema::hasColumn('tbl_dosen', 'role_dosen')) {
                $table->dropColumn('role_dosen');
            }
        });
    }
};
