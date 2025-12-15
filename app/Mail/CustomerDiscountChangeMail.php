<?php

namespace App\Mail;

use App\Helper\DateTimeHelper;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CustomerDiscountChangeMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $data;

    public function __construct($dataarray)
    {
        $this->data = $dataarray;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $currentdate =  date('Y-m-d',  strtotime(DateTimeHelper::ZambiaDateTime()));
        return $this->subject('Notice of Change in Fuel Price from ' . $currentdate)
            ->markdown('emails.customer.customerdiscount')
            ->with(['data' => $this->data]);
        // return $this->view('view.name');
    }
}
