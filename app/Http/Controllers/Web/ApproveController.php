<?php

namespace App\Http\Controllers\Web;

use App\Helper\CustomerHelper;
use App\Helper\DateTimeHelper;
use App\Helper\EmailHelper;
use App\Http\Controllers\Controller;
use App\Jobs\SendShiftDataToTallyPrimeJob;
use App\Mail\SendMail;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\CountryList\Methods\CountryListInterface;
use App\ORM_Model\Deliverydata_Manual\Methods\DeliveryDataManualInterface;
use App\ORM_Model\CustomerDetails\Methods\CustomerDetailsInterface;
use App\ORM_Model\CustomerTemp\Methods\CustomerTempInterface;
use App\ORM_Model\DivisionList\Methods\DivisionListInterface;
use App\ORM_Model\ProductList\Methods\ProductListInterface;
use App\ORM_Model\ShiftEnd_Manual\Methods\ShiftEndManualInterface;
use App\ORM_Model\SiteAccess\Methods\SiteAccessInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\Transactions\Methods\TransactionsInterface;
use App\ORM_Model\Users\Methods\UsersInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ApproveController extends Controller
{
    use OtherTrait;

    private $issuccess = true;
    private $customerRepo;
    private $transactionsRepo;
    private $shiftEndManualRepo;
    private $deliveryDataManualRepo;
    private $auditTrailsRepo;
    private $userRepo;

    private $countryRepo;
    private $siteListRepo;
    private $siteAccessRepo;
    private $productListRepo;
    private $divisionListRepo;
    private $customerTempRepo;

    public function __construct(
        TransactionsInterface $transactionsInterface,
        ShiftEndManualInterface $shiftEndManualInterface,
        DeliveryDataManualInterface $deliveryDataManualInterface,
        AuditTrailsInterface $auditTrailsInterface,
        CustomerDetailsInterface $customerDetailsInterface,
        UsersInterface $userInterface,

        SiteListInterface $siteListInterface,
        CountryListInterface $countryListInterface,
        ProductListInterface $productListInterface,
        SiteAccessInterface $siteAccessInterface,
        DivisionListInterface $divisionListInterface,
        CustomerTempInterface $customerTempInterface

    ) {
        $this->transactionsRepo = $transactionsInterface;
        $this->shiftEndManualRepo = $shiftEndManualInterface;
        $this->deliveryDataManualRepo = $deliveryDataManualInterface;
        $this->auditTrailsRepo = $auditTrailsInterface;
        $this->customerRepo = $customerDetailsInterface;
        $this->userRepo = $userInterface;
        $this->countryRepo = $countryListInterface;
        $this->siteListRepo = $siteListInterface;
        $this->siteAccessRepo = $siteAccessInterface;
        $this->productListRepo = $productListInterface;
        $this->divisionListRepo = $divisionListInterface;
        $this->auditTrailsRepo = $auditTrailsInterface;
        $this->customerTempRepo = $customerTempInterface;
    }


    //Reopen shift for modification
    public function UpdateShiftStatus(Request $request)
    {
        try {
            DB::beginTransaction();
            $isfound = true;
            $isupdate = true;
            $isreturn = true;
            $issaved = true;
            $params = $request->except('_method', '_token');
            $username = Auth::guard('admin')->user()->Name;
            $data = ['Site_Id' => $params['Site_Id'], 'id' => $params['rowid']];
            $findShift = $this->shiftEndManualRepo->FindFirstByArgument($data, $isfound);
            if (count($findShift) == 0) {
                return response($this->GenerateResponse(442, [], 'Shift is not found..'), 442);
            }
            $updatedata = ['Sid' => $findShift['Sid'], 'ShiftStatus' => 0]; // set Reopen shift
            $update = $this->shiftEndManualRepo->Update($findShift['id'], $updatedata, $isupdate, $isreturn);
            if (!$isupdate) {
                DB::rollback();
                return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " exception for update record id : " . $findShift['id'] . " ShiftEnd Manual update failed"), 501);
            }
            //Audit Trails save
            $auditarray = [
                'Sid' => $findShift['Sid'],
                'Site_Id' => $params['Site_Id'],
                'Module' =>  'Shift Reopen',
                'Operation' => 'Update',
                'Created_By' => $username,
                'Created_Date' => date("Y-m-d H:i:s"),
                'Old_Value' => 'Shift_Id_' . $findShift['Shift_Id']
            ];
            $isreturn = true;
            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            DB::commit();
            return response()->json($this->GenerateResponse(200, [], "Shift Reopen SuccessFully..."), 200);
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    public function VerifyDailyShiftDataReport(Request $request)
    {
        // (this function is work for both side (in report dailyshift & shiftdata approve) because we want same data as show in dailyshift)
        try {
            DB::beginTransaction();
            $isfound = true;
            $isupdate = true;
            $isreturn = true;
            $issaved = true;
            $params = $request->except('_method', '_token');
            $username = Auth::guard('admin')->user()->Name;
            $ShiftId = is_array($params['Shift_Id']) ? $params['Shift_Id']['Shift_Id'] : 0;
            $data = ['Site_Id' => $params['Site_Id'], 'Shift_Id' => $ShiftId];
            $findShift = $this->shiftEndManualRepo->FindFirstByArgument($data, $isfound);
            if (count($findShift) == 0) {
                return response($this->GenerateResponse(442, [], 'ShiftId- ' . $ShiftId . ' is not found..'), 442);
            }
            $updatedata = ['Sid' => $findShift['Sid'], 'isShiftVerified' => 1]; //
            $update = $this->shiftEndManualRepo->Update($findShift['id'], $updatedata, $isupdate, $isreturn);
            if (!$isupdate) {
                DB::rollback();
                return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " exception for update record id : " . $findShift['id'] . " ShiftEnd Manual update failed"), 501);
            }
            //Add Shfit Verify Remark
            $ShiftJson = [
                "Shiftverfiyremark" => $params['shiftverifyremark']
            ];
            $updateShiftJson = $this->shiftEndManualRepo->UpdateShiftJson($findShift['id'], $ShiftJson, $isupdate);
            if (!$isupdate) {
                DB::rollback();
                return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " exception for update record id : " . $findShift['id'] . " ShiftEnd Manual(ShiftJson) update failed"), 501);
            }
            $findtrxdata = ['Site_Id' => $params['Site_Id'], 'Shift' => $params['Shift_Id']];
            $fintrx = $this->transactionsRepo->UpdateTrxForShiftverification($findtrxdata, $isupdate);
           $result = $this->transactionsRepo->GetTallySalesData($params, $isfound);
            if (!$isupdate) {
                DB::rollback();
                return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " exception for update record id : " . $findShift['id'] . " Transactions update failed"), 501);
            }
            //Audit Trails save
            $auditarray = [
                'Sid' => $findShift['Sid'],
                'Site_Id' => $params['Site_Id'],
                'Module' =>  'Shift Data Approved',
                'Operation' => 'Update',
                'Created_By' => $username,
                'Created_Date' => date("Y-m-d H:i:s"),
                'Old_Value' => 'Shift_Id_' . $ShiftId
            ];
            $isreturn = true;
            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);

            //for tallyprime api
            dispatch(new SendShiftDataToTallyPrimeJob($params));
            DB::commit();
            
            return response()->json($this->GenerateResponse(200, [], "Shift Data Verified SuccessFully..."), 200);
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Get Finance Data for approve
    public function GetFinanceData(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');

            $financedata = $this->transactionsRepo->GetFinanceDatForApprove($params, $isfound);
            $array_financedata = json_decode(json_encode($financedata), true);
            return response($this->GenerateResponse(200, $array_financedata, '', true), 200);
        } catch (Exception $ex) {
            $this->StoreException($ex);
            $message = $ex->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Approve Finance data (approve btn click in table) 
    public function ApproveFinancedata(Request $request)
    {
        try {
            $username = Auth::guard('admin')->user()->Name;
            $currentDateTime = DateTimeHelper::ZambiaDateTime();
            $params = $request->except('_method', '_token');
            $issaved = true;
            $isreturn = true;
            $primarykey = $params['shiftprimarykey'];
            $data = [
                'Sid' => $params['Sid'],
                'isShiftVerified' => 2,
                'Modified_By' => $username,
                'Modified_Date' => $currentDateTime
            ];
            $update = $this->shiftEndManualRepo->Update($primarykey, $data, $issaved, $isreturn);

            $ShiftJson = [
                'FinanceApproveRemark' => $params['Remark']
            ];
            $isupdate = true;
            $updateShiftJson = $this->shiftEndManualRepo->UpdateShiftJson($primarykey, $ShiftJson, $isupdate);
            if ($issaved) {
                //Audit Trails save
                $auditarray = [
                    'Sid' => $params['Sid'],
                    'Site_Id' => $params['Site_Id'],
                    'Module' =>  'Finance Data Approved',
                    'Operation' => 'Update',
                    'Created_By' => $username,
                    'Created_Date' => date("Y-m-d H:i:s"),
                    'Old_Value' => 'Shift_Id_' . $params['Shift_Id']
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                return response()->json($this->GenerateResponse(200, [], "Finance Data Approved SuccessFully..."), 200);
            } else {
                return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " exception for update record id : " . $params['shiftprimarykey'] . " Finance Data Update Failed"), 501);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //New Registration fetch for Approve And Reject 
    public function Newregistration()
    {
        try {
            $isfound = true;
            $newregistration =  $this->customerTempRepo->GetNewregistration($isfound);
            return response()->json($this->GenerateResponse(200, $newregistration, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //New Registration for Approve
    public function Approveregistration($id)
    {
        try {
            DB::beginTransaction();
            $isfound = true;
            $user = Auth::guard('admin')->user();
            $approveregistration = $this->customerTempRepo->Approveregistration($id, $isfound);
            // Decode the JSON in 'Cust_Json1'
            $userregisterdetails = json_decode($approveregistration['Cust_Json1']);
            if ($approveregistration) {

                if ($approveregistration['Cust_Type'] == 'WEB') {
                    $Customerno = [];
                    $Customerno = $this->customerRepo->GetCustomerno($isfound);
                    // Generate the Customer_No using the CustomerHelper
                    $generatedCustomerNo = CustomerHelper::GenrateCustomerNo($Customerno);

                    $params = [
                        'Sid' => [
                            [
                                'Sid' => '-1',
                                'Site_Id' => 'All Ro'
                            ]
                        ],
                        'Customer_No' => $generatedCustomerNo,
                        'Customer_Name' => $userregisterdetails->name,
                        'Country' => $userregisterdetails->division_code,
                        'Division_Id' => $userregisterdetails->division_code,
                        'Mobile_No' => $userregisterdetails->phone,
                        'Email' => $userregisterdetails->email,
                        'Customer_Type' => 'Advance',
                        'Discount_Jsonb' => [],
                        'Payment_Currency' => $userregisterdetails->currency_type,
                        'Address' => $userregisterdetails->address,
                        'Company_Register_No' => $userregisterdetails->company_registration_no,
                        'Opening_Balance' => '0',
                        'Customer_Amount' => '0',
                    ];

                    $isfound = true;
                    $issaved = true;
                    $isreturn = true;
                    // $params = $request->except('_method', '_token');

                    if (!isset($params['Sid']) || !is_array($params['Sid'])) {
                        return response()->json($this->GenerateResponse(400, [], "Invalid Site ID format."), 400);
                    }

                    $customer = ['Customer_No' => $params['Customer_No']];
                    $FindCustomerNo = $this->customerRepo->FindFirstByArgument($customer, $isfound);

                    if ($FindCustomerNo) {
                        return response()->json($this->GenerateResponse(442, [], "Customer No " . $params['Customer_No'] . " Already Exists..."), 442);
                    }

                    $params['Create_By'] = Auth::guard('admin')->user()->Name;
                    $params['Create_Date'] = date('Y-m-d H:i:s');

                    if ($params['Sid'][0]['Sid'] == -1) {
                        //Modified all sites get by division id (17122024)(By Gaurav)
                        $divisionlist = [$params['Division_Id']];
                        $sites = $this->siteListRepo->FindSiteByDivisionId($divisionlist, $isfound);
                        // $sites = $this->siteListRepo->Select('All', $isfound);
                        $params['AllSid'] = array_column($sites, 'id');
                    }

                    $siteIdsInSid = array_column($params['Sid'], 'Site_Id');
                    $siteIdsInDiscountJsonb = array_column($params['Discount_Jsonb'], 'Site_Id');

                    $allSite_Id = [];
                    $missingSiteIds = [];

                    if (in_array("All Ro", $siteIdsInSid)) {
                        //Modified all sites get by division id (17122024)(By Gaurav)
                        $divisionlist = [$params['Division_Id']];
                        $sites = $this->siteListRepo->FindSiteByDivisionId($divisionlist, $isfound);
                        // $sites = $this->siteListRepo->Select('All', $isfound);
                        $allSite_Id = array_column($sites, 'Site_Id');
                        $missingSiteIds = array_diff($allSite_Id, $siteIdsInDiscountJsonb);
                    } else {
                        $missingSiteIds = array_diff($siteIdsInSid, $siteIdsInDiscountJsonb);
                    }

                    $params['Discount_Jsonb_new'] = [];
                    // $products = ['Petrol', 'Diesel'];
                    $isfound = true;
                    $productslist_array =  $this->productListRepo->GetAllProductList($isfound);
                    for ($k = 0; $k < count($productslist_array); $k++) {
                        $products[$k] = $productslist_array[$k]['Product_Name'];
                    }

                    foreach ($missingSiteIds as $siteId) {
                        foreach ($products as $product) {
                            // Check if the original $params['Discount_Jsonb'] has "All Ro" for Site_Id
                            if (isset($params['Discount_Jsonb'][0]) && $params['Discount_Jsonb'][0]['Site_Id'] == "All Ro") {
                                // Get the discount for the current product (Petrol or Diesel)
                                $discountValue = 0;
                                foreach ($params['Discount_Jsonb'] as $discountItem) {
                                    if ($discountItem['Product'] == $product) {
                                        $discountValue = $discountItem['Discount'];
                                        break;
                                    }
                                }

                                // Use the found discount value for the new array
                                $params['Discount_Jsonb_new'][] = [
                                    'Site_Id' => $siteId,
                                    'Product' => $product,
                                    'Discount' => $discountValue
                                ];
                            } else {
                                // Fallback if the Site_Id is not "All Ro"
                                $params['Discount_Jsonb_new'][] = [
                                    'Site_Id' => $siteId,
                                    'Product' => $product,
                                    'Discount' => 0
                                ];
                            }
                        }
                    }

                    if (!empty($params['Discount_Jsonb']) && $params['Discount_Jsonb'][0]['Site_Id'] == "All Ro") {
                        $params['Discount_Jsonb_Final'] = $params['Discount_Jsonb_new'];
                    } else {
                        if (empty($params['Discount_Jsonb'])) {
                            $params['Discount_Jsonb_Final'] = $params['Discount_Jsonb_new'];
                        } else {
                            $params['Discount_Jsonb_Final'] = array_merge($params['Discount_Jsonb'], $params['Discount_Jsonb_new']);
                        }
                    }
                    $finalArray = [];

                    foreach ($params['Discount_Jsonb_Final'] as $discount) {
                        $product = [
                            'Site_Id' => $discount['Site_Id'],
                            'Product_Name' => $discount['Product']
                        ];
                        $ProductDetails = $this->productListRepo->FindProductForCustomer($product, $isfound);
                        //For specific country 5 (Division 5)(Zambia) (if Country Zambia then get Erp_Price inplace of Price)(18122024)
                        if (count($ProductDetails) > 0) {
                            $Price = $ProductDetails[0]['Price'];
                            if ($params['Country'] === 5) {
                                $Price = $ProductDetails[0]['Erp_Price'];
                            }
                            if ($ProductDetails) {
                                $custPrice = $Price - $discount['Discount'];

                                if ($custPrice <= 0) {
                                    throw new Exception(
                                        "Customer Price for Site_Id: " . $discount['Site_Id'] .
                                            " and Product: " . $discount['Product'] . " is less than or equal to 0."
                                    );
                                }
                                // $custPrice = max($custPrice, 1.00); (if Vlaue goes to negative then set 1 as default)
                                $finalArray[] = [
                                    'Site_Id' => $discount['Site_Id'],
                                    'Product' => $discount['Product'],
                                    'Discount' => $discount['Discount'],
                                    'Cust_Price' => $custPrice
                                ];
                            } else {
                                throw new Exception("Product details not found for Site_Id: " . $discount['Site_Id'] . " and Product: " . $discount['Product']);
                            }
                        }
                    }
                    $params['Discount_Jsonb_All'] = $finalArray;
                    $params['filepath'] = $approveregistration['Cust_Json2']; //For image path
                    $savecustomer = $this->customerRepo->Save($params, $issaved);
                    if ($savecustomer && $issaved) {
                        $savedata = [
                            'Name' => $params['Customer_No'],
                            'Login_Id' => $params['Customer_No'],
                            'Access' => $params['Customer_No'],
                            'password' => Hash::make($params['Customer_No']),
                            'Email' => $params['Email'],
                            'Role_Id' => 5,
                            'User_Type' => 5,
                            'Custid' => $savecustomer['id'],
                            'Create_By' => $params['Create_By'],
                            'Create_Date' => $params['Create_Date'],
                        ];
                        $saveuser = $this->userRepo->Save($savedata, $issaved, $isreturn);

                        if ($saveuser && $issaved) {
                            $userid = $saveuser['id'];
                            $sids = explode(',', $savecustomer['Sid']);

                            foreach ($sids as $sid) {
                                $data = [
                                    'User_Id' => $userid,
                                    'Sid' => $sid
                                ];
                                $exists = $this->siteAccessRepo->FindByArgument($data, $isfound);

                                if (!$exists) {
                                    $save = $this->siteAccessRepo->SaveSiteAccess($userid, trim($sid));
                                }
                            }
                            if ($save !== true || !$issaved) {
                                throw new Exception("Error saving user site access.");
                            }
                            //add in audit trails table
                            $auditarray = [
                                'Module' =>  'MDU WEB Customer Create',
                                'Operation' => 'Save',
                                'Created_By' => Auth::guard('admin')->user()->Login_Id,
                                'Created_Date' => date('Y-m-d H:i:s'),
                                'Old_Value' => 'CustomerNo_' . $params['Customer_No'],
                            ];
                            $isreturn = true;
                            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                            DB::commit();
                            if ($approveregistration) {
                                // Delete new registration from user when admin will reject the approval 
                                $deleteuserregistration = $this->userRepo->Deleteformuser($userregisterdetails);
                            }

                            //send email of user id and password 
                            try {
                                $email = $saveuser['Email'];
                                // $email = 'drashtifaldu55@gmail.com';
                                // $email = 'hardik.narodiya@relconsystems.com';
                                $title = 'Login Details';
                                $customer_details = ['email' => ''];
                                $template = 'emails.customer.newcustomer';
                                $maildatarray = [
                                    'Login_Id' => $params['Customer_No'],
                                    'Password' => $params['Customer_No'],
                                    'Customer_Name' => $params['Customer_Name']
                                ];
                                //send mail of new mdu customer after approve
                                // $sendmail = Mail::to($email)->send(new SendMail($title, $customer_details, $maildatarray,  $template));

                                $type = 5; //mdu customer after approve mail - web
                                $arr_postmaildata = [
                                    'email' => $email,
                                    'title' => $title,
                                    'customer_details' => $customer_details,
                                    'maildatarray' => $maildatarray,
                                    'template' => $template
                                ];
                                $ExecuteWPAPI = EmailHelper::SendEmaildata($type, $arr_postmaildata);
                            } catch (Exception $e) {
                                $this->StoreException($e);
                                $message = $e->getMessage();
                            }
                            // return response($this->GenerateResponse(200, [], "Customer " . $params['Customer_No'] . " Created Successfully..."), 200);
                            return response()->json($this->GenerateResponse(
                                200,
                                [
                                    'savecustomer' => $savecustomer,
                                    'message' => "Customer Registration Approve Succesfully" .
                                        "With Customer " . $params['Customer_Name']
                                ],
                                '',
                                true
                            ), 200);
                        }
                    }
                } else {
                    $Customerno = [];
                    $Customerno = $this->customerRepo->GetCustomerno($isfound);
                    // Generate the Customer_No using the CustomerHelper
                    $generatedCustomerNo = CustomerHelper::GenrateCustomerNo($Customerno);

                    $params = [
                        'Customer_No' => $generatedCustomerNo,
                        'Customer_Name' => $userregisterdetails->name,
                        'Country' => $userregisterdetails->division_code,
                        'Division_Id' => $userregisterdetails->division_code,
                        'Mobile_No' => $userregisterdetails->phone,
                        'Email' => $userregisterdetails->email,
                        'Customer_Type' => 'Advance',
                        'Payment_Currency' => $userregisterdetails->currency_type,
                        'Address' => $userregisterdetails->address,
                        'Opening_Balance' => '0',
                        'Customer_Amount' => '0',
                        'Ismducustomer' => 1 //MDU(Bowser) Customer
                    ];

                    $isfound = true;
                    $issaved = true;
                    $isreturn = true;

                    $customer = ['Customer_No' => $params['Customer_No']];
                    $FindCustomerNo = $this->customerRepo->FindFirstByArgument($customer, $isfound);

                    if ($FindCustomerNo) {
                        return response()->json($this->GenerateResponse(442, [], "Customer No " . $params['Customer_No'] . " Already Exists..."), 442);
                    }

                    $params['Create_By'] = Auth::guard('admin')->user()->Name;
                    $params['Create_Date'] = date('Y-m-d H:i:s');
                    $params['filepath'] = $approveregistration['Cust_Json2']; //For image path
                    $savecustomer = $this->customerRepo->Save($params, $issaved);
                    if ($savecustomer && $issaved) {
                        $issuccess = true;
                        //Set approve flag in custtemp table
                        $updatedata = ['Isapprove' => 2, 'Modified_By' => Auth::guard('admin')->user()->Login_Id, 'Modified_Date' => date('Y-m-d H:i:s')];
                        $updateFlag = $this->customerTempRepo->Update($id, $updatedata, $issuccess);
                        if (!$issuccess) {
                            return response()->json($this->GenerateResponse(442, [], "Customer " . $userregisterdetails->email . " Approve Faild..."), 442);
                        }
                        //add in audit trails table
                        $auditarray = [
                            'Module' =>  'MDU APP Customer Create',
                            'Operation' => 'Save',
                            'Created_By' => Auth::guard('admin')->user()->Login_Id,
                            'Created_Date' => date('Y-m-d H:i:s'),
                            'Old_Value' => 'CustomerNo_' . $params['Customer_No'],
                        ];
                        $isreturn = true;
                        $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                        DB::commit();
                        //send email of user id and password 
                        try {
                            $email = $userregisterdetails->email;
                            // $email = 'drashtifaldu55@gmail.com';
                            // $email = 'hardik.narodiya@relconsystems.com';
                            $title = 'Login Details';
                            $customer_details = ['email' => ''];
                            $template = 'emails.customerapp.newcustomerapp';
                            $maildatarray = [
                                'Login_Id' => $params['Customer_No'],
                                'Password' => $params['Customer_No'],
                                'Customer_Name' => $params['Customer_Name']
                            ];
                            //send mail mdu customer - app 
                            // $sendmail = Mail::to($email)->send(new SendMail($title, $customer_details, $maildatarray,  $template));

                            $type = 5; //mdu customer after approve mail - app
                            $arr_postmaildata = [
                                'email' => $email,
                                'title' => $title,
                                'customer_details' => $customer_details,
                                'maildatarray' => $maildatarray,
                                'template' => $template
                            ];
                            $ExecuteWPAPI = EmailHelper::SendEmaildata($type, $arr_postmaildata);
                        } catch (Exception $e) {
                            $this->StoreException($e);
                            $message = $e->getMessage();
                        }
                        return response($this->GenerateResponse(200, [], "Customer " . $params['Customer_No'] . " Created Successfully..."), 200);
                    }
                }
            }
            if (!$approveregistration) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception saving order");
            }
            return response()->json($this->GenerateResponse(200, [], "Customer Registration Approve Succesfully" . "With Customer " . $params['Customer_Name']), 200);
        } catch (Exception $ex) {
            DB::rollback();
            $this->StoreException($ex);
            $message = $ex->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //New Registration for Reject
    public function Rejectregistration($id)
    {
        try {
            $isfound = true;
            $isremove = 0;
            $rejectregistration = $this->customerTempRepo->Rejectregistration($id, $isfound);
            if ($rejectregistration) {
                // Decode the JSON in 'Extra'
                $userregisterdetails = json_decode($rejectregistration['Cust_Json1']);
                // Delete new registration from user when admin will reject the approval 
                $deleteuserregistration = $this->userRepo->Deleteformuser($userregisterdetails);
                //Delete From CustTemp Talbe
                $deleteTempCust = $this->customerTempRepo->Remove($rejectregistration['id'], $isfound, $isremove);
            }
            if (!$rejectregistration) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception not found customer from custtemp table");
            }
            return response()->json($this->GenerateResponse(200, [], "Customer Registration Rejected Succesfully..."), 200);
        } catch (Exception $ex) {
            $this->StoreException($ex);
            $message = $ex->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
