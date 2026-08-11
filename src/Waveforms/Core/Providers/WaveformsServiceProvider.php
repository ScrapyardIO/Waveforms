<?php

namespace Waveforms\Core\Providers;

use Fabricate\NutsAndBolts\AggregateServiceProvider;
use Waveforms\Distance\DistanceSensorServiceProvider;

class WaveformsServiceProvider extends AggregateServiceProvider
{
    protected array $providers = [
        ActuationServiceProvider::class,
        SensorsServiceProvider::class,
        DistanceSensorServiceProvider::class,
    ];

    public function register(): void
    {
        // @todo - publish config if we use is (we should be)

        parent::register();
    }
}
