<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendPasswordForgotMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $data;
    // public function __construct($data)
    // {
    //     $this->data = $data;
    // }
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        // return $this->subject('User Account Details')
        //     ->markdown('emails.password.forgotpassword')
        //     ->with(['data' => $this->data]);
        // return $this->view('view.name');

        return $this->subject('Forgot Password Request')
            ->markdown('emails.password.forgotpassword')
            ->with(['user' => $this->data]);
    }
}
