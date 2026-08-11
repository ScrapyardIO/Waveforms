---
type: Module
title: Actuation
description: Waveforms owns the Actuator registry, contracts, and actuators.php — moved out of Fabricate for 0.7.
resource: src/Waveforms/Actuation/
tags: [actuation, actuators, registry, contracts, 0.7]
generated: { by: cursor-agent/grok-4.5, at: "2026-08-11T06:30:00Z" }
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
---

# Role

**Actuation** is the actuator registry + contract surface owned by `scrapyard-io/waveforms` in 0.7 (previously Fabricate). Covers lights, motion, and human-input actuators.

# Surface

| Piece | Location |
|-------|----------|
| Contracts | `Waveforms\Contracts\Actuation\*` (interfaces, human-input types, exceptions) |
| Registry / manager | Actuation component under `Waveforms\Actuation\` |
| MagicAlias | `Waveforms\Core\MagicAliases\Actuator` → alias `Actuator` |
| Config | `config/actuators.php` |

# How apps use it

1. Domain providers call `Actuator::addActuator($key, …)` when the matching `waveforms.{key}.enabled` flag is true.
2. Prefer domain wrappers (`LED::circuit(…)`, `NeoPixel::circuit(…)`, `Button::circuit(…)`) for sketch code.
3. Resolve hardware via gpio `Circuit::profile($name)`.

# Related

* [Sensors](sensors.md)
* [Domain wrappers](domain-wrappers.md)
* [Fabricate Actuation leftovers trap](../traps/fabricate-sensors-actuation-leftovers.md)
