<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('hkis') && ! Schema::hasColumn('hkis', 'kategori')) {
            Schema::table('hkis', function (Blueprint $table) {
                $table->string('kategori')->nullable()->after('jenis_ki');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('hkis') && Schema::hasColumn('hkis', 'kategori')) {
            Schema::table('hkis', function (Blueprint $table) {
                $table->dropColumn('kategori');
            });
        }
    }
};
