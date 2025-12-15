<?php

namespace App\Http\Controllers\API\ORDER;

use App\Http\Controllers\Controller;
use App\ORM_Model\Customer_Details\Methods\CustomerDetailsInterface;
use App\ORM_Model\Customer_Lasser\Methods\CustomerLasserInterface;
use App\ORM_Model\OrderMaster\Methods\OrderMasterInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\VehicleMaster\Methods\VehicleMasterInterface;
use Illuminate\Http\Request;
use App\Tools\OtherTrait;
use Exception;

class OrderController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $ordermasterRepo;
    private $siteListRepo;
    private $customerRepo;
    private $vehiclemasterRepo;
    private $customerlasserRepo;
    public function __construct(
        SiteListInterface $siteListInterface,
        OrderMasterInterface $orderMasterInterface,
        CustomerDetailsInterface $customerDetailsInterface,
        VehicleMasterInterface $vehicleMasterInterface,
        CustomerLasserInterface $customerLasserInterface
    ) {
        $this->siteListRepo = $siteListInterface;
        $this->ordermasterRepo = $orderMasterInterface;
        $this->customerRepo = $customerDetailsInterface;
        $this->vehiclemasterRepo = $vehicleMasterInterface;
        $this->customerlasserRepo = $customerLasserInterface;
    }

    //Get Order
    public function getorder($rocode)
    {
        try {
            $isfound = true;
            $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
            $message = '';
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                //sync = 0 ideal, 1 sync
                //ord_status = 0 pending ,1 completed, 2 cancel
                $pendingord = $this->ordermasterRepo->GetpendingOrder($isfound);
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
    //Upload Order(update sync status)
    public function orderack(Request $request, $rocode)
    {
        try {
            $isfound = true;
            $isreturn = true;
            $issaved = true;
            $params = $request->except('_method', '_token');
            $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
            $message = '';
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                //sync(ack) = 0 ideal, 1 sync
                //ord_status = 0 pending ,1 completed, 2 cancel
                for ($i = 0; $i < count($params); $i++) {
                    $code = 200;
                    $order = $params[$i];
                    $getorder = $this->ordermasterRepo->GetOrderbyOrderId($order['orderno'], $isfound);
                    if (!$isfound) {
                        $code = 442;
                        $message = "Model Exception : " . __METHOD__ . " order get/fetch order exception";
                    }
                    $id = $getorder[0]['id'];
                    $data = [
                        'Sync' => 1
                    ];
                    $updsync = $this->ordermasterRepo->Update($id, $data, $issaved, $isreturn);
                    if (!$issaved) {
                        $code = 442;
                        $message = "Model Exception : " . __METHOD__ . " order(sync) update exception";
                    }
                    $message = "Order Ack Updated Successfully";
                }
                if ($code == 200) {
                    return response($this->GenerateResponse(200, [], $message), 200);
                } else {
                    return response($this->GenerateResponse($code, [], $message), $code);
                }
            }
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Fuelling Over
    public function fuellingover(Request $request, $rocode)
    {
        try {
            $isfound = true;
            $isreturn = true;
            $issaved = true;
            $params = $request->except('_method', '_token');
            $site = $this->siteListRepo->FindByROCode($rocode, $this->issuccess);
            $message = '';
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                //sync(ack) = 0 ideal, 1 sync
                //ord_status = 0 pending ,1 completed, 2 cancel
                $getorder = $this->ordermasterRepo->GetOrderbyOrderId($params['orderno'], $isfound);
                if ($getorder == null) {
                    return response($this->GenerateResponse(442, [], 'Invalid OrderNo or OrderNo not found'), 442);
                }
                if ($getorder != null) {
                    $order = $getorder[0];
                    $id = $order['id'];
                    $customer = $this->customerRepo->Search($order['Cust_Id'], $isfound);
                    if (!$isfound) {
                        throw new Exception("Model Exception : " . __METHOD__ . " customer get/fetch  exception");
                    }
                    $cust_lasser = [
                        'Cust_Id' => $order['Cust_Id'],
                        'EntryType' => 'Debit',                   // Debit  0 and Credit 1
                        'DateTime' =>  date('Y-m-d H:i:s'),
                        'Ref_No' => $params['orderno'],
                        'Opening_bal' => $customer['Credit_Limit'],
                        'Closing_bal' => $customer['Credit_Limit'] - $params['act_amount'],
                        'Amount' => $params['act_amount'],
                        'Create_Date' => date('Y-m-d H:i:s'),
                        'Vehicle_No' => $order['Vehicle_No']
                    ];
                    $custlasser = $this->customerlasserRepo->Save($cust_lasser, $issaved, $isreturn);
                    if (!$issaved) {
                        throw new Exception("Model Exception : " . __METHOD__ . "Error In Save CustomerLasser...");
                    }
                    $data = ['Credit_Limit' => $cust_lasser['Closing_bal']];
                    $custdetail = $this->customerRepo->Update($customer['id'], $data, $issaved, $isreturn);
                    if (!$issaved) {
                        throw new Exception("Model Exception : " . __METHOD__ . "Error In Update CustomerDetail...");
                    }
                    $data = [
                        'Order_Status' => $params['ord_status'],
                        'FuelAmount' => $params['act_amount']
                    ];
                    $updsync = $this->ordermasterRepo->Update($id, $data, $issaved, $isreturn);
                    if (!$issaved) {
                        throw new Exception("Model Exception : " . __METHOD__ . " order update exception");
                    }

                    return response()->json($this->GenerateResponse(200, [], 'Order Updated SuccessFully'), 200);
                }
            }
        } catch (Exception $e) {
            $this->WriteGeneralException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
