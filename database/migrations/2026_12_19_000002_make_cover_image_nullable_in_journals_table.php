<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('journals') && Schema::hasColumn('journals', 'cover_image')) {
            Schema::table('journals', function (Blueprint $table) {
                $table->string('cover_image')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        // Biarkan nullable agar data jurnal hasil import Excel tanpa cover tetap aman
    }
};
