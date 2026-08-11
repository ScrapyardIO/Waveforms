<?php

namespace Waveforms\Distance;

use Waveforms\Contracts\Sensors\Enums\DistanceUnit;
use Waveforms\Contracts\Sensors\Contracts\DetectionIC;

interface MeasuresDistance extends DetectionIC
{
    public function distance(DistanceUnit $unit = DistanceUnit::MM): float;

}
