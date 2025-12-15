<?php

namespace App\Helper;

use App\Tools\OtherTrait;
use Illuminate\Support\Facades\Log;

class APIHelper
{
    use OtherTrait;

    //Execute Get API To KARAN LIVE Server
    public static function CallGetAPIByOrderNo($orderno)
    {
        $response = [];
        // $jsonencodefields = json_encode($orderno);
        // $url = "";
        $url = "https://www.karanfuel.com/Api_karan/order_details";

        // Set the parameters for the GET request
        $params = [
            'username' => 'RFIDUSER',
            'password' => 'b0850a49d7a45b43ca68fd8ff429e4fe',
            'orderno'  => $orderno,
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
            Log::alert('ErrorGetAPI_' . $ch);
            return 'Error:' . curl_error($ch);
        }
        // Close the cURL session
        curl_close($ch);
        // ----------------------------------------------------------------------
        //Set All Request  Save in daily log
        $log = [
            'URI' => $url,
            'METHOD' => 'POST',
            'REQUEST_BODY' => $params,
            'RESPONSE' => $response
        ];
        $log = stripslashes(json_encode($log));
        Log::channel('daily')->info($log);
        // ----------------------------------------------------------------------
        // $response =
        //     '[{"order_no":"1111-0117", "otp":"763729","customer_no":"667177","plant_code":"KP07","vehicle_no":"MEANWOOD","customer_name":"Vision Fund (Retail)","product":"Diesel","qty":"1440.00","unit_price":"28.90","net_amt":"41616.00","order_date":"2025-01-23 11:34:05","driver_name":"Vision Fund"}]'; //test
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
        // $url = "";
        $url = "https://www.karanfuel.com/Api_karan/orderProcess";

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
            'REQUEST_BODY' => $data,
            'RESPONSE' => $response
        ];
        $log = stripslashes(json_encode($log));
        Log::channel('daily')->info($log);
        // ----------------------------------------------------------------------

        // Return or process the response
        // return $response;

        // $response = '{"message":"Order Completed Successfully","order_details":[{"order_no":"667177-0007","customer_no":"667177"}]}'; //test

        // $response = '{"message":"Order Completed Successfully","order_details":[{"order_no":"666723-7986","customer_no":"666723"}]}';  //test 
        // '[{"order_no":"666723-7986","otp":"123456","customer_no":"666723","plant_code":"KP14","vehicle_no":"Zambezi Rd","customer_name":"Karan Petroleum Genset fuel account","product":"Diesel","qty":"20.00","unit_price":"30.05","net_amt":"601.00","order_date":"2024-09-14 07:24:57","driver_name":"Chloe - Zambezi"}]';
        // Return or process the response
        return json_decode($response, true);
    }

    //This function is use for send WP Msg to customer,driver,authorized users for multi purposes
    public static function SendWPMessage($type, $datawp)
    {
        // $type is identify as message is use for (order, customer, authorized) 
        // type- 1 => Order,
        // type- 2 => Customer,
        // type- 3 => Authorized,
        // type- 4 => closed shift
        //type- 5 => pending site for shift close(single site user msg)
        //type- 6 => pending sites for shift close(all sites together admin user msg)
        $response = [];
        $rquestbody = []; //this is for log to identify msg
        // $url = "";
        $url = "http://www.wpadmin.star52app.com/api-panel/api/message.php";
        $MobileNo = [];
        $message = "";
        //this is for Order Related
        if ($type === 1) {
            $CustMobileNo = $datawp['Mobile_No'];
            $DriverNo = isset($datawp['Driver_No']) ? $datawp['Driver_No'] : '';
            $AuthorizeNo = isset($datawp['Authorize_No']) ? $datawp['Authorize_No'] : '';
            $OrderNo = $datawp['Order_No'];
            $Otp = isset($datawp['Otp']) ? $datawp['Otp'] : '';
            $Qty = isset($datawp['Qty']) ? $datawp['Qty'] : '';
            $Product = isset($datawp['Product']) ? $datawp['Product'] : '';
            $VehicleNo = isset($datawp['Vehicle_No']) ? $datawp['Vehicle_No'] : '';
            $SiteName = isset($datawp['Site_Name']) ? $datawp['Site_Name'] : '';
            $Flag = $datawp['Flag'];

            //Send WP MSG To These Mobile numbers
            $MobileNo = [$CustMobileNo, $DriverNo, $AuthorizeNo];
            //set request body for wp msg log
            $rquestbody = [
                'Order_No' => $OrderNo,
                'Otp' => $Otp,
                'Qty' => $Qty,
                'Vehicle_No' => $VehicleNo,
                'Site_Name' => $SiteName,
                'Status' => $datawp['Flag'] == 0 ? 'Pending' : ($datawp['Flag'] == 1 ? 'Completed' : ($datawp['Flag'] == 2 ? 'Updated' : ($datawp['Flag'] == 3 ? 'Cancelled' : ''))),
                'MobileNo' => ['Custno' => $CustMobileNo, 'Driverno' => $DriverNo, 'AuthorizedNo' => $AuthorizeNo]
            ];

            if ($Flag === 0) {
                // When Order New Created
                $message = "Your order has been successfully created. Please find the details below:\n\n";
                $message .= "Order Number: *{$OrderNo}*\n";
                $message .= "OTP: *{$Otp}*\n";
                $message .= "Quantity: *{$Qty}* ltr. *{$Product}*\n";
                $message .= "Vehicle Number: *{$VehicleNo}*\n";
                $message .= "Station Name: *{$SiteName}*\n\n";
                $message .= "Thank you for choosing *Karan Group*!\n\n";
                $message .= "Warm regards,\n";
                $message .= "*Karan Group Team*";
            } elseif ($Flag === 1) {
                // When Order Completed
                $message = "Your order has been successfully completed. Below are the details:\n\n";
                $message .= "Order Number: *{$OrderNo}*\n";
                $message .= "Quantity Delivered: *{$Qty}* ltr. *{$Product}*\n";
                $message .= "Station Name: *{$SiteName}*\n\n";
                $message .= "Thank you for choosing *Karan Group*. We look forward to serving you again.\n\n";
                $message .= "Warm regards,\n";
                $message .= "*Karan Group Team*";
            } elseif ($Flag === 2) {
                // When Order Edited or Updated
                $message = "Your order has been updated. Below are the updated details:\n\n";
                $message .= "Order Number: *{$OrderNo}*\n";
                $message .= "Quantity: *{$Qty}* ltr. *{$Product}*\n";
                $message .= "Vehicle Number: *{$VehicleNo}*\n";
                $message .= "Station Name: *{$SiteName}*\n\n";
                $message .= "Thank you for choosing *Karan Group*!\n\n";
                $message .= "Warm regards,\n";
                $message .= "*Karan Group Team*";
            } elseif ($Flag === 3) {
                // When Order Cancelled
                $message = "We regret to inform you that your order has been cancelled.\n\n";
                $message .= "Order Number: *{$OrderNo}* \n";
                $message .= "Quantity: *{$Qty}* ltr. *{$Product}*\n\n";
                $message .= "This amount has been refunded to your account.\n\n";
                $message .= "Warm regards,\n";
                $message .= "*Karan Group Team*";
            }
        } elseif ($type === 3) {
            //This is for Authorized Person Send WP MSG 
            $authname = $datawp['Auth_Name'];
            $Username = $datawp['Username'];
            $Password = $datawp['Password'];
            $MobileNo = [$datawp['Mobile_No']]; //because it should be in array
            $CustomerName = $datawp['Customer_Name'];

            $message = "Dear  $authname\n";
            $message = "\n";
            $message .= "You have been assigned as the authorized person for $CustomerName.\n";
            $message .= "\n";
            $message .= "Your credentials are as follows:\n";
            $message .= "\n";
            $message .= "Username: *$Username*\n";
            $message .= "Password: *$Password*\n";
            $message .= "\n";
            $message .= "Please login using this link: *https://karanhos.relconsystems.com/login* create and manage orders for your company. Should you require any assistance, do not hesitate to contact us.\n";
            $message .= "\n";
            $message .= "Warm regards,\n";
            $message .= "*Karan Group Team*";
        } elseif ($type == 4) {
            //This is for shift close site user send WP MSG
            $siteid = $datawp['Site_Id'];
            $shiftid = $datawp['Shift_Id'];
            $Shift_Close_Time = $datawp['Shift_Close_Time'];
            $MobileNo = [$datawp['Mobile_No']]; //because it should be in array

            // $message = "Dear  $authname\n";
            // $message = "\n";
            $message = "Your Shift has been successfully closed. Please find the details below:\n\n";
            $message .= "Shift Id: $shiftid .\n";
            $message .= "Site Id: $siteid .\n";
            $message .= "\n";
            $message .= "Close Time: $Shift_Close_Time\n";
            $message .= "\n";
            $message .= "Warm regards,\n";
            $message .= "*Karan Group Team*";
        } elseif ($type == 5) {
            //This is for pending sites for shift close send WP MSG
            $siteid = $datawp['Site_Id'];
            $shiftid = $datawp['Shift_Id'];
            $Shift_Open_Time = $datawp['Open_Time'];
            $MobileNo = [$datawp['Mobile_No']]; //because it should be in array

            // $message = "Dear  $authname\n";
            // $message = "\n";
            $message = "Your shift is not yet closed. Kindly close it. Below are the relevant details:\n\n";
            $message .= "Shift Id: $shiftid .\n";
            $message .= "Site Id: $siteid .\n";
            $message .= "Open Time: $Shift_Open_Time\n";
            $message .= "\n";
            $message .= "Warm regards,\n";
            $message .= "*Karan Group Team*";
        } elseif ($type == 6) {
            //This is for pending sites for shift close - admin user send WP MSG
            $siteid = $datawp['Site_Id'];
            $MobileNo = [$datawp['Mobile_No']]; //because it should be in array

            // $message = "Dear  $authname\n";
            // $message = "\n";
            $message = "The shift is not yet closed for all the sites listed below. Kindly close them.\n\n";
            $message .= " $siteid \n";
            $message .= "\n";
            $message .= "Warm regards,\n";
            $message .= "*Karan Group Team*";
        }
        if (app()->environment('local')) {
         //   $MobileNo =  ['91' . '8160852240'];
            // $MobileNo =  ['91' . ''];

        }
        // Set the parameters for the GET request
        $postdata = [
            'token' => '66a48dd391896',
            "numbers" => $MobileNo, //it is use as multi array
            "message" => $message
        ];

        // Initialize cURL
        $data = json_encode($postdata, true);
        // Log::alert($data);
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                // 'Authorization: Basic bXhpbnRhZG06RHB3TWF4aW1vMjAyMCQk', //Testing
                // 'Authorization: Basic bXhpbnRhZG06RHB3aW50Mm8ybyQk', //Production
            ),
        ));

        // Execute the cURL request and get the response
        $response = curl_exec($curl);
        // Close the cURL session
        curl_close($curl);
        // ----------------------------------------------------------------------
        //Set All Request  Save in daily log
        $log = [
            'URI' => $url,
            'METHOD' => 'POST',
            'REQUEST_BODY' => $rquestbody, //it is commented because of it's data message
            'RESPONSE' => $response
        ];
        $log = stripslashes(json_encode($log));
        Log::channel('daily')->info($log);
        // ----------------------------------------------------------------------
        // Return or process the response
        return json_decode($response, true);
    }


    //This function is use for send tally data to tallyprime 

    public function SendDataToTallyPrime($Tallydata)
    {
        $response = [];

        $url = "https://api.excel2tally.in/api/User/SalesWithInventory";

        //live key - live_69ff8fb867bd4a7dabd0647aee680bff
        //Payload  - {
        // "body": [
        //     {
        //         "Invoice Date": "02-06-2025",
        //         "Invoice No": "KP02/000001",
        //         "Bill Ref No": "KP02/000001",
        //         "Voucher Type": "Sales Karan 12miles",
        //         "Customer Name": "Karan 12miles Collection",  // party name
        //         "B2C Customer Name": "Diesel Karan 12miles",  // SKU Name
        //         "Country": "zambia",  // current ""
        //         "Order No": "1",
        //         "Order Date": "02.06.2025",
        //         "Sales Ledger": "Fuel Retail Sales",
        //         "Item Name": "Diesel",  //PRoduct Name
        //         "Tax Rate": 16,
        //         "Godown": "Karan 12miles Location",
        //         "QTY": 4504.07,  //total_volume
        //         "UOM": "0",
        //         "Rate": 21.6552,  // base_price
        //         "Amount": 97536.4124, // amount
        //         "Narration": "Shift A - CASH Sale - Diesel-4504.07",
        //         "Vehical Number": "CASH SALE",
        //         "Vehical Type": "Regular"
        //     },
        //     {
        //         "Invoice Date": "03-02-2025",
        //         "Invoice No": "KP02/000002",
        //         "Bill Ref No": "KP02/000002",
        //         "Voucher Type": "Sales Karan 12miles",
        //         "Customer Name": "Karibu Logistics",
        //         "B2C Customer Name": "Diesel Karan 12miles", 
        //         "Country": "zambia",
        //         "Order No": "666894-0306",
        //         "Order Date": "02.06.2025",
        //         "Sales Ledger": "Fuel Retail Sales",
        //         "Item Name": "Diesel",
        //         "Tax Rate": 16,   
        //         "Godown": "Karan 12miles Location",
        //         "QTY": 400,
        //         "UOM": "0",
        //         "Rate": 20.5345,
        //         "Amount": 8213.7931,
        //         "Narration": "666894-0306 Karan 12miles 400.00",
        //         "Vehical Number": "AIF 2270 ZM",
        //         "Vehical Type": "Regular"
        //     }
        //     ]
        //     }

        $header = [
            'X-Auth-Key: test_434daf5092c4418ea0cf4c3ca645b3a9',
            'Template-Key: 1',
            'CompanyName: Relcon',
            'AddAutoMaster: 1',
            'Automasterids: 1',
            'version: 3',
            'Content-Type: application/json'
        ];
        // Initialize cURL
        $ch = curl_init();

        // Set the cURL options for POST request
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true); // Set as a POST request
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // To return the result as a string
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $Tallydata); // JSON encode the data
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
            'REQUEST_BODY' => $Tallydata,
            'RESPONSE' => $response
        ];
        $log = stripslashes(json_encode($log));
        Log::channel('daily')->info($log);
        // ----------------------------------------------------------------------

        // Return or process the response
        // return $response;

        // $response = '{"message":"Order Completed Successfully","order_details":[{"order_no":"667177-0007","customer_no":"667177"}]}'; //test

        // $response = '{"message":"Order Completed Successfully","order_details":[{"order_no":"666723-7986","customer_no":"666723"}]}';  //test 
        // '[{"order_no":"666723-7986","otp":"123456","customer_no":"666723","plant_code":"KP14","vehicle_no":"Zambezi Rd","customer_name":"Karan Petroleum Genset fuel account","product":"Diesel","qty":"20.00","unit_price":"30.05","net_amt":"601.00","order_date":"2024-09-14 07:24:57","driver_name":"Chloe - Zambezi"}]';
        // Return or process the response
        return json_decode($response, true);
    }
}
