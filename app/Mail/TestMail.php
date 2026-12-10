<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TestMail extends Mailable
{
    use Queueable, SerializesModels;

   public $mailData;

    public function __construct($mailData)
    {
       $this->mailData = $mailData;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Test Mail',
        );
    }

    public function build()
    {
        return $this->view('emails.testMail')
                    ->subject('Welcome to pctel')
                    ->with('mailData', $this->mailData);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.testMail',
        );
    }
    
    public function attachments(): array
    {
        return [];
    }
}
