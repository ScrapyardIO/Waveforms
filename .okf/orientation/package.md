---
type: Module
title: Package (0.7)
description: scrapyard-io/waveforms umbrella identity for Sensors, Actuation, and domain wrappers 0.7.
resource: composer.json
tags: [orientation, package, 0.7]
generated: { by: cursor-agent/grok-4.5, at: "2026-08-11T06:30:00Z" }
verified: { by: null, at: null }
status: draft
sources:
  - id: composer
    resource: composer.json
    title: Umbrella composer.json
---

# Identity

| Field | Value |
|-------|-------|
| Composer | `scrapyard-io/waveforms` **0.7.0** |
| PHP | `^8.4\|^8.5\|^8.6` |
| Namespace | `Waveforms\` → `src/Waveforms/` |
| Requires | `scrapyard-io/framework` `^0.7`, `scrapyard-io/gpio-framework` `^0.7` |
| Provider | Aggregate Waveforms service provider (package discovery) — includes `DistanceSensorServiceProvider` for soft demos |
| Aliases | `Sensor`, `Actuator` (`Waveforms\Core\MagicAliases\{Sensor,Actuator}`) |
| Suggest | `scrapyard-io/tubes`, `scrapyard-io/ux` `^0.7` (Rangefinder demos) |

# Owns

- **Sensors** + **Actuation** (moved from Fabricate)
- Domain wrappers: Acceleration, Distance, Environment, Input, Light, Motion
- Contracts under `Waveforms\Contracts\Sensors\*` and `Waveforms\Contracts\Actuation\*`

# Does not own

- Circuit catalog / profiles → [gpio-framework Circuits](https://scrapyard-io.projectsaturnstudios.com/ecosystem/scrapyard-io/gpio-framework/0.7.x/overview)
- Chip drivers → `dept-of-scrapyard-robotics/*`
- GPIO protocol transports → gpio-framework + microscrap

# Replace map

`waveforms/sensors`, `waveforms/actuation`, `waveforms/acceleration`, `waveforms/distance`, `waveforms/environment`, `waveforms/input`, `waveforms/light`, `waveforms/motion` → `self.version`.

# Config

| File | Role |
|------|------|
| `waveforms.php` | Feature enable flags for domain families |
| `sensors.php` | Sensor registry / catalog config |
| `actuators.php` | Actuator registry / catalog config |

# Related

* [Sensors](../core/sensors.md)
* [Actuation](../core/actuation.md)
* [Domain wrappers](../core/domain-wrappers.md)
* [Rangefinder demo sketches](../core/rangefinder-demos.md)
* [Ecosystem docs](ecosystem-docs.md)
