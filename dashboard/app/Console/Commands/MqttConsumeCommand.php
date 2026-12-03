<?php

namespace App\Console\Commands;

use App\Services\Mqtt\MqttMessageHandler;
use App\Services\Mqtt\MqttService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use PhpMqtt\Client\Exceptions\MqttClientException;

#[Signature('mqtt:consume')]
#[Description('Berlangganan topik MQTT dan memproses pesan IoT yang masuk.')]
class MqttConsumeCommand extends Command
{
    /**
     * Jalankan perintah console.
     */
    public function handle(MqttService $mqtt, MqttMessageHandler $handler): int
    {
        $this->info('Connecting to MQTT broker at '.config('mqtt.host').':'.config('mqtt.port').' ...');

        // Mati yang rapi: Ctrl+C memutus loop sehingga client
        // disconnect bersih, bukan mati di tengah pesan.
        if (extension_loaded('pcntl')) {
            pcntl_async_signals(true);
            pcntl_signal(SIGINT, fn () => $mqtt->stop());
            pcntl_signal(SIGTERM, fn () => $mqtt->stop());
        }

        try {
            $mqtt->consume($handler);
        } catch (MqttClientException $exception) {
            $this->error('MQTT error: '.$exception->getMessage());

            return self::FAILURE;
        }

        $this->info('MQTT consumer stopped.');

        return self::SUCCESS;
    }
}
