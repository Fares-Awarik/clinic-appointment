<?php

namespace App\Mail;

use Carbon\CarbonInterface;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class AppointmentReminder extends Mailable
{
    public function __construct(public CarbonInterface $startsAt) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'تذكير بموعدك غداً');
    }

    public function content(): Content
    {
        return new Content(view: 'mail.appointment-reminder');
    }
}
