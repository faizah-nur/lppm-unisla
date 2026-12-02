<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('hkis') && Schema::hasColumn('hkis', 'jenis_ki')) {
            Schema::table('hkis', function (Blueprint $table) {
                $table->string('jenis_ki', 255)->change();
            });
        }
    }

    public function down(): void
    {
        // Biarkan tetap string agar data jenis_ki custom yang sudah tersimpan tidak terpotong saat rollback
    }
};
