<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
            $table->string('role', 32)->default('admin_lppm')->index()->after('password');
            $table->string('nidn', 32)->nullable()->unique()->after('role');
            $table->string('faculty')->nullable()->after('nidn');
            $table->string('study_program')->nullable()->after('faculty');
            $table->boolean('is_active')->default(true)->index()->after('study_program');
            $table->boolean('identity_checked')->default(false)->after('is_active');
            $table->boolean('must_setup_account')->default(false)->after('identity_checked');
        });

        Schema::create('siluar_login_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nidn', 32)->index();
            $table->string('email');
            $table->string('purpose', 32)->default('activate'); // activate | reset_password
            $table->string('code_hash');
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('expires_at');
            $table->timestamp('used_at')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index(['nidn', 'purpose', 'used_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siluar_login_tokens');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'nidn',
                'faculty',
                'study_program',
                'is_active',
                'identity_checked',
                'must_setup_account',
            ]);
            $table->string('email')->nullable(false)->change();
        });
    }
};
