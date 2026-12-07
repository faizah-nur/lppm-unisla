<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('books') && ! Schema::hasColumn('books', 'show_gdrive_public')) {
            Schema::table('books', function (Blueprint $table) {
                $table->boolean('show_gdrive_public')->default(false)->after('gdrive_url');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('books') && Schema::hasColumn('books', 'show_gdrive_public')) {
            Schema::table('books', function (Blueprint $table) {
                $table->dropColumn('show_gdrive_public');
            });
        }
    }
};
