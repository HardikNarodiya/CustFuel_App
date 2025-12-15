<?php

namespace App\Http\Controllers\Web\Maintenance;

use App\Http\Controllers\Controller;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\ShiftEnd_Manual\Methods\ShiftEndManualInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\TallyData\Methods\TallyDataInterface;
use App\ORM_Model\Transactions\Methods\TransactionsInterface;
use App\Tools\OtherTrait;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TallyDataMaintainController extends Controller
{

    use OtherTrait;
    private $issuccess = true;
    private $siteListRepo;
    private $shiftEndManualRepo;
    private $transactionsRepo;
    private $tallyDataRepo;
    private $auditTrailsRepo;
    public function __construct(
        SiteListInterface $siteListInterface,
        ShiftEndManualInterface $shiftEndManualInterface,
        TransactionsInterface $transactionsInterface,
        TallyDataInterface $tallyDataInterface,
        AuditTrailsInterface $auditTrailsInterface
    ) {
        $this->siteListRepo = $siteListInterface;
        $this->shiftEndManualRepo = $shiftEndManualInterface;
        $this->transactionsRepo = $transactionsInterface;
        $this->tallyDataRepo = $tallyDataInterface;
        $this->auditTrailsRepo =  $auditTrailsInterface;
    }

    //This function is called after shift closed and generate tally of that day(Only for manual sites)
    public function SaveManualSiteTallyData($ShiftRow)
    {
        try {
            //This Function is use For Not connected sites
            // $currentDate = date('Y-m-d');
            $shiftOPDate = $ShiftRow['Open_Time'];   //Save tally record according to shift open datetime            
            $StoreDate = date('Y-m-d', strtotime($shiftOPDate));
            $issaved = true;
            $isfound = true;
            $wantreturn = false;
            $siteId = [$ShiftRow['Site_Id']];
            $params = [
                'Site_Id' => $siteId,
                'Shift_Id' => $ShiftRow['Shift_Id']
                // 'Start_Date' => $StoreDate
            ];
            // record must be get from shift date time
            //================================================================================
            //Get record of only Not connected sites
            $GetShift = $this->shiftEndManualRepo->LastCloseShiftIdBySid($params, $isfound);
            $mergedArray = [];
            foreach ($GetShift as $site_id => $shifts) {
                $shiftData = [];
                $shiftcode = ['ShiftCode' => []];

                // Iterate over the shifts for each site
                foreach ($shifts as $index => $shift) {
                    // Use dynamic shift labels based on index
                    $shiftLabel = 'Shift' . chr(65 + $shift['Shift_No'] - 1); // Generates ShiftA, ShiftB, etc.
                    $shiftcode['ShiftCode'][] = chr(65 + $shift['Shift_No'] - 1); // Generates A, B, etc.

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
            $startDate = $StoreDate;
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

                switch (strtoupper($val['MOP'])) { // Normalize MOP to uppercase for consistency
                    case 'CREDIT':
                        $PoNO = $val['order_no'];
                        break;

                    case 'CASH':
                        // Determine PoNO based on shift
                        switch ($val['shift']) {
                            case 'Shift A':
                                $PoNO = 1;
                                break;
                            case 'Shift B':
                                $PoNO = 2;
                                break;
                            case 'Shift C':
                                $PoNO = 3;
                                break;
                            default:
                                $PoNO = 4; // Default case for shifts other than A, B, C
                                break;
                        }
                        break;

                    case 'CARD':
                        switch ($val['shift']) {
                            case 'Shift A':
                                $PoNO = 1;
                                break;
                            case 'Shift B':
                                $PoNO = 2;
                                break;
                            case 'Shift C':
                                $PoNO = 3;
                                break;
                            default:
                                $PoNO = 4; // Default case for shifts other than A, B, C
                                break;
                        }
                        break;
                    case 'MOBILEPAY':
                        switch ($val['shift']) {
                            case 'Shift A':
                                $PoNO = 1;
                                break;
                            case 'Shift B':
                                $PoNO = 2;
                                break;
                            case 'Shift C':
                                $PoNO = 3;
                                break;
                            default:
                                $PoNO = 4; // Default case for shifts other than A, B, C
                                break;
                        }
                        break;


                    default:
                        $PoNO = ''; // Default case for undefined MOP values
                        break;
                }

                // Diesel Shimabala

                $Finalresult = [
                    'Site_Id' => $val['Site_Id'],
                    'Inv_Date' => $invoiceDate,
                    'Inv_No' => $val['Site_Id'] . '/' . $InvoiceNo,
                    // 'Inv No' => $val['Transaction_Id'],
                    'Reference_No' => $val['Site_Id'] . '/' . $InvoiceNo, // Assuming this is a key in $val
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
                    $saveArray = [
                        'Sid' => $val['Sid'],
                        'Site_Id' => $val['Site_Id'],
                        'Invoice_No' => $InvoiceNo,
                        'Date' => $StoreDate,
                        'MOP' => $val['MOP'],
                        'Create_By' => 'ManualShiftClose',
                        'Create_Date' => date('Y-m-d H:i:s'),
                        'Tallyjson' => json_encode($Finalresult),
                        'Shift' => $val['shift']
                    ];
                    $save = $this->tallyDataRepo->Save($saveArray, $issaved, $wantreturn);
                }
            }
            // echo $StoreDate ."\n";

        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //This function is called after MOP Changed and generate tally of that remaining days sitewise
    public function SaveSiteTallyData($SiteId)
    {
        try {
            //This Cron is use in connected sites
            $currentDate = date('Y-m-d');
            //We want -1 day record so
            $currentDate = date('Y-m-d', strtotime($currentDate . ' -1 day'));
            $TodatDate = date('Y-m-d');
            // set max date hold
            $lastStoreRecord = $this->tallyDataRepo->LastMaxDateOfTallyBySite($SiteId);
            if ($lastStoreRecord == null) {
                //take fix date because if table is clean by any reason then store new data from this date
                $lastStoreRecord = '2024-08-29';
            }
            $lastStoreRecordDate = $lastStoreRecord;
            if ($lastStoreRecordDate == $TodatDate) {
                return;
            }

            $day1 = Carbon::parse($currentDate);
            $day2 = Carbon::parse($lastStoreRecordDate);
            $diffInDays = $day2->diffInDays($day1);

            for ($i = 0; $i < $diffInDays; $i++) {
                $StoreDate = date('Y-m-d', strtotime($lastStoreRecordDate . ' +' . ($i + 1) . ' day'));
                $issaved = true;
                $isfound = true;
                $wantreturn = false;
                $siteId = [$SiteId];
                // $siteId = 'All';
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
                        $shiftLabel = 'Shift' . chr(65 + $index); // Generates ShiftA, ShiftB, ShiftC, etc.
                        $shiftcode['ShiftCode'][] =  chr(65 + $index); // Generates A, B, C, etc.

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
                        'Inv_No' => $val['Site_Id'] . '/' . $InvoiceNo,
                        // 'Inv No' => $val['Transaction_Id'],
                        'Reference_No' => $val['Site_Id'] . '/' . $InvoiceNo, // Assuming this is a key in $val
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
                        //'Transaction_Id' => $val['Transaction_Id']
                    ];
                    if (count($Finalresult) > 0) {
                        $saveArray = [
                            'Sid' => $val['Sid'],
                            'Site_Id' => $val['Site_Id'],
                            'Invoice_No' => $InvoiceNo,
                            'Date' => $StoreDate,
                            'MOP' => $val['MOP'],
                            'Create_By' => 'MOPChnage',
                            'Create_Date' => date('Y-m-d H:i:s'),
                            'Tallyjson' => json_encode($Finalresult),
                            'Shift' => $val['shift']
                        ];
                        $save = $this->tallyDataRepo->Save($saveArray, $issaved, $wantreturn);
                    }
                }
                // echo $StoreDate ."\n";
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //Save Tally Data of Manual site (When Shift is already Closed)(Only On For Manual Sites)
    public function SaveShiftClosedTrxToTally($params)
    {
        try {
            DB::beginTransaction();
            //This Function is use For Not connected sites         
            $issaved = true;
            $isfound = true;
            $wantreturn = false;
            $siteId = [$params['Site_Id']];
            $TrxId = [$params['TrxId']];
            $FindShift = [
                'Site_Id' => $siteId,
                'Shift_Id' => $params['Shift_Id']['Shift_Id']
            ];
            if ($params['MOP'] === 'CARD') {
                //New upadte login for only card (25122024)
                // if found record of CARD then try to update it After check (Product,Machinetype,site,shift)
                // =======================================================================================================================
                $Findrow = $this->tallyDataRepo->FindCardTallyRowOfClosedShift($params, $isfound);
                if ($Findrow != null) {
                    if ($Findrow['machine'] == $params['Machine_Type'] && $Findrow['product'] == $params['Product']) {
                        $shiftcode = chr(65 + $params['Shift_Id']['Shift_No'] - 1);
                        $rowShift = explode(" ", $Findrow['shift']);
                        if ($shiftcode == $rowShift[1]) {
                            $updtallyjson = json_decode($Findrow['Tallyjson'], true);
                            // ===================================== ====================================== 
                            // Tally Calculation
                            // ============================================================================  
                            // vatprice = 16% unitprice
                            // baseprice = unitprice - vatprice
                            // amount = qty * basprice
                            // vatamount = grandamount - amount
                            // Grandtotal = Vatamount+Amount                         
                            // ========================================================================================

                            //in Tallyjson array would be update (qty,amount narration,grandtotal)
                            $updqty = $updtallyjson['Qty'] + $params['Volume']; //Add(Sum) new volume into old.
                            $updamt = $updqty * $updtallyjson['Base_Price']; //amount = (New)qty * basprice.
                            $updgrandtot = $updtallyjson['VAT'] + $updamt; //Grandtotal = VAT + (New)Amount
                            $updnarration = preg_replace('/\d+\.\d+$/', $updqty, $updtallyjson['NARRATION']); //update new qty at last

                            //Now replace new data to old one
                            $updtallyjson['Qty'] = strval($updqty);
                            $updtallyjson['Amount'] = strval(round($updamt, 4));
                            $updtallyjson['Grand_total'] = strval(round($updgrandtot, 4));
                            $updtallyjson['NARRATION'] = $updnarration;

                            //Now updated array convert in  json and update it in db
                            $Upddata =
                                [
                                    'Tallyjson' => json_encode($updtallyjson),
                                    'Create_By' => 'ManualTrxShiftCloseUpdCard',
                                    'Create_Date' => date('Y-m-d H:i:s'),
                                ];
                            $UpdateTally = $this->tallyDataRepo->Update($Findrow['id'], $Upddata, $issaved, $wantreturn);
                            if ($issaved) {
                                DB::commit();
                                return true;
                            }
                        }
                    }
                }
            }
            //==================================================================================================================================
            //Get record of only Not connected sites
            $GetShift = $this->shiftEndManualRepo->LastCloseShiftIdBySid($FindShift, $isfound);
            $tallydata = [];
            foreach ($GetShift as $site_id => $shifts) {
                $shiftcode = ['ShiftCode' => []];

                // Iterate over the shifts for each site
                foreach ($shifts as $index => $shift) {
                    // Use dynamic shift labels based on index
                    $shiftcode['ShiftCode'][] = chr(65 + $shift['Shift_No'] - 1); // Generates A, B, etc.
                }
                // Prepare data for tally
                $data = array_merge(
                    ['Site_Id' => [$site_id]],
                    ['TrxId' => $TrxId],
                    $shiftcode
                );
                // Retrieve tally sales data
                $tallydata = $this->transactionsRepo->GetTallyDataByTrxId($data, $isfound);
            }
            //================================================================================             
            $StoreDate = date('Y-m-d', strtotime($params['Shift_Id']['Open_Time'])); //Set date Of Actual Shift
            $invoiceDate = date('d-m-Y', strtotime($StoreDate));
            $poDate = date('d.m.Y', strtotime($StoreDate));
            $result = json_decode(json_encode($tallydata), true);

            $Finalresult = [];

            foreach ($result as $val) {
                //Generate Invoice No For All MOP
                $InvoiceNo = '';
                $LastTallyRecord = $this->tallyDataRepo->GetLastRecordofTally($val['Site_Id'], $isfound);
                if ($LastTallyRecord != null) {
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

                switch (strtoupper($val['MOP'])) { // Normalize MOP to uppercase for consistency
                    case 'CREDIT':
                        $PoNO = $val['order_no'];
                        break;

                    case 'CASH':
                        // Determine PoNO based on shift
                        switch ($val['shift']) {
                            case 'Shift A':
                                $PoNO = 1;
                                break;
                            case 'Shift B':
                                $PoNO = 2;
                                break;
                            case 'Shift C':
                                $PoNO = 3;
                                break;
                            default:
                                $PoNO = 4; // Default case for shifts other than A, B, C
                                break;
                        }
                        break;

                    case 'CARD':
                        switch ($val['shift']) {
                            case 'Shift A':
                                $PoNO = 1;
                                break;
                            case 'Shift B':
                                $PoNO = 2;
                                break;
                            case 'Shift C':
                                $PoNO = 3;
                                break;
                            default:
                                $PoNO = 4; // Default case for shifts other than A, B, C
                                break;
                        }
                        break;
                    case 'MOBILEPAY':
                        switch ($val['shift']) {
                            case 'Shift A':
                                $PoNO = 1;
                                break;
                            case 'Shift B':
                                $PoNO = 2;
                                break;
                            case 'Shift C':
                                $PoNO = 3;
                                break;
                            default:
                                $PoNO = 4; // Default case for shifts other than A, B, C
                                break;
                        }
                        break;


                    default:
                        $PoNO = ''; // Default case for undefined MOP values
                        break;
                }

                $Finalresult = [
                    'Site_Id' => $val['Site_Id'],
                    'Inv_Date' => $invoiceDate,
                    'Inv_No' => $val['Site_Id'] . '/' . $InvoiceNo,
                    // 'Inv No' => $val['Transaction_Id'],
                    'Reference_No' => $val['Site_Id'] . '/' . $InvoiceNo, // Assuming this is a key in $val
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
                    // 'Transaction_Id' => $val['Transaction_Id']
                ];
                if (count($Finalresult) > 0) {
                    $saveArray = [
                        'Sid' => $val['Sid'],
                        'Site_Id' => $val['Site_Id'],
                        'Invoice_No' => $InvoiceNo,
                        'Date' => $StoreDate,
                        'MOP' => $val['MOP'],
                        'Create_By' => 'ManualTrxShiftClose',
                        'Create_Date' => date('Y-m-d H:i:s'),
                        'Tallyjson' => json_encode($Finalresult),
                        'Shift' => $val['shift']
                    ];
                    // dd($saveArray);
                    $save = $this->tallyDataRepo->Save($saveArray, $issaved, $wantreturn);
                    if ($issaved) {
                        DB::commit();
                        // $user = Auth::guard('admin')->user();
                        // $auditarray = [
                        //     'Sid' => $saveArray['Sid'],
                        //     'Site_Id' => $saveArray['Site_Id'],
                        //     'Module' =>  'ManualSaleShiftCloseTally',
                        //     'Operation' => 'Save',
                        //     'Created_By' => $user->Name,
                        //     'Created_Date' => date('Y-m-d H:i:s'),
                        //     'Old_Value' => $saveArray['MOP'],
                        //     'New_Value' => 'TrxId_' . $val['Transaction_Id']
                        // ];
                        // $isreturn = true;
                        // $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                        return true;
                    }
                }
            }
            // echo $StoreDate ."\n";

        } catch (Exception $e) {
            DB::rollBack();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //save Tally Data When user update from Maintenance Page
    public function UpdateTallyDataByMaintenance()
    {
        try {
            DB::beginTransaction();
            //This Cron is use in connected sites
            $currentDate = date('Y-m-d');
            //We want -1 day record so
            $currentDate = date('Y-m-d', strtotime($currentDate . ' -1 day'));
            $TodatDate = date('Y-m-d');

            // $currentDate = "2024-08-22";            

            // $tallydataRepo = resolve(TallyDataRepo::class);
            // $transactionsRepo = resolve(TransactionsRepo::class);
            // $shiftEndManualRepo = resolve(ShiftEndManualRepo::class);
            // set max date hold
            $lastStoreRecord = $this->tallyDataRepo->LastMaxDateRecord();
            if ($lastStoreRecord == null) {
                //take fix date because if table is clean by any reason then store new data from this date
                $lastStoreRecord = '2024-08-29';
            }
            $lastStoreRecordDate = $lastStoreRecord;
            if ($lastStoreRecordDate == $TodatDate) {
                return;
            }

            $day1 = Carbon::parse($currentDate);
            $day2 = Carbon::parse($lastStoreRecordDate);
            $diffInDays = $day2->diffInDays($day1);

            for ($i = 0; $i < $diffInDays; $i++) {
                $StoreDate = date('Y-m-d', strtotime($lastStoreRecordDate . ' +' . ($i + 1) . ' day'));
                $issaved = true;
                $isfound = true;
                $wantreturn = false;
                // $siteId = ['KP14'];
                $siteId = 'All';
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
                        $shiftLabel = 'Shift' . chr(65 + $index); // Generates ShiftA, ShiftB, ShiftC, etc.
                        $shiftcode['ShiftCode'][] =  chr(65 + $index); // Generates A, B, C, etc.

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
                    $LastTallyRecord = $this->tallyDataRepo->GetLastRecordofTally($val['Site_Id'], $isfound);
                    if ($LastTallyRecord != null) {
                        // if ($val['MOP'] == 'CASH' || $val['MOP'] == 'Cash') {
                        // if ($currentDate != $LastTallyRecord['Date']) {
                        // $InvoiceNo = $LastTallyRecord['Invoice_No'] + 1;
                        // $InvoiceNo = str_pad($LastTallyRecord['Invoice_No'] + 1, 6, '0', STR_PAD_LEFT);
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
                        'Inv_No' => $val['Site_Id'] . '/' . $InvoiceNo,
                        // 'Inv No' => $val['Transaction_Id'],
                        'Reference_No' => $val['Site_Id'] . '/' . $InvoiceNo, // Assuming this is a key in $val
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
                        'Shift' => $val['shift']
                    ];
                    if (count($Finalresult) > 0) {
                        $saveArray = [
                            'Sid' => $val['Sid'],
                            'Site_Id' => $val['Site_Id'],
                            'Invoice_No' => $InvoiceNo,
                            'Date' => $StoreDate,
                            'MOP' => $val['MOP'],
                            'Create_By' => 'CronJob',
                            'Create_Date' => date('Y-m-d H:i:s'),
                            'Tallyjson' => json_encode($Finalresult),
                            'Shift' => $val['shift']
                        ];
                        $save = $this->tallyDataRepo->Save($saveArray, $issaved, $wantreturn);
                    }
                }
                // echo $StoreDate . "\n";
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
}
