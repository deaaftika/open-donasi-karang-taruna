<?php

namespace App\Mail;

use App\Models\Donation;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class DonationStatusMail extends Mailable
{
    public function __construct(public Donation $donation)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Donasi ' . $this->donation->code . ': ' . $this->donation->status_label);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.donation-status');
    }
}
