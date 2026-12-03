<?php

namespace App\Console\Commands;

use App\Services\Mqtt\MqttService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use PhpMqtt\Client\Exceptions\MqttClientException;

#[Signature('mqtt:publish {topic} {message} {--qos=0} {--retain}')]
#[Description('Kirim pesan ke topik MQTT.')]
class MqttPublishCommand extends Command
{
    /**
     * Jalankan perintah console.
     */
    public function handle(MqttService $mqtt): int
    {
        try {
            // Argumen CLI selalu berupa string, jadi di-cast dulu.
            $mqtt->publish(
                $this->argument('topic'),
                $this->argument('message'),
                (int) $this->option('qos'),
                (bool) $this->option('retain')
            );
        } catch (MqttClientException $exception) {
            $this->error('MQTT error: '.$exception->getMessage());

            return self::FAILURE;
        }

        $this->info('Published to ['.$this->argument('topic').'].');

        return self::SUCCESS;
    }
}
