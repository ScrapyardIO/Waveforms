<?php

namespace Waveforms\Core\Providers;

use Fabricate\NutsAndBolts\AggregateServiceProvider;
use Waveforms\Actuation\ActuationServiceProvider;
use Waveforms\Distance\DistanceSensorServiceProvider;
use Waveforms\Environment\EnvironmentSensorServiceProvider;
use Waveforms\Fans\FansServiceProvider;
use Waveforms\LEDs\LEDsServiceProvider;
use Waveforms\Motion\MotionSensorServiceProvider;
use Waveforms\Potentiometers\PotentiometersServiceProvider;
use Waveforms\Servos\ServosServiceProvider;

class WaveformsServiceProvider extends AggregateServiceProvider
{
    protected array $providers = [
        ActuationServiceProvider::class,
        SensorsServiceProvider::class,
        DistanceSensorServiceProvider::class,
        MotionSensorServiceProvider::class,
        EnvironmentSensorServiceProvider::class,
        FansServiceProvider::class,
        ServosServiceProvider::class,
        PotentiometersServiceProvider::class,
        LEDsServiceProvider::class,
    ];

    public function register(): void
    {
        // @todo - publish config if we use is (we should be)

        parent::register();
    }
}
