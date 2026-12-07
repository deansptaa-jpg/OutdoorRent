<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('penyewaan_id')
                ->unique()
                ->constrained('penyewaans')
                ->restrictOnDelete();

            $table->decimal('jumlah_bayar', 12, 2);

            $table->string('metode_pembayaran')->nullable();

            $table->string('bukti_pembayaran')->nullable();

            $table->date('tanggal_bayar')->nullable();

            $table->string('status')->default('belum_dibayar');

            $table->text('catatan_admin')->nullable();

            $table->timestamp('diverifikasi_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
