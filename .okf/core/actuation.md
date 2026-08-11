---
type: Module
title: Actuation
description: Waveforms owns the Actuator registry, contracts, and actuators.php — moved out of Fabricate for 0.7.
resource: src/Waveforms/Actuation/
tags: [actuation, actuators, registry, contracts, 0.7]
generated: { by: cursor-agent/grok-4.5, at: "2026-08-11T21:00:00Z" }
verified: { by: null, at: null }
status: draft
sources:
  - id: contracts
    resource: src/Waveforms/Contracts/Actuation/
    title: Actuation contracts
  - id: alias
    resource: src/Waveforms/Core/MagicAliases/Actuator.php
    title: Actuator MagicAlias
  - id: config
    resource: config/actuators.php
    title: actuators.php
  - id: provider
    resource: src/Waveforms/Actuation/ActuationServiceProvider.php
    title: ActuationServiceProvider
---

# Role

**Actuation** is the actuator registry + contract surface owned by `scrapyard-io/waveforms` in 0.7 (previously Fabricate). Cohort 0.7 covers fans, servos, potentiometers, and LEDs/NeoPixels. Human-input actuators (buttons, pads, …) remain deferred.

# Surface

| Piece | Location |
|-------|----------|
| Contracts | `Waveforms\Contracts\Actuation\*` (+ `Interfaces\*`) |
| Registry / manager | `Waveforms\Actuation\{ActuatorRegistry,ActuationServiceProvider}` |
| MagicAlias | `Waveforms\Core\MagicAliases\Actuator` → alias `Actuator` |
| Config | `config/actuators.php` + enabled flags in `config/waveforms.php` |

# Domain wrappers (this cohort)

| Wrapper | Namespace | Capability |
|---------|-----------|------------|
| `Fan` | `Waveforms\Fans` | `Interfaces\Fan` |
| `PositionalServo` / `ContinuousServo` | `Waveforms\Servos` | `PositionalServo` / `ContinuousServo` |
| `Potentiometer` | `Waveforms\Potentiometers` | `Potentiometer` |
| `LED` / `NeoPixel` | `Waveforms\LEDs` | `LED` / `LEDShape` |

Live `Waveforms\Motion` is **sensors only** (Accelerometer / Magnetometer) — actuator motion lives under Fans/Servos.

# How apps use it

1. Domain providers call `Actuator::addActuator($key, …)` when the matching `waveforms.{key}.enabled` flag is true.
2. Prefer domain wrappers (`Fan::circuit(…)`, `NeoPixel::circuit(…)`, …) for sketch code.
3. Resolve hardware via gpio `Circuit::profile($name)`.

# Related

* [Sensors](sensors.md)
* [Domain wrappers](domain-wrappers.md)
* [Fabricate Actuation leftovers trap](../traps/fabricate-sensors-actuation-leftovers.md)
