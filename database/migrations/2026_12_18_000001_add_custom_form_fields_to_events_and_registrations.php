<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('events')) {
            Schema::table('events', function (Blueprint $table) {
                if (! Schema::hasColumn('events', 'form_settings')) {
                    $table->json('form_settings')->nullable()->after('cert_font_bold');
                }
                if (! Schema::hasColumn('events', 'form_sections')) {
                    $table->json('form_sections')->nullable()->after('form_settings');
                }
            });
        }

        if (Schema::hasTable('event_registrations')) {
            Schema::table('event_registrations', function (Blueprint $table) {
                // Izinkan event non-dosen tidak mewajibkan nip_nidn
                if (Schema::hasColumn('event_registrations', 'nip_nidn')) {
                    $table->string('nip_nidn')->nullable()->change();
                }

                if (! Schema::hasColumn('event_registrations', 'faculty')) {
                    $table->string('faculty')->nullable()->after('nip_nidn');
                }
                if (! Schema::hasColumn('event_registrations', 'study_program')) {
                    $table->string('study_program')->nullable()->after('faculty');
                }
                if (! Schema::hasColumn('event_registrations', 'whatsapp')) {
                    $table->string('whatsapp', 50)->nullable()->after('email');
                }
                if (! Schema::hasColumn('event_registrations', 'custom_answers')) {
                    $table->json('custom_answers')->nullable()->after('whatsapp');
                }

                // Pastikan event_id punya index sendiri sebelum melepas unique(event_id, email)
                // agar event yang menonaktifkan batasan 1x daftar tetap bisa menerima banyak entri.
                if (Schema::hasIndex('event_registrations', 'event_registrations_event_id_email_unique')) {
                    if (! Schema::hasIndex('event_registrations', 'event_registrations_event_id_idx')) {
                        $table->index('event_id', 'event_registrations_event_id_idx');
                    }
                    $table->dropUnique('event_registrations_event_id_email_unique');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('event_registrations')) {
            Schema::table('event_registrations', function (Blueprint $table) {
                foreach (['custom_answers', 'whatsapp', 'study_program', 'faculty'] as $col) {
                    if (Schema::hasColumn('event_registrations', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('events')) {
            Schema::table('events', function (Blueprint $table) {
                foreach (['form_sections', 'form_settings'] as $col) {
                    if (Schema::hasColumn('events', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
