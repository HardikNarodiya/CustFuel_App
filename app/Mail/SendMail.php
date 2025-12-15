<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendMail extends Mailable
{
    use Queueable, SerializesModels;

    public  $title;
    public $customer_details;
    public $data;
    public $template;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($title, $customer_details,  $data, $template)
    {
        $this->title = $title;
        $this->customer_details = $customer_details;
        $this->data = $data;
        $this->template = $template;
        // Log::channel('daily')->info($data);
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        // return $this->subject($this->title)->markdown('emails.orders.neworder');
        return $this->subject($this->title)->markdown($this->template);

    }
}
