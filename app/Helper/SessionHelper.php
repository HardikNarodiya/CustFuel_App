<?php

namespace App\Helper;

use App\Tools\OtherTrait;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class SessionHelper
{
    use OtherTrait;

    // this function is use for (get user siteaccess from session)
    public static function GetSiteaccess()
    {
        $site_access = Session::get('site_access');
        // Log::warning('--with Helper---' . $site_access . '-------with Helper----------');
        if (!Session::has('site_access')) {
            Log::warning('Helper Session expired or not found for site_access');
        }
        $sitelist = $site_access;
        if ($site_access == "All") {
        } else {
            $sitelist = explode(',', $site_access);
        }
        return $sitelist;
    }

    // this function is use for (get user division from session)
    public static function GetDivisionaccess()
    {
        $division_access = Session::get('division_access');
        $divisionlist = $division_access;
        if ($divisionlist == "All") {
        } else {
            $divisionlist = explode(',', $divisionlist);
        }
        return $divisionlist;
    }
}
