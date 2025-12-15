<?php

namespace App\Http\Controllers\Web;

use App\Helper\CustomerHelper;
use App\Helper\DateTimeHelper;
use App\Helper\EmailHelper;
use App\Helper\ImageHelper;
use App\Helper\SessionHelper;
use App\Helper\UserHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Customer\ChangepasswordRequest;
use App\Jobs\ProcessCustomerExcelUpdateJob;
use App\Jobs\ResetCustomerExcelProgress;
use App\Jobs\SendCustDiscountChangeMailJob;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\Mail\SendMail;
use App\ORM_Model\CountryList\Methods\CountryListInterface;
use App\ORM_Model\Currency\Methods\CurrencyInterface;
use App\ORM_Model\CustomerDetails\Methods\CustomerDetailsInterface;
use App\ORM_Model\CustomerTemp\Methods\CustomerTempInterface;
use App\ORM_Model\DivisionList\Methods\DivisionListInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Tools\OtherTrait;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Exception;
use App\ORM_Model\SiteAccess\Methods\SiteAccessInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\Users\Methods\UsersInterface;
use App\ORM_Model\ProductList\Methods\ProductListInterface;
use Facade\FlareClient\Stacktrace\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redis;

class CustomerController extends Controller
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
    private $customerTempRepo;
    private $currencyRepo;

    public function __construct(
        SiteListInterface $siteListInterface,
        UsersInterface $usersInterface,
        CountryListInterface $countryListInterface,
        CustomerDetailsInterface $customerDetailsInterface,
        ProductListInterface $productListInterface,
        SiteAccessInterface $siteAccessInterface,
        DivisionListInterface $divisionListInterface,
        AuditTrailsInterface $auditTrailsInterface,
        CustomerTempInterface $customerTempInterface,
        CurrencyInterface $currencyInterface
    ) {
        $this->userRepo = $usersInterface;
        $this->countryRepo = $countryListInterface;
        $this->customerRepo = $customerDetailsInterface;
        $this->siteListRepo = $siteListInterface;
        $this->siteAccessRepo = $siteAccessInterface;
        $this->productListRepo = $productListInterface;
        $this->divisionListRepo = $divisionListInterface;
        $this->auditTrailsRepo = $auditTrailsInterface;
        $this->customerTempRepo = $customerTempInterface;
        $this->currencyRepo = $currencyInterface;
    }

    //Get All country list for create/update page (Not working 14122024)
    public function GetCountryList()
    {
        try {
            $isfound = true;
            $CountryList = [];
            $CountryList = $this->countryRepo->GetCountry();
            return response()->json($this->GenerateResponse(200, ['CountryList' => $CountryList], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Get all division list work as country (14122024)
    public function GetDivisionList()
    {
        try {
            $isfound = true;
            $division = [];
            $sitelist = SessionHelper::GetSiteaccess();
            // $FindDivision = $this->divisionListRepo->FindDistinctDivision($sitelist);
            // $division = $this->divisionListRepo->FindDivisionListById($FindDivision);
            $division = $this->divisionListRepo->Select($isfound);
            if ($division === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, ['DivisionList' => $division], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //use for Customer (get sites by divisionid(as country id))
    public function GetSitesByDivisionid($divisionid)
    {
        try {
            $isfound = true;
            $sites = [];
            $sites = $this->siteListRepo->FindSiteByDivisionId([$divisionid], $isfound);
            if ($sites === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, $sites, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Get All customer list for index page
    public function GetCustomer()
    {
        try {
            $isfound = true;
            $CustomerList = [];
            $divisionlist = SessionHelper::GetDivisionaccess();
            $CustomerList = $this->customerRepo->GetCustomerListIndex($divisionlist, $isfound);
            return response()->json($this->GenerateResponse(200, ['CustomerList' => $CustomerList], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //get Customer_No from Customer_Details Table
    public function GetCustomerno()
    {
        try {
            $isfound = true;
            $Customerno = [];
            $Customerno = $this->customerRepo->GetCustomerno($isfound);

            // Generate the Customer_No using the CustomerHelper
            $generatedCustomerNo = CustomerHelper::GenrateCustomerNo($Customerno);

            return response()->json($this->GenerateResponse(200, ['Customerno' => $generatedCustomerNo], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //get currency list for all drop-down box
    public function getcurrencylist()
    {
        try {
            $isfound = true;
            $currencylist = $this->currencyRepo->Getcurrencylist($isfound);

            return response()->json($this->GenerateResponse(200, $currencylist, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    // Create Customer(by GK)
    public function CreateCustomer(Request $request)
    {
        try {
            DB::beginTransaction();

            $isfound = true;
            $issaved = true;
            $isreturn = true;
            $params = $request->except('_method', '_token');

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
                        'Module' =>  'Customer Create',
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
                        //send mail to customer of new customer
                        // $sendmail = Mail::to($email)->send(new SendMail($title, $customer_details, $maildatarray,  $template));

                        //New Mail Sent (19082025)
                        $type = 5; //customer create mail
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
                    return response($this->GenerateResponse(200, [], "Customer " . $params['Customer_Name'] . " Created Successfully..."), 200);
                }
            }
            return response()->json($this->GenerateResponse(442, [], "Please Try again Later..."), 442);
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            return response($this->GenerateResponse(500, [], $e->getMessage()), 500);
        }
    }

    //Using file upload create customer(04022025)
    public function CreateCustomerUpload(Request $request)
    {
        try {
            // DB::beginTransaction();
            $isfound = true;
            $issaved = true;
            $isreturn = true;
            $paramsget = $request->except('_method', '_token');
            if (!is_array($paramsget) || empty($paramsget)) {
                return response()->json($this->GenerateResponse(400, [], "Invalid input data format."), 400);
            }
            $responses = [];
            foreach ($paramsget as $params) {
                // Check if customer already exists
                $customer = ['Customer_No' => $params['Customer_No']];
                $FindCustomerNo = $this->customerRepo->FindFirstByArgument($customer, $isfound);
                if (!is_array($FindCustomerNo) || empty($FindCustomerNo)) {
                    $params['Create_By'] = Auth::guard('admin')->user()->Name;
                    $params['Create_Date'] = date('Y-m-d H:i:s');

                    // If Sid is -1, fetch all sites under the given Division_Id
                    if ($params['Sid'] == -1) {
                        $divisionlist = [$params['Division_Id']];
                        $sites = $this->siteListRepo->FindSiteByDivisionId($divisionlist, $isfound);
                        $params['AllSid'] = array_column($sites, 'id');
                    }
                    // Determine which sites need to be processed
                    $allSite_Id = [];
                    $missingSiteIds = [];
                    if ($params['Site_Id'] == "All Ro") {
                        $divisionlist = [$params['Division_Id']];
                        $sites = $this->siteListRepo->FindSiteByDivisionId($divisionlist, $isfound);
                        $allSite_Id = array_column($sites, 'Site_Id');
                        $siteIdsInDiscountJsonb = isset($params['Discount_Jsonb']) ? array_column($params['Discount_Jsonb'], 'Site_Id') : [];
                        $missingSiteIds = array_diff($allSite_Id, $siteIdsInDiscountJsonb);
                    }
                    // Process Discounts
                    $params['Discount_Jsonb_new'] = [];
                    $products = ['Petrol', 'Diesel'];
                    foreach ($missingSiteIds as $siteId) {
                        foreach ($products as $product) {
                            $discountValue = 0;
                            if (isset($params['Discount_Jsonb'][0]) && $params['Discount_Jsonb'][0]['Site_Id'] == "All Ro") {
                                foreach ($params['Discount_Jsonb'] as $discountItem) {
                                    if ($discountItem['Product'] == $product) {
                                        $discountValue = $discountItem['Discount'];
                                        break;
                                    }
                                }
                            }
                            $params['Discount_Jsonb_new'][] = [
                                'Site_Id' => $siteId,
                                'Product' => $product,
                                'Discount' => $discountValue
                            ];
                        }
                    }
                    // Merge new discount data with existing discounts
                    if (!empty($params['Discount_Jsonb']) && $params['Discount_Jsonb'][0]['Site_Id'] == "All Ro") {
                        $params['Discount_Jsonb_Final'] = $params['Discount_Jsonb_new'];
                    } else {
                        $params['Discount_Jsonb_Final'] = empty($params['Discount_Jsonb']) ?
                            $params['Discount_Jsonb_new'] : array_merge($params['Discount_Jsonb'], $params['Discount_Jsonb_new']);
                    }
                    // Calculate final discounted prices
                    $finalArray = [];
                    foreach ($params['Discount_Jsonb_Final'] as $discount) {
                        $product = [
                            'Site_Id' => $discount['Site_Id'],
                            'Product_Name' => $discount['Product']
                        ];
                        $ProductDetails = $this->productListRepo->FindProductForCustomer($product, $isfound);
                        if (!$ProductDetails) {
                            throw new Exception("Product details not found for Site_Id: " . $discount['Site_Id'] . " and Product: " . $discount['Product']);
                        }
                        // For Zambia, use ERP price instead of normal price
                        $Price = ($params['Country'] === 5) ? $ProductDetails[0]['Erp_Price'] : $ProductDetails[0]['Price'];
                        $custPrice = max($Price - $discount['Discount'], 1.00);
                        $finalArray[] = [
                            'Site_Id' => $discount['Site_Id'],
                            'Product' => $discount['Product'],
                            'Discount' => $discount['Discount'],
                            'Cust_Price' => $custPrice
                        ];
                    }
                    $params['Discount_Jsonb_All'] = $finalArray;
                    $savecustomer = $this->customerRepo->Save($params, $issaved);
                    if (!$savecustomer || !$issaved) {
                        return ['status' => 442, 'message' => "Customer " . $params['Customer_No'] . " could not be created."];
                    }
                    // Create User
                    $savedata = [
                        'Name' => $params['Customer_No'],
                        'Login_Id' => $params['Customer_No'],
                        'Access' => $params['Password'],
                        'password' => Hash::make($params['Password']),
                        'Email' => $params['Email'] ?? null,
                        'Role_Id' => 5,
                        'User_Type' => 5,
                        'Custid' => $savecustomer['id'],
                        'Create_By' => $params['Create_By'],
                        'Create_Date' => $params['Create_Date'],
                    ];
                    $saveuser = $this->userRepo->Save($savedata, $issaved, $isreturn);
                    if (!$saveuser || !$issaved) {
                        return response()->json($this->GenerateResponse(442, [], "User creation failed. Please Try Again Later..."), 442);
                    }
                    // Assign site access to user
                    $userid = $saveuser['id'];
                    $sids = is_array($savecustomer['Sid']) ? $savecustomer['Sid'] : explode(',', $savecustomer['Sid']);
                    foreach ($sids as $sid) {
                        $data = ['User_Id' => $userid, 'Sid' => trim($sid)];
                        if (!$this->siteAccessRepo->FindByArgument($data, $isfound)) {
                            $save = $this->siteAccessRepo->SaveSiteAccess($userid, trim($sid));
                            if ($save !== true || !$issaved) {
                                throw new Exception("Error saving user site access.");
                            }
                        }
                    }
                    // Add audit log
                    $auditarray = [
                        'Module' =>  'Customer Excel',
                        'Operation' => 'Save',
                        'Created_By' => Auth::guard('admin')->user()->Login_Id,
                        'Created_Date' => date('Y-m-d H:i:s'),
                        'Old_Value' => 'CustomerNo_' . $params['Customer_No'],
                    ];
                    $this->auditTrailsRepo->Save($auditarray, $issaved, true);
                    // $responses[] = $response;  // Store array instead of stopping execution
                }
            }
            // DB::commit();
            return response()->json($this->GenerateResponse(200, $responses, "Customers processed successfully."), 200);
        } catch (Exception $e) {
            // DB::rollback();
            $this->StoreException($e);
            return response()->json($this->GenerateResponse(500, [], $e->getMessage()), 500);
        }
    }

      //Using file upload create Authperson(04022025)
      public function CreateAuthUpload(Request $request)
      {
          try {
              // DB::beginTransaction();
              $isfound = true;
              $issaved = true;
              $isreturn = true;
              $paramsget = $request->except('_method', '_token');
              if (!is_array($paramsget) || empty($paramsget)) {
                  return response()->json($this->GenerateResponse(400, [], "Invalid input data format."), 400);
              }
              $responses = [];
              foreach ($paramsget as $params) {
                  // Check if customer already exists
                  $customer = ['Customer_No' => $params['Customer_No']];
                  $FindCustomerNo = $this->customerRepo->FindFirstByArgument($customer, $isfound);
                  if (!is_array($FindCustomerNo) || empty($FindCustomerNo)) {
                      $params['Create_By'] = Auth::guard('admin')->user()->Name;
                      $params['Create_Date'] = date('Y-m-d H:i:s');
  
                      // If Sid is -1, fetch all sites under the given Division_Id
                     
                      // Determine which sites need to be processed
                      $allSite_Id = [];
                      $missingSiteIds = [];
                   
                      // Process Discounts
                   
                      
                      $savecustomer = $this->customerRepo->Save($params, $issaved);
                      if (!$savecustomer || !$issaved) {
                          return ['status' => 442, 'message' => "Customer " . $params['Customer_No'] . " could not be created."];
                      }
                      // Create User
                      $savedata = [
                          'Name' => $params['Name'],
                          'Login_Id' => $params['Login_Id'],
                          'Access' => $params['Password'],
                          'password' => Hash::make($params['Password']),
                          'Email' => $params['Email'] ?? null,
                          'Role_Id' => 7,
                          'User_Type' => 7,
                          'Custid' => $savecustomer['id'],
                          'Create_By' => $params['Create_By'],
                          'Create_Date' => $params['Create_Date'],
                      ];
                      $saveuser = $this->userRepo->Save($savedata, $issaved, $isreturn);
                      if (!$saveuser || !$issaved) {
                          return response()->json($this->GenerateResponse(442, [], "User creation failed. Please Try Again Later..."), 442);
                      }
                      // Assign site access to user
                      $userid = $saveuser['id'];
                      $sids = is_array($savecustomer['Sid']) ? $savecustomer['Sid'] : explode(',', $savecustomer['Sid']);
                      foreach ($sids as $sid) {
                          $data = ['User_Id' => $userid, 'Sid' => trim($sid)];
                          if (!$this->siteAccessRepo->FindByArgument($data, $isfound)) {
                              $save = $this->siteAccessRepo->SaveSiteAccess($userid, trim($sid));
                              if ($save !== true || !$issaved) {
                                  throw new Exception("Error saving user site access.");
                              }
                          }
                      }
                      // Add audit log
                      $auditarray = [
                          'Module' =>  'Customer Create',
                          'Operation' => 'Save',
                          'Created_By' => Auth::guard('admin')->user()->Login_Id,
                          'Created_Date' => date('Y-m-d H:i:s'),
                          'Old_Value' => 'CustomerNo_' . $params['Customer_No'],
                      ];
                      $this->auditTrailsRepo->Save($auditarray, $issaved, true);
                      // $responses[] = $response;  // Store array instead of stopping execution
                  }
              }
              // DB::commit();
              return response()->json($this->GenerateResponse(200, $responses, "Customers processed successfully."), 200);
          } catch (Exception $e) {
              // DB::rollback();
              $this->StoreException($e);
              return response()->json($this->GenerateResponse(500, [], $e->getMessage()), 500);
          }
      }
  

    // Get Customer For Update
    public function Getprimarycustomer($id)
    {
        $isfound = true;
        try {
            $FindCustomer = [];
            $sites = [];
            $findRow = ['id' => $id];
            $FindCustomer = $this->customerRepo->FindFirstByArgument($findRow, $isfound);
            if ($FindCustomer) {
                //Fins sites as same as above while customer create page
                $sites = $this->siteListRepo->FindSiteByDivisionId([$FindCustomer['Country']], $isfound);
                if ($sites === null || !$isfound) {
                    throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
                }
            }
            return response()->json($this->GenerateResponse(200, ['CustomerRow' => $FindCustomer, 'sites' => $sites], '', true), 200);
        } catch (Exception $ex) {
            $this->WriteGeneralException($ex);
            if (config('app.env') === 'local') { //set to local in env file to indentify the error
                return response()->json($ex->getMessage(), 500);
            } else {
                return response($this->GenerateResponse(500, [], 'Server Error : Try again later.'), 500);
            }
        }
    }

    // Update Customer(by Gaurav)
    public function UpdateCustomer(Request $request)
    {
        try {
            DB::beginTransaction();
            $isfound = true;
            $issaved = true;
            $isreturn = true;
            $params = $request->except('_method', '_token');

            if (!isset($params['Sid']) || !is_array($params['Sid'])) {
                return response()->json($this->GenerateResponse(400, [], "Invalid Site ID format."), 400);
            }

            $FindCustomer = $this->customerRepo->Search($params['rowid'], $isfound);
            if (!$FindCustomer) {
                return response()->json($this->GenerateResponse(442, [], "Customer id " . $params['rowid'] . " Not Found..."), 442);
            }
            $params['Modified_By'] = Auth::guard('admin')->user()->Name;
            $params['Modified_Date'] = date('Y-m-d H:i:s');

            //Check if There is All Sites or not in sid array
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

            // if all ro found in sitesid(upperdrop) and lower discount selected ro match or not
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

                if (count($ProductDetails) > 0) {
                    if ($ProductDetails) {
                        //For specific country 5 (Division 5)(Zambia) (if Country Zambia then get Erp_Price inplace of Price)(18122024)
                        $Price = $ProductDetails[0]['Price'];
                        if ($params['Country'] === 5) {
                            $Price = $ProductDetails[0]['Erp_Price'];
                        }
                        $custPrice = $Price - $discount['Discount'];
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
            $updcustomer = $this->customerRepo->Update($params['rowid'], $params, $issaved);
            if ($updcustomer && $issaved) {
                $finduser = ['Login_Id' => $params['Customer_No']];
                $FindcustomerUser = $this->userRepo->FindFirstByArgument($finduser, $isfound);
                if ($params['Email'] != $FindcustomerUser['Email']) {
                    $upddata = [
                        'Email' => $params['Email'],
                        'Create_By' => $params['Modified_By'],
                        'Create_Date' => $params['Modified_Date'],
                    ];
                    $upduser = $this->userRepo->Update($FindcustomerUser['id'], $upddata, $issaved, $isreturn);
                }
                if ($issaved) {
                    $userid = $FindcustomerUser['id'];
                    $sids = explode(',', $updcustomer['Sid']);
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
                    //delete other sites access which are not found in $sids but in might be found in table 
                    $delete = $this->siteAccessRepo->DeleteCustomerSiteAccess($userid, $sids);
                    //add in audit trails table
                    $alldata = json_encode([
                        'old_data' => $FindCustomer,
                        'new_data' => $updcustomer
                    ]);
                    $auditarray = [
                        'Module' =>  'Customer Update',
                        'Operation' => 'Update',
                        'Created_By' => Auth::guard('admin')->user()->Login_Id,
                        'Created_Date' => date('Y-m-d H:i:s'),
                        'Old_Value' => 'CustomerNo_' . $params['Customer_No'],
                        'Extra' => $alldata
                        // 'New_Value' => 'New_Price ' . $findFirst['New_Price']
                    ];
                    $isreturn = true;
                    $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                    DB::commit();
                    return response($this->GenerateResponse(200, [], "Customer " . $params['Customer_Name'] . " Updated Successfully..."), 200);
                }
            }
            return response()->json($this->GenerateResponse(442, [], "Please Try again Later..."), 442);
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function DeleteCustomer($id)
    {
        try {
            DB::beginTransaction();
            $isfound = true;
            $issaved = true;
            $findRow = ['id' => $id];
            $FindCustomer = $this->customerRepo->FindFirstByArgument($findRow, $isfound);
            if (!$FindCustomer || !$isfound) {
                throw new Exception("Customer not found with ID: " . $id);
            }
            $findby = [
                'Login_Id' => $FindCustomer['Customer_No'],
                'Role_Id' => 5
            ];
            $user = $this->userRepo->FindFirstByArgument($findby, $isfound);
            // Delete the customer
            $deleteCustomer = $this->customerRepo->DeleteCustomer($FindCustomer['id'], $isfound, $removecount = 0);
            if (!$deleteCustomer) {
                DB::rollback();
                return response($this->GenerateResponse(442, [], 'Customer delete operation failed. Please try again.'), 442);
            }
            if (isset($user['id'])) {
                $deleteSiteAccess = $this->siteAccessRepo->DeleteSiteAccess($user['id']);
                $deleteUser = $this->userRepo->DeleteUser($user['id']);
            }
            // Delete all attendants for the customer if user exists
            if ($deleteUser == true) {
                $deleteAllCustid = $this->userRepo->DeleteUserByCustid($user['Custid']);
            }
            //add in audit trails table
            $auditarray = [
                'Module' =>  'Customer Delete',
                'Operation' => 'Delete',
                'Created_By' => Auth::guard('admin')->user()->Login_Id,
                'Created_Date' => date('Y-m-d H:i:s'),
                'Old_Value' => 'CustomerNo_' . $FindCustomer['Customer_No'],
            ];
            $isreturn = true;
            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            DB::commit();
            return response($this->GenerateResponse(200, [], 'Customer deleted successfully.'), 200);
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            return response($this->GenerateResponse(500, [], $e->getMessage()), 500);
        }
    }
    //Get customer list For Customer Report
    public function Customerlist()
    {
        try {
            $isfound = true;
            $user = Auth::guard('admin')->user();
            $divisionlist = SessionHelper::GetDivisionaccess();
            $customer = $this->customerRepo->GetCustomer($divisionlist, $isfound);
            if ($customer === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, ['customerlist' => $customer, 'user' => $user], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //For Order CustomerList
    public function CustlistOrdReport()
    {
        try {
            $isfound = true;
            $customer = [];
            return response()->json($this->GenerateResponse(200,  $customer, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    // Active and Inactive Customer
    public function Customerenabledisable(Request $request)
    {
        $isreturn = true;
        $issaved = true;
        try {
            $params = $request->except('_method', '_token');
            $primarykey = (int)$params['id'];
            $Status['Status'] = $params['status'];
            $updatecustomer = $this->customerRepo->Update($primarykey, $Status, $issaved, $isreturn);
            $message =   $params['status'] == "InActive" ?   'User Inactive successfully' : 'User Active successfully';
            if ($updatecustomer) {
                $auditarray = [
                    'Module' => "Customer",
                    'Operation' => $params['status'] == "Active" ?   "User Active" : "User Inactive",
                    'Old_Value' => 'Custid_' . $params['id'],
                    'New_Value' => $params['status'],
                    'Created_By' =>  Auth::guard('admin')->user()->Login_Id,
                    'Created_Date' => date('Y-m-d H:i:s')
                ];
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                return response()->json($this->GenerateResponse(200, [], $message), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Search Customer Data
    public function SearchCustomerData($value)
    {
        $isfound = true;
        $issuccess = true;
        $list = $value;
        try {
            $data = [];
            $divisionlist = SessionHelper::GetDivisionaccess();
            //get data for Search of Customer            
            $data = $this->customerRepo->GetSearchCustomerData($divisionlist, $list, $isfound);
            // $data  = json_decode(json_encode($data), true);
            return response()->json($this->GenerateResponse(200, ['CustomerList' => $data], '', true), 200);
        } catch (Exception $ex) {
            $this->StoreException($ex);
            return response()->json($this->GenerateResponse(500));
        }
    }

    // For Change Password Get User Login
    public function getuserlogin()
    {
        try {
            $isfound = true;
            $user = Auth::guard('admin')->user();
            $data = [
                'id' => $user['id']
            ];
            if ($user['Role_Id'] != 1 || $user['Role_Id'] != 2) {
                $user1 = $this->userRepo->Selectbyid($data, $isfound);
                if ($user1 === null || !$isfound) {
                    throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
                }
                $userarr = [];
                $login_id['Login_Id'] = '';
                foreach ($user1 as $val) {
                    $userarr[] = [
                        'id' => $val['id'],
                        'Name' => $val['Name'],
                        'Login_Id' => $val['Login_Id'],
                    ];
                    $login_id['Login_Id'] = $userarr[0]['Login_Id'];
                }
                return response()->json($this->GenerateResponse(200, $login_id, '', true), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    // For Change or Update Password.....
    public function updatepass(ChangepasswordRequest $request)
    {
        $isfound = true;
        $issaved = true;
        $wantreturn = false;
        try {
            DB::beginTransaction();
            $params = $request->except('_method', '_token');
            // $user1 = Auth::guard('admin')->user();
            $findby = [
                'Login_Id' => $params['Login_Id']
            ];
            $user = $this->userRepo->Selectbyloginid($findby, $isfound);
            if (!$isfound) {
                return response($this->GenerateResponse(500, []), 500);
            }
            $ispasswordok = false;
            $params = UserHelper::PasswordVerify($params, $user, $ispasswordok);
            if (!$ispasswordok) {
                return response($this->GenerateResponse(400, [], 'Invalid password provided.. Try again'), 400);
            }
            $params['Access'] = $params['password'];
            $params['password'] = Hash::make($params['password']);
            $update = $this->userRepo->Update($user[0]['id'], $params, $issaved);
            if (!$update) {
                return response($this->GenerateResponse(400, [], 'OOps..Something went wrong. Try again'), 400);
            }
            //add in audit trails table
            $auditarray = [
                'Module' =>  'Customer Password',
                'Operation' => 'Update',
                'Created_By' => Auth::guard('admin')->user()->Login_Id,
                'Created_Date' => date('Y-m-d H:i:s'),
                'Old_Value' => 'Old_' . $params['old_password'],
                'New_Value' => 'New_' . $params['Access']
            ];
            $isreturn = true;
            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            DB::commit();
            return response($this->GenerateResponse(200, [], "User-" . $params['Login_Id'] . " Password Updated successfully"), 200);
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    // Update Customer by Excel File Job (by Gaurav)
    // public function Updatecustomerwithexceljob(Request $request)
    // {
    //     try {
    //         dispatch(new ProcessCustomerExcelUpdateJob($request->all()));
    //         return response($this->GenerateResponse(200, [], "Job dispatched successfully"), 200);
    //     } catch (Exception $e) {
    //         $this->StoreException($e);
    //         $message = $e->getMessage();
    //         return response($this->GenerateResponse(500, [], $message), 500);
    //     }
    // }

    public function Updatecustomerwithexceljob(Request $request)
    {
        try {
            dispatch(new ProcessCustomerExcelUpdateJob($request->all()));
            return response($this->GenerateResponse(200, [], "Job dispatched successfully"), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            return response($this->GenerateResponse(500, [], $e->getMessage()), 500);
        }
    }

    // Update Customer by Excel File (by Gaurav)
    public function Updatecustomerwithexcel(Request $request)
    {
        try {
            $params = $request->except('_method', '_token');
            $redisKey = "customer_excel_update_progress:";
            $total = count($params);
            $processed = 0;
            // DB::beginTransaction();
            $isfound = true;
            $issaved = true;
            $isreturn = true;
            $paramsget = $request->except('_method', '_token');
            if (!is_array($paramsget) || empty($paramsget)) {
                return response()->json($this->GenerateResponse(400, [], "Invalid input data format."), 400);
            }
            $responses = [];
            foreach ($paramsget as $params) {
                $customerMailDetails = [];
                $Price_Discount = [];
                $customer = ['Customer_No' => $params['Customer_No']];
                $FindCustomerNo = $this->customerRepo->FindFirstByArgument($customer, $isfound);
                if ($FindCustomerNo == null) {
                    Log::alert('Updatecustomerwithexcel_' . $params['Customer_No']);
                    $processed++;
                    $percent = intval(($processed / $total) * 100);
                    Redis::set($redisKey, 'Processing:' . $percent);
                    continue;
                }

                //this array is in use for send new customer update details to customer(05052025)(GK)
                $customerMailDetails[] = [
                    'Customer_No' => $FindCustomerNo['Customer_No'],
                    'Customer_Name' => $FindCustomerNo['Customer_Name'],
                    'Mobile_No' => $FindCustomerNo['Mobile_No'],
                    'Email' => $FindCustomerNo['Email'],
                    // 'Email' => 'patelgaurav0754@gmail.com',
                ];

                if ($FindCustomerNo == null) {
                    Log::alert($params['Customer_No']);
                    $processed++;
                    $percent = intval(($processed / $total) * 100);
                    Redis::set($redisKey, 'Processing:' . $percent);
                    continue;
                }

                $params['Sid'][0]['Sid'] = -1;
                $params['Sid'][0]['Site_Id'] = "All Ro";
                $params['rowid'] = $FindCustomerNo['id'];
                $params['Site_Id'] = "All Ro";
                $params['Division_Id'] = $FindCustomerNo['Country'];
                $params['Country'] = $FindCustomerNo['Country'];
                // if ($params['Payment_Currency'] === 'Zmw') {
                //     $params['Payment_Currency'] = 1;
                // }

                // Ensure Discount_Jsonb exists and is an array
                $params['Discount_Jsonb'] = [];

                // Add Petrol Discount entry if Petrol Discount is set
                if (isset($params['Petrol Discount'])) {
                    $params['Discount_Jsonb'][] = [
                        'Site_Id'  => "All Ro",
                        'Product'  => "Petrol",
                        'Discount' => $params['Petrol Discount'],
                    ];
                }

                // Add Diesel Discount entry if Diesel Discount is set
                if (isset($params['Diesel Discount'])) {
                    $params['Discount_Jsonb'][] = [
                        'Site_Id'  => "All Ro",
                        'Product'  => "Diesel",
                        'Discount' => $params['Diesel Discount'],
                    ];
                }

                if (!isset($params['Sid']) || !is_array($params['Sid'])) {
                    return response()->json($this->GenerateResponse(400, [], "Invalid Site ID format."), 400);
                }

                $FindCustomer = $this->customerRepo->Search($params['rowid'], $isfound);
                if (!$FindCustomer) {
                    return response()->json($this->GenerateResponse(442, [], "Customer id " . $params['rowid'] . " Not Found..."), 442);
                }
                // $params['Modified_By'] = Auth::guard('admin')->user()->Name;
                $params['Modified_By'] = "Admin";
                $params['Modified_Date'] = date('Y-m-d H:i:s');

                //Check if There is All Sites or not in sid array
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

                // if all ro found in sitesid(upperdrop) and lower discount selected ro match or not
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

                    if (count($ProductDetails) > 0) {
                        if ($ProductDetails) {
                            //For specific country 5 (Division 5)(Zambia) (if Country Zambia then get Erp_Price inplace of Price)(18122024)
                            $Price = $ProductDetails[0]['Price'];
                            if ($params['Country'] === 5) {
                                $Price = $ProductDetails[0]['Erp_Price'];
                            }
                            $custPrice = $Price - $discount['Discount'];
                            // $custPrice = max($custPrice, 1.00); (if Vlaue goes to negative then set 1 as default)
                            $finalArray[] = [
                                'Site_Id' => $discount['Site_Id'],
                                'Product' => $discount['Product'],
                                'Discount' => $discount['Discount'],
                                'Cust_Price' => number_format($custPrice, 2, '.', '')
                            ];
                        } else {
                            throw new Exception("Product details not found for Site_Id: " . $discount['Site_Id'] . " and Product: " . $discount['Product']);
                        }
                    }
                }
                $params['Discount_Jsonb_All'] = $finalArray;
                $updcustomer = $this->customerRepo->Update($params['rowid'], $params, $issaved);
                if ($updcustomer && $issaved) {
                    $finduser = ['Login_Id' => $params['Customer_No']];
                    $FindcustomerUser = $this->userRepo->FindFirstByArgument($finduser, $isfound);
                    if (isset($params['Email'])) {
                        if ($params['Email'] != $FindcustomerUser['Email']) {
                            $upddata = [
                                'Email' => $params['Email'],
                                'Create_By' => $params['Modified_By'],
                                'Create_Date' => $params['Modified_Date'],
                            ];
                            $upduser = $this->userRepo->Update($FindcustomerUser['id'], $upddata, $issaved, $isreturn);
                        }
                    }
                    if ($issaved) {
                        $userid = $FindcustomerUser['id'];
                        $sids = explode(',', $updcustomer['Sid']);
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
                        //delete other sites access which are not found in $sids but in might be found in table 
                        $delete = $this->siteAccessRepo->DeleteCustomerSiteAccess($userid, $sids);

                        //this array is in use for send new customer update details to customer(05052025)(GK)
                        $oldDiscounts = json_decode($FindCustomerNo['Discount_Jsonb'], true);
                        $newDiscounts = $params['Discount_Jsonb_All'];
                        $Price_Discount = [];

                        foreach ($oldDiscounts as $old) {
                            foreach ($newDiscounts as $new) {
                                if (
                                    $old['Site_Id'] === $new['Site_Id'] &&
                                    $old['Product'] === $new['Product']
                                ) {
                                    $Price_Discount[] = [
                                        'Customer_No' => $FindCustomerNo['Customer_No'],
                                        'Customer_Name' => $FindCustomerNo['Customer_Name'],
                                        'Site_Id' => $old['Site_Id'],
                                        'Product' => $old['Product'],
                                        'Old_Discount' => $old['Discount'],
                                        'New_Discount' => $new['Discount'],
                                        'Old_Cust_Price' => $old['Cust_Price'],
                                        'New_Cust_Price' => $new['Cust_Price'],
                                        'CurrentDate' =>  date('Y-m-d',  strtotime(DateTimeHelper::ZambiaDateTime()))
                                    ];
                                }
                            }
                        }

                        // dispatch(new SendCustDiscountChangeMailJob($customerMailDetails, $Price_Discount));

                        //add in audit trails table
                        $auditarray = [
                            'Module' =>  'Customer Excel',
                            'Operation' => 'Update',
                            'Created_By' => "Admin",
                            'Created_Date' => date('Y-m-d H:i:s'),
                            'Old_Value' => 'CustomerNo_' . $params['Customer_No'],
                            // 'New_Value' => 'New_Price ' . $findFirst['New_Price']
                        ];
                        $isreturn = true;
                        $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                        // DB::commit();
                    }
                }
                // $processed++;
                // $percent = intval(($processed / $total) * 100);
                // Redis::set($redisKey, 'Processing:' . $percent);
                $processed++;
                $percent = intval(($processed / $total) * 100);
                Redis::set($redisKey, 'Processing:' . $percent);

                // Dispatch delayed reset if completed
                if ($percent === 100) {
                    dispatch((new ResetCustomerExcelProgress($redisKey))->delay(now()->addSeconds(30)));
                }
            }
            return response($this->GenerateResponse(200, [], "Updated Successfully..."), 200);
        } catch (Exception $e) {
            // DB::rollback();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    // Update Customer by Excel File (03042025)
    public function UpdatecustomerMoneywithexcel(Request $request)
    {
        try {
            DB::beginTransaction();
            $isfound = true;
            $issaved = true;
            $isreturn = true;
            $paramsget = $request->except('_method', '_token');
            if (!is_array($paramsget) || empty($paramsget)) {
                return response()->json($this->GenerateResponse(400, [], "Invalid input data format."), 400);
            }
            $responses = [];
            foreach ($paramsget as $params) {
                $customer = ['Customer_No' => $params['Customer_No']];
                $FindCustomerNo = $this->customerRepo->FindFirstByArgument($customer, $isfound);
                if ($FindCustomerNo == null) {
                    Log::alert($params['Customer_No']);
                    continue;
                }
                $params['rowid'] = $FindCustomerNo['id'];
                $updcustomer = $this->customerRepo->Update($params['rowid'], $params, $issaved);
            }
            DB::commit();
            return response($this->GenerateResponse(200, [], "Updated Successfully..."), 200);
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //get xlsx file of all customer
    public function AllCustomerExport()
    {
        $issuccess = true;
        try {
            $divisionlist = SessionHelper::GetDivisionaccess();
            $CustomerList = [];
            $CustomerList = $this->customerRepo->ExportAllCustomer($divisionlist);

            return response()->json($CustomerList);
            $temparray = [];
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function getCustomerUpdateProgress()
    {
        $redisKey = "customer_excel_update_progress:";
        $status = Redis::get($redisKey) ?? 'not_started';
        // Log::alert($status);
        // return response()->json(['status' => $status]);
        return response($this->GenerateResponse(200, ['status' => $status], '', true), 200);
    }

    public function uploadDocuments(Request $request)
    {
        try {
            $params = $request->except('_method', '_token');
            $user = Auth::guard('admin')->user();
            $loginId = $user->Login_Id;

            $fields = [
                'Incorporationimage',
                'Identificationimage',
                'Addressimage',
                'Activitiesimage',
                'Bankimage',
            ];

            $storedFilePaths = [];

            foreach ($fields as $field) {
                if ($request->hasFile($field)) {
                    foreach ($request->file($field) as $index => $file) {
                        $filename = $loginId . '_' . $field . '_' . time() . '_' . $index . '.' . $file->getClientOriginalExtension();

                        // Upload the file using helper
                        $path = ImageHelper::UserDocumentUpload($loginId, $filename, $file);

                        // Save relative path
                        $storedFilePaths[$field][] = $path;
                    }
                }
            }
            $userdocument = $this->userRepo->updatephoto($loginId, $storedFilePaths);
            Session::put('User', $userdocument);

            $userdocument = $this->customerTempRepo->updatephotowithalldata($loginId, $storedFilePaths);


            return response($this->GenerateResponse(200, [], "Documents uploaded successfully. PLease wait for approval..."), 200);
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            return response($this->GenerateResponse(500, [], $e->getMessage()), 500);
        }
    }
}
