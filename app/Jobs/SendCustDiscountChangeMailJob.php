<?php

namespace App\Jobs;

use App\Mail\CustomerDiscountChangeMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendCustDiscountChangeMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */

    public $customerMailDetails;
    public $priceDiscount;

    public function __construct($customerMailDetails, $PriceDiscount)
    {
        $this->customerMailDetails = $customerMailDetails;
        $this->priceDiscount = $PriceDiscount;
    }
    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        foreach ($this->customerMailDetails as $index => $customer) {
            if (!empty($customer['Email'])) {
                if (app()->environment('local')) {
                    $customer['Email'] =  'patelgaurav0754@gmail.com';
                }
                // Find discount details for this customer
                $matchedDiscounts = array_filter($this->priceDiscount, function ($discount) use ($customer) {
                    return $discount['Customer_No'] === $customer['Customer_No'];
                });

                if (!empty($matchedDiscounts)) {
                    if ($index == 0) {
                        $mailData = array_values($matchedDiscounts); // reset array keys
                        Mail::to($customer['Email'])->queue(new CustomerDiscountChangeMail($mailData));
                    }
                }
            }
        }
    }
}
