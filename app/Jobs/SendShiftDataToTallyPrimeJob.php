<?php

namespace App\Jobs;

use App\Helper\APIHelper;
use App\ORM_Model\TallyData\Methods\TallyDataInterface;
use App\ORM_Model\Transactions\Methods\TransactionsInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendShiftDataToTallyPrimeJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public $params;
    private $transactionsRepo;
    private $tallyDataRepo;
    public function __construct($params)
    {
        $this->params = $params;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(
        TransactionsInterface $transactionsInterface,
        TallyDataInterface $tallyDataInterface
    ) {
        $this->transactionsRepo = $transactionsInterface;
        $this->tallyDataRepo = $tallyDataInterface;
        $datafortally = [];
        $isfound = true;
        $shiftLabel = 'Shift' . chr(65 + $this->params['Shift_Id']['Shift_No'] - 1); // Generates ShiftA, ShiftB, ShiftC, etc.
        $shiftcode['ShiftCode'][] =  chr(65 + $this->params['Shift_Id']['Shift_No'] - 1); // Generates A, B, C, etc.

        // Assign dynamic start and end dates for each shift
        $shiftData[$shiftLabel . '_start_date'] =  $this->params['Shift_Id']['Open_Time'];
        $shiftData[$shiftLabel . '_end_date'] =  $this->params['Shift_Id']['Close_Time'];
        $datafortally = array_merge(
            ['Site_Id' => [$this->params['Site_Id']]],
            $shiftcode,
            $shiftData
        );

        $Sitetallydata = $this->transactionsRepo->GetTallySalesData($datafortally, $isfound);
        $result = json_decode(json_encode($Sitetallydata), true);

        $invoiceDate = date('d-m-Y', strtotime($this->params['Start_Date']));
        $StoreDate = $this->params['Start_Date'];
        $poDate = date('d.m.Y', strtotime($StoreDate));

        $Finalresult = [];
        $tallyresponse = [];

        foreach ($result as $val) {
            //Generate Invoice No For All MOP
            $InvoiceNo =  str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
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
            } elseif ($val['MOP'] === 'CARD' || $val['MOP'] === 'MOBILEPAY') {
                $voucherType = 'Sales&nbsp;' . preg_replace('/[^a-zA-Z0-9 \.,-]/', '', trim($val['ro_name']));
            } elseif ($val['MOP'] === 'ONLINE') {
                $voucherType = 'Sales&nbsp;' . preg_replace('/[^a-zA-Z0-9 \.,-]/', '', trim($val['ro_name']));
            } else {
                $voucherType = ''; // Default case, if needed
            }

            // Set Party Name, Order No, Vehicle No
            if ($val['MOP'] === 'CREDIT') {
                $partyName = $val['site_name'];
                $orderno =  $val['order_no'];
                $vehicleno = $val['Vehicle_No'];
            } elseif ($val['MOP'] === 'CASH') {
                $partyName = $val['Site_Name'] . ' Collection';
                $orderno =  "1";
                $vehicleno = 'CASH SALE';
            } elseif ($val['MOP'] === 'CARD' || $val['MOP'] === 'MOBILEPAY') {
                $partyName = $val['order_no'] . ' ' . $val['ro_name'];
                $orderno =  "1";
                $vehicleno = '';
            } elseif ($val['MOP'] === 'ONLINE') {
                $partyName =  'ONLINE' . ' ' . $val['ro_name'];
                $orderno =  "1";
                $vehicleno = '';
            } else {
                $partyName = ''; // Default case, if needed
                $orderno = '';
                $vehicleno = '';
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
                // 'Site_Id' => $val['Site_Id'],
                'Invoice Date' => $invoiceDate,
                'Invoice No' => $val['Site_Id'] . '/' . $InvoiceNo, //old one 
                'Bill Ref No' => $val['Site_Id'] . '/' . $InvoiceNo,
                'Voucher Type' => $voucherType,
                'Customer Name' => $partyName,
                'B2C Customer Name' => str_replace(' ', '&nbsp;', $val['skuname']),
                'Country' => "",
                'Order No' => $orderno,
                'Order Date' =>  $StoreDate,
                'Sales Ledger' => 'Fuel Retail Sales',
                'Item Name' => $val['Product_Name'],
                'Tax Rate' => 16,
                'Godown' => isset($val['ro_name']) ? $val['ro_name'] . ' Location' : $val['Site_Name'] . ' Location',
                'QTY' => $val['tot_volume'],
                'UOM' =>  "0",
                'Rate' => $val['base_price'],
                'Amount' => $val['amount'],
                'NARRATION' => $val['narration'],
                'Vehical Number' => $vehicleno,
                'Vehical Type'  => "Regular"
                // 'VAT' => $val['vat_amount'],
                // 'Grand_total' => $val['grand_amount'],
                // 'PO_No' => $PoNO,
                // 'PODate' => $poDate,
                // 'TruckNo' => $truckNo,
                // 'Qty.' => $val['tot_volume'],
                // 'Cost_Center' => '', // Assuming this is a key in $val
                // 'TSC_Payable' => '', // Assuming this is a key in $val
                // 'CNT' => '', // Assuming this is a key in $val
                // 'Shift_UDF' => '', // Assuming this is a key in $val
                // 'Currency' => '', // Assuming this is a key in $val
                // 'Customer_Refrence_No' => '', // Assuming this is a key in $val
                // 'D_Note_No' => '', // Assuming this is a key in $val
                // 'Shift' => $val['shift'],
                // 'Payment_Type' => $val['MOP'] //set mop value for further use
            ];
            $tallyresponse[] = $Finalresult;
        }

        // "Invoice Date": "02-06-2025",
        // "Invoice No": "KP02/000001",
        // "Bill Ref No": "KP02/000001",
        // "Voucher Type": "Sales Karan 12miles",
        // "Customer Name": "Karan 12miles Collection", // party name
        // "B2C Customer Name": "Diesel Karan 12miles", 
        // "Country": "zambia",
        // "Order No": "1",
        // "Order Date": "02.06.2025",
        // "Sales Ledger": "Fuel Retail Sales",
        // "Item Name": "Diesel",
        // "Tax Rate": 16,
        // "Godown": "Karan 12miles Location",
        // "QTY": 4504.07,
        // "UOM": "0",
        // "Rate": 21.6552,
        // "Amount": 97536.4124,
        // "Narration": "Shift A - CASH Sale - Diesel-4504.07",
        // "Vehical Number": "CASH SALE",
        // "Vehical Type": "Regular"

        // $TallyPrimeApi = APIHelper::SendDataToTallyPrime($tallyresponse);
        $final['body'] = $tallyresponse;
        $finaljson = json_encode($final);
        $apiHelper = new APIHelper();
        $TallyPrimeApi = $apiHelper->SendDataToTallyPrime($finaljson);
    }
}
