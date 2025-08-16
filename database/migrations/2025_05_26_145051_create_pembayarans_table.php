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
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tagihan_id')->nullable()->constrained('tagihans')->onDelete('set null');
            $table->foreignId('siswa_id')->nullable()->constrained('siswas')->onDelete('set null');
            $table->foreignId('wali_id')->nullable()->constrained('walis')->onDelete('set null');
            $table->foreignId('operator_id')->nullable()->constrained('operators')->onDelete('set null');
            $table->string('kode_pembayaran')->unique();
            $table->enum('metode_pembayaran', ['tunai', 'transfer', 'qris']);
            $table->string('tujuan')->nullable();
            $table->date('tanggal_bayar');
            $table->bigInteger('jumlah_bayar');
            $table->string('bukti_pembayaran')->nullable();
            $table->text('keterangan')->nullable();
            $table->enum('status', ['pending', 'diterima', 'ditolak'])->default('pending');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
