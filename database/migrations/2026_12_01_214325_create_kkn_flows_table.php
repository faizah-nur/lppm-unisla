<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kkn_flows', function (Blueprint $table) {
            $table->id();

            // 1. Informasi Dasar
            $table->string('title'); // Ex: Alur Pendaftaran KKN 2026 Skema Internasional
            $table->integer('year'); // Ex: 2026 (Untuk filter tahun)
            $table->text('description'); // Deskripsi alur (bisa Rich Text)

            // 2. Skema & Detail (Menggantikan kkn_schemes)
            $table->string('scheme_name'); // Ex: KKN Reguler, KKN Internasional, KKN Rekognisi
            $table->string('duration')->nullable(); // Ex: 28 Hari
            $table->string('location')->nullable(); // Ex: Malaysia

            // 3. Detail Konten (Menggantikan kkn_steps)
            $table->text('schedule')->nullable(); // Jadwal Kegiatan (Rich Text/HTML)
            $table->text('requirements')->nullable(); // Persyaratan Peserta (Rich Text/HTML)
            $table->text('validation_process')->nullable(); // Proses Validasi (Rich Text/HTML)
            $table->text('important_notes')->nullable(); // Catatan Penting (Rich Text/HTML)

            // 4. Media & Dokumen
            $table->json('images')->nullable(); // Upload Gambar Alur (Bisa lebih dari 1, disimpan sebagai JSON Array)
            $table->json('documents')->nullable(); // Upload Dokumen Pendukung (Bisa lebih dari 1 PDF, disimpan sebagai JSON Array)
            $table->string('external_url')->nullable(); // Link GDrive pendukung (jika tidak upload file)

            // 5. Status
            $table->boolean('is_active')->default(true); // Tampilkan di website atau tidak
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kkn_flows');
    }
};
