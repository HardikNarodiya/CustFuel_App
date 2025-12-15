<?php

namespace App\ORM_Model\PriceChange\Methods;

use App\Helper\DateTimeHelper;
use App\ORM_Model\ORM_Base\BaseRepository;
use App\ORM_Model\PriceChange\Price_Change;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PriceChangeRepo extends BaseRepository implements PriceChangeInterface
{
    public function __construct(Price_Change $priceChange)
    {
        parent::__construct($priceChange);
        $this->table = $priceChange;
    }

    /**
     * Save and return if isreturn=true else only save
     * @return null|array
     */
    public final function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
    {
        try {
            $data['Sid'] = $params['Sid'];
            $data['Create_Date'] = date('Y-m-d H:i:s');
            if (array_key_exists('Site_Id', $params)) {
                $data['Site_Id'] = $params['Site_Id'];
            }
            if (array_key_exists('Date_Time', $params)) {
                $data['Date_Time'] = $params['Date_Time'];
            }
            if (array_key_exists('Product_No', $params)) {
                $data['Product_No'] = $params['Product_No'];
            }
            if (array_key_exists('Global_Id', $params)) {
                $data['Global_Id'] = $params['Global_Id'];
            }
            if (array_key_exists('New_Price', $params)) {
                $data['New_Price'] = $params['New_Price'];
            }
            if (array_key_exists('Old_Price', $params)) {
                $data['Old_Price'] = $params['Old_Price'];
            }
            if (array_key_exists('Status', $params)) { //status 0 = pending, 1 applied, 2 uploaded(Fcc received), 3 approved by admin
                $data['Status'] = $params['Status'];
            }
            if (array_key_exists('Create_By', $params)) {
                $data['Create_By'] = $params['Create_By'];
            }
            if (array_key_exists('Create_Date', $params)) {
                $data['Create_Date'] = $params['Create_Date'];
            }
            if (array_key_exists('Apply_Date', $params)) {
                $data['ToDate'] = $params['Apply_Date'];
            }
            if (array_key_exists('ROReceiveDate', $params)) {
                $data['ROReceiveDate'] = $params['ROReceiveDate'];
            }
            if (array_key_exists('PriceType', $params)) {
                $data['PriceType'] = $params['PriceType'];
            }
            if (array_key_exists('Erp_Price', $params)) {
                $data['Erp_Price'] = $params['Erp_Price'];
            }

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
            $data['Modified_Date'] = date('Y-m-d H:i:s');
            if (array_key_exists('Site_Id', $params)) {
                $data['Site_Id'] = $params['Site_Id'];
            }
            if (array_key_exists('Date_Time', $params)) {
                $data['Date_Time'] = $params['Date_Time'];
            }
            if (array_key_exists('Product_No', $params)) {
                $data['Product_No'] = $params['Product_No'];
            }
            if (array_key_exists('Global_Id', $params)) {
                $data['Global_Id'] = $params['Global_Id'];
            }
            if (array_key_exists('New_Price', $params)) {
                $data['New_Price'] = $params['New_Price'];
            }
            if (array_key_exists('Old_Price', $params)) {
                $data['Old_Price'] = $params['Old_Price'];
            }
            if (array_key_exists('Status', $params)) { //status 0 = pending, 1 applied, 2 uploaded(Fcc received), 3 approved by admin
                $data['Status'] = $params['Status'];
            }
            if (array_key_exists('Create_By', $params)) {
                $data['Create_By'] = $params['Create_By'];
            }
            if (array_key_exists('Create_Date', $params)) {
                $data['Create_Date'] = $params['Create_Date'];
            }
            if (array_key_exists('Modified_By', $params)) {
                $data['Modified_By'] = $params['Modified_By'];
            }
            if (array_key_exists('Modified_Date', $params)) {
                $data['Modified_Date'] = $params['Modified_Date'];
            }
            if (array_key_exists('Status', $params)) {
                $data['Status'] = $params['Status'];
            }
            if (array_key_exists('Apply_Date', $params)) {
                $data['ToDate'] = $params['Apply_Date'];
            }
            if (array_key_exists('ROReceiveDate', $params)) {
                $data['ROReceiveDate'] = $params['ROReceiveDate'];
            }
            if (array_key_exists('PriceType', $params)) {
                $data['PriceType'] = $params['PriceType'];
            }
            if (array_key_exists('Erp_Price', $params)) {
                $data['Erp_Price'] = $params['Erp_Price'];
            }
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
            // $records = $this->FindBy($data);     //get all

            $records = $this->table->where($data)
                ->get([
                    'Site_Id',
                    'Date_Time',
                    'Product_No',
                    'New_Price',
                    'Old_Price',
                    'Status',
                    'Create_By',
                    'Create_Date'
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

    public function GetRecordBYid($data, bool &$isfound = true): ?array
    {
        try {
            $records = $this->table->where('Sid', $data['Sid'])
                ->where('Product_No', $data['Product_No'])
                ->get();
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

    //This function is use when api request of fetch price (Working)
    public function FetchPriceForRO($sid, $datetime, &$issuccess): array
    {
        try {
            // $price = $this->table->where('Date_Time', '>=', $datetime)
            //     ->where('Sid', $sid)
            //     ->where('Status', 3)  // get only approved row which flag is 3
            //     ->orderby('id', 'desc')
            //     ->get([
            //         'id',
            //         'Product_No',
            //         'New_Price',
            //         'Status',
            //         'Date_Time',
            //         'Create_Date',
            //     ]);     

            /* Update New query for fetch price only get latest with product */
            $siteCondition = ' AND pc."Sid" IN (' . $sid . ')';

            $price = DB::select(
                DB::raw("
                                SELECT 
                                    DISTINCT(\"id\"), 
                                    \"Product_No\", 
                                    \"New_Price\", 
                                    \"Status\", 
                                    \"Date_Time\", 
                                    \"Create_Date\"                                    
                                FROM 
                                    (
                                        SELECT 
                                            pc.\"id\", 
                                            pc.\"Product_No\", 
                                            pc.\"New_Price\", 
                                            pc.\"Status\", 
                                            pc.\"Date_Time\", 
                                            pc.\"Create_Date\", 
                                            ROW_NUMBER() OVER (
                                                PARTITION BY pc.\"Site_Id\", pl.\"Product_Name\"
                                                ORDER BY pc.\"Create_Date\" DESC
                                            ) AS rn
                                        FROM 
                                            \"Price_Change\" AS pc
                                        JOIN 
                                            \"Product_List\" AS pl 
                                        ON 
                                            pc.\"Product_No\" = pl.\"Product_No\" and pc.\"Site_Id\"= pl.\"Site_Id\"
                                        WHERE                                       
                                             pc.\"Status\" In ('3')
                                             and  pc.\"Date_Time\" >= ?
                                              $siteCondition                                           
                                    ) AS Ranked_Price_Change
                                WHERE 
                                    rn = 1
                                ORDER BY 
                                    \"Create_Date\" DESC;
                            "),
                [$datetime] // date time is validates that fetch data should be within 2 days from current
            );
            if ($price == null) {
                return [];
            } else {
                // return $price->toArray();
                return $price;
            }
        } catch (Exception $ex) {
            $issuccess = false;
            $this->WriteModelException($ex);
            return [];
        }
    }
    public function FindPriceChangeById($sid, $productno, $datetime, &$issuccess): array
    {
        try {
            $where = [
                'Sid' => $sid,
                'Product_No' => $productno,
                'Date_Time' => date('Y-m-d H:i:s', strtotime($datetime)),
            ];
            $price = $this->FindFirst($where);
            if ($price == null) {
                return [];
            } else {
                return $price->toArray();
            }
        } catch (PriceChangeExceptions $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //use for pricelist on pricechange
    public function GetPendingPriceBySiteid($sitelist, bool &$isfound = true): array
    {
        try {
            $siteCondition = '';
            // if (is_array($sitelist) && !empty($sitelist)) {
            //     // Convert array to a comma-separated string and wrap in parentheses
            //     $siteListString = implode(',', array_map('intval', $sitelist));
            //     $siteCondition = ' AND pc."Sid" IN (' . $siteListString . ')';
            // }
            if (is_array($sitelist) && !empty($sitelist) && $sitelist[0] != -1) {
                // Convert array to a comma-separated string with each value wrapped in single quotes
                $siteListString = implode(',', array_map(function ($site) {
                    return "'" . addslashes($site) . "'";
                }, $sitelist));
                $siteCondition = ' AND pc."Site_Id" IN (' . $siteListString . ')';
            }
            $records = DB::select(
                DB::raw("
                            SELECT 
                                DISTINCT(\"id\"), 
                                \"Site_Id\", 
                                \"Date_Time\", 
                                \"Product_Name\", 
                                \"New_Price\", 
                                \"Old_Price\", 
                                \"PriceType\", 
                                \"Status\", 
                                \"Create_By\", 
                                \"Create_Date\",
                                \"Erp_Price\"
                            FROM 
                                (
                                    SELECT 
                                      DISTINCT( pc.\"id\"),
                                        pc.\"Site_Id\", 
                                        pc.\"Date_Time\", 
                                        pl.\"Product_Name\", 
                                        pc.\"New_Price\", 
                                        pc.\"Old_Price\", 
                                        pc.\"PriceType\", 
                                        pc.\"Status\", 
                                        pc.\"Create_By\", 
                                        pc.\"Create_Date\",
                                        pc.\"Erp_Price\",
                                        ROW_NUMBER() OVER (
                                            PARTITION BY pc.\"Site_Id\", pl.\"Product_Name\"
                                            ORDER BY pc.\"Create_Date\" DESC
                                        ) AS rn
                                    FROM 
                                        \"Price_Change\" AS pc
                                    JOIN 
                                        \"Product_List\" AS pl 
                                    ON 
                                        pc.\"Product_No\" = pl.\"Product_No\" and pc.\"Site_Id\"= pl.\"Site_Id\"
                                    WHERE                                       
                                         pc.\"Status\" In ('0','3','1')
                                         $siteCondition
                                ) AS Ranked_Price_Change
                            WHERE 
                                rn = 1
                            ORDER BY 
                                \"Create_Date\" DESC;
                        ")
            );
            // $data = DB::getQueryLog();
            // Log::alert($data);
            if ($records == null) {
                return [];
            } else {
                return $records;
                // return $records->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    public final function Search($primarykey, bool &$isfound = true): ?array
    {
        try {
            $records = $this->Find($primarykey, $isfound);
            if ($records === null && !$isfound) {
                throw new Exception("Exception thrown : " . static::class . " Model Search (Find) failed");
            } else {
                return $records;
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return null;
        }
    }

    //This is use for Approve price by admin
    public function GetPendingPriceListForApprove($sitelist, bool &$isfound = true): array
    {
        try {
            $SiteIds = is_array($sitelist) ? implode(',', array_map('intval', $sitelist)) : [];
            $records = DB::select(DB::raw("
                    WITH RankedRecords AS (
                        SELECT 
                            \"Price_Change\".\"id\",
                            \"Price_Change\".\"Site_Id\",
                            \"Price_Change\".\"Sid\",
                            \"Price_Change\".\"Date_Time\",
                            \"Price_Change\".\"New_Price\",
                            \"Price_Change\".\"PriceType\",
                            \"Price_Change\".\"Status\",
                            \"Price_Change\".\"Create_Date\",
                            \"Product_List\".\"Product_Name\",
                            \"Price_Change\".\"Old_Price\",
                            \"Price_Change\".\"Erp_Price\",
                            ROW_NUMBER() OVER (PARTITION BY \"Price_Change\".\"Sid\",\"Price_Change\".\"Product_No\"  ORDER BY \"Price_Change\".\"Create_Date\" DESC) AS rn
                        FROM \"Price_Change\"
                        LEFT JOIN \"Product_List\" ON \"Product_List\".\"Sid\" = \"Price_Change\".\"Sid\" 
                            AND \"Product_List\".\"Product_No\" = \"Price_Change\".\"Product_No\"
                    )
                    SELECT 
                        \"id\",
                        \"Site_Id\",
                        \"Sid\",
                        \"Date_Time\",
                        \"New_Price\",
                        \"PriceType\",
                        \"Status\",
                        \"Create_Date\",
                        \"Product_Name\",
                        \"Old_Price\",
                        \"Erp_Price\"                        
                    FROM RankedRecords
                    WHERE rn = 1 
                     " . (is_array($sitelist) && count($sitelist) ? " AND \"Sid\" IN ($SiteIds)" : "") . "
                    order by \"Status\" ASC
                "));
            // $data = DB::getQueryLog();
            // Log::alert($data);
            if ($records == null) {
                return [];
            } else {
                return $records;
                // return $records->toArray();
            }
        } catch (PriceChangeExceptions $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return [];
        }
    }
    //GK Price Change Notifications For Dashboard 27/11/2024
    public function getPriceChange($sitelist): array
    {
        try {
            $startOfDay = date('Y-m-d 00:00:01');
            $endOfDay = date('Y-m-d 23:59:59');
            $data = $this->table
                ->selectRaw('
                "Status",
                CASE 
                    WHEN "Status" = \'0\' THEN \'Pending\'
                END AS "Status_Label",
                CONCAT(\'Plant Code \', "Site_Id", \' has been for Price Approve \', 
                    CASE 
                        WHEN "Status" = \'0\' THEN \'Pending\'
                    END) AS "Message"
            ')
                ->where("Status", '0')
                ->whereBetween('Create_Date', [$startOfDay, $endOfDay]);
            if (is_array($sitelist)) {
                $data = $data->whereIn('Sid', $sitelist);
            }
            $data = $data->get();
            if ($data == null) {
                return [];
            } else {
                return $data->toArray();
            }
        } catch (Exception $ex) {
            $this->WriteModelException($ex);
            return [];
        }
    }

    //Fetch price list for apply which are scheduled by user
    public function GetSchedulePrice($SDate, bool &$isfound = true): array
    {
        try {
            $records = DB::select(
                DB::raw("SELECT
                                \"id\", 
                                \"Sid\", 
                                \"Site_Id\", 
                                \"Date_Time\", 
                                \"Product_No\", 
                                \"Product_Name\", 
                                \"New_Price\", 
                                \"Old_Price\", 
                                \"Status\", 
                                \"PriceType\", 
                                \"Create_By\", 
                                \"Create_Date\",
                                \"Erp_Price\"
                         FROM(
                            SELECT 
                                pc.\"id\",
                                pc.\"Sid\",
                                pc.\"Site_Id\", 
                                pc.\"Date_Time\", 
                                pl.\"Product_No\", 
                                pl.\"Product_Name\", 
                                pc.\"New_Price\", 
                                pc.\"Old_Price\", 
                                pc.\"Status\", 
                                pc.\"PriceType\", 
                                pc.\"Create_By\", 
                                pc.\"Create_Date\",
                                pc.\"Erp_Price\",
                                ROW_NUMBER() OVER (
                                    PARTITION BY pc.\"Site_Id\", pl.\"Product_Name\" 
                                    ORDER BY pc.\"Create_Date\" DESC
                                ) AS rn
                            FROM 
                                \"Price_Change\" AS pc
                            JOIN 
                                \"Product_List\" AS pl 
                            ON 
                                pc.\"Product_No\" = pl.\"Product_No\" and pc.\"Site_Id\"= pl.\"Site_Id\"
                            WHERE                                       
                                pc.\"Status\" IN ('3') AND
                                pc.\"PriceType\" IN ('1') AND
                                pc.\"Date_Time\" = :SDate
                         ) AS Ranked_Price_Change
                         WHERE 
                             rn = 1
                         ORDER BY 
                             \"Create_Date\" DESC"),
                ['SDate' => $SDate] // Binding the parameter
            );

            if ($records == null) {
                return [];
            } else {
                return $records;
                // return $records->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    //find last update price for manual sale (27032025)(Gaurav)
    public function FetchLastPriceForManualSale($params, bool &$isfound = true): array
    {
        try {
            $Zambiadatetime = DateTimeHelper::ZambiaDateTime();
            $openTime = is_array($params['Shift_Id']) ? $params['Shift_Id']['Open_Time'] : $Zambiadatetime;
            $siteId = is_array($params['Shift_Id']) ? $params['Shift_Id']['Site_Id'] : 0;
            // DB::enableQueryLog();
            $records = $this->table
                ->selectRaw('DISTINCT ON ("Product_No") *')
                ->where('Site_Id', $siteId)
                ->where('Date_Time', '<', $openTime)
                ->where('Status', 1)
                ->orderBy('Product_No')
                ->orderBy('Date_Time', 'DESC')
                ->orderBy('id', 'DESC')
                ->get();
            // $data = DB::getQueryLog();
            // Log::alert($data);
            if ($records == null) {
                return [];
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $this->WriteModelException($ex);
            return [];
        }
    }
}
