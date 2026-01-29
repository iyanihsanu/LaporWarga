<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->enum('kategori', ['Kebakaran', 'Medis', 'Pencurian']);
            $table->string('lokasi');
            $table->date('tanggal');
            $table->text('deskripsi');
            $table->string('foto')->nullable();

            $table->string('status')->default('Dikirim');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};
