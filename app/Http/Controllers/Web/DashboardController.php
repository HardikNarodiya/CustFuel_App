<?php

namespace App\Http\Controllers\Web;

use App\Helper\SessionHelper;
use App\Http\Controllers\Controller;
use App\ORM_Model\ConnectionStatus\Methods\ConnectionInterface;
use App\ORM_Model\CustomerDetails\Methods\CustomerDetailsInterface;
use App\ORM_Model\DriverMaster\Methods\DriverMasterInterface;
use App\ORM_Model\Inventory\Methods\InventoryInterface;
use App\ORM_Model\NozzleList\Methods\NozzleListInterface;
use App\ORM_Model\OrderMaster\Methods\OrderMasterInterface;
use App\ORM_Model\RouteMaster\Methods\RouteMasterInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\TankList\Methods\TankListInterface;
use App\ORM_Model\Transactions\Methods\TransactionsInterface;
use App\ORM_Model\VehicleMaster\Methods\VehicleMasterInterface;
use App\ORM_Model\PageList\Methods\PageListInterface;
use App\ORM_Model\UserRole\Methods\UserroleInterface;
use App\ORM_Model\Users\Methods\UsersInterface;
use App\ORM_Model\PriceChange\Methods\PriceChangeInterface;
use App\ORM_Model\CustomerPayment\Methods\CustomerPaymentInterface;
use App\ORM_Model\ParaConfig\Methods\ParaConfigInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use App\Helper\DateTimeHelper;

class DashboardController extends Controller
{
    use OtherTrait;
    private $inventoryRepo;
    private $connectionRepo;
    private $siteListRepo;
    private $transactionRepo;
    private $nozzleListRepo;
    private $tankListRepo;
    private $vehicleMasterRepo;
    private $driverMasterRepo;
    private $routeMasterRepo;
    private $ordermasterRepo;
    private $customerRepo;
    private $pagelistRepo;
    private $userRoleRepo;
    private $usersRepo;
    private $pricechangeRepo;
    private $customerpaymentRepo;
    private $paraConfigRepo;
    protected $issuccess = true;
    public function __construct(
        InventoryInterface $inventoryInterface,
        ConnectionInterface $connectionInterface,
        SiteListInterface $siteListInterface,
        TransactionsInterface $transactionsInterface,
        NozzleListInterface $nozzleListInterface,
        TankListInterface $tankListInterface,
        VehicleMasterInterface $vehicleMasterInterface,
        DriverMasterInterface $driverMasterInterface,
        RouteMasterInterface $routeMasterInterface,
        OrderMasterInterface $orderMasterInterface,
        CustomerDetailsInterface $customerDetailsInterface,
        PageListInterface $pageListInterface,
        UserroleInterface $userroleInterface,
        UsersInterface $usersInterface,
        PriceChangeInterface $priceChangeInterface,
        CustomerPaymentInterface $customerPaymentInterface,
        ParaConfigInterface $paraConfigInterface
    ) {
        $this->inventoryRepo = $inventoryInterface;
        $this->connectionRepo = $connectionInterface;
        $this->siteListRepo = $siteListInterface;
        $this->transactionRepo = $transactionsInterface;
        $this->nozzleListRepo = $nozzleListInterface;
        $this->tankListRepo = $tankListInterface;
        $this->vehicleMasterRepo = $vehicleMasterInterface;
        $this->driverMasterRepo = $driverMasterInterface;
        $this->routeMasterRepo = $routeMasterInterface;
        $this->ordermasterRepo = $orderMasterInterface;
        $this->customerRepo = $customerDetailsInterface;
        $this->pagelistRepo = $pageListInterface;
        $this->userRoleRepo = $userroleInterface;
        $this->usersRepo = $usersInterface;
        $this->pricechangeRepo = $priceChangeInterface;
        $this->customerpaymentRepo = $customerPaymentInterface;
        $this->paraConfigRepo = $paraConfigInterface;
    }


    public function getanaltsis()
    {
        $isfound = true;
        try {
            $User = Auth::guard('admin')->user();
            $payment = Session::get('payment');

            $CustOrderCount = [];
            $AuthorisedOrderCount = [];
            $accumsales = [];
            $monthbyorder = [];
            $vehiclebyorder = [];
            $TotalorderCount = [];
            $totalsell = [];
            $todaytransaction = [];
            $mergedNotifications = [];
            $countdata = [];
            $lastDayTotalStock = [];
            $txnweektxns = [];
            $lastweekorder = [];
            $nozzletankarray = [];
            $depomasterarray = [];
            $bucketTxns = [];
            $monthwisesale = [];
            $CustOrderCount = [];
            $AuthorisedOrderCount = [];
            $pagelist = [];
            $Myfavpage = [];
            $topsite = [];
            $sitelist = SessionHelper::GetSiteaccess();
            $divisionlist = SessionHelper::GetDivisionaccess(); //Work as country        
            if ($User['Role_Id'] == 1 || $User['Role_Id'] == 2) {
                // Total, Online, Offline Sites -
                $onlineSite = $this->connectionRepo->GetOnlineSiteCount($sitelist);
                $offlineSite = $this->connectionRepo->GetOfflineSiteCount($sitelist);
                $totalSite = $this->siteListRepo->TotalSiteCount($sitelist);
                // transaction (to get total sale) -
                $transaction = $this->transactionRepo->GetTransactionTotalForDashboard($sitelist, $this->issuccess);
                $totsale = 0;
                if (count($transaction) > 0) {
                    $totsale = $transaction['total_sale'];
                }
                $countdata = [
                    'online' => $onlineSite,
                    'offline' => $offlineSite,
                    'totalsite' => $totalSite,
                    'totalsale' => $totsale
                ];
                // Stock Data -
                $stock = $this->inventoryRepo->GetStockTotalForDashboard($sitelist, $this->issuccess);
                $totalvolume = 0;
                $totalullage = 0;
                $count = count($stock);
                for ($i = 0; $i < $count; $i++) {
                    $totalvolume += $stock[$i]['Volume'];
                    $totalullage += $stock[$i]['Ullage'];
                }
                $lastDayTotalStock = ['Volume' => number_format($totalvolume, 2, '.', ''), 'Ullage' => number_format($totalullage, 2, '.', '')];

                // Tank And Nozzle Count -
                $nozzlecount = $this->nozzleListRepo->GetNozzleCount($sitelist, $isfound);
                $tankcount = $this->tankListRepo->GetTankCount($sitelist, $isfound);
                $nozzletankarray = ['Nozzles' => $nozzlecount, 'Tanks' => $tankcount];

                // Master data count -
                $vehiclecount = $this->vehicleMasterRepo->GetVehicleCount($sitelist, $isfound);
                $drivercount = $this->driverMasterRepo->GetDriverCount($sitelist, $isfound);
                $routecount = $this->routeMasterRepo->GetRouteCount($sitelist, $isfound);
                $depomasterarray = [
                    'Vehicles' => $vehiclecount,
                    'Drivers' => $drivercount,
                    'Schedules' => $routecount
                ];

                // date wise last week transaction details -
                $lastWeekparDayTxn = $this->transactionRepo->GetTransactionSumlastWeekForDashboard($sitelist, $this->issuccess);
                $txnweektxns = [];
                $count = count($lastWeekparDayTxn);
                for ($i = 0; $i < $count; $i++) {
                    $txnweektxns["Date"][] = $lastWeekparDayTxn[$i]['transaction_date'];
                    $txnweektxns["Volume"][] = $lastWeekparDayTxn[$i]['volume'];
                }

                // Get Tansaction Bucket Count -
                $bucketTxns = $this->transactionRepo->GetTxnCountBucket($sitelist, $isfound);
                if (!$isfound) {
                    $bucketTxns = [];
                }

                // Get monthwise transaction sale of last 6 months -
                $monthwise_sale = $this->transactionRepo->GetMonthlySale($sitelist, $isfound);
                $monthwisesale = [];
                $count = count($monthwise_sale);
                for ($i = 0; $i < $count; $i++) {
                    $month = str_replace(' ', '', $monthwise_sale[$i]['txn_month']);
                    $monthwisesale["Month"][] = $month;
                    $monthwisesale["Volume"][] = $monthwise_sale[$i]['volume'];
                }

                //GK 27/11/2024
                $data = $User['Role_Id'];
                $userRole = $this->userRoleRepo->Search($data);
                $pagelist = $this->pagelistRepo->Getpagelist($userRole);
                $userid = $User['id'];
                $Myfavpage = $this->usersRepo->Search($userid, $isfound);
                $todaytransaction = $this->transactionRepo->gettodaytransaction($sitelist, $this->issuccess);
                //One Day Back from Current date Top Selling Site
                $topsite = $this->transactionRepo->gettopsite($sitelist);
                $OrderNotifications = $this->ordermasterRepo->getdata($sitelist);
                $PriceChangeNotifications = $this->pricechangeRepo->getPriceChange($sitelist);
                $CustomerPayment = $this->customerpaymentRepo->getPaymentAprrove($divisionlist);
                $filteredOrderNotifications = array_filter($OrderNotifications, function ($notification) {
                    return $notification['Status'] === "Processing";
                });
                $mergedNotifications = array_merge($PriceChangeNotifications, $filteredOrderNotifications, $CustomerPayment);
                $TotalorderCount = $this->ordermasterRepo->getordercount($sitelist);
                $totalsell = $this->transactionRepo->totalsell($sitelist);
                $monthStartDate = date("Y-m-1 00:00:01");
                $currentdate = date("Y-m-d H:i:s");
                $isfound = true;
                $datetime = [
                    'Start_Date' => $monthStartDate,
                    'End_Date' => $currentdate
                ];
                $accumsales = $this->transactionRepo->GetProductSummaryDashboard($datetime, $isfound);
                $accumsales = json_decode(json_encode($accumsales), true);
            } else if ($User['Role_Id'] == 5) {
                //For Customer User
                $paymentcurency = Session::get('Payment_Currency');
                $paraconfig = $this->paraConfigRepo->GetMoneyExchangeRate($paymentcurency, $isfound);
                $exchangerate = $paraconfig[0]['Para_Value'];
                Session::put('Exchange_Rate', $paraconfig[0]['Para_Value']);   
                Session::put('CustPay_Curr', $paraconfig[0]['Para_Text']);

                $CustOrderCount = $this->ordermasterRepo->GetCustomerOrderCount($User['Custid'], $User['Role_Id'], $this->issuccess);
                $CustAvaBal = $this->customerRepo->GetAvalBalOfCustomer($User['Custid'], $this->issuccess);
                $CustAvaBal = $CustAvaBal - $CustOrderCount['Pending_Amount'];
                $CustAvaBal = $CustAvaBal / $exchangerate;
                $CustOrderCount['CustAvaBal'] = number_format($CustAvaBal, 2, '.', '');

                if ($payment != null) {

                    $exchangeRate = (float) $payment['ExchangeRate'];
                    $currencyType = $payment['Payment_CurrencyType'];
                    // Calculate and format amounts in base currency
                    if ($exchangeRate == 0) {
                        // No conversion needed
                        $CustOrderCount = [
                            'Total_Order' => $CustOrderCount['Total_Order'],
                            'Complete_Amount' => number_format((float)$CustOrderCount['Complete_Amount'], 2),
                            'Pending_Amount' => number_format((float)$CustOrderCount['Pending_Amount'], 2),
                            'CustAvaBal' => number_format((float)$CustOrderCount['CustAvaBal'], 2),
                        ];
                    } else {

                        if (in_array($currencyType, ['RWF', 'MWK', 'MZN'])) {
                            $CustOrderCount = [
                                'Total_Order' => $CustOrderCount['Total_Order'],
                                'Complete_Amount' => number_format((float)$CustOrderCount['Complete_Amount'] * $exchangeRate, 2) . ' ' . $currencyType,
                                'Pending_Amount' => number_format((float)$CustOrderCount['Pending_Amount'] * $exchangeRate, 2) . ' ' . $currencyType,
                                'CustAvaBal' => number_format((float)$CustOrderCount['CustAvaBal'] * $exchangeRate, 2) . ' ' . $currencyType,
                            ];
                        } elseif ($currencyType == 'USD') {
                            $CustOrderCount = [
                                'Total_Order' => $CustOrderCount['Total_Order'],
                                'Complete_Amount' => number_format((float)$CustOrderCount['Complete_Amount'] / $exchangeRate, 2) . ' ' . $currencyType,
                                'Pending_Amount' => number_format((float)$CustOrderCount['Pending_Amount'] / $exchangeRate, 2) . ' ' . $currencyType,
                                'CustAvaBal' => number_format((float)$CustOrderCount['CustAvaBal'] / $exchangeRate, 2) . ' ' . $currencyType,
                            ];
                        } elseif ($currencyType == 'ZMW') {
                            // No conversion needed for ZMW
                            $CustOrderCount = [
                                'Total_Order' => $CustOrderCount['Total_Order'],
                                'Complete_Amount' => number_format((float)$CustOrderCount['Complete_Amount'], 2) . ' ZMW',
                                'Pending_Amount' => number_format((float)$CustOrderCount['Pending_Amount'], 2) . ' ZMW',
                                'CustAvaBal' => number_format((float)$CustOrderCount['CustAvaBal'], 2) . ' ZMW',
                            ];
                        } else {
                            // No conversion needed
                            $CustOrderCount = [
                                'Total_Order' => $CustOrderCount['Total_Order'],
                                'Complete_Amount' => number_format((float)$CustOrderCount['Complete_Amount'], 2),
                                'Pending_Amount' => number_format((float)$CustOrderCount['Pending_Amount'], 2),
                                'CustAvaBal' => number_format((float)$CustOrderCount['CustAvaBal'], 2),
                            ];
                        }
                    }
                } else {
                    $CustOrderCount['CustAvaBal'] = number_format($CustAvaBal, 2, '.', '');
                }
                $OrderNotifications = $this->ordermasterRepo->getdata($sitelist);
                $CustomerPayment = $this->customerpaymentRepo->getPaymentAprrove($divisionlist);
                $filteredOrderNotifications = array_filter($OrderNotifications, function ($notification) {
                    return $notification['Status'] === "Processing";
                });
                $mergedNotifications = array_merge($filteredOrderNotifications, $CustomerPayment);
                $TotalorderCount = $this->ordermasterRepo->getordercount($sitelist);
                // $vehiclebyorder = $this->ordermasterRepo->getvehiclebyorder();
                // $monthbyorder = $this->ordermasterRepo->getmonthbyorder();

                // date wise last week order details -7 days from current date -
                $lastweekorder = $this->ordermasterRepo->Getlastweekorder();
            } elseif ($User['Role_Id'] == 7) {
                //For Authorised User
                // $CustOrderCount = $this->ordermasterRepo->GetCustomerOrderCount($User['Custid'], $this->issuccess);
                $CustOrderCount = $this->ordermasterRepo->GetCustomerOrderCount($User['Custid'], $User['Role_Id'], $this->issuccess);
                $AuthorisedOrderCount = $this->ordermasterRepo->GetCustomerOrderCount($User['id'], $User['Role_Id'], $this->issuccess);
                $AuthorisedAvaBal = $this->customerRepo->GetAvalBalOfCustomer($User['Custid'], $this->issuccess);
                $AuthorisedAvaBal = $AuthorisedAvaBal - $CustOrderCount['Pending_Amount'];
                $AuthorisedOrderCount['CustAvaBal'] = number_format($AuthorisedAvaBal, 2, '.', '');
                $OrderNotifications = $this->ordermasterRepo->getdata($sitelist);
                $CustomerPayment = $this->customerpaymentRepo->getPaymentAprrove($divisionlist);
                $filteredOrderNotifications = array_filter($OrderNotifications, function ($notification) {
                    return $notification['Status'] === "Processing";
                });
                $mergedNotifications = array_merge($filteredOrderNotifications, $CustomerPayment);
                $TotalorderCount = $this->ordermasterRepo->getordercount($sitelist);
                $vehiclebyorder = $this->ordermasterRepo->getvehiclebyorder();
                $monthbyorder = $this->ordermasterRepo->getmonthbyorder();
            } elseif ($User['Role_Id'] == 4) {
                //Site login user
                $site_access = Session::get('site_access');
                // Log::warning('-----' . $site_access . '-----------------');
                if (!Session::has('site_access')) {
                    Log::warning('Session expired or not found for site_access');
                    // return response()->json($this->GenerateResponse(401,[],'',false), 401);
                    return response($this->GenerateResponse(401, [], 'Unauthorized Request'), 401);
                }
                $sitelist = $site_access;
                if ($site_access == "All") {
                } else {
                    $sitelist = explode(',', $site_access);
                }
                // Total, Online, Offline Sites -
                $onlineSite = $this->connectionRepo->GetOnlineSiteCount($sitelist);
                $offlineSite = $this->connectionRepo->GetOfflineSiteCount($sitelist);
                $totalSite = $this->siteListRepo->TotalSiteCount($sitelist);
                // transaction (to get total sale) -
                $transaction = $this->transactionRepo->GetTransactionTotalForDashboard($sitelist, $this->issuccess);
                $totsale = 0;
                if (count($transaction) > 0) {
                    $totsale = $transaction['total_sale'];
                }
                $countdata = [
                    'online' => $onlineSite,
                    'offline' => $offlineSite,
                    'totalsite' => $totalSite,
                    'totalsale' => $totsale
                ];
                // Stock Data -
                $stock = $this->inventoryRepo->GetStockTotalForDashboard($sitelist, $this->issuccess);
                $totalvolume = 0;
                $totalullage = 0;
                $count = count($stock);
                for ($i = 0; $i < $count; $i++) {
                    $totalvolume += $stock[$i]['Volume'];
                    $totalullage += $stock[$i]['Ullage'];
                }
                $lastDayTotalStock = ['Volume' => number_format($totalvolume, 2, '.', ''), 'Ullage' => number_format($totalullage, 2, '.', '')];

                // Tank And Nozzle Count -
                $nozzlecount = $this->nozzleListRepo->GetNozzleCount($sitelist, $isfound);
                $tankcount = $this->tankListRepo->GetTankCount($sitelist, $isfound);
                $nozzletankarray = ['Nozzles' => $nozzlecount, 'Tanks' => $tankcount];

                // Master data count -
                $vehiclecount = $this->vehicleMasterRepo->GetVehicleCount($sitelist, $isfound);
                $drivercount = $this->driverMasterRepo->GetDriverCount($sitelist, $isfound);
                $routecount = $this->routeMasterRepo->GetRouteCount($sitelist, $isfound);
                $depomasterarray = [
                    'Vehicles' => $vehiclecount,
                    'Drivers' => $drivercount,
                    'Schedules' => $routecount
                ];

                // date wise last week transaction details -
                $lastWeekparDayTxn = $this->transactionRepo->GetTransactionSumlastWeekForDashboard($sitelist, $this->issuccess);
                $txnweektxns = [];
                $count = count($lastWeekparDayTxn);
                for ($i = 0; $i < $count; $i++) {
                    $txnweektxns["Date"][] = $lastWeekparDayTxn[$i]['transaction_date'];
                    $txnweektxns["Volume"][] = $lastWeekparDayTxn[$i]['volume'];
                }

                // Get Tansaction Bucket Count -
                $bucketTxns = $this->transactionRepo->GetTxnCountBucket($sitelist, $isfound);
                if (!$isfound) {
                    $bucketTxns = [];
                }

                // Get monthwise transaction sale of last 6 months -
                $monthwise_sale = $this->transactionRepo->GetMonthlySale($sitelist, $isfound);
                $monthwisesale = [];
                $count = count($monthwise_sale);
                for ($i = 0; $i < $count; $i++) {
                    $month = str_replace(' ', '', $monthwise_sale[$i]['txn_month']);
                    $monthwisesale["Month"][] = $month;
                    $monthwisesale["Volume"][] = $monthwise_sale[$i]['volume'];
                }
            }
            return response()->json($this->GenerateResponse(200, ['accumsales' => $accumsales, 'monthbyorder' => $monthbyorder, 'vehiclebyorder' => $vehiclebyorder, 'TotalorderCount' => $TotalorderCount, 'totalsell' => $totalsell, 'todaytransaction' => $todaytransaction, 'OrderNotifications' => $mergedNotifications, 'countdata' => $countdata, 'lastdaystock' => $lastDayTotalStock, 'lastweektxns' => $txnweektxns, 'lastweekorder' => $lastweekorder, 'nozzletankcount' => $nozzletankarray, 'depomasterarray' => $depomasterarray, 'bucketTxns' => $bucketTxns, 'monthwisesale' => $monthwisesale, 'CustOrderCount' => $CustOrderCount, 'AuthorisedOrderCount' => $AuthorisedOrderCount, 'pagelist' => $pagelist, 'Myfavpage' => $Myfavpage, 'topSites' => $topsite], '', true), 200);
        } catch (Exception $e) {
        //    Log::alert("DashCon_" . $e . "\n_" . $site_access . "\n_User_" . $User['id']);
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 501);
        }
    }
    public function StoreFavPage(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $User = Auth::guard('admin')->user();
            $userid = $User['id'];
            $data = [
                'title' => $params[0]['title'],
                'category' => array(
                    'Menu_Name' => $params[0]['category']['Menu_Name'],
                    'Path_Name' => $params[0]['category']['Path_Name']
                ),
                'description' => $params[0]['description']
            ];
            $getfavpage = $this->usersRepo->Search($userid, $isfound);
            if ($getfavpage['fav_page'] != null) {
                $GetMyFev = json_decode($getfavpage['fav_page'], true);
                $GetMyFev[] =  $data;
            } else {
                $GetMyFev[] = $data;
            }
            $UserFavPage = $this->usersRepo->Updatefavpage($GetMyFev);
            $Myfavpage = $this->usersRepo->Search($userid, $isfound);
            if ($UserFavPage) {
                return response()->json($this->GenerateResponse(200, ['success' => true, 'message' => 'Favorite page updated successfully.', 'Myfavpage' => $Myfavpage], '', true), 200);
                return ['success' => true, 'message' => 'Favorite page updated successfully.'];
            } else {
                return ['success' => false, 'message' => 'Failed to update favorite page.'];
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 501);
        }
    }

    //delete fav_page
    public function Deletefavpage(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $User = Auth::guard('admin')->user();
            $userid = $User['id'];
            $getfavpage = $this->usersRepo->Search($userid, $isfound);
            if ($getfavpage['fav_page'] != null) {
                $GetMyFev = json_decode($getfavpage['fav_page'], true);
                // Remove $data from $GetMyFev
                $GetMyFev = array_filter($GetMyFev, function ($item) use ($params) {
                    return $item !== $params; // Keep items that don't match $params
                });
                $GetMyFev = array_values($GetMyFev);
            }
            $UserFavPage = $this->usersRepo->Updatefavpage($GetMyFev);
            if ($UserFavPage) {
                return ['success' => true, 'message' => 'Favorite page deleted successfully.'];
            } else {
                return ['success' => false, 'message' => 'Failed to deleted favorite page.'];
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 501);
        }
    }
}
