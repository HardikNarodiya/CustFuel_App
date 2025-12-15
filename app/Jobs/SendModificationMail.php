<?php

namespace App\Jobs;

use App\Mail\ModificationMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendModificationMail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public $array_modification;
    public $toemail;
    public $flag;

    public function __construct($array_modification, $toemail, $flag)
    {
        $this->array_modification = $array_modification;
        $this->toemail = $toemail;
        $this->flag = $flag;
    }

    public function handle()
    {
        if (app()->environment('local')) {
            $this->toemail =  'patelgaurav0754@gmail.com';
        }
        $mailIds = [
            $this->toemail
        ];
        foreach ($mailIds as $email) {
            Mail::to($email)->queue(new ModificationMail($this->array_modification, $this->flag));
        }
    }
}
