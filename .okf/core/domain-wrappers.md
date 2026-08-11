---
type: Module
title: Domain wrappers
description: Sketch-friendly sensor + actuator wrappers over capability contracts + Circuit::profile.
resource: src/Waveforms/
tags: [wrappers, domains, sensors, actuators, 0.7]
generated: { by: cursor-agent/grok-4.5, at: "2026-08-11T21:00:00Z" }
verified: { by: null, at: null }
status: draft
---

# Role

Domain wrappers give application / sketch code **typed verbs** instead of raw circuit APIs.

**Sensors**

1. Chip implements a `Waveforms\Contracts\{Domain}\Measures*` capability (extends `DetectionIC` → `IntegratedCircuit`).
2. Wrapper extends `AbstractSensor`, holds the capability, exposes sketch helpers.
3. `Wrapper::circuit($profile)` → `Circuit::profile($profile)` + `instanceof` assert.

**Actuators**

1. Chip implements `Waveforms\Contracts\Actuation\Interfaces\*` (extends `IntegratedCircuit`).
2. Wrapper extends `AbstractActuator`, holds the capability, implements `Contracts\Actuation\Actuator`.
3. Same `::circuit($profile)` resolve pattern.

# Sensor capability verbs

| Contract | Verb | Units / notes |
|----------|------|----------------|
| `MeasuresDistance` | `distance($unit = MM)` | `Contracts\Distance\DistanceUnit`; chip converts from mm |
| `MeasuresTemperature` | `temperature($unit = CELSIUS)` | `Sensors\Enums\TemperatureUnit` |
| `MeasuresRelativeHumidity` | `humidity($unit = PERCENT)` | `Sensors\Enums\HumidityUnit` |
| `MeasuresBarometricPressure` | `pressure($unit = HECTOPASCAL)` | `Sensors\Enums\PressureUnit` |
| `MeasuresAcceleration` | `x()` / `y()` / `z()` | g |
| `MeasuresMagneticFields` | `x()` / `y()` / `z()` | µT |

# Domains on disk (0.7 reconstituting)

| Domain | Namespace | Wrappers |
|--------|-----------|----------|
| Distance | `Waveforms\Distance` | `Rangefinder`, `ProximityData` |
| Environment | `Waveforms\Environment` | `Thermometer`, `Hygrometer`, `Barometer`, `HumidityTemperatureSensor`, `PressureTemperatureSensor` |
| Motion | `Waveforms\Motion` | `Accelerometer`, `Magnetometer` (**sensors only**) |
| Fans | `Waveforms\Fans` | `Fan` |
| Servos | `Waveforms\Servos` | `PositionalServo`, `ContinuousServo` |
| Potentiometers | `Waveforms\Potentiometers` | `Potentiometer` |
| LEDs | `Waveforms\LEDs` | `LED`, `NeoPixel` |

Combo climate wrappers require **both** capabilities on the same circuit (AHT → temp+humidity; BMP → temp+pressure). NeoSlider chips implement **both** `Potentiometer` + `LEDStrip` and qualify for `Potentiometer::circuit` / `NeoPixel::circuit`.

`DetectsLightingStrikes` is a marker only — AS3935 wiring later.

Legacy `_src/Acceleration` Accelerometer moved to **Motion**. Umbrella still `replace`s `waveforms/acceleration` / `waveforms/light` / `waveforms/input` for BC.

# IC packages implementing capabilities

| Package | Capabilities |
|---------|--------------|
| `dept-of-scrapyard-robotics/adxl34x` | Acceleration (ADXL343/345) |
| `dept-of-scrapyard-robotics/lis3dx` | Acceleration (LIS3DH; LIS3DSH stub) |
| `dept-of-scrapyard-robotics/msa311` | Acceleration |
| `dept-of-scrapyard-robotics/lis3mdl` | Magnetic fields (µT) |
| `dept-of-scrapyard-robotics/tlv493d` | Magnetic fields (µT) |
| `dept-of-scrapyard-robotics/ahtx0` | Temperature + Relative humidity |
| `dept-of-scrapyard-robotics/bmp` | Temperature + Barometric pressure |
| `dept-of-scrapyard-robotics/generic-fans` | Fan |
| `dept-of-scrapyard-robotics/generic-servos` | PositionalServo / ContinuousServo |
| `dept-of-scrapyard-robotics/seesaw-neo-slider` | Potentiometer + LEDStrip |
| `dept-of-scrapyard-robotics/ws281x` | LEDStrip / LEDRing / LEDJewel / LEDGrid |

# Related

* [Sensors](sensors.md)
* [Actuation](actuation.md)
* [Component subtree packaging](../conventions/component-subtree-packaging.md)
* [Rangefinder demo sketches](rangefinder-demos.md)
