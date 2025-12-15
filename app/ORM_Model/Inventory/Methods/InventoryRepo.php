<?php

namespace App\ORM_Model\Inventory\Methods;

use App\ORM_Model\Inventory\Inventory;
use App\ORM_Model\ORM_Base\BaseRepository;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;



class InventoryRepo extends BaseRepository implements InventoryInterface
{
    public function __construct(Inventory $inventory)
    {
        parent::__construct($inventory);
        $this->table = $inventory;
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
            if (array_key_exists('Inventory_Id', $params)) {
                $data['Inventory_Id'] = $params['Inventory_Id'];
            }
            if (array_key_exists('Inventory_Date', $params)) {
                $data['Inventory_Date'] = $params['Inventory_Date'];
            }
            if (array_key_exists('Tank_No', $params)) {
                $data['Tank_No'] = $params['Tank_No'];
            }
            if (array_key_exists('Volume', $params)) {
                $data['Volume'] = $params['Volume'];
            }
            if (array_key_exists('TCVolume', $params)) {
                $data['TCVolume'] = $params['TCVolume'];
            }
            if (array_key_exists('Ullage', $params)) {
                $data['Ullage'] = $params['Ullage'];
            }
            if (array_key_exists('Height', $params)) {
                $data['Height'] = $params['Height'];
            }
            if (array_key_exists('Temperature', $params)) {
                $data['Temperature'] = $params['Temperature'];
            }
            if (array_key_exists('Water', $params)) {
                $data['Water'] = $params['Water'];
            }
            if (array_key_exists('Water_Height', $params)) {
                $data['Water_Height'] = $params['Water_Height'];
            }
            if (array_key_exists('Density_Status', $params)) {
                $data['Density_Status'] = $params['Density_Status'];
            }
            if (array_key_exists('DensityActual', $params)) {
                $data['DensityActual'] = $params['DensityActual'];
            }
            if (array_key_exists('DensityAt15Deg', $params)) {
                $data['DensityAt15Deg'] = $params['DensityAt15Deg'];
            }
            $data['Received_Date'] = date('Y-m-d H:i:s');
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
            if (array_key_exists('Inventory_Date', $params)) {
                $data['Inventory_Date'] = $params['Inventory_Date'];
            }
            if (array_key_exists('Tank_No', $params)) {
                $data['Tank_No'] = $params['Tank_No'];
            }
            if (array_key_exists('Volume', $params)) {
                $data['Volume'] = $params['Volume'];
            }
            if (array_key_exists('TCVolume', $params)) {
                $data['TCVolume'] = $params['TCVolume'];
            }
            if (array_key_exists('Ullage', $params)) {
                $data['Ullage'] = $params['Ullage'];
            }
            if (array_key_exists('Height', $params)) {
                $data['Height'] = $params['Height'];
            }
            if (array_key_exists('Temperature', $params)) {
                $data['Temperature'] = $params['Temperature'];
            }
            if (array_key_exists('Water', $params)) {
                $data['Water'] = $params['Water'];
            }
            if (array_key_exists('Water_Height', $params)) {
                $data['Water_Height'] = $params['Water_Height'];
            }
            if (array_key_exists('Density_Status', $params)) {
                $data['Density_Status'] = $params['Density_Status'];
            }
            if (array_key_exists('DensityActual', $params)) {
                $data['DensityActual'] = $params['DensityActual'];
            }
            if (array_key_exists('DensityAt15Deg', $params)) {
                $data['DensityAt15Deg'] = $params['DensityAt15Deg'];
            }
            $data['Received_Date'] = date('Y-m-d H:i:s');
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
            $list = $this->table
                // ::join("Product_List", "Inventory.Sid", "=", "Product_List.Sid")
                ->leftJoin("Tank_List", function ($join) {
                    $join->on("Tank_List.Sid", "=", "Inventory.Sid")
                        ->on("Tank_List.Tank_No", "=", "Inventory.Tank_No");
                })
                ->leftJoin("Product_List", function ($join) {
                    $join->on("Product_List.Sid", "=", "Tank_List.Sid")
                        ->on("Product_List.Product_No", "=", "Tank_List.Product_No");
                })
                ->whereBetween('Inventory_Date', [$params['Start_Date'], $params['End_Date']]);
            // if (array_key_exists('Sid', $params)) {
            //     $list = $list->where('Inventory.Sid', $params['Sid']);
            // }
            if (empty($params['Tank'])) {
                if (array_key_exists('Sid', $params)) {
                    $list = $list->where('Inventory.Sid', $params['Sid']);
                }
            } else {
                // If 'Tank' array is available, filter accordingly
                $tank = $params['Tank'];
                $list = $list->where('Inventory.Sid', $tank['Sid'])
                    ->where('Inventory.Tank_No', $tank['Tank_No']);
            }
            $list = $list->orderBy('Inventory_Date', 'Desc')
                ->get([
                    'Inventory.Site_Id',
                    'Inventory_Id',
                    'Inventory_Date',
                    'Inventory.Tank_No',
                    'Product_List.Product_Name',
                    'Inventory.Volume',
                    'Inventory.Ullage',
                    'Inventory.Height',
                    'Inventory.Temperature',
                    'Inventory.Water',
                    'Inventory.Water_Height',
                    'Inventory.Density_Status',
                    'Inventory.DensityActual',
                    'Inventory.DensityAt15Deg',
                    'Inventory.Received_Date'
                ]);
            if ($list == null) {
                return [];
            } else {
                //This is for Temp Until Change in  inventory API
                // Convert the paginated results to an array
                $results = $list->toArray();
                // Iterate through the data and map Product_Name values
                foreach ($results as &$item) {
                    if ($item['Product_Name'] === 'MS') {
                        $item['Product_Name'] = 'Petrol';
                    } elseif ($item['Product_Name'] === 'HSD') {
                        $item['Product_Name'] = 'Diesel';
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

    public function Findhourlyinventory($params, bool &$isfound = true): array
    {
        try {
            $siteId = $params['Site_Id'];
            // $startDate = $params['Start_Date'];
            $startDate = Carbon::parse($params['Start_Date'])->subMinutes(30)->toDateTimeString();
            $endDate = $params['End_Date'];
            $tankNo = $params['Tank']['Tank_No'];
            $sid = $params['Tank']['Sid'];

            $sql = "
            WITH inventory_with_lead AS (
                SELECT 
                    inv.\"Site_Id\",
                    inv.\"Inventory_Date\",
                    inv.\"Tank_No\",
                    LAG(inv.\"Volume\") OVER (ORDER BY inv.\"Inventory_Date\") AS \"Opening_Stock\",
                    inv.\"Volume\" AS \"Closing_Stock\",
                    LAG(inv.\"Inventory_Date\") OVER (ORDER BY inv.\"Inventory_Date\") AS \"Prev_Inventory_Date\",
                    prod.\"Product_Name\",
                    CASE 
                        WHEN prod.\"Product_Name\" = 'Petrol' THEN 'MS'
                        WHEN prod.\"Product_Name\" = 'Diesel' THEN 'HSD'
                        ELSE NULL
                    END AS \"Product_Name_Type\"
                FROM public.\"Inventory\" inv
                JOIN \"Tank_List\" tank 
                    ON tank.\"Sid\" = inv.\"Sid\" AND tank.\"Tank_No\" = inv.\"Tank_No\"
                JOIN \"Product_List\" prod 
                    ON prod.\"Sid\" = tank.\"Sid\" AND prod.\"Product_No\" = tank.\"Product_No\"
                WHERE inv.\"Site_Id\" = :site_id
                  AND inv.\"Tank_No\" = :tank_no
                  AND inv.\"Sid\" = :sid
                  AND inv.\"Inventory_Date\" BETWEEN :start_date AND :end_date
            )

            SELECT 
                iwl.\"Site_Id\",
                iwl.\"Inventory_Date\",
                iwl.\"Tank_No\",
                iwl.\"Product_Name\",
                iwl.\"Product_Name_Type\",
                iwl.\"Opening_Stock\",
                iwl.\"Closing_Stock\",
                (iwl.\"Opening_Stock\" - iwl.\"Closing_Stock\") AS \"Dip_Sale\",

                COALESCE((
                    SELECT SUM(t.\"Volume\")
                    FROM \"Transactions\" t
                    WHERE t.\"Transaction_Date\" >= COALESCE(iwl.\"Prev_Inventory_Date\", iwl.\"Inventory_Date\" - INTERVAL '30 minutes')
                      AND t.\"Transaction_Date\" < iwl.\"Inventory_Date\"
                      AND t.\"Volume\" != 0
                      AND t.\"Site_Id\" = iwl.\"Site_Id\"
                      AND t.\"Tank_No\" = iwl.\"Tank_No\"
                ), 0.00) AS \"Total_Transaction_Volume\",

                COALESCE((
                    SELECT SUM(t.\"Volume\")
                    FROM \"Transactions\" t
                    WHERE t.\"Transaction_Date\" >= COALESCE(iwl.\"Prev_Inventory_Date\", iwl.\"Inventory_Date\" - INTERVAL '30 minutes')
                      AND t.\"Transaction_Date\" < iwl.\"Inventory_Date\"
                      AND t.\"Volume\" != 0
                      AND t.\"Site_Id\" = iwl.\"Site_Id\"
                      AND t.\"Tank_No\" = iwl.\"Tank_No\"
                      AND t.\"MOP\" = '7'
                ), 0.00) AS \"MOP7_Transaction_Volume\",

                COALESCE((
                    SELECT SUM(d.\"Net_Volume\")
                    FROM \"Delivery_Data\" d
                    WHERE d.\"Start_Time\" >= COALESCE(iwl.\"Prev_Inventory_Date\", iwl.\"Inventory_Date\" - INTERVAL '30 minutes')
                      AND d.\"Start_Time\" < iwl.\"Inventory_Date\"
                      AND d.\"Site_Id\" = iwl.\"Site_Id\"
                      AND d.\"Tank_No\" = iwl.\"Tank_No\"
                ), 0.00) AS \"Delivered_Volume\",

                (
                    COALESCE((
                        SELECT SUM(t.\"Volume\")
                        FROM \"Transactions\" t
                        WHERE t.\"Transaction_Date\" >= COALESCE(iwl.\"Prev_Inventory_Date\", iwl.\"Inventory_Date\" - INTERVAL '30 minutes')
                          AND t.\"Transaction_Date\" < iwl.\"Inventory_Date\"
                          AND t.\"Volume\" != 0
                          AND t.\"Site_Id\" = iwl.\"Site_Id\"
                          AND t.\"Tank_No\" = iwl.\"Tank_No\"
                    ), 0.00) 
                    - (iwl.\"Opening_Stock\" - iwl.\"Closing_Stock\")
                ) AS \"Variation\"

            FROM inventory_with_lead iwl
            ORDER BY iwl.\"Inventory_Date\"
        ";

            $data = DB::select($sql, [
                'site_id' => $siteId,
                'tank_no' => $tankNo,
                'sid' => $sid,
                'start_date' => $startDate,
                'end_date' => $endDate
            ]);

            return $data;
        } catch (Exception $e) {
            $isfound = false;
            $this->WriteModelException($e);
            return [];
        }
    }



    public function GetStockTotalForDashboard($sitelist, &$issuccess): array
    {
        try {
            //Query for product name 07/08/2024
            // select "Inventory"."id", "Inventory"."Sid", "Inventory"."Site_Id", "Inventory"."Inventory_Id","Inventory"."Inventory_Date", "Tank_List"."Sid" as Tsid, "Tank_List"."Tank_No","Product_List"."Product_Name" from "Inventory"
            // left join  "Tank_List" on "Tank_List"."Sid" = "Inventory"."Sid" and "Inventory"."Tank_No"= "Tank_List"."Tank_No"
            // left join "Product_List" on  "Product_List"."Sid" = "Tank_List"."Sid" and "Product_List"."Product_No" = "Tank_List"."Product_No"
            // where "Inventory"."Inventory_Date" between '2024-08-05 23:00:01' and '2024-08-05 23:59:59'

            // select distinct on ("Site_Id","Tank_No") "Site_Id", "Inventory_Date", "Volume", "Ullage" from "Inventory" order by "Site_Id","Tank_No", "Inventory_Date" desc;
            // with tank Capacity
            // select distinct on ("Inventory"."Site_Id","Inventory"."Tank_No") "Inventory"."Site_Id","Inventory"."Tank_No",
            // "Inventory"."Inventory_Date", "Inventory"."Volume", "Inventory"."Ullage" ,"Tank_List"."Capacity" from "Inventory"
            // LEFT JOIN "Tank_List" ON "Tank_List"."Tank_No"="Inventory"."Tank_No" order by "Site_Id","Inventory"."Tank_No", "Inventory_Date" desc
            $stock = $this->table::distinct('Inventory.Site_Id', 'Inventory.Tank_No')
                // ->leftjoin('Site_List',)
                // ->leftjoin("Product_List", "Inventory.Sid", "=", "Product_List.Sid")
                // ->leftJoin('Tank_List', 'Tank_List.Tank_No', '=', 'Inventory.Tank_No')
                ->leftJoin("Tank_List", function ($join) {
                    $join->on("Tank_List.Sid", "=", "Inventory.Sid")
                        ->on("Tank_List.Tank_No", "=", "Inventory.Tank_No");
                })
                ->leftJoin("Product_List", function ($join) {
                    $join->on("Product_List.Sid", "=", "Tank_List.Sid")
                        ->on("Product_List.Product_No", "=", "Tank_List.Product_No");
                })
                ->orderBy('Site_Id', 'desc')
                ->orderBy('Inventory.Tank_No', 'asc')
                ->orderBy('Inventory_Date', 'desc');
            if (is_array($sitelist)) {
                $stock = $stock->whereIn('Inventory.Sid', $sitelist);
            }

            $stock = $stock->get([
                'Inventory.Site_Id',
                'Inventory.Inventory_Date',
                'Inventory.Temperature',
                'Inventory.Water',
                'Inventory.Height',
                'Inventory.Volume',
                'Inventory.Ullage',
                'Inventory.Tank_No',
                'Tank_List.Capacity',
                'Product_List.Product_Name'
            ]);
            if ($stock == null) {
                return [];
            } else {
                return $stock->toArray();
            }
        } catch (InventoryExceptions $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //get opening stock and closing stock
    public function GetReconcilationVol(array $params, bool &$isfound = true): array
    {
        try {

            $openingDate = $params['Opening_Date'];
            $sid = $params['Sid'];


            if ($params['ReportType'] == null) {
                $results = DB::table(DB::raw('(
                (
                    SELECT "Volume", "Inventory_Date", \'opening_stock\' AS "Stock_Type"
                    FROM "Inventory" AS inv1
                    WHERE DATE("Inventory_Date") = ?
                    AND "Sid" = ?
                    AND "Inventory_Date" = (
                        SELECT MIN("Inventory_Date")
                        FROM "Inventory"
                        WHERE DATE("Inventory_Date") = ?
                        AND "Sid" = ?
                        AND "Tank_No" = inv1."Tank_No"
                    )
                )
                UNION ALL
                (
                    SELECT "Volume", "Inventory_Date", \'close_stock\' AS "Stock_Type"
                    FROM "Inventory" AS inv2
                    WHERE DATE("Inventory_Date") = ?
                    AND "Sid" = ?
                    AND "Inventory_Date" = (
                        SELECT MAX("Inventory_Date")
                        FROM "Inventory"
                        WHERE DATE("Inventory_Date") = ?
                        AND "Sid" = ?
                        AND "Tank_No" = inv2."Tank_No"
                    )
                )
            ) AS combined_volumes'))
                    ->select(DB::raw('SUM("Volume") AS "Total_Volume", "Stock_Type", "Inventory_Date"'))
                    ->groupBy('Stock_Type', 'Inventory_Date')
                    ->setBindings([
                        $openingDate, // for opening_stock selection
                        $sid,         // for opening_stock selection
                        $openingDate, // for MIN Inventory_Date
                        $sid,         // for MIN Inventory_Date
                        $openingDate, // for close_stock selection
                        $sid,         // for close_stock selection
                        $openingDate, // for MAX Inventory_Date
                        $sid          // for MAX Inventory_Date
                    ])
                    ->get();
                if ($results == null) {
                    return [];
                } else {
                    return $results->toArray();
                }
            } else if ($params['ReportType'] == 1) {    // product wise report
                $query = "
                    SELECT 
                        SUM(combined_volumes.\"Volume\") AS \"Total_Volume\", 
                        MIN(combined_volumes.\"Inventory_Date\") AS \"Inventory_Date\", 
                        combined_volumes.\"Stock_Type\", 
                        pl.\"Product_Name\"
                    FROM (
                        (
                            SELECT 
                                inv1.\"Volume\", 
                                inv1.\"Inventory_Date\", 
                                inv1.\"Tank_No\", 
                                'opening_stock' AS \"Stock_Type\"
                            FROM \"Inventory\" AS inv1
                            WHERE Date(inv1.\"Inventory_Date\") = :openingDate
                            AND inv1.\"Sid\" = :sid
                            AND inv1.\"Inventory_Date\" = (
                                SELECT MIN(\"Inventory_Date\")
                                FROM \"Inventory\"
                                WHERE Date(\"Inventory_Date\") = :openingDate
                                AND \"Sid\" = :sid
                            )
                        )
                        UNION ALL
                        (
                            SELECT 
                                inv2.\"Volume\", 
                                inv2.\"Inventory_Date\", 
                                inv2.\"Tank_No\", 
                                'close_stock' AS \"Stock_Type\"
                            FROM \"Inventory\" AS inv2
                            WHERE Date(inv2.\"Inventory_Date\") = :openingDate
                            AND inv2.\"Sid\" = :sid
                            AND inv2.\"Inventory_Date\" = (
                                SELECT MAX(\"Inventory_Date\")
                                FROM \"Inventory\"
                                WHERE Date(\"Inventory_Date\") = :openingDate
                                AND \"Sid\" = :sid
                            )
                        )
                    ) AS combined_volumes
                    INNER JOIN \"Tank_List\" tl ON combined_volumes.\"Tank_No\" = tl.\"Tank_No\" AND tl.\"Sid\" = :sid
                    INNER JOIN \"Product_List\" pl ON tl.\"Product_No\" = pl.\"Product_No\" AND pl.\"Sid\" = :sid
                    GROUP BY combined_volumes.\"Stock_Type\", pl.\"Product_Name\";
                ";

                $results = DB::select($query, [
                    'openingDate' => $openingDate,
                    'sid' => $sid
                ]);
                if ($results == null) {
                    return [];
                } else {
                    return $results;
                }
            }
        } catch (InventoryExceptions $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return [];
        }
    }
}
