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
            $table->string('order_code')->unique(); // contoh: NPR-20261124-XXXX
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ticket_id')->constrained()->cascadeOnDelete();
            $table->date('visit_date');
            $table->integer('quantity'); // jumlah tiket / jumlah peserta
            $table->decimal('total_amount', 12, 2); // dihitung di server

            // Data khusus paket sekolah (nullable untuk tiket umum)
            $table->string('school_name')->nullable();
            $table->string('pic_name')->nullable(); // penanggung jawab
            $table->string('pic_phone')->nullable();
            $table->text('notes')->nullable();

            // Status pemesanan & approval admin
            // Tiket umum langsung 'approved', paket sekolah mulai dari 'pending_approval'
            $table->enum('approval_status', ['pending_approval', 'approved', 'rejected'])->default('approved');
            $table->text('rejection_reason')->nullable();
            $table->enum('payment_status', ['unpaid', 'paid', 'expired', 'failed'])->default('unpaid');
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
