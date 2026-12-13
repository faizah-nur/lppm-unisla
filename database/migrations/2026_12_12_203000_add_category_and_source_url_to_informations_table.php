<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('informations')) {
            Schema::table('informations', function (Blueprint $table) {
                if (! Schema::hasColumn('informations', 'category')) {
                    $table->string('category')->nullable()->after('title');
                }

                if (! Schema::hasColumn('informations', 'source_url')) {
                    $table->string('source_url')->nullable()->after('youtube_url');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('informations')) {
            Schema::table('informations', function (Blueprint $table) {
                if (Schema::hasColumn('informations', 'category')) {
                    $table->dropColumn('category');
                }

                if (Schema::hasColumn('informations', 'source_url')) {
                    $table->dropColumn('source_url');
                }
            });
        }
    }
};
