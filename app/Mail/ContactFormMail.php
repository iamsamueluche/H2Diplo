<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactFormMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data; 
  
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function build()
    {
        return $this
            ->subject('New contact form submission')
            ->replyTo($this->data['email'], $this->data['first_name'].' '.$this->data['last_name'])
            ->view('emails.contact');
    }
}
