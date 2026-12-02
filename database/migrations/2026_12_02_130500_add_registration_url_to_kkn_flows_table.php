<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kkn_flows') && ! Schema::hasColumn('kkn_flows', 'registration_url')) {
            Schema::table('kkn_flows', function (Blueprint $table) {
                $table->string('registration_url')->nullable()->after('registration_status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('kkn_flows') && Schema::hasColumn('kkn_flows', 'registration_url')) {
            Schema::table('kkn_flows', function (Blueprint $table) {
                $table->dropColumn('registration_url');
            });
        }
    }
};
