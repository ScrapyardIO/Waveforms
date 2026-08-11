<?php

namespace Waveforms\Tests\Unit;

use Fabricate\Config\Repository;
use Fabricate\Core\Machine;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use Waveforms\Core\MagicAliases\Actuator;
use Waveforms\Core\Providers\WaveformsServiceProvider;
use Waveforms\Fans\FansServiceProvider;
use Waveforms\LEDs\LEDsServiceProvider;
use Waveforms\Motion\MotionSensorServiceProvider;
use Waveforms\Potentiometers\PotentiometersServiceProvider;
use Waveforms\Servos\ServosServiceProvider;

class WaveformsProvidersTest extends TestCase
{
    protected function tearDown(): void
    {
        Actuator::clearResolvedInstance();

        parent::tearDown();
    }

    public function testProvidersRegisterOnlyEnabledActuators(): void
    {
        $config = require dirname(__DIR__, 2).'/config/waveforms.php';
        $config['fan']['enabled'] = true;
        $config['potentiometer']['enabled'] = true;
        $config['neopixel']['enabled'] = true;
        $config['positional-servo']['enabled'] = true;

        $program = new Machine(dirname(__DIR__, 2));
        $program->instance('config', new Repository(['waveforms' => $config]));

        $registry = new class {
            /** @var array<string, class-string> */
            public array $actuators = [];

            public function addActuator(string $name, string $class_name): void
            {
                $this->actuators[$name] = $class_name;
            }
        };
        Actuator::swap($registry);

        (new FansServiceProvider($program))->boot();
        (new ServosServiceProvider($program))->boot();
        (new PotentiometersServiceProvider($program))->boot();
        (new LEDsServiceProvider($program))->boot();

        self::assertSame([
            'fan' => \Waveforms\Fans\Fan::class,
            'positional-servo' => \Waveforms\Servos\PositionalServo::class,
            'potentiometer' => \Waveforms\Potentiometers\Potentiometer::class,
            'neopixel' => \Waveforms\LEDs\NeoPixel::class,
        ], $registry->actuators);
    }

    public function testAllNewActuatorFeaturesDefaultToDisabled(): void
    {
        $config = require dirname(__DIR__, 2).'/config/waveforms.php';

        foreach ([
            'fan',
            'positional-servo',
            'continuous-servo',
            'led',
            'neopixel',
            'potentiometer',
        ] as $key) {
            self::assertFalse($config[$key]['enabled'], "Expected [{$key}] to default disabled.");
        }
    }

    public function testWaveformsAggregateIncludesActuatorDomainProviders(): void
    {
        $providers = (new ReflectionClass(WaveformsServiceProvider::class))
            ->getDefaultProperties()['providers'];

        self::assertContains(FansServiceProvider::class, $providers);
        self::assertContains(ServosServiceProvider::class, $providers);
        self::assertContains(PotentiometersServiceProvider::class, $providers);
        self::assertContains(LEDsServiceProvider::class, $providers);
        self::assertContains(MotionSensorServiceProvider::class, $providers);
    }
}
