<?php

namespace App\Helper;

use App\Tools\OtherTrait;

class OrderNumberHelper
{
    use OtherTrait;
    public static function GenrateOrderNo($customer, $lastorderno)
    {

        if ($lastorderno == '') {
            $lastdigits = "0001";
        } else {
            $temp =  explode("-", $lastorderno);
            $lastdigits = $temp[1];
        }
        $fixstring = $customer;

        if ($lastorderno != null) {
            $lastdigits = str_pad($lastdigits + 1, 4, '0', STR_PAD_LEFT);
        }
        $neworder = $fixstring . "-" . $lastdigits;
        return $neworder;
    }


    public static function GenerateMDUOrderNumber()
    {
        $date = date('Y-m-d H:i:s');
        $year = date('Y');
        $date = date('d');
        $month = date('m');
        $hour = date('H');
        $minute = date('i');
        $second = date('s');
        $stringgen = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $shufflestring = str_shuffle($stringgen);
        $randomstirng = substr($shufflestring, 0, 3);
        $ordernumber = $second  . $minute . $hour . $date . $month . $year; //. $randomstirng;
        return $ordernumber;
    }
    // $customerNo = "1111";
    // if ($customer != null) {
    //     $customerNo = str_pad($customer[0]['Customer_No'] + 1, 4, '0', STR_PAD_LEFT);
    // }

}
