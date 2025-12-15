<?php

namespace App\Helper;

use App\Tools\OtherTrait;
use Illuminate\Support\Facades\Log;

class WhatsappAPIHelper
{
    use OtherTrait;

    //Execute Get API To KARAN LIVE Server
    public static function CallGetAPIByOrderNo($orderno)
    {
        $response = [];
        // $jsonencodefields = json_encode($orderno);
        // $url = "";
        $url = "http://www.wpadmin.star52app.com/api-panel/panel.php";

        // Set the parameters for the GET request
        $params = [
            'username' => 'arvex',
            'password' => 'Arvex@121',
        ];

        // Initialize cURL
        $ch = curl_init();

        // Build the full URL with query parameters
        $queryString = http_build_query($params);
        $fullUrl = $url . '?' . $queryString;

        // Set the cURL options
        curl_setopt($ch, CURLOPT_URL, $fullUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // To return the result as a string
        curl_setopt($ch, CURLOPT_TIMEOUT, 30); // Optional timeout

        // Execute the cURL request
        $response = curl_exec($ch);

        // Check for cURL errors
        if (curl_errno($ch)) {
            Log::alert($response);
            return 'Error:' . curl_error($ch);
        }
        // Close the cURL session
        curl_close($ch);
        // ----------------------------------------------------------------------
        //Set All Request  Save in daily log
        $log = [
            'URI' => $url,
            'METHOD' => 'GET',
            'REQUEST_BODY' => $params,
            'RESPONSE' => $response
        ];
        $log = stripslashes(json_encode($log));
        Log::channel('daily')->info($log);
        // ----------------------------------------------------------------------
        // $response =
        // '{"message": "No Orders found"}';
        // '[{"order_no":"666723-7986","otp":"123456","customer_no":"666723","plant_code":"KP28","vehicle_no":"Zambezi Rd","customer_name":"Karan Petroleum Genset fuel account","product":"Petrol","qty":"20.00","unit_price":"30.05","net_amt":"601.00","order_date":"2024-09-14 07:24:57","driver_name":"Chloe - Zambezi"}]';
        // Return or process the response
        return json_decode($response, true);
    }

    //Execute Post Order Details API To KARAN LIVE Server
    public static function CallPostOrderAPI($OrderDetails)
    {
        $response = [];
        // $jsonencodefields = json_encode($orderno);
        $url = "";
        // $url = "https://www.karanfuel.com/Api_karan/orderProcess";

        // Prepare the data to be sent as JSON
        $data = [
            "username" => "RFIDUSER",
            "password" => "b0850a49d7a45b43ca68fd8ff429e4fe",
            "pushDetails" => $OrderDetails
        ];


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
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data)); // JSON encode the data
        curl_setopt($ch, CURLOPT_TIMEOUT, 30); // Optional timeout

        // Execute the cURL request
        $response = curl_exec($ch);

        // Check for errors
        if (curl_errno($ch)) {
            Log::alert($response);
            return 'Error:' . curl_error($ch);
        }

        // Close the cURL session
        curl_close($ch);
        // ----------------------------------------------------------------------
        //Set All Request  Save in daily log
        $log = [
            'URI' => $url,
            'METHOD' => 'POST',
            'REQUEST_BODY' => $data,
            'RESPONSE' => $response
        ];
        $log = stripslashes(json_encode($log));
        Log::channel('daily')->info($log);
        // ----------------------------------------------------------------------

        // Return or process the response
        return $response;

        // $response = '{"message":"Order Completed Successfully","order_details":[{"order_no":"666723-7986","customer_no":"666723"}]}';
        // '[{"order_no":"666723-7986","otp":"123456","customer_no":"666723","plant_code":"KP14","vehicle_no":"Zambezi Rd","customer_name":"Karan Petroleum Genset fuel account","product":"Diesel","qty":"20.00","unit_price":"30.05","net_amt":"601.00","order_date":"2024-09-14 07:24:57","driver_name":"Chloe - Zambezi"}]';
        // Return or process the response
        return json_decode($response, true);
    }

    // "otp":"589045",
}
