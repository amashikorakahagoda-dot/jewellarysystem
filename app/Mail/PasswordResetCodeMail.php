<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordResetCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $code;
    public $userName;

    /**
     * Create a new message instance.
     *
     * @param  string  $code
     * @param  string  $userName
     * @return void
     */
    public function __construct($code, $userName = 'Admin')
    {
        $this->code = $code;
        $this->userName = $userName;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Password Reset Verification Code - Luxury Gems System')
                   ->view('emails.password-reset-code')
                   ->with([
                       'code' => $this->code,
                       'userName' => $this->userName
                   ]);
    }
}