<?php

namespace App\Jobs;

use App\Mail\OrderConfirmedMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendOrderConfirmationMail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public $order;
    public $toemail;

    public function __construct($order, $toemail)
    {
        $this->order = $order;
        $this->toemail = $toemail;
    }

    public function handle()
    {
        if (app()->environment('local')) {
            $this->toemail =  'patelgaurav0754@gmail.com';
        }
        $mailIds = [
            $this->toemail,
            // 'hardik.narodiya@relconsystems.com',
            'drashtifaldu55@gmail.com'
        ];
        // Log::alert('Email:-' . $this->toemail);
        foreach ($mailIds as $email) {
            Mail::to($email)->queue(new OrderConfirmedMail($this->order));
        }

        // Mail::to($mailId)->send(new OrderConfirmedMail($this->order));

        // return $this->view('emails.test')
        //     ->from($address, $name)
        //     ->cc($address, $name)
        //     ->bcc($address, $name)
        //     ->replyTo($address, $name)
        //     ->subject($subject)
        //     ->with(['test_message' => $this->data['message']]);
    }
}
