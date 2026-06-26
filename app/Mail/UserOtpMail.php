<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $otp;
    public string $userName;
    public string $type; // 'login' or 'reset'

    public function __construct(string $otp, string $userName, string $type = 'login')
    {
        $this->otp      = $otp;
        $this->userName = $userName;
        $this->type     = $type;
    }

    public function build(): self
    {
        $subject = $this->type === 'reset'
            ? 'Kode OTP Reset Password GreenLife'
            : 'Kode OTP Verifikasi Login GreenLife';

        return $this->subject($subject)
                    ->view('emails.user-otp');
    }
}
