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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('category', ['general', 'school']); // general = tiket umum, school = paket sekolah
            $table->text('description');
            $table->text('terms')->nullable(); // ketentuan kunjungan
            $table->decimal('price', 12, 2);
            $table->integer('min_participants')->default(1); // minimal peserta (misal paket sekolah min. 30)
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
