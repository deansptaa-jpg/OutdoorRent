<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penyewaans', function (Blueprint $table) {
            $table->string('status_pengembalian')
                ->default('belum_dikembalikan')
                ->after('status');

            $table->dateTime('tanggal_pengembalian_aktual')
                ->nullable()
                ->after('status_pengembalian');

            $table->string('kondisi_pengembalian')
                ->nullable()
                ->after('tanggal_pengembalian_aktual');

            $table->text('catatan_pengembalian')
                ->nullable()
                ->after('kondisi_pengembalian');
        });
    }

    public function down(): void
    {
        Schema::table('penyewaans', function (Blueprint $table) {
            $table->dropColumn([
                'status_pengembalian',
                'tanggal_pengembalian_aktual',
                'kondisi_pengembalian',
                'catatan_pengembalian',
            ]);
        });
    }
};