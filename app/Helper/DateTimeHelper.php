<?php

namespace App\Helper;

use App\Tools\OtherTrait;
use Carbon\Carbon;

class DateTimeHelper
{
    use OtherTrait;
    //Zambia Date Time is running (-3:30 hours late from india)
    public static function ZambiaDateTime()
    {
        // $currenttime = date('Y-m-d H:i:s');
        // $datetime = date("Y-m-d H:i:s", strtotime("-3 hours -30 minutes", strtotime($currenttime)));
        // return $datetime;

        // Set the Zambia timezone (Africa/Lusaka)
        $zambiaTime = Carbon::now('Africa/Lusaka');
        return $zambiaTime->format('Y-m-d H:i:s');
    }
}
