<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Redis;
use App\Http\Controllers\API\ApiPanelController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Web\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     if (!Auth::check()) {
//         return view('auth.login');
//     } else {
//         return view('home');
//     }
// });
// Route::get('/', [LoginController::class, 'viewlogin'])->name('login');

//this is for Default Route(We are using Default Auth for all login)
Auth::routes();

//api panel login page - 26042025
Route::get('/apidata', [ApiPanelController::class, 'showloginpage'])->name('login.show');
Route::post('/apidata/login', [ApiPanelController::class, 'loginapidata'])->name('login_submit');
Route::get('/apidata/dashboard', [ApiPanelController::class, 'dashboard'])->name('dashboard');
Route::get('/apidata/logoutapidata', [ApiPanelController::class, 'logoutapidata'])->name('logoutapidata');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Route::namespace('Web\Auth')->group(function () {
//     //     Route::get('/', 'WebAuthController@viewlogin')->name('login');
//     //     Route::post('/login', 'WebAuthController@verifylogin')->name('verify-login');

//     //This function is enabled because of auto logout
//     Route::get('/logout', 'WebAuthController@userlogout')->name('logout');
// });
Route::namespace('Auth')->group(function () {
    Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/', [LoginController::class, 'viewlogin']);
    //forgot the password from login page
    // Route::post('password/requestmail', 'loginController@sendmailforgotpassword');
    Route::post('password/requestmail', 'LoginController@sendmailforgotpassword')->name('password.requestmail');
});
Route::get('/logs/laravel', function () {
    $filePath = storage_path('logs/laravel.log'); // Adjust the path as needed

    if (file_exists($filePath)) {
        return Response::download($filePath, 'laravel.log');
    }

    return response()->json(['error' => 'File not found'], 404);
});
Route::group(['middleware' => ['web', 'auth.admin', 'page.access']], function () {
    Route::get('/home', 'HomeController@index')->name('home');

    // // Test Product Web Routes
    Route::namespace('Admin')->group(function () {
        /** Routes for product operation*/
        Route::get('/product/summary', 'ProductController@get');
        Route::get('/product/summary/get/{id}', 'ProductController@getprimary');
        Route::get('/product/summary/delete/{id}', 'ProductController@delete');
        Route::post('/product/summary/create', 'ProductController@create');
        Route::post('/product/summary/update', 'ProductController@update');
        Route::get('/product/summary/deleted', 'ProductController@getrestore');
        Route::get('/product/summary/restore/{id}', 'ProductController@restore');
        /** Product operation ends here */
    });

    Route::namespace('Web')->group(function () {
        // Route::namespace('Web')->prefix('Karan_Hos')->group(function () {
        //Dashboard
        Route::get('/analytics/summary', 'DashboardController@getanaltsis');
        //GK store fav_page 27/11/2024
        Route::post('/fav/page/create', 'DashboardController@StoreFavPage');
        //GK delete fav_page 27/11/2024
        Route::post('/fav/page/delete', 'DashboardController@Deletefavpage');

        // Site General Config
        Route::get('/site/summary', 'ROConfigController@getallsites');
        Route::post('/site/summary/create', 'ROConfigController@createsite');
        Route::get('/site/summary/get/{id}', 'ROConfigController@getprimarysite');
        Route::post('/site/summary/update', 'ROConfigController@updatesite');

        Route::get('/get-sitesforddl', 'ROConfigController@getsitesforddl'); //common use in every site-dropdown (all site list)
        //this only for automation site 
        Route::get('/get-sitesforddl/Automation', 'ROConfigController@getAutomationsitesforddl');
        //this only for manual site
        Route::get('/get-manual-sitesforddl', 'ROConfigController@getmanualsitesforddl'); //common use in every site-dropdown(only manual site list)

        Route::get('/get-sitebydistrict/{districtid}', 'ROConfigController@getsitebydistrict');

        // Route::get('/state/summary', 'ROConfigController@getstates');
        Route::get('/division/summary', 'ROConfigController@getdivisions');
        Route::get('/district/summary', 'ROConfigController@getalldistrict');
        Route::get('/get-district/{divisionid}', 'ROConfigController@getdistrict');

        // Product
        // There is only one fixed product in RSRTC project - 1-HSD
        // Route::get('/product/summary/{sid}', 'ROConfigController@getproduct');

        // Tank Config
        Route::get('/tank/summary/{sid}', 'ROConfigController@gettank');
        Route::get('/tank/summary/get/{id}', 'ROConfigController@getprimarytank');
        Route::post('/tank/summary/create', 'ROConfigController@createtank');
        Route::post('/tank/summary/update', 'ROConfigController@updatetank');
        Route::get('/tank/summary/delete/{id}', 'ROConfigController@deletetank');
        //Upload Tank Chart Data
        Route::post('/tank/chart/upload', 'ROConfigController@UploadTankChart');
        Route::post('/tank/chart/get', 'ROConfigController@exporttankchart');


        // Dispenser Config
        Route::get('/dutype/summary', 'ROConfigController@getdutype');
        Route::get('/pumptype/summary', 'ROConfigController@getpumptype');
        Route::get('/pumptype/getlike/{dutype}', 'ROConfigController@getpumpmakelikedu');

        Route::get('/dispenser/summary/{sid}', 'ROConfigController@getdispenser');
        Route::post('/dispenser/summary/createupdate', 'ROConfigController@createupdatedispenser');
        Route::post('/dispenser/summary/get', 'ROConfigController@getprimarydispenser');
        Route::post('/dispenser/summary/delete', 'ROConfigController@deletedispenser');

        //stamping
        Route::get('/stamping/summary', 'ROConfigController@getdivisions');      // created seperate route for page permission
        Route::get('/dispenser/stamping/{sid}', 'ROConfigController@getdustamping');
        Route::post('/stamping/update', 'ROConfigController@updatestamping');       // update interlock details in Dispenser_List

        // interlock
        Route::get('/interlock/summary', 'ROConfigController@getdivisions');        // created seperate route for page permission
        Route::get('/pump/summary/{siteid}', 'ROConfigController@getpumpbysite');   // get pump by site id
        Route::post('/interlock/update', 'ROConfigController@updateinterlock');       // update interlock details in Pump_List

        // Price Change karan
        //For price change fetch division as country
        Route::get('/fetch/division/pricechange/summary', 'ROConfigController@GetDivisionlist'); //as country list
        Route::get('/get-sitesbydivision/{divisionid}', 'ROConfigController@GetSitebyDivisionid'); //as country list
        Route::post('/price/product/summary', 'ROConfigController@getProductbysiteforprice');   // get Product by site id
        Route::post('/price/update', 'ROConfigController@updatePrice');
        Route::post('/price/save', 'ROConfigController@savePriceDetails');
        //This is for get price new detail after store new price details
        Route::get('/fetch/price-list', 'ROConfigController@GetPriceDetails');


        //price approval
        Route::get('/get-price-approval/list', 'ROConfigController@getApprovePriceList');
        Route::get('/price-approve/{rowId}', 'ROConfigController@ApprovePriceByRowId');

        //User role
        Route::get('/userrole/summary', 'UserController@getuserrole');
        Route::get('/userrole/summary/get/{id}', 'UserController@getprimaryuserrole');
        Route::post('/userrole/summary/update', 'UserController@updateuserrole');
        //Page List
        Route::get('/pagelist/summary/{roleid}', 'UserController@getpagelist');
        //User
        Route::get('/user/summary', 'UserController@getuser');
        Route::post('/user/summary/create', 'UserController@createuser');
        Route::get('/user/summary/get/{id}', 'UserController@getprimaryuser');
        Route::post('/user/summary/update', 'UserController@updateuser');
        Route::get('/get/user-detail/search/{value}', 'UserController@SearchUserData'); //Search User
        //Attendant
        Route::get('/Attendant/summary', 'AttendantController@getAttendant');
        Route::post('/Attendant/summary/create', 'AttendantController@createAttendant');
        Route::get('/Rodetails/summary', 'AttendantController@getrodetails');
        Route::get('/Attendant/summary/get/{id}', 'AttendantController@getprimaryAttendant');
        Route::post('/Attendant/summary/update', 'AttendantController@updateAttendant');
        Route::get('/Attendant/summary/delete/{RowId}', 'AttendantController@deleteAttendant');

        //Authorised
        Route::get('/Authorised/summary', 'AuthorisedController@getAuthorised');
        Route::get('/summary/delete/{RowId}', 'AuthorisedController@deleteAuthorised');
        Route::get('/get-customer', 'AuthorisedController@getcustomer');
        Route::post('/Authorised/summary/create', 'AuthorisedController@createAuthorised');
        Route::get('/Authorised/summary/get/{id}', 'AuthorisedController@getprimaryAuthorised');
        Route::post('/Authorised/summary/update', 'AuthorisedController@updateAuthorised');

        //using file upload save/update authorized person
        Route::post('/authorized/summaryfile/create/update', 'AuthorisedController@UploadAuthorisedPersonExcel');

        //Site Permission by user
        Route::get('/sitepermissiondata/summary/{userid}', 'UserController@getsitepermissiondata');
        Route::post('/siteaccess/summary/update', 'UserController@updatesiteaccess');
        //Page
        Route::get('/page/summary', 'UserController@getpages');
        Route::post('/page/summary/create', 'UserController@createpage');
        Route::get('/page/summary/get/{id}', 'UserController@getprimarypage');
        Route::post('/page/summary/update', 'UserController@updatepage');
        // Reports
        Route::get('/transactions/summary', 'ROConfigController@getdivisions');        // created seperate route for page permission
        Route::post('/get-transactions', 'TransactionController@gettransactions');
        //search transaction by order no
        Route::get('/get-transbyorderno/{orderno}', 'TransactionController@gettransactionsbyorderno');

        //Get irregular Trx
        Route::post('/get-irregular-transactions', 'TransactionController@getirregulartransactions');

        Route::get('/inventory/summary', 'ROConfigController@getdivisions');           // created seperate route for page permission
        Route::post('/get-inventory', 'InventoryController@getinventory');

        Route::post('/get-hourlyinventory', 'InventoryController@gethourlyinventory'); //get hourly Inventory data

        Route::get('/ttreceipt/summary', 'ROConfigController@getdivisions');           // created seperate route for page permission
        Route::post('/get-ttreceipt', 'TTReceiptController@getttreceipt');

        Route::get('/alarm/summary', 'ROConfigController@getdivisions');               // created seperate route for page permission
        Route::post('/get-alarm', 'AlarmEventController@getalarmlist');

        Route::get('/dailysales/summary', 'ROConfigController@getdivisions');          // created seperate route for page permission
        Route::post('/get-dailysales', 'ReportController@getdailysalesreport');

        Route::get('/salessummary/summary', 'ReportController@getsalessummaryreport');

        Route::get('/master/summary', 'ROConfigController@getdivisions');              // created seperate route for page permission
        Route::post('/get-masterreport', 'ReportController@getmasterreport');

        Route::get('/reconciliation/summary', 'ROConfigController@getdivisions');      // created seperate route for page permission
        Route::post('/get-reconciliation', 'ReportController@getreconciliation');

        //Month Reconciliation Report 06/02/2025
        Route::get('/fetch/division/monthreconciliation/summary', 'ROConfigController@GetDivisionlist'); //find divisions(country) for monthrecon..
        Route::post('/get-month/reconciliation', 'ReportController@getmonthreconciliation');

        Route::get('/stampingreport/summary', 'ROConfigController@getdivisions');      // created seperate route for page permission

        Route::get('/kmpl/summary', 'ROConfigController@getdivisions');               // created seperate route for page permission
        Route::post('/get-kmplreport', 'ReportController@getkmplreport');

        Route::get('/issue/summary', 'ROConfigController@getdivisions');               // created seperate route for page permission
        Route::post('/get-issuereport', 'ReportController@getissuereport');

        Route::get('/divreceipt/summary', 'ROConfigController@getdivisions');               // created seperate route for page permission
        Route::post('/get-divreceiptreport', 'ReportController@getdivreceiptreport');

        Route::get('/sitestatus/summary', 'ROConfigController@getsitestatus');
        Route::get('/status/summary/get/{sid}', 'ROConfigController@getstatusdata');    // Index Status Device And Tank
        Route::post('/upload/firmware', 'FirmwareUploadController@upload');

        //Tally sales Report

        Route::get('/fetch/division/tallydata/summary', 'ROConfigController@GetDivisionlist'); //find divisions(country) for tallydata
        Route::post('/get/tally-sales/report', 'ReportController@tallySalesReport'); //Tally sales report (it is fetch from tally table)
        Route::post('/get/tally-sales/from-trx/report', 'ReportController@GetTallyDataFromTrxTable'); //Tally sales report (03022025)(it is fetch from trx table)
        // Route::post('/get/tally-sales/from-trx/report', 'ReportController@GetTallyDataFromTrxTableTEST'); //Tally sales report (this is for testing)

        //Shift Data Report        
        Route::post('/get/shift-data', 'ReportController@GetShifts'); //Shift Data report(shift get)
        Route::post('/get/shift-data/report', 'ReportController@ShiftDataReport'); //Shift Data report
        Route::post('/get/daily/shift-data/report', 'ReportController@DailyShiftDataReport'); //Shift Data report

        //Goods Receipt Report
        Route::post('/get/goods-receipt/report', 'ReportController@GoodsReceiptDataReport'); //Goods Receipt report

        //OPERATIONS
        //Fetch Denote No For GoodReceipt
        Route::get('/fetch/goodsreceipt/denoteno/{denoteno}', 'InventoryController@SearchDenoteNo');
        //save goodsreceipt
        Route::post('/save/goodsreceipt', 'InventoryController@savegoodsreceipt');
        //get saved data for display
        Route::get('/get/goodsreceipt', 'InventoryController@getgoodsreceiptdata');

        //Shift change Module
        // ==================================================================================================================================
        //Get Shift Change  data
        Route::get('/get/site-shift/data/{siteid}', 'OperationController@GetSiteShiftData');
        //Fetch Site-shift Row by Id
        Route::post('/fetch/site-shift/row', 'OperationController@FetchSiteShiftByRowId');
        //save  Shift  Data using Redis
        Route::post('/save/shift-end-redis/data', 'OperationController@RedisShiftEndSave');
        //update Shift Existing Data (For Manual)
        Route::post('/save/site-shift/data', 'OperationController@ShiftDataSave');

        //Manual New Shift Data
        Route::post('/save-manual/new-shift/data', 'OperationController@NewShiftStartManualSave');
        //Fetch site country
        Route::get('/fetch/site-country/shift/finalcheckpoint/{siteid}', 'OperationController@FetchSiteCountry');

        //fetch shift list for final checkpoint 
        Route::post('/fetch/manual-site/shift/finalcheckpoint', 'OperationController@FetchManualShiftForFinalCheckpoint');
        //fetch shift json data by site and shift
        Route::post('/fetch/manual-site/shift/shift_json', 'OperationController@FetchShiftJsonManual');
        //Final Proceed to Shift end
        Route::post('/save/manual-site/proceedto-shiftend', 'OperationController@FinalCheckShiftEndClose');

        // =====================================================================================================================================
        //Get Shit Data according to site and date
        Route::post("/get-shift", "ROConfigController@GetShiftBySite");
        //Get Shifts for Reports only Closed shift(Status=1)
        Route::post("/reports/get-shifts", "ROConfigController@GetShiftBySiteForReport");

        //Attendent-Balancing module
        Route::post('/get/attendent/shift', 'OperationController@FetchAttendentShift');
        Route::post('/get/attendent/shift-trx', 'OperationController@FetchAttendentShiftTransactions');
        Route::post('/save/attendent/balance', 'OperationController@SaveAttendentShiftBalance');

        //Offloading Data Report (Decandation)
        Route::post('/get/Offloading/report', 'ReportController@OffloadingDataReport'); //Offloading Data report(Decandation)

        //Customer        
        // Route::get('/customer/country', 'CustomerController@GetCountryList');
        Route::get('/customer/division/summary', 'CustomerController@GetDivisionList'); // as country
        Route::get('/customerno/summary', 'CustomerController@GetCustomerno');
        Route::get('/get/customer-sitesbydivision/{divisionid}', 'CustomerController@GetSitesByDivisionid'); //Fetch sites by divisionid(country)
        Route::get('/customer/summary', 'CustomerController@GetCustomer');
        Route::post('/customer/summary/create', 'CustomerController@CreateCustomer');
        Route::post('/customer/summary/create/upload', 'CustomerController@CreateCustomerUpload'); //Using file upload create customer(04022025)
        Route::post('/auth/summary/create/upload', 'CustomerController@CreateAuthUpload'); //Using file upload create auth(04022025)
        Route::get('/customer/summary/get/{id}', 'CustomerController@Getprimarycustomer');
        Route::post('/customer/summary/update', 'CustomerController@UpdateCustomer');
        Route::post('/customer/summary/create/update/job', 'CustomerController@Updatecustomerwithexceljob'); //Using file upload update customer(22032025)
        Route::get('/customer/summary/update/data', 'CustomerController@getCustomerUpdateProgress'); //Using get the data from the Redis (04062025)

        // getCustomerUpdateProgress
        Route::post('/customer/Money/update', 'CustomerController@UpdatecustomerMoneywithexcel'); //Using file upload update customer(03042025)
        Route::get('/user/summary/delete/{RowId}', 'CustomerController@DeleteCustomer');
        Route::get('/get/customer-detail/search/{value}', 'CustomerController@SearchCustomerData'); //Search customer

        //get xlsx file of all customer
        Route::get('/export/AllCustomer', 'CustomerController@AllCustomerExport');
        // ChangePassword(for all user can change)
        Route::get('/customer/change/password', 'CustomerController@getuserlogin');
        Route::post('/customer/update/password', 'CustomerController@updatepass');

        //Order (Customer)
        Route::get('/order/customer/summary', 'OrderController@GetCustomerlist');
        Route::get('/order/vehicle/summary/{custid}', 'OrderController@GetVehicleWithCustId');
        Route::get('/order/vehicle/tagno/{custid}/{vehicleno}', 'OrderController@GetVehicleTagNo');
        Route::post('/order/create', 'OrderController@CreateOrder');
        Route::get('/order/summary', 'OrderController@GetOrderlist');
        Route::get('/customer/order/cancel/{id}', 'OrderController@CancelOrder');
        Route::get('/order/getproductby/siteid/{siteid}', 'OrderController@FindProductBySiteForOrder');
        //Fetch customer sites access list
        Route::get('/order/getcustomer/sites/{custid}', 'OrderController@GetCustomerSitelistForOrder');


        //Stock Transfer
        Route::get('/getPumpNo/bysiteid/{siteid}', 'OperationController@FindDUNoBySite');
        Route::post('/save/stocktransfer', 'OperationController@savestocktransfer');
        //fetch site from invoice_data table extra json field for stock in operation
        Route::get('/get-stockin-site', 'OperationController@FetchSiteStockIn');
        //Receipt No
        Route::post('/get/receiptno/list', 'OperationController@GetReceiptNoBySiteId');
        //fetch Attendant by siteid
        Route::get('/getAttendantList/bysiteid/{siteid}', 'OperationController@AttendantListBySite');

        //Customer Order  date - 23/09/2024 
        //fetch vehicle list by cust
        Route::get('/order/vehicle/list/{custid}', 'OrderController@GetVehicleByCustId');
        //fetch driver info by vehicle id(use in update order)
        Route::get('/order/vehicle/driver/{vehicleid}', 'OrderController@GetDriverByVehicleId');
        //For use in order create
        Route::post('/order/vehicle/driver', 'OrderController@GetDriverByVehicle');

        //fetch order limit 
        Route::post('/order/getorderlimit', 'OrderController@GetOrderLimitByCusid');

        //create order
        Route::post('/create/order', 'OrderController@CreateCustomerOrder');
        //create order - fetch cust price and order amt
        Route::post('/order/fetch/custpriceamt', 'OrderController@GetCustPriceAmt');
        //canceled order
        Route::post('/order/canceled/summary', 'OrderController@GetCanceledOrderlist');
        //completed order
        Route::post('/order/completed/summary', 'OrderController@GetCompletedOrderlist');

        //processing order
        Route::post('/order/processing/summary', 'OrderController@GetProcessingOrderlist');
        //edit in processing order
        Route::get('/fetch/order/processing/update/{orderid}', 'OrderController@GetUpdateOrderData');
        //save updated data in edit of processing order
        Route::post('/order/processing/update', 'OrderController@UpdateOrderData');

        //MOP change        
        Route::get('/fetch/division/mopchange/summary', 'OperationController@GetDivisionlistForMOPchange'); //find divisions(country) for mopchange..
        Route::post('/get/mop-data', 'OperationController@FetchMopTrxData');
        Route::post('/update/trx-mop', 'OperationController@UpdateMOPofTrx');
        //Manual sale shift data
        // required list fetch(product,attendant)
        Route::post('/get/manual-sale/required-list', 'OperationController@GetManualSiteRequiredList');
        Route::post('/fetch/manual-site/shift', 'OperationController@FetchManualSiteShift');
        Route::post('/get/manual-sale/shift-details', 'OperationController@GetManualSiteShiftData');
        //Find Shift Dates for manual sale
        Route::get('/get/manual-sale/shiftdates-list/{Rocode}', 'OperationController@GetManualShiftDateList');
        //verifty Order
        Route::post('/get/manual-trx/verify-orderno', 'OperationController@GetVerifyOrderNo');
        //save-manualtrx
        Route::post('/save/manual-trx', 'OperationController@SaveManualTrx');
        //Fetch trx difference for cash vol
        Route::post('/get/manual-sale/trx-difference', 'OperationController@GetTrxDifferenceForCashMOP');
        //Get Trx list of Manual sites
        Route::post('/get/manual-sale/trx-list', 'OperationController@GetTrxlistForManualSale');
        //operation - vehicle
        //ddl customer
        Route::get('/vehicle/customer', 'OrderController@GetCustomerlistForVehicle');
        //store vehicle detail  
        Route::post('/vehicle/summary/create', 'OrderController@AddVehicle');
        //store vehicle detail by excel GK
        Route::post('/vehicle/summary/create/excel', 'OrderController@AddVehicleExcel');
        //get vehicle data 
        Route::get('/vehicle/summary', 'OrderController@GetVehicleSummary');
        //Vehicle Data Search
        Route::get('/get/vehicle-detail/search/{value}', 'OrderController@SearchVehicleData');

        Route::get('/vehicle/summary/getbyid/{id}', 'OrderController@GetVehicleForUpdate');
        Route::post('/vehicle/summary/update', 'OrderController@UpdateVehicleData');
        Route::get('/vehicle/summary/delete/{vehiclerowid}', 'OrderController@DeleteVehicle');

        //get customer for ledger report
        Route::get('/customer/summary/report', 'CustomerController@Customerlist');
        Route::post('/customer/reportdata', 'ReportController@getcustomerledgerreport');

        // Invoice Bill View

        Route::get('/order/invoice', 'OrderController@GetInvoice');

        //operation offloading - manual
        // tank ddl
        Route::post('/get/manualdecantation/tankdata', 'TTReceiptController@GetTankDataBySiteId');
        //dnote no ddl
        Route::post('/get/manualdecantation/dnotelist', 'TTReceiptController@GetDnootenoBySiteId');
        //fetch data by dnote no
        Route::post('/get/manualdecantation/dnotedata', 'TTReceiptController@GetDnooteDataByDnoteno');
        //save manual decantation
        Route::post('/save/manualdecantation', 'TTReceiptController@SaveManualDecantation');
        //get prevl manual decantation list
        Route::post('/get/manualdecantation', 'TTReceiptController@GetPrevManualDecantation');
        //save compartment detail
        Route::post('/save/manualdecan/compartment', 'TTReceiptController@SaveComapartData');
        //audit trails report
        Route::post('/audittrails/reportdata', 'ReportController@GetAuditTrailsData');

        //discount sale trx 
        // required list fetch(discountproduct,attendant)
        Route::get('/get/discount-sale/required-list', 'OperationController@GetRequiredListForDiscountSale');
        Route::get('/get-customerlist', 'OperationController@getcustomerlist');
        Route::get('/get/vehiclebycustomer/{custid}', 'OperationController@getvehiclelistbycustomer');
        //Save Discount Manual TRX
        Route::post('/save/discount-manual-trx', 'OperationController@SaveDiscountManualTrx');

        //Product Summary Report
        Route::get('/productsummary/summary', 'ReportController@getproductsummaryreport');

        //GK Dashboard
        Route::post('/productsummary/summarydata', 'ReportController@getdashproductsummary');

        //site wise productlist
        Route::get('/get-productforddl/{sid}', 'ROConfigController@getproductlistbysid');
        //Cusotmer enable disable by admin
        Route::get('/Customer-enable-disable', 'CustomerController@Customerenabledisable');

        //Shift End Report
        Route::post('/report/shiftend', 'ReportController@getshiftendreport');

        //Manual Decantation - get tank volume by height
        Route::post('/get/tankvolbyheight', 'TTReceiptController@GetTankVolByHeight');
        Route::post('/get/manualdecantation/diplist', 'TTReceiptController@GetTankDipList');

        //Report - Customer Balance Report
        Route::post('/customer/balancereport', 'ReportController@getcustomerbalancereport');

        //Aprrove ShiftData       

        Route::post('/get-shiftdata/verification', 'ROConfigController@GetEndShiftsForVerification'); //Shifts data lsit
        Route::post('/update-shiftdata/verification/reopen', 'ApproveController@UpdateShiftStatus'); //update shift status(Reopen)

        // Route::post('/get/shifts-approve', 'ROConfigController@GetEndShiftsForApprove'); //Shifts For report approve
        Route::post('/get/daily/shift-data/approve', 'ReportController@DailyShiftDataReport'); //Shift Data report for approve
        Route::post('/update/daily/shift-data/approve', 'ApproveController@VerifyDailyShiftDataReport'); //Shift Data report for approve

        //Daily Sales Summary Report
        Route::post('/report/dailysales/summary', 'ReportController@GetDailySalesSummary');

        //MTD Summary Report
        Route::post('/report/mtdsummary/summary', 'ReportController@GetMTDSummaryReport');

        //Get All Product List
        Route::get('/allproductlist', 'ROConfigController@GetAllProductlist');

        //Search Order - processing,completed,canceled
        Route::post('/get-orderbyorderno', 'OrderController@SearchOrderByOrderno');

        //Order File Upload
        Route::post('/create/multi-order/fileupload', 'OrderController@CreateOrderByFileUpload');

        //get attendant by site id for dropdown
        Route::post('/get-attendantforddl', 'ROConfigController@getattendantlistbysiteid');

        //Report - attendant wise report
        Route::post('/get-attendantwisereport', 'ReportController@AttendantWiseReport');

        //Report - Payment Status Report
        Route::post('/payment-status-report', 'ReportController@GetPaymentStatusReport');

        //Approve - FinanceApprove 
        Route::post('/get-financedata', 'ApproveController@GetFinanceData');

        Route::post('/approve-financedata', 'ApproveController@ApproveFinancedata');

        //Export Processing Order list
        Route::post('/export/ProcessingOrder', 'OrderController@ExcelProcessingOrder');
        //Export Completed Order List
        Route::post('/export/CompletedOrder', 'OrderController@ExcelCompletedOrder');
        //Export Canceled Order List
        Route::post('/export/CanceledOrder', 'OrderController@ExcelCanceledOrder');

        //New Registration fetch for Approve
        Route::get('/new/registration/summary', 'ApproveController@Newregistration');

        //New Registration for Approve
        Route::get('/new/registration/approve/{id}', 'ApproveController@Approveregistration');

        //New Registration for Reject
        Route::get('/new/registration/reject/{id}', 'ApproveController@Rejectregistration');

        //Upload Registration Form Document
        Route::post('/registration/upload/document', 'CustomerController@uploadDocuments');

        //Get Ro(Plant) details for Smart-invoice
        Route::post('/get/smart-invoice/plant/required-list', 'SmartInvoiceController@FetchRoDetails');
        //Save Smart invoice deatils
        Route::post('/save/smart-invoice/details', 'SmartInvoiceController@SaveSmartinvoiceData');
        //get currency list
        Route::get('/get-currency', 'CustomerController@getcurrencylist');
    });
    Route::namespace('Web\Payment')->group(function () {
        //get Customer
        Route::get('/payment/customer/summary', 'CustomerPaymentController@GetCustomerlist');
        //Payment
        Route::post('/payment/create', 'CustomerPaymentController@CreatePayment');
        //Customer Payment list
        Route::get('/customer/payment/summary', 'CustomerPaymentController@GetPaymentlist');
        Route::post('/customer/payment/updatepaystatus/{id}', 'CustomerPaymentController@UpdatePayStatus');
        Route::get('/payment/summary', 'CustomerPaymentController@Paymentlist');
        Route::get('/customer/payment/delete/{id}', 'CustomerPaymentController@destroypaymentapprove');
    });
    Route::namespace('Web\Maintenance')->group(function () {
        //Update Tallydata By (Admin/SuperUser)
        Route::post('/update/tallysummary', 'MaintenanceController@updatetallydata');
        //Save Loaded Port By (Admin/SuperUser)
        Route::post('/save/loadedport', 'MaintenanceController@saveloadedport');

        //get loaded port list for good receipt ddl
        Route::get('/loadedportlist', 'MaintenanceController@GetLoadedPortList');

        //update pump test
        Route::post('/update/pumptest', 'MaintenanceController@UpdatePumptest');

        //get prev pump test
        Route::get('/get-ispumptest/{rocode}', 'MaintenanceController@GetPumptestBySiteid');

        //Modification-trx
        Route::get('/get-sitesforddl-modification-trx', 'ModificationController@GetSitelist');
        Route::post('/fetch-trx-modification', 'ModificationController@FetchTrxForUpdate');
        Route::post('/fetch-trx-bytransid', 'ModificationController@FetchTrxByTranid');
        Route::post('/update/transaction', 'ModificationController@UpdateTransaction');
        //shift
        Route::get('/get/modification/shiftdata/{siteid}', 'ModificationController@FetchShiftData');
        Route::post('/fetch-shift-byshiftrowid', 'ModificationController@FetchShiftDataByRowId');
        Route::post('/modify/shift', 'ModificationController@ModifyShiftData');
        //Modification- PumpTest
        Route::post('/fetch-pump-modification', 'ModificationController@FetchPumpTestData');
        Route::post('/modify/pump', 'ModificationController@UpdatePumpTest');
        //Modification - Tank Reading
        Route::post('/modify/tank', 'ModificationController@UpdateTankData');

        //Modification - Offloading
        Route::post('/fetch-offloading-data', 'ModificationController@FetchOffloadingData');
        Route::post('/modify/offloading', 'ModificationController@UpdateOffloading');

        //Site PettyCash update
        Route::post('/update/plant/petty-cash', 'MaintenanceController@UpdateSitePettyCash');

        //Modification - Tally Data
        Route::post('/fetch-tally-data', 'ModificationController@FetchTallyData');
        Route::post('/update-tally-data', 'ModificationController@UpdateTallyDataByModification');

        //update currency exchange rate
        Route::post('/update/currency/exchangerate', 'MaintenanceController@UpdateExchangeRate');

        //Modification - Automation
        Route::post('/autosite/fetch-pump-modification', 'ModificationController@GetPumpTankDataOfAutoSite');

        //Modification - Auto Tank Modification
        Route::post('/modify/auto/tank', 'ModificationController@UpdateAutoTankData');

        //Modification - Auto Pump Modification
        Route::post('/auto/modify/pump', 'ModificationController@UpdateAutoPumpTest');
    });
});
Route::group(['middleware' => ['web'], 'prefix' => 'relcon'], function () {
    Route::get('/{any}', 'HomeController@index')->where('any', '.*');
});

// check redis keys and values
Route::get('/test-redis', function () {
    try {
        $redis = Redis::connection();
        $redis->set('test_key', 'Redis is connected!');
        //$redis->del('test_key');
        return $redis->keys('*');
    } catch (\Exception $e) {
        return 'Redis connection failed: ' . $e->getMessage();
    }
});

//Download laravel log file
Route::get('/log/laravel', function () {
    $filePath = storage_path('logs/laravel.log'); // Adjust the path as needed

    if (file_exists($filePath)) {
        Artisan::call('cache:clear');
        return Response::download($filePath, 'laravel.log');
    }

    return response()->json(['error' => 'File not found'], 404);
});
// this is for testing purpose
Route::namespace('Web\Maintenance')->group(function () {
    Route::get('/send-testmail', 'MaintenanceController@TestMailFunction');
    Route::get('/send-CommonMailforallcustomer', 'MaintenanceController@CommonMailforallcustomer');
    // Route::get('/order', 'MaintenanceController@TestOrderFunction'); //For mail test
});
