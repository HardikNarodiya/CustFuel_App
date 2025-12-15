<?php

namespace App\Helper;

use App\ORM_Model\SiteList\Methods\SiteListRepo;
use App\ORM_Model\Users\Methods\UsersRepo;
use App\Tools\OtherTrait;

class CommonHelper
{
    use OtherTrait;

    // this function is use for (get site is in manual mode or not)
    public static function RoIsManual($sid)
    {
        $isfound = true;
        $siteListRepo = resolve(SiteListRepo::class);
        $data = ['id' => $sid];
        $site = $siteListRepo->FindFirstByArgument($data, $isfound);
        $isManual = 0;
        if ($site != null) {
            $isManual = $site['isManual'];
        }
        return $isManual;
    }

    //Check user id is authorized user or not..(if yes then return mobileno)
    public static function IsAuthorizedUser($userId)
    {
        $isfound = true;
        $userRepo = resolve(UsersRepo::class);
        $data = ['id' => $userId];
        $user = $userRepo->FindFirstByArgument($data, $isfound);
        $isAuthorized = 0;
        if ($user != null) {
            if ($user['Role_Id'] === 7 && $user['User_Type'] === 7) {
                //if User is Authorize Person then set Mobile_no for WP MSG
                $isAuthorized = $user['Mobile_No'];
            }
        }
        return $isAuthorized;
    }

    //Check Plant(Site) Country(Division) in return Division_Id(country)
    public static function FetchPlantCountry($Rocode)
    {
        $isfound = true;
        $siteListRepo = resolve(SiteListRepo::class);
        $data = ['Site_Id' => $Rocode];
        $site = $siteListRepo->FindFirstByArgument($data, $isfound);
        $SiteCountry = 0;
        if ($site != null) {
            $SiteCountry = $site['Division_Id'];
        }
        return $SiteCountry;
    }
}
