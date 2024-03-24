<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ResetPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public $resetToken;
    public $email;

    public function __construct($resetToken, $email)
    {
        $this->resetToken = $resetToken;
        $this->email = $email;
    }

    public function build()
    {
        return $this->view('emails.reset_password')
                    ->with([
                        'resetToken' => $this->resetToken, 'email' => $this->email
                    ]);
    }
}
