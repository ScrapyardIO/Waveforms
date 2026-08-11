<?php

namespace Waveforms\Tests\Unit;

use GeneralPurposeIO\Contracts\Circuits\IntegratedCircuit;
use GeneralPurposeIO\Core\MagicAliases\Circuit;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Waveforms\Contracts\Actuation\ActuatorException;
use Waveforms\Contracts\Actuation\Interfaces\ContinuousServo as ContinuousServoCircuit;
use Waveforms\Contracts\Actuation\Interfaces\Fan as FanCircuit;
use Waveforms\Contracts\Actuation\Interfaces\PositionalServo as PositionalServoCircuit;
use Waveforms\Contracts\Actuation\Interfaces\Potentiometer as PotentiometerCircuit;
use Waveforms\Fans\Fan;
use Waveforms\Potentiometers\Potentiometer;
use Waveforms\Servos\ContinuousServo;
use Waveforms\Servos\PositionalServo;

class WaveformsWrappersTest extends TestCase
{
    protected function tearDown(): void
    {
        Circuit::clearResolvedInstance();

        parent::tearDown();
    }

    public function testFanDelegatesControlAndOptionalTachometer(): void
    {
        $circuit = new class implements FanCircuit {
            public bool $running = false;

            public int $speed = 0;

            public int $frequency = 0;

            public function on(): void
            {
                $this->running = true;
            }

            public function off(): void
            {
                $this->running = false;
            }

            public function speed(?int $percent = null): int
            {
                if (! is_null($percent)) {
                    $this->speed = $percent;
                }

                return $this->speed;
            }

            public function frequency(?int $hz = null): int
            {
                if (! is_null($hz)) {
                    $this->frequency = $hz;
                }

                return $this->frequency;
            }

            public function rpm(int $sample_ms = 500, int $pulses_per_revolution = 2): float
            {
                return $sample_ms === 250 && $pulses_per_revolution === 2 ? 1800.0 : 0.0;
            }

            public function close(): void {}
        };

        $fan = new Fan($circuit);
        $fan->on();
        self::assertTrue($circuit->running);
        $fan->off();
        self::assertFalse($circuit->running);

        self::assertSame(75, $fan->speed(75));
        self::assertSame(25_000, $fan->frequency(25_000));
        self::assertTrue($fan->hasTachometer());
        self::assertSame(1800.0, $fan->rpm(250));
    }

    public function testFanRejectsRpmWhenNoTachometerCapabilityExists(): void
    {
        $fan = new Fan($this->createMock(FanCircuit::class));

        self::assertFalse($fan->hasTachometer());

        $this->expectException(ActuatorException::class);

        $fan->rpm();
    }

    public function testPositionalServoDelegatesCalibrationMotionAndSweep(): void
    {
        $circuit = $this->createMock(PositionalServoCircuit::class);
        $circuit->expects($this->once())->method('calibrate')->with(500, 2500, 1500)->willReturnSelf();
        $circuit->expects($this->once())->method('to')->with(90, 250, 5);
        $circuit->expects($this->once())->method('sweep')->with(10, 170, [20, 160], 800, 5);
        $circuit->expects($this->once())->method('getPosition')->willReturn(90);

        $servo = new PositionalServo($circuit);

        self::assertSame($servo, $servo->calibrate(500, 2500, 1500));
        $servo->to(90, 250, 5);
        $servo->sweep(10, 170, [20, 160], 800, 5);
        self::assertSame(90, $servo->getPosition());
    }

    public function testContinuousServoDelegatesDirectionAndDeadband(): void
    {
        $circuit = $this->createMock(ContinuousServoCircuit::class);
        $circuit->expects($this->once())->method('clockwise')->with(65);
        $circuit->expects($this->once())->method('deadband')->with(88, 92)->willReturnSelf();
        $circuit->expects($this->once())->method('stop');

        $servo = new ContinuousServo($circuit);
        $servo->clockwise(65);
        self::assertSame($servo, $servo->deadband(88, 92));
        $servo->stop();
    }

    public function testPotentiometerDelegatesRawAndNormalizedPosition(): void
    {
        $circuit = $this->createMock(PotentiometerCircuit::class);
        $circuit->expects($this->once())->method('raw')->willReturn(2048);
        $circuit->expects($this->once())->method('position')->willReturn(0.5);

        $potentiometer = new Potentiometer($circuit);

        self::assertSame(2048, $potentiometer->raw());
        self::assertSame(0.5, $potentiometer->position());
    }

    #[DataProvider('validWrapperContracts')]
    public function testCircuitFactoryResolvesTheExactContract(string $wrapper, string $contract): void
    {
        $circuit = $this->createMock($contract);
        Circuit::swap(new class($circuit) {
            public function __construct(private IntegratedCircuit $circuit) {}

            public function profile(string $driver): IntegratedCircuit
            {
                return $this->circuit;
            }
        });

        self::assertInstanceOf($wrapper, $wrapper::circuit('valid-driver'));
    }

    #[DataProvider('wrapperClasses')]
    public function testCircuitFactoryRejectsTheWrongContract(string $wrapper): void
    {
        Circuit::swap(new class {
            public function profile(string $driver): IntegratedCircuit
            {
                return new class implements IntegratedCircuit {
                    public function close(): void {}
                };
            }
        });

        $this->expectException(ActuatorException::class);

        $wrapper::circuit('wrong-driver');
    }

    /**
     * @return iterable<string, array{class-string}>
     */
    public static function wrapperClasses(): iterable
    {
        yield 'fan' => [Fan::class];
        yield 'positional servo' => [PositionalServo::class];
        yield 'continuous servo' => [ContinuousServo::class];
        yield 'potentiometer' => [Potentiometer::class];
    }

    /**
     * @return iterable<string, array{class-string, class-string<IntegratedCircuit>}>
     */
    public static function validWrapperContracts(): iterable
    {
        yield 'fan' => [Fan::class, FanCircuit::class];
        yield 'positional servo' => [PositionalServo::class, PositionalServoCircuit::class];
        yield 'continuous servo' => [ContinuousServo::class, ContinuousServoCircuit::class];
        yield 'potentiometer' => [Potentiometer::class, PotentiometerCircuit::class];
    }
}
