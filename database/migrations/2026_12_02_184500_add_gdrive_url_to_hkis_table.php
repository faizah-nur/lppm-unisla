<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('hkis')) {
            Schema::table('hkis', function (Blueprint $table) {
                if (! Schema::hasColumn('hkis', 'gdrive_url')) {
                    $table->string('gdrive_url')->nullable()->after('abstrak');
                }

                if (! Schema::hasColumn('hkis', 'show_gdrive_public')) {
                    $table->boolean('show_gdrive_public')->default(false)->after('gdrive_url');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('hkis')) {
            Schema::table('hkis', function (Blueprint $table) {
                if (Schema::hasColumn('hkis', 'show_gdrive_public')) {
                    $table->dropColumn('show_gdrive_public');
                }

                if (Schema::hasColumn('hkis', 'gdrive_url')) {
                    $table->dropColumn('gdrive_url');
                }
            });
        }
    }
};
