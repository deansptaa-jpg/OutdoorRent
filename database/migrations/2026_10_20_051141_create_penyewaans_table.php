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
        Schema::create('penyewaans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('alat_id')
                ->constrained('alats')
                ->cascadeOnDelete();

            $table->string('nama_penyewa');
            $table->string('no_hp', 20);

            $table->date('tanggal_sewa');
            $table->date('tanggal_kembali');

            $table->unsignedInteger('jumlah');

            $table->decimal('total_harga', 12, 2);

            $table->string('status')->default('menunggu');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penyewaans');
    }
};