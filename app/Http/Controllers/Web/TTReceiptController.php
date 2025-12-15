<?php

namespace App\Http\Controllers\Web;

use App\Helper\DateTimeHelper;
use App\Http\Controllers\Controller;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\DeliveryData\Methods\DeliveryDataInterface;
use App\ORM_Model\InvoiceData\Methods\InvoiceDataInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\TankList\Methods\TankListInterface;
use App\ORM_Model\Deliverydata_Manual\Methods\DeliveryDataManualInterface;
use App\ORM_Model\ShiftEnd_Manual\Methods\ShiftEndManualInterface;
use App\ORM_Model\TankChart\Methods\TankChartInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TTReceiptController extends Controller
{
    use OtherTrait;
    private $issuccess = true;
    private $siteListRepo;
    private $deliveryDataRepo;
    private $tankListRepo;
    private $invoiceDataRepo;
    private $deliveryDataManualRepo;
    private $auditTrailsRepo;
    private $shiftEndManualRepo;
    private $tankChartRepo;

    public function __construct(
        SiteListInterface $siteListInterface,
        DeliveryDataInterface $deliveryDataInterface,
        TankListInterface $tankListInterface,
        InvoiceDataInterface $invoiceDataInterface,
        DeliveryDataManualInterface $deliveryDataManualInterface,
        AuditTrailsInterface $auditTrailsInterface,
        ShiftEndManualInterface $shiftEndManualInterface,
        TankChartInterface $tankChartInterface
    ) {
        $this->siteListRepo = $siteListInterface;
        $this->deliveryDataRepo = $deliveryDataInterface;
        $this->tankListRepo = $tankListInterface;
        $this->invoiceDataRepo = $invoiceDataInterface;
        $this->deliveryDataManualRepo = $deliveryDataManualInterface;
        $this->auditTrailsRepo = $auditTrailsInterface;
        $this->shiftEndManualRepo = $shiftEndManualInterface;
        $this->tankChartRepo = $tankChartInterface;
    }

    // TT Receipt Report 
    public function getttreceipt(Request $request)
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
                    return response($this->GenerateResponse(442, [], 'Start Date Can Not Be Greater Than End Date'), 442);
                }
                $result = $this->deliveryDataRepo->FindByDate($params, $isfound);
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

    public function  GetTankDataBySiteId(Request $request)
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
                $tanks = $this->tankListRepo->GetTankDetailsBySiteId($params, $isfound);

                // $manualtanklist = [];
                // if (count($tanks) > 0) {
                //     foreach ($tanks as $val) {
                //         $manualtanklist[] = [
                //             'Tank_No' => $val['Tank_No'],
                //             'Tank_Name' => 'Tank -' . $val['Tank_No'],
                //             'Product_No' => $val['Product_No']
                //         ];
                //     }
                // }
                return response($this->GenerateResponse(200, ['tanklist' => $tanks], '', true), 200);
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function GetDnootenoBySiteId(Request $request)
    {
        try {
            $issuccess = true;
            $params = $request->except('_method', '_token');
            $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                $sid = $site['id'];
                $data = [
                    'Sid' => $sid,
                    'Pro_Name' => $params['Pro_Name']
                ];
                $dnoteno = $this->invoiceDataRepo->GetInvoiceDataBySite($data, $issuccess);
            }

            return response($this->GenerateResponse(200, ['dnotelist' => $dnoteno], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function GetDnooteDataByDnoteno(Request $request)
    {
        try {
            $issuccess = true;
            $params = $request->except('_method', '_token');

            $site = $this->siteListRepo->FindByROCode($params['Site_Id'], $this->issuccess);
            if (count($site) == 0 && $this->issuccess) {
                return response($this->GenerateResponse(442, [], 'Invalid RO or RO not found'), 442);
            } elseif (count($site) == 0 && !$this->issuccess) {
                return response($this->GenerateResponse(500), 500);
            } else {
                $sid = $site['id'];
                $dnotedata = $this->invoiceDataRepo->GetInvoiceDataByDnoteno($params, $issuccess);
                $isfound = true;
                $params['Sid'] = $sid;
                $invoice_data = [
                    'Sid' => $sid,
                    'Invoice_No' => $params['Dnote_No']
                ];
                $previnvoiceqty = $this->deliveryDataManualRepo->SelectSumInvoiceQtyByNo($invoice_data, $isfound);
                if (count($previnvoiceqty) > 0) {
                    $sumprevinvoice = $previnvoiceqty[0]['sum'];
                }
            }

            return response($this->GenerateResponse(200, ['dnotedata' => $dnotedata, 'previnvoicesum' => $sumprevinvoice], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function SaveManualDecantation(Request $request)
    {
        try {
            DB::beginTransaction();
            $issaved = true;
            $isreturn = true;
            $current_date = DateTimeHelper::ZambiaDateTime();

            $user = Auth::guard('admin')->user();
            $params = $request->except('_method', '_token');
            $SaveStock = $params['BtnValue'];
            $sid = $params['Sid'];
            $sys_gen_date = $params['Shift_Id']['Open_Time'];
            $Shift['Shift_Id'] = $params['Shift_Id'];
            $newTime = date('Y-m-d H:i:s', strtotime('+10 minutes', strtotime($sys_gen_date)));
            unset($params['Shift_Id']);
            $params['Sys_Gen_Time'] = $newTime;

            $startvol = floatval(str_replace(',', '', $params['Start_Volume'] ?? '0'));
            $endvol = floatval(str_replace(',', '', $params['End_Volume'] ?? '0'));
            // $params['Net_Volume'] = $params['End_volume'] - $params['Start_Volume'];
            $netvol = number_format($endvol - $startvol, 2);
            $params['Net_Volume'] = floatval(str_replace(',', '', $netvol ?? '0'));
            $params['Create_Date'] = $current_date;
            $params['Create_By'] = $user->Name;
            $params['Delivery_Id'] = 0;
            if ($params['BtnValue'] == "Send For Approval") {
                $delivery_staus = 2;
            } else {
                $delivery_staus = 1;
            }
            $params['Status'] = $delivery_staus; //for approval status = 2, okay for status = 1
            unset($params['BtnValue']);
            $dip_qty = (float)$params['Dip_Qty'];
            unset($params['Dip_Qty']);
            $dnote_qty = (float) $params['Dnote_Qty'];
            unset($params['Dnote_Qty']);
            $params['Go_Status'] = 0;
            $invoice_id = $params['Invoice_Id'];
            unset($params['Invoice_Id']);
            $params['Invoice_Qty'] = $dip_qty;

            if ($params['Start_Height'] == null) {
                unset($params['Start_Height']);
            }
            if ($params['End_Height'] == null) {
                unset($params['End_Height']);
            }
            //invoice data update start
            $Fcc_Ack_invoicedata = 0;
            //for finding Fcc_Ack do sum of Invoice_Qty in table Deliverydata_Manual 
            $invoice_data = [
                'Sid' => $params['Sid'],
                'Invoice_No' => $params['Invoice_No']
            ];
            $isfound = true;
            $DeliverywiseSumOfDnote = $this->deliveryDataManualRepo->SelectSumInvoiceQtyByNo($invoice_data, $isfound);
            if (count($DeliverywiseSumOfDnote) > 0 && $DeliverywiseSumOfDnote[0]['sum'] != null) {
                $sum_deliverudnote = (float)$DeliverywiseSumOfDnote[0]['sum'];
            } else {
                $sum_deliverudnote = 0;
            }
            $diff_invoicenddelivery = $dnote_qty - ($sum_deliverudnote + $dip_qty);

            //when difference of Product Quantity from Invoice_data and sum of Invoice_Qty from Deliverydata_Manual is within 500 then set Fcc_Ack in Invoice_Data = 1
            if ($diff_invoicenddelivery >= 0 && $diff_invoicenddelivery <= 500) {
                $Fcc_Ack_invoicedata = 1;
            }

            $invoicedata = [
                'id' => $invoice_id,
                'FCC_Ack' => $Fcc_Ack_invoicedata, //update
                'Receive_Date' => $current_date
            ];
            $UpdateInvoiceData = $this->invoiceDataRepo->UpdateInvoice($invoicedata);

            //invoice data update end

            //save into delivery data manual
            $params['Para2'] = $params['Supervisor_Name']; //add supervisor name in para2 column
            $save =   $this->deliveryDataManualRepo->Save($params, $issaved, $isreturn);
            if (!$issaved) {
                return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " Exception While Saving Manual Decantation"), 501);
            }
            // ************************************************************************************************************************************ 
            // it means Shift end by manual(10022025) 
            $isfound = true;
            $shiftrowid = is_array($Shift['Shift_Id']) ? $Shift['Shift_Id']['id'] : 0;
            $FindData = ['id' => $shiftrowid];
            $findCurrentShift = $this->shiftEndManualRepo->FindFirstByArgument($FindData, $isfound);
            if (count($findCurrentShift) != 0) {
                $isupdate = true;
                // Add Count of Offloading count and Status (if user save offloading)(10022025)                                                                    
                $offloadingcount = 1; //temp set 1 until get suitable logic
                $offloadingstatus = 1;
                $ShiftJson = [
                    "Offloading_Count" => $offloadingcount,
                    "Offloading_Status" => $offloadingstatus,
                ];
                $updateShiftJson = $this->shiftEndManualRepo->UpdateShiftJson($findCurrentShift['id'], $ShiftJson, $isupdate);
                if (!$isupdate) {
                    DB::rollback();
                    return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " exception for update record id : " . $findCurrentShift['id'] . " ShiftEnd Manual(ShiftJson) update failed"), 501);
                }
            }
            // ************************************************************************************************************************************
            if ($issaved) {
                $auditarray = [
                    'Sid' => $sid,
                    'Site_Id' => $params['Site_Id'],
                    'Created_By' => $user->Name,
                    'Created_Date' => $current_date,
                    'Old_Value' => 'Tank ' . $params['Tank_No'],
                    'New_Value' => 'Open_Stock ' . $params['Start_Volume'] . ' - Close_Stock ' . $params['End_Volume']
                ];

                // Conditional logic for Module and Operation
                if ($SaveStock == "Save Stock") {
                    $auditarray['Module'] = 'Save Stock In';
                    $auditarray['Operation'] = 'Save Stock';
                } else {
                    $auditarray['Module'] = 'Manual Decantation';
                    $auditarray['Operation'] = 'Save';
                }

                $isreturn = true;
                $auditrails =  $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                if (!$issaved) {
                    return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " exception for update record id : " . $findCurrentShift['id'] . " ShiftEnd Manual(ShiftJson) update failed"), 501);
                }
                DB::commit();
                if ($SaveStock == "Save Stock") {
                    return response($this->GenerateResponse(200, [], 'Stock In Saved Successfully'), 200);
                } else {
                    return response($this->GenerateResponse(200, [], 'Manual Decantation Saved Successfully'), 200);
                }
            }
        } catch (Exception $e) {
            DB::rollBack();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function GetPrevManualDecantation(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');
            $sid = $params['Sid'];
            $isfound = true;
            $primarykey = $sid;

            $site = $this->siteListRepo->Search($primarykey, $isfound);

            $manualdata = $this->deliveryDataManualRepo->GetManualDecantationBySid($sid, $isfound);

            return response($this->GenerateResponse(200, ['prevmanualdecanlist' => $manualdata, 'isTankchartAvl' => $site['isTankchartAvl'], 'divisonid' => $site['Division_Id']], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function SaveComapartData(Request $request)
    {
        try {
            $isfound = true;
            $issaved = true;
            $isreturn = true;
            $current_date = date('Y-m-d H:i:s');
            $user = Auth::guard('admin')->user();
            $params = $request->except('_method', '_token');
            $finaldata = [];
            if (isset($params['tempData'])) {

                for ($i = 0; $i < count($params['tempData']); $i++) {
                    $primarykey = $params['tempData'][$i]['id'];
                    unset($params['tempData'][$i]['id']);
                    unset($params['tempData'][$i]['Sid']);
                    // $jsondata = json_encode($params['tempData'][$i]);
                }
                $jsondata = json_encode($params['tempData']);
                $finaldata['Modified_Date'] =  $current_date;
                $finaldata['Modified_By'] =  $user->Name;
                $finaldata['Status'] = 1;
                $finaldata['extra'] =  $jsondata;

                $update = $this->deliveryDataManualRepo->Update($primarykey, $finaldata, $issaved, $isreturn);

                if (!$issaved) {
                    return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " Exception While Saving Compartment Details"), 501);
                }
                if ($issaved) {
                    return response($this->GenerateResponse(200, [], 'Compartment Details Saved Successfully'), 200);
                }
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Get Tank Volume By Height 
    public function GetTankVolByHeight(Request $request)
    {
        try {
            $isfound = true;
            // $current_date = date('Y-m-d H:i:s');
            // $user = Auth::guard('admin')->user();
            $params = $request->except('_method', '_token');

            if (filter_var($params['Tank_Height'], FILTER_VALIDATE_INT) !== false) {  // check for int value only
                $tankvol = $this->tankChartRepo->GetTankVolByHeight($params, $isfound);
                if (!$isfound) {
                    return response($this->GenerateResponse(501, [], "Model Exception : " . __METHOD__ . " Exception While Fetching Stock Details"), 501);
                }
            } else {
                return response($this->GenerateResponse(400, [], "Dip Is Not A Valid Integer"));
            }
            if (count($tankvol) > 0) {
                $tankdetails = $tankvol[0];
                if ($tankdetails['volume'] == "") {
                    return response($this->GenerateResponse(400, [], "Volume Is Not Available For Dip Value " . $params['Tank_Height'] . " !"));
                }
            } else {
                $tankdetails = [];
            }
            return response($this->GenerateResponse(200, $tankdetails, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Get Tank Dip List 
    public function GetTankDipList(Request $request)
    {
        try {
            $isfound = true;
            $params = $request->except('_method', '_token');

            $diplist = $this->tankChartRepo->GetDipListBySidTankno($params, $isfound);

            return response($this->GenerateResponse(200, $diplist, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
