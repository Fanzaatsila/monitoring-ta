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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'no_whatsapp')) {
                $table->string('no_whatsapp', 15)->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'photo')) {
                $table->string('photo', 255)->default('default.jpg')->after('no_whatsapp');
            }
            if (!Schema::hasColumn('users', 'role_user')) {
                $table->enum('role_user', ['mahasiswa', 'dosen', 'admin'])->default('mahasiswa')->after('role');
            }
            if (!Schema::hasColumn('users', 'status_user')) {
                $table->enum('status_user', ['aktif', 'nonaktif'])->default('aktif')->after('role_user');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'no_whatsapp')) {
                $table->dropColumn('no_whatsapp');
            }
            if (Schema::hasColumn('users', 'photo')) {
                $table->dropColumn('photo');
            }
            if (Schema::hasColumn('users', 'role_user')) {
                $table->dropColumn('role_user');
            }
            if (Schema::hasColumn('users', 'status_user')) {
                $table->dropColumn('status_user');
            }
        });
    }
};
