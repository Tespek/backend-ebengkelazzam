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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal');
            $table->enum('status', ['pending', 'on_progress', 'done'])->default('pending');
            $table->decimal('booking_fee', 12, 2)->default(20000);
            $table->decimal('total_biaya_service', 12, 2)->nullable();
            
            // Midtrans fields
            $table->string('midtrans_booking_id')->nullable()->unique();
            $table->string('midtrans_snap_token')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
