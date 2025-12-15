<?php

namespace App\ORM_Model\Users\Methods;

use App\ORM_Model\ORM_Base\BaseRepository;
use App\User;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersRepo extends BaseRepository implements UsersInterface
{
    public function __construct(User $users)
    {
        parent::__construct($users);
        $this->table = $users;
    }
    private function FindOrFail1($primaryKey)
    {
        return $this->table->findOrFail($primaryKey);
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
     * Getting all records
     * @return null|array
     */
    public final function Select(bool &$isfound = true): ?array
    {
        try {
            $user = Auth::guard('admin')->user();
            // $records = $this->Get($isfound);
            $records = $this->table->join('User_Role', 'User_Role.Role_Id', '=', 'users.Role_Id')
                // ->orderBy('users.id')
                ->whereNotIn('users.Role_Id', [5, 7]) //skip customer and authorized user in user index page (09042025)
                ->where('User_Role.Role_Id', '!=', 1);
            if ($user->id !== 1 && $user->id !== 3 && $user->id !== 4) {
                //Except user (relcon,admin,karan)
                $records = $records->where('Create_By', $user->Login_Id);
            }
            $records = $records->orderby('users.id', 'desc')
                ->paginate(20, [
                    'users.id',
                    'Name',
                    'Login_Id',
                    'Role_Name',
                    'Email',
                    'User_Type',
                    'Create_By',
                    DB::raw("
                    CASE users.\"User_Type\"
                        WHEN 1 THEN 'Admin'
                        WHEN 2 THEN 'Country User'
                        WHEN 3 THEN 'Operations Data Coordinator'
                        WHEN 4 THEN 'Plant User'
                        WHEN 5 THEN 'Customer'
                        WHEN 7 THEN 'Authorized'
                        ELSE 'Unknown'
                    END AS \"User_Type_Name\"")
                ]);
            if ($records === null) {
                return null;
            } else {
                return $records->toArray();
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

    public function DeleteUser($userid): bool
    {
        try {
            $where = [
                'id' => $userid
            ];
            return $this->table->where($where)->delete();
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return false;
        }
    }

    public function Deleteformuser($userregisterdetails): bool
    {
        try {
            $where = [
                'Name' => $userregisterdetails->name,
                'Login_Id' => $userregisterdetails->email,
                'Mobile_No' => $userregisterdetails->phone
            ];
            return $this->table->where($where)->delete();
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return false;
        }
    }

    public function SelectAuthorised($divisionlist, bool &$isfound = true): ?array
    {
        try {
            $user = Auth::guard('admin')->user();
            $records = $this->table;
            if ($user->Role_Id == 5) {
                $records = $records->where("Custid", $user->Custid);
            }
            if (is_array($divisionlist)) {
                $records = $records->whereIn('Customer_Details.Country', $divisionlist);
            }
            $records = $records
                ->join('User_Role', 'User_Role.Role_Id', '=', 'users.Role_Id')
                ->join('Customer_Details', 'Customer_Details.id', '=', 'users.Custid')
                ->orderBy('users.Login_Id')
                ->where('User_Role.Role_Id', '=', 7) // Only check for Role_Id = 7
                ->get([
                    'users.id',
                    'Name',
                    'Login_Id',
                    'Role_Name',
                    'users.Email',
                    'User_Type',
                    'users.Create_By',
                    'users.Create_Date',
                    'users.Mobile_No'
                ]);

            if ($records === null) {
                return null;
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return null;
        }
    }
    //get Customer_Authorised from Authoried
    public function GetCustomerAuthorised($params, bool &$isfound = true): array
    {
        try {
            $records = $this->table

                ->select(['Login_Id as Customer_No'])
                ->where('Login_Id', 'LIKE', $params['Customer_Details']['Customer_No'] . '%')
                ->orderBy('id', 'DESC')
                ->limit(1)
                ->get();
            if ($records === null) {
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
    public function DeleteUserByCustid($Custid): bool
    {
        try {
            $where = [
                'Custid' => $Custid
            ];
            return $this->table->where($where)->delete();
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return false;
        }
    }
    //GK 27/11/2024
    public final function Updatefavpage($Data): bool
    {
        try {
            $User = Auth::guard('admin')->user();
            $userid = $User['id'];
            $updatedFavPages = json_encode($Data);
            $records = $this->table->where('id', $userid)->update(['fav_page' => $updatedFavPages]);
            if (!$records) {
                throw new Exception("Exception thrown : " . static::class . " Model Save (Update Record) failed");
            }
            return $records;
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return false;
        }
    }

    //find karan user mobile no
    public function FindKaranMobileNo(bool &$isfound = true): ?array
    {
        try {
            $records = $this->table
                ->select('Mobile_No')
                ->where('id', 4) //Karan user(admin)
                ->first();
            if ($records === null) {
                return null;
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return null;
        }
    }

    //get data for Search GetSearchUserData
    public function GetSearchUserData($list, bool &$isfound = true): array
    {
        try {
            $user = Auth::guard('admin')->user();
            $records = $this->table->join('User_Role', 'User_Role.Role_Id', '=', 'users.Role_Id')
                ->where(function ($query) use ($list) {
                    $query->where('users.Name', 'Ilike', '%' . $list . '%')
                        ->orwhere('users.Login_Id', 'Ilike', '%' . $list . '%');
                });
            $records = $records
                ->orderBy('users.id')
                ->whereNotIn('users.Role_Id', [5, 7]) //skip customer and authorized user in user index page (09042025)
                ->where('User_Role.Role_Id', '!=', 1);
            if ($user->id !== 1 && $user->id !== 3 && $user->id !== 4) {
                //Except user (relcon,admin,karan)
                $records = $records->where('Create_By', $user->Login_Id);
            }
            $records = $records->paginate(20, [
                'users.id',
                'Name',
                'Login_Id',
                'Role_Name',
                'Email',
                'User_Type',
                'Create_By'
            ]);
            if ($records === null) {
                return [];
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }
    public function Selectbyid($data, bool &$isfound = true): ?array
    {
        try {
            // $records = $this->Get($isfound);
            $records = $this->table->join('User_Role', 'User_Role.Role_Id', '=', 'users.Role_Id')
                ->where('users.id', $data)
                ->orderBy('users.id')
                ->where('User_Role.Role_Id', '!=', 1)
                ->get([
                    'users.id',
                    'Name',
                    'Login_Id',
                    'Role_Name',
                    'Email',
                    'User_Type',
                    'Create_By'
                ]);
            if ($records === null) {
                return null;
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return null;
        }
    }
    // For Change Password
    public function Selectbyloginid($data, bool &$isfound = true): ?array
    {
        try {
            // $records = $this->Get($isfound);
            $records = $this->table->join('User_Role', 'User_Role.Role_Id', '=', 'users.Role_Id')
                ->where('users.Login_Id', $data)
                ->orderBy('users.id')
                ->where('User_Role.Role_Id', '!=', 1)
                ->get([
                    'users.id',
                    'Name',
                    'Login_Id',
                    'Role_Name',
                    'Email',
                    'User_Type',
                    'Create_By'
                ]);
            if ($records === null) {
                return null;
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->WriteModelException($ex);
            return null;
        }
    }
    /**
     * Check hashed password
     * UserHelper (Page : User password validate)
     */
    public function HashCheckPassword($id, $password): bool  //this is used in static method of class UserHelper method PasswordVerify
    {
        $isvalid = false;
        try {
            $user = $this->FindOrFail1($id);
            if ($user) {
                if (Hash::check($password, $user->password)) {
                    $isvalid = true;
                } else {
                    $isvalid = false;
                }
            } else {
                $isvalid = false;
            }
        } catch (Exception $ex) {
            $isvalid = false;
            $this->StoreException($ex);
        }
        return $isvalid;
    }

    //Create order api - find id of customer by customer no
    public function FinduseridByCustNo($customerno, $isfound): array
    {
        try {
            $records = $this->table->where('Login_Id', $customerno)->get();

            if ($records === null) {
                return [];
            } else {
                return $records->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }

    //Update Registration Documentation
    public function updatephoto($loginId, $storedFilePaths): array
    {
        try {
            $records = $this->table->where('Login_Id', $loginId)
                ->update(['fav_page' => json_encode($storedFilePaths)]);

            $record = $this->table->where('Login_Id', $loginId)->first();

            if ($record === null) {
                return [];
            } else {
                return $record->toArray();
            }
        } catch (Exception $ex) {
            $isfound = false;
            $this->StoreException($ex);
            return [];
        }
    }
}
