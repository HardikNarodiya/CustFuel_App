<?php

namespace App\ORM_Model\CustomerTemp\Methods;

use App\ORM_Model\CustomerTemp\Customer_Temp;
use App\ORM_Model\ORM_Base\BaseRepository;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class CustomerTempRepo extends BaseRepository implements CustomerTempInterface
{
    public function __construct(Customer_Temp $customer_temp)
    {
        parent::__construct($customer_temp);
        $this->table = $customer_temp;
    }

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

    public final function Remove($primarykey, bool &$isfound = true, int &$removecount = 0): bool
    {
        try {
            $isdelete = $this->Delete($primarykey, $isfound, $removecount);
            if (!$isdelete && !$isfound) {
                throw new ModelNotFoundException("Exception thrown : " . static::class . " Model Remove (Delete) failed");
            } else {
                if ($removecount === 0) {
                    return false;
                } else {
                    if ($isdelete && $removecount > 0) {
                        return true;
                    } else {
                        return false;
                    }
                }
            }
        } catch (Exception $ex) {
            $this->WriteModelException($ex);
            return false;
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

    //New Registration fetch for Approve And Reject 
    public function GetNewregistration(bool &$isfound = true): array
    {
        try {
            $records = $this->table
                ->selectRaw('
                "id",
                "Mobile_No",
                "Email",
                "Isapprove",
                "Cust_Type",
                "Create_By",
                "Create_Date",
                "Cust_Json1",
                "Cust_Json2",
                "Cust_Json1"->>\'name\' AS "UserName",
                "Cust_Json1"->>\'email\' AS "UserEmail",
                "Cust_Json1"->>\'phone\' AS "Userphone",
                "Cust_Json1"->>\'address\' AS "Useraddress",
                "Cust_Json1"->>\'currency_type\' AS "Usercurrency_type",                
                "Cust_Json1"->>\'currency\' AS "Usercurrency",                
                "Cust_Json1"->>\'division_code\' AS "Userdivision_code",
                "Cust_Json1"->>\'country\' AS "Usercountry",
                "Cust_Json1"->>\'company_registration_no\' AS "Usercompany_registration_no"
            ')
                ->whereIn('Isapprove', [0, 1])
                ->orWhere(function ($query) {
                    $query->where('Cust_Type', 'APP')
                        ->where('Isapprove', 1);
                })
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
                ->update(['Isapprove' => 2]); //Approve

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
                ->update(['Isapprove' => 3]); //Reject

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

    // Update Registration Documentation
    public function updatephotowithalldata($loginId, $storedFilePaths): array
    {
        try {
            $record = $this->table->where('Email', $loginId)->first();

            if ($record === null) {
                return [];
            }
            // Update the image path
            $this->table->where('Email', $loginId)
                ->update(['Cust_Json2' => json_encode($storedFilePaths)]);

            // Return updated record
            return $this->table->where('Email', $loginId)->first()->toArray();
        } catch (Exception $ex) {
            $this->StoreException($ex);
            return [];
        }
    }
}
