<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OtpCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $code) {}

    public function build()
    {
        return $this->subject('Kode Verifikasi Snaptic Studio')
            ->html("
                <div style='font-family:Inter,sans-serif;padding:24px;background:#F7F3EC;color:#141B34;'>
                    <h2 style='font-family:Georgia,serif;font-style:italic;color:#4E131D;'>Snaptic Studio</h2>
                    <p>Gunakan kode verifikasi berikut untuk melanjutkan masuk ke akun Anda:</p>
                    <div style='font-size:28px;font-weight:700;letter-spacing:8px;padding:14px 20px;background:#FFFFFF;border:1px solid #E7E2DA;display:inline-block;border-radius:12px;'>
                        {$this->code}
                    </div>
                    <p style='font-size:12px;color:#36454F;margin-top:16px;'>Kode berlaku selama 10 menit. Abaikan email ini jika Anda tidak merasa login.</p>
                </div>
            ");
    }
}
