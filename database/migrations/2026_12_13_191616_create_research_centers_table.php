<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('research_centers', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama lengkap pusat riset
            $table->string('acronym')->nullable(); // Singkatan (PRISMA, AGROMARIS, dll)
            $table->string('slug')->unique(); // Untuk URL
            $table->text('description')->nullable(); // Deskripsi / fokus bidang
            $table->string('icon')->nullable(); // Opsional: simpan nama icon (heroicon)
            $table->integer('order')->default(0); // Untuk urutan tampil
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('research_centers');
    }
};