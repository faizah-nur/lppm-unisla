<?php

namespace App\Mail;

use App\Models\SiluarLoginToken;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SiluarOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $lecturerName,
        public string $nidn,
        public string $otpCode,
        public string $purpose = SiluarLoginToken::PURPOSE_ACTIVATE,
        public int $expiryMinutes = SiluarLoginToken::EXPIRY_MINUTES,
    ) {}

    public function envelope(): Envelope
    {
        $subject = $this->purpose === SiluarLoginToken::PURPOSE_RESET_PASSWORD
            ? 'Kode OTP Reset Password SILUAR UNISLA'
            : 'Kode OTP Aktivasi Akun SILUAR UNISLA';

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.siluar-otp');
    }
}
