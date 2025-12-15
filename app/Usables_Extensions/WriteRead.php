<?php

namespace App\Usables_Extensions;

use Exception;
use Illuminate\Support\Facades\Log;

trait WriteRead
{
    // Write Model Exceptions
    public function WriteModelException(Exception $ex)
    {
        $errorstring = "****************************Modal-Exception****************************\n";
        $errorstring .= "Date-Time : " . date('Y-m-d H:i:s') . "\n";
        $errorstring .= "Trace :" . $ex->getTraceAsString();
        $errorstring .= "Error : " . $ex->getMessage() . "\n";
        $errorstring .= "***************************End-Exception*************************\n";
        Log::info($errorstring);
    }
    // Read Model Exceptions
    public function ReadModelException(Exception $ex) {}
    //Write General Exception
    public function WriteGeneralException(Exception $ex) {}
    //Read General Exception 
    public function ReadGeneralException(Exception $ex) {}
}
