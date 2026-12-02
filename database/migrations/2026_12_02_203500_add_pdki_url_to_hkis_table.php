<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('hkis') && ! Schema::hasColumn('hkis', 'pdki_url')) {
            Schema::table('hkis', function (Blueprint $table) {
                $table->string('pdki_url')->nullable()->after('show_gdrive_public');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('hkis') && Schema::hasColumn('hkis', 'pdki_url')) {
            Schema::table('hkis', function (Blueprint $table) {
                $table->dropColumn('pdki_url');
            });
        }
    }
};
