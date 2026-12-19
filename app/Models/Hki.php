<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Hki extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Casting format tanggal agar rapi saat dipanggil
    protected $casts = [
        'tanggal_publikasi' => 'date',
        'tanggal_pengajuan' => 'date',
        'tanggal_penerimaan' => 'date',
        'tanggal_sertifikat' => 'date',
        'show_gdrive_public' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (Hki $hki): void {
            // Jika migrasi belum dijalankan, simpan sementara ke kolom abstrak agar tidak error
            if (! Schema::hasColumn($hki->getTable(), 'uraian_ciptaan') && Schema::hasColumn($hki->getTable(), 'abstrak')) {
                if (array_key_exists('uraian_ciptaan', $hki->attributes)) {
                    $hki->attributes['abstrak'] = $hki->attributes['uraian_ciptaan'];
                    unset($hki->attributes['uraian_ciptaan']);
                }
            }
        });
    }

    public function getUraianCiptaanAttribute(?string $value): ?string
    {
        if ($value !== null) {
            return $value;
        }

        return $this->attributes['abstrak'] ?? null;
    }
}
