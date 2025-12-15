<?php

namespace App\ORM_Model\AuditTrails\Methods;

use App\ORM_Model\AuditTrails\Audit_Trails;
use App\ORM_Model\ORM_Base\BaseRepository;
use Exception;

class AuditTrailsRepo extends BaseRepository implements AuditTrailsInterface
{
    public function __construct(Audit_Trails $audit_Trails)
    {
        parent::__construct($audit_Trails);
        $this->table = $audit_Trails;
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

    //audit trails report
    public function GetAuditTrailsByDates(array $params, bool &$isfound = true): array
    {
        try {
            $records = $this->table->whereBetween('Created_Date', [$params['Start_Date'], $params['End_Date']]);
            if ($params['Site_Id'] != -1) {
                $records = $records->where("Site_Id", $params['Site_Id']);
            }
            $records = $records
                ->orderBy('Created_Date', 'DESC')
                ->paginate(5000000, [
                    'Site_Id',
                    'Module',
                    'Operation',
                    'Old_Value',
                    'New_Value',
                    'Created_By',
                    'Created_Date'
                ]);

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

    //New Registration fetch for Approve And Reject 
    public function GetNewregistration(bool &$isfound = true): array
    {
        try {
            $records = $this->table
                ->selectRaw('
                id,
                "Module",
                "Operation",
                "Created_By",
                "Created_Date",
                "Old_Value",
                "New_Value",
                "Extra",
                "Extra"->>\'name\' AS "UserName",
                "Extra"->>\'email\' AS "UserEmail",
                "Extra"->>\'phone\' AS "Userphone",
                "Extra"->>\'address\' AS "Useraddress",
                "Extra"->>\'currency_type\' AS "Usercurrency_type",
                "Extra"->>\'division_code\' AS "Userdivision_code",
                "Extra"->>\'company_registration_no\' AS "Usercompany_registration_no"
            ')
                ->where('Module', '=', 'New Registration')
                ->where('New_Value', '=', 'Not Approve')
                ->orderBy('id', 'DESC')
                ->get();

            if ($records->isEmpty()) {
                return [];
            }

            return $records->toArray();
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    //New Registration for Approve
    public function Approveregistration($id, bool &$isfound = true): array
    {
        try {
            $updated = $this->table
                ->where('id', $id)
                ->update(['New_Value' => 'Approve']);

            if ($updated === 0) {
                $isfound = false;
                return [];
            }

            $record = $this->table->where('id', $id)->first();

            return $record ? $record->toArray() : [];
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    //New Registration for Reject
    public function Rejectregistration($id, bool &$isfound = true): array
    {
        try {
            $updated = $this->table
                ->where('id', $id)
                ->update(['New_Value' => 'Reject']);

            if ($updated === 0) {
                $isfound = false;
                return [];
            }

            $record = $this->table->where('id', $id)->first();

            return $record ? $record->toArray() : [];
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return [];
        }
    }

    // //Update Registration Documentation
    // public function updatephotowithalldata($loginId, $storedFilePaths): array
    // {
    //     try {
    //         $records = $this->table->where('New_Value', $loginId)

    //         $record = $this->table->where('New_Value', $loginId)->first();

    //         if ($record === null) {
    //             return [];
    //         } else {
    //             return $record->toArray();
    //         }
    //     } catch (Exception $ex) {
    //         $isfound = false;
    //         $this->StoreException($ex);
    //         return [];
    //     }
    // }

    // Update Registration Documentation
    public function updatephotowithalldata($loginId, $storedFilePaths): array
    {
        try {
            // Fetch existing Extra data
            $record = $this->table->where('Old_Value', $loginId)->first();

            if ($record === null) {
                return [];
            }

            // Decode existing Extra JSON (if any)
            $existingExtra = json_decode($record->Extra, true) ?? [];

            // Merge existing Extra with new storedFilePaths
            $mergedExtra = array_merge($existingExtra, $storedFilePaths);

            // Update the record with merged Extra
            $this->table->where('Old_Value', $loginId)
                ->update(['Extra' => json_encode($mergedExtra)]);

            // Return updated record
            return $this->table->where('Old_Value', $loginId)->first()->toArray();
        } catch (Exception $ex) {
            $this->StoreException($ex);
            return [];
        }
    }
}
