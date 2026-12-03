<?php

namespace App\Services\Mqtt;

use PhpMqtt\Client\MqttClient;

interface MqttClientFactory
{
    // Supaya tes bisa menyuntik client palsu, bukan koneksi broker asli.
    public function create(): MqttClient;
}
