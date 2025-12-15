<?php

namespace App\Services;

require_once base_path('app/Helper/phpMQTT.php'); // Update with the actual path to phpMQTT

use phpMQTT;

class MqttService
{
    protected $mqtt;

    public function __construct()
    {
        $this->mqtt = new phpMQTT('192.168.0.44', 8883, 'ClientID_'.rand());
    }

    public function publish($topic, $message)
    {
        if ($this->mqtt->connect()) {
            $this->mqtt->publish($topic, $message, 1);
            $this->mqtt->close();
        } else {
            throw new \Exception("Could not connect to MQTT server");
        }
    }

    public function subscribe($topic, $callback)
    {
        if ($this->mqtt->connect()) {
            $this->mqtt->subscribe([$topic => ["qos" => 0, "function" => $callback]]);
            while($this->mqtt->proc()) {}
            $this->mqtt->close();
        } else {
            throw new \Exception("Could not connect to MQTT server");
        }
    }
}
