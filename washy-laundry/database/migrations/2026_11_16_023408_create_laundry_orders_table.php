<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laundry_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('kode')->unique();
            $table->unsignedInteger('total_harga')->default(0);
            $table->date('tanggal_pesanan');
            $table->dateTime('estimasi_selesai')->nullable();
            $table->string('status_pesanan')->default('Diterima');
            $table->dateTime('jadwal_jemput')->nullable();
            $table->text('alamat_jemput')->nullable();
            $table->text('catatan')->nullable();
            $table->string('kurir')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laundry_orders');
    }
};
