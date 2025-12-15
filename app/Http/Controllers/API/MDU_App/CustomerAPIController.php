<?php

namespace App\Http\Controllers\API\MDU_App;

use App\Helper\EmailHelper;
use App\Http\Controllers\Controller;
use App\Mail\SendMail;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\CustomerDetails\Customer_Details;
use App\ORM_Model\CustomerDetails\Methods\CustomerDetailsInterface;
use App\ORM_Model\CustomerTemp\Customer_Temp;
use App\ORM_Model\Users\Methods\UsersInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redis;

class CustomerAPIController extends Controller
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

    public function __construct(
        UsersInterface $usersInterface,
        CustomerDetailsInterface $customerDetailsInterface,
        AuditTrailsInterface $auditTrailsInterface
    ) {
        $this->userRepo = $usersInterface;
        $this->customerRepo = $customerDetailsInterface;
        $this->auditTrailsRepo = $auditTrailsInterface;
    }

    public function CustomerEmailVerify(Request $request)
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

            // Check if email exists in Customer_Temp
            $customer = Customer_Temp::where('Email', $params['email'])->first();

            if ($customer) {
                // Email exists – update OTP
                $customer->update([
                    'OTP' => $otp,
                    'Modified_Date' => $current_date,
                ]);
                //send email of user otp 
                $otpsend = $this->SendOtpToCustomerEmail($customer);

                return response($this->GenerateResponse(200, ['status' => 200, 'otp' => $otp], '', true), 200);
            } else {

                // Email does not exist – create new record
                $customer = Customer_Temp::create([
                    'Email' => $params['email'],
                    'Isapprove' => 0,
                    'Cust_Json1' => json_encode($params),
                    'OTP' => $otp,
                    'Cust_Type' => 'APP',
                    'Create_By' => 'API',
                    'Create_Date' => $current_date,
                ]);
                //send email of user otp 
                $otpsend = $this->SendOtpToCustomerEmail($customer);

                return response($this->GenerateResponse(200, ['status' => 200, 'otp' => $otp], '', true), 200);
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Catch validation errors and return friendly response
            return response($this->GenerateResponse(422, null, $e->validator->errors()->first(), false), 422);
        } catch (\Exception $e) {
            // Catch other potential exceptions
            return response($this->GenerateResponse(500, null, 'Something went wrong: ' . $e->getMessage(), false), 500);
        }
    }

    public function CustomerOTPVerify(Request $request)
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
            $customer = Customer_Temp::where('Email', $params['email'])->first();
            if ($customer) {
                if ($customer->OTP == $params['otp']) {
                    //Find if Customer Admin Approve
                    $findAppCust = ['Email' => $params['email']];
                    $IscustomerFound = $this->customerRepo->FindFirstByArgument($findAppCust, $isfound);
                    if ($IscustomerFound) {
                        return response($this->GenerateResponse(200, ['status' => 200, 'isapprove' => $customer->Isapprove, 'custid' => $IscustomerFound['id'], 'customerno' => $IscustomerFound['Customer_No'], 'email' => $IscustomerFound['Email']], '', true), 200);
                    }
                    return response($this->GenerateResponse(200, ['status' => 200, 'isapprove' => $customer->Isapprove], '', true), 200);
                } else {
                    return response($this->GenerateResponse(442, [], 'OTP does not match.'), 442);
                }
            } else {
                return response($this->GenerateResponse(442, [], 'Customer not found wtih this email.'), 442);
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


    public function CustomerRegistraion(Request $request)
    {

        try {
            $validate = $request->validate([
                'email' => 'required',
            ], [
                'email.required' => 'Email is required.'
            ]);

            $params = $request->except('_method', '_token');
            $current_date = date('Y-m-d H:i:s');
            $otp = rand(1000, 9999);

            // Check if email exists in Customer_Temp
            $customer = Customer_Temp::where('Email', $params['email'])->first();

            if ($customer) {
                $customer->update([
                    'Name' => $params['name'],
                    'Isapprove' => 1, //registration_done
                    'Mobile_No' => $params['phone'],
                    'Cust_Json1' => json_encode($params),
                    'Modified_Date' => $current_date,
                ]);
                return response($this->GenerateResponse(200, ['status' => 200, 'otp' => $otp], '', true), 200);
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->StoreException($e);
            return response($this->GenerateResponse(422, null, $e->validator->errors()->first(), false), 422);
        } catch (Exception $ex) {
            $this->StoreException($ex);
            $message = $ex->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Fetch Customer Profile
    public function FetchCustomerProfile(Request $request)
    {
        try {
            $isfound = true;
            $customer = [];
            $validate = $request->validate([
                'custid' => 'required',
            ], [
                'custid.required' => 'Cust Id is required.'
            ]);
            $params = $request->except('_method', '_token');

            $customer = $this->customerRepo->FetchCustomerDetailsforApp($params['custid'], $isfound);
            if ($customer) {
                return response($this->GenerateResponse(200, ['status' => 200, 'customer_profile' => $customer], '', true), 200);
            } else {
                return response($this->GenerateResponse(400, ['status' => 404, 'customer_profile' => $customer, 'message' => 'No Customer found'], '', true), 400);
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->StoreException($e);
            return response($this->GenerateResponse(422, null, $e->validator->errors()->first(), false), 422);
        } catch (Exception $ex) {
            $this->StoreException($ex);
            $message = $ex->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Fetch Wallet Amount
    public function FetchWalletAmount(Request $request)
    {
        try {
            $isfound = true;
            $customer = [];
            $validate = $request->validate([
                'custid' => 'required',
            ], [
                'custid.required' => 'Cust Id is required.'
            ]);
            $params = $request->except('_method', '_token');

            $customer = $this->customerRepo->FetchCustomerWalletforApp($params['custid'], $isfound);
            if ($customer) {
                return response($this->GenerateResponse(200, ['status' => 200, 'customer_wallet' => $customer], '', true), 200);
            } else {
                return response($this->GenerateResponse(400, ['status' => 404, 'customer_wallet' => $customer, 'message' => 'No Customer found'], '', true), 400);
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->StoreException($e);
            return response($this->GenerateResponse(422, null, $e->validator->errors()->first(), false), 422);
        } catch (Exception $ex) {
            $this->StoreException($ex);
            $message = $ex->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //fetch MDU(Driver) Latlong  from Redis
    public function FetchMDULiveLatLong(Request $request)
    {
        try {
            $isfound = true;
            $validate = $request->validate([
                'custid' => 'required',
                'mduno' => 'required',
            ], [
                'custid.required' => 'Cusid is required.',
                'mduno.required' => 'MDU is required.',
            ]);
            $params = $request->except('_method', '_token');
            $current_date = date('Y-m-d H:i:s');

            // Check if email exists in Customer_Temp
            $customer = Customer_Details::where('id', $params['custid'])->first();
            if ($customer) {
                try {
                    $mdulatlong = 'KARANMDU_LATLONG_' . $params['mduno']; //Redis KEY                    
                    if (Redis::ping()) {
                        $mdulivelatlong = Redis::get($mdulatlong);
                        if ($mdulivelatlong) {
                            $mdulivelatlong = json_decode($mdulivelatlong, true);
                            $mdulivelatlong['latitude'] = (float) $mdulivelatlong['latitude'];
                            $mdulivelatlong['longitude'] = (float)$mdulivelatlong['longitude'];
                            // Log::alert(Redis::get($driverlatlong));
                            return response($this->GenerateResponse(200, ['status' => 200, 'mdulatlong' => $mdulivelatlong], '', true), 200);
                        }
                        return response($this->GenerateResponse(200, ['status' => 200, 'mdulatlong' => $mdulivelatlong], '', true), 200);
                    }
                } catch (\Exception $e) {
                    // log the issue but do not stop flow
                    Log::error("Redis not available, unable to get: " . $e->getMessage(), [
                        'key'   => $mdulatlong
                    ]);
                    return response($this->GenerateResponse(500, null, 'Something went wrong: ' . $e->getMessage(), false), 500);
                }
            } else {
                return response($this->GenerateResponse(442, [], 'Customer not found wtih this id.'), 442);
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

    //Set static function to send otp
    public static function SendOtpToCustomerEmail($data)
    {
        //send email of user id and password 
        try {
            // $email = $data->Email;
            // // $email = 'drashtifaldu55@gmail.com';
            // // $email = 'hardik.narodiya@relconsystems.com';
            // $title = 'Login OTP';
            // $customer_details = ['email' => ''];
            // $template = 'emails.customerapp.customerotp';
            // $maildatarray = [
            //     'email' => $data->Email,
            //     'otp' => $data->OTP,
            // ];
            // //send mail for mdu customer login
            // $sendmail = Mail::to($email)->send(new SendMail($title, $customer_details, $maildatarray,  $template));

            $type = 2; // mdu customer login
            $ExecuteEmail = EmailHelper::SendEmaildata($type, $data);
        } catch (Exception $e) {
            Log::error('Failed to send OTP email: ' . $e->getMessage());
        }
    }
}
