<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('hkis')) {
            return;
        }

        if (Schema::hasColumn('hkis', 'abstrak') && ! Schema::hasColumn('hkis', 'uraian_ciptaan')) {
            Schema::table('hkis', function (Blueprint $table) {
                $table->renameColumn('abstrak', 'uraian_ciptaan');
            });
        } elseif (! Schema::hasColumn('hkis', 'uraian_ciptaan')) {
            Schema::table('hkis', function (Blueprint $table) {
                $table->longText('uraian_ciptaan')->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('hkis')) {
            return;
        }

        if (Schema::hasColumn('hkis', 'uraian_ciptaan') && ! Schema::hasColumn('hkis', 'abstrak')) {
            Schema::table('hkis', function (Blueprint $table) {
                $table->renameColumn('uraian_ciptaan', 'abstrak');
            });
        }
    }
};
