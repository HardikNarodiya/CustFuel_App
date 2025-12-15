<?php

/**
 * phpMQTT
 *
 * @version 1.0
 */

class phpMQTT
{
    private $socket;       // Holds the socket resource
    private $address;      // Address of the MQTT broker
    private $port;         // Port to connect to
    private $clientid;     // Client ID to identify the connection
    private $username;     // Username for broker (optional)
    private $password;     // Password for broker (optional)
    private $keepalive;    // Keepalive interval
    private $will;         // Last Will message (optional)
    private $clean;        // Clean session flag
    private $connected = false;  // Connection status

    public function __construct($address, $port, $clientid, $keepalive = 60, $clean = true)
    {
        $this->address = $address;
        $this->port = $port;
        $this->clientid = $clientid;
        $this->keepalive = $keepalive;
        $this->clean = $clean;
    }

    /**
     * Connect to the MQTT broker.
     */
    public function connect($username = null, $password = null, $will = null)
    {
        $this->username = $username;
        $this->password = $password;
        $this->will = $will;

        // Try opening a socket to the broker
        $this->socket = fsockopen($this->address, $this->port, $errno, $errstr, 60);

        if (!$this->socket) {
            throw new Exception("Could not connect to MQTT broker: $errstr ($errno)");
        }

        // Send the MQTT connect packet
        $this->connected = $this->sendConnectPacket();
        return $this->connected;
    }

    /**
     * Publish a message to a given topic.
     */
    public function publish($topic, $message, $qos = 0, $retain = 0)
    {
        if (!$this->connected) {
            throw new Exception("Not connected to MQTT broker.");
        }

        $packet = $this->buildPublishPacket($topic, $message, $qos, $retain);
        fwrite($this->socket, $packet);
    }

    /**
     * Subscribe to a given topic.
     */
    public function subscribe($topics, $callback = null)
    {
        if (!$this->connected) {
            throw new Exception("Not connected to MQTT broker.");
        }

        $packet = $this->buildSubscribePacket($topics);
        fwrite($this->socket, $packet);

        // Continuously process messages
        while (!feof($this->socket)) {
            $response = $this->readResponse();
            if ($callback) {
                call_user_func($callback, $response);
            }
        }
    }

    /**
     * Disconnect from the broker.
     */
    public function close()
    {
        
        if ($this->connected) {
            $packet = chr(0xE0) . chr(0x00);  // MQTT DISCONNECT packet
            fwrite($this->socket, $packet);
            fclose($this->socket);
            $this->connected = false;
        }
    }

    private function sendConnectPacket()
    {
        // MQTT CONNECT packet format
        $packet = chr(0x10); // MQTT control packet type (CONNECT)
        $flags = chr(0x02); // Clean session flag
        $clientidLength = strlen($this->clientid);
        $keepalive = chr($this->keepalive >> 8) . chr($this->keepalive & 0xff);

        $variableHeader = chr(0) . chr(4) . 'MQTT' . chr(4); // Protocol Name and Level
        $variableHeader .= $flags . $keepalive;

        $payload = chr($clientidLength >> 8) . chr($clientidLength & 0xff) . $this->clientid;

        $remainingLength = chr(strlen($variableHeader) + strlen($payload));

        $packet .= $remainingLength . $variableHeader . $payload;

        return fwrite($this->socket, $packet);
    }

    private function buildPublishPacket($topic, $message, $qos, $retain)
    {
        $packet = chr(0x30 | ($qos << 1) | $retain); // PUBLISH packet
        $topicLength = strlen($topic);
        $payloadLength = strlen($message);

        $remainingLength = chr($topicLength >> 8) . chr($topicLength & 0xff) . $topic;

        if ($qos > 0) {
            $packetId = chr(0x00) . chr(0x01); // Packet Identifier
            $remainingLength .= $packetId;
        }

        return $packet . $remainingLength . $message;
    }

    private function buildSubscribePacket($topics)
    {
        $packet = chr(0x82); // SUBSCRIBE packet
        $topicsLength = 0;

        foreach ($topics as $topic => $details) {
            $topicsLength += strlen($topic) + 3;  // Topic Length + QoS
        }

        $remainingLength = chr($topicsLength >> 8) . chr($topicsLength & 0xff);

        return $packet . $remainingLength;
    }

    private function readResponse()
    {
        return fread($this->socket, 8192); // Read the MQTT response
    }
}
