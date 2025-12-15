<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\ORM_Model\CustomerDetails\Methods\CustomerDetailsInterface;
use App\ORM_Model\OrderMaster\Methods\OrderMasterInterface;
use App\ORM_Model\ProductList\Methods\ProductListInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\VehicleDetails\Methods\VehicleDetailsInterface;
use App\Helper\OrderNumberHelper;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMail;
use App\Helper\APIHelper;
use App\Helper\DateTimeHelper;
use App\Helper\EmailHelper;
use App\Helper\SessionHelper;
use App\Jobs\SendOrderConfirmationMail;
use App\Jobs\SendWhatsAppMessageJob;
use App\Services\OrderNoService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{


    use OtherTrait;
    private $issuccess = true;
    private $ordermasterRepo;
    private $customerRepo;
    private $vehiclemasterRepo;
    private $productListRepo;
    private $siteListRepo;
    private $vehicleDetailsRepo;
    private $auditTrailsRepo;
    public function __construct(
        OrderMasterInterface $orderMasterInterface,
        CustomerDetailsInterface $customerDetailsInterface,
        ProductListInterface $productListInterface,
        SiteListInterface $siteListInterface,
        VehicleDetailsInterface $vehicleDetailsInterface,
        AuditTrailsInterface $auditTrailsInterface
    ) {
        $this->ordermasterRepo = $orderMasterInterface;
        $this->customerRepo = $customerDetailsInterface;
        $this->productListRepo = $productListInterface;
        $this->siteListRepo = $siteListInterface;
        $this->vehicleDetailsRepo =  $vehicleDetailsInterface;
        $this->auditTrailsRepo = $auditTrailsInterface;
    }


    //Get customer list For Manual Order
    public function GetCustomerlist()
    {
        try {
            $isfound = true;
            $user = Auth::guard('admin')->user();
            // $userrole = $user->Role_Id;
            $sitelist = SessionHelper::GetSiteaccess();
            $divisionlist = SessionHelper::GetDivisionaccess(); //Work as country
            // $customer = $this->customerRepo->GetCustomer($isfound);

            $customer = $this->customerRepo->GetCustlistForVehicle($divisionlist, $isfound);

            if ($customer === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }

            $sites = $this->siteListRepo->Select($sitelist, $isfound);
            if ($sites === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            $sitesforddl = [];
            if (count($sites) > 0) {
                foreach ($sites as $val) {
                    $sitesforddl[] = [
                        'Site_Id' => $val['Site_Id'],
                        'Site_Name' => $val['Site_Id'] . ' - ' . $val['Site_Name'],
                        'RoName' => $val['Site_Name'],
                    ];
                }
            }
            $ordlist = $this->ordermasterRepo->GetOrdlistForAdmin($isfound);

            return response()->json($this->GenerateResponse(200, ['customer' => $customer, 'sitelist' => $sitesforddl, 'orderlist' => $ordlist, 'UserRole' => $user], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    public function GetCustomerlistForVehicle()
    {
        try {
            $isfound = true;
            $userrole = Auth::guard('admin')->user();
            $divisionlist = SessionHelper::GetDivisionaccess(); //Work as country
            $cust = $this->customerRepo->GetCustlistForVehicle($divisionlist, $isfound);
            $custforddl = [];
            if (count($cust) > 0) {
                foreach ($cust as $val) {
                    $custforddl[] = [
                        'Cust_Id' => $val['Cust_Id'],
                        'Customer_No' => $val['Customer_No'],
                        'Customer_Name' => $val['Customer_No'] . ' - ' . $val['Customer_Name']
                    ];
                }
            }

            return response()->json($this->GenerateResponse(200, ['customerlist' => $custforddl, 'UserRole' => $userrole], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Fetch customer site list for order(it is for admin when admin user select customer)(and customer login has different process and it's working)
    public function GetCustomerSitelistForOrder($cusid)
    {
        try {
            $isfound = true;
            $sitesforddl = [];
            $finddata = ['id' => $cusid];
            $customer  = $this->customerRepo->FindFirstByArgument($finddata, $isfound);
            if ($customer) {
                if ($customer['Sid'] != null) {
                    $sitelist = explode(',', $customer['Sid']);
                }
                $sites = $this->siteListRepo->Select($sitelist, $isfound);
                if ($sites === null || !$isfound) {
                    throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
                }
                if (count($sites) > 0) {
                    foreach ($sites as $val) {
                        $sitesforddl[] = [
                            'Site_Id' => $val['Site_Id'],
                            'Site_Name' => $val['Site_Id'] . ' - ' . $val['Site_Name'],
                            'RoName' => $val['Site_Name'],
                        ];
                    }
                }
            }
            return response()->json($this->GenerateResponse(200, ['sitelist' => $sitesforddl], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function GetVehicleSummary()
    {
        try {
            $isfound = true;
            $VehicleList = [];
            $divisionlist = SessionHelper::GetDivisionaccess(); //Work as country
            $VehicleList = $this->vehicleDetailsRepo->GetVehicleList($divisionlist, $isfound);

            return response()->json($this->GenerateResponse(200, ['VehicleList' => $VehicleList], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //fetch vehicle list by cust
    public function GetVehicleByCustId($custid)
    {
        try {
            $isfound = true;
            $vehicles = [];
            $vehicles  = $this->vehicleDetailsRepo->getVehicleByCustId($custid, $isfound);

            return response()->json($this->GenerateResponse(200, ['VehicleList' => $vehicles], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //fetch driver info by vehicle id (this is use in update vehicle in update order)
    public function GetDriverByVehicleId($vehicleid)
    {
        try {
            $isfound = true;
            $driver = [];
            $driver  = $this->vehicleDetailsRepo->getDriverByVehicleId($vehicleid, $isfound);

            return response()->json($this->GenerateResponse(200, ['DriverInfo' => $driver], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    //For use in Create order
    public function GetDriverByVehicle(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $driver = [];
            // $driver  = $this->vehicleDetailsRepo->getDriverByVehicleId($vehicleid, $isfound);
            //Logic modified they want all driver list of certain customer
            $driver  = $this->vehicleDetailsRepo->getDriverByCustId($params, $isfound);

            return response()->json($this->GenerateResponse(200, ['DriverInfo' => $driver], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //fetch order limit 
    public function GetOrderLimitByCusid(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');

            $cusid = $params['cus']['Cust_Id'];
            $orderlimit = $this->customerRepo->GetOrderLimitByCusid($cusid, $isfound);
            $totallimit = 0;
            if (count($orderlimit) > 0) {
                $totallimit = $orderlimit[0]['Opening_Balance'] + $orderlimit[0]['Customer_Amount'];
            }
            return response()->json($this->GenerateResponse(200, ['totallimit' => $totallimit], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function GetCustPriceAmt(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');

            $price = $this->customerRepo->GetCustPrice($params, $isfound);
            $custprice = '';
            // $qty = $params['Qty'];
            if (count($price) > 0) {
                $custprice = $price[0]->cust_price;
                // $cust_amt = $custprice * $qty;
                // $cust_amt = number_format($cust_amt, 2, '.', '');

                // return response()->json($this->GenerateResponse(200, ['customer_price' => $custprice, 'custoner_amt' => $cust_amt], '', true), 200);
                return response()->json($this->GenerateResponse(200, ['customer_price' => $custprice], '', true), 200);
            } else {
                return response($this->GenerateResponse(400, [], 'Customer Price Not Found'), 400);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //create order 
    public function CreateCustomerOrder(Request $request)
    {
        try {
            DB::beginTransaction();
            $issaved = true;
            $isreturn = true;
            $issuccess = true;
            $isfound = true;
            $params = $request->except('_method', '_token');
            $current_date = DateTimeHelper::ZambiaDateTime();
            $user = Auth::guard('admin')->user();
            $params1 = [];
            $maildatarray = [];

            //find pending amount 
            if (array_key_exists('tempData', $params)) {
                $cusid = $params['tempData'][0]['cus']['Cust_Id'];
                $product = $params['tempData'][0]['Product'];
                $siteid = $params['tempData'][0]['Site_Id'];
                $qty =  $params['tempData'][0]['Qty'];
                $noofvehicles = count($params['tempData']);
                $totallimit = $params['tempData'][0]['Orderlimit'];
            }
            $pendamt = 0;
            $pendingamt = $this->ordermasterRepo->GetPendingAmtByCus($cusid, $isfound);
            if (count($pendingamt) > 0) {
                $pendamt = $pendingamt[0]['sum'];
            }

            //find price for fining order amount 
            $data = [];
            $data['Site_Id'] = $siteid;
            $data['Cust_Id'] = $cusid;
            $data['Product'] = $product;
            $price = $this->customerRepo->GetCustPrice($data, $isfound);
            if (count($price) > 0) {
                $custprice  =  $price[0]->cust_price; // result with stdclass
            } else {
                return response($this->GenerateResponse(442, [], 'Customer Price Is Not Available'), 442);
            }
            if ($custprice == 0) {
                return response($this->GenerateResponse(442, [], 'Cannot Create An Order For A Customer With A Price Of Zero!'), 442);
            }

            //Check before Create Order That(order amount should be less or equal than 
            // (Customer_Amount >= (Pending_Ord_Amt + Current_Ord_Amt))

            //if condition validate then order should be create otherwise throw warning....

            $orderamt = $qty * $custprice * $noofvehicles;

            $totalamount = $pendamt + $orderamt;

            if ($totallimit >= $totalamount) {
                $cus_amount = $qty * $custprice;
                if ($cus_amount > 0) {
                    for ($i = 0; $i < count($params['tempData']); $i++) {
                        $params1 = $params['tempData'][$i];
                        $params1['Cust_Id'] = $params1['cus']['Cust_Id'];
                        $params1['Cust_Price'] = $custprice;
                        $customer_no = $params1['cus']['Customer_No'];
                        $cusdata = explode('-', $params['tempData'][$i]['cus']['Customer_Name']);
                        $custname = $cusdata[1];
                        unset($params1['cus']);
                        $params1['User_Id'] =  $user['id'];
                        $params1['Create_By'] =  $user['Login_Id'];
                        $params1['Create_Date'] =  $current_date;
                        $params1['Amount'] = $cus_amount;
                        $params1['Authorize_No'] = '';
                        if ($user['Role_Id'] === 7 && $user['User_Type'] === 7) {
                            //if User is Authorize Person then set Mobile_no for WP MSG
                            $params1['Authorize_No'] = $user['Mobile_No'];
                        }

                        $otp = rand(100000, 999999);
                        $params1['OTP'] = $otp;

                        if (array_key_exists("Site_Id", $params1)) {
                            $sitecode = $params1['Site_Id'];
                            $site = $this->siteListRepo->FindByROCode($sitecode, $issuccess);
                            if (count($site) > 0) {
                                $params1['Sid'] = $site['id'];
                            }
                        }

                        $custid = $params1['Cust_Id'];
                        $prevcustomer = [];
                        $isfound = true;
                        // $prevcustomer = $this->ordermasterRepo->SelectLastorderByCustomer($custid, $isfound);
                        // if (count($prevcustomer) > 0) {
                        //     $lastorderno = $prevcustomer['Order_No'];
                        // } else {
                        //     $lastorderno = '';
                        // }
                        // // Generate the Customer_No using the CustomerHelper
                        // $generatedorderNo = OrderNumberHelper::GenrateOrderNo($customer_no, $lastorderno);


                        //----------------New Logic Implement For Uniuqe Order_No------------------------------------------

                        //+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++ 
                        //Order no generate with new method
                        $orderno = OrderNoService::OrderNoGenerate($custid, $customer_no);

                        //+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++ 

                        // $params1['Order_No'] = $generatedorderNo;
                        $params1['Order_No'] = $orderno;
                        $params1['Cust_Name'] = $custname;
                        $maildatarray[] = $params1;
                        if ($cus_amount == 0) {
                            $jsonparams =  json_encode($params1);
                            // ********************************************************************************************************************************
                            //for Log Print and verify....(09042025)
                            // ********************************************************************************************************************************
                            $message = "\n=======================*NewOrderCreate(" . $params1['Order_No'] . ")*==========================================================\n\n";
                            $message .= 'NewOrderCreate_ ' . $jsonparams . "\n";
                            $message .= "\n==============================================================================================================================\n\n";
                            Log::alert($message);
                            // ********************************************************************************************************************************
                        }
                        $save = $this->ordermasterRepo->Save($params1, $issaved, $isreturn);
                        if (!$issaved) {
                            return response($this->GenerateResponse(442, [], 'Error While Order Save'), 442);
                        }
                    }
                } else {
                    return response($this->GenerateResponse(442, [], 'You cannot create an order as the amount zero.'), 442);
                }
            } else {
                return response($this->GenerateResponse(442, [], 'You cannot create an order as the amount is greater than the limit.'), 442);
            }
            $isfound = true;
            $custdata['id'] = $custid;
            $custmail = $this->customerRepo->FindFirstByArgument($custdata, $isfound);
            $datawp = [
                'Order_No' => $params1['Order_No'],
                'Otp' => $params1['OTP'],
                'Qty' => $params1['Qty'],
                'Product' => $params1['Product'],
                'Vehicle_No' =>  strtoupper($params1['Vehicle_No']),
                'Mobile_No' => $custmail['Mobile_No'],
                'Site_Name' => $site['Site_Name'],
                'Driver_No' => $params1['Driver_No'],
                'Authorize_No' => $params1['Authorize_No'],
                'Flag' => 0, //Pending or New Order (set 0 direct for validate to send WP msg)
            ];
            if (count($custmail) > 0) {
                try {
                    $type = 1; // for Order
                    // Alter option for wpmsg enable/disable
                    // $iswpmsg = config('app.WHATSAPP_DISPATCH_ENABLED');
                    // if ($iswpmsg) {

                    if (env('WHATSAPP_DISPATCH_ENABLED', true)) {
                        //Old Working
                        // $ExecuteWPAPI = APIHelper::SendWPMessage($type, $datawp);

                        //New developed using queue send wpmsg(Gaurav (04032025))
                        // Dispatch Wp message job to the queue
                        SendWhatsAppMessageJob::dispatch($type, $datawp);

                        //New developed using queue send wpmsg(Gaurav (04032025))
                        // Dispatch the email job to the queue                    
                        // $toemail = $custmail['Email'];
                        $toemail = $custmail['Email'];
                        //dispatch(new SendOrderConfirmationMail($maildatarray, $toemail));

                        // if ($cusid == 285) { //for test customer 
                        //this is new method to send mail to customer(11082025)(Drashti)
                        $arr_postmaildata = ['maildata' => $maildatarray, 'toemail' => $toemail];
                        $type = 1; //create order email
                        $ExecuteWPAPI = EmailHelper::SendEmaildata($type, $arr_postmaildata);
                        // }

                        // // $email = 'hardik.narodiya@relconsystems.com';
                        // // $email = 'drashti.faldu@relconsystems.com';

                        $title = 'New Order Details';
                        $customer_details = ['email' => 'hardik.narodiya@relconsystems.com'];
                        $template = 'emails.orders.neworder';
                        //send mail to customer of new order
                        $sendmail = Mail::to($email)->send(new SendMail($title, $customer_details, $maildatarray,  $template));
                    }
                } catch (Exception $e) {
                    $this->StoreException($e);
                    $message = $e->getMessage();
                }
                //Audit Trails save
                $auditarray = [
                    'Site_Id' => $siteid,
                    'Module' =>  'New Order',
                    'Operation' => 'Save',
                    'Created_By' => $user->Name,
                    'Created_Date' => date("Y-m-d H:i:s"),
                    'Old_Value' => 'Orderno_' . $params1['Order_No'],
                    'New_Value' =>  'Vol_' . $params1['Qty'] . '_Amt_' . $params1['Amount'] . '_Price_' . $params1['Cust_Price']
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                DB::commit();
                return response()->json($this->GenerateResponse(200, [], " <strong> Order No : </strong>" . $params1['Order_No'] . "<br><strong> OTP </strong>: " . $params1['OTP'] . "<br> Created Successfully..."), 200);
            } else {
                $auditarray = [
                    'Site_Id' => $siteid,
                    'Module' =>  'New Order',
                    'Operation' => 'Save',
                    'Created_By' => $user->Name,
                    'Created_Date' => date("Y-m-d H:i:s"),
                    'Old_Value' => 'Orderno_' . $params1['Order_No'],
                    'New_Value' => 'Vol_' . $params1['Qty'] . '_Amt_' . $params1['Amount'] . '_Price_' . $params1['Cust_Price']
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                DB::commit();
                return response()->json($this->GenerateResponse(200, [], " <strong> Order No : </strong>" . $params1['Order_No'] . "<br><strong> OTP </strong>: " . $params1['OTP'] . "<br> Created Successfully..."), 200);
            }
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //For order cancel
    public function CancelOrder($id)
    {
        //flag =3 from flag = 0 for cancel order
        try {
            DB::beginTransaction();
            $isfound = true;
            $issaved = true;
            $getorder = $this->ordermasterRepo->Search($id, $isfound);
            $current_date = date("Y-m-d H:i:s");
            $user = Auth::guard('admin')->user();
            if (!$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get order exception");
            }
            $data = [
                'Flag' => 3, //For Cancel Order
                'Modified_By' => $user->Name,
                'Modified_Date' => $current_date
            ];
            $order = $this->ordermasterRepo->update($id, $data, $issaved);
            if (!$issaved) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception saving order");
            }
            $FinalOrder = $getorder[0];
            $custdata['id'] = $FinalOrder['Custid'];
            $custmail = $this->customerRepo->FindFirstByArgument($custdata, $isfound);
            $datawp = [
                'Order_No' => $FinalOrder['Order_No'],
                'Otp' => $FinalOrder['OTP'],
                'Qty' => $FinalOrder['Volume'],
                'Product' => $FinalOrder['Product_Name'],
                'Vehicle_No' =>  strtoupper($FinalOrder['Vehicle_No']),
                'Mobile_No' => $custmail['Mobile_No'],
                'Flag' => 3, //Cancel Order (set 3  for validate to send WP msg)
            ];
            if (count($custmail) > 0) {
                //For Send Wp MSG
                $type = 1; // for Order
                if (env('WHATSAPP_DISPATCH_ENABLED', true)) {
                    // $ExecuteWPAP = APIHelper::SendWPMessage($type, $datawp);
                    //New developed using queue send wpmsg(Gaurav (04032025))
                    // Dispatch Wp message job to the queue
                    SendWhatsAppMessageJob::dispatch($type, $datawp);
                }
            }
            //Audit trails
            $auditarray = [
                'Site_Id' => $order['Site_Id'],
                'Module' =>  'Canceled Order',
                'Operation' => 'Cancel',
                'Created_By' => $user->Name,
                'Created_Date' => $current_date,
                'Old_Value' => 'Orderno_' . $order['Order_No'],
            ];
            $isreturn = true;
            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            DB::commit();
            return response()->json($this->GenerateResponse(200, [], "Order Canceled SuccessFully..."), 200);
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    //For order cancel index page
    public function GetCanceledOrderlist(Request $request)
    {
        try {
            $isfound = true;
            $sitelist = SessionHelper::GetSiteaccess();
            $userrole = Auth::guard('admin')->user();
            $divisionlist = SessionHelper::GetDivisionaccess(); //Work as country
            $params = $request->except('_method', '_token');
            $custoid = $params['params']['custid'];
            $cust = $this->customerRepo->GetCustlistForVehicle($divisionlist, $isfound);
            $custforddl = [];
            if (count($cust) > 0) {
                foreach ($cust as $val) {
                    $custforddl[] = [
                        'Cust_Id' => $val['Cust_Id'],
                        'Customer_No' => $val['Customer_No'],
                        'Customer_Name' => $val['Customer_Name']
                    ];
                }
                if ($userrole->Role_Id == 5) {
                    $custoid = $cust[0]['Cust_Id'];
                }
            }
            $canceledorder = $this->ordermasterRepo->CanceledorderedList($sitelist, $custoid, $isfound);

            return response()->json($this->GenerateResponse(200, ['canceledorder' => $canceledorder, 'customer' => $custforddl, 'UserRole' => $userrole], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //completed order list
    public function GetCompletedOrderlist(Request $request)
    {
        try {
            $isfound = true;
            $sitelist = SessionHelper::GetSiteaccess();
            $userrole = Auth::guard('admin')->user();
            $divisionlist = SessionHelper::GetDivisionaccess(); //Work as country
            $params = $request->except('_method', '_token');
            $custoid = $params['params']['custid'];
            $cust = $this->customerRepo->GetCustlistForVehicle($divisionlist, $isfound);
            $custforddl = [];
            if (count($cust) > 0) {
                foreach ($cust as $val) {
                    $custforddl[] = [
                        'Cust_Id' => $val['Cust_Id'],
                        'Customer_No' => $val['Customer_No'],
                        'Customer_Name' => $val['Customer_Name']
                    ];
                }
                if ($userrole->Role_Id == 5) {
                    $custoid = $cust[0]['Cust_Id'];
                }
            }
            $completedorder = $this->ordermasterRepo->CompletedorderList($sitelist, $custoid, $isfound);

            return response()->json($this->GenerateResponse(200, ['completedorder' => $completedorder, 'customer' => $custforddl, 'UserRole' => $userrole], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //processing order list
    public function GetProcessingOrderlist(Request $request)
    {
        try {
            $isfound = true;
            $sitelist = SessionHelper::GetSiteaccess();
            $divisionlist = SessionHelper::GetDivisionaccess(); //Work as country
            $userrole = Auth::guard('admin')->user();
            $params = $request->except('_method', '_token');
            $custoid = $params['params']['custid'];
            $cust = $this->customerRepo->GetCustlistForVehicle($divisionlist, $isfound);
            $custforddl = [];
            if (count($cust) > 0) {
                foreach ($cust as $val) {
                    $custforddl[] = [
                        'Cust_Id' => $val['Cust_Id'],
                        'Customer_No' => $val['Customer_No'],
                        'Customer_Name' => $val['Customer_Name']
                    ];
                }
                if ($userrole->Role_Id == 5) {
                    $custoid = $cust[0]['Cust_Id'];
                }
            }
            $processingorder = $this->ordermasterRepo->ProcessingorderList($sitelist, $custoid, $isfound);

            return response()->json($this->GenerateResponse(200, ['processingorder' => $processingorder, 'customer' => $custforddl, 'UserRole' => $userrole], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function GetInvoice(Request $request)
    {
        try {
            $params = $request->except('_method', '_token');
            $json = json_decode($params['data'], true);

            // if (!$json) {
            //     abort(400, 'Invalid data');
            // }
            // $pdf = PDF::loadView('../Invoice/invoicebill', ['json' => $json]);
            // return $pdf->stream('invoice.pdf');

            return view('../Invoice/invoicebill', ['json' => $json]);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //For update Order by id
    public function GetUpdateOrderData($orderid)
    {
        try {
            $isfound = true;
            $sitesforddl = [];
            $editorderdata = $this->ordermasterRepo->GetOrderUpdateData($orderid, $isfound);

            if (count($editorderdata) > 0) {
                $cust_price = $editorderdata[0]['Cust_Price'];
                $qty = $editorderdata[0]['Volume'];
                $cust_amt = $cust_price * $qty;
                $cust_amt = number_format($cust_amt, 2, '.', '');
                $editorderdata[0]['Cust_Amt'] = $cust_amt;
            }

            if (count($editorderdata) > 0) {
                $custid = $editorderdata[0]['Custid'];
            }
            $vehicle = [];
            $vehicle =  $this->vehicleDetailsRepo->getVehicleByCustId($custid, $isfound);
            $driver = [];
            $params = [
                'Cust_Id' => $custid
            ];
            $driver =  $this->vehicleDetailsRepo->getDriverByCustId($params, $isfound);
            $finddata = ['id' => $params['Cust_Id']];
            $customer  = $this->customerRepo->FindFirstByArgument($finddata, $isfound);
            if ($customer) {
                if ($customer['Sid'] != null) {
                    $sitelist = explode(',', $customer['Sid']);
                }
                $sites = $this->siteListRepo->Select($sitelist, $isfound);
                if ($sites === null || !$isfound) {
                    throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
                }
                if (count($sites) > 0) {
                    foreach ($sites as $val) {
                        $sitesforddl[] = [
                            'Site_Id' => $val['Site_Id'],
                            'Site_Name' => $val['Site_Id'] . ' - ' . $val['Site_Name'],
                            'RoName' => $val['Site_Name'],
                        ];
                    }
                }
            }
            return response()->json($this->GenerateResponse(200, ['sitelist' => $sitesforddl, 'vehiclelist' => $vehicle, 'prevorderdata' => $editorderdata, 'driverlist' => $driver], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //For update Order
    public function UpdateOrderData(Request $request)
    {
        try {
            DB::beginTransaction();
            $issaved = true;
            $isreturn = true;
            $isfound = true;
            $user = Auth::guard('admin')->user();
            $params = $request->except('_method', '_token');
            $primarykey = $params['Orderid'];
            $params['Product_Name'] = $params['Product'];
            $params['Modified_By'] = $user->Login_Id;
            $params['Modified_Date'] = DateTimeHelper::ZambiaDateTime();
            unset($params['cus']);
            unset($params['Vehicle_Id']);
            unset($params['Orderid']);
            if (array_key_exists("Site_Id", $params)) {
                $sitecode = $params['Site_Id'];
                $site = $this->siteListRepo->FindByROCode($sitecode, $issuccess);
                if (count($site) > 0) {
                    $params['Sid'] = $site['id'];
                }
            }
            $cusid = $params['custid'];
            $pendamt = 0;
            $pendingamt = $this->ordermasterRepo->GetPendingAmtByCus($cusid, $isfound);
            if (count($pendingamt) > 0) {
                $pendamt = $pendingamt[0]['sum'];
            }

            $qty = $params['Qty'];
            $custprice = $params['custprice'];
            // $noofvehicles = $params['noofvehicles'];  //for update no need count of vehicles as only one vehicle will be updated(Drashti)(02042025)

            $orderamt = $qty * $custprice;

            $totalamount = $pendamt + $orderamt;

            $isfound = true;
            $orderlimit = $this->customerRepo->GetOrderLimitByCusid($cusid, $isfound);
            $totallimit = 0;
            if (count($orderlimit) > 0) {
                $totallimit = $orderlimit[0]['Opening_Balance'] + $orderlimit[0]['Customer_Amount'];
            }
            if ($totallimit > $totalamount) {
                //custprice Key set in params for update (Gaurav)(19022025)
                $params['Cust_Price'] = $custprice;
                $params['custamt'] = $orderamt;

                if ($orderamt > 0) {

                    if ($orderamt == 0) {
                        $jsonparams =  json_encode($params);
                        // ********************************************************************************************************************************
                        //for Log Print and verify....(09042025)
                        // ********************************************************************************************************************************
                        $message = "\n=======================*OrderUpdate(" . $params['orderno'] . ")*==========================================================\n\n";
                        $message .= 'OrderUpdate_ ' . $jsonparams . "\n";
                        $message .= "\n====================================================================================================\n\n";
                        Log::alert($message);
                        // ******************************************************************************************************************************** 
                    }

                    $updateorder = $this->ordermasterRepo->Update($primarykey, $params, $issaved, $isreturn);
                    if (!$issaved) {
                        throw new Exception("Model Exception : " . __METHOD__ . " order update exception");
                    }
                    $custdata['id'] = $cusid;
                    $custmail = $this->customerRepo->FindFirstByArgument($custdata, $isfound);
                    $datawp = [
                        'Order_No' => $updateorder['Order_No'], //get value from updateorder
                        'Otp' => $updateorder['OTP'], //get value from updateorder
                        'Qty' => $params['Qty'],
                        'Product' => $params['Product'],
                        'Vehicle_No' =>  strtoupper($params['Vehicle_No']),
                        'Mobile_No' => $custmail['Mobile_No'],
                        'Site_Name' => $params['Site_Name'],
                        'Flag' => 2, //Update or Update Order (set 2 direct for validate to send WP msg)
                    ];
                    if (count($custmail) > 0) {
                        $type = 1; // for Order
                        if (env('WHATSAPP_DISPATCH_ENABLED', true)) {
                            // $ExecuteWPAPI = APIHelper::SendWPMessage($type, $datawp);
                            //New developed using queue send wpmsg(Gaurav (04032025))
                            // Dispatch Wp message job to the queue
                            SendWhatsAppMessageJob::dispatch($type, $datawp);
                        }
                    }
                } else {
                    return response($this->GenerateResponse(442, [], 'You cannot update an order as the amount zero.'), 442);
                }
                $auditarray = [
                    'Site_Id' => $params['Site_Id'],
                    'Module' =>  'Processing Order',
                    'Operation' => 'Update',
                    'Created_By' => $user->Name,
                    'Created_Date' => date("Y-m-d H:i:s"),
                    'Old_Value' => 'Orderno_' . $updateorder['Order_No'],
                    'New_Value' => 'Vol_' . $params['Qty'] . '_Amt_' . $params['custamt'] . '_Price_' . $params['Cust_Price']
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                DB::commit();
                return response()->json($this->GenerateResponse(200, [], " <strong> Order No : </strong>" . $updateorder['Order_No'] . "<br><strong> OTP </strong>: " . $updateorder['OTP'] . "<br> Updated Successfully..."), 200);
            } else {
                return response($this->GenerateResponse(442, [], 'You cannot create an order as the amount is greater than the limit.'), 442);
            }
        } catch (Exception $e) {
            DB::rollBack();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Create Vehicle
    public function AddVehicle(Request $request)
    {
        try {
            $issaved = true;
            $isreturn = true;
            $isfound = true;
            $params = $request->except('_method', '_token');
            $user = Auth::guard('admin')->user();
            $username = $user->Name;
            $current_date = date('Y-m-d H:i:s');
            $data = [];
            if (count($params) > 0) {
                $data['Vehicle_No'] = $params['Vehicle_No'];
                $data['Driver_Name'] = $params['Driver_Name'];
                $data['Custid'] = $params['Customer_No'];

                //check for already exist vehicle 
                $prevrecord = $this->vehicleDetailsRepo->FindByArgument($data, $isfound);
                if (count($prevrecord) > 0) {
                    return response()->json($this->GenerateResponse(442, [], "Vehicle No " . $params['Vehicle_No'] . " is Already Exist....."), 442);
                }

                $data['Custid'] = $params['Customer_No'];
                $data['Vehicle_No'] = $params['Vehicle_No'];
                $data['Driver_Name'] = $params['Driver_Name'];
                $data['Driver_No'] = $params['Mobile_No'];
                $data['Create_By'] = $username;
                $data['Create_Date'] = $current_date;


                $save = $this->vehicleDetailsRepo->Save($data, $isreturn, $issaved);
                if (!$save) {
                    return response($this->GenerateResponse(442, [], 'Error While User Save'), 442);
                }
                $auditarray = [
                    'Module' =>  'Vehicles',
                    'Operation' => 'Save',
                    'Created_By' => $username,
                    'Created_Date' => $current_date,
                    'Old_Value' => 'CustId ' . $data['Custid'],
                    'New_Value' => 'VehicleNo ' . $data['Vehicle_No']
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                return response()->json($this->GenerateResponse(200, [], "Vehicle " . $params['Vehicle_No'] . " Saved SuccessFully..."), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Create Vehicle By excel upload GK
    public function AddVehicleExcel(Request $request)
    {
        try {
            DB::beginTransaction();
            $issaved = true;
            $isreturn = true;
            $isfound = true;
            $params = $request->except('_method', '_token');
            $user = Auth::guard('admin')->user();
            $username = $user->Name;
            $current_date = date('Y-m-d H:i:s');

            if (!is_array($params) || empty($params)) {
                return response()->json($this->GenerateResponse(400, [], "Invalid input data format."), 400);
            }

            $responses = [];

            foreach ($params as $vehicleData) {
                // Ensure that required fields exist
                // if (!isset($vehicleData['Vehicle_No'], $vehicleData['Customer Number'], $vehicleData['Driver_Name'], $vehicleData['Mobile_No'])) {
                //     $responses[] = $this->GenerateResponse(442, [], "Missing required fields in input data.");
                //     continue;
                // }

                $cust_no = $vehicleData['Customer_Number'];
                $Custid = $this->customerRepo->customerdetails($cust_no, $isfound);

                // Skip this vehicle if customer is not found
                if (empty($Custid) || !isset($Custid[0]['id'])) {
                    Log::alert('Missing_Customer ' . $cust_no);
                    // $responses[] = $this->GenerateResponse(442, [], "Customer Number " . $cust_no . " not found. Skipping vehicle " . $vehicleData['Vehicle_No']);
                    continue;
                }
                $cleanedPhone = null;
                if (isset($vehicleData['Mobile_No'])) {
                    $cleanedPhone = str_replace("+", "", $vehicleData['Mobile_No']);
                    $cleanedPhone = preg_replace('/\s+/', '', $cleanedPhone);
                }
                $data = [
                    'Vehicle_No' => isset($vehicleData['Vehicle_No']) ? $vehicleData['Vehicle_No'] : null,
                    'Custid' => $Custid[0]['id'],
                    'Driver_Name' => isset($vehicleData['Driver_Name']) ? $vehicleData['Driver_Name'] : null,
                    'Driver_No' => $cleanedPhone,
                    'Create_By' => $username,
                    'Create_Date' => $current_date
                ];

                // Check if vehicle already exists
                // $prevRecord = $this->vehicleDetailsRepo->FindFirstByArgument(['Vehicle_No' => $vehicleData['Vehicle_No']], $isfound);
                // if ($prevRecord) {
                //     $update = $this->vehicleDetailsRepo->Update($prevRecord['id'], $data, $isreturn, $issaved);
                //     if (!$update) {
                //         $responses[] = $this->GenerateResponse(442, [], "Error updated vehicle " . $vehicleData['Vehicle_No']);
                //         continue;
                //     }
                //     // $responses[] = $this->GenerateResponse(442, [], "Vehicle No " . $vehicleData['Vehicle_No'] . " already exists.");
                //     // continue;
                // } else {

                // Save vehicle
                $save = $this->vehicleDetailsRepo->Save($data, $isreturn, $issaved);
                if (!$save) {
                    $responses[] = $this->GenerateResponse(442, [], "Error saving vehicle " . isset($vehicleData['Vehicle_No']) ? $vehicleData['Vehicle_No'] : null);
                    continue;
                }
                // }

                // Add audit log
                $auditArray = [
                    'Module' => 'Vehicles Excel',
                    'Operation' => 'Save',
                    'Created_By' => $username,
                    'Created_Date' => $current_date,
                    'Old_Value' => 'CustId ' . $data['Custid'],
                    // 'New_Value' => 'VehicleNo ' . $data['Vehicle_No']
                ];
                $this->auditTrailsRepo->Save($auditArray, $issaved, $isreturn);
                DB::commit();
            }
            $responses[] = $this->GenerateResponse(200, [], "Vehicle saved successfully.");

            return response()->json($responses, 200);
        } catch (Exception $e) {
            Db::rollBack();
            $this->StoreException($e);
            return response()->json($this->GenerateResponse(500, [], $e->getMessage()), 500);
        }
    }

    //Search Vehicle Data
    public function SearchVehicleData($value)
    {
        $isfound = true;
        $issuccess = true;
        $list = $value;
        try {
            $data = [];
            //get data for Search   
            $divisionlist = SessionHelper::GetDivisionaccess(); //Work as country         
            $data = $this->vehicleDetailsRepo->GetSearchVehicleData($divisionlist, $list, $isfound);
            $data  = json_decode(json_encode($data), true);
            return response()->json($this->GenerateResponse(200, ['data' => $data], '', true), 200);
        } catch (Exception $ex) {
            $this->StoreException($ex);
            return response()->json($this->GenerateResponse(500));
        }
    }

    //Fetch Vehicle for update
    public function GetVehicleForUpdate($id)
    {
        $isfound = true;
        try {
            $data = [];
            $finddata = ['id' => $id];
            //get data for Search            
            $data = $this->vehicleDetailsRepo->FindFirstByArgument($finddata, $isfound);
            return response()->json($this->GenerateResponse(200, ['VehicleRow' => $data], '', true), 200);
        } catch (Exception $ex) {
            $this->StoreException($ex);
            return response()->json($this->GenerateResponse(500));
        }
    }

    //Update Vehicle Data 
    public function UpdateVehicleData(Request $request)
    {
        try {
            DB::beginTransaction();
            $issaved = true;
            $isreturn = true;
            $user = Auth::guard('admin')->user();
            $params = $request->except('_method', '_token');
            $updatedata = [
                'Driver_Name' => $params['Driver_Name'],
                'Driver_No' => $params['Mobile_No'],
            ];
            $update = $this->vehicleDetailsRepo->Update($params['id'], $updatedata, $issaved, $isreturn);
            if (!$issaved) {
                DB::rollBack();
                throw new Exception("Model Exception : " . __METHOD__ . " order update exception");
            }
            $auditarray = [
                'Module' =>  'Vehicle',
                'Operation' => 'Update',
                'Created_By' => $user->Name,
                'Created_Date' => date("Y-m-d H:i:s"),
                'Old_Value' => 'id_' . $params['id'],
            ];
            $isreturn = true;
            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            DB::commit();
            return response()->json($this->GenerateResponse(200, [], 'Vehicle Updated SuccessFully'), 200);
        } catch (Exception $e) {
            DB::rollBack();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    // Find Product By SiteId For Order 
    public function FindProductBySiteForOrder($siteid)
    {
        $isfound = true;
        try {
            $productlist = [];
            //get data for Order Create            
            $productlist = $this->productListRepo->FetchProductForOrderBySiteId($siteid, $isfound);
            return response()->json($this->GenerateResponse(200, ['productlist' => $productlist], '', true), 200);
        } catch (Exception $ex) {
            $this->StoreException($ex);
            return response()->json($this->GenerateResponse(500));
        }
    }

    public function DeleteVehicle($vehiclerowid)
    {
        try {
            $user = Auth::guard('admin')->user();
            $delete = $this->vehicleDetailsRepo->DeleteVehicle($vehiclerowid);
            if ($delete == true) {
                $auditarray = [
                    'Module' =>  'Vehicle',
                    'Operation' => 'Delete',
                    'Created_By' => $user->Name,
                    'Created_Date' => date("Y-m-d H:i:s"),
                    'Old_Value' => 'id_ ' . $vehiclerowid,
                ];
                $isreturn = true;
                $issaved = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                return response()->json($this->GenerateResponse(200, [], 'Vehicle Deleted SuccessFully.'), 200);
            } else {
                return response($this->GenerateResponse(442, [], 'Unable To Delete Vehicle !'), 442);
            }
        } catch (Exception $ex) {
            $this->StoreException($ex);
            return response()->json($this->GenerateResponse(500));
        }
    }

    //Search Order by orderno
    public function SearchOrderByOrderno(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');

            $orderdata = $this->ordermasterRepo->SearchOrderByorderno($params, $isfound);
            return response()->json($this->GenerateResponse(200, ['orderdata' => $orderdata], '', true), 200);
        } catch (Exception $ex) {
            $this->StoreException($ex);
            return response()->json($this->GenerateResponse(500));
        }
    }

    //Create Order by file upload
    public function CreateOrderByFileUpload(Request $request)
    {
        try {
            DB::beginTransaction();
            $issaved = true;
            $isreturn = true;
            $issuccess = true;
            $isfound = true;
            $params = $request->except('_method', '_token');
            $current_date = DateTimeHelper::ZambiaDateTime();
            $user = Auth::guard('admin')->user();
            $isinvaliddata = false;
            $skippedOrders = [];
            $maildatarray = [];
            $tempdata = [];
            $reason_of_skip = "";

            $json_audittrails = json_encode($params);
            for ($a = 0; $a < count($params); $a++) {
                $isinvaliddata = false;
                $extrajson = ($a == 0) ? $json_audittrails : null; // for audit trails
                //*********************************validation part start ************************************************ //

                //For Customer Login - Customer Cannot Create order for other customer
                if ($user->Role_Id == 5) {
                    $logincus = $user->Login_Id;
                    if ($params[$a]['Customer_No'] != $logincus) {
                        $isinvaliddata = true;
                        $reason_of_skip = "Customer Login_Different Customer's Order";
                    }
                }

                //check complusory field is empty then skip this value do not create order 
                if (($params[$a]['Customer_No'] == null || $params[$a]['Customer_No'] == "") ||
                    ($params[$a]['Plant_Code'] == null || $params[$a]['Plant_Code'] == "") ||
                    ($params[$a]['Product'] == null || $params[$a]['Product'] == "") ||
                    ($params[$a]['Quantity'] == null || $params[$a]['Quantity'] == "") ||
                    ($params[$a]['Vehicle'] == null || $params[$a]['Vehicle'] == "")
                ) {
                    $isinvaliddata = true;
                    $reason_of_skip = 'Required Fields Are Blank';
                }
                if (!$isinvaliddata) { // check valid customer no
                    $customer = ['Customer_No' => $params[$a]['Customer_No']];
                    $FindCustomerNo = $this->customerRepo->FindFirstByArgument($customer, $isfound);
                    if (count($FindCustomerNo) == 0) {
                        $isinvaliddata = true;
                        $reason_of_skip = 'Invalid Customer No_' . $params[$a]['Customer_No'];
                    }
                }

                if (!$isinvaliddata) { // check valid site id
                    $site = $this->siteListRepo->FindByROCode($params[$a]['Plant_Code'], $this->issuccess);
                    if (count($site) == 0 && $this->issuccess) {
                        $isinvaliddata = true;
                        $reason_of_skip = 'Invalid Site Id_' . $params[$a]['Plant_Code'];
                    }
                }

                if (!$isinvaliddata) { // check customer is having access of that site
                    $sid = $site['id'];
                    $cussiteaccess = explode(',', $FindCustomerNo['Sid']);
                    if (!in_array($sid, $cussiteaccess)) {
                        $isinvaliddata = true;
                        $reason_of_skip = 'Customer is not having access of this site_' . $params[$a]['Plant_Code'];
                    }
                }

                if (!$isinvaliddata) { // check that site is having that product or not
                    $isfound = true;
                    $productlist = $this->productListRepo->FetchProductForOrderBySiteId($params[$a]['Plant_Code'], $isfound);
                    $array_proname = array_map('strtolower', array_column($productlist, 'Product'));

                    if (!in_array(strtolower($params[$a]['Product']), $array_proname)) {
                        $isinvaliddata = true;
                        $reason_of_skip = 'Invalid Product For Given Site_' . $params[$a]['Product'];
                    }
                    $inputProductName = strtolower(trim($params[$a]['Product']));
                    $productno = null;
                    //find pro no
                    foreach ($productlist as $product) {
                        if (strtolower(trim($product['Product'])) == $inputProductName) {
                            $productno = $product['Product_No'];
                            break;
                        }
                    }
                }

                if (!$isinvaliddata) { // check vehicle is of that customers or not
                    $isfound = true;
                    $custid = $FindCustomerNo['id'];
                    $custname = $FindCustomerNo['Customer_Name'];
                    $vehiclelistofcus =  $this->vehicleDetailsRepo->getVehicleByCustId($custid, $isfound);
                    $array_vehicle = array_map(function ($v) {
                        return strtolower(trim($v));
                    }, array_column($vehiclelistofcus, 'Vehicle_No'));

                    if (!in_array(strtolower(trim($params[$a]['Vehicle'])), $array_vehicle)) {
                        $isinvaliddata = true;
                        $reason_of_skip = 'Invalid Vehicle For Customer_' . $params[$a]['Vehicle'];
                    }
                }

                if (!$isinvaliddata) { // check driver
                    if ($params[$a]['Driver_Name'] != '' || $params[$a]['Driver_Name'] != null) {
                        $params_driver = [
                            'Cust_Id' => $custid
                        ];
                        $driverlist =  $this->vehicleDetailsRepo->getDriverByCustId($params_driver, $isfound);
                        $array_driver = array_map(function ($v) {
                            return strtolower(trim($v));
                        }, array_column($driverlist, 'Driver_Name'));

                        if (!in_array(strtolower(trim($params[$a]['Driver_Name'])), $array_driver)) {
                            $isinvaliddata = true;
                            $reason_of_skip = 'Invalid Driver For Customer_' . $params[$a]['Driver_Name'];
                        }
                        //Logic for mapping driver name and mobile no
                        // $currentName = strtolower(trim($params[$a]['Driver_Name']));
                        // $currentNo = trim($params[$a]['Driver_No']);
                        // $isinvaliddata = true;
                        // foreach ($driverlist as $driver) {
                        //     if (
                        //         strtolower(trim($driver['Driver_Name'])) === $currentName &&
                        //         trim($driver['Driver_No']) === $currentNo
                        //     ) {
                        //         // Valid Driver Name & No pair
                        //         $isinvaliddata = false;
                        //         break;
                        //     }
                        // }
                    }
                }
                // **********************validation part end ******************************* //

                if ($isinvaliddata) {
                    //store invalid data into array for printing into log
                    $params[$a]['Reason'] = $reason_of_skip;
                    $skippedOrders[] = $params[$a];
                    $auditarray = [
                        'Site_Id' => $params[$a]['Plant_Code'],
                        'Module' =>  'Skipped Order_Excel',
                        'Operation' => 'Save',
                        'Created_By' => $user->Name,
                        'Created_Date' => date("Y-m-d H:i:s"),
                        'Old_Value' => 'Customerno_' . $params[$a]['Customer_No'],
                        'New_Value' => 'Reason_' . $params[$a]['Reason'],
                        // 'Extra' => $extrajson
                    ];
                    $isreturn = true;
                    $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                    continue;
                } else {  //create order 
                    //fetch order limit of customer 
                    $orderlimit = $this->customerRepo->GetOrderLimitByCusid($custid, $isfound);
                    $totallimit = 0;
                    if (count($orderlimit) > 0) {
                        $totallimit = $orderlimit[0]['Opening_Balance'] + $orderlimit[0]['Customer_Amount'];
                    }

                    $pendamt = 0;
                    $pendingamt = $this->ordermasterRepo->GetPendingAmtByCus($custid, $isfound);
                    if (count($pendingamt) > 0) {
                        $pendamt = $pendingamt[0]['sum'];
                    }

                    //find price for fining order amount 
                    $data = [];
                    $data['Site_Id'] = $params[$a]['Plant_Code'];
                    $data['Cust_Id'] = $custid;
                    $data['Product'] = $params[$a]['Product'];
                    $price = $this->customerRepo->GetCustPrice($data, $isfound);
                    if (count($price) > 0) {
                        $custprice  =  $price[0]->cust_price; // result with stdclass
                    } else {
                        $isinvaliddata = true;
                        // return response($this->GenerateResponse(442, [], 'Customer Price Is Not Available'), 442);
                    }
                    if ($custprice == 0) {
                        $isinvaliddata = true;
                        // return response($this->GenerateResponse(442, [], 'Cannot Create An Order For A Customer With A Price Of Zero!'), 442);
                    }

                    //Check before Create Order That(order amount should be less or equal than 
                    // (Customer_Amount >= (Pending_Ord_Amt + Current_Ord_Amt))

                    //if condition validate then order should be create otherwise throw warning....
                    $qty = $params[$a]['Quantity'];
                    $orderamt = $params[$a]['Quantity'] * $custprice;
                    $totalamount = $pendamt + $orderamt;
                    $params1 = [];

                    //findcustomer wise pending limit as db:commit is outside of for loop ,find new limit

                    for ($b = 0; $b < count($tempdata); $b++) {
                        if ($params[$a]['Customer_No'] == $tempdata[$b]['Customer_No']) {
                            $totallimit = $tempdata[$b]['totallimit']; // do not break for loop even if matched value is found as need to consider last value
                        }
                    }

                    if ($totallimit >= $totalamount) {
                        $cus_amount = $qty * $custprice;
                        if ($cus_amount > 0) {
                            $params1['Site_Id'] = $params[$a]['Plant_Code'];
                            $params1['Cust_Id'] = $custid;
                            $params1['Cust_Price'] = $custprice;
                            $customer_no = $params[$a]['Customer_No'];
                            $custname = $custname;
                            $params1['User_Id'] =  $user['id'];
                            $params1['Create_By'] =  $user['Login_Id'];
                            $params1['Create_Date'] =  $current_date;
                            $params1['Amount'] = $cus_amount;
                            $params1['Qty'] = $qty;
                            $params1['Authorize_No'] = '';
                            if ($user['Role_Id'] === 7 && $user['User_Type'] === 7) {
                                //if User is Authorize Person then set Mobile_no for WP MSG
                                $params1['Authorize_No'] = $user['Mobile_No'];
                            }
                            $otp = rand(100000, 999999);
                            $params1['OTP'] = $otp;
                            $params1['Sid'] = $site['id'];
                            $params1['Product_No'] = $productno;
                            $params1['Product'] = $params[$a]['Product'];
                            $params1['Vehicle_No'] = $params[$a]['Vehicle'];
                            $params1['Driver_Name'] = $params[$a]['Driver_Name'];
                            $params1['Driver_No'] = $params[$a]['Driver_No'];
                            $params1['Reference_No'] = $params[$a]['Reference_No'];

                            //find last order no
                            $prevcustomer = [];
                            $isfound = true;
                            // $prevcustomer = $this->ordermasterRepo->SelectLastorderByCustomer($custid, $isfound);
                            // if (count($prevcustomer) > 0) {
                            //     $lastorderno = $prevcustomer['Order_No'];
                            // } else {
                            //     $lastorderno = '';
                            // }
                            // // Generate the Customer_No using the CustomerHelper
                            // $generatedorderNo = OrderNumberHelper::GenrateOrderNo($customer_no, $lastorderno);

                            //+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++ 
                            //Order no generate with new method
                            $orderno = OrderNoService::OrderNoGenerate($custid, $customer_no);

                            //+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++  

                            // $params1['Order_No'] = $generatedorderNo;
                            $params1['Order_No'] = $orderno;
                            $params1['Cust_Name'] = $custname;
                            $maildatarray[] = $params1;
                            if ($cus_amount == 0) {
                                $jsonparams =  json_encode($params1);
                                // ********************************************************************************************************************************
                                //for Log Print and verify....(09042025)
                                // ********************************************************************************************************************************
                                $message = "\n=======================*NewOrderCreate(" . $params1['Order_No'] . ")*==========================================================\n\n";
                                $message .= 'NewOrderCreate_ ' . $jsonparams . "\n";
                                $message .= "\n==============================================================================================================================\n\n";
                                Log::alert($message);
                                // ********************************************************************************************************************************
                            }
                            if (!$isinvaliddata) {
                                $save = $this->ordermasterRepo->Save($params1, $issaved, $isreturn);
                                if (!$issaved) {
                                    $isinvaliddata =  true;
                                    // return response($this->GenerateResponse(442, [], 'Error While Order Save'), 442);
                                }
                                $params1['totallimit'] = $totallimit - $cus_amount;
                                $params1['Customer_No'] = $customer_no;
                                $tempdata[] = $params1;
                            }
                        } else {
                            $isinvaliddata = true;
                            //return response($this->GenerateResponse(442, [], 'You cannot create an order as the amount zero.'), 442);
                        }
                    } else {
                        $params[$a]['Reason'] = 'Total Order Amount_' . $totalamount . ' Is Greater Than Totallimit_' . $totallimit;
                        $skippedOrders[] = $params[$a]; // as this order will be skipped
                        $auditarray = [
                            'Site_Id' => $params[$a]['Plant_Code'],
                            'Module' =>  'Skipped Order_Excel',
                            'Operation' => 'Save',
                            'Created_By' => $user->Name,
                            'Created_Date' => date("Y-m-d H:i:s"),
                            'Old_Value' => 'Customerno_' . $params[$a]['Customer_No'],
                            'New_Value' => 'Reason_' . $params[$a]['Reason'],
                            // 'Extra' => $extrajson
                        ];
                        $isreturn = true;
                        $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                        continue;
                    }
                    $isfound = true;
                    $datawp = [
                        'Order_No' => $params1['Order_No'],
                        'Otp' => $params1['OTP'],
                        'Qty' => $params1['Qty'],
                        'Vehicle_No' =>  strtoupper($params1['Vehicle_No']),
                        'Mobile_No' => $FindCustomerNo['Mobile_No'],
                        'Site_Name' => $site['Site_Name'],
                        'Driver_No' => $params1['Driver_No'],
                        'Authorize_No' => $params1['Authorize_No'],
                        'Flag' => 0, //Pending or New Order (set 0 direct for validate to send WP msg)
                    ];
                    if (count($FindCustomerNo) > 0) {
                        try {
                            $type = 1; // for Order
                            if (env('WHATSAPP_DISPATCH_ENABLED', true)) {
                                //New developed using queue send wpmsg(Gaurav (04032025))
                                // Dispatch Wp message job to the queue
                                SendWhatsAppMessageJob::dispatch($type, $datawp);

                                //New developed using queue send wpmsg(Gaurav (04032025))
                                // Dispatch the email job to the queue                    
                                $toemail = $FindCustomerNo['Email'];
                                // dispatch(new SendOrderConfirmationMail($maildatarray, $toemail));
                            }
                        } catch (Exception $e) {
                            $this->StoreException($e);
                            $message = $e->getMessage();
                        }
                        //Audit Trails save

                        $auditarray = [
                            'Site_Id' => $params[$a]['Plant_Code'],
                            'Module' =>  'New Order_Excel',
                            'Operation' => 'Save',
                            'Created_By' => $user->Name,
                            'Created_Date' => date("Y-m-d H:i:s"),
                            'Old_Value' => 'Orderno_' . $params1['Order_No'],
                            'New_Value' =>  'Vol_' . $params1['Qty'] . '_Amt_' . $params1['Amount'] . '_Price_' . $params1['Cust_Price'],
                            'Extra' => $extrajson
                        ];
                        $isreturn = true;
                        $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                    } else {
                        $auditarray = [
                            'Site_Id' => $params[$a]['Plant_Code'],
                            'Module' =>  'New Order_Excel',
                            'Operation' => 'Save',
                            'Created_By' => $user->Name,
                            'Created_Date' => date("Y-m-d H:i:s"),
                            'Old_Value' => 'Orderno_' . $params1['Order_No'],
                            'New_Value' => 'Vol_' . $params1['Qty'] . '_Amt_' . $params1['Amount'] . '_Price_' . $params1['Cust_Price'],
                            'Extra' => $extrajson
                        ];
                        $isreturn = true;
                        $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                    }
                }
            }
            DB::commit();

            //Enter Skipped Values In Log
            if (!empty($skippedOrders)) {
                $message = "\n======================================*OrderSkippedFromExcel*=====================================================\n\n";
                foreach ($skippedOrders as $skipped) {
                    $jsonparams = json_encode($skipped);
                    $message .= 'OrderSkippedFromExcel ' . $jsonparams . "\n\n";
                }
                $message .= "=====================================================================================================================\n\n";
                Log::alert($message);
            }

            return response()->json($this->GenerateResponse(200, [], "Order Created Successfully..."), 200);
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Excel Download Processing Order (26062025)
    public function ExcelProcessingOrder(Request $request)
    {
        try {
            $isfound = true;
            $sitelist = SessionHelper::GetSiteaccess();
            $params = $request->except('_method', '_token');
            $custid = $params['custid'];
            $processingorder = $this->ordermasterRepo->ProcessingorderListForExcel($sitelist, $custid, $isfound);

            return response()->json($this->GenerateResponse(200, ['processingorder' => $processingorder], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Excel Download Completed Order 
    public function ExcelCompletedOrder(Request $request)
    {
        try {
            $isfound = true;
            $sitelist = SessionHelper::GetSiteaccess();
            $params = $request->except('_method', '_token');
            $custid = $params['custid'];
            $completedorder = $this->ordermasterRepo->CompletedorderListForExcel($sitelist, $custid, $isfound);

            return response()->json($this->GenerateResponse(200, ['completedorder' => $completedorder], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Excel Download Canceled Order 
    public function ExcelCanceledOrder(Request $request)
    {
        try {
            $isfound = true;
            $sitelist = SessionHelper::GetSiteaccess();
            $params = $request->except('_method', '_token');
            $custid = $params['custid'];
            $canceledorder = $this->ordermasterRepo->CanceledorderListForExcel($sitelist, $custid, $isfound);

            return response()->json($this->GenerateResponse(200, ['canceledorder' => $canceledorder], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
