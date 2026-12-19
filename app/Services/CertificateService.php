<?php

namespace App\Services;

use App\Mail\CertificateMail;
use App\Models\EventRegistration;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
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

        $name = (string) $registration->full_name;
        $nipNidn = filled($registration->nip_nidn) ? 'NIP/NIDN: '.$registration->nip_nidn : '';
        $text = trim($name.($nipNidn !== '' ? "\n".$nipNidn : ''));

        $x = (int) ($event->cert_x_position ?? round($image->width() / 2));
        $y = (int) ($event->cert_y_position ?? round($image->height() / 2));
        $fontSize = is_numeric($event->cert_font_size ?? null) ? max(8, (int) $event->cert_font_size) : 38;
        $fontColor = filled($event->cert_font_color ?? null) ? (string) $event->cert_font_color : '#111827';
        $fontPath = public_path('fonts/Roboto-Regular.ttf');

        $image->text($text, $x, $y, function ($font) use ($fontPath, $fontSize, $fontColor): void {
            $font->size($fontSize);
            $font->color($fontColor);
            $font->align('center', 'top');
            $font->lineHeight(1.5);

            if (file_exists($fontPath)) {
                $font->file($fontPath);
            }
        });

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
