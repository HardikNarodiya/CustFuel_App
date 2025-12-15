<?php

namespace App\Jobs;

use App\Mail\SendPasswordForgotMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendMailForPasswordForgotJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */

    public $user;

    public function __construct($user)
    {
        $this->user = $user;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // config(['app.url' => 'https://karanuat.relconsystems.com/']);
        // Mail::to($user['Email'])->queue(new SendPasswordForgotMail($user));

        Mail::to($this->user['Email'])->queue(new SendPasswordForgotMail($this->user));
    }
}
