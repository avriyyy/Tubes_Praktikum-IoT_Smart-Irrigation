<?php

namespace App\Services\Mqtt;

use PhpMqtt\Client\MqttClient;

interface MqttClientFactory
{
    // Lets tests inject a fake client instead of a real broker connection.
    public function create(): MqttClient;
}
