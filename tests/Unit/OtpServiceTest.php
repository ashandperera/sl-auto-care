<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Mail\OtpCodeMail;
use App\Models\OtpChallenge;
use App\Services\Otp\OtpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OtpServiceTest extends TestCase
{
    use RefreshDatabase;

    private function captureIssuedCode(string $email): string
    {
        $code = null;
        Mail::assertSent(OtpCodeMail::class, function (OtpCodeMail $mail) use (&$code, $email) {
            $code = $mail->code;

            return $mail->hasTo($email);
        });

        return (string) $code;
    }

    public function test_issue_sends_email_and_stores_only_the_hash(): void
    {
        Mail::fake();
        $service = app(OtpService::class);

        $service->issue('person@example.com');

        Mail::assertSent(OtpCodeMail::class);
        $challenge = OtpChallenge::firstOrFail();
        $code = $this->captureIssuedCode('person@example.com');

        $this->assertNotSame($code, $challenge->code_hash);
        $this->assertSame(6, strlen($code));
    }

    public function test_correct_code_verifies_and_is_single_use(): void
    {
        Mail::fake();
        $service = app(OtpService::class);
        $service->issue('person@example.com');
        $code = $this->captureIssuedCode('person@example.com');

        $this->assertTrue($service->verify('person@example.com', $code));
        // Consumed — cannot be reused.
        $this->assertFalse($service->verify('person@example.com', $code));
    }

    public function test_wrong_code_fails_and_counts_attempt(): void
    {
        Mail::fake();
        $service = app(OtpService::class);
        $service->issue('person@example.com');

        $this->assertFalse($service->verify('person@example.com', '000000'));
        $this->assertSame(1, OtpChallenge::firstOrFail()->attempts);
    }

    public function test_expired_code_fails(): void
    {
        Mail::fake();
        $service = app(OtpService::class);
        $service->issue('person@example.com');
        $code = $this->captureIssuedCode('person@example.com');

        OtpChallenge::query()->update(['expires_at' => now()->subMinute()]);

        $this->assertFalse($service->verify('person@example.com', $code));
    }

    public function test_issuing_again_invalidates_the_previous_code(): void
    {
        Mail::fake();
        $service = app(OtpService::class);

        $service->issue('person@example.com');
        $firstCode = $this->captureIssuedCode('person@example.com');

        $service->issue('person@example.com');

        // The first code is now consumed/invalid.
        $this->assertFalse($service->verify('person@example.com', $firstCode));
    }
}
