<?php

namespace App\ORM_Model\InvoiceData\Methods;

use App\ORM_Model\InvoiceData\Invoice_Data;
use App\ORM_Model\ORM_Base\BaseRepository;
use Illuminate\Support\Facades\DB;

class InvoiceDataRepo extends BaseRepository implements InvoiceDataInterface
{
    public function __construct(Invoice_Data $invoince_Data)
    {
        parent::__construct($invoince_Data);
        $this->table = $invoince_Data;
    }
    private function SaveDetails(array $params): bool
    {
        return $this->InsertRecord($params);
    }
    private function UpdateDetails(array $params): bool
    {
        $transactions = $this->FindOrFail($params['id']);
        return $this->UpdateRecord($params, $transactions['id']);
    }
    public function FindInvoiceById($sid, $invoice_no, &$issuccess): array
    {
        try {
            $where = [
                'Sid' => $sid,
                'Invoice_No' => $invoice_no
            ];
            $invoice = $this->Find($where);
            if ($invoice == null) {
                return [];
            } else {
                return $invoice;
            }
        } catch (InvoiceDataExceptions $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return [];
        }
    }

    public function UpdateInvoice(array $params): bool
    {
        try {
            $data['id'] = $params['id'];

            if (array_key_exists('Sid', $params)) {
                $data['Sid'] = $params['Sid'];
            }
            if (array_key_exists('RO_Code', $params)) {
                $data['Site_Id'] = $params['RO_Code'];
            }
            if (array_key_exists('Invoice_No', $params)) {
                $data['Invoice_No'] = $params['Invoice_No'];
            }
            if (array_key_exists('Invoice_Date', $params)) {
                $data['Invoice_Generate_Date'] = $params['Invoice_Date'];
            }
            if (array_key_exists('Para1', $params)) {
                $data['Para1'] = $params['Para1']; // Product Name
            }
            if (array_key_exists('Para2', $params)) {
                $data['Para2'] = $params['Para2']; // petrol quantity
            }
            if (array_key_exists('Para3', $params)) {
                $data['Para3'] = $params['Para3']; //Transapoter name 
            }
            if (array_key_exists('Para4', $params)) {
                $data['Para4'] = $params['Para4']; //Driver Name
            }
            if (array_key_exists('Para5', $params)) {
                $data['Para5'] = $params['Para5']; //Truck No
            }
            if (array_key_exists('Receive_Date', $params)) {
                $data['Receive_Date'] = $params['Receive_Date'];
            }

            // For FCC Ack -
            if (array_key_exists('FCC_Receive_Date', $params)) {
                $data['FCC_Receive_Date'] = $params['FCC_Receive_Date'];
            }
            if (array_key_exists('FCC_Ack', $params)) {
                $data['FCC_Ack'] = $params['FCC_Ack'];
            }
            return $this->UpdateDetails($data);
        } catch (InvoiceDataExceptions $ex) {
            $this->StoreException($ex);
            return false;
        }
    }

    public function SaveInvoice(array $params): bool
    {
        try {
            $data['Sid'] = $params['Sid'];
            if (array_key_exists('RO_Code', $params)) {
                $data['Site_Id'] = $params['RO_Code'];
            }
            if (array_key_exists('Invoice_No', $params)) {
                $data['Invoice_No'] = $params['Invoice_No'];
            }
            if (array_key_exists('Invoice_Date', $params)) {
                $data['Invoice_Generate_Date'] = $params['Invoice_Date'];
            }
            if (array_key_exists('Para1', $params)) {
                $data['Para1'] = $params['Para1']; // diesel quantity
            }
            if (array_key_exists('Para2', $params)) {
                $data['Para2'] = $params['Para2']; // petrol quantity
            }
            if (array_key_exists('Para3', $params)) {
                $data['Para3'] = $params['Para3']; //Transapoter name 
            }
            if (array_key_exists('Para4', $params)) {
                $data['Para4'] = $params['Para4']; //Driver Name
            }
            if (array_key_exists('Para5', $params)) {
                $data['Para5'] = $params['Para5']; //Truck No
            }
            if (array_key_exists('Receive_Date', $params)) {
                $data['Receive_Date'] = $params['Receive_Date'];
            }
            if (array_key_exists('Supply_Point', $params)) {
                $data['Supply_Point'] = $params['Supply_Point'];
            }
            if (array_key_exists('extra', $params)) {
                $data['extra'] = $params['extra'];
            }

            return $this->SaveDetails($data);
        } catch (InvoiceDataExceptions $ex) {
            $this->StoreException($ex);
            return false;
        }
    }

    public function GetInvoiceDataBySite($data, &$issuccess): array
    {
        try {
            $invoice = $this->table::where('Sid', $data['Sid'])
                ->where('FCC_Ack', 0)
                // ->where('Para1', $data['Pro_Name'])
                ->where('Para1', 'ILIKE', '%' . $data['Pro_Name'] . '%')
                ->select([
                    'id as Invoice_Id',
                    'Invoice_No',
                    'Para2 as Product_Quantity',
                    'Invoice_Generate_Date',
                    DB::raw("CONCAT(\"Invoice_No\", ' | ', \"Para2\") as InvoiceNoQty")
                ])
                ->distinct()
                ->get();

            if ($invoice == null) {
                return [];
            } else {
                return $invoice->toArray();
            }
        } catch (InvoiceDataExceptions $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return [];
        }
    }

    public function SaveGoodsReceiptData($params, &$issaved): bool
    {
        try {

            $data['Sid'] = $params['Sid'];
            if (array_key_exists('Site_Id', $params)) {
                $data['Site_Id'] = $params['Site_Id'];
            }
            if (array_key_exists('Dnote', $params)) {
                $data['Invoice_No'] = $params['Dnote'];
            }
            if (array_key_exists('Invoice_Generate_Date', $params)) {
                $data['Invoice_Generate_Date'] = $params['Invoice_Generate_Date'];
            }
            if (array_key_exists('Product', $params)) {
                $data['Para1'] = $params['Product'];
            }
            if (array_key_exists('Quantity', $params)) {
                $data['Para2'] = $params['Quantity'];
            }
            if (array_key_exists('Transporter', $params)) {
                $data['Para3'] = $params['Transporter'];
            }
            if (array_key_exists('Driver', $params)) {
                $data['Para4'] = $params['Driver'];
            }
            if (array_key_exists('TruckNumber', $params)) {
                $data['Para5'] = $params['TruckNumber'];
            }
            if (array_key_exists('LoadedPort', $params)) {
                $data['Supply_Point'] = $params['LoadedPort'];
            }
            if (array_key_exists('FCC_Ack', $params)) {
                $data['FCC_Ack'] = $params['FCC_Ack'];
            }
            // if (array_key_exists('Product', $params)) {
            //     $product = $params['Product'];
            //     if ($product === 'Petrol') {
            //         $data['Para2'] = $params['Quantity'];
            //     } elseif ($product === 'Diesel') {
            //         $data['Para1'] = $params['Quantity'];
            //     }
            // }

            return $this->SaveDetails($data);
        } catch (InvoiceDataExceptions $ex) {
            $issaved = false;
            $this->StoreException($ex);
            return false;
        }
    }

    public function GetGoodsReceiptData($sitelist, &$isfound): array
    {
        try {
            $goodsreceipt = $this->table
                ->select(['Site_Id', 'Invoice_No', 'Invoice_Generate_Date', 'Para1', 'Para2', 'Para3', 'Para4', 'Para5'])
                ->where('FCC_Ack', 0);

            if (is_array($sitelist)) {
                $goodsreceipt = $goodsreceipt->whereIn('Sid', $sitelist);
            }

            $goodsreceipt = $goodsreceipt->get();

            if ($goodsreceipt == null) {
                return [];
            } else {
                return $goodsreceipt->toArray();
            }
        } catch (InvoiceDataExceptions $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }


    //get invoice data by rocode -- API
    public function FindInvoiceByRocode($rocode, &$isfound): ?array
    {
        try {
            $goodsreceipt = $this->table
                ->select([
                    'Site_Id as Site_Id',
                    'Invoice_No as Dnote_No',
                    'Invoice_Generate_Date as Invoice_Date',
                    'Para1 as Product_Name',
                    'Para2 as Product_Quantity',
                    'Para3 as Transporter ',
                    'Para4 as Driver_Name',
                    'Para5 as Truck_Number'
                ])
                ->where('FCC_Ack', 0)
                ->where('Site_Id', $rocode)
                ->get();

            if ($goodsreceipt == null) {
                return [];
            } else {
                return $goodsreceipt->toArray();
            }
        } catch (InvoiceDataExceptions $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //update invoice data set FCC_Ack =1 --- API
    public function UpdateInvoiceData($params, &$issaved): bool
    {
        try {
            $updateData = [
                'FCC_Ack' => 1, // Set FCC_Ack to 1
            ];
            $update = $this->table
                ->where('Site_Id', $params['Site_Id'])
                ->where('Invoice_No', $params['Invoice_No'])
                ->update($updateData);

            if ($update) {
                return true;
            } else {
                return false;
            }
        } catch (InvoiceDataExceptions $ex) {
            $issaved = false;
            $this->StoreException($ex);
            return false;
        }
    }

    //Goods Receipt Data Report
    public function FindInvoiceData($params, bool &$isfound = true): array
    {
        try {
            //OLD QUERY WITHOUT DELIVERYDATA MANUAL 
            // $goodsreceipt = $this->table
            //     ->select([
            //         'Site_Id as Site_Id',
            //         'Invoice_No as Dnote_No',
            //         'Invoice_Generate_Date as Invoice_Date',
            //         'Para1 as Product_Name',
            //         'Para2 as Product_Quantity',
            //         'Para3 as Transporter',
            //         'Para4 as Driver_Name',
            //         'Para5 as Truck_Number',
            //         'FCC_Ack'
            //     ])
            //     ->Where('Site_Id', $params['Site_Id'])
            //     ->whereBetween('Invoice_Generate_Date', [$params['Start_Date'], $params['End_Date']])
            //     ->get();

            $goodsreceipt = DB::table('Invoice_Data as id')
                ->leftJoin('Deliverydata_Manual as ddm', 'id.Invoice_No', '=', 'ddm.Invoice_No');
            if ($params['Site_Id'] != -1) {
                $goodsreceipt = $goodsreceipt->where('id.Site_Id', $params['Site_Id']);
            }

            $goodsreceipt = $goodsreceipt
                ->select([
                    'id.Site_Id as Site_Id',
                    'id.Invoice_No as Dnote_No',
                    'id.Invoice_Generate_Date as Invoice_Date',
                    'id.Para1 as Product_Name',
                    'id.Para2 as Product_Quantity',
                    'id.Para3 as Transporter',
                    'id.Para4 as Driver_Name',
                    'id.Para5 as Truck_Number',
                    'id.FCC_Ack',
                    DB::raw('SUM(ddm."Meter_Offloaded_Qty") as meter_qty'),
                    DB::raw('SUM(ddm."Net_Volume") as net_qty'),
                    DB::raw('SUM(ddm."Invoice_Qty") as dip_qty')
                ])
                ->whereBetween(DB::raw('DATE(id."Invoice_Generate_Date")'), [$params['Start_Date'], $params['End_Date']])
                ->groupBy([
                    'id.Site_Id',
                    'id.Invoice_No',
                    'id.Invoice_Generate_Date',
                    'id.Para1',
                    'id.Para2',
                    'id.Para3',
                    'id.Para4',
                    'id.Para5',
                    'id.FCC_Ack'
                ])
                ->orderby('id.Invoice_Generate_Date', 'DESC')
                ->get();

            if ($goodsreceipt == null) {
                return [];
            } else {
                return $goodsreceipt->toArray();
            }
        } catch (InvoiceDataExceptions $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }
    public function FindInvoiceByProduct($params, bool &$isfound = true): array
    {
        try {
            $receipt = $this->table
                ->select([
                    'id',
                    'Site_Id',
                    'Sid',
                    'Invoice_No',
                    DB::raw("CONCAT(\"Invoice_No\", ' | ', \"Para2\") as InvoiceNoQty"),
                    'Invoice_Generate_Date as Invoice_Date',
                    'Para1 as Product_Name',
                    'Para2 as Product_Quantity',
                    'Para3 as Transporter',
                    'Para4 as Driver_Name',
                    'Para5 as Truck_Number',
                    'Supply_Point as Location_Name'
                ])
                ->Where('Sid', $params['Sid'])
                // ->Where('Para1',$params['Para1'])
                ->where('Para1', 'ILIKE', '%' . $params['Para1'] . '%')
                ->where('FCC_Ack', 0)
                // ->whereBetween('Invoice_Generate_Date', [$params['Start_Date'], $params['End_Date']])
                ->get();

            if ($receipt == null) {
                return [];
            } else {
                return $receipt->toArray();
            }
        } catch (InvoiceDataExceptions $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //get invoice data by dnote no 
    public function GetInvoiceDataByDnoteno(array $params, bool &$isfound =  true): array
    {
        try {
            $receipt = $this->table
                ->select([
                    'Site_Id as Site_Id',
                    'Invoice_No as Dnote_No',
                    'Invoice_Generate_Date as Invoice_Date',
                    'Para1 as Product_Name',
                    'Para2 as Product_Quantity',
                    'Para3 as Transporter',
                    'Para4 as Driver_Name',
                    'Para5 as Truck_Number',
                    'Supply_Point'
                ])
                ->Where('Site_Id', $params['Site_Id'])
                ->where('Invoice_No', $params['Dnote_No'])
                ->where('FCC_Ack', 0)
                ->get();


            if ($receipt == null) {
                return [];
            } else {
                return $receipt->toArray();
            }
        } catch (InvoiceDataExceptions $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    // Find InvoiceNo(DenoteNo) to For GoodReceipt
    public function FindDenoteNo($DenoteNo, bool &$isfound = true): bool
    {
        try {
            $exist = $this->table
                ->where('Invoice_No', $DenoteNo)
                ->exists();

            return $exist;
        } catch (InvoiceDataExceptions $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return false;
        }
    }

    //Offloading summary in daily sales report
    public function FindOffloadingsummary($params, bool &$isfound = true): array
    {
        try {
            $goodsreceipt = DB::table('Invoice_Data as id')
                ->select([
                    'id.Invoice_No as Dnote_No',
                    'id.Para1 as Product_Name',
                    'id.Para2 as Product_Quantity',
                    'id.Para3 as Transporter',
                    'id.Para4 as Driver_Name',
                    'id.Para5 as Truck_Number',
                    'id.FCC_Ack',
                    DB::raw('SUM(ddm."Meter_Offloaded_Qty") as meter_qty'),
                    DB::raw('SUM(ddm."Net_Volume") as net_qty'),
                    DB::raw('SUM(ddm."Invoice_Qty") as dip_qty')
                ])
                ->Join('Deliverydata_Manual as ddm', 'id.Invoice_No', '=', 'ddm.Invoice_No')
                ->where('id.Site_Id', $params['Site_Id'])
                ->whereBetween(DB::raw('ddm."Sys_Gen_Time"'), [$params['Start_Date'], $params['End_Date']])
                ->groupBy([
                    'id.Invoice_No',
                    'ddm.Sys_Gen_Time',
                    'id.Para1',
                    'id.Para2',
                    'id.Para3',
                    'id.Para4',
                    'id.Para5',
                    'id.FCC_Ack'
                ])
                ->orderby('ddm.Sys_Gen_Time', 'DESC')
                ->get();


            if ($goodsreceipt == null) {
                return [];
            } else {
                return $goodsreceipt->toArray();
            }
        } catch (InvoiceDataExceptions $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    // public function FindStockInSite(): array
    // {
    //     try {
    //         $StockInSite = $this->table
    //             ->selectRaw("(extra->>'Sid_To')::INTEGER AS Sid_To, extra->>'Site_Id_To' AS Site_Id_To, extra->>'Site_Name_To' AS Site_Name_To")
    //             // ->whereRaw("(extra->>'status')::INTEGER = 0")
    //             ->where('FCC_Ack', 0)
    //             ->whereNotNull('extra') // Ensure 'extra' is not null
    //             ->get();

    //         if ($StockInSite->isEmpty()) {
    //             return [];
    //         } else {
    //             return $StockInSite->toArray();
    //         }
    //     } catch (InvoiceDataExceptions $ex) {
    //         $this->StoreException($ex);
    //         return [];
    //     }
    // }

    public function FindStockInSite(): array
    {
        try {
            $StockInSite = $this->table
                ->selectRaw("DISTINCT (extra->>'Sid_To')::INTEGER AS Sid_To, extra->>'Site_Id_To' AS Site_Id_To, extra->>'Site_Name_To' AS Site_Name_To")
                // ->whereRaw("(extra->>'status')::INTEGER = 0")
                ->where('FCC_Ack', 0)
                ->whereNotNull('extra')
                ->get();

            return $StockInSite->isEmpty() ? [] : $StockInSite->toArray();
        } catch (InvoiceDataExceptions $ex) {
            $this->StoreException($ex);
            return [];
        }
    }


    public function GetStockInInvoiceBySite($data, &$issuccess): array
    {
        try {
            $invoice = $this->table::where('Sid', $data['Sid'])
                ->where('FCC_Ack', 0)
                ->whereNotNull('extra') // Ensure 'extra' is not null
                ->where('Para1', 'ILIKE', '%' . $data['Pro_Name'] . '%')
                ->select([
                    'id as Invoice_Id',
                    'Invoice_No',
                    'Para2 as Product_Quantity',
                    'Invoice_Generate_Date',
                    DB::raw("CONCAT(\"Invoice_No\", ' | ', \"Para2\") as InvoiceNoQty")
                ])
                ->distinct()
                ->get();
            if ($invoice == null) {
                return [];
            } else {
                return $invoice->toArray();
            }
        } catch (InvoiceDataExceptions $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return [];
        }
    }
}
