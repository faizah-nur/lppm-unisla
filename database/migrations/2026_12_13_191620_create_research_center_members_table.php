<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('research_center_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_center_id')->constrained('research_centers')->onDelete('cascade');
            $table->string('name'); // Nama dosen
            $table->enum('role', ['Ketua', 'Sekretaris', 'Anggota'])->default('Anggota');
            $table->integer('order')->default(0); // Urutan tampil
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('research_center_members');
    }
};