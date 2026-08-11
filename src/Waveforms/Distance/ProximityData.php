<?php

namespace Waveforms\Distance;

use Waveforms\Contracts\Sensors\Enums\DistanceUnit;
use Waveforms\Contracts\Sensors\Measurements\DistanceEvent;

class ProximityData extends DistanceEvent
{
    public function __construct(
        int|float $value,
        DistanceUnit $unit,
        int|float $timestamp
    ) {
        parent::__construct($value, $unit, $timestamp);
    }
}
