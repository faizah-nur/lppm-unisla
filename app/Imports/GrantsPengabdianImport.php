<?php

namespace App\Imports;

class GrantsPengabdianImport extends GrantsPenelitianImport
{
    protected function kategoriKegiatan(): string
    {
        return 'Pengabdian';
    }
}
