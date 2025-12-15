<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\Inventory\Methods\InventoryInterface;
use App\ORM_Model\InvoiceData\Methods\InvoiceDataInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $siteListRepo;
    private $inventoryRepo;
    private $invoiceDataRepo;
    private $auditTrailsRepo;
    public function __construct(
        SiteListInterface $siteListInterface,
        InventoryInterface $inventoryInterface,
        InvoiceDataInterface $invoiceDataInterface,
        AuditTrailsInterface $auditTrailsInterface
    ) {
        $this->siteListRepo = $siteListInterface;
        $this->inventoryRepo = $inventoryInterface;
        $this->invoiceDataRepo = $invoiceDataInterface;
        $this->auditTrailsRepo = $auditTrailsInterface;
    }

    //for Inventory Report
    public function getinventory(Request $request)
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
                $result = $this->inventoryRepo->FindByDate($params, $isfound);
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

    //get hourly Inventory data
    public function gethourlyinventory(Request $request)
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
                $result = $this->inventoryRepo->Findhourlyinventory($params, $isfound);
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

    //fetch denote no to avoid duplication For GoodReceipt
    public function SearchDenoteNo($DnoteNo)
    {
        try {
            $isfound = true;
            $exist = $this->invoiceDataRepo->FindDenoteNo($DnoteNo, $isfound);

            return response($this->GenerateResponse(200, ['IsExistDenote' => $exist], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    //operation goodsreceipt save button
    public function savegoodsreceipt(Request $request)
    {
        try {
            DB::beginTransaction();
            $params = $request->except('_method', '_token');
            $issaved = true;
            $currentdate = date("Y-m-d H:i:s");
            $user = Auth::guard('admin')->user();
            // $params['Invoice_Generate_Date'] = $currentdate;
            // $params['FCC_Ack'] = 0;
            // $params['Para1'] = $params['dieselqty'];
            // $params['Para2'] = $params['petrolqty'];
            // unset($params['petrolqty']);
            // unset($params['dieselqty']);
            foreach ($params['tempData'] as $key => $value) {
                $Sid = $value['Sid'];
                $Site_Id = $value['Site_Id'];
                $data = $value;
                $data['Invoice_Generate_Date'] = $currentdate;
                $data['FCC_Ack'] = 0;
                $savegoodsreceipt = $this->invoiceDataRepo->SaveGoodsReceiptData($data, $issaved);
                if (!$issaved) {
                    $message = "Model Exception : " . __METHOD__ . " exception saving goodsreceipt";
                    return response($this->GenerateResponse(501, [], $message), 501);
                }
                //add in audit trails table
                $auditarray = [
                    'Sid' => $Sid,
                    'Site_Id' => $Site_Id,
                    'Module' =>  'Good Receipt',
                    'Operation' => 'Save',
                    'Created_By' => $user->Name,
                    'Created_Date' => $currentdate,
                    'Old_Value' => $data['Product'],
                    'New_Value' =>  'Qty_' . $data['Quantity']
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
            }
            if (!$issaved) {
                $message = "Model Exception : " . __METHOD__ . " exception saving goodsreceipt";
                return response($this->GenerateResponse(501, [], $message), 501);
            } else {
                $message = "GoodsReceipt saved successfully";
                DB::commit();
                return response($this->GenerateResponse(200, [], $message), 200);
            }
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //operation goodsreceipt data display
    public function getgoodsreceiptdata()
    {
        $isfound = true;
        $site_access = Session::get('site_access');
        $sitelist = $site_access;
        if ($site_access == "All") {
        } else {
            $sitelist = explode(',', $site_access);
        }
        $prevgoodsreceipt = $this->invoiceDataRepo->GetGoodsReceiptData($sitelist, $isfound);

        if (count($prevgoodsreceipt) == 0 && !$isfound) {
            return response($this->GenerateResponse(442, []), 442);
        }
        return response($this->GenerateResponse(200, $prevgoodsreceipt, '', true), 200);
    }
}
