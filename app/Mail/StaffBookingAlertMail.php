<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StaffBookingAlertMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(public Booking $booking)
    {
    }

    public function envelope(): Envelope
    {
        $b = $this->booking;
        $subject = sprintf(
            '[New Booking] %s - %s - %s',
            $b->reference,
            $b->customer_name,
            $b->preferred_date?->format('j M Y'),
        );

        $replyTo = [];
        if ($b->customer_email && filter_var($b->customer_email, FILTER_VALIDATE_EMAIL)) {
            $replyTo[] = new Address($b->customer_email, $b->customer_name);
        }

        return new Envelope(subject: $subject, replyTo: $replyTo);
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.booking-alert',
            text: 'mail.booking-alert-text',
        );
    }
}
