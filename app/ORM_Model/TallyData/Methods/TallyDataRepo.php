<?php

namespace App\ORM_Model\TallyData\Methods;

use App\ORM_Model\ORM_Base\BaseRepository;
use App\ORM_Model\TallyData\Tally_Data;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


final class TallyDataRepo extends BaseRepository implements TallyDataInterface
{
    public function __construct(Tally_Data $tally_Data)
    {
        parent::__construct($tally_Data);
        $this->table = $tally_Data;
    }

    /**
     * Save and return if isreturn=true else only save
     * @return null|array
     */
    public final function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array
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
     * Search Record with primary key but no model not found exception
     * @return null|array     
     */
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
    /**
     * Search record with primary key or fail will throw model not found exception
     * @return null|array
     */
    public final function SearchOrFail($primarykey, bool &$isfound = true): ?array
    {
        try {
            $records = $this->FindOrFail($primarykey, $isfound);
            if ($records === null && !$isfound) {
                throw new ModelNotFoundException("Exception thrown : " . static::class . " Model for Search Or Fail (Find or Fail) failed");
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
    public function FindByROCode($sitecode, &$issuccess): array
    {
        try {
            $params = [
                'Site_Id' => $sitecode
            ];
            $site = $this->FindFirst($params);
            if ($site == null) {
                return [];
            } else {
                return $site->toArray();
            }
        } catch (TallyDataException $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return [];
        }
    }

    /**
     * Getting all permitted site records 
     * @return null|array
     */
    public final function Select($sitelist, bool &$isfound = true): ?array
    {
        try {
            $site = $this->table;
            if (is_array($sitelist)) {
                $site = $site->whereIn('id', $sitelist);
            }
            $site = $site->get();
            if ($site === null) {
                return [];
            } else {
                return $site->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return null;
        }
    }

    /**
     * Getting all records
     * @return null|array
     */
    public final function SelectAll(bool &$isfound = true): ?array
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

    //Get last record of tally report
    public function GetLastRecordofTally($sitecode, bool &$isfound = true): array
    {
        try {
            $lastRecord = $this->table
                ->where('Site_Id', $sitecode)
                ->orderBy('Invoice_No', 'desc')
                ->orderBy('Date', 'desc')
                ->first();
            if ($lastRecord == null) {
                return [];
            } else {
                return $lastRecord->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    //Get tally Record For report
    public function FindTallyDataByDate($params, bool &$isfound = true): array
    {
        try {
            //If -1 value contain in array means all sites data fetch other wise selected sites
            $isAllRo = ($params['Site_Id'] == -1) ? true : false;
            //Set Modified query and update add Datetime span and multiple sites from(30012025)
            $Records = $this->table
                ->whereBetween('Date', [$params['Start_Date'], $params['End_Date']]);
            if (!$isAllRo) {
                $Records = $Records->where('Site_Id', $params['Site_Id']);
            } else {
                $Records = $Records->whereIn('Site_Id', $params['Site_Ids']);
            }
            $Records =  $Records->orderBy('Date', 'asc')->orderBy('Site_Id')
                ->get([
                    'Site_Id',
                    'Tallyjson',
                ]);
            if ($Records == null) {
                return [];
            } else {
                // Decode the JSON field and merge it with the parent array
                $processedRecords = $Records->map(function ($record) {
                    $tallyData = json_decode($record->Tallyjson, true);
                    unset($record->Tallyjson); // Remove the original Tallyjson field
                    return array_merge(['Site_Id' => $record->Site_Id], $tallyData);
                });
                $processedRecords = DB::getQueryLog();
                // Log::alert($processedRecords);
                // return $processedRecords->toArray();
                
            }
            
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }
    // Get Max Date of Connected Sites Record
    public function LastMaxDateRecord(): ?string
    {
        try {
            $Records = $this->table
                // ->leftJoin('Site_List', 'Site_List.id', '=', 'Tally_Data.Sid')
                // ->where('Site_List.isManual', 0)   //disable when you have run cron for all sites
                ->max('Tally_Data.Date');
            if ($Records != null) {
                return    $Records;
            } else {
                return    null;
            }
        } catch (Exception $ex) {
            $this->WriteModelException($ex);
            return null;
        }
    }

    //Delete Data after a perticular date (it is use only when updatemop and manual trx after shift closed )
    public function DeleteTallyData($params, bool &$issuccess = true): bool
    {
        try {
            $isdelete = $this->table
                ->where('Date', '>=', $params['Date'])
                ->whereIn('Site_Id', [$params['Site_Id']])
                ->delete();
            if (!$isdelete) {
                return false;
            } else {
                return true;
            }
        } catch (Exception $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return false;
        }
    }


    // Get Max Date of All Sites (It is used after MOP change)
    public function LastMaxDateOfTallyBySite($siteId): ?string
    {
        try {
            $Records = $this->table->where('Site_Id', $siteId)
                // ->leftJoin('Site_List', 'Site_List.id', '=', 'Tally_Data.Sid')
                //     ->where('Site_List.isManual', 0)
                ->max('Tally_Data.Date');
            if ($Records != null) {
                return  $Records;
            } else {
                return  null;
            }
        } catch (Exception $ex) {
            $this->WriteModelException($ex);
            return null;
        }
    }

    //This funciton will be use in Tallymanin.. controller for after closed shift Card Trx
    public function FindCardTallyRowOfClosedShift($params, bool &$isfound = true): array
    {
        try {
            $SDate = (is_array($params['Shift_Id'])) ? $params['Shift_Id']['Open_Time'] : '';
            $Sdate = date('Y-m-d', strtotime($SDate));
            $shiftcode = 'Shift ' . chr(65 + $params['Shift_Id']['Shift_No'] - 1);
            $Records = $this->table
                ->select([
                    'id',
                    'Tallyjson',
                    DB::raw('"Tallyjson"->>\'Shift\' AS Shift'),
                    DB::raw('split_part("Tallyjson"->>\'TruckNo\', \' \', 1) AS Machine'),
                    DB::raw('split_part("Tallyjson"->>\'SKU_Name\', \'&\', 1) AS Product'),
                ])
                ->where('MOP', 'CARD')
                ->whereRaw('"Tallyjson"->>\'TruckNo\' ILIKE ?', ['%' . $params['Machine_Type'] . '%'])
                ->whereRaw('"Tallyjson"->>\'SKU_Name\' ILIKE ?', ['%' . $params['Product'] . '%'])
                ->whereRaw('"Tallyjson"->>\'Shift\' = ?', [$shiftcode])
                ->where('Site_Id', $params['Site_Id'])
                ->where('Date', $Sdate)
                ->first();
            if ($Records != null) {
                return  $Records->toArray();
            } else {
                return  [];
            }
        } catch (Exception $ex) {
            $this->WriteModelException($ex);
            return [];
        }
    }

    //it is use when user select Date and update tally from Maintenance Page
    public function DeleteTallyDataMaintenance($date, bool &$issuccess = true): bool
    {
        try {
            $isdelete = $this->table
                ->where('Date', '>=', $date)
                ->delete();
            if (!$isdelete) {
                return false;
            } else {
                return true;
            }
        } catch (Exception $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return false;
        }
    }

    //modification - tally data
    public function FetchTallyTrxDataForModification($params, bool &$isfound = true): array
    {
        try {

            $siteId = $params['Site_Idtab5'];
            $startDate = $params['Start_Date'];
            $endDate = $params['End_Date'];

            $tallyAgg = DB::table('Tally_Data')
                ->select(
                    'Site_Id',
                    'Date',
                    'Shift',
                    'Shift_Id',
                    DB::raw('SUM(CASE WHEN "MOP" = \'CASH\' THEN ("Tallyjson"->>\'Qty\')::numeric ELSE 0 END) AS tally_cash'),
                    DB::raw('SUM(CASE WHEN "MOP" = \'CREDIT\' THEN ("Tallyjson"->>\'Qty\')::numeric ELSE 0 END) AS tally_credit'),
                    DB::raw('SUM(CASE WHEN "MOP" = \'CARD\' THEN ("Tallyjson"->>\'Qty\')::numeric ELSE 0 END) AS tally_card')
                )
                ->whereBetween('Date', [$startDate, $endDate])
                ->whereNotIn('Site_Id', ['KP14', 'KP16'])  // Exclude these Site_Ids
                ->when($siteId !== 'All Plants', function ($query) use ($siteId) {
                    return $query->where('Site_Id', $siteId);
                })
                ->groupBy('Site_Id', 'Date', 'Shift', 'Shift_Id');

            $trxAgg = DB::table('Transactions')
                ->select(
                    'Site_Id',
                    'Shift_Id',
                    DB::raw('SUM(CASE WHEN "MOP" = \'CASH\' THEN "Volume" ELSE 0 END) AS trx_cash'),
                    DB::raw('SUM(CASE WHEN "MOP" = \'CREDIT\' THEN "Volume" ELSE 0 END) AS trx_credit'),
                    DB::raw('SUM(CASE WHEN "MOP" = \'CARD\' THEN "Volume" ELSE 0 END) AS trx_card')
                )
                ->whereNotIn('Site_Id', ['KP14', 'KP16'])  // Exclude these Site_Ids
                ->when($siteId !== 'All Plants', function ($query) use ($siteId) {
                    return $query->where('Site_Id', $siteId);
                })
                ->groupBy('Site_Id', 'Shift_Id');

            $result = DB::table(DB::raw("({$tallyAgg->toSql()}) as t"))
                ->mergeBindings($tallyAgg)
                ->leftJoin(DB::raw("({$trxAgg->toSql()}) as x"), function ($join) {
                    $join->on('t.Site_Id', '=', 'x.Site_Id')
                        ->on('t.Shift_Id', '=', 'x.Shift_Id');
                })
                ->mergeBindings($trxAgg)
                ->when($siteId !== 'All Plants', function ($query) use ($siteId) {
                    return $query->where('t.Site_Id', $siteId);
                })
                ->orderBy('t.Date')
                ->orderBy('t.Site_Id')
                ->orderBy('t.Shift_Id')
                ->get();

            if ($result != null) {
                return $result->toArray();
            } else {
                return  [];
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //Delete Data Shift Wise From Modification
    public function DeleteDataByModification($params, bool &$issuccess = true): bool
    {
        try {
            $siteId = $params['Site_Id'];
            $date = $params['Date'];
            $shift = $params['Shift'];

            $delete =  $this->table
                ->where('Site_Id', $siteId)
                ->where('Date', $date)
                ->where('Shift', $shift)
                ->delete();
            
            return true;
        } catch (Exception $ex) {
            $issuccess = false;
            $this->StoreException($ex);
            return false;
        }
    }
}
