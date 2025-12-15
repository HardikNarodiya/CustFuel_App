<?php

namespace App\Http\Controllers\API\MDU_App;

use App\Helper\EmailHelper;
use App\Http\Controllers\Controller;
use App\Mail\SendMail;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\CustomerDetails\Methods\CustomerDetailsInterface;
use App\ORM_Model\MDUMaster\Mdu_Master;
use App\ORM_Model\MDUMaster\Methods\MduMasterInterface;
use App\ORM_Model\MDUOrderMaster\Methods\MduOrdermasterInterface;
use App\ORM_Model\Users\Methods\UsersInterface;
use App\Tools\OtherTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redis;

class DriverAPIController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $countryRepo;
    private $customerRepo;
    private $userRepo;
    private $siteListRepo;
    private $siteAccessRepo;
    private $productListRepo;
    private $divisionListRepo;
    private $auditTrailsRepo;
    private $mduordermasterRepo;

    public function __construct(
        UsersInterface $usersInterface,
        CustomerDetailsInterface $customerDetailsInterface,
        AuditTrailsInterface $auditTrailsInterface,
        MduOrdermasterInterface $mduOrdermasterInterface
    ) {
        $this->userRepo = $usersInterface;
        $this->customerRepo = $customerDetailsInterface;
        $this->auditTrailsRepo = $auditTrailsInterface;
        $this->mduordermasterRepo = $mduOrdermasterInterface;
    }


    public function DriverEmailVerify(Request $request)
    {
        try {

            $validate = $request->validate([
                'email' => 'required'
            ], [
                'email.required' => 'Email is required.',
            ]);
            $params = $request->except('_method', '_token');
            $current_date = date('Y-m-d H:i:s');
            $otp = rand(1000, 9999);

            // Check if email exists in Mdu_Master For  Driver Email
            $Driver = Mdu_Master::where('DEmail', $params['email'])->first();

            if ($Driver) {
                // Email exists – update OTP
                $Driver->update([
                    'DOTP' => $otp,
                    // 'Modified_Date' => $current_date,
                ]);
                //send email of user otp 
                $otpsend = $this->SendOtpToCustomerEmail($Driver);

                return response($this->GenerateResponse(200, ['status' => 200, 'otp' => $otp, 'flag' => 1], '', true), 200);
            } else {
                return response($this->GenerateResponse(200, ['status' => 200, 'message' => 'No email found for driver', 'flag' => 0], '', true), 200);
            }

            // }
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Catch validation errors and return friendly response
            return response($this->GenerateResponse(422, null, $e->validator->errors()->first(), false), 422);
        } catch (\Exception $e) {
            // Catch other potential exceptions
            return response($this->GenerateResponse(500, null, 'Something went wrong: ' . $e->getMessage(), false), 500);
        }
    }

    public function DriverOTPVerify(Request $request)
    {
        try {
            $isfound = true;
            $validate = $request->validate([
                'email' => 'required',
                'otp' => 'required',
            ], [
                'email.required' => 'Email is required.',
                'otp.required' => 'OTP is required.',
            ]);
            $params = $request->except('_method', '_token');
            $current_date = date('Y-m-d H:i:s');

            // Check if email exists in Customer_Temp
            $driver = Mdu_Master::where('DEmail', $params['email'])->first();
            if ($driver) {
                if ($driver->DOTP == $params['otp']) {
                    $driverwithmdu = $driver->toArray();
                    return response($this->GenerateResponse(200, ['status' => 200, 'driverdata' => $driverwithmdu], '', true), 200);
                } else {
                    return response($this->GenerateResponse(442, [], 'OTP does not match.'), 442);
                }
            } else {
                return response($this->GenerateResponse(442, [], 'Driver not found wtih this email.'), 442);
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->StoreException($e);
            // Catch validation errors and return friendly response
            return response($this->GenerateResponse(422, null, $e->validator->errors()->first(), false), 422);
        } catch (\Exception $e) {
            $this->StoreException($e);
            // Catch other potential exceptions
            return response($this->GenerateResponse(500, null, 'Something went wrong: ' . $e->getMessage(), false), 500);
        }
    }

    //save Driver Lat-long in redis 
    public function SaveDriverLatLong(Request $request)
    {
        try {

            $validate = $request->validate([
                'email' => 'required'
            ], [
                'email.required' => 'Email is required.',
            ]);
            $params = $request->except('_method', '_token');

            // Check if email exists in Mdu_Master For  Driver Email
            $Driver = Mdu_Master::where('DEmail', $params['email'])->first();

            if ($Driver) {
                try {
                    //    KARANMDU_LATLONG_GJ06NM1234
                    $driverlatlong = 'KARANMDU_LATLONG_' . $Driver->Mdu_No; //Redis KEY
                    $params['mduno'] = $Driver->Mdu_No;
                    $value = json_encode($params);
                    if (Redis::ping()) {
                        Redis::set($driverlatlong, $value);
                        // Log::alert('KEY :- ' . $driverlatlong);
                        // Log::alert(Redis::get($driverlatlong));
                        return response($this->GenerateResponse(200, ['status' => 200, 'message' => 'Driver live location saved successfully'], '', true), 200);
                    }
                } catch (\Exception $e) {
                    // log the issue but do not stop flow
                    Log::error("Redis not available, unable to set: " . $e->getMessage(), [
                        'key'   => $driverlatlong,
                        'data'  => $params,
                    ]);
                    return response($this->GenerateResponse(500, null, 'Something went wrong: ' . $e->getMessage(), false), 500);
                }
            } else {
                return response($this->GenerateResponse(200, ['status' => 200, 'message' => 'No email found for driver'], '', true), 200);
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Catch validation errors and return friendly response
            return response($this->GenerateResponse(422, null, $e->validator->errors()->first(), false), 422);
        } catch (\Exception $e) {
            // Catch other potential exceptions
            return response($this->GenerateResponse(500, null, 'Something went wrong: ' . $e->getMessage(), false), 500);
        }
    }

    //Fetch last Pending Order of Driver Assign to that MDU
    public function FetchLastPendingOrder(Request $request)
    {
        try {
            $isfound = true;
            $validate = $request->validate([
                'email' => 'required'
            ], [
                'email.required' => 'Email is required.',
            ]);
            $params = $request->except('_method', '_token');

            // Check if email exists in Mdu_Master For  Driver Email
            $Driver = Mdu_Master::where('DEmail', $params['email'])->first();
            if ($Driver) {
                $message = '';
                //ord_flag = 0 pending ,1 completed, 2 cancel
                $pendingord = [];
                $driverdetails = $Driver->toArray();
                $pendingord = $this->mduordermasterRepo->FindPendingOrdersForDriver($driverdetails, $isfound);
                if ($pendingord == null) {
                    return response($this->GenerateResponse(200, [], "No Order Found"), 200);
                }
            }
            return response()->json($this->GenerateResponse(200, ['status' => 200, 'pendingorders' => $pendingord], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }



    //Set static function to send otp
    public static function SendOtpToCustomerEmail($data)
    {
        //send email of user id and password 
        try {
            // $email = $data->DEmail;
            // $email = 'drashtifaldu55@gmail.com';
            // $email = 'hardik.narodiya@relconsystems.com';
            // $title = 'Login OTP';
            // $customer_details = ['email' => $email];
            // $template = 'emails.customerapp.customerotp';
            $maildatarray = [
                'Email' => $data->DEmail,
                'OTP' => $data->DOTP,
            ];
            //send mail for mdu customer login
            // $sendmail = Mail::to($email)->send(new SendMail($title, $customer_details, $maildatarray,  $template));

            $type = 2; // mdu customer login
            $ExecuteEmail = EmailHelper::SendEmaildata($type, $maildatarray);
        } catch (Exception $e) {
            Log::error('Failed to send OTP email: ' . $e->getMessage());
        }
    }
}
