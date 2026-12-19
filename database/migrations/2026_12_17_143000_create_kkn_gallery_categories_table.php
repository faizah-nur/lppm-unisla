<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('kkn_gallery_categories')) {
            Schema::create('kkn_gallery_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->string('cover_image')->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('kkn_galleries')) {
            Schema::table('kkn_galleries', function (Blueprint $table) {
                if (! Schema::hasColumn('kkn_galleries', 'kkn_gallery_category_id')) {
                    $table->foreignId('kkn_gallery_category_id')
                        ->nullable()
                        ->after('id')
                        ->constrained('kkn_gallery_categories')
                        ->nullOnDelete();
                }

                if (Schema::hasColumn('kkn_galleries', 'year')) {
                    $table->integer('year')->nullable()->change();
                }
            });

            // Migrasikan data galeri lama agar otomatis terhubung ke kategori
            $existingRows = DB::table('kkn_galleries')
                ->whereNull('kkn_gallery_category_id')
                ->orderByDesc('year')
                ->orderByDesc('created_at')
                ->get(['id', 'category', 'image_path', 'is_active']);

            foreach ($existingRows as $row) {
                $categoryName = trim((string) ($row->category ?? ''));
                if ($categoryName === '') {
                    $categoryName = 'Dokumentasi Lainnya';
                }

                $category = DB::table('kkn_gallery_categories')
                    ->where('name', $categoryName)
                    ->first();

                if (! $category) {
                    $now = now();
                    $categoryId = DB::table('kkn_gallery_categories')->insertGetId([
                        'name' => $categoryName,
                        'cover_image' => $row->image_path,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                } else {
                    $categoryId = $category->id;
                    if (empty($category->cover_image) && ! empty($row->image_path)) {
                        DB::table('kkn_gallery_categories')
                            ->where('id', $categoryId)
                            ->update(['cover_image' => $row->image_path]);
                    }
                }

                DB::table('kkn_galleries')
                    ->where('id', $row->id)
                    ->update([
                        'kkn_gallery_category_id' => $categoryId,
                        'category' => $categoryName,
                    ]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('kkn_galleries') && Schema::hasColumn('kkn_galleries', 'kkn_gallery_category_id')) {
            Schema::table('kkn_galleries', function (Blueprint $table) {
                $table->dropConstrainedForeignId('kkn_gallery_category_id');
            });
        }

        Schema::dropIfExists('kkn_gallery_categories');
    }
};
