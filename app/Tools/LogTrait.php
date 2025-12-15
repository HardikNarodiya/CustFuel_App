<?php

namespace App\Tools;

// use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

trait LogTrait
{
    public function StoreCMSLog($method, $message)
    {
        Log::info($method . ' : ' . $message);
        // $message ='Date '.date('Y-m-d H:i:s') .' '. $method . ' : ' . $message;
        // $fileName = 'cms/log.txt';
        // Storage::disk('public')->append($fileName, $message);
    }
}
