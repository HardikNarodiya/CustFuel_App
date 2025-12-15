<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();
// });
Route::group(['middleware' => ['cors', 'log.route']], function () {         //, 'api.auth'
    Route::namespace('API\RO_Config')->group(function () {
        // Route::get('/products', 'ProductAPIController@get');
        // Route::get('/product/{id}', 'ProductAPIController@getprimary');
        // Route::post('/product/store', 'ProductAPIController@createproduct');
        // Route::put('/product/update/{id}', 'ProductAPIController@update');
        // Route::delete('/product/delete/{id}', 'ProductAPIController@delete');
        Route::group(['prefix' => 'ro-config'], function () {
            //test
            Route::get('/products', 'ROConfigController@get');
            //get firmware version detail and download files
            Route::get('/get-firmware-details', 'ROConfigController@getfirmwaredata');
            Route::get('/download-firmware/{type}', 'ROConfigController@downloadfirmware');

            // RO General Config -
            Route::post('/store-ro/{rocode}', 'ROConfigController@storerodetails');
            // Route::get('/get-ro-detail', 'ROConfigController@getallro');
            Route::get('/get-ro-detail/{rocode?}', 'ROConfigController@getrodetail');

            //Sync
            Route::get('/get-time', 'ROConfigController@gettime');
            Route::get('/get-sync-record/{rocode}', 'ROConfigController@getsyncrecord');
            Route::post('/ack-sync-record/{rocode}', 'ROConfigController@syncrecordack');

            // RO Product Config -
            // Route::get('/get-product-detail/{rocode}', 'ProductConfigController@getallproducts');
            Route::get('/get-product/{rocode}/{productno?}', 'ProductConfigController@getproduct');
            Route::post('/store-product/{rocode}', 'ProductConfigController@storeproduct');

            // RO Tank Config -
            Route::post('/store-tank/{rocode}', 'TankConfigController@storetank');
            Route::get('/get-tank-detail/{rocode}', 'TankConfigController@gettankdetail');

            // RO Dispenser Config -
            Route::post('/store-du/{rocode}', 'DispenserConfigController@storedu');
            Route::get('/get-du-detail/{rocode}', 'DispenserConfigController@getdudetail');

            // RO Attendant Config -
            Route::post('/store-attendant/{rocode}', 'AttendantConfigController@storeattendant');
            Route::get('/get-attendant-detail/{rocode}', 'AttendantConfigController@getattendant');

            // RO Vehicle Master -
            Route::post('/store-vehicle/{rocode}', 'VehicleMasterController@storevehicle');
            Route::get('/get-vehicle-detail/{rocode?}', 'VehicleMasterController@getvehicles')->name('get-vehicle-detail');
            // Route::get('/get-vehicle-detail/{rocode?}', 'VehicleMasterController@getvehicles', function ($rocode = null) {
            //     return $rocode;
            // });

            // RO Driver Master -
            Route::post('/store-driver/{rocode}', 'DriverMasterController@storedriver');
            Route::get('/get-driver-detail/{rocode?}', 'DriverMasterController@getdriver')->name('get-driver-detail');      //

            // RO Depot Master -
            Route::post('/store-depo/{rocode}', 'DepoMasterController@storedepo');
            Route::get('/get-depo-detail/{rocode?}', 'DepoMasterController@getdepo');

            // RO Route Master -
            Route::post('/store-route/{rocode}', 'RouteMasterController@storeroute');
            Route::get('/get-route-detail/{rocode?}', 'RouteMasterController@getroute');

            // RO Price Master -
            Route::post('/store-price/{rocode}', 'PriceMasterController@storeprice');
            Route::get('/get-price-detail/{rocode}', 'PriceMasterController@getprice');

            //  RO Price Master - Chnage Price..... (Working)(TESTED)(04022025)(Gaurav)
            Route::get('/fetch-price/{rocode}', 'PriceMasterController@fetchprice');
            Route::post('/price-ack/{rocode}', 'PriceMasterController@updateprice');


            // RO Interlock Config -
            Route::post('/store-interlock/{rocode}', 'InterlockConfigController@storeinterlock');
            Route::get('/get-interlock-detail/{rocode}', 'InterlockConfigController@getinterlock');

            // Delete Vehicle, Driver, Route -
            Route::post('/delete-master/{rocode}', 'ROConfigController@deletemaster');

            //Attandent Create -
            // Route::post('/attendant/create', 'AttendantConfigController@createAttendant');
            //oreder api
            Route::get('get-order/{rocode}', 'OrderController@getorder')->name('get-order');
            Route::post('order-ack/{rocode}', 'OrderController@orderack')->name('upload-order');
            Route::post('fuelling-over/{rocode}', 'OrderController@fuellingover');
        });
    });

    Route::namespace('API\RO_Data')->group(function () {
        Route::group(['prefix' => 'ro-transaction'], function () {
            // RO Transaction -
            Route::post('/store-transaction/{rocode}', 'ROTransactionsController@storetransactions');
            Route::get('/get-transactions/{rocode}', 'ROTransactionsController@gettransactions');

            // RO Inventory -
            Route::post('/store-stock-inventory/{rocode}', 'StockInventoryController@storestockinventory');
            Route::get('/get-stock-inventory/{rocode}', 'StockInventoryController@getinventory');

            // RO Delivery -
            Route::post('/store-delivery-data/{rocode}', 'TTReceiptController@storedelivery');
            Route::get('/get-delivery-data/{rocode}', 'TTReceiptController@getdeliverydata');

            // RO Alarm -
            Route::post('/store-alarm/{rocode}', 'AlarmEventController@storealarm');
            Route::get('/get-alarm/{rocode}', 'AlarmEventController@getalarms');

            // RO Event -
            Route::post('/store-event/{rocode}', 'AlarmEventController@storeevent');
            Route::get('/get-event/{rocode}', 'AlarmEventController@getevents');

            // RO Audit Trails -
            Route::post('/store-audittrail/{rocode}', 'AlarmEventController@storeaudittrail');
            Route::get('/get-audittrail/{rocode}', 'AlarmEventController@getaudittrails');

            // RO Device Status -
            Route::post('/store-devicestatus/{rocode}', 'DeviceStatusController@storedevicestatus');
            Route::get('/get-devicestatus/{rocode}', 'DeviceStatusController@getdevicestatus');

            // RO Dayend Data -
            Route::post('/store-dayend/{rocode}', 'DayShiftController@storedaydata');
            // RO Shiftend Data -
            Route::post('/store-shiftend/{rocode}', 'DayShiftController@storeshiftdata');


            //get invoice data 
            Route::get('/get/invoice-data/{rocode}', 'TTReceiptController@getinvoicedata');
            //update fccack to 1
            Route::post('/update/invoice-ack', 'TTReceiptController@updateinvoicedata');

            //test api from fcc side
            Route::post('/save/dsmsales/{rocode}', 'TTReceiptController@savedsmsalesdata');

            //start decantation
            Route::get('/get/decantation', 'TTReceiptController@StartDecantationdata');
            // END  decantation
            Route::get('/end/decantation', 'TTReceiptController@EndDecantationdata');
            // redis Data Live Show
            Route::get('/redis/decantation', 'TTReceiptController@RediscurrentData');

            Route::get('/InvoiceList', 'TTReceiptController@GetInvoiceList');

            //Invoice update With DeliveryData_Manual
            Route::post('/updateInvoice', 'TTReceiptController@UpdateInvoice');

            //Invoice Approve Data
            Route::post('/get-pendingoffloadings', 'TTReceiptController@GetPendingOffloadings');

            //Approve Offloading
            Route::post('/approve-pendingoffloadings', 'TTReceiptController@ApproveOffloading');

            //Delete Offloading
            Route::post('/delete-pendingoffloadings', 'TTReceiptController@DeleteOffloading');
            //Prev Dnote Qty
            Route::post('/PrevDnoteQty', 'TTReceiptController@PrevDnoteQtyByInvoiceNo');
        });
    });

    Route::namespace('API\ORDER')->group(function () {
        Route::group(['prefix' => 'ro-order'], function () {
            // Get Order
            Route::get('get-order', 'OrderMasterController@getorder')->name('get-order');
            Route::post('fuelling-over/{rocode}', 'OrderMasterController@fuellingover');
            //Not working
            // Route::post('order-ack/{rocode}', 'OrderMasterController@orderack')->name('upload-order');

            //FOR RELCON ONLY - GET ORDER STATUS ONLY
            // Route::get('get-order-status/{orderno}', 'OrderMasterController@getorderstatusdata');


        });
    });
});

//for order related order only - karan (26042025)
Route::group(['middleware' => ['cors', 'log.route', 'karan.auth']], function () {

    Route::namespace('API\ORDER')->group(function () {
        Route::group(['prefix' => 'karan-order'], function () {
            //create order using api(24042025)
            Route::post('create-order', 'OrderMasterController@createorderbyapi');

            // Route::post('create-order', 'testcontrollerorder@create');
            // Route::post('create-order', 'testcontrollerorder@createorderbyapi');            

            //cancel order 
            Route::post('cancel-order', 'OrderMasterController@cancelorderbyapi');

            //get order status
            Route::get('get-order-status', 'OrderMasterController@getorderstatusdata');

            //get credit limit
            Route::get('get-credit-limit', 'OrderMasterController@getcreditlimit');
        });
    });
});

//For MDU(Bowser) Special-WEB
Route::group(['middleware' => ['cors', 'log.route', 'JWT.API.Auth']], function () {
    Route::namespace('API\MDU_Web')->group(function () {
        Route::group(['prefix' => 'mdu-web'], function () {

            // MDU(Bowser) 
            Route::get('/mdu/summary', 'MDUController@GetMDUIndex');
            Route::get('/mdu/country/summary', 'MDUController@FetchCountryList');
            Route::post('/mdu/summary/create', 'MDUController@CreateMDUData');
            //Fetch record for update
            Route::get('/mdu/summary/getbyid/{rowid}', 'MDUController@FetchMDUById');
            Route::post('/mdu/summary/update', 'MDUController@UpdateMDUData');
            //Delete MDU(Bowser)
            Route::get('/mdu/summary/delete/{rowid}', 'MDUController@DeleteMDU');

            //MDU(Bowser) Customer
            Route::get('/mdu-customer/summary', 'MDUCustomerController@GetMDUCustomerIndex');
            Route::get('/mdu-customerno/summary', 'MDUCustomerController@GetCustomerno');
            Route::post('/mdu-customer/summary/create', 'MDUCustomerController@CreateMDUCustomer');
            //Fetch record for update
            Route::get('/mdu-customer/summary/getbyid/{rowid}', 'MDUCustomerController@FetchMDUCustomerById');
            Route::post('/mdu-customer/summary/update', 'MDUCustomerController@UpdateMDUCustomer');
            //Delete customer
            Route::get('/mdu-customer/summary/delete/{rowid}', 'MDUCustomerController@DeleteMDUCustomer');
            //MDU(Bowser) Customer Enable/Disable
            Route::get('/mdu-customer/mducustomer-enable-disable', 'MDUCustomerController@MDUCustomerenabledisable');

            // MDU(Bowser) Customer-Vehicle                
            Route::get('/mdu-customer/vehicle/summary', 'MDUCustVehicleController@MDUCustomerVehicleIndex');
            Route::get('/mdu-customer/vehicle/customer', 'MDUCustVehicleController@FindMDUCustomer');
            Route::post('/mdu-customer/vehicle/summary/create', 'MDUCustVehicleController@CreateMDUCustVehicle');
            //Fetch row for update
            Route::get('/mdu-customer/vehicle/summary/getbyid/{Rowid}', 'MDUCustVehicleController@FetchMDUCustomerVehicleById');
            Route::post('/mdu-customer/vehicle/summary/update', 'MDUCustVehicleController@UpdateMDUCustVehicle');
            Route::get('/mdu-customer/vehicle/summary/delete/{Rowid}', 'MDUCustVehicleController@DeleteMDUCustVehicle');

            //MDU(Bowser) Order
            Route::get('/mdu-order/get-mdu/summary', 'MDUOrderController@FetchMDUList');
            Route::get('/mdu-order/get-pending-orders', 'MDUOrderController@FetchMDUOrderData');
            Route::get('/mdu-order/get-customers/summary', 'MDUOrderController@FetchMDUCustomerlist');
            Route::get('/mdu-order/get-vehicle/{custid}', 'MDUOrderController@FetchMDUCustVehiclelist');
            Route::get('/mdu-order/driver-info/{custid}', 'MDUOrderController@FetchMDUCustDriverlist');
            //Crreate MDU(Bowser) Order
            Route::post('/mdu-order/create/order', 'MDUOrderController@CreateMDUOrder');
            //Update MDU(Bowser) Order
            Route::post('/mdu-order/update/order', 'MDUOrderController@UpdateMDUOrder');
            //Delete MDU(Bowser) Order
            Route::get('/mdu-order/order/delete/{Rowid}', 'MDUOrderController@DeleteMDUOrder');
            //update(map) MDU to Order            
            Route::post('/mdu-order/update/map-mdu', 'MDUOrderController@UpdateMapMDUToOrder');
        });
    });
});


//For MDU-Mobile App (Customer)
Route::group(['middleware' => ['cors', 'log.route', 'api.auth']], function () {
    Route::namespace('API\MDU_App')->group(function () {
        Route::group(['prefix' => 'mdu-customer-app'], function () {

            //Customer App
            Route::post('/email-verify', 'CustomerAPIController@CustomerEmailVerify');
            Route::post('/otp-verify', 'CustomerAPIController@CustomerOTPVerify');
            Route::post('/customer-register', 'CustomerAPIController@CustomerRegistraion');

            //Customer Profile
            Route::post('/get-customer-profile', 'CustomerAPIController@FetchCustomerProfile');

            //fetch-wallet-amount
            Route::post('/fetch-wallet', 'CustomerAPIController@FetchWalletAmount');

            //MDU(Bowser) Customer App Order
            Route::post('/create-order', 'OrderMasterAPPController@CreateCustomerOrder');
            //Fetch Last Pending Order
            Route::post('/fetch-pending-order', 'OrderMasterAPPController@FetchLastPendingOrder');

            //Fetch All Orders Of Customer
            Route::post('/fetch-orders', 'OrderMasterAPPController@FetchCustomerAllOrders');

            //Fetch Driver(MDU) Live Lat-Long
            Route::post('/fetch-mdu-latlong', 'CustomerAPIController@FetchMDULiveLatLong');
        });
    });
});

//For MDU-Mobile App (Driver)
Route::group(['middleware' => ['cors', 'log.route', 'api.auth']], function () {
    Route::namespace('API\MDU_App')->group(function () {
        Route::group(['prefix' => 'mdu-driver-app'], function () {

            //Driver App
            Route::post('/driver/email-verify', 'DriverAPIController@DriverEmailVerify');
            Route::post('/driver/otp-verify', 'DriverAPIController@DriverOTPVerify');
            //Fetch Last Pending Order
            Route::post('/fetch-pending-order', 'DriverAPIController@FetchLastPendingOrder');
            Route::post('/driver/live-location', 'DriverAPIController@SaveDriverLatLong'); //store live lat-long in redis
        });
    });
});


//For ZRA Smart-Invoice
Route::group(['middleware' => ['cors', 'log.route', 'api.auth']], function () {
    Route::namespace('API\SmartInvoice')->group(function () {
        Route::group(['prefix' => 'smart-invoice'], function () {

            // Route::post('get-smartinvoice', 'SmartInvoiceAPIController@GetSmartInvoice');
        });
    });
});

Route::group(['middleware' => ['cors', 'log.route', 'api.auth']], function () {
    Route::namespace('API\EMAIL')->group(function () {
        Route::group(['prefix' => 'send-email'], function () {
            Route::post('/getemaildata', 'EmailController@GetEmailData');
        });
    });
});
