<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('kkn_steps');
        Schema::dropIfExists('kkn_schemes');
    }

    public function down(): void
    {
        // Biarkan kosong jika tidak ingin membuat ulang tabel lama
    }
};
