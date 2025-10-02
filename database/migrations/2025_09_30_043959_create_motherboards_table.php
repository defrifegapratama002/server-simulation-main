<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('motherboards', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('socket'); // contoh: LGA1700, AM5
            $table->string('ram_type'); // contoh: DDR4, DDR5
            $table->integer('ram_slots')->default(4);
            $table->string('storage_interface'); // contoh: SATA,NVMe
            $table->decimal('price', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('motherboards');
    }
};
