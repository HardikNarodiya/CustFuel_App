<?php

namespace App\Jobs;

use App\Mail\SendCommonMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendCommonMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    protected $customers;
    protected $toemail;
    public function __construct($customers, $toemail)
    {
        $this->customers = $customers;
        $this->toemail = $toemail;
    }

    /**
     * Execute the job.
     *
     * @return void
     */

    public function handle()
    {
        $skipEmails = [
            // 'gawuclencia@gmail.com', //add mails you want to skip it.
        ];

        foreach ($this->customers as $customer) {
            if (!empty($customer['Email'])) {
                if (app()->environment('local')) {
                    $email =  'patelgaurav0754@gmail.com';
                }
                // $email = 'patelgaurav8057@gmail.com';
                $email = $customer['Email'] ?? null;
                Log::info("Mail to: {$email}");

                // Skip empty or invalid emails
                if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    Log::warning("Skipped invalid or missing email for customer: " . json_encode($customer));
                    continue;
                }

                // Skip specific emails
                if (in_array($email, $skipEmails)) {
                    Log::info("Skipped blacklisted email: {$email}");
                    continue;
                }

                try {
                    Mail::to($email)->queue(new SendCommonMail([$customer])); // Send only that customer data
                    Log::info("Mail queued successfully to: {$email}");
                } catch (\Exception $e) {
                    Log::error("Failed to queue mail to {$email}. Error: " . $e->getMessage());
                }
            }
        }
    }
}
