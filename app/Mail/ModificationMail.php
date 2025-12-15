<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ModificationMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $modification;
    public $flag;

    public function __construct($modification, $flag)
    {
        $this->modification = $modification;
        $this->flag = $flag;
    }

    public function build()
    {
        return $this->subject('Modification Details')
            ->markdown('emails.modification.emailmodificationdone')
            ->with(['data' => $this->modification, 'flag' => $this->flag]);
    }
}
