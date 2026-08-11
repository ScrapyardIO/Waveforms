---
type: Module
title: Sensors
description: Waveforms owns the Sensor registry, contracts, and sensors.php — moved out of Fabricate for 0.7.
resource: src/Waveforms/Sensors/
tags: [sensors, registry, contracts, 0.7]
generated: { by: cursor-agent/grok-4.5, at: "2026-08-11T06:30:00Z" }
verified: { by: null, at: null }
status: draft
sources:
  - id: contracts
    resource: src/Waveforms/Contracts/Sensors/
    title: Sensor contracts
  - id: alias
    resource: src/Waveforms/Core/MagicAliases/Sensor.php
    title: Sensor MagicAlias
  - id: config
    resource: config/sensors.php
    title: sensors.php
---

# Role

**Sensors** is the sensor registry + contract surface owned by `scrapyard-io/waveforms` in 0.7 (previously Fabricate).

# Surface

| Piece | Location |
|-------|----------|
| Contracts | `Waveforms\Contracts\Sensors\*` (interfaces, enums, exceptions, events) |
| Registry / manager | Sensors component under `Waveforms\Sensors\` |
| MagicAlias | `Waveforms\Core\MagicAliases\Sensor` → alias `Sensor` |
| Config | `config/sensors.php` |

# How apps use it

1. Domain providers call `Sensor::addSensor($key, …)` when the matching `waveforms.{key}.enabled` flag is true.
2. Sketch / app code prefers typed domain wrappers (`Thermometer::circuit(…)`, `Accelerometer::circuit(…)`) over raw registry lookups.
3. Underlying IC instances come from gpio `Circuit::profile($name)` — Sensors does not own Circuits.

# Related

* [Actuation](actuation.md)
* [Domain wrappers](domain-wrappers.md)
* [Fabricate Sensors leftovers trap](../traps/fabricate-sensors-actuation-leftovers.md)
