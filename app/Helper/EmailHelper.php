<?php

namespace App\Helper;

use App\Tools\OtherTrait;
use Exception;
use Illuminate\Support\Facades\Log;

class EmailHelper
{
    use OtherTrait;
    //This is for Email send from Karanhos to Karanuat project live project 
    // where request send from karanhos to karanuat to send email (because there is not working Email send port in KaranHos server(209.38.121.52))
    protected static $baseurl = 'http://127.0.0.1:8000/relcon-tech/send-email'; //Gaurav Pc url
    // protected static $baseurl = 'http://karanhos.localhost/relcon-tech/send-email'; //Gaurav Pc url
    // protected static $baseurl = 'http://karan.localhost/relcon-tech/send-email'; //Drashti Pc url
    // protected static $baseurl = 'https://karanuat.relconsystems.com/relcon-tech/send-email';

    public static function SendEmaildata($type, $arr_postmaildata)
    {
        // if ($type == 1) {  // create order email
        $url = self::$baseurl  . '/getemaildata';
        $curl = curl_init();
        $arr_postmaildata['type'] = $type;
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($arr_postmaildata),
            CURLOPT_HTTPHEADER => array(
                'Authorization: $2y$10$ulDBXdd7rElGjlEhW0/kV.U42gSVRSTFVeZX1y.kk.e5F.eXZ3JqC',
                'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);


        // Check for errors
        if (curl_errno($curl)) {
            Log::alert('ErrorPostAPI_' . $curl);
            return 'Error:' . curl_error($curl);
        }

        // Close the cURL session
        curl_close($curl);
        // ----------------------------------------------------------------------
        //Set All Request  Save in daily log
        $log = [
            'URI' => $url,
            'METHOD' => 'POST',
            'REQUEST_BODY' => $arr_postmaildata,
            'RESPONSE' => $response
        ];
        $log = stripslashes(json_encode($log));
        Log::channel('daily')->info($log);

        // }
    }
}
