<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siluar_periods', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('budget_limit', 15, 2)->default(0);
            $table->string('rkat_code', 100);
            $table->string('head_name');
            $table->string('coordinator_name');
            $table->text('narrative_note')->nullable();
            $table->boolean('is_locked')->default(false)->index();
            $table->timestamp('locked_at')->nullable();
            $table->timestamps();
        });

        Schema::create('siluar_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->decimal('default_cap', 15, 2)->default(0); // 0 = belum diatur / tanpa batas
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('siluar_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code', 40)->unique();
            $table->foreignId('period_id')->constrained('siluar_periods')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('siluar_categories')->restrictOnDelete();

            // Snapshot identitas dosen saat pengajuan
            $table->string('nama');
            $table->string('nidn', 32)->index();
            $table->string('fakultas')->nullable();
            $table->string('prodi')->nullable();

            // Detail luaran / publikasi
            $table->string('jenis_luaran', 80)->default('Jurnal Penelitian');
            $table->text('judul');
            $table->string('nama_jurnal')->nullable();
            $table->date('tanggal_terbit')->nullable();
            $table->text('penulis')->nullable();
            $table->string('no_invoice', 120)->nullable();
            $table->string('doi')->nullable();
            $table->string('url_publikasi', 500)->nullable();

            // Nilai keuangan & siklus status
            $table->decimal('biaya_aktual', 15, 2)->default(0);
            $table->decimal('nominal_dimohon', 15, 2)->default(0);
            $table->decimal('nominal_disetujui', 15, 2)->default(0);
            $table->string('status', 32)->default('draft')->index();
            $table->text('catatan')->nullable();

            // Jejak waktu penting
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['period_id', 'status']);
            $table->index(['user_id', 'period_id']);
        });

        Schema::create('siluar_submission_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained('siluar_submissions')->cascadeOnDelete();
            $table->string('kind', 50); // artikel_terbit | bukti_indeks | invoice | bukti_pembayaran
            $table->string('disk', 40)->default('siluar_private');
            $table->string('file_path');
            $table->string('original_name');
            $table->string('mime_type', 120)->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->timestamps();

            $table->unique(['submission_id', 'kind']);
        });

        Schema::create('siluar_submission_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained('siluar_submissions')->cascadeOnDelete();
            $table->foreignId('checked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedTinyInteger('aspect_number'); // 1..10
            $table->string('aspect_label');
            $table->string('result', 24); // Lolos | Perbaikan | Tolak
            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['submission_id', 'aspect_number']);
        });

        Schema::create('siluar_cash_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('siluar_periods')->cascadeOnDelete();
            $table->decimal('amount', 15, 2);
            $table->string('source');
            $table->date('entry_date');
            $table->string('reference_no', 100);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['period_id', 'reference_no']);
        });

        Schema::create('siluar_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained('siluar_submissions')->cascadeOnDelete();
            $table->decimal('amount', 15, 2);
            $table->date('payment_date');
            $table->string('reference_no', 100)->unique();
            $table->string('method', 32)->default('Transfer'); // Transfer | Tunai
            $table->string('proof_disk', 40)->nullable();
            $table->string('proof_path')->nullable();
            $table->text('note')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('siluar_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('siluar_periods')->cascadeOnDelete();
            $table->foreignId('submission_id')->nullable()->constrained('siluar_submissions')->nullOnDelete();
            $table->string('kind', 32); // letter | proposal | lpj | receipt
            $table->unsignedInteger('version')->default(1);
            $table->string('status', 24)->default('draft')->index(); // draft | verified | fix | done
            $table->json('snapshot_json');
            $table->text('reviewer_note')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('archived_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['period_id', 'kind', 'status']);
        });

        Schema::create('siluar_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->nullable()->constrained('siluar_periods')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('actor_label');
            $table->string('action', 80);
            $table->text('description');
            $table->json('meta_json')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['period_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siluar_activity_logs');
        Schema::dropIfExists('siluar_documents');
        Schema::dropIfExists('siluar_payments');
        Schema::dropIfExists('siluar_cash_entries');
        Schema::dropIfExists('siluar_submission_checks');
        Schema::dropIfExists('siluar_submission_files');
        Schema::dropIfExists('siluar_submissions');
        Schema::dropIfExists('siluar_categories');
        Schema::dropIfExists('siluar_periods');
    }
};
