<?php

namespace App\ORM_Model\Transactions\Methods;

use App\ORM_Model\ORM_Base\BaseRepository;
use App\ORM_Model\Transactions\Transactions;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class TransactionsRepo extends BaseRepository implements TransactionsInterface
{
    public function __construct(Transactions $transactions)
    {
        parent::__construct($transactions);
        $this->table = $transactions;
    }

    /**
     * Save and return if isreturn=true else only save
     * @return null|array
     */
    public final function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            $data['Sid'] = $params['Sid'];
            if (array_key_exists('Site_Id', $params)) {
                $data['Site_Id'] = $params['Site_Id'];
            }
            if (array_key_exists('Transaction_Id', $params)) {
                $data['Transaction_Id'] = $params['Transaction_Id'];
            }
            if (array_key_exists('Transaction_Date', $params)) {
                $data['Transaction_Date'] = $params['Transaction_Date'];
            }
            if (array_key_exists('Pump_Id', $params)) {   ///
                $data['Pump_Id'] = $params['Pump_Id'];
            }
            if (array_key_exists('Pump_No', $params)) {
                $data['Pump_No'] = $params['Pump_No'];
            }
            if (array_key_exists('Nozzle_No', $params)) {
                $data['Nozzle_No'] = $params['Nozzle_No'];
            }
            if (array_key_exists('Product_Name', $params)) {
                // $data['Product_Name'] = $params['Product_Name'];
                if ($params['Product_Name'] == 'HSD' || $params['Product_Name'] == 'DIESEL') {
                    $data['Product_Name'] = 'Diesel';
                } else if ($params['Product_Name'] == 'MS' || $params['Product_Name'] == 'PETROL') {
                    $data['Product_Name'] = 'Petrol';
                } else {
                    $data['Product_Name'] = $params['Product_Name'];
                }
            }
            if (array_key_exists('Unit_Price', $params)) {
                $data['Unit_Price'] = $params['Unit_Price'];
            }
            if (array_key_exists('Volume', $params)) {
                $data['Volume'] = $params['Volume'];
            }
            if (array_key_exists('Amount', $params)) {
                $data['Amount'] = $params['Amount'];
            }
            if (array_key_exists('Start_Totalizer', $params)) {
                $data['Start_Totalizer'] = $params['Start_Totalizer'];
            }
            if (array_key_exists('End_Totalizer', $params)) {
                $data['End_Totalizer'] = $params['End_Totalizer'];
            }
            if (array_key_exists('MOP', $params)) {
                // $data['MOP'] = strtoupper($params['MOP']);
                if ($params['MOP'] == 'PREPAID') {
                    $data['MOP'] = 'CREDIT';
                } else {
                    $data['MOP'] = strtoupper($params['MOP']);
                }
            }
            if (array_key_exists('Card_No', $params)) {
                $data['Card_No'] = $params['Card_No'];
            }
            if (array_key_exists('Carrier_Id', $params)) {
                $data['Carrier_Id'] = $params['Carrier_Id'];
            }
            if (array_key_exists('Receipt', $params)) {
                $data['Receipt'] = $params['Receipt'];
            }
            if (array_key_exists('DSM_No', $params)) {  //
                $data['DSM_No'] = $params['DSM_No'];
            }
            if (array_key_exists('Remark', $params)) {
                $data['Remark'] = $params['Remark'];
            }
            if (array_key_exists('Send_SMS', $params)) {  ///
                $data['Send_SMS'] = $params['Send_SMS'];
            }
            if (array_key_exists('Preset_Type', $params)) {
                $data['Preset_Type'] = $params['Preset_Type'];
            }
            if (array_key_exists('Preset_Value', $params)) {
                $data['Preset_Value'] = $params['Preset_Value'];
            }
            if (array_key_exists('Clear_Time', $params)) {
                $data['Clear_Time'] = $params['Clear_Time'];
            }
            if (array_key_exists('Vehicle_No', $params)) {
                $data['Vehicle_No'] = $params['Vehicle_No'];
            }
            if (array_key_exists('Depo_No', $params)) { //(Credit=> Order No)( Card=>machine type(FNB,TING))
                $data['Depo_No'] = $params['Depo_No'];
            }
            if (array_key_exists('Driver_Id', $params)) { //Driver Name
                $data['Driver_Id'] = $params['Driver_Id'];
            }
            if (array_key_exists('Route_Id', $params)) { //Cust. No
                $data['Route_Id'] = $params['Route_Id'];
            }
            if (array_key_exists('Route_Id2', $params)) { //DSM Name
                $data['Route_Id2'] = $params['Route_Id2'];
            }
            if (array_key_exists('Route_Id3', $params)) { //Cust. Name
                $data['Route_Id3'] = $params['Route_Id3'];
            }
            if (array_key_exists('Tag_Id', $params)) { //Tag No
                $data['Tag_Id'] = $params['Tag_Id'];
            }
            if (array_key_exists('Odometer', $params)) { //Order Qty
                $data['Odometer'] = $params['Odometer'];
            }
            if (array_key_exists('TotalRouteKm', $params)) {
                $data['TotalRouteKm'] = $params['TotalRouteKm'];
            }
            if (array_key_exists('Previous_Odometer', $params)) {
                $data['Previous_Odometer'] = $params['Previous_Odometer'];
            }
            if (array_key_exists('Mobile_No', $params)) {
                $data['Mobile_No'] = $params['Mobile_No'];
            }
            if (array_key_exists('Vat_Amount', $params)) {
                $data['Vat_Amount'] = $params['Vat_Amount'];
            }
            if (array_key_exists('Sale_Tax', $params)) {
                $data['Sale_Tax'] = $params['Sale_Tax'];
            }
            if (array_key_exists('Pure_Volume', $params)) {
                $data['Pure_Volume'] = $params['Pure_Volume'];
            }
            if (array_key_exists('_2TVolume', $params)) {
                $data['2T_Volume'] = $params['_2TVolume'];
            }
            if (array_key_exists('Printer_No', $params)) {
                $data['Printer_No'] = $params['Printer_No'];
            }
            if (array_key_exists('Vehicle_Type', $params)) {
                $data['Vehicle_Type'] = $params['Vehicle_Type'];
            }
            if (array_key_exists('Tank_No', $params)) {   ///
                $data['Tank_No'] = $params['Tank_No'];
            }
            if (array_key_exists('MOP_Data1', $params)) {
                $data['MOP_Para1'] = $params['MOP_Data1'];
            }
            if (array_key_exists('MOP_Data2', $params)) {
                $data['MOP_Para2'] = $params['MOP_Data2'];
            }
            if (array_key_exists('MOP_Data3', $params)) {
                $data['MOP_Para3'] = $params['MOP_Data3'];
            }
            if (array_key_exists('MOP_Data4', $params)) {
                $data['MOP_Para4'] = $params['MOP_Data4'];
            }
            if (array_key_exists('MOP_Data5', $params)) {
                $data['MOP_Para5'] = $params['MOP_Data5'];
            }
            if (array_key_exists('MOP_Data6', $params)) {
                $data['MOP_Para6'] = $params['MOP_Data6'];
            }
            if (array_key_exists('Start_Time', $params)) {
                $data['Start_Time'] = $params['Start_Time'];
            }
            if (array_key_exists('Discount_Scheme', $params)) {
                $data['Discount_Schema'] = $params['Discount_Scheme'];
            }
            if (array_key_exists('Discount_Type', $params)) {
                $data['Discount_Type'] = $params['Discount_Type'];
            }
            if (array_key_exists('Discount_Name', $params)) {
                $data['Discount_Name'] = $params['Discount_Name'];
            }
            if (array_key_exists('Discount_Value', $params)) {
                $data['Discount_Value'] = $params['Discount_Value'];
            }
            if (array_key_exists('SummaryDate', $params)) {
                $data['SummaryDate'] = $params['SummaryDate'];
            }
            if (array_key_exists('Shift_Id', $params)) {
                $data['Shift_Id'] = $params['Shift_Id'];
            }
            if (array_key_exists('isShiftVerified', $params)) {
                $data['isShiftVerified'] = $params['isShiftVerified'];
            }
            $data['ReceivedDate'] = date('Y-m-d H:i:s');

            if ($isreturn) {
                $records = $this->CreateRecord($data, $issaved);
                if (!$issaved) {
                    throw new Exception("Exception thrown : " . static::class . " Model Save (Create Record) failed");
                } else {
                    return $records;
                }
            } else {
                $issaved = $this->InsertRecord($data);
                if (!$issaved) {
                    throw new Exception("Exception thrown : " . static::class . " Model Save (Insert Record) failed");
                }
                return null;
            }
        } catch (Exception $ex) {
            $issaved = false;
            $this->WriteModelException($ex);
            return null;
        }
    }

    /**
     * Update and return if isreturn=true else only save
     * @return null|array
     */
    public final function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            $data['Sid'] = $params['Sid'];
            if (array_key_exists('Site_Id', $params)) {
                $data['Site_Id'] = $params['Site_Id'];
            }
            if (array_key_exists('Transaction_Id', $params)) {
                $data['Transaction_Id'] = $params['Transaction_Id'];
            }
            if (array_key_exists('Transaction_Date', $params)) {
                $data['Transaction_Date'] = $params['Transaction_Date'];
            }
            if (array_key_exists('Pump_Id', $params)) {   ///
                $data['Pump_Id'] = $params['Pump_Id'];
            }
            if (array_key_exists('Pump_No', $params)) {
                $data['Pump_No'] = $params['Pump_No'];
            }
            if (array_key_exists('Nozzle_No', $params)) {
                $data['Nozzle_No'] = $params['Nozzle_No'];
            }
            if (array_key_exists('Product_Name', $params)) {
                // $data['Product_Name'] = $params['Product_Name'];
                if ($params['Product_Name'] == 'HSD' || $params['Product_Name'] == 'DIESEL') {
                    $data['Product_Name'] = 'Diesel';
                } else if ($params['Product_Name'] == 'MS' || $params['Product_Name'] == 'PETROL') {
                    $data['Product_Name'] = 'Petrol';
                } else {
                    $data['Product_Name'] = $params['Product_Name'];
                }
            }
            if (array_key_exists('Unit_Price', $params)) {
                $data['Unit_Price'] = $params['Unit_Price'];
            }
            if (array_key_exists('Volume', $params)) {
                $data['Volume'] = $params['Volume'];
            }
            if (array_key_exists('Amount', $params)) {
                $data['Amount'] = $params['Amount'];
            }
            if (array_key_exists('Start_Totalizer', $params)) {
                $data['Start_Totalizer'] = $params['Start_Totalizer'];
            }
            if (array_key_exists('End_Totalizer', $params)) {
                $data['End_Totalizer'] = $params['End_Totalizer'];
            }
            if (array_key_exists('MOP', $params)) {
                // $data['MOP'] = strtoupper($params['MOP']);
                if ($params['MOP'] == 'PREPAID') {
                    $data['MOP'] = 'CREDIT';
                } else {
                    $data['MOP'] = strtoupper($params['MOP']);
                }
            }
            if (array_key_exists('Card_No', $params)) {
                $data['Card_No'] = $params['Card_No'];
            }
            if (array_key_exists('Carrier_Id', $params)) {
                $data['Carrier_Id'] = $params['Carrier_Id'];
            }
            if (array_key_exists('Receipt', $params)) {
                $data['Receipt'] = $params['Receipt'];
            }
            if (array_key_exists('DSM_No', $params)) {
                $data['DSM_No'] = $params['DSM_No'];
            }
            if (array_key_exists('Remark', $params)) {
                $data['Remark'] = $params['Remark'];
            }
            if (array_key_exists('Send_SMS', $params)) {
                $data['Send_SMS'] = $params['Send_SMS'];
            }
            if (array_key_exists('Preset_Type', $params)) {
                $data['Preset_Type'] = $params['Preset_Type'];
            }
            if (array_key_exists('Preset_Value', $params)) {
                $data['Preset_Value'] = $params['Preset_Value'];
            }
            if (array_key_exists('Clear_Time', $params)) {
                $data['Clear_Time'] = $params['Clear_Time'];
            }
            if (array_key_exists('Vehicle_No', $params)) {
                $data['Vehicle_No'] = $params['Vehicle_No'];
            }
            if (array_key_exists('Depo_No', $params)) { //(Credit=>Order No )(Card=>machine type(FNB,TING))
                $data['Depo_No'] = $params['Depo_No'];
            }
            if (array_key_exists('Driver_Id', $params)) { //Driver Name
                $data['Driver_Id'] = $params['Driver_Id'];
            }
            if (array_key_exists('Route_Id', $params)) { //Cust. No
                $data['Route_Id'] = $params['Route_Id'];
            }
            if (array_key_exists('Route_Id2', $params)) { //DSM Name
                $data['Route_Id2'] = $params['Route_Id2'];
            }
            if (array_key_exists('Route_Id3', $params)) { //Cust. Name
                $data['Route_Id3'] = $params['Route_Id3'];
            }
            if (array_key_exists('Tag_Id', $params)) { //Tag No
                $data['Tag_Id'] = $params['Tag_Id'];
            }
            if (array_key_exists('Odometer', $params)) { //Order Qty
                $data['Odometer'] = $params['Odometer'];
            }
            if (array_key_exists('TotalRouteKm', $params)) {
                $data['TotalRouteKm'] = $params['TotalRouteKm'];
            }
            if (array_key_exists('Previous_Odometer', $params)) {
                $data['Previous_Odometer'] = $params['Previous_Odometer'];
            }
            if (array_key_exists('Mobile_No', $params)) {
                $data['Mobile_No'] = $params['Mobile_No'];
            }
            if (array_key_exists('Vat_Amount', $params)) {
                $data['Vat_Amount'] = $params['Vat_Amount'];
            }
            if (array_key_exists('Sale_Tax', $params)) {
                $data['Sale_Tax'] = $params['Sale_Tax'];
            }
            if (array_key_exists('Pure_Volume', $params)) {
                $data['Pure_Volume'] = $params['Pure_Volume'];
            }
            if (array_key_exists('_2TVolume', $params)) {
                $data['2T_Volume'] = $params['_2TVolume'];
            }
            if (array_key_exists('Printer_No', $params)) {
                $data['Printer_No'] = $params['Printer_No'];
            }
            if (array_key_exists('Vehicle_Type', $params)) {
                $data['Vehicle_Type'] = $params['Vehicle_Type'];
            }
            if (array_key_exists('Tank_No', $params)) {   ///
                $data['Tank_No'] = $params['Tank_No'];
            }
            if (array_key_exists('MOP_Data1', $params)) {
                $data['MOP_Para1'] = $params['MOP_Data1'];
            }
            if (array_key_exists('MOP_Data2', $params)) {
                $data['MOP_Para2'] = $params['MOP_Data2'];
            }
            if (array_key_exists('MOP_Data3', $params)) {
                $data['MOP_Para3'] = $params['MOP_Data3'];
            }
            if (array_key_exists('MOP_Data4', $params)) {
                $data['MOP_Para4'] = $params['MOP_Data4'];
            }
            if (array_key_exists('MOP_Data5', $params)) {
                $data['MOP_Para5'] = $params['MOP_Data5'];
            }
            if (array_key_exists('MOP_Data6', $params)) {
                $data['MOP_Para6'] = $params['MOP_Data6'];
            }
            if (array_key_exists('Start_Time', $params)) {
                $data['Start_Time'] = $params['Start_Time'];
            }
            if (array_key_exists('Discount_Scheme', $params)) {
                $data['Discount_Schema'] = $params['Discount_Scheme'];
            }
            if (array_key_exists('Discount_Type', $params)) {
                $data['Discount_Type'] = $params['Discount_Type'];
            }
            if (array_key_exists('Discount_Name', $params)) {
                $data['Discount_Name'] = $params['Discount_Name'];
            }
            if (array_key_exists('Discount_Value', $params)) {
                $data['Discount_Value'] = $params['Discount_Value'];
            }
            if (array_key_exists('SummaryDate', $params)) {
                $data['SummaryDate'] = $params['SummaryDate'];
            }
            if (array_key_exists('Shift_Id', $params)) {
                $data['Shift_Id'] = $params['Shift_Id'];
            }
            if (array_key_exists('isShiftVerified', $params)) {
                $data['isShiftVerified'] = $params['isShiftVerified'];
            }
            $data['Start_Time'] = date('Y-m-d H:i:s'); //When update query call set current date in start_Time
            // $data['ReceivedDate'] = date('Y-m-d H:i:s');  //Temp close to validate 

            if ($isreturn) {
                $records = $this->UpdateTapRecord($data, $primarykey, $issaved);
                if (!$issaved && $records === null) {
                    throw new Exception("Exception thrown : " . static::class . " Model Update (Update Tap Record) failed");
                } else {
                    return $records;
                }
            } else {
                $issaved = $this->UpdateRecord($data, $primarykey);
                if (!$issaved) {
                    throw new Exception("Exception thrown : " . static::class . " Model Update (Update Record) failed");
                }
                return null;
            }
        } catch (Exception $ex) {
            $issaved = false;
            $this->WriteModelException($ex);
            return null;
        }
    }

    /**
     * Getting all records
     * @return null|array
     */
    public final function Select(bool &$isfound = true): ?array
    {
        try {
            $records = $this->Get($isfound);
            if ($records === null) {
                return null;
            } else {
                return $records;
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return null;
        }
    }

    /**
     * Search record with any arguments
     * @return null|array
     */
    public function FindByArgument($data, bool &$isfound = true): array
    {
        try {
            // $records = $this->FindBy($data);
            $records = $this->table->where($data)
                ->get([
                    'Site_Id',
                    'Transaction_Id',
                    'Transaction_Date',
                    'Pump_No',
                    'Nozzle_No',
                    'Tank_No',
                    'Product_Name',
                    'Unit_Price',
                    'Volume',
                    'Amount',
                    'Start_Totalizer',
                    'End_Totalizer',
                    'MOP',
                    'DSM_No',
                    'Preset_Type',
                    'Preset_Value',
                    'Vehicle_No',
                    'Depo_No',
                    'Driver_Id',
                    'Route_Id',
                    'Tag_Id',
                    'Odometer',
                    'Mobile_No',
                    'Vat_Amount',
                    'Sale_Tax',
                    'Vehicle_Type'
                ])->toArray();
            if ($records == null) {
                return [];
            } else {
                return $records;
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    /**
     * Search First record with any arguments
     * @return null|array
     */
    public function FindFirstByArgument($data, bool &$isfound = true): array
    {
        try {
            $records = $this->FindFirst($data);
            if ($records == null) {
                return [];
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    public function FindTxnByDate($params, bool &$isfound = true): array
    {
        try {
            $openTime = is_array($params['Shift_Id']) ? $params['Shift_Id']['Open_Time'] : '';
            $closeTime = is_array($params['Shift_Id']) ? $params['Shift_Id']['Close_Time'] : '';
            $list = $this->table->whereBetween('Transaction_Date', [$openTime, $closeTime])
                ->where('Volume', '!=', 0);
            if (array_key_exists('Sid', $params)) {
                $list = $list->where('Sid', $params['Sid']);
            }
            if ($params['MOP'] !== null) {
                $list = $list->where('MOP', strtoupper($params['MOP']));
            }
            $list = $list->orderBy('Transaction_Date', 'Desc')
                ->paginate(1000, [
                    'Site_Id',
                    'Transaction_Id',
                    'Transaction_Date',
                    'Pump_No',
                    'Nozzle_No',
                    'Product_Name',
                    'Unit_Price',
                    'MOP',
                    'Amount',
                    'Volume',
                    'Vat_Amount',
                    'Start_Totalizer',
                    'End_Totalizer',
                    'Vehicle_No',
                    'Mobile_No',
                    'ReceivedDate',
                    'Depo_No',          //Order No
                    'Driver_Id',        //Driver Name
                    'Route_Id',         //Cust. No
                    'Route_Id2',        //DSM Name
                    'Route_Id3',        //Cust. Name
                    'Tag_Id',           //Tag No
                    'Odometer',         //Order Qty
                ]);

            if ($list == null) {
                return [];
            } else {
                //This is for Temp Until Change in  Transaction API
                // Convert the paginated results to an array
                $results = $list->toArray();
                // Iterate through the data and map Product_Name values
                foreach ($results['data'] as &$item) {
                    if ($item['Product_Name'] === 'MS') {
                        $item['Product_Name'] = 'PETROL';
                    } elseif ($item['Product_Name'] === 'HSD') {
                        $item['Product_Name'] = 'DIESEL';
                    }
                }
                // Return the modified results
                return $results;
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }

    public function GetTransactionsForDailySales(array $params, array $sid): array
    {
        try {
            $list = $this->table->whereIn('Sid', $sid)
                ->whereBetween('Transaction_Date', [$params['Open_Time'], $params['Close_Time']])
                ->orderby('Pump_No', 'Asc')
                ->orderby('Nozzle_No', 'Asc')
                ->get([
                    'Transaction_Date',
                    'Product_Name',
                    'Volume',
                    'Pump_No',
                    'Nozzle_No'
                ]);
            if ($list == null) {
                return [];
            } else {
                return $list->toArray();
            }
        } catch (Exception $e) {
            // $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }

    public function GetSalesSummary(array $datetime): array
    {
        try {
            $transaction = $this->table->whereBetween('Transaction_Date', [$datetime['Start_Date'], $datetime['End_Date']]);
            // if (is_array($sitelist)) {
            //     $transaction = $transaction->whereIn('Sid', $sitelist);
            // }
            $transaction = $transaction->selectRaw('"Sid", sum("Amount") as total_revenue, sum("Volume") as total_sale')->groupBy('Sid')->get();
            if ($transaction == null) {
                return [];
            } else {
                return $transaction->toArray();
            }
        } catch (TransactionsException $ex) {
            $this->StoreException($ex);
            return [];
        }
    }

    public function GetTransactionTotalForDashboard($sitelist, &$issuccess): array
    {
        try {
            $transaction = $this->table->Where('MOP', '!=', 'PUMPTEST')
                ->selectRaw('sum("Amount") as Total_Revenue, sum("Volume") as Total_Sale');
            if (is_array($sitelist)) {
                $transaction = $transaction->whereIn('Sid', $sitelist);
            }
            $transaction = $transaction->first();
            if ($transaction == null) {
                return [];
            } else {
                return $transaction->toArray();
            }
        } catch (TransactionsException $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return [];
        }
    }

    public function GetTransactionSumlastWeekForDashboard($sitelist,  &$issuccess): array
    {
        try {
            // SELECT date("Transaction_Date") as Transaction_Date, sum("Volume") AS volume
            // FROM  "Transactions" WHERE "Transaction_Date" BETWEEN '2022-04-10 00:00:00' and '2022-04-16 00:00:00'
            // GROUP BY 1;
            $start_date = date('Y-m-d 00:00:01', strtotime('-7 days'));
            // $end_date = date('Y-m-d 23:59:59', strtotime('-1 days'));
            $end_date = date('Y-m-d H:i:s');
            $txn = $this->table->whereBetween('Transaction_Date', [$start_date, $end_date])
                ->groupByRaw('date("Transaction_Date")')
                ->orderByRaw('date("Transaction_Date")')
                ->selectRaw(
                    'date("Transaction_Date") as Transaction_Date,
                    sum("Volume") as Volume'
                );
            if (is_array($sitelist)) {
                $txn = $txn->whereIn('Sid', $sitelist);
            }
            $txn = $txn->get();

            if ($txn == null) {
                return [];
            } else {
                return $txn->toArray();
            }
        } catch (TransactionsException $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return [];
        }
    }

    public function GetTxnCountBucket($sitelist, bool &$isfound = true): array
    {
        try {
            $lessthan5 = $this->table::where('Volume', '<', 5);
            if (is_array($sitelist)) {
                $lessthan5 = $lessthan5->whereIn('Sid', $sitelist);
            }
            $lessthan5 = $lessthan5->count();

            $greatert5lesst10 = $this->table::where('Volume', '>=', 5)->where('Volume', '<', 10);
            if (is_array($sitelist)) {
                $greatert5lesst10 = $greatert5lesst10->whereIn('Sid', $sitelist);
            }
            $greatert5lesst10 = $greatert5lesst10->count();

            $greatert10lesst30 = $this->table::where('Volume', '>=', 10)->where('Volume', '<', 30);
            if (is_array($sitelist)) {
                $greatert10lesst30 = $greatert10lesst30->whereIn('Sid', $sitelist);
            }
            $greatert10lesst30 = $greatert10lesst30->count();

            $greatert30lesst50 = $this->table::where('Volume', '>=', 30)->where('Volume', '<', 50);
            if (is_array($sitelist)) {
                $greatert30lesst50 = $greatert30lesst50->whereIn('Sid', $sitelist);
            }
            $greatert30lesst50 = $greatert30lesst50->count();

            $greatert50lesst100 = $this->table::where('Volume', '>=', 50)->where('Volume', '<', 100);
            if (is_array($sitelist)) {
                $greatert50lesst100 = $greatert50lesst100->whereIn('Sid', $sitelist);
            }
            $greatert50lesst100 = $greatert50lesst100->count();

            $greaterthan100 = $this->table::where('Volume', '>=', 100);
            if (is_array($sitelist)) {
                $greaterthan100 = $greaterthan100->whereIn('Sid', $sitelist);
            }
            $greaterthan100 = $greaterthan100->count();
            $result = [
                '<5 ltrs' => $lessthan5,
                '>=5 ltrs - <10 ltrs' => $greatert5lesst10,
                '>=10 ltrs - <30 ltrs' => $greatert10lesst30,
                '>=30 ltrs - <50 ltrs' => $greatert30lesst50,
                '>=50 ltrs - <100 ltrs' => $greatert50lesst100,
                '>=100 ltrs' => $greaterthan100,
            ];
            if ($result == null) {
                return [];
            } else {
                return $result;
            }
        } catch (TransactionsException $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    // Get last 6 month transaction sale monthwise -

    //    SELECT TO_CHAR(DATE_TRUNC('month', "Transaction_Date"), 'Month - YYYY')  AS  txn_month,
    //    SUM("Volume") as Volume
    //    FROM "Transactions" where date("Transaction_Date") >  CURRENT_DATE - INTERVAL '6 months'
    //    GROUP BY DATE_TRUNC('month',"Transaction_Date");

    public function GetMonthlySale($sitelist, bool &$isfound = true): array
    {
        try {
            $txn = $this->table::where('Transaction_Date', '>', DATE_SUB(now(), date_interval_create_from_date_string("6 months")))
                ->groupByRaw('DATE_TRUNC(' . "'month'" . ', "Transaction_Date")')
                ->orderByRaw('DATE_TRUNC(' . "'month'" . ', "Transaction_Date")')
                ->selectRaw('TO_CHAR(DATE_TRUNC(' . "'month'" . ', "Transaction_Date"), ' . "'Month - YYYY'" . ')  AS  txn_month, SUM("Volume") as Volume');
            if (is_array($sitelist)) {
                $txn = $txn->whereIn('Sid', $sitelist);
            }
            $txn = $txn->get();
            if ($txn == null) {
                return [];
            } else {
                return $txn->toArray();
            }
        } catch (TransactionsException $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    public function GetTransactionForReconcilation(array $params = []): array
    {
        try {
            $fromdate = date('Y-m-d H:i:s', strtotime($params['Start_Shift']));
            $todate = date('Y-m-d H:i:s', strtotime($params['End_Shift']));
            $list = $this->table->whereBetween('Transaction_Date', [$fromdate, $todate]);
            if (array_key_exists('Site_Id', $params) || array_key_exists('Sid', $params)) {
                $list = $list->where('Sid', $params['Sid']);
            }
            $list = $list->where('MOP', '!=', 7)->where('MOP', '!=', 'PUMPTEST')
                //->where('MOP', '!=', 'STOCK')
                ->where('Volume', '!=', '0')
                ->select([
                    'Transaction_Date',
                    'Volume',
                    'Tank_No',
                    'Product_Name',
                ])
                // ->orderBy('Transaction_Date', 'Desc')
                ->get();
            return $list->toArray();
        } catch (TransactionsException $ex) {
            $this->StoreException($ex);
            return [];
        }
    }

    // SELECT "Transactions"."Site_Id", "Transactions"."Transaction_Date" as txn_day, SUM("Volume") as total_volume,
    // ROUND(COALESCE(SUM(CASE WHEN "Transactions"."Site_Id" = "Transactions"."Depo_No" THEN "Volume" ELSE 0 END),0),2) AS home_depo_volume,
    // ROUND(COALESCE(SUM(CASE WHEN "Transactions"."Site_Id" != "Transactions"."Depo_No" THEN "Volume" ELSE 0 END),0),2) AS other_depo_volume
    // FROM "Transactions" INNER JOIN "Site_List"
    // ON "Site_List".id = "Transactions"."Sid" WHERE "Transactions"."Transaction_Date" BETWEEN '2022-01-01 00:00:00' AND '2022-05-05 00:00:00'
    // AND "Site_List"."District_Id" = 6 GROUP BY "Transactions"."Site_Id", txn_day;
    public function GetDivisionwiseIssue(array $params, $sitelist, bool &$isfound = true): array
    {
        try {
            $transaction = $this->table::join("Site_List", "Transactions.Sid", "=", "Site_List.id")
                ->whereBetween('Transaction_Date', [$params['Start_Date'], $params['End_Date']])
                ->where("Site_List.District_Id", $params['District_Id']);
            if (is_array($sitelist)) {
                $transaction = $transaction->whereIn('Sid', $sitelist);
            }
            $transaction = $transaction->groupBy([
                'Transactions.Site_Id',
                'Site_List.Site_Name'
            ]);
            if ($params['Report_Type'] == 1) {  // Day wise (1)
                $transaction = $transaction->groupByRaw('txn_date')
                    ->selectRaw('"Transactions"."Site_Id", "Site_List"."Site_Name", SUM("Volume") as total_volume,
                         TO_CHAR(date_trunc(' . "'day'" . ', "Transactions"."Transaction_Date"),' . "'YYYY-mm-dd'" . ') as txn_date,
                         ROUND(COALESCE(SUM(CASE WHEN "Transactions"."Site_Id" = "Transactions"."Depo_No" THEN "Volume" ELSE 0 END),0),2) AS home_depo_volume,
                         ROUND(COALESCE(SUM(CASE WHEN "Transactions"."Site_Id" != "Transactions"."Depo_No" THEN "Volume" ELSE 0 END),0),2) AS other_depo_volume')
                    ->get();
            } else {                            // Month wise (2)
                $transaction = $transaction->groupByRaw('txn_month')
                    ->selectRaw('"Transactions"."Site_Id", "Site_List"."Site_Name", SUM("Volume") as total_volume,
                         TO_CHAR(DATE_TRUNC(' . "'month'" . ', "Transactions"."Transaction_Date"), ' . "'Month - YYYY'" . ')  AS  txn_month,
                         ROUND(COALESCE(SUM(CASE WHEN "Transactions"."Site_Id" = "Transactions"."Depo_No" THEN "Volume" ELSE 0 END),0),2) AS home_depo_volume,
                         ROUND(COALESCE(SUM(CASE WHEN "Transactions"."Site_Id" != "Transactions"."Depo_No" THEN "Volume" ELSE 0 END),0),2) AS other_depo_volume')
                    ->get();
            }
            if ($transaction == null) {
                return [];
            } else {
                return $transaction->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    public function GetKmpldata(array $params, bool &$isfound = true): array
    {
        try {

            $transaction = $this->table::whereBetween('Transaction_Date', [$params['Start_Date'], $params['End_Date']])
                ->where("Sid", $params['Sid']);
            $transaction = $transaction->groupBy([
                'Transactions.Site_Id',
                'Route_Id',
                'Vehicle_No',
                'Driver_Id'
            ]);
            $transaction = $transaction->groupByRaw('txn_date')
                ->selectRaw('"Transactions"."Site_Id",
                         TO_CHAR(date_trunc(' . "'day'" . ', "Transactions"."Transaction_Date"),' . "'YYYY-mm-dd'" . ') as txn_date,
                         "Route_Id", "Vehicle_No", "Driver_Id", SUM("TotalRouteKm") as total_routekm, SUM("Volume") as total_volume')
                ->get();
            if ($transaction == null) {
                return [];
            } else {
                return $transaction->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    //Tally sales report(Tally Relatad 1)( it is tally's impo. function which generate tally )
    public function GetTallySalesData(array $params, bool &$isfound = true): array
    {
        try {
            // ===================================== ====================================== 
            // Tally Calculation
            // ============================================================================  
            // vatprice = 16% unitprice
            // baseprice = unitprice - vatprice
            // amount = qty * basprice
            // vatamount = grandamount - amount

            // Base price = unitprice/1.16 = 30.05/1.16 = 25.9052
            // vatprice= Baseprice*0.16 = 25.9052*0.16 = 4.1448
            // amount = qty * basprice = 747.71*25.9052 = 19,369.5770
            // vatamount = vatprice*qty = 747.71*4.1448 = 3,099.10
            // Grandtotal = Vatamount+Amount = 3,099.10+19,369.5770 = 22,468.677
            // ========================================================================================

            $Tallyconditions = "";
            $TallyconditionsPrepaid = "";
            if (is_array($params['Site_Id'])) {
                $sitelist =  implode("','", $params['Site_Id']);
                $TallyconditionsPrepaid = "AND \"Transactions\".\"Site_Id\" IN ('" . $sitelist . "')";
                $Tallyconditions = 'AND t."Site_Id" IN (' . "'" . $sitelist . "'" . ')';
            }
            //For CASH,CARD(AND t."isShiftVerified" = 1 ),For CREDIT(AND \"isShiftVerified\" = 1 )(Put this condition while fuction enable that isshiftverified) both query
            $finalarray = [];
            //For All Shifts(A,B,C...upto) 
            foreach ($params['ShiftCode'] as $shift) {
                $startDateKey = "Shift{$shift}_start_date";
                $endDateKey = "Shift{$shift}_end_date";

                //add new Condition for Division (6,7)(Zimbabwe,Rawanda) Skip vat_price & vat_amount(09062025)(Gaurav)
                // Zim me 0, zambia me 16 or rwanda me 18 (New Changes (02072025)(Gaurav))

                //For All Shifts(A,B,C...upto) (Cash,Card,MobilePay)
                // =========================================================================================================================================
                // Check if start and end dates are provided for the shift
                if (!empty($params[$startDateKey]) && !empty($params[$endDateKey])) {

                    $shiftCashCardQuery = '
                        SELECT
                            t."Sid",
                            t."Site_Id",                            
                            s."Site_Name",
                            SUM(t."Volume") AS tot_volume,
                            s."Site_Name" AS ro_name,
                            t."Depo_No" AS order_no,
                            s."Division_Id",
                            t."MOP",
                            t."Receipt",
                            CASE
                                WHEN s."Division_Id" IN (6) THEN ROUND(t."Unit_Price", 4)
                                WHEN s."Division_Id" IN (7) THEN ROUND(t."Unit_Price" / 1.18, 4)
                                    ELSE ROUND(t."Unit_Price" / 1.16, 4)
                            END AS base_price,
                            CASE
                                WHEN s."Division_Id" IN (6) THEN 0
                                WHEN s."Division_Id" IN (7) THEN ROUND((t."Unit_Price" / 1.16) * 0.18, 4)
                                    ELSE ROUND((t."Unit_Price" / 1.16) * 0.16, 4)
                            END AS vat_price,
                            CASE
                                WHEN s."Division_Id" IN (6) THEN ROUND(SUM(t."Volume" * (t."Unit_Price")), 4)
                                WHEN s."Division_Id" IN (7) THEN ROUND(SUM(t."Volume" * (t."Unit_Price" / 1.18)), 4)
                                    ELSE ROUND(SUM(t."Volume" * (t."Unit_Price" / 1.16)), 4)
                            END AS amount,
                            CASE
                                WHEN s."Division_Id" IN (6) THEN 0
                                WHEN s."Division_Id" IN (7) THEN ROUND(SUM(t."Volume" * ((t."Unit_Price" / 1.18) * 0.18)), 4)
                                    ELSE ROUND(SUM(t."Volume" * ((t."Unit_Price" / 1.16) * 0.16)), 4)
                            END AS vat_amount,                            
                            CASE
                                WHEN s."Division_Id" IN (6) THEN ROUND(SUM(t."Volume" * (t."Unit_Price")), 4)
                                WHEN s."Division_Id" IN (7) THEN ROUND(SUM(t."Volume" * (t."Unit_Price" / 1.18)) + SUM(t."Volume" * ((t."Unit_Price" / 1.18) * 0.18)), 4)
                                    ELSE ROUND(SUM(t."Volume" * (t."Unit_Price" / 1.16)) + SUM(t."Volume" * ((t."Unit_Price" / 1.16) * 0.16)), 4)
                            END AS grand_amount,

                            t."Product_Name",
                            \'Shift ' . $shift . '\' AS shift,
                            t."Shift_Id",
                            CASE
                                WHEN UPPER(t."MOP") = \'CARD\' THEN 
                                    CONCAT(t."Depo_No", \'  \', s."Site_Name", \'  \', SUM(t."Volume"))

                                WHEN UPPER(t."MOP") = \'MOBILEPAY\' THEN 
                                    CONCAT(t."Depo_No", \'  \', s."Site_Name", \'  \', SUM(t."Volume"))
                                WHEN UPPER(t."MOP") = \'KAZANG\' THEN 
                                    CONCAT(t."Depo_No", \'  \', s."Site_Name", \'  \', SUM(t."Volume"))
                                ELSE
                                    CONCAT(\'Shift ' . $shift . ' - \', t."MOP", \' Sale - \', t."Product_Name", \'-\', SUM(t."Volume"))
                            END AS Narration,                             
                            CONCAT(t."Product_Name", \' \', s."Site_Name") AS SKUName
                        FROM "Transactions" t
                        JOIN "Site_List" s ON s."id" = t."Sid"
                        WHERE t."Volume" != 0
                        AND UPPER(t."MOP") IN (\'CASH\', \'CARD\',\'MOBILEPAY\',\'KAZANG\')
                        ' . $Tallyconditions . '
                        AND t."Transaction_Date" BETWEEN :startDate AND :endDate
                        GROUP BY
                            t."Sid",
                            t."Site_Id",                            
                            s."Site_Name",
                            s."Division_Id",
                            t."MOP",
                            t."Receipt",
                            t."Product_Name",
                            t."Unit_Price",
                            t."Depo_No",
                            t."Shift_Id"
                        ORDER BY t."Site_Id" ASC, t."MOP" DESC';

                    // Run the query for the shift and add results to the results array
                    $shiftResults = DB::select(DB::raw($shiftCashCardQuery), [
                        'startDate' => $params[$startDateKey],
                        'endDate' => $params[$endDateKey],
                    ]);

                    $finalarray = array_merge($finalarray, $shiftResults);

                    //For All Shifts(A,B,C...)  Prepaid(Credit)
                    // =========================================================================================================================================
                    // For Shift (A,B,C..Upto)(Credit)
                    $shiftPrepaid_query = "
                        SELECT
                            \"Transactions\".\"Sid\",
                            \"Transactions\".\"Site_Id\",                            
                            \"Transactions\".\"Route_Id3\"  AS Site_Name,
                            \"Site_List\".\"Site_Name\" as ro_name,                 
                            (\"Transactions\".\"Volume\") AS tot_volume,
                            \"MOP\",
                            \"Receipt\",
                            \"Transactions\".\"Depo_No\" as order_no,
                            \"Transactions\".\"Vehicle_No\",
                            \"Site_List\".\"Division_Id\",
                            \"Order_Master\".\"Reference_No\",
                            ROUND(\"Unit_Price\" / 1.16 , 4) AS base_price,
                            CASE
                                WHEN \"Site_List\".\"Division_Id\" IN (6) THEN ROUND(\"Transactions\".\"Unit_Price\", 4)
                                WHEN \"Site_List\".\"Division_Id\" IN (7) THEN ROUND(\"Transactions\".\"Unit_Price\" / 1.18, 4)
                                    ELSE ROUND(\"Transactions\".\"Unit_Price\" / 1.16, 4)
                            END AS base_price,
                            CASE
                                WHEN \"Site_List\".\"Division_Id\" IN (6) THEN 0
                                WHEN \"Site_List\".\"Division_Id\" IN (7) THEN ROUND((\"Unit_Price\" / 1.18) * 0.18 , 4)
                                    ELSE ROUND((\"Unit_Price\" / 1.16) * 0.16 , 4)
                            END AS vat_price,    
                            CASE
                                WHEN \"Site_List\".\"Division_Id\" IN (6) THEN ROUND(SUM(\"Unit_Price\") * \"Transactions\".\"Volume\" , 4)
                                WHEN \"Site_List\".\"Division_Id\" IN (7) THEN ROUND(SUM(\"Unit_Price\" / 1.18) * \"Transactions\".\"Volume\" , 4)
                                    ELSE ROUND(SUM(\"Unit_Price\" / 1.16) * \"Transactions\".\"Volume\" , 4)
                            END AS amount,                            
                            CASE
                                WHEN \"Site_List\".\"Division_Id\" IN (6) THEN 0
                                WHEN \"Site_List\".\"Division_Id\" IN (7) THEN ROUND(SUM(\"Transactions\".\"Volume\" * (\"Unit_Price\" / 1.18) * 0.18), 4)
                                    ELSE ROUND(SUM(\"Transactions\".\"Volume\" * (\"Unit_Price\" / 1.16) * 0.16), 4)
                            END AS vat_amount,                         

                            CASE
                                WHEN \"Site_List\".\"Division_Id\" IN (6) THEN ROUND(SUM(\"Unit_Price\") * \"Transactions\".\"Volume\" , 4)
                                WHEN \"Site_List\".\"Division_Id\" IN (7) THEN ROUND(SUM(\"Transactions\".\"Volume\" * (\"Unit_Price\" / 1.18)) + SUM(\"Transactions\".\"Volume\" * (\"Unit_Price\" / 1.18) * 0.18), 4)
                                    ELSE ROUND(SUM(\"Transactions\".\"Volume\" * (\"Unit_Price\" / 1.16)) + SUM(\"Transactions\".\"Volume\" * (\"Unit_Price\" / 1.16) * 0.16), 4)
                            END AS grand_amount, 

                            CASE
                                WHEN \"Transactions\".\"Volume\" <> 0
                                    AND COALESCE(\"Transactions\".\"Discount_Value\",0) <> 0
                                THEN ROUND(\"Transactions\".\"Volume\" * \"Transactions\".\"Discount_Value\", 4)
                                ELSE 0
                            END AS discount_amt,

                            \"Transactions\".\"Product_Name\",
                            'Shift " . $shift . "' AS shift,
                            \"Transactions\".\"Shift_Id\",
                            CONCAT(\"Transactions\".\"Depo_No\",' rcptno ',\"Transactions\".\"Receipt\",'  ',' ref ', \"Order_Master\".\"Reference_No\",' ',\"Site_List\".\"Site_Name\",' ',\"Transactions\".\"Volume\") AS Narration,
                            CONCAT(\"Transactions\".\"Product_Name\", ' ', \"Site_List\".\"Site_Name\") AS SKUName
                        FROM \"Transactions\"
                        JOIN \"Site_List\" ON \"Site_List\".\"id\" = \"Transactions\".\"Sid\"
                        LEFT JOIN \"Order_Master\" ON \"Order_Master\".\"Order_No\" = \"Transactions\".\"Depo_No\"
                        WHERE  \"Transactions\".\"Volume\" != 0
                        $TallyconditionsPrepaid
                        AND UPPER(\"MOP\") In('CREDIT','ONLINE')
                        AND \"Transaction_Date\" BETWEEN '" . $params[$startDateKey] . "' AND '" . $params[$endDateKey] . "'
                        GROUP BY \"Transactions\".\"Sid\", \"Transactions\".\"Site_Id\", \"MOP\", \"Receipt\",\"Site_List\".\"Site_Name\",\"Transactions\".\"Product_Name\", \"Unit_Price\", \"Transactions\".\"Route_Id3\",
                        \"Transactions\".\"Vehicle_No\",\"Transactions\".\"Depo_No\",\"Transactions\".\"Volume\",\"Transactions\".\"Amount\",\"Transactions\".\"Shift_Id\",\"Site_List\".\"Division_Id\",\"Order_Master\".\"Reference_No\",\"Transactions\".\"Discount_Value\"
                        Order By \"Transactions\".\"Site_Id\" ASC,\"MOP\" DESC
                    ";
                    $shiftPrepaid_results = DB::select($shiftPrepaid_query);
                    $finalarray = array_merge($finalarray, $shiftPrepaid_results);
                }
            }
            if ($finalarray == null) {
                return [];
            } else {
                // return $results->toArray();
                return $finalarray;
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //Get Trnasactions Sum Mop wise Between Shift time for Attendent Balancing Fill
    public function GetTrxForAttendentBal($params, bool &$isfound = true): array
    {
        try {
            $siteId = $params['Site_Id'];
            $Shift_Id = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_Id'] : 0;
            $SDate = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Open_Time'] : '';
            $EDate = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Close_Time'] : '';
            $results = $this->table
                ->select(
                    'Sid',
                    'Site_Id',
                    DB::raw('' . $Shift_Id . ' AS Shift_Id'),
                    DB::raw('SUM(CASE WHEN "MOP" = \'CASH\' THEN "Amount" ELSE 0 END) AS CASH'),
                    DB::raw('SUM(CASE WHEN "MOP" = \'CREDIT\' THEN "Amount" ELSE 0 END) AS CREDIT'),
                    DB::raw('SUM(CASE WHEN "MOP" = \'CARD\' THEN "Amount" ELSE 0 END) AS CARD'),
                    DB::raw('SUM(CASE WHEN "MOP" = \'ONLINE\' THEN "Amount" ELSE 0 END) AS ONLINE'),
                    DB::raw('SUM(CASE WHEN "MOP" = \'MOBILEPAY\' THEN "Amount" ELSE 0 END) AS MOBILEPAY'),
                    DB::raw('SUM(CASE WHEN "MOP" = \'KAZANG\' THEN "Amount" ELSE 0 END) AS KAZANG'),
                    DB::raw('0 AS Cash_Deposit'),
                    DB::raw('0 - SUM(CASE WHEN "MOP" =\'CASH\' THEN "Amount" ELSE 0 END) AS Difference'),
                    DB::raw('"Route_Id2" AS DSM_Name'),
                    DB::raw('0 - SUM(CASE WHEN "MOP" =\'CASH\' THEN "Amount" ELSE 0 END) AS temp_difference')
                )
                ->where('Site_Id', $siteId)
                ->whereBetween('Transaction_Date', [$SDate, $EDate])
                ->groupBy('Sid', 'Site_Id', 'Route_Id2')
                ->get();
            if ($results == null) {
                return [];
            } else {
                return $results->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    //Fetch Records For MOP change
    public function FetchTrxForMOPChange($params, bool &$isfound = true): array
    {
        try {
            $list = $this->table->whereBetween('Transaction_Date', [$params['Start_Date'], $params['End_Date']])
                ->where("Volume", "!=", 0);
            if (array_key_exists('Sid', $params)) {
                if (is_array($params['Sid'])) {
                    $list = $list->orderBy('Site_Id', 'ASC')
                        ->whereIn('Sid', $params['Sid']);
                } else {
                    $list = $list->where('Sid', $params['Sid']);
                }
            }
            if ($params['MOP'] != null) {
                $list = $list->where('MOP', $params['MOP']);
            }
            $list = $list->orderBy('Transaction_Date', 'Desc')
                ->paginate(1000, [
                    'id',
                    'Sid',
                    'Site_Id',
                    'Transaction_Id',
                    'Transaction_Date',
                    'Pump_No',
                    'Nozzle_No',
                    'Product_Name',
                    'Unit_Price',
                    'MOP',
                    'Amount',
                    'Volume',
                    'Vat_Amount',
                    'Start_Totalizer',
                    'End_Totalizer',
                    'Vehicle_No',
                    'Mobile_No',
                    'ReceivedDate',
                    'Depo_No',          //Order No
                    'Driver_Id',        //Driver Name
                    'Route_Id',         //Cust. No
                    'Route_Id2',        //DSM Name
                    'Route_Id3',        //Cust. Name
                    'Tag_Id',           //Tag No
                    'Odometer',         //Order Qty
                ]);

            if ($list == null) {
                return [];
            } else {
                return  $list->toArray();
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }

    //For excel trx MOP change
    public function FindTxnByDateForExcel($params, bool &$isfound = true): array
    {
        try {
            $list = $this->table->whereBetween('Transaction_Date', [$params['Start_Date'], $params['End_Date']]);
            if (array_key_exists('Sid', $params)) {
                if (is_array($params['Sid'])) {
                    $list = $list->orderBy('Site_Id', 'ASC')
                        ->whereIn('Sid', $params['Sid']);
                } else {
                    $list = $list->where('Sid', $params['Sid']);
                }
            }
            if ($params['MOP'] != null) {
                $list = $list->where('MOP', $params['MOP']);
            }
            $list = $list->orderBy('Transaction_Date', 'Desc')
                ->get([
                    'Site_Id',
                    'Transaction_Id',
                    'Transaction_Date',
                    'Pump_No',
                    'Nozzle_No',
                    'Product_Name',
                    'Unit_Price',
                    'MOP',
                    'Amount',
                    'Volume',
                    'Vat_Amount',
                    'Start_Totalizer',
                    'End_Totalizer',
                    'Vehicle_No',
                    'Mobile_No',
                    'ReceivedDate',
                    'Depo_No',          //Order No
                    'Driver_Id',        //Driver Name
                    'Route_Id',         //Cust. No
                    'Route_Id2',        //DSM Name
                    'Route_Id3',        //Cust. Name
                    'Tag_Id',           //Tag No
                    'Odometer',         //Order Qty
                ]);

            if ($list == null) {
                return [];
            } else {
                return  $list->toArray();
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }

    //Daily shift data report ->Credit_Sales
    public function GetdailysummaryReport($params, bool &$isfound = true): array
    {
        try {
            // $shift_id = $params['Shift_Id'];
            $Shift_Id = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_Id'] : 0;
            $Shift_No = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_No'] : 0;
            $start_date = $params['Shift_Id']['Open_Time'];
            $end_date = $params['Shift_Id']['Close_Time'];
            $siteId = $params['Site_Id'];

            $list = DB::table('Transactions')
                ->select('Route_Id3', 'Vehicle_No', 'Depo_No', 'Volume', 'Amount', 'Product_Name')
                ->where('Site_Id', $siteId)
                ->where('MOP', 'CREDIT') // Fixed typo
                ->whereBetween('Transaction_Date', [$start_date, $end_date])
                ->get();
            if ($list->isEmpty()) {
                //when list is empty then no need to get total array
                $result = collect();
            } else {
                //when list is empty then no need to get total array
                // Calculate total separately
                $total = [
                    'Route_Id3'    => 'TOTAL',
                    'Vehicle_No'   => '-',
                    'Depo_No'      => '-',
                    'Volume'       => number_format($list->sum('Volume'), 2, '.', ''), // Sum from list
                    'Amount'       => number_format($list->sum('Amount'), 2, '.', ''), // Sum from list
                    'Product_Name' => '-'
                ];
                // Append total row to the list
                $result = $list->push((object) $total);
            }

            if ($result == null) {
                return [];
            } else {
                return $result->toArray();
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }

    //Daily shift data report ->Sales Summary
    public function GetdailysalessummaryReport($params, bool &$isfound = true): array
    {
        try {
            $start_date = $params['Shift_Id']['Open_Time'];
            $end_date = $params['Shift_Id']['Close_Time'];
            $siteId = $params['Site_Id'];

            $list = $this->table
                ->selectRaw("
                        COALESCE(\"Product_Name\", 'TOTAL') AS Product,
                        SUM(CASE WHEN \"MOP\" = 'CASH' THEN \"Volume\" ELSE 0 END) AS Cash_Sales_Volume,
                        SUM(CASE WHEN \"MOP\" = 'CREDIT' THEN \"Volume\" ELSE 0 END) AS Credit_Sales_Volume,
                        SUM(CASE WHEN \"MOP\" = 'CARD' THEN \"Volume\" ELSE 0 END) AS Card_Volume,
                        SUM(CASE WHEN \"MOP\" = 'ONLINE' THEN \"Volume\" ELSE 0 END) AS Online_Volume,
                        SUM(CASE WHEN \"MOP\" = 'MOBILEPAY' THEN \"Volume\" ELSE 0 END) AS Mobilepay_Volume,
                        SUM(CASE WHEN \"MOP\" = 'KAZANG' THEN \"Volume\" ELSE 0 END) AS Kazang_Volume,
                        SUM(CASE WHEN \"MOP\" = 'PUMPTEST' THEN \"Volume\" ELSE 0 END) AS Pumptest_Volume,
                        SUM(\"Volume\") AS Total_Sales,
                        SUM(CASE WHEN \"MOP\" = 'CASH' THEN \"Amount\" ELSE 0 END) AS Cash_Sales_Amount,
                        SUM(CASE WHEN \"MOP\" = 'CREDIT' THEN \"Amount\" ELSE 0 END) AS Credit_Sales_Amount,
                        SUM(CASE WHEN \"MOP\" = 'CARD' THEN \"Amount\" ELSE 0 END) AS Card_Sales_Amount,
                        SUM(CASE WHEN \"MOP\" = 'ONLINE' THEN \"Amount\" ELSE 0 END) AS Online_Sales_Amount,
                        SUM(CASE WHEN \"MOP\" = 'MOBILEPAY' THEN \"Amount\" ELSE 0 END) AS Mobilepay_Sales_Amount,
                        SUM(CASE WHEN \"MOP\" = 'KAZANG' THEN \"Amount\" ELSE 0 END) AS Kazang_Sales_Amount,
                        SUM(CASE WHEN \"MOP\" = 'PUMPTEST' THEN \"Amount\" ELSE 0 END) AS Pumptest_Amount,
                        SUM(\"Amount\") AS Total_Sales_Amount
                    ")
                ->where('Site_Id', $siteId)
                ->where('Sid', $params['Shift_Id']['Sid'])
                ->whereBetween('Transaction_Date', [$start_date, $end_date])
                ->groupByRaw('GROUPING SETS (("Product_Name"), ())')
                ->orderByRaw('COALESCE("Product_Name", \'TOTAL\') NULLS LAST')
                ->get();

            if ($list->isEmpty()) {
                return [];
            } else {
                return $list->toArray();
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }


    //Daily shift Data Report Card Sales according to Machine 
    public function Getmachinecardsales($params, bool &$isfound = true): array
    {
        try {
            $start_date = $params['Shift_Id']['Open_Time'];
            $end_date = $params['Shift_Id']['Close_Time'];
            $siteId = $params['Site_Id'];

            // $list = $this->table
            //     // ->select('Depo_No as card_name', DB::raw('SUM("Volume") as total_volume'), DB::raw('SUM("Amount") as total_amount'))
            //     ->select(
            //         'Depo_No as card_name',
            //         DB::raw('COALESCE(SUM("Volume") FILTER (WHERE "Product_Name" ILIKE \'DIESEL\'), 0) AS DIESEL_vol'),
            //         DB::raw('COALESCE(SUM("Amount") FILTER (WHERE "Product_Name" ILIKE \'DIESEL\'), 0) AS DIESEL_amt'),
            //         DB::raw('COALESCE(SUM("Volume") FILTER (WHERE "Product_Name" ILIKE \'PETROL\'), 0) AS PETROL_vol'),
            //         DB::raw('COALESCE(SUM("Amount") FILTER (WHERE "Product_Name" ILIKE \'PETROL\'), 0) AS PETROL_amt')
            //     )
            //     ->where('Site_Id', $siteId)
            //     ->where('Sid', $params['Shift_Id']['Sid'])
            //     ->where('MOP', 'CARD')
            //     ->whereBetween('Transaction_Date', [$start_date, $end_date])
            //     ->groupBy('Depo_No')
            //     ->get();
            $list = DB::table('Transactions')
                ->selectRaw('
                        COALESCE("Depo_No", \'TOTAL\') AS card_name,
                        COALESCE(SUM("Volume") FILTER (WHERE "Product_Name" ILIKE \'DIESEL\'), 0) AS DIESEL_vol,
                        COALESCE(SUM("Amount") FILTER (WHERE "Product_Name" ILIKE \'DIESEL\'), 0) AS DIESEL_amt,
                        COALESCE(SUM("Volume") FILTER (WHERE "Product_Name" ILIKE \'PETROL\'), 0) AS PETROL_vol,
                        COALESCE(SUM("Amount") FILTER (WHERE "Product_Name" ILIKE \'PETROL\'), 0) AS PETROL_amt,
                        COALESCE(SUM("Amount") FILTER (WHERE "Product_Name" ILIKE \'DIESEL\'), 0) 
                        + COALESCE(SUM("Amount") FILTER (WHERE "Product_Name" ILIKE \'PETROL\'), 0) AS total_amount    
                    ')
                ->where('Site_Id', $siteId)
                ->where('Sid', $params['Shift_Id']['Sid'])
                ->where('MOP', 'CARD')
                ->whereBetween('Transaction_Date', [$start_date, $end_date]) // Uncomment if needed
                ->groupBy('Depo_No')
                ->get();

            if ($list->isEmpty()) {
                return [];
            } else {
                return $list->toArray();
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }


    //Find Difference of CARD and CREDID For CASH Data.
    public function GetDifferenceOfTrxForManualSale($params, bool &$isfound = true): array
    {
        $siteId = $params['Site_Id'];
        $shiftId = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Shift_Id'] : 0;
        try {
            $query = "
                        WITH PumpData AS (
                            SELECT 
                                pump_data->>'Product_Name' AS Product_Name,
                                SUM((pump_data->>'Difference_Tot')::numeric) AS Shift_Diff_Tot,
                                \"Open_Time\", 
                                \"Close_Time\"
                            FROM 
                                \"ShiftEnd_Manual\",
                                LATERAL jsonb_array_elements(\"Pump_Json\"::jsonb) AS pump_data
                            WHERE 
                                \"Shift_Id\" = ?
                            GROUP BY 
                                pump_data->>'Product_Name', \"Open_Time\", \"Close_Time\"
                        )
                        SELECT 
                            t.\"Product_Name\",
                            SUM(CASE WHEN t.\"MOP\" = 'CREDIT' THEN t.\"Volume\" ELSE 0 END) AS Credit_Volume,
                            SUM(CASE WHEN t.\"MOP\" = 'CARD' THEN t.\"Volume\" ELSE 0 END) AS Card_Volume,
                            SUM(CASE WHEN t.\"MOP\" = 'CASH' THEN t.\"Volume\" ELSE 0 END) AS Cash_Volume,
                            (SUM(CASE WHEN t.\"MOP\" = 'CREDIT' THEN t.\"Volume\" ELSE 0 END) + 
                            SUM(CASE WHEN t.\"MOP\" = 'CARD' THEN t.\"Volume\" ELSE 0 END) - 
                            SUM(CASE WHEN t.\"MOP\" = 'CASH' THEN t.\"Volume\" ELSE 0 END)) AS Trx_Diffvolume,
                            p.Shift_Diff_Tot
                        FROM 
                            \"Transactions\" t
                        INNER JOIN 
                            PumpData p ON t.\"Product_Name\" = p.Product_Name
                        WHERE 
                            t.\"Transaction_Date\" BETWEEN p.\"Open_Time\" AND p.\"Close_Time\"
                            AND t.\"Site_Id\" = ?
                        GROUP BY 
                            t.\"Product_Name\", p.Shift_Diff_Tot
                        ORDER BY 
                            t.\"Product_Name\"
                    ";
            $result = DB::select($query, [$shiftId, $siteId]);

            if ($result == null) {
                return [];
            } else {
                return  $result;
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }

    //Find Total vol for dip sale in reconcilation report
    public function GetDayReconciliationTranVol($params, bool &$isfound = true): array
    {
        try {
            if ($params['ReportType'] == null) {
                $list = DB::table('Transactions')
                    ->select(DB::raw('SUM("Volume") as Total_Volume'))
                    ->where('Sid', $params['Sid'])
                    ->whereRaw('DATE("Transaction_Date") = DATE(?)', [$params['Opening_Date']])
                    ->groupBy('Sid')
                    ->get();

                if ($list->isEmpty()) {
                    return [];
                } else {
                    return $list->toArray();
                }
            } else if ($params['ReportType'] == 1) {  // product wise report
                $list = DB::table('Transactions')
                    ->select('Product_Name', DB::raw('SUM("Volume") as total_volume'))
                    ->where('Sid', $params['Sid'])
                    ->whereRaw('DATE("Transaction_Date") = ?', [$params['Opening_Date']])
                    ->groupBy('Product_Name')
                    ->get();

                if ($list->isEmpty()) {
                    return [];
                } else {
                    return $list->toArray();
                }
            } else {
                return [];
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }

    //Find Trx(Card,Credit) of Manual sites
    public function FetchManualSiteTrxForShiftEnd($params, bool &$isfound = true): array
    {
        try {
            $shift_id = $params['Shift_Id'];
            $openTime = $params['Open_Time'];
            $closeTime = $params['Close_Time'];
            // Dynamic Product Names
            $productNames = DB::table('public.Transactions')
                ->select('Product_Name')
                ->distinct()
                ->whereNotNull('Product_Name')
                ->pluck('Product_Name')
                ->toArray();
            // Generate dynamic DB::raw statements for product volumes
            $productVolumeQueries = array_map(function ($product) {
                if (!empty($product)) {
                    return DB::raw("SUM(CASE WHEN \"Product_Name\" = '$product' THEN \"Volume\" ELSE 0 END) AS " . strtolower($product) . "_vol");
                }
            }, $productNames);

            $list = $this->table
                ->select(array_merge(
                    ['Route_Id2 as Attendant_Name'],
                    $productVolumeQueries
                ))
                ->where('Sid', $params['Sid'])
                ->whereIn('MOP', ['CREDIT', 'CARD', 'MOBILEPAY', 'KAZANG'])
                ->where('Shift_Id', $shift_id)
                ->whereBetween('Transaction_Date', [$openTime, $closeTime])
                ->groupBy('Route_Id2')
                ->get();

            if ($list == null) {
                return [];
            } else {

                return $list->toArray();
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }

    /**
     * Save and return if isreturn=true else only save
     * @return null|array
     */
    //Save Manual Trx 
    public function SaveManualTrx(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            if ($isreturn) {
                $records = $this->CreateRecord($params, $issaved);
                if (!$issaved) {
                    throw new Exception("Exception thrown : " . static::class . " Model Save (Create Record) failed");
                } else {
                    return $records;
                }
            } else {
                $issaved = $this->InsertRecord($params);
                if (!$issaved) {
                    throw new Exception("Exception thrown : " . static::class . " Model Save (Insert Record) failed");
                }
                return null;
            }
        } catch (Exception $ex) {
            $issaved = false;
            $this->StoreException($ex);
            return null;
        }
    }

    //Find sum of "Cash" trx when shift is closed
    public function GetSumOfCashTrx($params, bool &$isfound = true): array
    {
        try {
            // $shift_id = is_array($params['Shift_Id']) ? $params['Shift_Id']['Shift_Id'] : '';
            // $openTime = is_array($params['Shift_Id']) ? $params['Shift_Id']['Open_Time'] : '';
            // $closeTime = is_array($params['Shift_Id']) ? $params['Shift_Id']['Close_Time'] : '';
            // // DB::enableQueryLog();
            // $list = DB::table('public.Transactions')
            //     ->select(
            //         'id',
            //         'Sid',
            //         'Site_Id',
            //         'Transaction_Id',
            //         'Product_Name',
            //         'Route_Id2 as Attendant_Name',
            //         DB::raw('SUM(CASE WHEN "Product_Name" = \'Petrol\' THEN "Volume" ELSE 0 END) AS petrol_vol'),
            //         DB::raw('SUM(CASE WHEN "Product_Name" = \'Diesel\' THEN "Volume" ELSE 0 END) AS diesel_vol'),
            //         DB::raw('SUM(CASE WHEN "Product_Name" = \'Petrol\' THEN "Amount" ELSE 0 END) AS petrol_amt'),
            //         DB::raw('SUM(CASE WHEN "Product_Name" = \'Diesel\' THEN "Amount" ELSE 0 END) AS diesel_amt')
            //     )
            //     ->where('Site_Id', $params['Site_Id'])
            //     ->where('MOP', 'CASH');
            // if ($shift_id == '') {
            //     $list = $list->whereBetween('Transaction_Date', [$openTime, $closeTime]);
            // } else {
            //     $list = $list->where('Shift_Id', $shift_id);
            // }
            // $list = $list->groupBy('id', 'Sid', 'Site_Id', 'Product_Name', 'Transaction_Id', 'Route_Id2')
            //     ->get();
            // Fetch distinct product names
            $productNames = DB::table('public.Transactions')
                ->select('Product_Name')
                ->distinct()
                ->pluck('Product_Name')
                ->toArray();

            // Generate dynamic SUM statements
            $sumStatements = [];
            foreach ($productNames as $product) {
                if (!empty($product)) {
                    $safeProduct = str_replace(' ', '_', strtolower($product)); // Format product name safely
                    $sumStatements[] = DB::raw("SUM(CASE WHEN \"Product_Name\" = '$product' THEN \"Volume\" ELSE 0 END) AS {$safeProduct}_vol");
                    $sumStatements[] = DB::raw("SUM(CASE WHEN \"Product_Name\" = '$product' THEN \"Amount\" ELSE 0 END) AS {$safeProduct}_amt");
                }
            }

            $shift_id = is_array($params['Shift_Id']) ? $params['Shift_Id']['Shift_Id'] : '';
            $openTime = is_array($params['Shift_Id']) ? $params['Shift_Id']['Open_Time'] : '';
            $closeTime = is_array($params['Shift_Id']) ? $params['Shift_Id']['Close_Time'] : '';

            // Base query
            $list = DB::table('public.Transactions')
                ->select(
                    'id',
                    'Sid',
                    'Site_Id',
                    'Transaction_Id',
                    'Product_Name',
                    'Route_Id2 as Attendant_Name',
                    ...$sumStatements // Spread operator to include dynamic columns
                )
                ->where('Site_Id', $params['Site_Id'])
                ->where('DSM_No', 0) //it means it is only CASH Trx (because while generate CASH trx we are not store any DSM_No value)
                ->where('MOP', 'CASH');

            if ($shift_id == '') {
                $list = $list->whereBetween('Transaction_Date', [$openTime, $closeTime]);
            } else {
                $list = $list->where('Shift_Id', $shift_id);
            }

            $list = $list->groupBy('id', 'Sid', 'Site_Id', 'Product_Name', 'Transaction_Id', 'Route_Id2')
                ->get();

            // $data = DB::getQueryLog();
            // Log::alert($data);
            if ($list == null) {
                return [];
            } else {
                return $list->toArray();
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }

    //Find Tally data by TRX Id For manual Site (After CLosed Shift)(Tally Relatad 2)
    public function GetTallyDataByTrxId($params, bool &$isfound = true): array
    {
        try {

            // ===================================== ====================================== 
            // Tally Calculation
            // ============================================================================  
            // vatprice = 16% unitprice
            // baseprice = unitprice - vatprice
            // amount = qty * basprice
            // vatamount = grandamount - amount

            // Base price = unitprice/1.16 = 30.05/1.16 = 25.9052
            // vatprice= Baseprice*0.16 = 25.9052*0.16 = 4.1448
            // amount = qty * basprice = 747.71*25.9052 = 19,369.5770
            // vatamount = vatprice*qty = 747.71*4.1448 = 3,099.10
            // Grandtotal = Vatamount+Amount = 3,099.10+19,369.5770 = 22,468.677
            // ========================================================================================
            $Tallyconditions = "";
            $TallyconditionsPrepaid = "";
            if (is_array($params['Site_Id'])) {
                $sitelist =  implode("','", $params['Site_Id']);
                $trxidlist =  implode("','", $params['TrxId']);
                $TallyconditionsPrepaid = "AND \"Transactions\".\"Site_Id\" IN ('" . $sitelist . "') AND \"Transactions\".\"Transaction_Id\" IN ('" . $trxidlist . "')";
                $Tallyconditions = 'AND t."Site_Id" IN (' . "'" . $sitelist . "'" . ') AND t."Transaction_Id" IN (' . "'" . $trxidlist . "'" . ')';
            }
            //For CASH,CARD(AND t."isShiftVerified" = 1 ),For CREDIT(AND \"isShiftVerified\" = 1 )(Put this condition while fuction enable that isshiftverified) both query
            $finalarray = [];
            //For All Shifts(A,B,C...upto) 
            foreach ($params['ShiftCode'] as $shift) {

                //For All Shifts(A,B,C...upto) (Cash,Card,MobilePay)
                // =========================================================================================================================================
                // Check if start and end dates are provided for the shift                
                $shiftCashCardQuery = '
                        SELECT
                            t."Sid",
                            t."Site_Id",                            
                            s."Site_Name",
                            SUM(t."Volume") AS tot_volume,
                            s."Site_Name" AS ro_name,
                            t."Depo_No" AS order_no,
                            t."MOP",
                            ROUND(t."Unit_Price" / 1.16, 4) AS base_price,
                            ROUND((t."Unit_Price" / 1.16) * 0.16, 4) AS vat_price,
                            ROUND(SUM(t."Volume" * (t."Unit_Price" / 1.16)), 4) AS amount,
                            ROUND(SUM(t."Volume" * ((t."Unit_Price" / 1.16) * 0.16)), 4) AS vat_amount,
                            ROUND(SUM(t."Volume" * (t."Unit_Price" / 1.16)) + SUM(t."Volume" * ((t."Unit_Price" / 1.16) * 0.16)), 4) AS grand_amount,
                            t."Product_Name",
                            \'Shift ' . $shift . '\' AS shift,
                            CASE
                                WHEN UPPER(t."MOP") = \'CARD\' THEN 
                                    CONCAT(t."Depo_No", \'  \', s."Site_Name", \'  \', SUM(t."Volume"))
                                WHEN UPPER(t."MOP") = \'MOBILEPAY\' THEN 
                                    CONCAT(t."Depo_No", \'  \', s."Site_Name", \'  \', SUM(t."Volume"))
                                WHEN UPPER(t."MOP") = \'KAZANG\' THEN 
                                    CONCAT(t."Depo_No", \'  \', s."Site_Name", \'  \', SUM(t."Volume"))
                                ELSE
                                    CONCAT(\'Shift ' . $shift . ' - \', t."MOP", \' Sale - \', t."Product_Name", \'-\', SUM(t."Volume"))
                            END AS Narration,                             
                            CONCAT(t."Product_Name", \' \', s."Site_Name") AS SKUName
                        FROM "Transactions" t
                        JOIN "Site_List" s ON s."id" = t."Sid"
                        WHERE t."Volume" != 0
                        AND UPPER(t."MOP") IN (\'CASH\', \'CARD\',\'MOBILEPAY\',\'KAZANG\')
                        ' . $Tallyconditions . '                      
                        GROUP BY
                            t."Sid",
                            t."Site_Id",                            
                            s."Site_Name",
                            t."MOP",
                            t."Product_Name",
                            t."Unit_Price",
                            t."Depo_No"
                        ORDER BY t."Site_Id" ASC, t."MOP" DESC';

                // Run the query for the shift and add results to the results array
                $shiftResults = DB::select(DB::raw($shiftCashCardQuery));

                $finalarray = array_merge($finalarray, $shiftResults);

                //For All Shifts(A,B,C...)  Prepaid(Credit)
                // =========================================================================================================================================
                // For Shift (A,B,C..Upto)(Credit)
                $shiftPrepaid_query = "
                        SELECT
                            \"Transactions\".\"Sid\",
                            \"Transactions\".\"Site_Id\",                            
                            \"Transactions\".\"Route_Id3\"  AS Site_Name,
                            \"Site_List\".\"Site_Name\" as ro_name,                 
                            (\"Volume\") AS tot_volume,
                            \"MOP\",
                            \"Transactions\".\"Depo_No\" as order_no,
                            \"Transactions\".\"Vehicle_No\",
                            ROUND(\"Unit_Price\" / 1.16 , 4) AS base_price,
                            ROUND((\"Unit_Price\" / 1.16) * 0.16 , 4) AS vat_price,
                            ROUND(SUM(\"Unit_Price\" / 1.16) * \"Volume\" , 4) AS amount,
                            ROUND(SUM(\"Volume\" * (\"Unit_Price\" / 1.16) * 0.16), 4) AS vat_amount,
                        ROUND(SUM(\"Volume\" * (\"Unit_Price\" / 1.16)) + SUM(\"Volume\" * (\"Unit_Price\" / 1.16) * 0.16), 4) AS grand_amount,
                            \"Product_Name\",
                            'Shift " . $shift . "' AS shift,
                            CONCAT( \"Transactions\".\"Depo_No\",' ',\"Site_List\".\"Site_Name\",' ',\"Volume\") AS Narration,
                            CONCAT(\"Product_Name\", ' ', \"Site_List\".\"Site_Name\") AS SKUName
                        FROM \"Transactions\"
                        JOIN \"Site_List\" ON \"Site_List\".\"id\" = \"Transactions\".\"Sid\"
                        WHERE  \"Volume\" != 0
                        $TallyconditionsPrepaid
                        AND UPPER(\"MOP\") In('CREDIT')                       
                        GROUP BY \"Transactions\".\"Sid\", \"Transactions\".\"Site_Id\", \"MOP\", \"Site_List\".\"Site_Name\",\"Product_Name\", \"Unit_Price\", \"Transactions\".\"Route_Id3\",
                        \"Transactions\".\"Vehicle_No\",\"Transactions\".\"Depo_No\",\"Volume\",\"Amount\"
                        Order By \"Transactions\".\"Site_Id\" ASC,\"MOP\" DESC
                    ";
                $shiftPrepaid_results = DB::select($shiftPrepaid_query);
                $finalarray = array_merge($finalarray, $shiftPrepaid_results);
            }

            if ($finalarray == null) {
                return [];
            } else {
                // return $results->toArray();
                return $finalarray;
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }
    // GK 27/11/2024
    public function gettodaytransaction($sitelist, &$issuccess): array
    {
        try {
            $startOfDay = date('Y-m-d 00:00:01');
            $endOfDay = date('Y-m-d 23:59:59');

            $transaction = $this->table->selectRaw(' distinct("Product_Name"), sum("Amount") as Total_Amount, sum("Volume") as Total_Volume');
            if (is_array($sitelist)) {
                $transaction = $transaction->whereIn('Sid', $sitelist);
            }
            $transaction = $transaction->whereBetween('Transaction_Date', [$startOfDay, $endOfDay]);
            $transaction = $transaction->groupBy('Product_Name');
            $transaction = $transaction->get();
            if ($transaction == null) {
                return [];
            } else {
                return $transaction->toArray();
            }
        } catch (Exception $ex) {
            $issuccess = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    //GK Dashboard One Day Back from Current date Top Selling Site 27/11/2024
    public function gettopsite($sitelist): array
    {
        try {
            $startOfDay = date('Y-m-d 00:00:01', strtotime('-1 day'));
            $endOfDay = date('Y-m-d 23:59:59', strtotime('-1 day'));
            $topsite = $this->table
                ->selectRaw('"Transactions"."Site_Id" as Site_Id, "Site_List"."Site_Name" as name, "Site_List"."Address1" as address, SUM("Transactions"."Volume") as total_volume')
                ->join('Site_List', 'Site_List.id', '=', 'Transactions.Sid') // INNER JOIN
                ->whereBetween('Transaction_Date', [$startOfDay, $endOfDay])
                ->groupBy('Transactions.Site_Id', 'Site_List.Site_Name', 'Site_List.Address1')
                ->orderBy('total_volume', 'DESC');
            if (is_array($sitelist)) {
                $topsite = $topsite->whereIn('Transactions.Sid', $sitelist);
            }
            $topsite = $topsite->limit(3)
                ->get();
            if ($topsite == null) {
                return [];
            } else {
                return $topsite->toArray();
            }
        } catch (Exception $ex) {
            $issuccess = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    //GK Dashboard Total Sell 27/11/2024
    public function totalsell($sitelist): array
    {
        try {
            $totalsell = $this->table
                ->selectRaw('"Product_Name", EXTRACT(YEAR FROM "Transaction_Date") AS "Transactions_Year", SUM("Volume") AS "TotalVolume", SUM("Amount") AS "TotalAmount"')
                ->whereIn('Product_Name', ['Petrol', 'Diesel'])
                ->groupByRaw('"Product_Name", EXTRACT(YEAR FROM "Transaction_Date")');
            if (is_array($sitelist)) {
                $totalsell = $totalsell->whereIn('Sid', $sitelist);
            }
            $totalsell = $totalsell->orderByRaw('"Transactions_Year"')
                ->get();
            if ($totalsell == null) {
                return [];
            } else {
                return $totalsell->toArray();
            }
        } catch (Exception $ex) {
            $issuccess = false;
            $this->WriteModelException($ex);
            return [];
        }
    }


    //Find Trx List according to Shift data for Manual Sale
    public function FindManualShiftTrxData($params, bool &$isfound = true): array
    {
        try {
            $openTime = is_array($params['Shift_Id']) ? $params['Shift_Id']['Open_Time'] : '';
            $closeTime = is_array($params['Shift_Id']) ? $params['Shift_Id']['Close_Time'] : '';
            $Status = is_array($params['Shift_Id']) ? $params['Shift_Id']['Status'] : '';
            $list = $this->table;
            if ($Status === 0) {
                // if shift is not close yet then get trx date is grater than open time
                $list = $list->where('Transaction_Date', '>', $openTime);
            } else {
                // if shift is closeed  then get trx date between  open timea and close time
                $list = $list->whereBetween('Transaction_Date', [$openTime, $closeTime]);
            }
            if (array_key_exists('Site_Id', $params)) {
                $list = $list->where('Site_Id', $params['Site_Id']);
            }
            $list = $list->orderBy('ReceivedDate', 'Desc')
                ->where('Volume', '>', '0')
                ->orderBy('id', 'Desc')
                ->get([
                    'Site_Id',
                    'Transaction_Id',
                    'Transaction_Date',
                    'Pump_No',
                    'Nozzle_No',
                    'Product_Name',
                    'Unit_Price',
                    'MOP',
                    'Amount',
                    'Volume',
                    'Vat_Amount',
                    'Start_Totalizer',
                    'End_Totalizer',
                    'Vehicle_No',
                    'Mobile_No',
                    'ReceivedDate',
                    'Depo_No',          //Order No
                    'Driver_Id',        //Driver Name
                    'Route_Id',         //Cust. No
                    'Route_Id2',        //DSM Name
                    'Route_Id3',        //Cust. Name
                    'Tag_Id',           //Tag No
                    'Odometer',         //Order Qty
                ]);
            if ($list == null) {
                return [];
            } else {
                return $list->toArray();
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }


    //Find Product Summary for current month
    public function GetProductSummary($params, bool &$isfound = true): array
    {
        try {
            $site_access = Session::get('site_access');
            if ($site_access !== "All") {
                $sitelist = explode(',', $site_access); // Get the array of accessible site IDs
            }

            $list = DB::select(DB::raw("
                        WITH LatestCloseTime AS (
                            SELECT 
                                \"ShiftEnd_Manual\".\"Sid\",
                                MAX(\"Close_Time\") AS last_close_time
                            FROM 
                                \"ShiftEnd_Manual\"
                            GROUP BY 
                                \"Sid\"
                        ),
                        FirstOpenTimeThisMonth AS (
                            SELECT 
                                \"Sid\",
                                MIN(\"Open_Time\") AS first_open_time
                            FROM 
                                \"ShiftEnd_Manual\"
                            WHERE 
                                DATE_TRUNC('month', \"Open_Time\") = DATE_TRUNC('month', CURRENT_DATE)
                            GROUP BY 
                                \"Sid\"
                        ),
                        TankVolumesForLastClose AS (
                            SELECT 
                                \"ShiftEnd_Manual\".\"Sid\",
                                tank_data.tank_json ->> 'Product_Name' AS product_name,
                                (tank_data.tank_json ->> 'Product_No')::smallint AS product_no,
                                (tank_data.tank_json ->> 'Ini_Final_Volume')::numeric AS end_volume,
                                0::numeric AS ini_volume
                            FROM 
                                \"ShiftEnd_Manual\"
                            JOIN 
                                LatestCloseTime ON \"ShiftEnd_Manual\".\"Sid\" = LatestCloseTime.\"Sid\"
                                            AND \"ShiftEnd_Manual\".\"Close_Time\" = LatestCloseTime.last_close_time
                            CROSS JOIN LATERAL 
                                jsonb_array_elements(\"ShiftEnd_Manual\".\"Tank_Json\"::jsonb) AS tank_data(tank_json)
                        ),
                        TankVolumesForFirstOpen AS (
                            SELECT 
                                \"ShiftEnd_Manual\".\"Sid\",
                                tank_data.tank_json ->> 'Product_Name' AS product_name,
                                (tank_data.tank_json ->> 'Product_No')::smallint AS product_no,
                                0::numeric AS end_volume,
                                (tank_data.tank_json ->> 'Ini_Volume')::numeric AS ini_volume
                            FROM 
                                \"ShiftEnd_Manual\"
                            JOIN 
                                FirstOpenTimeThisMonth ON \"ShiftEnd_Manual\".\"Sid\" = FirstOpenTimeThisMonth.\"Sid\"
                                                    AND \"ShiftEnd_Manual\".\"Open_Time\" = FirstOpenTimeThisMonth.first_open_time
                            CROSS JOIN LATERAL 
                                jsonb_array_elements(\"ShiftEnd_Manual\".\"Tank_Json\"::jsonb) AS tank_data(tank_json)
                        ),
                        CombinedTankVolumes AS (
                            SELECT * FROM TankVolumesForLastClose
                            UNION ALL
                            SELECT * FROM TankVolumesForFirstOpen
                        ),
                        AggregatedTankData AS (
                            SELECT 
                                \"Sid\",
                                product_name,
                                product_no,
                                ROUND(SUM(end_volume), 2) AS total_end_volume,
                                SUM(ini_volume) AS total_ini_volume
                            FROM 
                                CombinedTankVolumes
                            GROUP BY 
                                \"Sid\", product_name, product_no
                        ),
                        DeliveryAggregated AS (
                            SELECT 
                                \"Sid\",
                                \"Product_No\"::smallint AS product_no,
                                SUM(\"Net_Volume\") AS total_delivery_volume
                            FROM 
                                \"Deliverydata_Manual\"
                            WHERE 
                                \"Sys_Gen_Time\" BETWEEN :startDate AND :endDate
                            GROUP BY 
                                \"Sid\", \"Product_No\"
                        )
                        SELECT 
                            \"Transactions\".\"Site_Id\",
                            \"Transactions\".\"Sid\",
                            \"Product_Name\",
                            \"Site_List\".\"Site_Name\" AS site_name,
                            SUM(\"Volume\") AS accume_sale,
                            SUM(CASE WHEN \"MOP\" = 'CASH' THEN \"Volume\" ELSE 0 END) AS cash_sale,
                            SUM(CASE WHEN \"MOP\" = 'CARD' THEN \"Volume\" ELSE 0 END) AS card_sale,
                            SUM(CASE WHEN \"MOP\" = 'CREDIT' THEN \"Volume\" ELSE 0 END) AS credit_sale,
                            tank_data.total_end_volume,
                            tank_data.total_ini_volume,
                            first_open.first_open_time,
                            COALESCE(delivery_data.total_delivery_volume, 0) AS total_delivery_volume,
                            latest_close.last_close_time,
                            COALESCE(tank_data.total_ini_volume - tank_data.total_end_volume + COALESCE(delivery_data.total_delivery_volume, 0), 0) AS dip_sale,
                            ROUND(COALESCE(SUM(\"Volume\") - (tank_data.total_ini_volume - tank_data.total_end_volume + COALESCE(delivery_data.total_delivery_volume, 0)), 0),2) AS accume_short,
                            CASE 
                                WHEN COALESCE(SUM(\"Volume\") - (tank_data.total_ini_volume - tank_data.total_end_volume + COALESCE(delivery_data.total_delivery_volume, 0)), 0) = 0 THEN 0
                                ELSE ROUND(
                                COALESCE((SUM(\"Volume\") - (tank_data.total_ini_volume - tank_data.total_end_volume + COALESCE(delivery_data.total_delivery_volume, 0))) / SUM(\"Volume\") * 100, 0),2)
                            END AS short
                        FROM 
                            \"Site_List\"
                        INNER JOIN 
                            \"Transactions\" ON \"Site_List\".\"id\" = \"Transactions\".\"Sid\"
                        LEFT JOIN 
                            AggregatedTankData tank_data ON \"Transactions\".\"Sid\" = tank_data.\"Sid\"
                                                        AND \"Transactions\".\"Product_Name\" = tank_data.product_name
                        LEFT JOIN 
                            FirstOpenTimeThisMonth first_open ON \"Transactions\".\"Sid\" = first_open.\"Sid\"
                        LEFT JOIN 
                            LatestCloseTime latest_close ON \"Transactions\".\"Sid\" = latest_close.\"Sid\"
                        LEFT JOIN 
                            DeliveryAggregated delivery_data ON \"Transactions\".\"Sid\" = delivery_data.\"Sid\"
                                                            AND tank_data.product_no = delivery_data.product_no
                        WHERE 
                            \"Transaction_Date\" BETWEEN :startDate AND :endDate
                            " . ($site_access !== "All" ? "AND \"Transactions\".\"Sid\" IN (" . implode(',', array_map('intval', $sitelist)) . ")" : "") . "
                        GROUP BY 
                            \"Transactions\".\"Site_Id\", 
                            \"Transactions\".\"Sid\", 
                            \"Product_Name\", 
                            \"Site_List\".\"Site_Name\",
                            tank_data.total_end_volume,
                            tank_data.total_ini_volume,
                            first_open.first_open_time,
                            latest_close.last_close_time,
                            delivery_data.total_delivery_volume
                    "), ['startDate' => $params['Start_Date'], 'endDate' => $params['End_Date']]);



            if ($list == null) {
                return [];
            } else {
                return $list;
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }
    //Find trx list for trx update from modification page
    public function FetchTxnByShift($params, bool &$isfound = true): array
    {
        try {
            $shift_id = is_array($params['Shift_Id']) ? $params['Shift_Id']['Shift_Id'] : 0;
            $openTime = is_array($params['Shift_Id']) ? $params['Shift_Id']['Open_Time'] : '';
            $closeTime = is_array($params['Shift_Id']) ? $params['Shift_Id']['Close_Time'] : '';
            $list = $this->table;
            if ($openTime != '' && $closeTime != '') {
                $list = $list->whereBetween('Transaction_Date', [$openTime, $closeTime]);
            } else {
                $list = $list->where('Shift_Id', $shift_id);
            }
            if (array_key_exists('Sid', $params)) {
                $list = $list->where('Sid', $params['Sid']);
            }
            $list = $list->orderBy('Transaction_Date', 'Desc')
                ->get([
                    'id',
                    'Site_Id',
                    'Transaction_Id',
                    'Transaction_Date',
                    'Pump_No',
                    'Nozzle_No',
                    'Product_Name',
                    'Unit_Price',
                    'MOP',
                    'Amount',
                    'Volume',
                    'Vat_Amount',
                    'Start_Totalizer',
                    'End_Totalizer',
                    'Vehicle_No',
                    'Mobile_No',
                    'ReceivedDate',
                    'Depo_No',          //Order No
                    'Driver_Id',        //Driver Name
                    'Route_Id',         //Cust. No
                    'Route_Id2',        //DSM Name
                    'Route_Id3',        //Cust. Name
                    'Tag_Id',           //Tag No
                    'Odometer',         //Order Qty
                ]);

            if ($list == null) {
                return [];
            } else {
                return $list->toArray();
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }


    //Find trx by transaction table's id
    public function FetchTrxByTranid($params, bool &$isfound = true): array
    {
        try {

            $list = $this->table->where('id', $params)
                ->first([
                    'id',
                    'Sid',
                    'Site_Id',
                    'Transaction_Id',
                    'Transaction_Date',
                    'Pump_No',
                    'Nozzle_No',
                    'Product_Name',
                    'Unit_Price',
                    'MOP',
                    'Amount',
                    'Volume',
                    'Vat_Amount',
                    'Start_Totalizer',
                    'End_Totalizer',
                    'Vehicle_No',
                    'Mobile_No',
                    'ReceivedDate',
                    'Depo_No',          //Order No
                    'Driver_Id',        //Driver Name
                    'Route_Id',         //Cust. No
                    'Route_Id2',        //DSM Name
                    'Route_Id3',        //Cust. Name
                    'Tag_Id',           //Tag No
                    'Odometer',         //Order Qty
                    'Shift_Id'
                ]);


            if ($list == null) {
                return [];
            } else {
                return $list->toArray();
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }


    //get latest transaction of cash for modification 
    public function LatestCashTransDetails($data, bool &$isfound = true): array
    {

        try {
            $list =  $this->table
                ->where('Site_Id', $data['Site_Id'])
                ->where('Product_Name', $data['Product_Name'])
                ->where('Route_Id2', $data['Route_Id2'])
                ->where('MOP', $data['MOP'])
                ->where('Shift_Id', $data['Shift_Id'])
                ->first();
            if ($list == null) {
                return [];
            } else {
                return $list->toArray();
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }

    //update cash transaction for modification
    public function UpdateCashTransForModification($data)
    {
        $updatedate = date('Y-m-d H:i:s'); //print current date for identify
        $update = DB::table('Transactions')
            ->where('MOP', $data['MOP'])
            ->where('Product_Name', $data['Product_Name'])
            ->where('Shift_Id', $data['Shift_Id'])
            ->where('Route_Id2', $data['Attendant'])
            ->update([
                'Volume' => $data['Volume'],
                'Amount' => $data['Amount'],
                'Start_Time' => $updatedate
            ]);
        return $update;
    }

    //update cash transaction for attendant change(old attendant)
    // public function UpdateCashInOldAttendant($data)
    // {
    //     $update = DB::table('Transactions')
    //         ->where('MOP', $data['MOP'])
    //         ->where('Product_Name', $data['Product_Name'])
    //         ->where('Shift_Id', $data['Shift_Id'])
    //         ->update([
    //           'Route_Id2'=> $data['Attendant'],
    //           'Volume' => $data['Volume'],
    //           'Amount' => $data['Amount']
    //         ]);
    //     return $update;
    // }

    public function checktransaction($params, $isfound): array
    {
        try {
            $records = $this->table
                ->where('Site_Id', $params['Site_Id'])
                ->where('Product_Name', $params['Product'])
                ->where('Depo_No', $params['Order_No'])
                ->get()
                ->toArray();
            if ($records == null) {
                return [];
            } else {
                return $records;
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    //Find Product Summary for current month
    public function GetProductSummaryDashboard($params, bool &$isfound = true): array
    {
        try {
            $site_access = Session::get('site_access');
            $sitelist = $site_access;
            $list = DB::table('Transactions')
                ->join('Site_List', 'Site_List.id', '=', 'Transactions.Sid')
                ->select(
                    'Transactions.Site_Id',
                    DB::raw('SUM(CASE WHEN "Product_Name" = \'Petrol\' THEN "Volume" ELSE 0 END) AS accume_sale_petrol'),
                    DB::raw('SUM(CASE WHEN "Product_Name" = \'Diesel\' THEN "Volume" ELSE 0 END) AS accume_sale_diesel'),
                    DB::raw('SUM("Volume") AS Total_Sales')
                )
                ->whereBetween('Transaction_Date', [$params['Start_Date'], $params['End_Date']])
                ->groupBy('Transactions.Site_Id')
                ->orderBy(DB::raw('SUM("Volume")'), 'desc')
                // ->orderBy('Total_Sales')
                ->limit(4);
            if ($site_access == "All") {
                $list = $list->get();
            } else {
                $sitelist = explode(',', $site_access);
                $list = $list->whereIn('Transactions.Sid', $sitelist)->get();
            }
            if ($list == null) {
                return [];
            } else {
                return $list->toArray();
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }

    public function GetdashProductSummary($params, bool &$isfound = true): array
    {
        try {
            // Define the query
            $query = <<<SQL
                    WITH LatestCloseTime AS (
                        SELECT 
                            "ShiftEnd_Manual"."Sid",
                            MAX("Close_Time") AS last_close_time
                        FROM 
                            "ShiftEnd_Manual"
                        GROUP BY 
                            "Sid"
                    ),
                    FirstOpenTimeThisMonth AS (
                        SELECT 
                            "Sid",
                            MIN("Open_Time") AS first_open_time
                        FROM 
                            "ShiftEnd_Manual"
                        WHERE 
                            DATE_TRUNC('month', "Open_Time") = DATE_TRUNC('month', CURRENT_DATE)
                        GROUP BY 
                            "Sid"
                    ),
                    TankVolumesForLastClose AS (
                        SELECT 
                            "ShiftEnd_Manual"."Sid",
                            tank_data.tank_json ->> 'Product_Name' AS product_name,
                            (tank_data.tank_json ->> 'Product_No')::smallint AS product_no,
                            (tank_data.tank_json ->> 'End_Volume')::numeric AS end_volume,
                            0::numeric AS ini_volume
                        FROM 
                            "ShiftEnd_Manual"
                        JOIN 
                            LatestCloseTime ON "ShiftEnd_Manual"."Sid" = LatestCloseTime."Sid"
                                            AND "ShiftEnd_Manual"."Close_Time" = LatestCloseTime.last_close_time
                        CROSS JOIN LATERAL 
                            jsonb_array_elements("ShiftEnd_Manual"."Tank_Json"::jsonb) AS tank_data(tank_json)
                    ),
                    TankVolumesForFirstOpen AS (
                        SELECT 
                            "ShiftEnd_Manual"."Sid",
                            tank_data.tank_json ->> 'Product_Name' AS product_name,
                            (tank_data.tank_json ->> 'Product_No')::smallint AS product_no,
                            0::numeric AS end_volume,
                            (tank_data.tank_json ->> 'Ini_Volume')::numeric AS ini_volume
                        FROM 
                            "ShiftEnd_Manual"
                        JOIN 
                            FirstOpenTimeThisMonth ON "ShiftEnd_Manual"."Sid" = FirstOpenTimeThisMonth."Sid"
                            AND "ShiftEnd_Manual"."Open_Time" = FirstOpenTimeThisMonth.first_open_time
                        CROSS JOIN LATERAL 
                            jsonb_array_elements("ShiftEnd_Manual"."Tank_Json"::jsonb) AS tank_data(tank_json)
                    ),
                    CombinedTankVolumes AS (
                        SELECT * FROM TankVolumesForLastClose
                        UNION ALL
                        SELECT * FROM TankVolumesForFirstOpen
                    ),
                    AggregatedTankData AS (
                        SELECT 
                            "Sid",
                            product_name,
                            product_no,
                            SUM(end_volume) AS total_end_volume,
                            SUM(ini_volume) AS total_ini_volume
                        FROM 
                            CombinedTankVolumes
                        GROUP BY 
                            "Sid", product_name, product_no
                    ),
                    DeliveryAggregated AS (
                        SELECT 
                            "Sid",
                            "Product_No"::smallint AS product_no,
                            SUM("Net_Volume") AS total_delivery_volume
                        FROM 
                            "Deliverydata_Manual"
                        WHERE 
                            "Sys_Gen_Time" BETWEEN :startDate AND :endDate
                        GROUP BY 
                            "Sid", "Product_No"
                    ),
                    FinalAggregatedData AS (
                        SELECT 
                            "Product_Name",    
                            SUM("Volume") AS accume_sale, -- Total volume
                            COALESCE(SUM("Volume") - (tank_data.total_ini_volume - tank_data.total_end_volume + COALESCE(delivery_data.total_delivery_volume, 0)), 0) AS accume_short  
                        FROM 
                            "Site_List"
                        INNER JOIN 
                            "Transactions" ON "Site_List"."id" = "Transactions"."Sid"
                        LEFT JOIN 
                            AggregatedTankData tank_data ON "Transactions"."Sid" = tank_data."Sid"
                                                            AND "Transactions"."Product_Name" = tank_data.product_name
                        LEFT JOIN 
                            FirstOpenTimeThisMonth first_open ON "Transactions"."Sid" = first_open."Sid"
                        LEFT JOIN 
                            LatestCloseTime latest_close ON "Transactions"."Sid" = latest_close."Sid"
                        LEFT JOIN 
                            DeliveryAggregated delivery_data ON "Transactions"."Sid" = delivery_data."Sid"
                                                            AND tank_data.product_no = delivery_data.product_no
                        WHERE 
                            "Transactions"."Site_Id" = :siteId AND
                            "Transaction_Date" BETWEEN :startDate AND :endDate
                        GROUP BY 
                            "Transactions"."Site_Id", 
                            "Product_Name", 
                            tank_data.total_end_volume,
                            tank_data.total_ini_volume,
                            delivery_data.total_delivery_volume
                    )
                    SELECT 
                        'Accume Sale' AS "Data",
                        MAX(CASE WHEN "Product_Name" = 'Diesel' THEN accume_sale ELSE 0 END) AS "Diesel",
                        MAX(CASE WHEN "Product_Name" = 'Petrol' THEN accume_sale ELSE 0 END) AS "Petrol"
                    FROM FinalAggregatedData
                    UNION ALL
                    SELECT 
                        'Accume Short' AS "Data",
                        MAX(CASE WHEN "Product_Name" = 'Diesel' THEN accume_short ELSE 0 END) AS "Diesel",
                        MAX(CASE WHEN "Product_Name" = 'Petrol' THEN accume_short ELSE 0 END) AS "Petrol"
                    FROM FinalAggregatedData;
                    SQL;

            // Execute the query using bindings for dynamic parameters
            $results = DB::select(DB::raw($query), [
                'startDate' => $params['Start_Date'], // Start Date
                'endDate' => $params['End_Date'],     // End Date
                'siteId' => $params['Sid'],           // Site ID
            ]);

            return $results ?? [];
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }


    //search trx by orderno
    public function FindTxnByOrderNo($orderno, bool &$isfound =  true): array
    {
        try {

            $list = $this->table->where('MOP', 'CREDIT')
                ->where('Depo_No', '=', $orderno);


            $list = $list->orderBy('Transaction_Date', 'Desc')
                ->paginate(10, [
                    'Site_Id',
                    'Transaction_Id',
                    'Transaction_Date',
                    'Pump_No',
                    'Nozzle_No',
                    'Product_Name',
                    'Unit_Price',
                    'MOP',
                    'Amount',
                    'Volume',
                    'Vat_Amount',
                    'Start_Totalizer',
                    'End_Totalizer',
                    'Vehicle_No',
                    'Mobile_No',
                    'ReceivedDate',
                    'Depo_No',          //Order No
                    'Driver_Id',        //Driver Name
                    'Route_Id',         //Cust. No
                    'Route_Id2',        //DSM Name
                    'Route_Id3',        //Cust. Name
                    'Tag_Id',           //Tag No
                    'Odometer',         //Order Qty
                    'Shift_Id'
                ]);

            if ($list == null) {
                return [];
            } else {
                //This is for Temp Until Change in  Transaction API
                // Convert the paginated results to an array
                $results = $list->toArray();
                // Iterate through the data and map Product_Name values
                foreach ($results['data'] as &$item) {
                    if ($item['Product_Name'] === 'MS') {
                        $item['Product_Name'] = 'PETROL';
                    } elseif ($item['Product_Name'] === 'HSD') {
                        $item['Product_Name'] = 'DIESEL';
                    }
                }
                // Return the modified results
                return $results;
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }

    //Get MOP Wise Count Of Trx (CARD, CREDIT, MOBILEPAY) For Stor count in ShiftEnd_Manual in ShiftJson
    public function FetchCountOfMOPShiftTrx($params, bool &$isfound = true): array
    {
        try {
            $openTime = is_array($params['Shift_Id']) ? $params['Shift_Id']['Open_Time'] : '';
            $closeTime = is_array($params['Shift_Id']) ? $params['Shift_Id']['Close_Time'] : '';

            $list = DB::table('public.Transactions')
                ->select(
                    DB::raw('count("id") AS count'),
                    DB::raw('SUM("Amount") AS amt')
                )
                ->where('Site_Id', $params['Site_Id'])
                ->where('MOP', $params['MOP'])
                ->whereBetween('Transaction_Date', [$openTime, $closeTime])
                // ->groupBy()
                ->get();

            if ($list == null) {
                return [];
            } else {
                return $list->toArray();
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }


    //Daily Shift Report - Attendant Summary
    public function FindAttendantSummary($params, bool &$isfound =  true): array
    {
        try {
            $openTime = is_array($params['Shift_Id']) ? $params['Shift_Id']['Open_Time'] : '';
            $closeTime = is_array($params['Shift_Id']) ? $params['Shift_Id']['Close_Time'] : '';
            $siteId = $params['Site_Id'];

            $list = DB::table('Transactions')
                ->selectRaw("
                    COALESCE(\"Route_Id2\", 'TOTAL') AS Attendant,
                    SUM(CASE WHEN \"MOP\" = 'CASH' THEN \"Volume\" ELSE 0 END) AS Cash_Sale,
                    SUM(CASE WHEN \"MOP\" = 'CREDIT' THEN \"Volume\" ELSE 0 END) AS Credit_Sale,
                    SUM(CASE WHEN \"MOP\" = 'CARD' THEN \"Volume\" ELSE 0 END) AS Card_Sale,
                    SUM(CASE WHEN \"MOP\" = 'ONLINE' THEN \"Volume\" ELSE 0 END) AS Online_Sale,
                    SUM(CASE WHEN \"MOP\" = 'MOBILEPAY' THEN \"Volume\" ELSE 0 END) AS Mobilepay_Sale,
                    SUM(CASE WHEN \"MOP\" = 'KAZANG' THEN \"Volume\" ELSE 0 END) AS Kazang_Volume,
                    SUM(CASE WHEN \"MOP\" = 'PUMPTEST' THEN \"Volume\" ELSE 0 END) AS PumpTest_Sale,
                    SUM(\"Volume\") AS Total_Sale,
                    SUM(CASE WHEN \"MOP\" = 'CASH' THEN \"Amount\" ELSE 0 END) AS Cash_Sale_Amt,
                    SUM(CASE WHEN \"MOP\" = 'CREDIT' THEN \"Amount\" ELSE 0 END) AS Credit_Sale_Amt,
                    SUM(CASE WHEN \"MOP\" = 'CARD' THEN \"Amount\" ELSE 0 END) AS Card_Sale_Amt,
                    SUM(CASE WHEN \"MOP\" = 'ONLINE' THEN \"Amount\" ELSE 0 END) AS Online_Sale_Amt,
                    SUM(CASE WHEN \"MOP\" = 'MOBILEPAY' THEN \"Amount\" ELSE 0 END) AS Mobilepay_Sale_Amt,
                    SUM(CASE WHEN \"MOP\" = 'KAZANG' THEN \"Amount\" ELSE 0 END) AS Kazang_Sales_Amount,
                    SUM(CASE WHEN \"MOP\" = 'PUMPTEST' THEN \"Amount\" ELSE 0 END) AS PumpTest_Sale_Amt,
                    SUM(\"Amount\") AS Total_Sale_Amt
                        ")
                ->whereBetween('Transaction_Date', [$openTime, $closeTime])
                ->where('Site_Id', $siteId)
                ->groupByRaw('ROLLUP("Route_Id2")')
                // ->havingRaw('Attendant <> ? OR (Total_Sale IS NOT NULL AND Total_Sale > 0)', ['TOTAL'])
                ->orderByRaw('Attendant NULLS LAST')
                ->get();

            if ($list == null) {
                return [];
            } else {
                return $list->toArray();
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }

    //for trx update in bulk (shift data verified and update flag for tally data visible)
    public function UpdateTrxForShiftverification($params, bool &$isupdate = true): int
    {
        try {
            $shift_id = is_array($params['Shift']) ? $params['Shift']['Shift_Id'] : 0;
            $openTime = is_array($params['Shift']) ? $params['Shift']['Open_Time'] : '';
            $closeTime = is_array($params['Shift']) ? $params['Shift']['Close_Time'] : '';
            $update = $this->table->where('Site_Id', $params['Site_Id']);

            if ($shift_id === 0) {
                $update = $update->where('Shift_Id', $shift_id);
            } else {
                $update = $update->whereBetween('Transaction_Date', [$openTime, $closeTime]);
            }
            $update = $update->update([
                'isShiftVerified' => 1, //set 1 when shift is verified
            ]);
            return $update;
        } catch (Exception $e) {
            $isupdate = false;
            $this->WriteModelException($e);
            return 0;
        }
    }
    //update next shift's transaction when modify shift close time
    public function UpdateTrxDateByShift($data)
    {
        try {
            $update = DB::table('Transactions')
                ->where('Sid', $data['Sid'])
                ->where('Shift_Id', $data['Shift_Id'])
                ->update([
                    'Transaction_Date' => $data['Transaction_Date']
                ]);
            return $update;
        } catch (Exception $ex) {
            $this->WriteModelException($ex);
            return [];
        }
    }

    //Daily Sales Summary Report(12032025)
    public function GetDailySalesSummary($sitelist, $data, $isfound): array
    {
        try {

            $list = DB::table('Transactions')
                ->join('Site_List', 'Site_List.id', '=', 'Transactions.Sid');
            if (is_array($sitelist)) {
                $list = $list->whereIn('Site_List.id', $sitelist);
            }
            $list = $list
                ->selectRaw('
                    "Site_List"."id",
                    "Site_List"."Site_Id",
                    "Site_List"."Site_Name",
                    "Site_List"."Target_Sale" as target,
                    ROUND(SUM(CASE 
                        WHEN "Transaction_Date" BETWEEN ? AND ? 
                        THEN "Volume" ELSE 0 END), 2) AS "daily",
                    ROUND(SUM(CASE 
                        WHEN "Transaction_Date" BETWEEN DATE_TRUNC(\'month\', ?::timestamp) 
                        AND ? 
                        THEN "Volume" ELSE 0 END), 2) AS "mtd",
                    ROUND((SUM(CASE 
                        WHEN "Transaction_Date" BETWEEN DATE_TRUNC(\'month\', ?::timestamp) 
                        AND ? 
                        THEN "Volume" ELSE 0 END) / ?) * ?, 2) AS "projected",
                    ROUND((SUM(CASE 
                        WHEN "Transaction_Date" BETWEEN DATE_TRUNC(\'month\', ?::timestamp) 
                        AND ? 
                        THEN "Volume" ELSE 0 END) / NULLIF("Site_List"."Target_Sale", 0)) * 100, 2) AS "achieve"
                ', [
                    $data['SelectedDate_Start'],
                    $data['SelectedDate_End'],
                    $data['Monthstart'],
                    $data['SelectedDate_End'],
                    $data['Monthstart'],
                    $data['SelectedDate_End'],
                    $data['No_Of_Days'],
                    $data['No_of_Days_Month'],
                    $data['Monthstart'],
                    $data['SelectedDate_End']
                ])
                ->whereNotIn('MOP', ['PUMPTEST'])
                ->groupBy('Site_List.id', 'Site_List.Site_Id', 'Site_List.Site_Name', 'Site_List.Target_Sale')
                ->orderby('Site_List.Site_Id')
                ->get();

            if ($list == null) {
                return [];
            } else {
                return $list->toArray();
            }
        } catch (Exception $ex) {
            $this->WriteModelException($ex);
            return [];
        }
    }

    //Find All CARD Type Which is saved in Trx Table
    public function FindCardTypesOfTrx(bool &$isfound = true): array
    {
        try {
            //group by Depo_No
            $records = $this->table->select('Depo_No as Card_Type')
                ->Where('MOP', 'CARD')
                ->groupby('Depo_No')
                ->get()
                ->toArray();
            if ($records == null) {
                return [];
            } else {
                return $records;
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }


    ///************************************************************************************************************ */
    //Tally sales report(Tally Relatad 3)( it is tally's impo. function which generate tally ) (please check it before edit Match it with regular query)
    public function GetTallySalesDataTEST(array $params, bool &$isfound = true): array
    {
        try {
            // ===================================== ====================================== 
            // Tally Calculation
            // ============================================================================  
            // vatprice = 16% unitprice
            // baseprice = unitprice - vatprice
            // amount = qty * basprice
            // vatamount = grandamount - amount

            // Base price = unitprice/1.16 = 30.05/1.16 = 25.9052
            // vatprice= Baseprice*0.16 = 25.9052*0.16 = 4.1448
            // amount = qty * basprice = 747.71*25.9052 = 19,369.5770
            // vatamount = vatprice*qty = 747.71*4.1448 = 3,099.10
            // Grandtotal = Vatamount+Amount = 3,099.10+19,369.5770 = 22,468.677
            // ========================================================================================

            $finalarray = [];
            $Tallyconditions = "";
            $TallyconditionsPrepaid = "";
            //For CASH,CARD(AND t."isShiftVerified" = 1 ),For CREDIT(AND \"isShiftVerified\" = 1 )(Put this condition while fuction enable that isshiftverified) both query
            if (is_array($params)) {
                foreach ($params as $siteData) {
                    if (isset($siteData['Site_Id']) && isset($siteData['ShiftCode'])) {
                        $sitelist = implode("','", (array) $siteData['Site_Id']);
                        $TallyconditionsPrepaid = "AND \"Transactions\".\"Site_Id\" IN ('" . $sitelist . "')";
                        $Tallyconditions = 'AND t."Site_Id" IN (' . "'" . $sitelist . "'" . ')';

                        // Loop through each shift dynamically
                        foreach ($siteData['ShiftCode'] as $shift) {
                            $startDateKey = "Shift{$shift}_start_date";
                            $endDateKey = "Shift{$shift}_end_date";

                            // Ensure shift start and end dates are present
                            if (!empty($siteData[$startDateKey]) && !empty($siteData[$endDateKey])) {
                                $startDate = $siteData[$startDateKey];
                                $endDate = $siteData[$endDateKey];

                                // ===================== Shift-wise Cash/Card/MobilePay Transactions ===================== //
                                $shiftCashCardQuery = '
                                    SELECT
                                        t."Sid",
                                        t."Site_Id",                            
                                        s."Site_Name",
                                        SUM(t."Volume") AS tot_volume,
                                        s."Site_Name" AS ro_name,
                                        t."Depo_No" AS order_no,
                                        t."MOP",
                                        ROUND(t."Unit_Price" / 1.16, 4) AS base_price,
                                        ROUND((t."Unit_Price" / 1.16) * 0.16, 4) AS vat_price,
                                        ROUND(SUM(t."Volume" * (t."Unit_Price" / 1.16)), 4) AS amount,
                                        ROUND(SUM(t."Volume" * ((t."Unit_Price" / 1.16) * 0.16)), 4) AS vat_amount,
                                        ROUND(SUM(t."Volume" * (t."Unit_Price" / 1.16)) + SUM(t."Volume" * ((t."Unit_Price" / 1.16) * 0.16)), 4) AS grand_amount,
                                        t."Product_Name",
                                        \'Shift ' . $shift . '\' AS shift,
                                        CASE
                                            WHEN UPPER(t."MOP") = \'CARD\' THEN 
                                                CONCAT(t."Depo_No", \'  \', s."Site_Name", \'  \', SUM(t."Volume"))
            
                                            WHEN UPPER(t."MOP") = \'MOBILEPAY\' THEN 
                                                CONCAT(t."Depo_No", \'  \', s."Site_Name", \'  \', SUM(t."Volume"))
                                            ELSE
                                                CONCAT(\'Shift ' . $shift . ' - \', t."MOP", \' Sale - \', t."Product_Name", \'-\', SUM(t."Volume"))
                                        END AS Narration,                             
                                        CONCAT(t."Product_Name", \' \', s."Site_Name") AS SKUName
                                    FROM "Transactions" t
                                    JOIN "Site_List" s ON s."id" = t."Sid"
                                    WHERE t."Volume" != 0 AND t."isShiftVerified" = 1
                                    AND UPPER(t."MOP") IN (\'CASH\', \'CARD\',\'MOBILEPAY\')
                                    ' . $Tallyconditions . '
                                    AND t."Transaction_Date" BETWEEN :startDate AND :endDate
                                    GROUP BY
                                        t."Sid",
                                        t."Site_Id",                            
                                        s."Site_Name",
                                        t."MOP",
                                        t."Product_Name",
                                        t."Unit_Price",
                                        t."Depo_No"
                                    ORDER BY t."Site_Id" ASC, t."MOP" DESC';

                                // Run the query for the shift and add results to the results array
                                $shiftResults = DB::select(DB::raw($shiftCashCardQuery), [
                                    'startDate' => $startDate,
                                    'endDate' => $endDate,
                                ]);

                                $finalarray = array_merge($finalarray, $shiftResults);

                                // ===================== Shift-wise Prepaid Transactions (Credit/Online) ===================== //
                                $shiftPrepaidQuery = "
                                    SELECT
                                        \"Transactions\".\"Sid\",
                                        \"Transactions\".\"Site_Id\",                            
                                        \"Transactions\".\"Route_Id3\"  AS Site_Name,
                                        \"Site_List\".\"Site_Name\" as ro_name,                 
                                        (\"Volume\") AS tot_volume,
                                        \"MOP\",
                                        \"Transactions\".\"Depo_No\" as order_no,
                                        \"Transactions\".\"Vehicle_No\",
                                        ROUND(\"Unit_Price\" / 1.16 , 4) AS base_price,
                                        ROUND((\"Unit_Price\" / 1.16) * 0.16 , 4) AS vat_price,
                                        ROUND(SUM(\"Unit_Price\" / 1.16) * \"Volume\" , 4) AS amount,
                                        ROUND(SUM(\"Volume\" * (\"Unit_Price\" / 1.16) * 0.16), 4) AS vat_amount,
                                        ROUND(SUM(\"Volume\" * (\"Unit_Price\" / 1.16)) + SUM(\"Volume\" * (\"Unit_Price\" / 1.16) * 0.16), 4) AS grand_amount,
                                        \"Product_Name\",
                                        'Shift " . $shift . "' AS shift,
                                        CONCAT( \"Transactions\".\"Depo_No\",' ',\"Site_List\".\"Site_Name\",' ',\"Volume\") AS Narration,
                                        CONCAT(\"Product_Name\", ' ', \"Site_List\".\"Site_Name\") AS SKUName
                                    FROM \"Transactions\"
                                    JOIN \"Site_List\" ON \"Site_List\".\"id\" = \"Transactions\".\"Sid\"
                                    WHERE \"Volume\" != 0 AND \"isShiftVerified\" = 1
                                    $TallyconditionsPrepaid
                                    AND UPPER(\"MOP\") IN ('CREDIT', 'ONLINE')
                                    AND \"Transaction_Date\" BETWEEN :startDate AND :endDate
                                    GROUP BY \"Transactions\".\"Sid\", \"Transactions\".\"Site_Id\", \"MOP\", \"Site_List\".\"Site_Name\", \"Product_Name\", \"Unit_Price\", \"Transactions\".\"Route_Id3\",
                                    \"Transactions\".\"Vehicle_No\", \"Transactions\".\"Depo_No\", \"Volume\", \"Amount\"
                                    ORDER BY \"Transactions\".\"Site_Id\" ASC, \"MOP\" DESC";

                                // Run the query for prepaid transactions
                                $shiftPrepaidResults = DB::select(DB::raw($shiftPrepaidQuery), [
                                    'startDate' => $startDate,
                                    'endDate' => $endDate,
                                ]);

                                $finalarray = array_merge($finalarray, $shiftPrepaidResults);
                            }
                        }
                    }
                }
            }
            return empty($finalarray) ? [] : $finalarray;
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }
    ///************************************************************************************************************ */

    //Find cash for this attendant by site use for Stock Transfer
    public function Fetchcash($findcash, bool &$isfound = true): array
    {
        try {
            $records = $this->table
                ->where('Sid', $findcash['Sid'])
                ->where('Site_Id', $findcash['Site_Id'])
                ->where('Shift_Id', $findcash['Shift_Id'])
                ->where('MOP', $findcash['MOP'])
                ->where('Product_Name', $findcash['Product_Name'])
                ->where('Route_Id2', $findcash['Route_Id2'])
                ->selectRaw('id,"Unit_Price","Amount",SUM("Volume") as total_volume')
                ->groupBy('id')
                ->orderBy('id')
                ->get();
            if ($records == null) {
                return [];
            } else {
                return $records->toArray();
            }
            return $records->toArray();
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    // public function GetDailyTrnDSMData($params, bool &$isfound =  true): array
    // {
    //     try {
    //         $openTime = is_array($params['Shift_Id']) ? $params['Shift_Id']['Open_Time'] : '';
    //         $closeTime = is_array($params['Shift_Id']) ? $params['Shift_Id']['Close_Time'] : '';
    //         $siteId = $params['Site_Id'];

    //         $list = 

    //         if ($list == null) {
    //             return [];
    //         } else {
    //             return $list->toArray();
    //         }
    //     } catch (Exception $e) {
    //         $isfound = false;
    //         $this->WriteModelException($e);
    //         return [];
    //     }
    // }
    public function GetDailyTrnDSMData($params, bool &$isfound = true): array
    {
        try {
            $shiftId = $params['Shift_Id']['Shift_Id'];
            $siteId = $params['Site_Id'];

            $query = <<<SQL
                WITH dsm_deposit AS (
                    SELECT 
                        dsm_data->>'User_Name' AS "User_Name",
                        dsm_data->>'Deposit_Amount' AS "Deposit_Amount"
                    FROM (
                        SELECT 
                            jsonb_array_elements("ShiftEnd_Manual"."DSM_Deposit_Json"::jsonb->'Card'->'shiftdata_dsm') AS dsm_data
                        FROM "ShiftEnd_Manual"
                        WHERE "Site_Id" = :site_id AND "Shift_Id" = :shift_id
                    ) AS sub
                ),
                main_data AS (
                    SELECT 
                        t."Route_Id2" AS "DSM_Name",
                        COALESCE(CAST(d."Deposit_Amount" AS NUMERIC), 0) AS "Cash_Deposit",
                        SUM(CASE WHEN t."MOP" = 'CASH' THEN t."Amount" ELSE 0 END) AS "Cash",
                        SUM(CASE WHEN t."MOP" = 'CREDIT' THEN t."Amount" ELSE 0 END) AS "Credit",
                        SUM(CASE WHEN t."MOP" = 'ONLINE' THEN t."Amount" ELSE 0 END) AS "Online",
                        SUM(CASE WHEN t."MOP" = 'CARD' THEN t."Amount" ELSE 0 END) AS "Card",
                        SUM(CASE WHEN t."MOP" = 'MOBILEPAY' THEN t."Amount" ELSE 0 END) AS "MobilePay"
                    FROM 
                        "Transactions" t
                    LEFT JOIN 
                        dsm_deposit d ON d."User_Name" = t."Route_Id2"
                    WHERE 
                        t."Site_Id" = :site_id AND t."Shift_Id" = :shift_id
                    GROUP BY 
                        t."Route_Id2", d."Deposit_Amount"
                )
                
                SELECT * FROM main_data
                
                UNION ALL
                
                SELECT 
                    'Total' AS "DSM_Name",
                    SUM("Cash_Deposit"),
                    SUM("Cash"),
                    SUM("Credit"),
                    SUM("Online"),
                    SUM("Card"),
                    SUM("MobilePay")
                FROM main_data
                
                -- ORDER BY "DSM_Name";
                SQL;

            $list = DB::select($query, [
                'site_id' => $siteId,
                'shift_id' => $shiftId,
            ]);

            return $list ?? [];
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }

    // MTD Summary Report
    public function GetMTDSummaryData($params, bool &$isfound = true): array
    {
        try {
            $results = DB::select("
                WITH discounts AS (
                    SELECT 
                        cd.\"Customer_No\",
                        MAX(CASE WHEN item->>'Product' = 'Petrol' THEN item->>'Discount' END) AS Petrol_Discount,
                        MAX(CASE WHEN item->>'Product' = 'Diesel' THEN item->>'Discount' END) AS Diesel_Discount
                    FROM \"Customer_Details\" cd,
                    LATERAL jsonb_array_elements(cd.\"Discount_Jsonb\") AS item
                    GROUP BY cd.\"Customer_No\"
                )
                
                SELECT 
                    cd.\"Customer_No\",
                    cd.\"Customer_Name\",
    
                    COALESCE(SUM(t.\"Volume\") FILTER (WHERE t.\"Product_Name\" = 'Petrol'), 0) AS Petrol_Volume,
                    COALESCE(SUM(t.\"Volume\") FILTER (WHERE t.\"Product_Name\" = 'Diesel'), 0) AS Diesel_Volume,
                    COALESCE(SUM(t.\"Volume\") FILTER (WHERE t.\"Product_Name\" IN ('Petrol', 'Diesel')), 0) AS Total_Volume,
    
                    COALESCE(SUM(t.\"Amount\") FILTER (WHERE t.\"Product_Name\" = 'Petrol'), 0) AS Petrol_Amount,
                    COALESCE(SUM(t.\"Amount\") FILTER (WHERE t.\"Product_Name\" = 'Diesel'), 0) AS Diesel_Amount,
                    COALESCE(SUM(t.\"Amount\") FILTER (WHERE t.\"Product_Name\" IN ('Petrol', 'Diesel')), 0) AS Total_Amount,
                    
                    ROUND(COALESCE(SUM(t.\"Amount\") FILTER (WHERE t.\"Product_Name\" = 'Petrol') * 84 / 100, 0), 2) AS Petrol_Amount1,
                    ROUND(COALESCE(SUM(t.\"Amount\") FILTER (WHERE t.\"Product_Name\" = 'Diesel') * 84 / 100, 0), 2) AS Diesel_Amount1,
                    ROUND(COALESCE(SUM(t.\"Amount\") FILTER (WHERE t.\"Product_Name\" IN ('Petrol', 'Diesel')) * 84 / 100, 0), 2) AS Total_Amount1,
    
                    ROUND(
                        COALESCE(SUM(t.\"Amount\") FILTER (WHERE t.\"Product_Name\" = 'Petrol'), 0) /
                        NULLIF(COALESCE(SUM(t.\"Volume\") FILTER (WHERE t.\"Product_Name\" = 'Petrol'), 0), 0), 2
                    ) AS Petrol_Price,
    
                    ROUND(
                        COALESCE(SUM(t.\"Amount\") FILTER (WHERE t.\"Product_Name\" = 'Diesel'), 0) /
                        NULLIF(COALESCE(SUM(t.\"Volume\") FILTER (WHERE t.\"Product_Name\" = 'Diesel'), 0), 0), 2
                    ) AS Diesel_Price,
    
                    d.Petrol_Discount,
                    d.Diesel_Discount
    
                FROM \"Transactions\" t
                JOIN \"Customer_Details\" cd ON t.\"Route_Id\" = cd.\"Customer_No\"
                LEFT JOIN discounts d ON d.\"Customer_No\" = cd.\"Customer_No\"
    
                WHERE cd.\"Country\" = :division_id
                  AND t.\"Transaction_Date\" BETWEEN :start_date AND :end_date
    
                GROUP BY cd.\"Customer_No\", cd.\"Customer_Name\", d.Petrol_Discount, d.Diesel_Discount
                ORDER BY cd.\"Customer_No\"
            ", [
                'division_id' => $params['Division_Id'],
                'start_date' => $params['Start_Date'],
                'end_date' => $params['End_Date'],
            ]);

            return $results;
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }

    //Approve - Get Finance Data 
    public function GetFinanceDatForApprove($params, bool &$isfound = true): array
    {
        try {
            $siteId = $params['Site_Id'];
            $startDate = $params['Start_Date'];
            $endDate = $params['End_Date'];

            $data = DB::table('Transactions as trx')
                ->join('ShiftEnd_Manual as sm', function ($join) {
                    $join->on('sm.Sid', '=', 'trx.Sid')
                        ->on('trx.Shift_Id', '=', 'sm.Shift_Id');
                })
                ->select([
                    'sm.id as shiftprimarykey',
                    'sm.Sid',
                    'trx.Site_Id',
                    'trx.Shift_Id',
                    'sm.Shift_No',
                    DB::raw('CHR(64 + sm."Shift_No"::int) AS Shift_No_Letter'),
                    'sm.Open_Time',
                    'sm.Close_Time',
                    'sm.isShiftVerified',
                    DB::raw('SUM(CASE WHEN trx."MOP" = \'CASH\' THEN trx."Amount" ELSE 0 END) AS cash_total'),
                    DB::raw('SUM(CASE WHEN trx."MOP" = \'CARD\' AND trx."Depo_No" = \'FNB\' THEN trx."Amount" ELSE 0 END) AS card_fnb_total'),
                    DB::raw('SUM(CASE WHEN trx."MOP" = \'CARD\' AND trx."Depo_No" = \'BOK\' THEN trx."Amount" ELSE 0 END) AS card_bok_total'),
                    DB::raw('SUM(CASE WHEN trx."MOP" = \'CARD\' AND trx."Depo_No" = \'TINGG\' THEN trx."Amount" ELSE 0 END) AS card_tingg_total'),
                    DB::raw('SUM(CASE WHEN trx."MOP" = \'CARD\' AND trx."Depo_No" = \'FCB\' THEN trx."Amount" ELSE 0 END) AS card_fcb_total'),
                    DB::raw('(sm."Shift_Json"->0->>\'DepositSale_Amount\')::numeric AS deposit_sale_amount'),
                ])
                ->where('trx.Site_Id', $siteId)
                ->whereBetween(DB::raw('DATE(trx."Transaction_Date")'), [$startDate, $endDate])
                ->whereIn('trx.MOP', ['CARD', 'CASH'])
                ->whereIn('sm.isShiftVerified', [1, 2])
                ->groupBy(
                    'sm.id',
                    'sm.Sid',
                    'trx.Site_Id',
                    'trx.Shift_Id',
                    'sm.Shift_No',
                    'sm.Open_Time',
                    'sm.Close_Time',
                    'sm.Shift_Json',
                    'sm.isShiftVerified'
                )
                ->get();

            if ($data == null) {
                return [];
            } else {
                return $data->toArray();
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }

    //for irregular trx
    public function FindirregularTxnByDate($params, bool &$isfound = true): array
    {
        try {
            // DB::enableQueryLog();
            $GetColumns = [
                'Transactions.id',
                'Transactions.Site_Id',
                'Transactions.Pump_No',
                'Transactions.Nozzle_No',
                'Transactions.Product_Name',
                'Transactions.Sid',
                'Site_List.Site_Name',
                'Transactions.Transaction_Id',
                'Transactions.Transaction_Date',
                'Transactions.Volume',
                'Transactions.Start_Totalizer',
                'Transactions.End_Totalizer',
            ];
            $list = $this->table
                ->leftjoin("Site_List", "Transactions.Sid", '=',  'Site_List.id')
                ->where('Transactions.Site_Id', $params['Site_Id'])
                ->whereBetween('Transactions.Transaction_Date', [$params['Start_Date'], $params['End_Date']]);
            $list = $list->orderBy('Transactions.Site_Id', 'Desc')
                ->orderBy('Transactions.Start_Totalizer', 'Desc')

                ->where('Transactions.Volume', '!=', '0')
                // ->paginate(500, $GetColumns);
                ->get($GetColumns);
            // $data = DB::getQueryLog();
            // Log::alert($data);
            if ($list == null) {
                return [];
            } else {
                return  $list->toArray();
            }
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }
}
