<?php

namespace App\Exports;

use App\Models\Book;
use Illuminate\Support\Facades\Storage;

class BooksExport extends BaseStyledExport
{
    public function title(): string
    {
        return 'Rekap Data Buku';
    }

    public function query()
    {
        return Book::query()
            ->orderByDesc('year')
            ->orderByDesc('id');
    }

    public function headings(): array
    {
        return [
            'No',
            'ISBN',
            'Kategori Buku',
            'Judul Buku',
            'Penulis / Author',
            'Penerbit',
            'Kota Terbit',
            'Tahun Terbit',
            'Jumlah Halaman',
            'Tautan Google Drive',
            'Tampil GDrive Publik',
            'Cover Buku',
            'Dibuat Pada',
        ];
    }

    public function map($row): array
    {
        return [
            $this->nextRowNumber(),
            $row->isbn ?: '-',
            $row->category ?: '-',
            $row->title ?? '-',
            $row->author ?? '-',
            $row->publisher ?: '-',
            $row->city ?: '-',
            $row->year ?? '-',
            $row->pages ?? '-',
            $row->gdrive_url ?: '-',
            $row->show_gdrive_public ? 'Ya' : 'Tidak',
            $row->cover_image ? url(Storage::url($row->cover_image)) : '-',
            $this->formatDate($row->created_at, 'd-m-Y H:i'),
        ];
    }
}
