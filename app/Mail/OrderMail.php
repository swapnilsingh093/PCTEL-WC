<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct($order, $pdfFilePath)
    {
        $this->order = $order;
        $this->pdfFilePath = $pdfFilePath;
    }

    public function build()
    {
        return $this->view('emails.testMail')
                    ->subject('Your request has been sent to Pctel successfully!!!')
                    ->attach($this->pdfFilePath, [
                        'as' => 'order_details.pdf',
                        'mime' => 'application/pdf',
                    ]);
    }
}