<?php

namespace App\Http\Controllers\Web;

use App\Helper\SessionHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Web\User\Createuserrequest;
use App\Http\Requests\Web\User\Updateuserrequest;
use App\ORM_Model\AuditTrails\Methods\AuditTrailsInterface;
use App\ORM_Model\DistrictList\Methods\DistrictListInterface;
use App\ORM_Model\DivisionList\Methods\DivisionListInterface;
use App\ORM_Model\PageList\Methods\PageListInterface;
use App\ORM_Model\SiteAccess\Methods\SiteAccessInterface;
use App\ORM_Model\SiteList\Methods\SiteListInterface;
use App\ORM_Model\UserRole\Methods\UserroleInterface;
use App\ORM_Model\Users\Methods\UsersInterface;
use App\Tools\OtherTrait;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    use OtherTrait;
    private $userroleRepo;
    private $pageListRepo;
    private $userRepo;
    private $siteAccessRepo;
    private $siteListRepo;
    private $divisionListRepo;
    private $districtListRepo;
    private $auditTrailsRepo;
    public function __construct(
        UserroleInterface $userroleInterface,
        PageListInterface $pageListInterface,
        UsersInterface $userInterface,
        SiteAccessInterface $siteAccessInterface,
        SiteListInterface $siteListInterface,
        DivisionListInterface $divisionListInterface,
        DistrictListInterface $districtListInterface,
        AuditTrailsInterface $auditTrailsInterface
    ) {
        $this->userroleRepo = $userroleInterface;
        $this->pageListRepo = $pageListInterface;
        $this->userRepo = $userInterface;
        $this->siteAccessRepo = $siteAccessInterface;
        $this->siteListRepo = $siteListInterface;
        $this->divisionListRepo = $divisionListInterface;
        $this->districtListRepo = $districtListInterface;
        $this->auditTrailsRepo = $auditTrailsInterface;
    }

    // user role
    public function getuserrole()
    {
        try {
            $isfound = true;
            $userrole = $this->userroleRepo->Select($isfound);
            if ($userrole === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, $userrole, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function getprimaryuserrole($id)
    {
        $isfound = true;
        try {
            $userrole = $this->userroleRepo->SearchOrFail($id, $isfound);
            if (!$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $id);
            } else {
                return response($this->GenerateResponse(200, $userrole, '', true), 200);
            }
        } catch (Exception $ex) {
            $this->WriteGeneralException($ex);
            if (config('app.env') === 'local') { //set to local in env file to indentify the error
                return response()->json($ex->getMessage(), 500);
            } else {
                return response($this->GenerateResponse(500, [], 'Server Error : Try again later.'), 500);
            }
        }
    }

    public function updateuserrole(Request $request)
    {
        $issaved = true;
        $isreturn = false;
        try {
            $id = $request->id;
            $params = $request->except('_method', '_token', 'id');
            $update = $this->userroleRepo->Update($id, $params, $issaved, $isreturn);
            if (!$issaved) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $id . " role update failed");
            } else {
                // return response()->json("User role updated successfully", 200);
                return response($this->GenerateResponse(200, [], "User role detail updated successfully"), 200);
            }
        } catch (Exception $ex) {
            $this->WriteGeneralException($ex);
            if (config('app.env') === 'local') { //set to local in env file to indentify the error
                return response()->json($ex->getMessage(), 500);
            } else {
                return response($this->GenerateResponse(500, [], 'Server Error : Try again later.'), 500);
            }
        }
    }

    // get page by role 
    public function getpagelist($roleid)
    {
        try {
            $isfound = true;
            $pagelist = $this->pageListRepo->Select($isfound);
            if ($pagelist === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            $userrole = $this->userroleRepo->SearchOrFail($roleid, $isfound);
            if (!$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $roleid);
            }

            $pageaccess = $userrole['Page_Access'];
            $roleaccess = explode(',', $pageaccess);
            // $rolepageaccess = [];
            // foreach ($roleaccess as $val) {
            //     $rolepageaccess[] = [
            //         'Permission_Name' => $val
            //     ];
            // }
            return response()->json($this->GenerateResponse(200, ['pagelist' => $pagelist, 'rolepageaccess' => $roleaccess], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    //user
    public function getuser()
    {
        try {
            $isfound = true;
            $user = $this->userRepo->Select($isfound);
            if ($user === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            // $userarr = [];
            // foreach ($user['data'] as $val) {
            //     $usertype = '';
            //     if ($val['User_Type'] == 2) {
            //         $usertype = 'District User';
            //     } else if ($val['User_Type'] == 3) {
            //         $usertype = 'State User';
            //     } else if ($val['User_Type'] == 4) {
            //         $usertype = 'Dealer User';
            //     }
            //     $userarr[] = [
            //         'id' => $val['id'],
            //         'Name' => $val['Name'],
            //         'Login_Id' => $val['Login_Id'],
            //         'Role_Name' => $val['Role_Name'],
            //         'Email' => $val['Email'],
            //         'User_Type' => $usertype,
            //         'Create_By' => $val['Create_By']
            //     ];
            // }
            return response()->json($this->GenerateResponse(200, ['user' => $user], '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function createuser(Createuserrequest $request)
    {
        DB::beginTransaction();
        $isfound = true;
        $issaved = true;
        $wantreturn = false;
        $user = Auth::guard('admin')->user();
        $username = $user->Name;
        $current_date = date('Y-m-d H:i:s');
        try {
            $params = $request->except('_method', '_token', 'id');
            $findby = [
                'Login_Id' => $params['Login_Id']
            ];
            $user = $this->userRepo->FindFirstByArgument($findby, $isfound);
            if (!$isfound) {
                return response($this->GenerateResponse(500, []), 500);
            } elseif (count($user) > 0 && $isfound) {
                return response($this->GenerateResponse(500, [], "Login Id " . $params['Login_Id'] . " already exist"), 500);
            } else {
                $data = [
                    'Name' => $params['Name'],
                    'Login_Id' => $params['Login_Id'],
                    'Access' => $params['password'],
                    'password' => Hash::make($params['password']),
                    'Role_Id' => $params['Role_Id'],
                    'User_Type' => $params['User_Type'],
                    'Create_By' => Auth::guard('admin')->user()->Login_Id,
                    'Create_Date' => date('Y-m-d H:i:s')
                ];
                $save = $this->userRepo->Save($data, $issaved, $wantreturn = true);
                if ($save === null && !$issaved || !$issaved) {
                    throw new Exception("Model Exception : " . __METHOD__ . " exception saving user");
                } else {
                    //save auditrails
                    $auditarray = [
                        'Module' =>  'Create User',
                        'Operation' => 'Save',
                        'Created_By' => $username,
                        'Created_Date' => $current_date,
                        'Old_Value' => 'Name_' . $params['Name'],
                        'New_Value' => 'Login_' . $params['Login_Id']
                    ];
                    $isreturn = true;
                    $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                    DB::commit();
                    return response($this->GenerateResponse(200, [], "User detail saved successfully"), 200);
                }
            }
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function getprimaryuser($id)
    {
        $isfound = true;
        try {
            $user = $this->userRepo->SearchOrFail($id, $isfound);
            if (!$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $id);
            } else {
                return response($this->GenerateResponse(200, $user, '', true), 200);
            }
        } catch (Exception $ex) {
            $this->WriteGeneralException($ex);
            if (config('app.env') === 'local') { //set to local in env file to indentify the error
                return response()->json($ex->getMessage(), 500);
            } else {
                return response($this->GenerateResponse(500, [], 'Server Error : Try again later.'), 500);
            }
        }
    }

    public function updateuser(Updateuserrequest $request)
    {
        $issaved = true;
        $isreturn = false;
        try {
            DB::beginTransaction();
            $user = Auth::guard('admin')->user();
            $username = $user->Name;
            $current_date = date('Y-m-d H:i:s');
            $id = $request->id;
            $params = $request->except('_method', '_token', 'id', 'Confirm_Password');
            $params['Access'] = $params['password'];
            $params['password'] = Hash::make($params['password']);
            $update = $this->userRepo->Update($id, $params, $issaved, $isreturn);
            if (!$issaved) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $id . " user update failed");
            } else {
                //save auditrails
                $auditarray = [
                    'Module' =>  'Update User',
                    'Operation' => 'Update',
                    'Created_By' => $username,
                    'Created_Date' => $current_date,
                    'Old_Value' => 'Name_' . $params['Name'],
                    'New_Value' => 'Login_' . $params['Login_Id']
                ];
                $isreturn = true;
                $auditrails =   $this->auditTrailsRepo->Save($auditarray, $issaved, $isreturn);
                DB::commit();
                return response($this->GenerateResponse(200, [], "User detail updated successfully"), 200);
            }
        } catch (Exception $ex) {
            DB::rollback();
            $this->WriteGeneralException($ex);
            if (config('app.env') === 'local') { //set to local in env file to indentify the error
                return response()->json($ex->getMessage(), 500);
            } else {
                return response($this->GenerateResponse(500, [], 'Server Error : Try again later.'), 500);
            }
        }
    }

    // Site Permission -
    public function getsitepermissiondata($userid)
    {
        // get sitelist, divisionlist, subdivisionlist for site permission
        $isfound = true;
        try {
            // $site_access = Session::get('site_access');
            // $sitelist = $site_access;
            // if ($site_access == "All") {
            // } else {
            //     $sitelist = explode(',', $site_access);
            // }
            $sitelist = SessionHelper::GetSiteaccess();
            $divisionlist = SessionHelper::GetDivisionaccess(); //Work as country        
            $site = $this->siteListRepo->Select($sitelist, $isfound);       // select all sites for permission as this is accessible to admin user only
            if ($site === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            } else {
                $user = $this->userRepo->SearchOrFail($userid, $isfound);
                if (!$isfound) {
                    throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $userid);
                } else {
                    $usertype = $user['User_Type'];
                    // get site access list by user id
                    $siteaccess = $this->siteAccessRepo->GetSiteAccessList($userid);
                    $accessdata = [];
                    $divisionsiteaccess = [];
                    if (count($siteaccess) > 0) {
                        $access = '';
                        for ($i = 0; $i < count($siteaccess); $i++) {
                            $access .= $siteaccess[$i]['Sid'] . ',';
                        }
                        $access = substr($access, 0, -1);
                        $accessdata = explode(',', $access);
                        $div = [];
                        if ($usertype == 2 || $usertype == 3) {
                            // get division ids by sid (Division as Country ) -
                            $divisionaccess = $this->siteListRepo->getDivisionBySid($accessdata, $isfound);
                            if (!$isfound) {
                                return response($this->GenerateResponse(500, []), 500);
                            }
                            for ($i = 0; $i < count($divisionaccess); $i++) {
                                array_push($div, strval($divisionaccess[$i]['Division_Id']));
                            }
                        }
                        // if ($usertype == 3) {
                        //     // Country wise (OPERATIONS DATA COORDINATOR)      
                        //     $divisionaccess = $this->siteListRepo->getDistrictBySid($accessdata, $isfound);
                        //     if (!$isfound) {
                        //         return response($this->GenerateResponse(500, []), 500);
                        //     }
                        //     for ($i = 0; $i < count($divisionaccess); $i++) {
                        //         array_push($div, strval($divisionaccess[$i]['District_Id']));
                        //     }
                        // }
                        $divisionsiteaccess = array_unique($div);
                    }

                    // get all division (Work as country)                  
                    $division = $this->divisionListRepo->GetFilterDivisions($divisionlist, $isfound);
                    if ($division === null || !$isfound) {
                        throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
                    }
                    // get all sub division (district)
                    $district = $this->districtListRepo->Select($isfound);
                    if ($district === null || !$isfound) {
                        throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
                    }
                    return response($this->GenerateResponse(200, ['user' => $user, 'usertype' => $usertype, 'site' => $site, 'division' => $division, 'subdivision' => $district, 'usersiteaccess' => $accessdata, 'divisionsiteaccess' => $divisionsiteaccess], '', true), 200);
                }
            }
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function updatesiteaccess(Request $request)
    {
        $isfound = true;
        try {
            DB::beginTransaction();
            $params = $request->except('_method', '_token');
            $userid = $params['User_Id'];
            if ($params['User_Type'] == 2 || $params['User_Type'] == 3) {
                // Division (Division User) Or // Country wise (OPERATIONS DATA COORDINATOR)    
                $access = '';
                $site = $this->siteListRepo->FindSiteByDivisionId($params['DivisionList'], $isfound);
                if (!$isfound) {
                    return response($this->GenerateResponse(500, []), 500);
                } else {
                    foreach ($site as $val) {
                        $access .= $val['id'] . ',';
                    }
                }
            } else {
                // Site (Admin OR Dealer)
                $access = '';
                $site = $params['SiteList'];
                foreach ($site as $val) {
                    $access .= $val . ',';
                }
            }
            if (count($site) > 0) {
                $access = substr($access, 0, -1);
                $access = explode(',', $access);
            } else {
                $access = [];
            }
            $siteaccesscount = $this->siteAccessRepo->GetUserCount($userid, $isfound);
            if (!$isfound) {
                return response($this->GenerateResponse(500, []), 500);
            } else {
                if ($siteaccesscount == 0) {
                    for ($i = 0; $i < count($access); $i++) {
                        $save = $this->siteAccessRepo->SaveSiteAccess($userid, $access[$i]);
                        if (!$save) {
                            return response($this->GenerateResponse(442, [], "Unable to save Please check exception"), 442);
                        }
                    }
                } else {
                    $delete = $this->siteAccessRepo->DeleteSiteAccess($userid);
                    if ($delete) {
                        for ($i = 0; $i < count($access); $i++) {
                            $save = $this->siteAccessRepo->SaveSiteAccess($userid, $access[$i]);
                            if (!$save) {
                                return response($this->GenerateResponse(442, [], "Unable to save Please check exception"), 442);
                            }
                        }
                    }
                }
            }
            DB::commit();
            return response()->json($this->GenerateResponse(200, [], 'Plant Permission Saved Successfully'), 200);
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }
    // private $routes;
    //Page -
    public function getpages()
    {
        try {
            $isfound = true;
            // $this->routes = $this->generateRoutes();
            // // $routelist = Route::getRoutes();
            // $webroutes = $this->routes->reject(function ($value, $key) {
            //     return preg_match("/api/i", $value['uri'])
            //         || substr($value['uri'], 0, 1) === '_';
            // })
            //     ->values();
            $page = $this->pageListRepo->Select($isfound);
            if ($page === null || !$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " get/fetch exception");
            }
            return response()->json($this->GenerateResponse(200, $page, '', true), 200);
        } catch (Exception $e) {
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    // /**
    //  * @return Collection
    //  */
    // private function generateRoutes(): Collection
    // {
    //     Artisan::call('route:list --json --columns=method,uri,name');
    //     return collect(json_decode(Artisan::output(), true));
    // }

    public function createpage(Request $request)
    {
        $isfound = true;
        $issaved = true;
        $wantreturn = false;
        try {
            DB::beginTransaction();
            $params = $request->except('_method', '_token', 'id');
            $findby = [
                'Permission_Name' => $params['Permission_Name']
            ];
            $page = $this->pageListRepo->FindFirstByArgument($findby, $isfound);
            if (!$isfound) {
                return response($this->GenerateResponse(500, []), 500);
            } elseif (count($page) > 0 && $isfound) {
                return response($this->GenerateResponse(500, [], "Permission Name " . $params['Permission_Name'] . " already exist"), 500);
            } else {
                $data = [
                    'Permission_Name' => $params['Permission_Name'],
                    'Path_Name' => $params['Path_Name'],
                    'Menu_Name' => $params['Menu_Name'],
                    'Page_Description' => $params['Page_Description'],
                    'Create_By' => Auth::guard('admin')->user()->Login_Id,
                    'Create_Date' => date('Y-m-d H:i:s')
                ];
                $save = $this->pageListRepo->Save($data, $issaved, $wantreturn);
                if ($save === null && !$issaved || !$issaved) {
                    throw new Exception("Model Exception : " . __METHOD__ . " exception saving user");
                } else {
                    // give permission to admin user when new page is created by Relcon -
                    $roleid = 2;    //admin role id
                    $userrole = $this->userroleRepo->SearchOrFail($roleid, $isfound);
                    if (!$isfound) {
                        throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $roleid);
                    }
                    $pageaccess = $userrole['Page_Access'];
                    $pageaccess = $pageaccess . ',' . $params['Permission_Name'];
                    $updatearr = [
                        'Page_Access' => $pageaccess
                    ];
                    $update = $this->userroleRepo->Update($userrole['id'], $updatearr, $issaved, false);
                    if (!$issaved) {
                        throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $userrole['id'] . " user role update failed");
                    }
                    DB::commit();
                    return response($this->GenerateResponse(200, [], "Page detail saved successfully"), 200);
                }
            }
        } catch (Exception $e) {
            DB::rollback();
            $this->StoreException($e);
            $message = $e->getMessage();
            return response($this->GenerateResponse(500, [], $message), 500);
        }
    }

    public function getprimarypage($id)
    {
        $isfound = true;
        try {
            $page = $this->pageListRepo->SearchOrFail($id, $isfound);
            if (!$isfound) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $id);
            } else {
                return response($this->GenerateResponse(200, $page, '', true), 200);
            }
        } catch (Exception $ex) {
            $this->WriteGeneralException($ex);
            if (config('app.env') === 'local') { //set to local in env file to indentify the error
                return response()->json($ex->getMessage(), 500);
            } else {
                return response($this->GenerateResponse(500, [], 'Server Error : Try again later.'), 500);
            }
        }
    }

    public function updatepage(Request $request)
    {
        $issaved = true;
        $isreturn = false;
        try {
            DB::beginTransaction();
            $id = $request->id;
            $params = $request->except('_method', '_token', 'id');
            $update = $this->pageListRepo->Update($id, $params, $issaved, $isreturn);
            if (!$issaved) {
                throw new Exception("Model Exception : " . __METHOD__ . " exception for id : " . $id . " page update failed");
            } else {
                DB::commit();
                return response($this->GenerateResponse(200, [], "Page detail updated successfully"), 200);
            }
        } catch (Exception $ex) {
            DB::rollback();
            $this->WriteGeneralException($ex);
            if (config('app.env') === 'local') { //set to local in env file to indentify the error
                return response()->json($ex->getMessage(), 500);
            } else {
                return response($this->GenerateResponse(500, [], 'Server Error : Try again later.'), 500);
            }
        }
    }

    //Search User Data
    public function SearchUserData($value)
    {
        $isfound = true;
        $list = $value;
        try {
            $data = [];
            //get data for Search of User            
            $data = $this->userRepo->GetSearchUserData($list, $isfound);

            return response()->json($this->GenerateResponse(200, ['UserList' => $data], '', true), 200);
        } catch (Exception $ex) {
            $this->StoreException($ex);
            return response()->json($this->GenerateResponse(500));
        }
    }

    //Search User Data
    public function bladecall()
    {

        try {
            $data = ['ddddddd'];
            //get data for Search of User  
            return view('test', ['groupedData' => $data]);
        } catch (Exception $ex) {
            $this->StoreException($ex);
            return response()->json($this->GenerateResponse(500));
        }
    }
}
