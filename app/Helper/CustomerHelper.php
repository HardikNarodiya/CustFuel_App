<?php

namespace App\Helper;

use App\Tools\OtherTrait;
use Exception;

class CustomerHelper
{
    use OtherTrait;
    public static function GenrateCustomerNo($customer)
    {
        $customerNo = "1111";
        if ($customer != null) {
            $customerNo = str_pad($customer[0]['Customer_No'] + 1, 4, '0', STR_PAD_LEFT);
        }
        return $customerNo;
    }
     public static function MoneyExchange($customer)
    {
      
    }
}