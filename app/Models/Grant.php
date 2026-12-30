<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Grant extends Model
{
    use HasFactory;

    // Mengizinkan semua kolom diisi
    protected $guarded = ['id'];

    protected $casts = [
        'thn_pertama_usulan' => 'integer',
        'thn_usulan_kegiatan' => 'integer',
        'thn_pelaksanaan_kegiatan' => 'integer',
        'lama_kegiatan_tahun' => 'integer',
        'dana_disetujui' => 'decimal:2',
    ];

    /**
     * Label kategori sumber dana yang konsisten untuk Form, Tabel, Export, dan halaman user.
     *
     * @return array<string, string>
     */
    public static function kategoriSumberOptions(): array
    {
        return [
            'internal' => 'Hibah Internal',
            'eksternal_dn' => 'Eksternal Dalam Negeri',
            'internasional' => 'Internasional',
        ];
    }

    /**
     * Warna badge Filament untuk masing-masing kategori sumber dana.
     */
    public static function kategoriSumberColor(?string $value): string
    {
        return match ($value) {
            'internal' => 'success',
            'eksternal_dn' => 'info',
            'internasional' => 'warning',
            default => 'gray',
        };
    }

    public static function kategoriSumberLabel(?string $value): string
    {
        return static::kategoriSumberOptions()[$value] ?? ($value ? ucfirst($value) : '-');
    }

    /**
     * Memetakan teks bebas kolom "Kategori Sumber Dana" dari file Excel ke enum database.
     */
    public static function resolveKategoriSumber(?string $rawValue): string
    {
        $sumber = mb_strtolower(trim((string) $rawValue));

        if ($sumber === '') {
            return 'internal';
        }

        if (str_contains($sumber, 'luar negeri') || str_contains($sumber, 'internasional') || str_contains($sumber, 'international')) {
            return 'internasional';
        }

        if (
            str_contains($sumber, 'pemerintah')
            || str_contains($sumber, 'perusahaan')
            || str_contains($sumber, 'swasta')
            || str_contains($sumber, 'eksternal')
            || str_contains($sumber, 'drtpm')
            || str_contains($sumber, 'bima')
            || str_contains($sumber, 'kemdik')
        ) {
            return 'eksternal_dn';
        }

        return 'internal';
    }

    /**
     * @return array<string, string>
     */
    public static function statusOptions(): array
    {
        return [
            'Submitted' => 'Submitted',
            'Didanai' => 'Didanai',
            'Selesai' => 'Selesai',
            'Ditolak' => 'Ditolak',
        ];
    }

    /**
     * Warna badge Filament untuk status usulan.
     */
    public static function statusColor(?string $value): string
    {
        return match (static::normalizeStatusUsulan($value)) {
            'Didanai', 'Selesai' => 'success',
            'Ditolak' => 'danger',
            default => 'warning',
        };
    }

    /**
     * Menyeragamkan teks bebas kolom status_usulan (termasuk dari Excel) ke 4 status resmi
     * agar grafik donut Distribusi Status tidak terpecah akibat perbedaan huruf besar/kecil.
     */
    public static function normalizeStatusUsulan(?string $rawValue): string
    {
        $clean = mb_strtolower(trim((string) $rawValue));

        if ($clean === '' || $clean === '-') {
            return 'Submitted';
        }

        if (str_contains($clean, 'didanai') || str_contains($clean, 'funded') || str_contains($clean, 'approved') || str_contains($clean, 'diterima') || str_contains($clean, 'lolos')) {
            if (str_contains($clean, 'tidak')) {
                return 'Ditolak';
            }

            return 'Didanai';
        }

        if (str_contains($clean, 'selesai') || str_contains($clean, 'completed') || str_contains($clean, 'done')) {
            return 'Selesai';
        }

        if (str_contains($clean, 'ditolak') || str_contains($clean, 'reject') || str_contains($clean, 'gagal')) {
            return 'Ditolak';
        }

        return 'Submitted';
    }

    // Relasi: Satu Hibah memiliki banyak Anggota Tim
    public function members(): HasMany
    {
        return $this->hasMany(GrantMember::class)->orderBy('urutan');
    }
}
