<?php

namespace App\Http\Controllers\Auth;

use App\Helper\EmailHelper;
use App\Http\Controllers\Controller;
use App\Jobs\SendMailForPasswordForgotJob;
use App\ORM_Model\Currency\Currency;
use App\ORM_Model\CustomerDetails\Customer_Details;
use App\ORM_Model\SiteAccess\Methods\SiteAccessInterface;
use App\ORM_Model\CustomerDetails\Methods\CustomerDetailsInterface;
use App\ORM_Model\DivisionList\Methods\DivisionListInterface;
use App\ORM_Model\ParaConfig\Para_Config;
use App\ORM_Model\Users\Methods\UsersInterface;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Tymon\JWTAuth\Facades\JWTAuth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;
    private $customerRepo;
    private $siteAccessRepo;
    private $divisionListRepo;
    private $userRepo;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */

    public function __construct(
        CustomerDetailsInterface $customerDetailsInterface,
        SiteAccessInterface $siteAccessInterface,
        DivisionListInterface $divisionListInterface,
        UsersInterface $userInterface
    ) {
        $this->customerRepo = $customerDetailsInterface;
        $this->siteAccessRepo = $siteAccessInterface;
        $this->divisionListRepo = $divisionListInterface;
        $this->userRepo = $userInterface;
    }

    public function viewlogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $this->validateLogin($request);

        // If the class is using the ThrottlesLogins trait, we can automatically throttle
        // the login attempts for this application. We'll key this by the username and
        // the IP address of the client making these requests into this application.
        if (
            method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)
        ) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        if ($this->attemptLogin($request)) {
            $user = Auth::guard('admin')->user();
            Session::put('User', $user);

            $user = Session::get('User');
            //    dd($user);        

            $token = JWTAuth::fromUser($user);
            session(['access_token' => $token]);

            // Check if Role_Id is 5(Customer)
            if ($user->Role_Id == 5) {

                $cust_no = $user->Login_Id;
                //find Customer_name From Table to show in customer login
                // $UserDetails  = Customer_Details::where('Customer_No', $cust_no)->select('Customer_Name')->first()->toArray();
                // Session::put('Customer_Name', $UserDetails['Customer_Name']);

                // Step 1: Get customer details
                $UserDetails = Customer_Details::where('Customer_No', $cust_no)
                    ->select('Customer_Name', 'Payment_Currency')
                    ->first();

                if ($UserDetails) {
                    // Step 2: Get currency type from Para_Config table
                    $currencyType = Currency::where('Module', 'MoneyExchange')
                        ->where('id', $UserDetails->Payment_Currency)
                        ->first();
                    // ->value('Para_Text','Para_Value');

                    Session::put('Customer_Name', $UserDetails['Customer_Name']);

                    if ($currencyType != null) {
                        // Step 3: Store payment values in session
                        Session::put('payment', [
                            'Customer_Name' => $UserDetails->Customer_Name,
                            'Payment_Currency' => $UserDetails->Payment_Currency,
                            'Payment_CurrencyType' => $currencyType->Currencytype,
                            'ExchangeRate' => $currencyType->Currencyvalue,
                        ]);
                    }
                }

                $isfound = false;

                $CustomerDetails = $this->customerRepo->customerdetails($cust_no, $isfound);
                Session::put('Payment_Currency', $CustomerDetails[0]['Payment_Currency']);
                if ($CustomerDetails && isset($CustomerDetails[0]['Status']) && $CustomerDetails[0]['Status'] == 'Active') {
                    // Allow login
                } else {
                    // Deny login and show message
                    $this->incrementLoginAttempts($request);
                    return $this->sendCustomerLoginResponse($request);
                }
            }

            // Check if New Register Form User is 9(Register Form)
            if ($user->Role_Id == 9) {
                if ($user->Role_Id == 9) {
                    // Allow login
                    return $this->sendLoginResponse($request);
                } else {
                    // Deny login and show message
                    $this->incrementLoginAttempts($request);
                    return $this->sendCustomerLoginResponse($request);
                }
            }

            if ($user->Role_Id == 1) {
                Session::put('site_access', 'All');
                Session::put('division_access', 'All');
            } else {
                $siteAccess = $this->siteAccessRepo->GetSiteAccessList($user->id);
                if (count($siteAccess) == 0) {
                    if ($this->attemptLogin($request)) {
                        $user = Auth::guard('admin')->user();
                        if ($user->Role_Id == 1) {
                        } else {
                            $this->incrementLoginAttempts($request);
                            return $this->sendSitePermissionLoginResponse($request);
                        }
                    }
                } else {
                    $siteidArray = [];
                    $sitelist = '';
                    for ($i = 0; $i < count($siteAccess); $i++) {
                        $siteidArray[] = $siteAccess[$i]['Sid'];
                        $sitelist .= $siteAccess[$i]['Sid'] . ',';
                    }
                    $sitelist = substr($sitelist, 0, -1);
                    Session::put('site_access', $sitelist);
                    $FindDivision = $this->divisionListRepo->FindDistinctDivision($siteidArray);
                    $Division = implode(',', $FindDivision);
                    Session::put('division_access', $Division);
                }
            }
            // $site_access = Session::get('site_access');
            return $this->sendLoginResponse($request);
        }

        // If the login attempt was unsuccessful we will increment the number of attempts
        // to login and redirect the user back to the login form. Of course, when this
        // user surpasses their maximum number of attempts they will get locked out.
        $this->incrementLoginAttempts($request);
        return $this->sendFailedLoginResponse($request);
    }

    /**
     * Get the login username to be used by the controller.
     *
     * @return string
     */
    public function username()
    {
        return 'Login_Id';
    }

    /**
     * Get the guard to be used during authentication.
     *
     * @return \Illuminate\Contracts\Auth\StatefulGuard
     */
    protected function guard()
    {
        return Auth::guard('admin');
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // private $siteAccessRepo;
    // public function __construct(SiteAccessInterface $siteAccessInterface)
    // {
    //     // $this->middleware('guest')->except('logout');
    //     $this->siteAccessRepo = $siteAccessInterface;
    // }

    public function logout(Request $request)
    {
        $this->guard('admin')->logout();

        $request->session()->invalidate();

        return $this->loggedOut($request) ?: redirect('/login');
    }


    public function sendmailforgotpassword(Request $request)
    {
        $isfound = true;
        $findby = [
            'Login_Id' =>  $request->input('Login_Id')
        ];
        // Check if Login_Id is provided
        if (empty($findby['Login_Id'])) {
            return redirect('/login')->with('error', 'Username is required to reset password.');
        }
        $user = $this->userRepo->FindFirstByArgument($findby, $isfound);
        if (!$user) {
            return redirect('/login')->with('error', 'User not found.');
        } else if (empty($user['Email'])) {
            return redirect('/login')->with('error', 'Email is not found! Please contact to admin.');
        }
        if ($user['Email'] != null) {
            // dispatch(new SendMailForPasswordForgotJob($user));

            $type = 3; // For Password Forget Mail
            $ExecuteEmail = EmailHelper::SendEmaildata($type, $user);
        }
        return redirect('/login')->with('success', 'Password sent to your registered email.');
    }
}
