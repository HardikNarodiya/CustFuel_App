<?php

namespace App\Http\Middleware;

use App\ORM_Model\PageList\Methods\PageListInterface;
use App\ORM_Model\UserRole\Methods\UserroleInterface;
use App\Tools\OtherTrait;
use Closure;
use Illuminate\Support\Facades\Auth;

class PageAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    use OtherTrait;
    private $userrole;
    private $pagelist;
    public function __construct(
        UserroleInterface $userroleInterface,
        PageListInterface $pageListInterface
    ) {
        $this->userrole = $userroleInterface;
        $this->pagelist = $pageListInterface;
    }
    public function handle($request, Closure $next)
    {
        $isfound = true;
        $user = Auth::guard('admin')->user();
        $roleid = $user->Role_Id;
        //$method = $request->method();
        //$url=$request->url();
        if ($roleid == 1) {
        } else {
            if ($request->isMethod('get')) {
                $findby = [
                    'Role_Id' => $roleid
                ];
                $role = $this->userrole->FindFirstByArgument($findby, $isfound);
                if (!$isfound) {
                    return response()->json($this->GenerateResponse(500, [], 'page-access-error : Oops.. Something went wrong. Try again'), 500);
                } else {
                    $pageaccess = $role['Page_Access'];
                    if ($pageaccess == null || empty($pageaccess)) {
                        return response()->json($this->GenerateResponse(403, [], 'Forbidden'), 403);
                    } else {
                        $accessarray = explode(',', $pageaccess);
                        // $pathinfo = explode('/', $request->path());
                        // $actualpath = $pathinfo[0];
                        $actualpath = $request->path();
                        $findby = [
                            'Path_Name' => $actualpath
                        ];
                        $page = $this->pagelist->FindFirstByArgument($findby, $isfound);
                        if (!$isfound) {
                            return response()->json($this->GenerateResponse(500, [], 'page-access-error : Oops.. Something went wrong. Try again'), 500);
                        } else if (count($page) == 0 && $isfound) {
                            return $next($request);         // if route not found in page list then continue to access that route
                            // return response()->json($this->GenerateResponse(500, [], 'page-access-error : Oops.. Something went wrong. Try again'), 500);
                        } else {
                            $permission = $page['Permission_Name'];
                            if (!in_array($permission, $accessarray)) {
                                return response()->json($this->GenerateResponse(403, [], 'Forbidden'), 403);
                                // return redirect()->back()->with('page-access-error', 'Contact Administrator : Access to page not granted yet');
                            }
                        }
                        //}
                    }
                }
            }
        }
        return $next($request);
    }
}
