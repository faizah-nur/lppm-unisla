<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kkn_news') && ! Schema::hasColumn('kkn_news', 'source_url')) {
            Schema::table('kkn_news', function (Blueprint $table) {
                $table->string('source_url')->nullable()->after('video_url');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('kkn_news') && Schema::hasColumn('kkn_news', 'source_url')) {
            Schema::table('kkn_news', function (Blueprint $table) {
                $table->dropColumn('source_url');
            });
        }
    }
};
