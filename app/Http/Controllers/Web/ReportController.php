<?php

namespace App\Http\Controllers\Web;

use App\Helper\SessionHelper;
use App\Http\Controllers\Controller;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\Customer_Ledger\Methods\CustomerLedgerInterface;
use App\ORM_Model\CustomerDetails\Methods\CustomerDetailsInterface;
use App\ORM_Model\CustomerPayment\Methods\CustomerPaymentInterface;
use App\ORM_Model\DeliveryData\Methods\DeliveryDataInterface;
use App\ORM_Model\Deliverydata_Manual\Methods\DeliveryDataManualInterface;
use App\ORM_Model\DispenserList\Methods\DispenserListInterface;
use App\ORM_Model\DriverMaster\Methods\DriverMasterInterface;
use App\ORM_Model\InvoiceData\Methods\InvoiceDataInterface;
use App\ORM_Model\NozzleList\Methods\NozzleListInterface;
use App\ORM_Model\Report\ReportInterface;
use App\ORM_Model\RouteMaster\Methods\RouteMasterInterface;
use App\ORM_Model\ShiftDataList\Methods\ShiftDataListInterface;
use App\ORM_Model\ShiftEnd_Manual\Methods\ShiftEndManualInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\TallyData\Methods\TallyDataInterface;
use App\ORM_Model\TankList\Methods\TankListInterface;
use App\ORM_Model\Transactions\Methods\TransactionsInterface;
use App\ORM_Model\VehicleMaster\Methods\VehicleMasterInterface;
use App\Tools\OtherTrait;
use Carbon\Carbon;
use DateTime;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ReportController extends Controller
{
    use OtherTrait;

    private $issuccess = true;
    private $siteListRepo;
    private $alarmListRepo;
    private $reportsRepo;
    private $transactionsRepo;
    private $vehicleMasterRepo;
    private $driverMasterRepo;
    private $routeMasterRepo;
    private $dispenserListRepo;
    private $nozzleListRepo;
    private $tankListRepo;
    private $deliveryDataRepo;
    private $shiftDataListRepo;
    private $invoiceDataRepo;
    private $tallyDataRepo;
    private $shiftEndManualRepo;
    private $deliveryDataManualRepo;
    private $customerRepo;
    private $customerledgerRepo;
    private $auditTrailsRepo;
    private $paymentRepo;
    public function __construct(
        SiteListInterface $siteListInterface,
        ReportInterface $reportInterface,
        TransactionsInterface $transactionsInterface,
        VehicleMasterInterface $vehicleMasterInterface,
        DriverMasterInterface $driverMasterInterface,
        RouteMasterInterface $routeMasterInterface,
        DispenserListInterface $dispenserListInterface,
        NozzleListInterface $nozzleListInterface,
        TankListInterface $tankListInterface,
        DeliveryDataInterface $deliveryDataInterface,
        ShiftDataListInterface $shiftDataListInterface,
        InvoiceDataInterface $invoiceDataInterface,
        TallyDataInterface $tallyDataInterface,
        ShiftEndManualInterface $shiftEndManualInterface,
        DeliveryDataManualInterface $deliveryDataManualInterface,
        CustomerDetailsInterface $customerDetailsInterface,
        CustomerLedgerInterface $customerLedgerInterface,
        AuditTrailsInterface $auditTrailsInterface,
        CustomerPaymentInterface $customerPaymentInterface
    ) {
        $this->siteListRepo = $siteListInterface;
        $this->reportsRepo = $reportInterface;
        $this->transactionsRepo = $transactionsInterface;
        $this->vehicleMasterRepo = $vehicleMasterInterface;
        $this->driverMasterRepo = $driverMasterInterface;
        $this->routeMasterRepo = $routeMasterInterface;
        $this->dispenserListRepo = $dispenserListInterface;
        $this->nozzleListRepo = $nozzleListInterface;
        $this->tankListRepo = $tankListInterface;
        $this->deliveryDataRepo = $deliveryDataInterface;
        $this->shiftDataListRepo = $shiftDataListInterface;
        $this->invoiceDataRepo = $invoiceDataInterface;
        $this->tallyDataRepo = $tallyDataInterface;
        $this->shiftEndManualRepo = $shiftEndManualInterface;
        $this->deliveryDataManualRepo = $deliveryDataManualInterface;
        $this->customerRepo = $customerDetailsInterface;
        $this->customerledgerRepo = $customerLedgerInterface;
        $this->auditTrailsRepo = $auditTrailsInterface;
        $this->paymentRepo = $customerPaymentInterface;
    }

    public function getdailysalesreport(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $params['Start_Date'] = date('Y-m-d H:i:s', strtotime($params['Start_Date']));
            $params['End_Date'] = date('Y-m-d H:i:s', strtotime($params['End_Date']));
            $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                $params['Sid'] = $site['id'];
                if ($params['Start_Date'] > $params['End_Date']) {
                    return response($this->GenerateResponse(442, [], 'Start Date Can not Be Greater Than End Date'));
                }
                $result = $this->reportsRepo->GetDailysales($params, $isfound);
                if (count($result) == 0 && !$isfound) {
                    return response($this->GenerateResponse(442, []), 442);
                }
                return response($this->GenerateResponse(200, $result, '', true), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function getsalessummaryreport()
    {
        try {
            $lastYearDate = date("Y-m-d 00:00:01", strtotime("-1 years"));
            $monthStartDate = date("Y-m-1 00:00:01");
            $yesterdayStartDate = date("Y-m-d 00:00:01", strtotime("-1 days"));
            $yesterdayEndDate = date("Y-m-d 23:23:59", strtotime("-1 days"));

            $isfound = true;
            $site_access = Session::get('site_access');
            $sitelist = $site_access;
            if ($site_access == "All") {
            } else {
                $sitelist = explode(',', $site_access);
            }
            $site = $this->siteListRepo->Select($sitelist, $isfound);
            if ($site === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            $finalarray = [];
            for ($i = 0; $i < count($site); $i++) {
                $temparray = [
                    'id' => $site[$i]['id'],
                    'Site_Id' => $site[$i]['Site_Id'],
                    'Site_Name' => $site[$i]['Site_Name'],
                    'Division' => $site[$i]['Division'],
                    'Location' => $site[$i]['City'],
                    'Dayend_Sale' => 0.00,
                    'Month_Sale' => 0.00,
                    'Year_Sale' => 0.00,
                    'Month_Revenue' => 0.00,
                    'Year_Revenue' => 0.00
                ];
                $finalarray[] = $temparray;
            }

            $datetime = [
                'Start_Date' => $yesterdayStartDate,
                'End_Date' => $yesterdayEndDate
            ];
            $total_dayendsale = 0;
            $transaction = $this->transactionsRepo->GetSalesSummary($datetime);
            for ($i = 0; $i < count($transaction); $i++) {
                $index = array_search($transaction[$i]['Sid'], array_column($finalarray, 'id'));
                if ($index === false) {
                    $index = -1;
                }
                if ($index >= 0) {
                    $finalarray[$index]['Dayend_Sale'] = $transaction[$i]['total_sale'];
                    $total_dayendsale += $transaction[$i]['total_sale'];
                }
            }

            $datetime = [
                'Start_Date' => $monthStartDate,
                'End_Date' => $yesterdayEndDate
            ];
            $total_monthSale = 0;
            $total_monthRevenue = 0;
            $transaction = $this->transactionsRepo->GetSalesSummary($datetime);
            for ($i = 0; $i < count($transaction); $i++) {
                $index = array_search($transaction[$i]['Sid'], array_column($finalarray, 'id'));
                if ($index === false) {
                    $index = -1;
                }
                if ($index >= 0) {
                    $finalarray[$index]['Month_Sale'] = $transaction[$i]['total_sale'];
                    $finalarray[$index]['Month_Revenue'] = $transaction[$i]['total_revenue'];
                    $total_monthSale += $transaction[$i]['total_sale'];
                    $total_monthRevenue += $transaction[$i]['total_revenue'];
                }
            }
            $datetime = [
                'Start_Date' => $lastYearDate,
                'End_Date' => $yesterdayEndDate
            ];
            $total_yearSale = 0;
            $total_yearRevenue = 0;
            $transaction = $this->transactionsRepo->GetSalesSummary($datetime);
            for ($i = 0; $i < count($transaction); $i++) {
                $index = array_search($transaction[$i]['Sid'], array_column($finalarray, 'id'));
                if ($index === false) {
                    $index = -1;
                }
                if ($index >= 0) {
                    $finalarray[$index]['Year_Sale'] = $transaction[$i]['total_sale'];
                    $finalarray[$index]['Year_Revenue'] = $transaction[$i]['total_revenue'];
                    $total_yearSale += $transaction[$i]['total_sale'];
                    $total_yearRevenue +=  $transaction[$i]['total_revenue'];
                }
            }
            array_push(
                $finalarray,
                [
                    'id' => '',
                    'Site_Id' => 'Grand Total',
                    'Site_Name' => '',
                    'Division' => '',
                    'Location' => '',
                    'Dayend_Sale' => number_format($total_dayendsale, 2, '.', ''),
                    'Month_Sale' => number_format($total_monthSale, 2, '.', ''),
                    'Year_Sale' => number_format($total_yearSale, 2, '.', ''),
                    'Month_Revenue' => $total_monthRevenue,
                    'Year_Revenue' => $total_yearRevenue
                ]
            );
            return response($this->GenerateResponse(200, $finalarray, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function getmasterreport(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                $data['Sid'] = $site['id'];
                $result = [];
                if ($params['Type_Id'] == 1) {
                    //DU, Pump, Nozzle
                    $result = $this->dispenserListRepo->getdudetail($site['id'], $isfound);
                    if ($result === null || !$isfound) {
                        return response($this->GenerateResponse(442, [], 'Invalid Data or Dispenser not found'), 442);
                    }
                } else if ($params['Type_Id'] == 2) {
                    //tank
                    $result = $this->tankListRepo->FindByArgument($data, $isfound);
                    if (count($result) == 0 && !$isfound) {
                        return response($this->GenerateResponse(442, [], 'Invalid Tank No or Tank not found'), 442);
                    }
                    for ($i = 0; $i < count($result); $i++) {
                        $probetype = $result[$i]['Probe_Type'];
                        if ($probetype == 16) {
                            $result[$i]['Probe_Type'] = "Omntec";
                        } elseif ($probetype == 17) {
                            $result[$i]['Probe_Type'] = "OPW";
                        } elseif ($probetype == 18) {
                            $result[$i]['Probe_Type'] = "Veader root";
                        } elseif ($probetype == 29) {
                            $result[$i]['Probe_Type'] = "Start Italiana";
                        } elseif ($probetype == 30) {
                            $result[$i]['Probe_Type'] = "SBEM";
                        } elseif ($probetype == 32) {
                            $result[$i]['Probe_Type'] = "Alisonic";
                        }
                    }
                }
                return response($this->GenerateResponse(200, $result, '', true), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function getreconciliation(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $params['Start_Date'] = date('Y-m-d 00:00:01', strtotime($params['Start_Date']));
            $params['End_Date'] = date('Y-m-d 23:59:59', strtotime($params['End_Date']));
            $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                $params['Sid'] = $site['id'];
                if ($params['Start_Date'] > $params['End_Date']) {
                    return response($this->GenerateResponse(442, [], 'Start Date Can not Be Greater Than End Date'));
                }
                if ($params['Type_Id'] == 1) {
                    $result = $this->reportsRepo->GetDayReconciliation($params, $isfound);
                } else if ($params['Type_Id'] == 2) {
                    $result = $this->reportsRepo->GetShiftReconciliation($params, $isfound);
                }
                // else if ($params['Type_Id'] == 3) {
                //     $result = $this->reportsRepo->GetMonthReconciliation($params, $isfound);
                // }
                if (count($result) == 0 && !$isfound) {
                    return response($this->GenerateResponse(442, []), 442);
                }
                return response($this->GenerateResponse(200, $result, '', true), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function getmonthreconciliation(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $monthYear = DateTime::createFromFormat("M Y", $params['Month']);
            $params['Start_Date'] = $monthYear->format("Y-m-01 00:00:01");
            $params['End_Date'] = $monthYear->format("Y-m-t 23:59:59");
            // $params['Start_Date'] = date('Y-m-d 00:00:01', strtotime($params['Start_Date']));
            // $params['End_Date'] = date('Y-m-d 23:59:59', strtotime($params['End_Date']));
            $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                $params['Sid'] = $site['id'];
                if ($params['Start_Date'] > $params['End_Date']) {
                    return response($this->GenerateResponse(442, [], 'Start Date Can not Be Greater Than End Date'));
                }
                // if ($params['Type_Id'] == 1) {
                //     $result = $this->reportsRepo->GetDayReconciliation($params, $isfound);
                // } else if ($params['Type_Id'] == 2) {
                //     $result = $this->reportsRepo->GetShiftReconciliation($params, $isfound);
                // }
                else if ($params['Type_Id'] == 3) {
                    $result = $this->reportsRepo->GetMonthShiftReconciliation($params, $isfound);
                }
                if (count($result) == 0 && !$isfound) {
                    return response($this->GenerateResponse(442, []), 442);
                }
                return response($this->GenerateResponse(200, $result, '', true), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function getkmplreport(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $params['Start_Date'] = date('Y-m-d H:i:s', strtotime($params['Start_Date']));
            $params['End_Date'] = date('Y-m-d H:i:s', strtotime($params['End_Date']));
            $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
            if ($params['Start_Date'] > $params['End_Date']) {
                return response($this->GenerateResponse(442, [], 'Start Date Can not Be Greater Than End Date'));
            }
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                $params['Sid'] = $site['id'];
                if ($params['Start_Date'] > $params['End_Date']) {
                    return response($this->GenerateResponse(442, [], 'Start Date Can not Be Greater Than End Date'));
                }

                $result = $this->transactionsRepo->GetKmpldata($params, $isfound);
                if (count($result) == 0 && !$isfound) {
                    return response($this->GenerateResponse(442, []), 442);
                }
                return response($this->GenerateResponse(200, $result, '', true), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function getissuereport(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $params['Start_Date'] = date('Y-m-d H:i:s', strtotime($params['Start_Date']));
            $params['End_Date'] = date('Y-m-d H:i:s', strtotime($params['End_Date']));

            if ($params['Start_Date'] > $params['End_Date']) {
                return response($this->GenerateResponse(442, [], 'Start Date Can not Be Greater Than End Date'));
            }
            $site_access = Session::get('site_access');
            $sitelist = $site_access;
            if ($site_access == "All") {
            } else {
                $sitelist = explode(',', $site_access);
            }
            // $reporttype = $params['Report_Type'];
            $result = $this->transactionsRepo->GetDivisionwiseIssue($params, $sitelist, $isfound);
            if (count($result) == 0 && !$isfound) {
                return response($this->GenerateResponse(442, []), 442);
            }
            return response($this->GenerateResponse(200, $result, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function getdivreceiptreport(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $params['Start_Date'] = date('Y-m-d H:i:s', strtotime($params['Start_Date']));
            $params['End_Date'] = date('Y-m-d H:i:s', strtotime($params['End_Date']));

            if ($params['Start_Date'] > $params['End_Date']) {
                return response($this->GenerateResponse(442, [], 'Start Date Can not Be Greater Than End Date'));
            }
            $site_access = Session::get('site_access');
            $sitelist = $site_access;
            if ($site_access == "All") {
            } else {
                $sitelist = explode(',', $site_access);
            }
            $result = $this->deliveryDataRepo->GetDivisionwiseReceipt($params, $sitelist, $isfound);
            if (count($result) == 0 && !$isfound) {
                return response($this->GenerateResponse(442, []), 442);
            }
            return response($this->GenerateResponse(200, $result, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Tally Sales Report (it is also working)(Fetch From Direct Tally_DB)
    public function tallySalesReport(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            // $buttonType = $request->input('buttonType');            
            $divisionid = [$params['Division_Id']];
            $fetchsites = $this->siteListRepo->FindSiteByDivisionId($divisionid, $isfound);
            if (!empty($fetchsites)) {
                $params['Site_Ids'] = array_column($fetchsites, 'Site_Id');
            }

            //Tally sales report
            // $result = $this->transactionsRepo->GetTallySalesData($params, $isfound);
            $result = $this->tallyDataRepo->FindTallyDataByDate($params, $isfound);

            if (count($result) == 0 && !$isfound) {
                return response($this->GenerateResponse(442, []), 442);
            }
            return response($this->GenerateResponse(200, ['TallySalesResult' => $result], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Fetch Shift Data Report
    public function ShiftDataReport(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $username = Auth::guard('admin')->user();
            //Shift Data report
            $result = $this->shiftEndManualRepo->GetShiftAttendentData($params, $isfound);
            $final_array = [];
            $img = [];
            $card_img = [];
            $deposit_img = [];

            // $shiftdata = json_decode($result[0]['user_info'], true);
            // for ($j = 0; $j < count($shiftdata); $j++) {
            //     $final_array[$j]['Shift_Date'] = $params['Start_Date'];
            //     $final_array[$j]['Site_Id'] = $params['Site_Id'];
            //     $final_array[$j]['User_Name'] = $shiftdata[$j]['User_Name'];
            //     $final_array[$j]['Shift_Id'] = $shiftdata[$j]['Shift_Id'];
            //     $final_array[$j]['Deposit_Amount'] = $shiftdata[$j]['Deposit_Amount'];
            //     $final_array[$j]['Cash_Amount'] = $shiftdata[$j]['Cash_Amount'];
            //     $final_array[$j]['Credit_Amount'] = $shiftdata[$j]['Credit_Amount'];
            //     $final_array[$j]['Online_Amount'] = $shiftdata[$j]['Online_Amount'];
            //     $final_array[$j]['Card_Amount'] = $shiftdata[$j]['Card_Amount'];
            // }



            if (count($result) > 0) {

                for ($j = 0; $j < count($result); $j++) {
                    $shiftdata = json_decode($result[$j]['user_info'], true);
                    $final_array[$j]['Shift_Date'] = $params['Start_Date'];
                    $final_array[$j]['Site_Id'] = $params['Site_Id'];
                    $final_array[$j]['Shift_No'] = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_No'] : 0;
                    $final_array[$j]['Shift_No_Letter'] = (is_array($params['Shift_Id'])) ? (($params['Shift_Id']['Shift_No'] >= 1 && $params['Shift_Id']['Shift_No'] <= 26) ? chr(64 + $params['Shift_Id']['Shift_No']) : 0) : 0; //replace 1,2,3 to A,B,C
                    $final_array[$j]['User_Name'] = $shiftdata['User_Name'];
                    $final_array[$j]['Shift_Id'] = $shiftdata['Shift_Id'];
                    $final_array[$j]['Deposit_Amount'] = $shiftdata['Deposit_Amount'];
                    $final_array[$j]['Cash_Amount'] = $shiftdata['Cash_Amount'];
                    $final_array[$j]['Credit_Amount'] = $shiftdata['Credit_Amount'];
                    $final_array[$j]['Online_Amount'] = $shiftdata['Online_Amount'];
                    $final_array[$j]['Card_Amount'] = $shiftdata['Card_Amount'];
                    $final_array[$j]['Difference'] = $shiftdata['Total_Amount'];
                }
                $imgdata =  json_decode($result[0]['image'], true);
                if (count($imgdata) > 0) {
                    for ($a = 0; $a < count($imgdata); $a++) {
                        $card_img[] = $imgdata[$a];
                    }
                }
                //working but disable(15052025)
                $depositimg =  json_decode($result[0]['deposit_img'], true);
                if (count($depositimg) > 0) {
                    for ($a = 0; $a < count($depositimg); $a++) {
                        $deposit_img[] = $depositimg[$a];
                    }
                }
            }
            if (count($result) == 0 && !$isfound) {
                return response($this->GenerateResponse(442, [], "Data Not Found !"), 442);
            }
            return response($this->GenerateResponse(200, ['ShiftDataResult' => $final_array, 'Card_Image' => $card_img, 'Deposit_Image' => $deposit_img], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Fetch Daily Shift Data Report 
    public function DailyShiftDataReport(Request $request)
    {
        // (this function is work for both side (in report dailyshift & shiftdata approve) because we want same data as show in dailyshift)
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $username = Auth::guard('admin')->user();

            // Daily Shift Report 
            $result = $this->shiftEndManualRepo->GetDailyShiftData($params, $isfound);
            $AttendantData = $this->shiftEndManualRepo->GetDailyShiftDSMData($params, $isfound); //Attendant Balancing
            $AttendantDataTrn = $this->transactionsRepo->GetDailyTrnDSMData($params, $isfound); //Attendant Balancing
            $transStockSummary = $this->shiftEndManualRepo->GetdailystocksummaryReport($params, $isfound);
            $StockSummaryData = $this->deliveryDataManualRepo->getstocksummarydata($params, $isfound);
            $transSalesSummary = $this->transactionsRepo->GetdailysalessummaryReport($params, $isfound); //Sales Summary (Which is send in response directly)
            $transresult = $this->transactionsRepo->GetdailysummaryReport($params, $isfound); //Credit Sales Details (Which is send in response directly)
            $card_sales = $this->transactionsRepo->Getmachinecardsales($params, $isfound); //Card Sales Details (Which is send in response directly)            
            $attendantsummary = $this->transactionsRepo->FindAttendantSummary($params, $isfound); //Attendant Summary (Which is send in response directly)
            $array_attendantsummary = json_decode(json_encode($attendantsummary), true);
            $pump_data = [];
            $tank_data = [];
            $dsm_data = [];
            $stock_summary = [];
            $sales_summary = $transSalesSummary;
            $credit_sales = $transresult;
            $totdifference = 0;

            $recparams = [
                'Site_Id' => $params['Site_Id'],
                'Sid' => $params['Shift_Id']['Sid'],
                // 'Start_Date' => date('Y-m-d 00:00:01', strtotime($params['Start_Date'] . ' - day')),
                'Start_Date' => date('Y-m-01 00:00:01', strtotime($params['Start_Date'])),
                'End_Date' => $params['Shift_Id']['Close_Time'],
                'ReportType' => 1,
            ];

            // It is temp solution until you get an require result....(GK (13032025))
            $products = [
                "Diesel" => 1,
                "Petrol" => 2,
                "Blend" => 3,
                "Kerosene" => 4
            ]; // Define products with Product_No

            $allData = []; // Initialize an empty array to store all results

            foreach ($products as $product => $productNo) {
                $recparams['Product_Name'] = $product; // Assign product name
                $recparams['Product_No'] = $productNo; // Assign corresponding product number

                $recdata = $this->reportsRepo->GetMonthShiftReconciliation($recparams, $isfound);

                if (!empty($recdata)) { // Ensure there is data before merging
                    $allData = array_merge($allData, $recdata); // Merge the result into $allData
                }
            }

            // $recdata = $this->reportsRepo->GetMonthShiftReconciliation($recparams, $isfound);


            $matchingData = [];

            foreach ($allData as $record) {
                if ($record['Shift_Id'] == $params['Shift_Id']['Shift_Id']) {
                    $matchingData[] = [
                        'Product_Name' => $record['Product_Name'],
                        'Book_Stock' => $record['Dip_sale'],
                        'Open_Book_Stock' => $record['Open_Book_Stock'],
                    ];
                }
            }

            // Pump Reading
            if (count($result) > 0) {
                $total = [
                    'Shift_Date' => $params['Start_Date'],
                    'Site_Id' => $params['Site_Id'],
                    'Shift_No' => (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_No'] : 0,
                    'DU_No' => 'TOTAL',
                    'Nozzle_No' => '',
                    'Pump_No' => '',
                    'Start_Totalizer' => '',
                    'End_Totalizer' => '',
                    'Difference' => 0,
                    'Product_Name' => '',
                    'Attendant_Name' => '',

                ];
                for ($j = 0; $j < count($result); $j++) {
                    $result = json_decode(json_encode($result), true);
                    if (isset($result[$j]['pump_info_json'])) {

                        $shiftpumpdata = json_decode($result[$j]['pump_info_json'], true);
                        // $isDuplicate ( First condition =>is use as true or false when 'isELCSelected' found then check it if it is true then we consider for array ,
                        //  Second condition => when 'isELCSelected' Not found then isDuplicate should be true )
                        $isDuplicate = !isset($shiftpumpdata['isELCSelected']) || $shiftpumpdata['isELCSelected'];
                        if ($isDuplicate) {
                            $pump_data[$j]['Shift_Date'] = $params['Start_Date'];
                            $pump_data[$j]['Site_Id'] = $params['Site_Id'];
                            $pump_data[$j]['Shift_No'] = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_No'] : 0;
                            $pump_data[$j]['DU_No'] = $shiftpumpdata['DU_No'];
                            $pump_data[$j]['Pump_No'] = $shiftpumpdata['Pump_No'];
                            $pump_data[$j]['Nozzle_No'] = $shiftpumpdata['Nozzle_No'];
                            $pump_data[$j]['Start_Totalizer'] = $shiftpumpdata['Start_Totalizer'];
                            $pump_data[$j]['End_Totalizer'] = $shiftpumpdata['End_Totalizer'];
                            $pump_data[$j]['Difference'] = number_format((float)$shiftpumpdata['End_Totalizer'] - $shiftpumpdata['Start_Totalizer'], 2, '.', '');
                            $pump_data[$j]['Product_Name'] = $result[$j]['Product_Name']; //Get prod_name from result
                            $pump_data[$j]['Attendant_Name'] = (isset($shiftpumpdata['Attendant_Name'])) ? $shiftpumpdata['Attendant_Name'] : ''; //Get Attendant_Name from shiftpumpdata if found
                            $totdifference += $pump_data[$j]['Difference'];
                            $total['Difference'] = number_format((float)$totdifference, 2, '.', '');
                        }
                    }
                }
                // it is use for reset index of Pump_data array                
                // Reset array index to maintain proper structure
                $pump_data = array_values($pump_data);

                // Append total array at the end
                $pump_data[] = $total;
            }
            // Tank Reading
            if (count($transStockSummary) > 0) {
                for ($j = 0; $j < count($transStockSummary); $j++) {
                    $TankSummary = json_decode($transStockSummary[$j]->tank_info, true);
                    $tank_data[$j]['Shift_Date'] = $params['Start_Date'];
                    $tank_data[$j]['Site_Id'] = $params['Site_Id'];
                    $tank_data[$j]['Shift_No'] = is_array($params['Shift_Id']) ? $params['Shift_Id']['Shift_No'] : 0;
                    $tank_data[$j]['Tank_No'] = $TankSummary['Tank_No'];
                    $tank_data[$j]['Ini_Volume'] = number_format((float)$TankSummary['Ini_Volume'], 2, '.', '');
                    $tank_data[$j]['Final_Volume'] = array_key_exists('Ini_Final_Volume', $TankSummary)
                        ? number_format((float)$TankSummary['Ini_Final_Volume'], 2, '.', '')
                        : '0.00';
                    $tank_data[$j]['Product_Name'] = $transStockSummary[$j]->Product_Name;
                    // $tank_data[$j]['Open_Dip'] = isset($TankSummary['Open_Dip']) ? $TankSummary['Open_Dip'] : number_format((float)$TankSummary['Ini_Height'], 2, '.', '');
                    $tank_data[$j]['Open_Dip'] = isset($TankSummary['Open_Dip'])
                        ? $TankSummary['Open_Dip']
                        : (isset($TankSummary['Ini_Height'])
                            ? number_format((float)$TankSummary['Ini_Height'], 2, '.', '')
                            : '');
                    // $tank_data[$j]['Close_Dip'] = isset($TankSummary['Close_Dip']) ? $TankSummary['Close_Dip'] : number_format((float)$TankSummary['Ini_Final_Height'], 2, '.', '');
                    $tank_data[$j]['Close_Dip'] = isset($TankSummary['Close_Dip'])
                        ? $TankSummary['Close_Dip']
                        : (isset($TankSummary['Ini_Final_Height'])
                            ? number_format((float)$TankSummary['Ini_Final_Height'], 2, '.', '')
                            : '');

                    $foundMatch = false;
                    // =============*************************=========================
                    // (this is for if same tank has multi offloading in same shift so perform this logic)..
                    // Step 1: Group by Tank_No and sum Net_Volume and Invoice_Qty
                    $mergedStockSummary = [];

                    foreach ($StockSummaryData as $entry) {
                        $tankNo = $entry['Tank_No'];

                        if (!isset($mergedStockSummary[$tankNo])) {
                            // Store the first occurrence
                            $mergedStockSummary[$tankNo] = $entry;
                        } else {
                            // Add Net_Volume to the existing one
                            $mergedStockSummary[$tankNo]['Net_Volume'] += (float)$entry['Net_Volume'];
                            $mergedStockSummary[$tankNo]['Invoice_Qty'] += (float)$entry['Invoice_Qty'];
                        }
                    }
                    // Step 2: Replace $StockSummaryData with merged values
                    $StockSummaryData = array_values($mergedStockSummary); // Reindex numerically
                    // =============*************************=========================
                    for ($z = 0; $z < count($StockSummaryData); $z++) {
                        if ($tank_data[$j]['Tank_No'] == $StockSummaryData[$z]['Tank_No']) {
                            $tank_data[$j]['Tank_Sale'] = number_format(
                                (float)$tank_data[$j]['Ini_Volume'] - (float)$tank_data[$j]['Final_Volume'] + (float)$StockSummaryData[$z]['Net_Volume'],
                                2,
                                '.',
                                ''
                            );
                            $foundMatch = true;
                            break;
                        }
                    }

                    // Default Tank_Sale if no match is found
                    if (!$foundMatch) {
                        $tank_data[$j]['Tank_Sale'] = number_format(
                            (float)$tank_data[$j]['Ini_Volume'] - (float)$tank_data[$j]['Final_Volume'],
                            2,
                            '.',
                            ''
                        );
                    }
                }
            }
            // Stock Summary
            if (count($transStockSummary) > 0) {
                $stock_summary = [];

                // Step 1: Process transStockSummary data
                for ($j = 0; $j < count($transStockSummary); $j++) {
                    $StockSummary = json_decode($transStockSummary[$j]->tank_info, true);
                    $productName = $transStockSummary[$j]->Product_Name;
                    $productNo = $transStockSummary[$j]->Product_No;

                    if (!isset($stock_summary[$productNo])) {
                        $stock_summary[$productNo] = [
                            'Shift_Date' => $params['Start_Date'],
                            'Site_Id' => $params['Site_Id'],
                            'Shift_No' => (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_No'] : 0,
                            'Tank_No' => $StockSummary['Tank_No'],
                            'Ini_Volume' => 0,
                            'Final_Volume' => 0,
                            'Sales' => 0,
                            'Total_Sales' => 0,
                            'Product_Name' => $productName,
                            'Product_No' => $productNo,
                            'FinalNet_Volume' => 0, // New key to store sum of Net_Volume
                            'FinalInvoice_Qty' => 0
                        ];
                    }

                    $stock_summary[$productNo]['Ini_Volume'] += (float)$StockSummary['Ini_Volume'];
                    $stock_summary[$productNo]['Final_Volume'] += array_key_exists('Ini_Final_Volume', $StockSummary) ? (float)$StockSummary['Ini_Final_Volume'] : 0;
                }

                // Step 2: Calculate sales
                foreach ($stock_summary as &$summary) {
                    $summary['Sales'] = number_format($summary['Ini_Volume'] - $summary['Final_Volume'], 2, '.', '');
                    $summary['Ini_Volume'] = number_format($summary['Ini_Volume'], 2, '.', '');
                    $summary['Final_Volume'] = number_format($summary['Final_Volume'], 2, '.', '');
                }

                // Step 3: Update stock_summary with StockSummaryData and calculate FinalNet_Volume
                $finalNetVolumes = []; // Temporary array to hold sum of Net_Volume for each Product_No
                //calculate FinalInvoice_Qty
                $finalInvoiceQty = []; // Temporary array to hold sum of Invoice_Qty for each Product_No
                $shortage = 0;
                foreach ($StockSummaryData as $data) {
                    $productNo = $data['Product_No'];
                    if (!isset($finalNetVolumes[$productNo])) {
                        $finalNetVolumes[$productNo] = 0;
                    }
                    $finalNetVolumes[$productNo] += (float)$data['Net_Volume']; // Sum Net_Volume for the same Product_No

                    if (!isset($finalInvoiceQty[$productNo])) {
                        $finalInvoiceQty[$productNo] = 0;
                    }
                    $finalInvoiceQty[$productNo] += (float)$data['Invoice_Qty']; // Sum Invoice_Qty for the same Product_No

                    if (isset($stock_summary[$productNo])) {
                        $temp =   ($data['Net_Volume'] ?? 0) - ($data['Invoice_Qty'] ?? 0);
                        $shortage  += (float)$temp; // Sum Shortage for the same Product_No
                    }

                    if (isset($stock_summary[$productNo])) {
                        $stock_summary[$productNo]['Sid'] = $data['Sid'];
                        $stock_summary[$productNo]['Net_Volume'] = $data['Net_Volume'];
                        $stock_summary[$productNo]['Invoice_Qty'] = $data['Invoice_Qty'];
                        $stock_summary[$productNo]['End_Volume'] = $data['End_Volume'];
                        $stock_summary[$productNo]['Start_Height'] = $data['Start_Height'];
                        // $stock_summary[$productNo]['Shortage'] =  ($data['Net_Volume'] ?? 0) - ($data['Invoice_Qty'] ?? 0);
                        $stock_summary[$productNo]['Shortage'] =  $shortage;
                        $stock_summary[$productNo]['Truck_No'] = $data['Truck_No'];
                        $stock_summary[$productNo]['Invoice_No'] = $data['Invoice_No'];
                        $stock_summary[$productNo]['Driver_Name'] = $data['Driver_Name'];
                        $stock_summary[$productNo]['Transaporter_Name'] = $data['Transaporter_Name'];
                    }
                }

                // Step 4: Assign calculated FinalNet_Volume to stock_summary
                foreach ($stock_summary as &$summary) {
                    $productNo = $summary['Product_No'];
                    if (isset($finalNetVolumes[$productNo])) {
                        $summary['FinalNet_Volume'] = number_format($finalNetVolumes[$productNo], 2, '.', '');
                    }
                }
                // Step 5: Assign calculated FinalInvoice_Qty to stock_summary
                foreach ($stock_summary as &$summary) {
                    $productNo = $summary['Product_No'];
                    if (isset($finalInvoiceQty[$productNo])) {
                        $summary['FinalInvoice_Qty'] = number_format($finalInvoiceQty[$productNo], 2, '.', '');
                    }
                }

                //  Step 6: Add total_sales from $transSalesSummary to $stock_summary
                foreach ($stock_summary as &$summary) {
                    foreach ($transSalesSummary as $salesData) {
                        if ($summary['Product_Name'] === $salesData['product']) {
                            $totalsale = $salesData['total_sales'] - $salesData['pumptest_volume'];
                            $summary['Total_Sales'] = number_format((float)$totalsale, 2, '.', '');
                        }
                    }
                }

                foreach ($stock_summary as $key => $stock) {
                    foreach ($matchingData as $match) {
                        if ($stock['Product_Name'] === $match['Product_Name']) {
                            $stock_summary[$key]['Book_Stock'] = $match['Book_Stock']; // Adding Book_Stock
                            $stock_summary[$key]['Open_Book_Stock'] = $match['Open_Book_Stock']; // Adding Open_Book_Stock
                        }
                    }
                }

                // Convert to indexed array
                $stock_summary = array_values($stock_summary);
            }

            //Offloading Summary
            if (is_array($params['Shift_Id'])) {
                $array_offloading = [
                    'Site_Id' => $params['Site_Id'],
                    'Start_Date' => $params['Shift_Id']['Open_Time'],
                    'End_Date' => $params['Shift_Id']['Close_Time']
                ];
                $offloadingsummary = $this->invoiceDataRepo->FindOffloadingsummary($array_offloading, $isfound);
                $array_offloadingsummary = json_decode(json_encode($offloadingsummary), true);
            }
            // Attendant Sales (Attendant Balancing)
            // if (count($AttendantData) > 0) {
            //     $total = [
            //         'Shift_Date' => $params['Start_Date'],
            //         'Site_Id' => $params['Site_Id'],
            //         'Shift_No' => (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_No'] : 0,
            //         'User_Name' => 'TOTAL',
            //         'Shift_Id' => 0,
            //         'Deposit_Amount' => 0,
            //         'Cash_Amount' => 0,
            //         'Credit_Amount' => 0,
            //         'Online_Amount' => 0,
            //         'Card_Amount' => 0,
            //         'Difference' => 0,
            //     ];
            //     for ($j = 0; $j < count($AttendantData); $j++) {
            //         $shiftdsmdata = json_decode($AttendantData[$j]['user_info'], true);
            //         if (isset($AttendantData[$j]['user_info'])) {
            //             $dsm_data[$j]['Shift_Date'] = $params['Start_Date'];
            //             $dsm_data[$j]['Site_Id'] = $params['Site_Id'];
            //             $dsm_data[$j]['Shift_No'] = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_No'] : 0;
            //             $dsm_data[$j]['User_Name'] = $shiftdsmdata['User_Name'];
            //             $dsm_data[$j]['Shift_Id'] = $shiftdsmdata['Shift_Id'];
            //             $dsm_data[$j]['Deposit_Amount'] = $shiftdsmdata['Deposit_Amount'];
            //             $dsm_data[$j]['Cash_Amount'] = $shiftdsmdata['Cash_Amount'];
            //             $dsm_data[$j]['Credit_Amount'] = $shiftdsmdata['Credit_Amount'];
            //             $dsm_data[$j]['Online_Amount'] = $shiftdsmdata['Online_Amount'];
            //             $dsm_data[$j]['Card_Amount'] = $shiftdsmdata['Card_Amount'];
            //             $dsm_data[$j]['Difference'] = $shiftdsmdata['Total_Amount'];

            //             $total['Deposit_Amount'] = number_format($total['Deposit_Amount'] + $shiftdsmdata['Deposit_Amount'], 2, '.', '');
            //             $total['Cash_Amount'] = number_format($total['Cash_Amount'] + $shiftdsmdata['Cash_Amount'], 2, '.', '');
            //             $total['Credit_Amount'] = number_format($total['Credit_Amount'] + $shiftdsmdata['Credit_Amount'], 2, '.', '');
            //             $total['Online_Amount'] = number_format($total['Online_Amount'] + $shiftdsmdata['Online_Amount'], 2, '.', '');
            //             $total['Card_Amount'] = number_format($total['Card_Amount'] + $shiftdsmdata['Card_Amount'], 2, '.', '');
            //             $total['Difference'] = number_format($total['Difference'] + $shiftdsmdata['Total_Amount'], 2, '.', '');
            //         }
            //     }
            //     $dsm_data[] = $total;
            // }
            $AttendantDataTrn = json_decode(json_encode($AttendantDataTrn), true);
            $dsm_data = $AttendantDataTrn;


            if (count($result) == 0 && !$isfound) {
                return response($this->GenerateResponse(442, [], "Data Not Found !"), 442);
            }

            return response($this->GenerateResponse(200, ['Pump_Data' => $pump_data, 'Tank_Data' => $tank_data, 'DSM_Data' => $dsm_data, 'stock_summary' => $stock_summary, 'sales_summary' => $sales_summary, 'credit_sales' => $credit_sales, 'card_sales' => $card_sales, 'offloading_summary' => $array_offloadingsummary, 'attendantsummary' => $array_attendantsummary], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Fetch Shift Data DDl (report)
    public function GetShifts(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $Shiftlist = [];
            $Shiftlist = $this->shiftEndManualRepo->GetShiftByOpenTime($params, $isfound);
            if ($Shiftlist === null) {
                return response($this->GenerateResponse(442, [], "Ro Data Not Availble"), 442);
            }
            return response($this->GenerateResponse(200, ['Shiftlist' => $Shiftlist], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Goods Receipt Data summary Report
    public function GoodsReceiptDataReport(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $params['Start_Date'] = date('Y-m-d 00:00:01', strtotime($params['Start_Date']));
            $params['End_Date'] = date('Y-m-d 23:59:59', strtotime($params['End_Date']));

            //Goods Receipt Data report            
            $result = $this->invoiceDataRepo->FindInvoiceData($params, $isfound);

            $array_result = json_decode(json_encode($result), true);
            if (count($result) == 0 && !$isfound) {
                return response($this->GenerateResponse(442, []), 442);
            }
            return response($this->GenerateResponse(200, ['GoodsReceiptData' => $array_result], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function OffloadingDataReport(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');

            if ($params['Site_Id'] != -1) { // ALL Site
                $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
                if (count($site) == 0 && $this->issuccess) {
                    return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
                }
            }
            //Offloading Data report            
            $result = $this->deliveryDataManualRepo->GetOffloadingReportData($params, $isfound);

            $array_result = json_decode(json_encode($result), true);
            if (count($result) == 0 && !$isfound) {
                return response($this->GenerateResponse(442, []), 442);
            }


            if ($params['Site_Id'] == -1) {
                //here isTankchartAvl = 1 because for all site we must show column opendip,closedip
                return response($this->GenerateResponse(200, ['isTankchartAvl' => 1, 'OffloadingData' => $array_result], '', true), 200);
            } else {
                return response($this->GenerateResponse(200, ['isTankchartAvl' => $site['isTankchartAvl'], 'OffloadingData' => $array_result], '', true), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Get Customer Ledger Report Data 
    public function getcustomerledgerreport(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $params['Start_Date'] = date('Y-m-d 00:00:01', strtotime($params['Start_Date'])); //set time fix
            $params['End_Date'] = date('Y-m-d 23:59:59', strtotime($params['End_Date'])); //set time fix
            $custdetail = $this->customerRepo->Search($params['Cust_Id'], $isfound);
            if ($custdetail == null) {
                return response($this->GenerateResponse(400, [], "Error Found in customer"), 400);
            }
            if ($params['Start_Date'] > $params['End_Date']) {
                return response($this->GenerateResponse(442, [], 'Start Date Can not Be Greater Than End Date'), 442);
            }
            $report = $this->customerledgerRepo->GetDataCustomerLedger($params, $isfound);
            $report = json_decode(json_encode($report), true);
            if (app()->environment('local')) {
                $imagePath = public_path('images/logo2.jpg');
            } else {
                $imagePath = url('images/logo2.jpg');
            }
            $custdetail['Previous_bal'] = 0;
            $custdetail['Total_Credit'] = 0;
            $custdetail['Total_Debit'] = 0;
            $custdetail['Total_Due'] = 0;
            if (count($report) > 0) {
                $custdetail['Previous_bal'] = abs($report[0]['cumulative']);
                foreach ($report as $entry) {
                    if (isset($entry["FuelAmount"])) {
                        if ($entry["EntryType"] === "Credit") {
                            $custdetail['Total_Credit'] += floatval($entry["FuelAmount"]);
                        } elseif ($entry["EntryType"] === "Debit") {
                            $custdetail['Total_Debit'] += floatval($entry["FuelAmount"]);
                        }
                    }
                }
                $custdetail['Total_Due'] = $custdetail['Previous_bal'] + $custdetail['Total_Debit'] - $custdetail['Total_Credit'];
            }
            // Log::alert($imagePath);
            return response()->json($this->GenerateResponse(200, ['custreport' => $report, 'Customer' => $custdetail, 'imagePath' => $imagePath], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //audit trails report
    public function GetAuditTrailsData(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $params['Start_Date'] = date('Y-m-d H:i:s', strtotime($params['Start_Date']));
            $params['End_Date'] = date('Y-m-d H:i:s', strtotime($params['End_Date']));

            $report =  $this->auditTrailsRepo->GetAuditTrailsByDates($params, $isfound);

            return response()->json($this->GenerateResponse(200, ['auditreport' => $report], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }


    //product summary report
    public function getproductsummaryreport()
    {
        try {

            $monthStartDate = date("Y-m-1 00:00:01");
            $currentdate = date("Y-m-d H:i:s");
            $isfound = true;
            $datetime = [
                'Start_Date' => $monthStartDate,
                'End_Date' => $currentdate
            ];

            $transaction = $this->transactionsRepo->GetProductSummary($datetime, $isfound);
            $array_transaction =  json_decode(json_encode($transaction), true);

            return response($this->GenerateResponse(200, $array_transaction, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //product summary report
    public function getdashproductsummary(Request $request)
    {
        try {
            $params = $request->except('_method', '_token');
            $monthStartDate = date("Y-m-1 00:00:01");
            $currentdate = date("Y-m-d H:i:s");
            $isfound = true;
            $datetime = [
                'Start_Date' => $monthStartDate,
                'End_Date' => $currentdate,
                'Sid' => $params['Site_Id']
            ];

            $transaction = $this->transactionsRepo->GetdashProductSummary($datetime, $isfound);
            $array_transaction =  json_decode(json_encode($transaction), true);

            return response($this->GenerateResponse(200, $array_transaction, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Both Tally Report is Working 
    //Tally Report From Trx table (Actual Data From Trx Table) (03022025) 
    public function GetTallyDataFromTrxTable(Request $request)
    {
        try {
            $isfound = true;
            $tallyresponse = [];
            $reqdata = $request->except('_method', '_token');
            $SDate = date('Y-m-d', strtotime($reqdata['Start_Date'] . '-1  day'));
            $EDate = $reqdata['End_Date'];
            $day1 = Carbon::parse($SDate);
            $day2 = Carbon::parse($EDate);
            $diffInDays = $day2->diffInDays($day1);

            //if user select All Sites(Plants) then we need to find sites by division and perticularly that division's site fetch 
            $siteIds = [];

            //This all function is working but temp is disable and fetch from trx table(30082025)

            // if ($reqdata['Site_Id'] === -1) {
            //     //All Data Fetch from TallyData Table
            //     $divisionid = [$reqdata['Division_Id']];
            //     $fetchsites = $this->siteListRepo->FindSiteByDivisionId($divisionid, $isfound);
            //     if (!empty($fetchsites)) {
            //         $siteIds = array_column($fetchsites, 'Site_Id');
            //         $reqdata['Site_Ids'] = $siteIds;
            //     }
            //     // $result = $this->transactionsRepo->GetTallySalesData($params, $isfound);
            //     $result = $this->tallyDataRepo->FindTallyDataByDate($reqdata, $isfound);

            //     if (count($result) == 0 && !$isfound) {
            //         return response($this->GenerateResponse(442, []), 442);
            //     }
            //     return response($this->GenerateResponse(200, ['TallySalesResult' => $result], '', true), 200);
            // }
            for ($i = 0; $i < $diffInDays; $i++) {
                $StoreDate = date('Y-m-d', strtotime($SDate . ' +' . ($i + 1) . ' day'));
                $issaved = true;
                $isfound = true;
                $wantreturn = false;
                // $siteId = ['KP14'];
                // $siteId = 'All';

                // ************************************************************************************
                //If Site_Id == -1 (All) and records fetch from trx table (30082025)
                if ($reqdata['Site_Id'] === -1) {
                    $divisionid = [$reqdata['Division_Id']];
                    $fetchsites = $this->siteListRepo->FindSiteByDivisionId($divisionid, $isfound);
                    if (!empty($fetchsites)) {
                        $siteIds = array_column($fetchsites, 'Site_Id');
                        $reqdata['Site_Ids'] = $siteIds;
                    }
                }
                // ************************************************************************************
                $siteId = ($reqdata['Site_Id'] === -1) ? $siteIds : [$reqdata['Site_Id']];
                $params = [
                    'Site_Id' => $siteId,
                    'Start_Date' => $StoreDate
                ];
                //New logic developed (record must be get from shift date time)(18102024)
                //================================================================================
                //Get only connected sites(not for manual sites)(19112024)
                $GetShift = $this->shiftEndManualRepo->GetShiftForTally($params, $isfound);
                $mergedArray = [];
                foreach ($GetShift as $site_id => $shifts) {
                    $shiftData = [];
                    $shiftcode['ShiftCode'] = [];
                    // Iterate over the shifts for each site
                    foreach ($shifts as $index => $shift) {
                        // Use dynamic shift labels based on index
                        $shiftLabel = 'Shift' . chr(65 + $shift['Shift_No'] - 1); // Generates ShiftA, ShiftB, ShiftC, etc.
                        $shiftcode['ShiftCode'][] =  chr(65 + $shift['Shift_No'] - 1); // Generates A, B, C, etc.

                        // Assign dynamic start and end dates for each shift
                        $shiftData[$shiftLabel . '_start_date'] = $shift['Open_Time'];
                        $shiftData[$shiftLabel . '_end_date'] = $shift['Close_Time'];
                    }
                    // Prepare data for tally
                    $data = array_merge(
                        ['Site_Id' => [$site_id]],
                        $shiftcode,
                        $shiftData
                    );

                    // Retrieve and merge tally sales data
                    $Sitetallydata = $this->transactionsRepo->GetTallySalesData($data, $isfound);
                    $mergedArray = array_merge($mergedArray, $Sitetallydata);
                }
                //================================================================================ 
                $tallydata = $mergedArray;
                $startDate = $params['Start_Date'];
                $invoiceDate = date('d-m-Y', strtotime($startDate));
                $poDate = date('d.m.Y', strtotime($startDate));
                $result = json_decode(json_encode($tallydata), true);
                // dd($result);

                $Finalresult = [];

                foreach ($result as $val) {
                    //Generate Invoice No For All MOP
                    $InvoiceNo = '';
                    // $LastTallyRecord = $this->tallyDataRepo->GetLastRecordofTally($val['Site_Id'], $isfound);
                    // if ($LastTallyRecord != null) {
                    //     // if ($val['MOP'] == 'CASH' || $val['MOP'] == 'Cash') {
                    //     // if ($currentDate != $LastTallyRecord['Date']) {
                    //     // $InvoiceNo = $LastTallyRecord['Invoice_No'] + 1;
                    //     $InvoiceNo = str_pad($LastTallyRecord['Invoice_No'] + 1, 6, '0', STR_PAD_LEFT);
                    // } else {
                    //     // $InvoiceNo = 1;
                    //     $InvoiceNo = str_pad(1, 6, '0', STR_PAD_LEFT);
                    // }
                    // Set Voucher Type
                    if ($val['MOP'] === 'CREDIT') {
                        $voucherType = 'Sales&nbsp;' . preg_replace('/[^a-zA-Z0-9 \.,-]/', '', trim($val['ro_name']));
                    } elseif ($val['MOP'] === 'CASH') {
                        $voucherType = 'Sales&nbsp;' . preg_replace('/[^a-zA-Z0-9 \.,-]/', '', trim($val['Site_Name']));
                    } elseif ($val['MOP'] === 'CARD' || $val['MOP'] === 'MOBILEPAY' || $val['MOP'] === 'KAZANG') {
                        $voucherType = 'Sales&nbsp;' . preg_replace('/[^a-zA-Z0-9 \.,-]/', '', trim($val['ro_name']));
                    } elseif ($val['MOP'] === 'ONLINE') {
                        $voucherType = 'Sales&nbsp;' . preg_replace('/[^a-zA-Z0-9 \.,-]/', '', trim($val['ro_name']));
                    } else {
                        $voucherType = ''; // Default case, if needed
                    }

                    // Set Party Name
                    if ($val['MOP'] === 'CREDIT') {
                        $partyName = $val['site_name'];
                    } elseif ($val['MOP'] === 'CASH') {
                        $partyName = $val['Site_Name'] . ' Collection';
                    } elseif ($val['MOP'] === 'CARD' || $val['MOP'] === 'MOBILEPAY' || $val['MOP'] === 'KAZANG') {
                        $partyName = $val['order_no'] . ' ' . $val['ro_name'];
                    } elseif ($val['MOP'] === 'ONLINE') {
                        $partyName =  'ONLINE' . ' ' . $val['ro_name'];
                    } else {
                        $partyName = ''; // Default case, if needed
                    }

                    // Set Truck No
                    if ($val['MOP'] === 'CREDIT') {
                        $truckNo = $val['Vehicle_No'];
                    } elseif ($val['MOP'] === 'CASH') {
                        $truckNo = 'CASH SALE';
                    } elseif ($val['MOP'] === 'CARD' || $val['MOP'] === 'MOBILEPAY' || $val['MOP'] === 'KAZANG') {
                        $truckNo = $val['order_no'] . ' ' . $val['ro_name'];
                    } else {
                        $truckNo = ''; // Default case, if needed
                    }

                    // Set PO No
                    if ($val['MOP'] === 'CREDIT' || $val['MOP'] === 'Credit') {
                        $PoNO = $val['order_no'];
                    } elseif ($val['MOP'] === 'CASH' || $val['MOP'] === 'Cash') {
                        $PoNO = ($val['shift'] == 'Shift A') ? 1 : 2;
                    } elseif ($val['MOP'] === 'CARD' || $val['MOP'] === 'Card' || $val['MOP'] === 'MOBILEPAY' || $val['MOP'] === 'KAZANG') {
                        // $PoNO = $val['Transaction_Id'];
                        $PoNO = ($val['shift'] == 'Shift A') ? 1 : 2;
                    } else {
                        $PoNO = ''; // Default case, if needed
                    }

                    //New Set Sales_Ledger
                    //Remove KARAN Name From SiteName where Country Rwanda
                    $SalesLedger = '';
                    if ($val['Division_Id'] === 7) {
                        $result = preg_replace("/karan/i", "", $val['ro_name']);
                        $result = trim($result);
                        $SalesLedger = 'Fuel Retail Sales ' . $result;
                    } else {
                        $SalesLedger = 'Fuel Retail Sales'; // Default case
                    }

                    // Diesel Shimabala

                    $Finalresult = [
                        'Site_Id' => $val['Site_Id'],
                        'Inv_Date' => $invoiceDate,
                        // 'Inv_No' => $val['Site_Id'] . '/' . $InvoiceNo, //old one 
                        'Inv_No' => '',
                        // 'Reference_No' => $val['Site_Id'] . '/' . $InvoiceNo, //old one
                        'Reference_No' => '',
                        'Voucher_Type' => $voucherType,
                        'Sales_Ledger' => $SalesLedger,
                        'Party_Name' => $partyName,
                        'SKU_Name' => str_replace(' ', '&nbsp;', $val['skuname']),
                        'Godown' => isset($val['ro_name']) ? $val['ro_name'] . ' Location' : $val['Site_Name'] . ' Location',
                        'Qty' => $val['tot_volume'],
                        'Base_Price' => $val['base_price'],
                        'Amount' => $val['amount'],
                        'VAT' => $val['vat_amount'],
                        'Grand_total' => $val['grand_amount'],
                        'NARRATION' => $val['narration'],
                        'PO_No' => $PoNO,
                        'PODate' => $poDate,
                        'TruckNo' => $truckNo,
                        'Qty.' => $val['tot_volume'],
                        'Cost_Center' => '', // Assuming this is a key in $val
                        'TSC_Payable' => '', // Assuming this is a key in $val
                        'CNT' => '', // Assuming this is a key in $val
                        'Shift_UDF' => '', // Assuming this is a key in $val
                        'Currency' => '', // Assuming this is a key in $val
                        'Customer_Refrence_No' => '', // Assuming this is a key in $val
                        'D_Note_No' => '', // Assuming this is a key in $val
                        'Shift' => $val['shift'],
                        'Payment_Type' => $val['MOP'], //set mop value for further use,
                        'Cost_Center' => isset($val['Site_Name']) ? $val['Site_Name'] : $val['ro_name'], //add site name
                        'Discount_Amt' => $val['MOP'] == 'CREDIT' ? $val['discount_amt'] : '' //this is only for Customer Order 
                    ];
                    if (count($Finalresult) > 0) {
                        // $saveArray[] = [
                        //     'Sid' => $val['Sid'],
                        //     'Site_Id' => $val['Site_Id'],
                        //     'Invoice_No' => $InvoiceNo,
                        //     'Date' => $StoreDate,
                        //     'MOP' => $val['MOP'],
                        //     'Create_By' => 'CronJob',
                        //     'Create_Date' => date('Y-m-d H:i:s'),
                        //     'Tallyjson' => json_encode($Finalresult),
                        //     'Shift' => $val['shift']
                        // ];

                        $tallyresponse[] = $Finalresult;
                    }
                }
            }
            if (count($tallyresponse) == 0 && !$isfound) {
                return response($this->GenerateResponse(442, []), 442);
            }
            return response($this->GenerateResponse(200, ['TallySalesResult' => $tallyresponse], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }


    //Shift End Report 
    public function getshiftendreport(Request $request)
    {
        $params = $request->except('_method', '_token');
        $sitelist = SessionHelper::GetSiteaccess();
        $params['Start_Date'] = date('Y-m-d H:i:s', strtotime($params['Start_Date']));
        $params['End_Date'] = date('Y-m-d H:i:s', strtotime($params['End_Date']));
        $isfound = true;
        $data = [
            'Start_Date' => $params['Start_Date'],
            'End_Date' => $params['End_Date'],
            'Sid' => $params['Sid'],
            'Site_Id' => $params['Site_Id']
        ];

        $shiftenddata =  $this->shiftEndManualRepo->GetShiftEndReport($sitelist, $data, $isfound);
        $array_shiftenddata =  json_decode(json_encode($shiftenddata), true);

        return response($this->GenerateResponse(200, $array_shiftenddata, '', true), 200);
    }

    //Customer Balance Report
    public function getcustomerbalancereport(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $divisionlist = SessionHelper::GetDivisionaccess();
            if ($params['Cust_Id'] != -1) {
                $custdetail = $this->customerRepo->Search($params['Cust_Id'], $isfound);
                if ($custdetail == null) {
                    return response($this->GenerateResponse(400, [], "Error Found in customer"), 400);
                }
            }
            $report = $this->customerRepo->GetDataCustomerBalance($divisionlist, $params, $isfound);
            $array_report = json_decode(json_encode($report), true);

            return response()->json($this->GenerateResponse(200, ['custreport' => $array_report], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Daily Sales Summary Report (Data by Date )
    public function GetDailySalesSummary(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $sitelist = SessionHelper::GetSiteaccess();
            $selected_date = $params['Date'];
            $selected_start = date('Y-m-d 00:00:01', strtotime($selected_date));
            $selected_end = date('Y-m-d 23:59:59', strtotime($selected_date));

            $monthStartDate = date('Y-m-01 00:00:01', strtotime($selected_date));
            $new_monthStartDate =  new DateTime($monthStartDate);
            $new_selectedDate = new DateTime($params['Date']);


            $current_date = date("Y-m-d H:i:s");
            $interval = $new_monthStartDate->diff($new_selectedDate);
            $daysDifference = $interval->days;

            $No_Of_Days = date('d', strtotime($selected_date)); // Output: 15
            $totalDaysInMonth = date("t", strtotime($selected_date));
            $data = [
                'SelectedDate_Start' => $selected_start,
                'SelectedDate_End' => $selected_end,
                'Monthstart' => $monthStartDate,
                'Current_Time' => $current_date,
                'No_Of_Days' => $No_Of_Days,
                'No_of_Days_Month' => $totalDaysInMonth
            ];
            $reportdata = $this->transactionsRepo->GetDailySalesSummary($sitelist, $data, $isfound);
            $array_reportdata = json_decode(json_encode($reportdata), true);


            //new part 
            for ($i = 0; $i < count($array_reportdata); $i++) {
                $last_accum_short_petrol = '';
                $last_accumesale_petrol = '';
                $last_accumesale_diesel = '';
                $last_accum_short_diesel = '';
                $monthEndDate = date('Y-m-t 23:59:59', strtotime($selected_date));
                $params_petrol = [
                    'Sid' => $array_reportdata[$i]['id'],
                    'ReportType' => 1,
                    'Product_No' => 2,
                    'Product_Name' => 'Petrol',
                    'Start_Date' => $monthStartDate,
                    'End_Date' => $monthEndDate
                ];
                $reconcilationdata_petrol = $this->reportsRepo->GetMonthShiftReconciliation($params_petrol, $isfound);
                if (count($reconcilationdata_petrol) > 0) {
                    // $dates_reconcilationpetrol = array_map(fn($entry) => date('Y-m-d', strtotime($entry['Close_Time'])), $reconcilationdata_petrol);
                    $dates_reconcilationpetrol = array_map(function ($entry) {
                        return date('Y-m-d', strtotime($entry['Close_Time']));
                    }, $reconcilationdata_petrol);

                    $exists_petrol = in_array($selected_date, $dates_reconcilationpetrol);
                    if ($exists_petrol) {
                        foreach ($reconcilationdata_petrol as $entry) {
                            // Extract the date part of Close_Time
                            $close_date = date('Y-m-d', strtotime("-1 day", strtotime($entry['Close_Time'])));
                            // Check if Close_Time's date matches the selected date
                            if ($close_date == $selected_date && $last_accum_short_petrol == '') {
                                $last_accum_short_petrol = $entry['Variation']; // Store the last matching value
                                $last_accumesale_petrol = $entry['Accum_Sale'];
                            }
                        }
                    } else {
                        $last_accum_short_petrol = $reconcilationdata_petrol[array_key_last($reconcilationdata_petrol)]['Variation'];
                        $last_accumesale_petrol = $reconcilationdata_petrol[array_key_last($reconcilationdata_petrol)]['Accum_Sale'];
                    }
                }
                $array_reportdata[$i]['Petrol_Accumeshort'] = $last_accum_short_petrol;
                $array_reportdata[$i]['Petrol_Accumesale'] = $last_accumesale_petrol;
                $last_accum_short_petrol = '';
                $last_accumesale_petrol = '';
                $params_diesel = [
                    'Sid' => $array_reportdata[$i]['id'],
                    'ReportType' => 1,
                    'Product_No' => 1,
                    'Product_Name' => 'Diesel',
                    'Start_Date' => $monthStartDate,
                    'End_Date' => $monthEndDate
                ];
                $reconcilationdata_diesel = $this->reportsRepo->GetMonthShiftReconciliation($params_diesel, $isfound);

                if (count($reconcilationdata_diesel) > 0) {
                    // Extract only the dates from Close_Time
                    // $dates_reconcilationdiesel = array_map(fn($entry) => date('Y-m-d', strtotime($entry['Close_Time'])), $reconcilationdata_diesel);
                    $dates_reconcilationdiesel = array_map(function ($entry) {
                        return date('Y-m-d', strtotime($entry['Close_Time']));
                    }, $reconcilationdata_diesel);
                    // Search for the date in the array
                    $exists_diesel = in_array($selected_date, $dates_reconcilationdiesel);
                    if ($exists_diesel) {
                        foreach ($reconcilationdata_diesel as $entry1) {
                            // Extract the date part of Close_Time
                            $close_date = date('Y-m-d', strtotime("-1 day", strtotime($entry1['Close_Time'])));
                            // Check if Close_Time's date matches the selected date

                            if ($close_date == $selected_date && $last_accum_short_diesel == '') {
                                $last_accum_short_diesel = $entry1['Variation']; // Store the last matching value
                                $last_accumesale_diesel = $entry1['Accum_Sale'];
                            }
                        }
                    } else {
                        $last_accum_short_diesel = $reconcilationdata_diesel[array_key_last($reconcilationdata_diesel)]['Variation'];
                        $last_accumesale_diesel = $reconcilationdata_diesel[array_key_last($reconcilationdata_diesel)]['Accum_Sale'];
                    }
                }
                $array_reportdata[$i]['Diesel_Accumeshort'] = $last_accum_short_diesel;
                $array_reportdata[$i]['Diesel_Accumesale'] = $last_accumesale_diesel;
                $last_accum_short_diesel = '';
                $last_accumesale_diesel = '';
            }

            return response($this->GenerateResponse(200, $array_reportdata, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //MTD Summary Report
    public function GetMTDSummaryReport(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $sitelist = SessionHelper::GetSiteaccess();
            $params['Start_Date'] = date('Y-m-01 00:00:01', strtotime($params['Date']));
            $params['End_Date'] = date('Y-m-d 23:59:59', strtotime($params['Date']));
            $array_reportdata = $this->transactionsRepo->GetMTDSummaryData($params, $isfound);
            return response($this->GenerateResponse(200, $array_reportdata, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    // ************************************************************************************************
    //Test Try to get tally data result from trx fast (this is for testing)

    public function GetTallyDataFromTrxTableTEST(Request $request)
    {
        $isfound = true;
        $tallyresponse = [];
        $reqdata = $request->except('_method', '_token');
        $SDate = date('Y-m-d', strtotime($reqdata['Start_Date'] . '-1  day'));
        $EDate = $reqdata['End_Date'];
        $day1 = Carbon::parse($SDate);
        $day2 = Carbon::parse($EDate);
        $diffInDays = $day2->diffInDays($day1);

        //if user select All Sites(Plants) then we need to find sites by division and perticularly that division's site fetch 
        if ($reqdata['Site_Id'] === -1) {
            $siteIds = [];
            $divisionid = [$reqdata['Division_Id']];
            $fetchsites = $this->siteListRepo->FindSiteByDivisionId($divisionid, $isfound);
            if (!empty($fetchsites)) {
                $siteIds = array_column($fetchsites, 'Site_Id');
            }
        }
        // Collect all shifts for all sites within the date range
        for ($i = 0; $i < $diffInDays; $i++) {
            $StoreDate = date('Y-m-d', strtotime($SDate . ' +' . ($i + 1) . ' day'));
            $siteId = ($reqdata['Site_Id'] === -1) ? $siteIds : [$reqdata['Site_Id']];
            $params = [
                'Site_Id' => $siteId,
                'Start_Date' => $StoreDate
            ];

            $GetShift = $this->shiftEndManualRepo->GetShiftForTally($params, $isfound);

            foreach ($GetShift as $site_id => $shifts) {
                $shiftData = [];
                $shiftcode['ShiftCode'] = [];

                foreach ($shifts as $index => $shift) {
                    $shiftLabel = 'Shift' . chr(65 + $index);
                    $shiftcode['ShiftCode'][] = chr(65 + $index);
                    $shiftData[$shiftLabel . '_start_date'] = $shift['Open_Time'];
                    $shiftData[$shiftLabel . '_end_date'] = $shift['Close_Time'];
                }

                // Store shift details for batch processing
                $allShiftData[] = array_merge(
                    ['Site_Id' => $site_id],
                    $shiftcode,
                    $shiftData
                );
            }
        }

        // Fetch all transaction data in one query
        if (!empty($allShiftData)) {
            $mergedArray = $this->transactionsRepo->GetTallySalesDataTEST($allShiftData, $isfound);
        }
        //================================================================================ 
        $tallydata = $mergedArray;
        $startDate = $params['Start_Date'];
        $invoiceDate = date('d-m-Y', strtotime($startDate));
        $poDate = date('d.m.Y', strtotime($startDate));
        $result = json_decode(json_encode($tallydata), true);
        // dd($result);

        $Finalresult = [];

        foreach ($result as $val) {
            //Generate Invoice No For All MOP
            $InvoiceNo = '';
            $LastTallyRecord = $this->tallyDataRepo->GetLastRecordofTally($val['Site_Id'], $isfound);
            if ($LastTallyRecord != null) {
                // if ($val['MOP'] == 'CASH' || $val['MOP'] == 'Cash') {
                // if ($currentDate != $LastTallyRecord['Date']) {
                // $InvoiceNo = $LastTallyRecord['Invoice_No'] + 1;
                $InvoiceNo = str_pad($LastTallyRecord['Invoice_No'] + 1, 6, '0', STR_PAD_LEFT);
            } else {
                // $InvoiceNo = 1;
                $InvoiceNo = str_pad(1, 6, '0', STR_PAD_LEFT);
            }
            // Set Voucher Type
            if ($val['MOP'] === 'CREDIT') {
                $voucherType = 'Sales&nbsp;' . preg_replace('/[^a-zA-Z0-9 \.,-]/', '', trim($val['ro_name']));
            } elseif ($val['MOP'] === 'CASH') {
                $voucherType = 'Sales&nbsp;' . preg_replace('/[^a-zA-Z0-9 \.,-]/', '', trim($val['Site_Name']));
            } elseif ($val['MOP'] === 'CARD' || $val['MOP'] === 'MOBILEPAY') {
                $voucherType = 'Sales&nbsp;' . preg_replace('/[^a-zA-Z0-9 \.,-]/', '', trim($val['ro_name']));
            } elseif ($val['MOP'] === 'ONLINE') {
                $voucherType = 'Sales&nbsp;' . preg_replace('/[^a-zA-Z0-9 \.,-]/', '', trim($val['ro_name']));
            } else {
                $voucherType = ''; // Default case, if needed
            }

            // Set Party Name
            if ($val['MOP'] === 'CREDIT') {
                $partyName = $val['site_name'];
            } elseif ($val['MOP'] === 'CASH') {
                $partyName = $val['Site_Name'] . ' Collection';
            } elseif ($val['MOP'] === 'CARD' || $val['MOP'] === 'MOBILEPAY') {
                $partyName = $val['order_no'] . ' ' . $val['ro_name'];
            } elseif ($val['MOP'] === 'ONLINE') {
                $partyName =  'ONLINE' . ' ' . $val['ro_name'];
            } else {
                $partyName = ''; // Default case, if needed
            }

            // Set Truck No
            if ($val['MOP'] === 'CREDIT') {
                $truckNo = $val['Vehicle_No'];
            } elseif ($val['MOP'] === 'CASH') {
                $truckNo = 'CASH SALE';
            } elseif ($val['MOP'] === 'CARD' || $val['MOP'] === 'MOBILEPAY') {
                $truckNo = $val['order_no'] . ' ' . $val['ro_name'];
            } else {
                $truckNo = ''; // Default case, if needed
            }

            // Set PO No
            if ($val['MOP'] === 'CREDIT' || $val['MOP'] === 'Credit') {
                $PoNO = $val['order_no'];
            } elseif ($val['MOP'] === 'CASH' || $val['MOP'] === 'Cash') {
                $PoNO = ($val['shift'] == 'Shift A') ? 1 : 2;
            } elseif ($val['MOP'] === 'CARD' || $val['MOP'] === 'Card' || $val['MOP'] === 'MOBILEPAY') {
                // $PoNO = $val['Transaction_Id'];
                $PoNO = ($val['shift'] == 'Shift A') ? 1 : 2;
            } else {
                $PoNO = ''; // Default case, if needed
            }

            // Diesel Shimabala

            $Finalresult = [
                'Site_Id' => $val['Site_Id'],
                'Inv_Date' => $invoiceDate,
                // 'Inv_No' => $val['Site_Id'] . '/' . $InvoiceNo, //old one 
                'Inv_No' => '',
                // 'Reference_No' => $val['Site_Id'] . '/' . $InvoiceNo, //old one
                'Reference_No' => '',
                'Voucher_Type' => $voucherType,
                'Sales_Ledger' => 'Fuel Retail Sales',
                'Party_Name' => $partyName,
                'SKU_Name' => str_replace(' ', '&nbsp;', $val['skuname']),
                'Godown' => isset($val['ro_name']) ? $val['ro_name'] . ' Location' : $val['Site_Name'] . ' Location',
                'Qty' => $val['tot_volume'],
                'Base_Price' => $val['base_price'],
                'Amount' => $val['amount'],
                'VAT' => $val['vat_amount'],
                'Grand_total' => $val['grand_amount'],
                'NARRATION' => $val['narration'],
                'PO_No' => $PoNO,
                'PODate' => $poDate,
                'TruckNo' => $truckNo,
                'Qty.' => $val['tot_volume'],
                'Cost_Center' => '', // Assuming this is a key in $val
                'TSC_Payable' => '', // Assuming this is a key in $val
                'CNT' => '', // Assuming this is a key in $val
                'Shift_UDF' => '', // Assuming this is a key in $val
                'Currency' => '', // Assuming this is a key in $val
                'Customer_Refrence_No' => '', // Assuming this is a key in $val
                'D_Note_No' => '', // Assuming this is a key in $val
                'Shift' => $val['shift'],
                'Payment_Type' => $val['MOP'] //set mop value for further use
            ];
            if (count($Finalresult) > 0) {
                // $saveArray[] = [
                //     'Sid' => $val['Sid'],
                //     'Site_Id' => $val['Site_Id'],
                //     'Invoice_No' => $InvoiceNo,
                //     'Date' => $StoreDate,
                //     'MOP' => $val['MOP'],
                //     'Create_By' => 'CronJob',
                //     'Create_Date' => date('Y-m-d H:i:s'),
                //     'Tallyjson' => json_encode($Finalresult),
                //     'Shift' => $val['shift']
                // ];

                $tallyresponse[] = $Finalresult;
            }
        }

        if (count($tallyresponse) == 0 && !$isfound) {
            return response($this->GenerateResponse(442, []), 442);
        }
        return response($this->GenerateResponse(200, ['TallySalesResult' => $tallyresponse], '', true), 200);
    }
    //**************************************************************************************************

    //Report - Attendant Wise Report
    public function AttendantWiseReport(Request $request)
    {
        try {
            $params = $request->except('_method', '_token');

            $params['Start_Date'] = date('Y-m-d', strtotime($params['Start_Date']));
            $params['End_Date'] = date('Y-m-d', strtotime($params['End_Date']));
            $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                $params['Sid'] = $site['id'];
                if ($params['Start_Date'] > $params['End_Date']) {
                    return response($this->GenerateResponse(442, [], 'Start Date Can not Be Greater Than End Date'), 442);
                }
                $isfound = true;
                $records = $this->shiftEndManualRepo->GetAttendantwisereport($params, $isfound);
                $array_records = json_decode(json_encode($records), true);
                if (count($records) == 0 && !$isfound) {
                    return response($this->GenerateResponse(442, []), 442);
                }
                return response($this->GenerateResponse(200, $records, '', true), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Report - Payment Status Report 
    public function GetPaymentStatusReport(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $params['Start_Date'] = date('Y-m-d 00:00:01', strtotime($params['Start_Date']));
            $params['End_Date'] = date('Y-m-d 23:59:59', strtotime($params['End_Date']));
            $custpaylist = $this->paymentRepo->GetPayStatusReportByCustId($params, $isfound);
            // $user = Auth::guard('admin')->user();
            // $divisionlist = SessionHelper::GetDivisionaccess();
            // if ($user->Role_Id === 1 || $user->Role_Id === 2) {
            //     $custpaylist = $this->paymentRepo->GetPaymentList($divisionlist, $isfound);
            // } else {
            //     $cusid = $user['Custid'];
            //     $custpaylist = $this->paymentRepo->GetPaymentListbyCustId($cusid, $isfound);
            // }
            // if ($custpaylist === null || !$isfound) {
            //     throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            // }
            // for ($i = 0; $i < count($custpaylist); $i++) {
            //     // $custpaylist[$i]['Role_Id'] = $user['Role_Id'];
            //     if ($custpaylist[$i]['Ref_No'] == 'null') {
            //         $custpaylist[$i]['Ref_No'] = '-';
            //     }
            //     if ($custpaylist[$i]['Flag'] == 0) {
            //         $custpaylist[$i]['Flag'] = 'Pending';
            //         $custpaylist[$i]['stclass'] = 'bg-danger';
            //     } else {
            //         $custpaylist[$i]['Flag'] = 'Approved';
            //         $custpaylist[$i]['stclass'] = 'bg-success';
            //     }
            // }
            return response()->json($this->GenerateResponse(200, $custpaylist, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
