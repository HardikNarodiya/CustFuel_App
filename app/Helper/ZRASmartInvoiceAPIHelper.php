<?php

namespace App\Helper;

use App\Tools\OtherTrait;
use Illuminate\Support\Facades\Log;

class ZRASmartInvoiceAPIHelper
{
    use OtherTrait;
    // public static $baseurl = 'http://localhost:8080/VSDC';
    public static $baseurl = 'http://192.168.0.146:8080/VSDC';  //Hardikbhai's Pc IP
    // public static $baseurl = 'http://209.38.121.52:8080/smartinvoice'; //for live


    //Execute Post Sales Details API To get SmartInvoice
    public static function GetSalesInvoice($TrxDetails)
    {
        $response = [];
        $TrxDetails = json_encode($TrxDetails);
        // $url = "";
        $url = self::$baseurl  . '/trnsSales/saveSales';

        // Initialize cURL
        $ch = curl_init();

        // Set the cURL options for POST request
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true); // Set as a POST request
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // To return the result as a string
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json',
        ]);
        // curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data)); // JSON encode the data
        curl_setopt($ch, CURLOPT_POSTFIELDS, $TrxDetails); // JSON encode the data
        curl_setopt($ch, CURLOPT_TIMEOUT, 30); // Optional timeout

        // Execute the cURL request
        $response = curl_exec($ch);

        // Check for errors
        if (curl_errno($ch)) {
            Log::alert('ErrorPostAPI_' . $ch);
            return 'Error:' . curl_error($ch);
        }

        // Close the cURL session
        curl_close($ch);
        // ----------------------------------------------------------------------
        //Set All Request  Save in daily log
        $log = [
            'URI' => $url,
            'METHOD' => 'POST',
            'REQUEST_BODY' => $TrxDetails,
            'RESPONSE' => $response
        ];
        $log = stripslashes(json_encode($log));
        Log::channel('daily')->info($log);
        // ----------------------------------------------------------------------
        return json_decode($response, true);
    }
}
