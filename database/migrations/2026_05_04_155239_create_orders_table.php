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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();

            $table->decimal('total_harga', 12, 2);
            $table->decimal('ongkir', 12, 2)->default(0);

            $table->text('alamat_pengiriman');
            $table->string('kota');
            $table->string('provinsi');

            $table->string('kurir')->nullable();
            $table->string('service')->nullable();

            $table->string('status')->default('pending');

            $table->string('midtrans_order_id')->nullable();
            $table->text('midtrans_snap_token')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
