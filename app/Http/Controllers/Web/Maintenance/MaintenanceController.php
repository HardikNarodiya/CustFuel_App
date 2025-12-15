<?php

namespace App\Http\Controllers\Web\Maintenance;

use App\Http\Controllers\Controller;
use App\Jobs\SendCommonMailJob;
use App\Jobs\SendOrderConfirmationMail;
use App\Jobs\UpdateTallyDataJob;
use App\Mail\SendMail;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\Currency\Methods\CurrencyInterface;
use App\ORM_Model\CustomerDetails\Methods\CustomerDetailsInterface;
use App\ORM_Model\ParaConfig\Methods\ParaConfigInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\TallyData\Methods\TallyDataInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MaintenanceController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $siteListRepo;
    private $tallyDataRepo;
    private $auditTrailsRepo;
    private $paraConfigRepo;
    private $currencyRepo;
    private $customerRepo;
    public function __construct(
        SiteListInterface $siteListInterface,
        TallyDataInterface $tallyDataInterface,
        AuditTrailsInterface $auditTrailsInterface,
        ParaConfigInterface $paraConfigInterface,
        CurrencyInterface $currencyInterface,
        CustomerDetailsInterface $customerDetailsInterface
    ) {
        $this->siteListRepo = $siteListInterface;
        $this->tallyDataRepo = $tallyDataInterface;
        $this->auditTrailsRepo = $auditTrailsInterface;
        $this->paraConfigRepo = $paraConfigInterface;
        $this->currencyRepo = $currencyInterface;
        $this->customerRepo = $customerDetailsInterface;
    }


    public function updatetallydata(Request $request)
    {
        try {
            DB::beginTransaction();
            $current_date = date('Y-m-d H:i:s');
            $user = Auth::guard('admin')->user();
            $params = $request->except('_method', '_token');
            $params['Tally_Date'] = date('Y-m-d', strtotime($params['Tally_Date']));
            //For Update Tally Data(We need to delete a perticuler data  after a date  and recall tally cronjob)            
            $isDeletedTallyData = $this->tallyDataRepo->DeleteTallyDataMaintenance($params['Tally_Date'], $this->issuccess);
            if ($isDeletedTallyData) {
                // $TallyController = app(TallyDataMaintainController::class);
                // $response = $TallyController->UpdateTallyDataByMaintenance();

                // dispatch(new UpdateTallyDataJob);
                UpdateTallyDataJob::dispatch();
                // Artisan::call('save:tallydata'); //run tally data save cron after detele old data
                $auditarray = [
                    'Module' =>  'Tally Data Reset',
                    'Operation' => 'Update',
                    'Created_By' => $user->Name,
                    'Created_Date' => $current_date,
                    'Old_Value' => 'Form_Date ' . $params['Tally_Date'],
                ];
                $isreturn = true;
                $issaved = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                DB::commit();
                return response($this->GenerateResponse(200, [], 'Wait For Few Minutes Tally Data will be Update...'), 200);
            } else {
                return response($this->GenerateResponse(442, [], 'No Record Found For This Date...'), 442);
            }
        } catch (Exception $e) {
            DB::rollBack();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function saveloadedport(Request $request)
    {
        try {
            $current_date = date('Y-m-d H:i:s');
            $user = Auth::guard('admin')->user();
            $params = $request->except('_method', '_token');
            $issaved = true;
            $isreturn = true;
            $isfound = true;

            $prevloadedportdata = $this->paraConfigRepo->GetLoadedPortList($isfound);

            $existingValues = array_map('strtolower', array_column($prevloadedportdata, 'Para_Value'));
            $newValue = strtolower($params['Para_Value']);

            if (in_array($newValue, $existingValues)) {
                return response($this->GenerateResponse(442, [], 'The value already exists !'), 442);
            }
            $params['Module'] = 'SupplyPoint';
            $params['Create_By'] = $user->Name;
            $params['Create_Date'] = $current_date;
            $save = $this->paraConfigRepo->Save($params, $issaved, $isreturn);

            if (!$issaved && count($save) == 0) {
                return response($this->GenerateResponse(500, [], 'Loaded Port Not Saved...'), 200);
            }
            $auditarray = [
                // 'Sid' =>'',
                // 'Site_Id' => '',
                'Module' =>  'Loaded Port',
                'Operation' => 'Save',
                'Created_By' => $user->Name,
                'Created_Date' => $current_date,
                'Old_Value' => $params['Para_Value'],
                // 'New_Value' => ''
            ];
            $isreturn = true;
            $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);

            return response($this->GenerateResponse(200, [], 'Loaded Port Savaed Successfully...'), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function GetLoadedPortList()
    {
        try {
            $isfound =  true;

            $loadedportlist = $this->paraConfigRepo->GetLoadedPortList($isfound);

            if (count($loadedportlist) == 0) {
                return response($this->GenerateResponse(500, [], 'No Data Found'), 500);
            } else {
                return response()->json($this->GenerateResponse(200, $loadedportlist, '', true), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //update ispumptest in site list
    public function UpdatePumptest(Request $request)
    {
        try {
            $current_date = date('Y-m-d H:i:s');
            $user = Auth::guard('admin')->user();

            $params = $request->except('_method', '_token');
            $issaved = true;
            $update = $this->siteListRepo->UpdateSiteBySiteid($params, $issaved);

            if (!$issaved) {
                return response($this->GenerateResponse(500, [], 'Loaded Port Not Saved...'), 200);
            } else {
                $auditarray = [
                    // 'Sid' => '',
                    'Site_Id' => $params['Site_Id'],
                    'Module' =>  'Pump Test',
                    'Operation' => 'Update',
                    'Created_By' => $user->Name,
                    'Created_Date' => $current_date,
                    'Old_Value' => 'PumpTest_' . (($params['ispumptest'] == 1) ? 'Disabled' : 'Enabled'),
                    'New_Value' => 'PumpTest_' . (($params['ispumptest'] == 1) ? 'Enabled' : 'Disabled'),
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                return response($this->GenerateResponse(200, [], 'Pump Test Saved Successfully...'), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //get pump test for site 
    public function GetPumptestBySiteid($rocode)
    {
        try {
            $isfound =  true;
            $prevpumptest = $this->siteListRepo->GetPumptestBySiteid($rocode, $isfound);
            if (count($prevpumptest) > 0) {
                $pumptest = $prevpumptest[0]['isPumptest'];
            }
            if (!$isfound) {
                return response($this->GenerateResponse(500, [], 'Pump Test Not Found...'), 200);
            } else {
                return response()->json($this->GenerateResponse(200, ['PumpTest' => $pumptest], '', true), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    // //TEST Mail Function for testing
    // public function TestMailFunction()
    // {
    //     try {
    //          $order = [
    //          "Site_Id" => "KP01",
    //          "Site_Name" => "Mazabuka",
    //          "Product" => "Petrol",
    //          "Product_No" => "2",
    //          "Qty" => "12",
    //          "Reference_No" => "2342324asf",
    //          "Vehicle_No" => "ABC123MT",
    //          "Driver_Name" => "AAA",
    //          "Driver_No" => "918866422019",
    //          "Orderlimit" => "50100100",
    //          "Cust_Id" => "4",
    //          "Cust_Price" => "34.98",
    //          "User_Id" => "1",
    //          "Create_By" => "Relcon",
    //          "Create_Date" => "2025-04-11 09:44:03",
    //          "Amount" => "419.76",
    //          "Authorize_No" => '',
    //          "OTP" => "861876",
    //          "Sid" => "33",
    //          "Order_No" => "1111-1139",
    //                      "Cust_Name" => "Demo Customer",
    //         ];
    //         $toemail = '';
    //         // Dispatch the email job to the queue
    //         // dispatch(new SendOrderConfirmationMail($order, $toemail));
    //         $email = 'patelgaurav8057@gmail.com';
    //         $title = 'Login OTP';
    //         $customer_details = ['email' => ''];
    //         $template = 'emails.customerapp.customerotp';
    //         $maildatarray = [
    //             'email' => 'patelgaurav8057@gmail.com',
    //             'otp' => '1234',
    //         ];
    //         //send mail to customer
    //         $sendmail = Mail::to($email)->send(new SendMail($title, $customer_details, $maildatarray,  $template));
    //         return response()->json(['message' => 'Mail sent successfully!']);
    //     } catch (Exception $e) {
    //         Log::alert($e);
    //         $this->StoreException($e);
    //         $message = $e->getMessage();
    //         return response($this->GenerateResponse(500, [], $message), 500);
    //     }
    // }

    //update SitePetty Cash(Gaurav(05052025))
    public function UpdateSitePettyCash(Request $request)
    {
        try {
            $issaved = true;
            $isreturn = true;
            $message = '';
            $current_date = date('Y-m-d H:i:s');
            $user = Auth::guard('admin')->user();
            $params = $request->except('_method', '_token');
            $site = $this->siteListRepo->FindByROCode($params['SiteId'], $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                $id = $site['id'];
                $updateData = ['Petty_Cash' => $params['SitePetty_Cash']];
                $update = $this->siteListRepo->Update($id, $updateData, $issaved, $isreturn);
                if (!$issaved) {
                    return response($this->GenerateResponse(500, [], 'Error While Updating Plant PettyCash...'), 200);
                } else {
                    $auditarray = [
                        // 'Sid' => '',
                        'Site_Id' => $params['SiteId'],
                        'Module' =>  'Plant PettyCash',
                        'Operation' => 'Update',
                        'Created_By' => $user->Name,
                        'Created_Date' => $current_date,
                        'Old_Value' => 'Old_' . $site['Petty_Cash'],
                        'New_Value' => 'New_' . $params['SitePetty_Cash'],
                    ];
                    $isreturn = true;
                    $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                    return response($this->GenerateResponse(200, [], 'PettyCash Updated Successfully...'), 200);
                }
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Update Currency Exchange Rate
    public function UpdateExchangeRate(Request $request)
    {
        try {
            $issaved = true;
            $isreturn = true;
            $message = '';
            $current_date = date('Y-m-d H:i:s');
            $user = Auth::guard('admin')->user();
            $params = $request->except('_method', '_token');
            $id = $params['Currencyid']['id'];
            $updateData = ['Currencyvalue' => $params['Currencyvalue']];
            $update = $this->currencyRepo->Update($id, $updateData, $issaved, $isreturn);
            if (!$issaved) {
                return response($this->GenerateResponse(500, [], 'Error While Updating Currency Exchange Rate...'), 200);
            } else {
                $auditarray = [
                    'Site_Id' => 'Currencyid_' . $params['Currencyid']['id'],
                    'Module' =>  'Currency Rate Updated',
                    'Operation' => 'Update',
                    'Created_By' => $user->Name,
                    'Created_Date' => $current_date,
                    'Old_Value' => 'Old_' . $params['Currencyid']['Currencyvalue'],
                    'New_Value' => 'New_' . $params['Currencyvalue'],
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                return response($this->GenerateResponse(200, [], 'Currency Exchange Rate Updated Successfully...'), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    // public function TestOrderFunction()
    // {
    //     $data[] = [
    //         "Site_Id" => "KP01",
    //         "Site_Name" => "Mazabuka",
    //         "Product" => "Petrol",
    //         "Product_No" => "2",
    //         "Qty" => "12",
    //         "Reference_No" => "2342324asf",
    //         "Vehicle_No" => "ABC123MT",
    //         "Driver_Name" => "AAA",
    //         "Driver_No" => "918866422019",
    //         "Orderlimit" => "50100100",
    //         "Cust_Id" => "4",
    //         "Cust_Price" => "34.98",
    //         "User_Id" => "1",
    //         "Create_By" => "Relcon",
    //         "Create_Date" => "2025-04-11 09:44:03",
    //         "Amount" => "419.76",
    //         "Authorize_No" => '',
    //         "OTP" => "861876",
    //         "Sid" => "33",
    //         "Order_No" => "1111-1139",
    //         "Cust_Name" => "Demo Customer",
    //     ];
    //     return view('emails.orders.neworder', compact('data'));
    // }

    // Common Mail For All Customer Function
    public function CommonMailforallcustomer()
    {
        try {
            $isfound = true;
            $customers = $this->customerRepo->FindAllCustomersForMail($isfound);
            if ($customers) {
                $toemail = array_column($customers, 'Email');
                // Dispatch the email job to the queue
                dispatch(new SendCommonMailJob($customers, $toemail));

                return response()->json(['message' => 'SendMail Queue Start.']);
            } else {
                return response()->json(['message' => 'No Csutomer Found!']);
            }
        } catch (Exception $e) {
            Log::alert($e);
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
