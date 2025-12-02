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
            if (!Schema::hasColumn('tbl_dosen', 'id_kbk')) {
                $table->unsignedBigInteger('id_kbk')->nullable()->after('role_dosen');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tbl_dosen', function (Blueprint $table) {
            if (Schema::hasColumn('tbl_dosen', 'id_kbk')) {
                $table->dropColumn('id_kbk');
            }
        });
    }
};
