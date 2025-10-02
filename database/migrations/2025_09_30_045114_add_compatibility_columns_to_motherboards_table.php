<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('motherboards', function (Blueprint $table) {
            // Tidak ada kolom tambahan, sudah lengkap di migration utama
        });
    }

    public function down(): void
    {
        Schema::table('motherboards', function (Blueprint $table) {
            // Tidak ada rollback karena tidak ada kolom baru
        });
    }
};
