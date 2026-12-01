<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kkn_steps')) {
            Schema::table('kkn_steps', function (Blueprint $table) {
                if (!Schema::hasColumn('kkn_steps', 'year')) {
                    $table->integer('year')->default((int) date('Y'))->after('description');
                }

                if (Schema::hasColumn('kkn_steps', 'icon')) {
                    $table->dropColumn('icon');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('kkn_steps')) {
            Schema::table('kkn_steps', function (Blueprint $table) {
                if (!Schema::hasColumn('kkn_steps', 'icon')) {
                    $table->string('icon')->default('document-text')->after('description');
                }

                if (Schema::hasColumn('kkn_steps', 'year')) {
                    $table->dropColumn('year');
                }
            });
        }
    }
};
