<?php

namespace App\Helper;

use App\Tools\OtherTrait;
use Carbon\Carbon;
use DateTime;

class TransactionNoHelper
{
    use OtherTrait;

    /**
     * Generating Transaction Number based on Date Time
     */
    public static function GenerateTrxNumber()
    {

        // $currentTimestamp = Carbon::now()->getTimestampMs() ;
        $date = DateTime::createFromFormat('U.u', microtime(true));
        // $Date = $date->format("YmdHisu");
        // bhavesh 29-10-2024
        // $Date =  $date->format("YmdHis") . sprintf("%03d", mt_rand(100, 999));
        $random= random_int(01, 99);
        $Date = $date->format('ymdu').sprintf("%02d", $random % 1000000);

        // $date = date('Y-m-d H:i:s');
        // $year = date('Y');
        // $date = date('d');
        // $month = date('m');
        // $hour = date('H');
        // $minute = date('i');
        // $second = date('s');
        // $rand = rand(100, 999);
        // $stringgen = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        // $shufflestring = str_shuffle($stringgen);
        // $randomstirng = substr($shufflestring, 0, 3);
        // $trxnumber = $rand.$second . $minute . $hour . $date . $month . $year;
        $trxnumber = $Date;
        return $trxnumber;
    }
}