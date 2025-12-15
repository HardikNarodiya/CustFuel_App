<?php

namespace App\Tools;

trait SMSTrait
{
    public function Send2FactorOTP($mobileno, $otp): bool
    {
        $url = 'https://2factor.in/API/V1/5a4e20c7-3b7a-11eb-83d4-0200cd936042/SMS/' . $mobileno . '/' . $otp . '/' . 'Relcon Fuel';
        $response = $this->SMSCurlMethod($url);
        if ($response == null) {
            return false;
        } else {
            if (array_key_exists('Status', $response)) {
                if (strtoupper($response['Status']) == 'SUCCESS') {
                    return true;
                } else {
                    return false;
                }
            } else {
                return false;
            }
        }
    }
    public function SMSCurlMethod($url = '')
    {
        //$url = urlencode($url);
        $connection = curl_init();
        curl_setopt($connection, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($connection, CURLOPT_POST, false);
        curl_setopt($connection, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($connection, CURLOPT_URL, $url);
        curl_setopt($connection, CURLOPT_RETURNTRANSFER, true);
        $responseReader = curl_exec($connection);
        $responseData = json_decode($responseReader, true);
        return $responseData;
    }
}
