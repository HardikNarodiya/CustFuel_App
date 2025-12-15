<?php

namespace App\Helper;

use App\ORM_Model\Users\Methods\UsersInterface;
use App\Tools\OtherTrait;
use Exception;

class UserHelper
{
    use OtherTrait;
    public static function OTPVerify(array $params, array $user): bool
    {
        $isvalid = false;
        if ($params['OTP_Password'] == $user['otppassword']) {
            $isvalid = true;
        }
        return $isvalid;
    }
    public static function PasswordVerify(array $params, array $user, &$ispasswordok): array
    {
        $ispasswordok = true;
        $userrepo = resolve(UsersInterface::class);
            if ($userrepo->HashCheckPassword($user[0]['id'], $params['old_password'])) {
                $ispasswordok = true;
                return $params;
        } else {
            $ispasswordok = false;
        }

        return $params;
    }
}
