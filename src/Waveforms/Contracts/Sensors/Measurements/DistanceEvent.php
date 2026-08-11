<?php

namespace Waveforms\Contracts\Sensors\Measurements;



use Waveforms\Contracts\Sensors\Enums\DistanceUnit;

abstract class DistanceEvent extends SensorEvent
{
    public function __construct(
        protected readonly int|float $distance,
        protected readonly DistanceUnit $unit,
        int|float $timestamp
    ) {
        parent::__construct($timestamp);
    }
}
