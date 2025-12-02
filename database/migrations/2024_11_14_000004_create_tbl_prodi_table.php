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
        if (!Schema::hasTable('tbl_prodi')) {
            Schema::create('tbl_prodi', function (Blueprint $table) {
                $table->id('id_prodi');
                $table->string('nama_prodi', 100);
                $table->string('kode_prodi', 10)->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_prodi');
    }
};
