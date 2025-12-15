<?php

namespace App\Tools;

use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

trait OtherTrait
{
    public function GenerateResponse(int $status, $figures = [], $message = '', $isbearer = false): array
    {
        if ($message == '')
            $OkMsg = 'Ok';
        else
            $OkMsg = $message;
        $statuslist = [
            '200' => $OkMsg,
            '500' => 'OOps! server error..try again. ' . $message,
            '401' => 'Unauthorized request..Bad user',
            '400' =>  $message,
            '501' => 'OOps! server error..not implemented try again. ' . $message,
            '442' => 'Invalid data : ' . $message,
            '403' => 'Forbidden.. Access to this page not granted'
        ];
        if (array_key_exists($status, $statuslist)) {
            $message = $statuslist[$status];
        }
        if ($isbearer) {
            return $figures;
        } else {
            return [
                'status' => $status,
                'message' => $message
            ];
        }
    }
    // public function GenerateResponse(int $status, $response = [], $error = ''): array
    // {
    //     $statuslist = [
    //         '200' => 'Ok',
    //         '417' => 'Expectation Failed : Invalid RO Code. RO Code not found',
    //         '202' => $error,
    //         '500' => 'Server Error : Something went wrong. ' . $error,
    //         '400' => 'Bad Request: ' . $error,
    //         '501' => 'Server Error : ' . $error
    //     ];
    //     if (array_key_exists($status, $statuslist)) {
    //         $message = $statuslist[$status];
    //     }

    //     if ($status == '200') {
    //         if (count($response) == 1 || count($response) == 0) {
    //             $message = $statuslist[$status];

    //             if (array_key_exists('message', $response)) {
    //                 $message = $response['message'];
    //             }
    //             return [
    //                 "error_code" => "$status",
    //                 "message" => $message
    //             ];
    //         } else {
    //             return $response;
    //         }
    //     } else {
    //         return [
    //             "error_code" => "$status",
    //             "message" => $message
    //         ];
    //     }
    // }
    public function GenerateOTP(): string
    {
        $sequence = '0123456789';
        $sequence = str_shuffle($sequence);
        $otp = substr($sequence, 0, 4);
        return $otp;
    }
    public function GenerateNewPassword(): string
    {
        $sequence = '0123456789';
        $sequence = str_shuffle($sequence);
        $newpass = substr($sequence, 0, 6);
        return $newpass;
    }
    public function StoreException(Exception $ex)
    {
        $errorstring = "****************************Web-Exception****************************\n";
        $errorstring .= "Date-Time : " . date('Y-m-d H:i:s') . "\n";
        $errorstring .= "Trace :" . $ex->getTraceAsString();
        $errorstring .= "Error : " . $ex->getMessage() . "\n";
        $errorstring .= "***************************End-Exception*************************\n";
        Log::info($errorstring);
        // $fileName = 'log/error.txt';
        // Storage::disk('public')->append($fileName, $errorstring);
    }
    public function FormatDataToString(array $data = []): string
    {
        $formatedstring = '';
        foreach ($data as $key => $val) {
            $formatedstring .= $key . '|' . trim($val) . ',';
        }
        $formatedstring = substr($formatedstring, 0, -1);
        return $formatedstring;
    }
    public function FormatStringToData(string $data = ''): array
    {
        $data = explode(',', $data);
        $formatedarray = [];
        for ($i = 0; $i < count($data); $i++) {
            $val = explode('|', $data[$i]);
            $formatedarray += [
                $val[0] => $val[1]
            ];
        }
        return $formatedarray;
    }
    public function GetDeviceType()
    {
        return [
            '1' => 'Pump',
            '2' => 'Tank',
            '3' => 'Printer',
            '4' => 'UPS',
            '5' => 'Operation',
            '6' => 'HOS'
        ];
    }
    public function GetPriorityType()
    {
        return [
            '1' => 'Normal',
            '2' => 'High'
        ];
    }
}
