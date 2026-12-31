<?php

namespace App\Services;

use App\Mail\CertificateMail;
use App\Models\EventRegistration;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Alignment;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use RuntimeException;

/**
 * Generates participant certificates synchronously and sends them directly via email.
 */
class CertificateService
{
    public function generateImage(EventRegistration $registration): string
    {
        $event = $registration->event;

        if (! $event || blank($event->certificate_template_path)) {
            throw new RuntimeException('Template sertifikat belum diatur pada event ini.');
        }

        $disk = Storage::disk('public');
        if (! $disk->exists($event->certificate_template_path)) {
            throw new RuntimeException('File template sertifikat tidak ditemukan di penyimpanan publik.');
        }

        if (! $disk->exists('certificates')) {
            $disk->makeDirectory('certificates');
        }

        $manager = new ImageManager(new Driver);
        $image = $manager->decode(file_get_contents($disk->path($event->certificate_template_path)));

        $name = trim((string) $registration->full_name);
        $nipNidn = filled($registration->nip_nidn) ? 'NIP/NIDN: '.trim((string) $registration->nip_nidn) : '';

        $x = (int) ($event->cert_x_position ?? round($image->width() / 2));
        $y = (int) ($event->cert_y_position ?? round($image->height() / 2));
        $fontSize = is_numeric($event->cert_font_size ?? null) ? max(8, (int) $event->cert_font_size) : 38;
        $subFontSize = max(8, (int) round($fontSize * 0.8));
        $fontColor = filled($event->cert_font_color ?? null) ? (string) $event->cert_font_color : '#111827';
        $fontPath = public_path('fonts/Roboto-Regular.ttf');
        $hasFontFile = file_exists($fontPath);

        // Gunakan alignment center horizontal & vertikal agar titik (x, y) persis sama dengan pusat teks di Live Preview
        if ($nipNidn === '') {
            $image->text($name, $x, $y, function ($font) use ($fontPath, $hasFontFile, $fontSize, $fontColor): void {
                $font->size($fontSize);
                $font->color($fontColor);
                $font->align(Alignment::CENTER, Alignment::CENTER);

                if ($hasFontFile) {
                    $font->file($fontPath);
                }
            });
        } else {
            // Sesuaikan offset vertikal dengan proporsi line-height 1.25 dan ukuran sub-teks 0.8x pada Live Preview
            $nameY = (int) round($y - ($fontSize * 0.5));
            $subY = (int) round($y + ($fontSize * 0.625));

            $image->text($name, $x, $nameY, function ($font) use ($fontPath, $hasFontFile, $fontSize, $fontColor): void {
                $font->size($fontSize);
                $font->color($fontColor);
                $font->align(Alignment::CENTER, Alignment::CENTER);

                if ($hasFontFile) {
                    $font->file($fontPath);
                }
            });

            $image->text($nipNidn, $x, $subY, function ($font) use ($fontPath, $hasFontFile, $subFontSize, $fontColor): void {
                $font->size($subFontSize);
                $font->color($fontColor);
                $font->align(Alignment::CENTER, Alignment::CENTER);

                if ($hasFontFile) {
                    $font->file($fontPath);
                }
            });
        }

        $encoded = $image->encodeUsingFileExtension('jpg');
        $fileName = 'certificates/cert_'.$registration->id.'_'.time().'.jpg';
        $disk->put($fileName, (string) $encoded);

        return $fileName;
    }

    public function sendToRegistration(EventRegistration $registration): string
    {
        if (blank($registration->email)) {
            throw new RuntimeException('Email peserta kosong.');
        }

        $fileName = $this->generateImage($registration);

        Mail::to($registration->email)->send(new CertificateMail($registration, $fileName));

        $registration->update(['is_certified' => true]);

        Log::info('Sertifikat berhasil dibuat & dikirim langsung untuk: '.$registration->email);

        return $fileName;
    }
}
