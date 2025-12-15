<?php

namespace App\Jobs;

use App\ORM_Model\AuditTrails\Methods\AuditTrailsRepo;
use App\ORM_Model\ShiftEnd_Manual\Methods\ShiftEndManualRepo;
use App\ORM_Model\TallyData\Methods\TallyDataRepo;
use App\ORM_Model\TallyData\Tally_Data;
use App\ORM_Model\Transactions\Methods\TransactionsRepo;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Bus\Queueable;
use App\Tools\OtherTrait;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Log;

class TallySalesDataJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, OtherTrait;
    // private $issuccess = true;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            //delete data from telly_data (10 days ago data)
            $tallydataRepo = resolve(TallyDataRepo::class);
            $audittrialsRepo = resolve(AuditTrailsRepo::class);
            $issuccess = true;
            $currentDate = date('Y-m-d');
            $tendaysagodate = date('Y-m-d', strtotime($currentDate . ' -10 day'));
            //delete data
            $isDeletedTallyData = $tallydataRepo->DeleteTallyDataMaintenance($tendaysagodate, $issuccess);

            $auditarray = [
                // 'Site_Id' => $params[$a]['Plant_Code'],
                'Module' =>  'Tally Cron',
                'Operation' => 'Save',
                'Created_By' => 'cron',
                'Created_Date' => date("Y-m-d H:i:s"),
                'Old_Value' => 'Data Deleted From Date_' . $tendaysagodate
                // 'New_Value' => '',
                // 'Extra' => $extrajson
            ];
            $isreturn = true;
            $issaved = true;
            $auditrails =   $audittrialsRepo->Save($auditarray, $issaved, $isreturn);
            //**************************************************  Save Tally Data   ******************************************************************************//
            $currentDate = date('Y-m-d');
            //We want -1 day record so
            $currentDate = date('Y-m-d', strtotime($currentDate . ' -1 day'));
            $TodatDate = date('Y-m-d');

            // $currentDate = "2024-08-22";            

            // $tallydataRepo = resolve(TallyDataRepo::class);
            $transactionsRepo = resolve(TransactionsRepo::class);
            $shiftEndManualRepo = resolve(ShiftEndManualRepo::class);
            // set max date hold
            $lastStoreRecord = $tallydataRepo->LastMaxDateRecord();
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
                 $siteId = ['KP30'];
                // $siteId = 'All';
                $params = [
                    'Site_Id' => $siteId,
                    'Start_Date' => $StoreDate
                ];
                //New logic developed (record must be get from shift date time)(18102024)
                //================================================================================
                //Get only connected sites(not for manual sites)(19112024)
                $GetShift = $shiftEndManualRepo->GetShiftForTally($params, $isfound);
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
                    $Sitetallydata = $transactionsRepo->GetTallySalesData($data, $isfound);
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
                    // $LastTallyRecord = $tallydataRepo->GetLastRecordofTally($val['Site_Id'], $isfound);
                    // if ($LastTallyRecord != null) {
                    //     // if ($val['MOP'] == 'CASH' || $val['MOP'] == 'Cash') {
                    //     // if ($currentDate != $LastTallyRecord['Date']) {
                    //     // $InvoiceNo = $LastTallyRecord['Invoice_No'] + 1;
                    //     // $InvoiceNo = str_pad($LastTallyRecord['Invoice_No'] + 1, 6, '0', STR_PAD_LEFT);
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
                    } elseif ($val['MOP'] === 'CARD' || $val['MOP'] === 'Card' || $val['MOP'] === 'MOBILEPAY'  || $val['MOP'] === 'KAZANG') {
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
                        'Inv_No' => $val['Site_Id'] . '/' . $InvoiceNo,
                        // 'Inv No' => $val['Transaction_Id'],
                        'Reference_No' => $val['Site_Id'] . '/' . $InvoiceNo.'.', // Assuming this is a key in $val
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
                        'Payment_Type' => $val['MOP'], //set mop value for further use
                        'Shift_Id' => $val['Shift_Id'],
                        'Cost_Center' => isset($val['Site_Name']) ? $val['Site_Name'] : $val['ro_name'], //add site name
                        'Discount_Amt' => $val['MOP'] == 'CREDIT' ? $val['discount_amt'] : '' //this is only for Customer Order 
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
                            'Shift' => $val['shift'],
                            'Shift_Id' => $val['Shift_Id']
                        ];
                        $save = $tallydataRepo->Save($saveArray, $issaved, $wantreturn);
                    }
                }
                echo $StoreDate . "\n";
            }
        } catch (Exception $ex) {
            $this->StoreException($ex);
        }
    }
}
