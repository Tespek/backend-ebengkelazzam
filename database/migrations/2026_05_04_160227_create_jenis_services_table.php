<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('jenis_services', function (Blueprint $table) {
            $table->id();
            $table->string('nama_service');
            $table->decimal('harga_estimasi_min', 12, 2);
            $table->decimal('harga_estimasi_max', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_services');
    }
};
