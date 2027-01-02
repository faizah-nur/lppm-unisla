<?php

namespace App\Http\Controllers;

use App\Models\SiluarPayment;
use App\Models\SiluarSubmissionFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class SiluarFileController extends Controller
{
    public function showSubmissionFile(SiluarSubmissionFile $file): Response
    {
        $user = auth()->user();
        $submission = $file->submission;

        abort_unless(
            $user && $submission && ($user->canViewSiluar() || (int) $submission->user_id === (int) $user->id),
            403,
            'Anda tidak memiliki akses ke berkas ini.'
        );

        $diskName = $file->disk ?: 'siluar_private';
        $disk = Storage::disk($diskName);

        abort_unless(filled($file->file_path) && $disk->exists($file->file_path), 404, 'Berkas tidak ditemukan pada penyimpanan.');

        $mime = $file->mime_type ?: ($disk->mimeType($file->file_path) ?: 'application/octet-stream');
        $safeName = str_replace(['"', "\r", "\n", '\\', '/'], '_', $file->original_name ?: basename($file->file_path));
        $disposition = in_array($mime, ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'], true)
            ? 'inline'
            : 'attachment';

        return response()->file($disk->path($file->file_path), [
            'Content-Type' => $mime,
            'Content-Disposition' => "{$disposition}; filename=\"{$safeName}\"",
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, no-cache, must-revalidate, max-age=0',
        ]);
    }

    public function showPaymentProof(SiluarPayment $payment): Response
    {
        $user = auth()->user();
        $submission = $payment->submission;

        abort_unless(
            $user && $submission && ($user->canViewSiluar() || (int) $submission->user_id === (int) $user->id),
            403,
            'Anda tidak memiliki akses ke bukti pembayaran ini.'
        );

        $diskName = $payment->proof_disk ?: 'siluar_private';
        $disk = Storage::disk($diskName);

        abort_unless(filled($payment->proof_path) && $disk->exists($payment->proof_path), 404, 'Bukti pembayaran tidak ditemukan.');

        $mime = $disk->mimeType($payment->proof_path) ?: 'application/octet-stream';
        $safeName = 'bukti-pembayaran-'.$payment->reference_no.'.'.pathinfo($payment->proof_path, PATHINFO_EXTENSION);
        $disposition = in_array($mime, ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'], true)
            ? 'inline'
            : 'attachment';

        return response()->file($disk->path($payment->proof_path), [
            'Content-Type' => $mime,
            'Content-Disposition' => "{$disposition}; filename=\"{$safeName}\"",
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, no-cache, must-revalidate, max-age=0',
        ]);
    }
}
