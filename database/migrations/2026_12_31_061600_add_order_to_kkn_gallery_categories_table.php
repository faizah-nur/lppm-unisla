<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('kkn_gallery_categories', 'order')) {
            Schema::table('kkn_gallery_categories', function (Blueprint $table) {
                $table->unsignedInteger('order')->default(0)->after('cover_image')->index();
            });

            // Beri nomor urut awal mengikuti urutan tampil sebelumnya (updated_at terbaru dulu)
            $existingIds = DB::table('kkn_gallery_categories')
                ->orderByDesc('updated_at')
                ->orderByDesc('id')
                ->pluck('id');

            foreach ($existingIds as $index => $id) {
                DB::table('kkn_gallery_categories')
                    ->where('id', $id)
                    ->update(['order' => $index + 1]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('kkn_gallery_categories', 'order')) {
            Schema::table('kkn_gallery_categories', function (Blueprint $table) {
                $table->dropIndex(['order']);
                $table->dropColumn('order');
            });
        }
    }
};
