<?php

namespace App\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\User\Loginrequest;
use App\ORM_Model\SiteAccess\Methods\SiteAccessInterface;
use App\ORM_Model\Users\Methods\UsersInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Artisan;

class WebAuthController extends Controller
{
    // NOT IN USE (FOR TESTING PERPOSE ONLY)
    protected $usersRepo;
    protected $siteAccessRepo;
    public function __construct(
        UsersInterface $userInterface,
        SiteAccessInterface $siteAccessInterface
    ) {
        $this->usersRepo = $userInterface;
        $this->siteAccessRepo = $siteAccessInterface;
    }
    public function viewlogin()
    {
        return view('auth.login');
    }

    public function verifylogin(Loginrequest $request)
    {
        $isfound = true;
        $params = $request->except('_method', '_token');
        $findby = [
            'Login_Id' => $params['Login_Id']
        ];
        $user = $this->usersRepo->FindFirstByArgument($findby, $isfound);
        if (!$isfound) {
            return redirect()->back()->with('error', 'Oops..Something went wrong. Try again');
        } else {
            if (count($user) == 0) {
                return redirect()->back()->with('error', 'Invalid Credentials');
            } else {
                $remember = ($request->has('remember')) ? true : false;
                $credentials = ['Login_Id' => $params['Login_Id'], 'password' => $params['password']];
                if (Auth::guard('admin')->attempt($credentials, $remember)) {
                    $user = Auth::guard('admin')->user();
                    // Session::put('site_access', $user->Access);
                    if ($user->Role_Id == 1) {
                        Session::put('site_access', 'All');
                    } else {
                        $siteAccess = $this->siteAccessRepo->GetSiteAccessList($user->id);
                        if (count($siteAccess) == 0) {
                            return redirect()->back()->with('error', 'Oops..Something went wrong. Try again');
                        } else {
                            $sitelist = '';
                            for ($i = 0; $i < count($siteAccess); $i++) {
                                $sitelist .= $siteAccess[$i]['Sid'] . ',';
                            }
                            $sitelist = substr($sitelist, 0, -1);
                            Session::put('site_access', $sitelist);
                        }
                    }
                    return redirect()->route('home');
                } else {
                    return redirect()->back()->with('error', 'Invalid Credentials');
                }
            }
        }
    }

    public function userlogout()
    {
        Session::flush();
        auth()->guard('admin')->logout();
        return redirect()->route('login');
    }
}
