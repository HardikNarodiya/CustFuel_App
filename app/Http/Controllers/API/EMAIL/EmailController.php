<?php

namespace App\Http\Controllers\API\EMAIL;

use App\Http\Controllers\Controller;
use App\Jobs\SendMailForPasswordForgotJob;
use App\Jobs\SendOrderConfirmationMail;
use App\Mail\CustomerPriceChangeMail;
use App\Mail\DiscountPriceCheckMail;
use App\Mail\SendMail;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Tools\OtherTrait;
use Illuminate\Support\Facades\Mail;

class EmailController extends Controller
{

    use OtherTrait;
    //This is for Email send from Karanhos to Karanuat project live project 
    // where request send from karanhos to karanuat to send email (because there is not working Email send port in KaranHos server(209.38.121.52))

    //We just need to this page add in Karanuat project to work email 
    public function GetEmailData(Request $request)
    {
        try {

            $params = $request->except('_method', '_token');

            if (array_key_exists('type', $params)) {
                if ($params['type'] == 1) { // create order mail
                    if (array_key_exists('toemail', $params)) {
                        $toemail = $params['toemail'];
                    }
                    if (array_key_exists('maildata', $params)) {
                        $maildatarray = $params['maildata'];
                    }
                    if ($toemail && $maildatarray) {
                        dispatch(new SendOrderConfirmationMail($maildatarray, $toemail));
                    }
                }
                if ($params['type'] == 2) { //mdu customer login
                    $email = $params['Email'];
                    // $email = 'drashtifaldu55@gmail.com';
                    // $email = 'hardik.narodiya@relconsystems.com';
                    $title = 'Login OTP';
                    $customer_details = ['email' => ''];
                    $template = 'emails.customerapp.customerotp';
                    $maildatarray = [
                        'email' => $params['Email'],
                        'otp' => $params['OTP'],
                    ];
                    //send mail for mdu customer login
                    $sendmail = Mail::to($email)->send(new SendMail($title, $customer_details, $maildatarray,  $template));
                }

                if ($params['type'] == 3) { //Forget password email
                    $user = $params;
                    if ($user) {
                        dispatch(new SendMailForPasswordForgotJob($user));
                    }
                }

                //NOT WORKING ERROR IN SENDING MAIL IN BLADE PAGE
                // if ($params['type'] == 4) { // Price Approve Mail 
                //     $customerMailDetails = $params['customerMailDetails'];
                //     $priceDiscount = $params['Price_Discount'];

                //     foreach ($customerMailDetails as $index => $customer) {
                //         if (!empty($customer['Email'])) {
                //             if (app()->environment('local')) {
                //                 $customer['Email'] =  'patelgaurav0754@gmail.com';
                //             }
                //             // Find discount details for this customer
                //             $matchedDiscounts = array_filter($priceDiscount, function ($discount) use ($customer) {
                //                 return $discount['Customer_No'] === $customer['Customer_No'];
                //             });

                //             if (!empty($matchedDiscounts)) {
                //                 if ($index == 0) {
                //                     $mailData = array_values($matchedDiscounts); // reset array keys
                //                     Mail::to($customer['Email'])->queue(new CustomerPriceChangeMail($mailData));
                //                 }
                //             }
                //         }
                //     }
                // }

                // Works in 2 places 
                //1] Create Regular Customer
                //2] Create MDU Customer After Approve - Web AND App
                if ($params['type'] == 5) { //Create New Customer Mail -> Mail of Login Id, Password
                    $email = $params['email'];
                    $title = $params['title'];
                    $customer_details = $params['customer_details'];
                    $maildatarray = $params['maildatarray'];
                    $template = $params['template'];

                    $sendmail = Mail::to($email)->send(new SendMail($title, $customer_details, $maildatarray, $template));
                }

                //This is For Internal use purpuse(only for relcon)(27082025)(Gaurav)
                if ($params['type'] == 6) {
                    $emails = $params['emails'];
                    $title = 'Customer Discount Check';
                    $maildatarray = $params['finalarray'];
                    $template = $params['template'];

                    foreach ($emails as $email) {
                        $sendmail = Mail::to($email)->send(new DiscountPriceCheckMail($title, $maildatarray, $template));
                    }
                }
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
