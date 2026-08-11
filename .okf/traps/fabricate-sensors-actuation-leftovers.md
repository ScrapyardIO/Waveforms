---
type: Trap
title: Fabricate Sensors/Actuation leftovers
description: Sensors and Actuation moved into Waveforms — Fabricate FQCNs are stale for 0.7.
tags: [traps, fabricate, sensors, actuation]
generated: { by: cursor-agent/grok-4.5, at: "2026-08-11T06:30:00Z" }
status: draft
---

# Trap

Do **not** import:

- `Fabricate\Contracts\Sensors\*`
- `Fabricate\Contracts\Actuation\*`
- `Fabricate\Sensors\*` / `Fabricate\Actuation\*`
- `Fabricate\NutsAndBolts\MagicAliases\Sensor` / `Actuator` (or other Fabricate-default Sensor/Actuator aliases)

Use:

- `Waveforms\Contracts\Sensors\*`
- `Waveforms\Contracts\Actuation\*`
- `Waveforms\Sensors\*` / `Waveforms\Actuation\*`
- `Waveforms\Core\MagicAliases\Sensor` / `Actuator` (aliases `Sensor`, `Actuator`)

0.6 docs and code under `ScrapyardIO\Waveforms\` + Fabricate contracts are maintenance-only.

# Related

* [Sensors](../core/sensors.md)
* [Actuation](../core/actuation.md)
