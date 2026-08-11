<?php

namespace Waveforms\Core\MagicAliases;

use Fabricate\MagicAliases\MagicAlias;
use Waveforms\Actuation\ActuatorRegistry;
use Waveforms\Contracts\Actuation\Actuator as ActuatorContract;

/**
 * @method static ActuatorContract type(string $type, string $circuit)
 * @method static void addActuator(string $name, string $class_name)
 * @method static array listActuators()
 *
 * @see ActuatorRegistry
 */
class Actuator extends MagicAlias
{
    protected static function getMagicAliasAccessor(): string
    {
        return 'actuator';
    }
}
