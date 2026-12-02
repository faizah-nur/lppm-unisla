<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kkn_flows', function (Blueprint $table) {
            // Status pendaftaran: 'Buka', 'Tutup', 'Belum Dibuka'
            $table->enum('registration_status', ['Buka', 'Tutup', 'Belum Dibuka'])->default('Belum Dibuka')->after('scheme_name');
            // Tanggal update terakhir (untuk ditampilkan di card)
            $table->date('updated_date')->nullable()->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('kkn_flows', function (Blueprint $table) {
            $table->dropColumn(['registration_status', 'updated_date']);
        });
    }
};
