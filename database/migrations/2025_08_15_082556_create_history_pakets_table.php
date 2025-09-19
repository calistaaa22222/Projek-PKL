<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('history_pakets', function (Blueprint $table) {
    $table->id();
    $table->string('nama_karyawan');
    $table->string('kode_unik_paket');
    $table->string('nohp')->nullable();
    $table->string('foto')->nullable(); // ✅ tambah di sini
    $table->string('status_paket')->nullable();
    $table->unsignedBigInteger('created_by')->nullable();
    $table->unsignedBigInteger('confirmed_by')->nullable();
    $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
    $table->foreign('confirmed_by')->references('id')->on('users')->onDelete('set null');
    $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('history_pakets');
    }
};
