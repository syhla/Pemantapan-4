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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->string('id_transaksi')->primary();
            $table->string('id_pelanggan');
            $table->string('id_jenis');

            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali');
            $table->integer('lama_hari');
            $table->integer('denda')->default(0);
            $table->integer('total_bayar');
            $table->timestamps();

            $table->foreign('id_pelanggan')
                  ->references('id_pelanggan')->on('pelanggans')
                  ->onDelete('cascade');

            $table->foreign('id_jenis')
                  ->references('id_jenis')->on('jenis_mobils')
                  ->onDelete('cascade');


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
