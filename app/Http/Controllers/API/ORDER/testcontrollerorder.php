<?php

namespace App\Http\Controllers\API\ORDER;

use App\Helper\DateTimeHelper;
use App\Helper\OrderNumberHelper;
use App\Http\Controllers\Controller;
use App\Jobs\SendOrderConfirmationMail;
use App\Jobs\SendWhatsAppMessageJob;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\Customer_Ledger\Methods\CustomerLedgerInterface;
use App\ORM_Model\CustomerDetails\Methods\CustomerDetailsInterface;
use App\ORM_Model\OrderMaster\Methods\OrderMasterInterface;
use App\ORM_Model\OrderMaster\Order_Master;
use App\ORM_Model\ProductList\Methods\ProductListInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\Users\Methods\UsersInterface;
use App\ORM_Model\VehicleDetails\Methods\VehicleDetailsInterface;
use App\ORM_Model\VehicleMaster\Methods\VehicleMasterInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class testcontrollerorder extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $ordermasterRepo;
    private $siteListRepo;
    private $customerRepo;
    private $vehiclemasterRepo;
    private $customerledgerRepo;
    private $auditTrailsRepo;
    private $usersRepo;
    private $productListRepo;
    private $vehicleDetailsRepo;
    public function __construct(
        SiteListInterface $siteListInterface,
        OrderMasterInterface $orderMasterInterface,
        CustomerDetailsInterface $customerDetailsInterface,
        VehicleMasterInterface $vehicleMasterInterface,
        CustomerLedgerInterface $customerLedgerInterface,
        AuditTrailsInterface $auditTrailsInterface,
        UsersInterface $usersInterface,
        ProductListInterface $productListInterface,
        VehicleDetailsInterface $vehicleDetailsInterface
    ) {
        $this->siteListRepo = $siteListInterface;
        $this->ordermasterRepo = $orderMasterInterface;
        $this->customerRepo = $customerDetailsInterface;
        $this->vehiclemasterRepo = $vehicleMasterInterface;
        $this->customerledgerRepo = $customerLedgerInterface;
        $this->auditTrailsRepo = $auditTrailsInterface;
        $this->usersRepo = $usersInterface;
        $this->productListRepo = $productListInterface;
        $this->vehicleDetailsRepo = $vehicleDetailsInterface;
    }

    //Get Order

    //     http://karan_hos.localhost/relcon-tech/ro-order/get-order?rocode=KZ01&orderno=1111-0003

    // response start---------
    // [
    //     {
    //         "order_no": "1111-0003",
    //         "customer_no": "1111",
    //         "plant_code": "KZ01",
    //         "vehicle_no": "ABCC1113ML",
    //         "customer_name": "Demo Customer",
    //         "product": "Petrol",
    //         "qty": "5.00",
    //         "unit_price": "1.80",
    //         "net_amt": "18.00",
    //         "otp": 193297,
    //         "order_date": "2024-11-28 16:55:17",
    //         "driver_name": "Aman S"
    //     }
    // ]
    // response end---------
    public function create(Request $request)
    {
        try {
            //code...

            // $params = $request->except('_method', '_token');

            // $cusno = $params['customerno'];
            // $isfound = true;
            // $customer = ['Customer_No' => $cusno];
            // $FindCustomerNo = $this->customerRepo->FindFirstByArgument($customer, $isfound);
            // $customerId = $FindCustomerNo['id'];

            // $order = DB::transaction(function () use ($customerId, $cusno) {
            //     // Lock all previous orders of this customer
            //     // $lastSequence = Order_Master::where('Custid', $customerId)
            //     //     ->lockForUpdate()
            //     //     ->max('Order_No');

            //     $lastOrder = Order_Master::where('Custid', 20)
            //         ->orderByDesc('id') // Ensures you get the most recently inserted row
            //         ->lockForUpdate()   // Locks the selected row for update in a transaction
            //         ->first(['Order_No']); // Only select the Order_No column

            //     $lastOrderNo = $lastOrder['Order_No'];
            //     $Order_No = $lastOrderNo;
            //     $temp = explode("-", $Order_No);
            //     $lastdigits = (int)$temp[1] + 1;

            //     // $nextSequence = $lastSequence ? $lastdigits + 1 : 1;

            //     $orderId = $cusno . '-' . str_pad($lastdigits, 4, '0', STR_PAD_LEFT);


            //     return   Order_Master::create([
            //         'Custid'      => $customerId,
            //         // 'sequence_no' => $nextSequence,
            //         'Order_No'    => $orderId,
            //         'Sid'    => '42',
            //         'Product_No' => '1',
            //         'Create_Date' => date('Y-m-d H:i:s'),
            //         // 'Amount'=>'500',
            //         // 'Product_No'=>'1',
            //         // 'Product_No'=>'1',


            //     ]);
            // });
            // return response()->json($order);


            // ok working Gaurav 24-06-2025

            // $params = $request->except('_method', '_token');

            // $cusno = $params['customerno'];
            // $isfound = true;
            // $customer = ['Customer_No' => $cusno];
            // $FindCustomerNo = $this->customerRepo->FindFirstByArgument($customer, $isfound);
            // $customerId = $FindCustomerNo['id'];
            // $order =  DB::transaction(function () use ($customerId, $cusno) {
            //     // Lock the customer's sequence row
            //     $sequenceRow = DB::table('customer_order_sequences')
            //         ->where('customer_id', $customerId)
            //         ->lockForUpdate()
            //         ->first();

            //     if (!$sequenceRow) {
            //         // Initialize sequence if not exists
            //         DB::table('customer_order_sequences')->insert([
            //             'customer_id' => $customerId,
            //             'sequence_no' => 1,
            //         ]);
            //         $nextSequence = 1;
            //     } else {
            //         $nextSequence = $sequenceRow->sequence_no + 1;
            //         DB::table('customer_order_sequences')
            //             ->where('customer_id', $customerId)
            //             ->update(['sequence_no' => $nextSequence]);
            //     }

            //     $orderId = $cusno . '-' . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);

            //           return Order_Master::create([
            //         'Custid'      => $customerId,
            //         'Order_No'    => $orderId,
            //         'Sid'         => '42',
            //         'Product_No'  => '1',
            //         'Create_Date' => date('Y-m-d H:i:s'),
            //     ]);
            // });

            // return response()->json($order);

            // END working Gaurav 24-06-2025

            $params = $request->except('_method', '_token');
            $cusno = $params['customerno'];

            $isfound = true;
            // $customer = ['Customer_No' => $cusno];
            $customer = ['Customer_No' => $cusno];
            $FindCustomerNo = $this->customerRepo->FindFirstByArgument($customer, $isfound);
            $customerId = $FindCustomerNo['id'];

            $order = DB::transaction(function () use ($customerId, $cusno) {

                // Loop to retry if the sequence is newly inserted but not yet available
                for ($i = 0; $i < 3; $i++) {
                    $sequenceRow = DB::table('customer_order_sequences')
                        ->where('customer_id', $customerId)
                        ->lockForUpdate()
                        ->first();

                    if (!$sequenceRow) {
                        $latestSequence = DB::table('Order_Master')
                            ->selectRaw('SPLIT_PART("Order_No", \'-\', 2) AS order_sequence')
                            ->where('Custid', $customerId)
                            ->orderBy('Custid')
                            ->orderByDesc('id')
                            ->limit(1)
                            ->value('order_sequence');
                        // Default to 0 if no Order_Master record exists
                        $newSequence = $latestSequence ? (int) $latestSequence : 0;
                        // Insert only if row does not exist
                        DB::table('customer_order_sequences')->insert([
                            'customer_id' => $customerId,
                            'sequence_no' => $newSequence,
                        ]);

                        // Sleep briefly to allow DB commit
                        usleep(100000); // 100ms
                        continue;
                    }

                    // Update sequence number
                    $nextSequence = $sequenceRow->sequence_no + 1;

                    DB::table('customer_order_sequences')
                        ->where('customer_id', $customerId)
                        ->update(['sequence_no' => $nextSequence]);

                    $orderId = $cusno . '-' . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);

                    return Order_Master::create([
                        'Custid'      => $customerId,
                        'Order_No'    => $orderId,
                        'Sid'         => '42',
                        'Product_No'  => '1',
                        'Create_Date' => date('Y-m-d H:i:s'),
                    ]);
                }

                // If retries fail, throw error
                throw new \Exception("Failed to acquire sequence after retries.");
            });

            return response()->json($order);
        } catch (Exception $ex) {
            $error = $ex->getMessage();
            //throw $th;
        }



        // old
        // $order = DB::transaction(function () use ($customerId, $cusno) {

        //     // Lock customer row to avoid duplicate sequence in concurrent requests
        //     $sequence = DB::table('Order_Master')
        //         ->lockForUpdate()
        //         ->where('Custid', $customerId)
        //         ->first();

        //     if (!$sequence) {
        //         // First order for this customer
        //         DB::table('customer_order_sequences')->insert([
        //             'customer_id' => $customerId,
        //             'last_sequence' => 1,
        //         ]);
        //         $sequenceNumber = 1;
        //     } else {
        //         if ($sequence == '') {
        //             $lastdigits = 1;
        //         } else {
        //             $temporderno = $sequence->Order_No;
        //             $temp = explode("-", $temporderno);
        //             $lastdigits = (int)$temp[1] + 1;
        //         }

        //         $padded = str_pad($lastdigits, 4, '0', STR_PAD_LEFT); // Pads to '0001', '0002', etc.
        //         $sequenceNumber =  $cusno . '-' . $padded;


        //         DB::table('Order_Master')
        //             ->where('Custid', $customerId)
        //             ->update([
        //                 'Order_No' => $sequenceNumber,
        //                 'Sid' => '42',


        //             ]);
        //     }

        //     // // Format: 4444-0001
        //     // $orderId = $customerId . '-' . str_pad($sequenceNumber, 4, '0', STR_PAD_LEFT);

        //     // Insert new order with generated order_id
        //     return Order_Master::create([
        //         'Custid' => $customerId,
        //         'order_id'    => $sequenceNumber,
        //     ]);
        // });

        return response()->json([
            // 'success' => true,
            // 'order_id' => $order->order_id,
            // 'created_at' => $order->created_at->format('Y-m-d H:i:s'),
        ]);
    }

    public function getorder(Request $request)
    {
        try {
            $isfound = true;
            $message = '';
            $params = $request->except('_method', '_token');
            if (!array_key_exists('rocode', $params) && $params['rocode'] == null) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or rocode Key not found'), 442);
            }
            if (!array_key_exists('orderno', $params) && $params['orderno'] == null) {
                return response($this->GenerateResponse(442, [], 'Invalid orderno or orderno Key not found'), 442);
            };
            $site = $this->siteListRepo->FindByROCode($params['rocode'], $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                //sync = 0 ideal, 1 sync
                //ord_flag = 0 pending ,1 completed, 2 cancel
                $pendingord = [];
                $pendingord = $this->ordermasterRepo->GetPendingOrderByRocode($params, $isfound);
                if ($pendingord == null) {
                    return response($this->GenerateResponse(200, [], "No Order Found"), 200);
                }
                return response()->json($this->GenerateResponse(200, $pendingord, '', true), 200);
            }
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    //Fuelling Over

    //     http://karan_hos.localhost/relcon-tech/ro-order/fuelling-over/KP26

    // payload start-------
    // {
    //     "orderno": "1111-0003",
    //     "ord_status": 1,
    //     "act_amount": 18.00
    // }
    // end payload---------

    // public function fuellingover(Request $request, $rocode)
    // {
    //     try {
    //         DB::beginTransaction();
    //         $isfound = true;
    //         $isreturn = true;
    //         $issaved = true;
    //         $params = $request->except('_method', '_token');
    //         $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
    //         $message = '';
    //         if (count($site) == 0 && $this->issuccess) {
    //             return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
    //         } elseif (count($site) == 0 && !$this->issuccess) {
    //             return response($this->GenerateResponse(500), 500);
    //         } else {
    //             //ord_flag= 0 pending, 1 completed, 2 cancel
    //             $getorder = $this->ordermasterRepo->GetOrderbyOrderId($params['orderno'], $isfound);
    //             if ($getorder == null) {
    //                 return response($this->GenerateResponse(442, [], 'Invalid OrderNo or OrderNo not found'), 442);
    //             }
    //             if ($getorder != null) {
    //                 $order = $getorder[0];
    //                 $id = $order['id'];
    //                 $customer = $this->customerRepo->Search($order['Custid'], $isfound);
    //                 if (!$isfound) {
    //                     throw new Exception("Model Exception : " . __METHOD__ . " customer get/fetch  exception");
    //                 }
    //                 $cust_ledger = [
    //                     'Custid' => $order['Custid'],
    //                     'EntryType' => 'Debit',                   // Debit  0 and Credit 1
    //                     'DateTime' =>  date('Y-m-d H:i:s'),
    //                     'Ref_No' => $params['orderno'],
    //                     'Opening_bal' => $customer['Opening_Balance'] + $customer['Customer_Amount'], //We should be deduction of amount from customer amount
    //                     'Closing_bal' => $customer['Opening_Balance'] + $customer['Customer_Amount'] - $params['act_amount'],
    //                     'Amount' => $params['act_amount'],
    //                     'Create_Date' => date('Y-m-d H:i:s'),
    //                     'Vehicle_No' => $order['Vehicle_No']
    //                 ];
    //                 $custlasser = $this->customerledgerRepo->Save($cust_ledger, $issaved, $isreturn);
    //                 if (!$issaved) {
    //                     throw new Exception("Model Exception : " . __METHOD__ . "Error In Save Customer Ledger...");
    //                 }
    //                 $data = ['Customer_Amount' => $customer['Customer_Amount'] + $params['act_amount']]; //We should be deduction of amount from customer amount;                    
    //                 $custdetail = $this->customerRepo->Update($customer['id'], $data, $issaved, $isreturn);
    //                 if (!$issaved) {
    //                     throw new Exception("Model Exception : " . __METHOD__ . "Error In Update CustomerDetail...");
    //                 }
    //                 $data = [
    //                     'Flag' => $params['ord_status'],
    //                     'FuelAmount' => $params['act_amount'],
    //                     'Modified_Date' => date('Y-m-d H:i:s'),
    //                 ];
    //                 $updsync = $this->ordermasterRepo->Update($id, $data, $issaved, $isreturn);
    //                 if (!$issaved) {
    //                     throw new Exception("Model Exception : " . __METHOD__ . " order update exception");
    //                 }
    //                 DB::commit();
    //                 return response()->json($this->GenerateResponse(200, [], 'Order Updated SuccessFully'), 200);
    //             }
    //         }
    //     } catch (Exception $e) {
    //         DB::rollback();
    //         $this->WriteGeneralException($e);
    //         $message = $e->getMessage();
    //         return response($this->GenerateResponse(500, [], $message), 500);
    //     }
    // }

    public function fuellingover(Request $request, $rocode)
    {
        try {
            DB::beginTransaction();
            $isfound = true;
            $isreturn = true;
            $issaved = true;
            $params = $request->except('_method', '_token');
            $Zambiadatetime = DateTimeHelper::ZambiaDateTime();
            $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
            $message = '';
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                //ord_flag= 0 pending, 1 completed, 2 cancel
                $getorder = $this->ordermasterRepo->GetOrderbyOrderId($params['orderno'], $isfound);
                if ($getorder == null) {
                    return response($this->GenerateResponse(442, [], 'Invalid OrderNo or OrderNo not found'), 442);
                }
                if ($getorder != null && $getorder['Flag'] == 0) {
                    $order = $getorder;
                    $id = $order['id'];
                    $customer = $this->customerRepo->Search($order['Custid'], $isfound);
                    if (!$isfound) {
                        throw new Exception("Model Exception : " . __METHOD__ . " customer get/fetch  exception");
                    }
                    // ********************************************************************************************************
                    //Calculate Amount From Our Side (19022025)(Gaurav)
                    $Act_Amount = floatval($params['act_volume'] * floatval($order['Cust_Price']));

                    // ********************************************************************************************************
                    $cust_ledger = [
                        'Custid' => $order['Custid'],
                        'EntryType' => 'Debit',                   // Debit  0 and Credit 1
                        'DateTime' =>  $Zambiadatetime,
                        'Ref_No' => $params['orderno'],
                        'Opening_bal' => $customer['Opening_Balance'] + $customer['Customer_Amount'], //We should be deduction of amount from customer amount
                        'Closing_bal' => $customer['Opening_Balance'] + $customer['Customer_Amount'] - $Act_Amount,
                        'Amount' => $Act_Amount,
                        'Extra1' => $customer['Customer_Amount'] - $Act_Amount, //Store customer_amount Value in this field
                        // 'Create_Date' => $Zambiadatetime,
                        'Create_Date' => date('Y-m-d H:i:s'),
                        'Vehicle_No' => $order['Vehicle_No']
                    ];
                    $custledger = $this->customerledgerRepo->Save($cust_ledger, $issaved, $isreturn);
                    if (!$issaved) {
                        throw new Exception("Model Exception : " . __METHOD__ . "Error In Save Customer Ledger...");
                    }
                    $data = ['Customer_Amount' => $customer['Customer_Amount'] - $Act_Amount]; //We should be deduction of amount from customer amount;                    
                    $custdetail = $this->customerRepo->Update($customer['id'], $data, $issaved, $isreturn);
                    if (!$issaved) {
                        throw new Exception("Model Exception : " . __METHOD__ . "Error In Update CustomerDetail...");
                    }
                    $data = [
                        'Flag' => $params['ord_status'],
                        'FuelAmount' => $Act_Amount,
                        'Data1' => $params['act_volume'], //Store Actual QTY
                        'Modified_Date' => $Zambiadatetime,
                    ];
                    $updorder = $this->ordermasterRepo->Update($id, $data, $issaved, $isreturn);
                    if (!$issaved) {
                        throw new Exception("Model Exception : " . __METHOD__ . " order update exception");
                    }
                    //Audit Trails Save
                    $auditarray = [
                        'Sid' => $site['id'],
                        'Site_Id' => $site['Site_Id'],
                        'Module' =>  'Fuelling Over',
                        'Operation' => 'Update',
                        'Created_By' => 'Relcon_API',
                        'Created_Date' => date("Y-m-d H:i:s"),
                        'Old_Value' => 'Orderno_' . $params['orderno'],
                        'New_Value' => 'ActualQty_' . $params['act_volume'] . '_ActualAmt_' . $Act_Amount
                    ];
                    $isreturn = true;
                    $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                    DB::commit();
                    return response()->json($this->GenerateResponse(200, [], 'Order Updated SuccessFully'), 200);
                }
                if ($getorder['Flag'] == 1) {
                    return response()->json($this->GenerateResponse(200, [], 'Order Already Completed'), 200);
                }
            }
        } catch (Exception $e) {
            DB::rollback();
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Not working
    //Upload Order(update sync status)
    public function orderack(Request $request, $rocode)
    {
        // try {
        //     $isfound = true;
        //     $isreturn = true;
        //     $issaved = true;
        //     $params = $request->except('_method', '_token');
        //     $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
        //     $message = '';
        //     if (count($site) == 0 && $this->issuccess) {
        //         return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
        //     } elseif (count($site) == 0 && !$this->issuccess) {
        //         return response($this->GenerateResponse(500), 500);
        //     } else {
        //         //sync(ack) = 0 ideal, 1 sync
        //         //ord_status = 0 pending ,1 completed, 2 cancel
        //         for ($i = 0; $i < count($params); $i++) {
        //             $code = 200;
        //             $order = $params[$i];
        //             $getorder = $this->ordermasterRepo->GetOrderbyOrderId($order['orderno'], $isfound);
        //             if (!$isfound) {
        //                 $code = 442;
        //                 $message = "Model Exception : " . __METHOD__ . " order get/fetch order exception";
        //             }
        //             $id = $getorder[0]['id'];
        //             $data = [
        //                 'Sync' => 1
        //             ];
        //             $updsync = $this->ordermasterRepo->Update($id, $data, $issaved, $isreturn);
        //             if (!$issaved) {
        //                 $code = 442;
        //                 $message = "Model Exception : " . __METHOD__ . " order(sync) update exception";
        //             }
        //             $message = "Order Ack Updated Successfully";
        //         }
        //         if ($code == 200) {
        //             return response($this->GenerateResponse(200, [], $message), 200);
        //         } else {
        //             return response($this->GenerateResponse($code, [], $message), $code);
        //         }
        //     }
        // } catch (Exception $e) {
        //     $this->WriteGeneralException($e);
        //     $message = $e->getMessage();
        //     return response($this->GenerateResponse(500, [], $message), 500);
        // }
    }



    //API AND PAYLOAD - create order (DRASHTI - 24042025)
    //POST REQ -> http://karan.localhost/relcon-tech/ro-order/create-order 
    //Payload Start ---
    // {
    //     "customerno": "666667",
    //     "password": "666667",
    //     "order_details": [
    //         {
    //             "Plant_Code": "KP01",
    //             "Product": "Petrol",
    //             "Quantity": "5",
    //             "Reference_No": "123456",
    //             "Vehicle": "AIC 7460 ZM",
    //             "Driver_Name": "JOHN CHIBWE",
    //             "Driver_No": "260972043629"
    //         },
    //         {
    //             "Plant_Code": "KP01",
    //             "Product": "Petrol",
    //             "Quantity": "15",
    //             "Reference_No": "123456",
    //             "Vehicle": "AIC 7460 ZM",
    //             "Driver_Name": "JOHN CHIBWE",
    //             "Driver_No": "260972043629"
    //         }
    //     ]
    // }
    //Payload End ---


    //create order with api
    public function createorderbyapi(Request $request)
    {
        try {
            DB::beginTransaction();
            $params = $request->except('_method', '_token');
            if (count($params) == 0) {
                return response($this->GenerateResponse(442, [], 'Payload Is Empty'), 442);
            }
            $current_date = DateTimeHelper::ZambiaDateTime();
            $maildatarray = [];
            $tempdata = [];
            $responsearr = [];
            //**********************************-Validation Part Start *****************************************************//
            //check valid customer
            $isfound = true;
            $cusno = $params['customerno'];
            $customer = ['Customer_No' => $cusno];
            $FindCustomerNo = $this->customerRepo->FindFirstByArgument($customer, $isfound);
            if (count($FindCustomerNo) == 0) {
                return response($this->GenerateResponse(442, [], 'Invalid Customer Number or Customer Number Not Found'), 442);
            }

            //check valid password
            $isfound = true;
            $user_table_id = $this->usersRepo->FinduseridByCustNo($cusno, $isfound);
            if (count($user_table_id) > 0) {
                $id = $user_table_id[0]['id'];
                $password = $params['password'];
                $authenticate = $this->usersRepo->HashCheckPassword($id, $password);
                if ($authenticate == false) {
                    return response($this->GenerateResponse(442, [], 'Invalid Credentials User Name And Password Doet Not Match !'), 442);
                }
            }

            for ($i = 0; $i <  count($params['order_details']); $i++) {
                $orderdata = $params['order_details'][$i];

                if (($orderdata['Plant_Code'] == null || $orderdata['Plant_Code'] == "") ||
                    ($orderdata['Product'] == null || $orderdata['Product'] == "") ||
                    ($orderdata['Quantity'] == null || $orderdata['Quantity'] == "") ||
                    ($orderdata['Vehicle'] == null || $orderdata['Vehicle'] == "")
                ) {
                    return response($this->GenerateResponse(400, [], "Invalid payload: Fields [Plant_Code, Product, Quantity, Vehicle] must not be null or empty."), 400);
                }

                // check valid site id
                $site = $this->siteListRepo->FindByROCode($orderdata['Plant_Code'], $this->issuccess);
                if (count($site) == 0 && $this->issuccess) {
                    return response($this->GenerateResponse(400, [], "Invalid Plant Code " . $orderdata['Plant_Code']), 400);
                }

                // check customer is having access of that site
                $sid = $site['id'];
                $cussiteaccess = explode(',', $FindCustomerNo['Sid']);
                if (!in_array($sid, $cussiteaccess)) {
                    return response($this->GenerateResponse(400, [], 'Customer is not having access of this site ' . $orderdata['Plant_Code']), 400);
                }

                // check that site is having that product or not
                $isfound = true;
                $productlist = $this->productListRepo->FetchProductForOrderBySiteId($orderdata['Plant_Code'], $isfound);
                $array_proname = array_map('strtolower', array_column($productlist, 'Product'));

                if (!in_array(strtolower($orderdata['Product']), $array_proname)) {
                    return response($this->GenerateResponse(400, [], 'Invalid Product For Given Site -' . $orderdata['Product']), 400);
                }
                $inputProductName = strtolower(trim($orderdata['Product']));
                $productno = null;
                //find pro no
                foreach ($productlist as $product) {
                    if (strtolower(trim($product['Product'])) == $inputProductName) {
                        $productno = $product['Product_No'];
                        break;
                    }
                }

                // check vehicle is of that customers or not
                $isfound = true;
                $custid = $FindCustomerNo['id'];
                $custname = $FindCustomerNo['Customer_Name'];
                // $vehiclelistofcus =  $this->vehicleDetailsRepo->getVehicleByCustId($custid, $isfound);
                // $array_vehicle = array_map(function ($v) {
                //     return strtolower(trim($v));
                // }, array_column($vehiclelistofcus, 'Vehicle_No'));
                // if (!in_array(strtolower(trim($orderdata['Vehicle'])), $array_vehicle)) {
                //     return response($this->GenerateResponse(400, [], 'Invalid Vehicle For Customer -' . $orderdata['Vehicle']), 400);
                // }

                // check driver
                // if ($orderdata['Driver_Name'] != '' || $orderdata['Driver_Name'] != null) {
                //     $params_driver = [
                //         'Cust_Id' => $custid
                //     ];
                //     $driverlist =  $this->vehicleDetailsRepo->getDriverByCustId($params_driver, $isfound);
                //     $array_driver = array_map(function ($v) {
                //         return strtolower(trim($v));
                //     }, array_column($driverlist, 'Driver_Name'));

                //     if (!in_array(strtolower(trim($orderdata['Driver_Name'])), $array_driver)) {
                //         return response($this->GenerateResponse(400, [], 'Invalid Driver For Customer ' . $orderdata['Driver_Name']), 400);
                //     }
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
                // }

                //********************************** Validation Part End *****************************************************//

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
                $data['Site_Id'] = $orderdata['Plant_Code'];
                $data['Cust_Id'] = $custid;
                $data['Product'] = $orderdata['Product'];
                $price = $this->customerRepo->GetCustPrice($data, $isfound);
                if (count($price) > 0) {
                    $custprice  =  $price[0]->cust_price; // result with stdclass
                } else {
                    return response($this->GenerateResponse(400, [], 'Customer Price Is Not Available'), 400);
                }
                if ($custprice == 0) {
                    return response($this->GenerateResponse(400, [], 'Cannot Create An Order For A Customer With A Price Of Zero!'), 400);
                }

                //Check before Create Order That(order amount should be less or equal than 
                // (Customer_Amount >= (Pending_Ord_Amt + Current_Ord_Amt))

                //if condition validate then order should be create otherwise throw warning....
                $qty = $orderdata['Quantity'];
                $orderamt = $orderdata['Quantity'] * $custprice;
                $totalamount = $pendamt + $orderamt;
                $params1 = [];
                if ($i > 0) {
                    $totallimit = $tempdata[$i - 1]['totallimit'];
                }
                if ($totallimit >= $totalamount) {
                    $cus_amount = $qty * $custprice;
                    if ($cus_amount > 0) {
                        $params1['Site_Id'] = $orderdata['Plant_Code'];
                        $params1['Cust_Id'] = $custid;
                        $params1['Cust_Price'] = $custprice;
                        $customer_no = $cusno;
                        $custname = $custname;
                        $params1['User_Id'] =  $user_table_id[0]['id'];
                        $params1['Create_By'] = 'Order By API';
                        $params1['Create_Date'] =  $current_date;
                        $params1['Amount'] = $cus_amount;
                        $params1['Qty'] = $qty;
                        $params1['Authorize_No'] = '';
                        // if ($user['Role_Id'] === 7 && $user['User_Type'] === 7) {
                        //     //if User is Authorize Person then set Mobile_no for WP MSG
                        //     $params1['Authorize_No'] = $user['Mobile_No'];
                        // }
                        $otp = rand(100000, 999999);
                        $params1['OTP'] = $otp;
                        $params1['Sid'] = $site['id'];
                        $params1['Product_No'] = $productno;
                        $params1['Product'] = $orderdata['Product'];
                        $params1['Vehicle_No'] = $orderdata['Vehicle'];
                        $params1['Driver_Name'] = $orderdata['Driver_Name'];
                        $params1['Driver_No'] = $orderdata['Driver_No'];
                        $params1['Reference_No'] = $orderdata['Reference_No'];

                        //find last order no
                        $prevcustomer = [];
                        $isfound = true;

                        // +++++++++++++++++++++++++++++++++++++
                        $order = DB::transaction(function () use ($custid, $cusno) {
                            for ($i = 0; $i < 3; $i++) {
                                $sequenceRow = DB::table('customer_order_sequences')
                                    ->where('customer_id', $custid)
                                    ->lockForUpdate()
                                    ->first();

                                if (!$sequenceRow) {
                                    $latestSequence = DB::table('Order_Master')
                                        ->selectRaw('SPLIT_PART("Order_No", \'-\', 2) AS order_sequence')
                                        ->where('Custid', $custid)
                                        ->orderBy('Custid')
                                        ->orderByDesc('id')
                                        ->limit(1)
                                        ->value('order_sequence');
                                    // Default to 0 if no Order_Master record exists
                                    $newSequence = $latestSequence ? (int) $latestSequence : 0;
                                    // Insert only if row does not exist
                                    DB::table('customer_order_sequences')->insert([
                                        'customer_id' => $custid,
                                        'sequence_no' => $newSequence,
                                    ]);

                                    // Sleep briefly to allow DB commit
                                    usleep(100000); // 100ms
                                    continue;
                                }

                                // Update sequence number
                                $nextSequence = $sequenceRow->sequence_no + 1;

                                DB::table('customer_order_sequences')
                                    ->where('customer_id', $custid)
                                    ->update(['sequence_no' => $nextSequence]);

                                $orderId = $cusno . '-' . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);

                                return $orderId;
                                // return Order_Master::create([
                                //     'Custid'      => $custid,
                                //     'Order_No'    => $orderId,
                                //     'Sid'         => '42',
                                //     'Product_No'  => '1',
                                //     'Create_Date' => date('Y-m-d H:i:s'),
                                // ]);
                            }

                            // If retries fail, throw error
                            throw new \Exception("Failed to acquire sequence after retries.");
                        });


                        //+++++++++++++++++++++++++++++++++++++++++ 


                        $prevcustomer = $this->ordermasterRepo->SelectLastorderByCustomerAPI($custid, $isfound);
                        $lastorderno = $prevcustomer ? $prevcustomer['Order_No'] : '';
                        // if (count($prevcustomer) > 0) {
                        //     $lastorderno = $prevcustomer['Order_No'];
                        // } else {
                        //     $lastorderno = '';
                        // }
                        // Generate the Customer_No using the CustomerHelper
                        $generatedorderNo = OrderNumberHelper::GenrateOrderNo($customer_no, $lastorderno);
                        // if ($generatedorderNo == $lastorderno) {
                        //     //find order with this generated order no is exist or not 
                        //     $data_existordernocheck = [
                        //         'Custid' => $custid,
                        //         'Order_No' => $generatedorderNo
                        //     ];
                        //     $existordernocheck = $this->ordermasterRepo->FindFirstByArgument($data_existordernocheck, $isfound);
                        //     if (count($existordernocheck) > 0) {
                        //         $generatedorderNo = OrderNumberHelper::GenrateOrderNo($customer_no, $existordernocheck['Order_No']);
                        //         // ********************************************************************************************************************************
                        //         //for Log Print and verify....(18062025)
                        //         // ********************************************************************************************************************************
                        //         $message = "\n=======================*DuplicateOrderNoCheckAPI======================================================================\n\n";
                        //         $message .= "\n====LASTOrderNo(" . $lastorderno . ")=====\n\n";
                        //         $message .= "\n==============================================================================================================================\n\n";
                        //         $message .= "\n====  NewOrderNo ' . $generatedorderNo . '\n";
                        //         $message .= "\n==============================================================================================================================\n\n";
                        //         Log::alert($message);
                        //         // ********************************************************************************************************************************
                        //     }
                        // }
                        $Temp = $order;
                        $params1['Order_No'] = $order;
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
                        $isreturn = true;
                        $issaved = true;
                        $save = $this->ordermasterRepo->Save($params1, $issaved, $isreturn);


                        if (!$issaved) {
                            return response($this->GenerateResponse(400, [], 'Error While Order Save !s'), 400);
                        }
                        $params1['totallimit'] = $totallimit - $cus_amount;
                        $params1['Customer_No'] = $customer_no;
                        $tempdata[] = $params1;
                        $responsearr[] = ['Order_No' => $params1['Order_No'], 'OTP' => $params1['OTP']];
                        DB::commit();
                    } else {
                        return response($this->GenerateResponse(400, [], 'You cannot create an order as the amount zero.'), 400);
                    }
                } else {
                    return response($this->GenerateResponse(400, [], ' You cannot create an order as the amount is greater than the limit.'), 400);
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
                            dispatch(new SendOrderConfirmationMail($maildatarray, $toemail));
                        }
                    } catch (Exception $e) {
                        $this->StoreException($e);
                        $message = $e->getMessage();
                    }
                    //Audit Trails save

                    $auditarray = [
                        'Site_Id' => $params1['Site_Id'],
                        'Module' =>  'New Order By API',
                        'Operation' => 'Save',
                        'Created_By' => 'API',
                        'Created_Date' => date("Y-m-d H:i:s"),
                        'Old_Value' => 'Orderno_' . $params1['Order_No'],
                        'New_Value' =>  'Vol_' . $params1['Qty'] . '_Amt_' . $params1['Amount'] . '_Price_' . $params1['Cust_Price'],
                        // 'Extra' => $extrajson
                    ];
                    $isreturn = true;
                    $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                } else {
                    $auditarray = [
                        'Site_Id' => $params1['Site_Id'],
                        'Module' =>  'New Order By API',
                        'Operation' => 'Save',
                        'Created_By' => 'API',
                        'Created_Date' => date("Y-m-d H:i:s"),
                        'Old_Value' => 'Orderno_' . $params1['Order_No'],
                        'New_Value' => 'Vol_' . $params1['Qty'] . '_Amt_' . $params1['Amount'] . '_Price_' . $params1['Cust_Price'],
                        // 'Extra' => $extrajson
                    ];
                    $isreturn = true;
                    $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                }
            }
            DB::commit();
            return response($this->GenerateResponse(200, ['Status' => 200, 'Message' => 'Order Created Successfully.', 'Order_Details' => $responsearr], '', true), 200);
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }


    //API AND PAYLOAD - cancel order

    // POST Req -> http://karan.localhost/relcon-tech/ro-order/cancel-order

    // PAYLOAD -> 
    // {
    //     "customerno": "666667",
    //     "password": "666667",
    //     "order_details" :[
    //         {
    //             "orderno":"666667-0010"
    //         },
    //         {
    //             "orderno":"666667-0009"
    //         }
    //     ]
    // }

    //cancel order
    public function cancelorderbyapi(Request $request)
    {
        try {
            DB::beginTransaction();
            $params = $request->except('_method', '_token');
            if (count($params) == 0) {
                return response($this->GenerateResponse(442, [], 'No Data Found'), 442);
            }
            $current_date = DateTimeHelper::ZambiaDateTime();

            //check valid customer
            $isfound = true;
            $cusno = $params['customerno'];
            $customer = ['Customer_No' => $cusno];
            $FindCustomerNo = $this->customerRepo->FindFirstByArgument($customer, $isfound);
            if (count($FindCustomerNo) == 0) {
                return response($this->GenerateResponse(442, [], 'Invalid Customer Number or Customer Number Not Found'), 442);
            }

            //check valid password
            $isfound = true;
            $user_table_id = $this->usersRepo->FinduseridByCustNo($cusno, $isfound);
            if (count($user_table_id) > 0) {
                $id = $user_table_id[0]['id'];
                $password = $params['password'];
                $authenticate = $this->usersRepo->HashCheckPassword($id, $password);
                if ($authenticate == false) {
                    return response($this->GenerateResponse(442, [], 'Invalid Credentials User Name And Password Doet Not Match !'), 442);
                }
            }

            for ($i = 0; $i <  count($params['order_details']); $i++) {
                $orderno = $params['order_details'][$i]['orderno'];
                $isfound = true;
                $findorder = $this->ordermasterRepo->GetOrderbyOrderId($orderno, $isfound);
                if ($findorder != null && count($findorder) > 0) {
                    if (($FindCustomerNo['id'] == $findorder['Custid']) && ($findorder['Status'] == 0)) {
                        //update flag of order for cancel it
                        $data = [
                            'Flag' => 3, //For Cancel Order
                            'Modified_By' => 'API',
                            'Modified_Date' => $current_date
                        ];
                        $primarykey = $findorder['id'];
                        $issaved = true;
                        $order = $this->ordermasterRepo->update($primarykey, $data, $issaved);
                        if (!$issaved) {
                            return response($this->GenerateResponse(400, [], 'Error While Updating Order !'), 400);
                        }

                        $custdata['id'] = $findorder['Custid'];
                        $custmail = $this->customerRepo->FindFirstByArgument($custdata, $isfound);
                        $datawp = [
                            'Order_No' => $findorder['Order_No'],
                            'Otp' => $findorder['OTP'],
                            'Qty' => $findorder['Volume'],
                            'Vehicle_No' =>  strtoupper($findorder['Vehicle_No']),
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
                            'Created_By' => 'API',
                            'Created_Date' => date('Y-m-d H:i:s'),
                            'Old_Value' => 'Orderno_' . $order['Order_No'],
                        ];
                        $isreturn = true;
                        $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                    } else {
                        return response($this->GenerateResponse(400, [], 'No Such Order Is Found !'), 400);
                    }
                } else {
                    return response($this->GenerateResponse(400, [], 'No Such Order Is Found !'), 400);
                }
            }
            DB::commit();
            return response($this->GenerateResponse(200, [], 'Order Canceled Successfully.'), 200);
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }


    // API - get-order-status
    // GET Req -> http://karan.localhost/relcon-tech/ro-order/get-order-status?customerno=666667&password=666667&orderno=666667-0009  <- order no
    // Response :
    // {
    //     "Order_No": "666667-0009",
    //     "Status": "Canceled"
    // }

    //get order status
    public function getorderstatusdata(Request $request)
    {
        try {
            $isfound = true;
            $isreturn = true;
            $issaved = true;
            $params = $request->except('_method', '_token');
            if (count($params) == 0) {
                return response($this->GenerateResponse(442, [], 'Payload Is Empty'), 442);
            }
            $password = $params['password'];
            $orderno = $params['orderno'];

            $cusno = $params['customerno'];
            $customer = ['Customer_No' => $cusno];
            $FindCustomerNo = $this->customerRepo->FindFirstByArgument($customer, $isfound);
            if (count($FindCustomerNo) == 0) {
                return response($this->GenerateResponse(442, [], 'Invalid Customer Number or Customer Number Not Found'), 442);
            }

            //check valid password
            $isfound = true;
            $user_table_id = $this->usersRepo->FinduseridByCustNo($cusno, $isfound);
            if (count($user_table_id) > 0) {
                $id = $user_table_id[0]['id'];
                $password = $params['password'];
                $authenticate = $this->usersRepo->HashCheckPassword($id, $password);
                if ($authenticate == false) {
                    return response($this->GenerateResponse(442, [], 'Invalid Credentials User Name And Password Does Not Match !'), 442);
                }
            }
            //check Order no is a login customer's or not
            $mod_ord = strstr($orderno, '-', true);
            $checkOrderno = ($cusno === $mod_ord);
            if (!$checkOrderno) {
                return response($this->GenerateResponse(442, [], 'OrderNo and Customer does not match'), 442);
            }
            $data = [
                'Order_No' => $orderno
            ];
            $orderdata = $this->ordermasterRepo->GetOrderStatusForAPI($data, $isfound);
            $finalorderdata = [];
            if (count($orderdata) > 0) {
                if ($orderdata['Flag'] == 0) {
                    $status = 'Processing';
                } else if ($orderdata['Flag'] == 1) {
                    $status = 'Completed';
                } else if ($orderdata['Flag'] == 3) {
                    $status = 'Canceled';
                } else {
                    $status = 'Canceled';
                }
                // $finalorderdata = [
                //     'Site_Id' => $orderdata['Site_Id'],
                //     'Custid' =>  $orderdata['Custid'],
                //     'Status' => $status,
                //     'Order_No' => $orderdata['Order_No'],
                //     'Product_Name' => $orderdata['Product_Name'],
                //     'Volume' => $orderdata['Volume'],
                //     'Amount' => $orderdata['Amount'],
                //     'FuelAmount' => $orderdata['FuelAmount'],
                //     'Cust_Price' => $orderdata['Cust_Price'],
                //     'OTP' => $orderdata['OTP'],
                //     'Vehicle_No' => $orderdata['Vehicle_No'],
                //     'Driver_Name' => $orderdata['Driver_Name'],
                //     'Driver_No' => $orderdata['Driver_No'],
                //     'Create_Date' => $orderdata['Create_Date'],
                //     'Create_By' => $orderdata['Create_By']
                // ];
                if ($orderdata['Flag'] == 1) {
                    $finalorderdata = [
                        'Order_No' => $orderdata['Order_No'],
                        'Status' => $status,
                        'FuelVolume' => $orderdata['Data1'],
                        'Invoice_No' => $orderdata['Data3'],
                        'OTP' => $orderdata['OTP'],
                        'Odometer' => $orderdata['Odometer'],
                        'Complete_Date' => $orderdata['Modified_Date']
                    ];
                } else {
                    $finalorderdata = [
                        'Order_No' => $orderdata['Order_No'],
                        'Status' => $status
                    ];
                }
                return response()->json($this->GenerateResponse(200, $finalorderdata, '', true), 200);
            } else {
                return response($this->GenerateResponse(400, [], 'No Such Order Is Found !'), 400);
            }
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    // API -> get-credit-limit

    // GET Req -> http://karan.localhost/relcon-tech/ro-order/get-credit-limit?customerno=666667&password=666667
    // Response :
    // {
    //     "Customer No": "666667",
    //     "Customer Name": "Rajvi Investment Ltd - Fuel",
    //     "Customer Type": "Credit",
    //     "Country Name": "Zambia",
    //     "Credit Limit": "500000.00",
    //     "Opening Balance": "48686.04",
    //     "Pending Order": "2798.40",
    //     "Available Balance": "448515.56"
    // }

    //get credit limit

    public function getcreditlimit(Request $request)
    {
        try {
            $isfound = true;
            $isreturn = true;
            $issaved = true;
            $params = $request->except('_method', '_token');
            $cusno = $params['customerno'];
            $password = $params['password'];
            $customer = ['Customer_No' => $cusno];
            $FindCustomerNo = $this->customerRepo->FindFirstByArgument($customer, $isfound);
            if (count($FindCustomerNo) == 0) {
                return response($this->GenerateResponse(442, [], 'Invalid Customer Number or Customer Number Not Found'), 442);
            }

            //check valid password
            $isfound = true;
            $user_table_id = $this->usersRepo->FinduseridByCustNo($cusno, $isfound);
            if (count($user_table_id) > 0) {
                $id = $user_table_id[0]['id'];
                $password = $params['password'];
                $authenticate = $this->usersRepo->HashCheckPassword($id, $password);
                if ($authenticate == false) {
                    return response($this->GenerateResponse(442, [], 'Invalid Credentials User Name And Password Doet Not Match !'), 442);
                }
            }

            $isfound = true;

            $customerbalanceinfo = $this->customerRepo->GetCustomerBalanceDataForAPI($cusno, $isfound);
            if (count($customerbalanceinfo) > 0) {
                $array_cusinfo = json_decode(json_encode($customerbalanceinfo), true);
                $cusinfo = [
                    'Customer No' => $cusno,
                    'Customer Name' => $array_cusinfo[0]['Customer Name'],
                    'Customer Type' => $array_cusinfo[0]['Customer Type'],
                    'Country Name' => $array_cusinfo[0]['Country Name'],
                    'Credit Limit' => $array_cusinfo[0]['Credit Limit'],
                    'Opening Balance' => $array_cusinfo[0]['Opening Balance'],
                    'Pending Order' => $array_cusinfo[0]['Pending Order'],
                    'Available Balance' => $array_cusinfo[0]['Available Balance']
                ];

                return response()->json($this->GenerateResponse(200, $cusinfo, '', true), 200);
            } else {
                return response($this->GenerateResponse(400, [], 'No Customer Data Is Found !'), 400);
            }
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
