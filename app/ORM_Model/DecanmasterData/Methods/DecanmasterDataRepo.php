<?php

namespace App\ORM_Model\DecanmasterData\Methods;

use App\ORM_Model\DecanmasterData\Decanmaster_Data;
use App\ORM_Model\ORM_Base\BaseRepository;
use Exception;

class DecanmasterDataRepo extends BaseRepository implements DecanmasterDataInterface
{
    public function __construct(Decanmaster_Data $delivery)
    {
        parent::__construct($delivery);
        $this->table = $delivery;
    }
    /**
     * Save and return if isreturn=true else only save
     * @return null|array
     */
    public final function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            // $params['ReceivedDate'] = date('Y-m-d H:i:s');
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
            $params['ReceivedDate'] = date('Y-m-d H:i:s');
            if ($isreturn) {
                $records = $this->UpdateTapRecord($params, $primarykey, $issaved);
                if (!$issaved && $records === null) {
                    throw new Exception("Exception thrown : " . static::class . " Model Update (Update Tap Record) failed");
                } else {
                    return $records;
                }
            } else {
                $issaved = $this->UpdateRecord($params, $primarykey);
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
            $records = $this->FindBy($data);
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

    public function FindByDate($params, bool &$isfound = true): array
    {
        try {
            $list = $this->table->whereBetween('Sys_Gen_Time', [$params['Start_Date'], $params['End_Date']]);
            if (array_key_exists('Sid', $params)) {
                $list = $list->where('Sid', $params['Sid']);
            }
            $list = $list->orderBy('Sys_Gen_Time', 'Desc')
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

    public function GetReconcilationDelivery(array $params = []): array
    {
        try {
            $fromdate = date('Y-m-d H:i:s', strtotime($params['Start_Shift']));
            $todate = date('Y-m-d H:i:s', strtotime($params['End_Shift']));
            $list = $this->table->whereBetween('Start_Time', [$fromdate, $todate]);
            if (array_key_exists('Sid', $params)) {
                $list = $list->where('Sid', $params['Sid']);
            }
            $list = $list->select([
                'Invoice_Date',
                'Start_Time',
                'Tank_No',
                'Net_Volume'
            ])
                ->orderBy('Invoice_Date', 'Asc')
                ->get();
            return $list->toArray();
        } catch (DecanmasterDataExceptions $ex) {
            $this->StoreException($ex);
            return [];
        }
    }

    public function GetDivisionwiseReceipt(array $params, $sitelist, bool &$isfound = true): array
    {
        try {
            $result = $this->table::join("Site_List", "Delivery_Data.Sid", "=", "Site_List.id")
                ->whereBetween('Start_Time', [$params['Start_Date'], $params['End_Date']])
                ->where("Site_List.District_Id", $params['District_Id']);
            if (is_array($sitelist)) {
                $result = $result->whereIn('Sid', $sitelist);
            }
            $result = $result->groupBy([
                'Delivery_Data.Site_Id',
                'Site_List.Site_Name'
            ]);
            if ($params['Report_Type'] == 1) {  // Day wise (1)
                $result = $result->groupByRaw('delivery_date')->orderBy('delivery_date')
                    ->selectRaw('"Delivery_Data"."Site_Id", "Site_List"."Site_Name", SUM("Net_Volume") as actual_qty, SUM("Invoice_Qty") as invoice_qty, 
                         TO_CHAR(date_trunc(' . "'day'" . ', "Delivery_Data"."Start_Time"),' . "'YYYY-mm-dd'" . ') as delivery_date')
                    ->get();
            } else {                            // Month wise (2)
                $result = $result->groupByRaw('delivery_month')->orderBy('delivery_month')
                    ->selectRaw('"Delivery_Data"."Site_Id", "Site_List"."Site_Name", SUM("Net_Volume") as actual_qty, SUM("Invoice_Qty") as invoice_qty,
                         TO_CHAR(DATE_TRUNC(' . "'month'" . ', "Delivery_Data"."Start_Time"), ' . "'Month - YYYY'" . ')  AS  delivery_month')
                    ->get();
            }
            if ($result == null) {
                return [];
            } else {
                return $result->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    // public function CheckStatus(array $params): array
    // {
        
    // }
}
