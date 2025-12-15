<?php

namespace App\Helper;

use App\Tools\OtherTrait;
use Exception;

class CustomerAuthorisedHelper
{
    use OtherTrait;
    public static function GenrateCustomerAuthorisedNo($data)
    {

        if ($data['lastCustomer_Authorised'] == $data['Customer_No']) {
            $lastdigits = "0001";
        } else {
            $temp =  explode("-", $data['lastCustomer_Authorised']);
            $lastdigits = $temp[1];
        }
        $fixstring = $data['Customer_No'];

        if ($data['lastCustomer_Authorised'] != $data['Customer_No']) {
            $lastdigits = str_pad(
                $lastdigits + 1,
                4,
                '0',
                STR_PAD_LEFT
            );
        }
        $newCustomer_Authorised = $fixstring . "-" . $lastdigits;
        return $newCustomer_Authorised;
    }
}
