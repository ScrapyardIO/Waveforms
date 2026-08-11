---
type: Module
title: Domain wrappers
description: Sketch-friendly Acceleration, Distance, Environment, Input, Light, and Motion wrappers over Circuits + Sensors/Actuation contracts.
resource: src/Waveforms/
tags: [wrappers, domains, sensors, actuators, 0.7]
generated: { by: cursor-agent/grok-4.5, at: "2026-08-11T06:30:00Z" }
verified: { by: null, at: null }
status: draft
---

# Role

Domain wrappers give application / sketch code **typed verbs** (`on()`, `distance()`, `poll()`) instead of raw circuit APIs.

# Domains

| Domain | Namespace | Wrappers |
|--------|-----------|----------|
| Acceleration | `Waveforms\Acceleration` | `Accelerometer` |
| Distance | `Waveforms\Distance` | `Rangefinder` (`distance`, `minDistance`/`maxDistance`/`distanceRange` from `#[MinDistance]`/`#[MaxDistance]` chip props), `ProximityData` |
| Environment | `Waveforms\Environment` | `Thermometer`, `Barometer`, `Hygrometer`, `LightningSensor` |
| Input | `Waveforms\Input` | `Button`, `ButtonPad`, `Potentiometer`, `Touch`, `Pointer`, `GameController` |
| Light | `Waveforms\Light` | `LED`, `NeoPixel` |
| Motion | `Waveforms\Motion` | `Fan`, `PositionalServo`, `ContinuousServo` |

# Shared construction pattern

1. Resolve a live circuit with `Circuit::profile($name)` (gpio MagicAlias).
2. Assert it implements the matching `Waveforms\Contracts\Sensors\*` or `Waveforms\Contracts\Actuation\*` contract.
3. Return `new static($circuit)`, or throw `SensorException` / `ActuatorException`.

Static helpers such as `NeoPixel::circuit('w281x-strip')` encapsulate that pattern. Direct construction remains valid when tests already hold a contract instance.

# Feature flags

`config/waveforms.php` keys default to `enabled => false`. Flags gate **registry** registration (`Sensor::addSensor` / `Actuator::addActuator`) only — wrappers stay constructible via `::circuit()` regardless.

# Related

* [Sensors](sensors.md)
* [Actuation](actuation.md)
* [Rangefinder demo sketches](rangefinder-demos.md)
* [Package (0.7)](../orientation/package.md)
