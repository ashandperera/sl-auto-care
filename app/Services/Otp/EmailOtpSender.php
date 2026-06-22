<?php

declare(strict_types=1);

namespace App\Services\Otp;

use App\Mail\OtpCodeMail;
use Illuminate\Support\Facades\Mail;

class EmailOtpSender implements OtpSender
{
    public function send(string $identifier, string $code, string $purpose): void
    {
        Mail::to($identifier)->send(new OtpCodeMail($code, OtpService::TTL_MINUTES));
    }

    public function channel(): string
    {
        return 'email';
    }
}
