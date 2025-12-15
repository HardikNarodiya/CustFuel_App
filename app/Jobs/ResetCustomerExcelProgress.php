<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Redis;

class ResetCustomerExcelProgress implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    protected $redisKey;

    public function __construct(string $redisKey)
    {
        $this->redisKey = $redisKey;
    }

    public function handle()
    {
        Redis::set($this->redisKey, 'Processing:0');
    }
}
