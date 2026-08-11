---
okf_version: "0.2"
---

# scrapyard-io/waveforms Knowledge Bundle

Package knowledge for `scrapyard-io/waveforms` (Waveforms, v0.7.x).
Read this index first; open only the concepts needed for the task.

**Trust rule:** Prefer `status: stable`. Treat `deprecated` as historical only. New agent-written concepts stay `status: draft` until a human verifies them.
**Placement:** Package-root `.okf/` only — never under `src/*`.
**Links:** Concept cross-links use paths relative to each file.
**Scope:** Sensors + Actuation registries/contracts, domain wrappers, and MagicAliases. Circuit catalog/profiles live in `scrapyard-io/gpio-framework`. Chip drivers live in `dept-of-scrapyard-robotics/*`.
**Dist note:** `.okf/` and root `AGENTS.md` are `export-ignore` in `.gitattributes`.

# Orientation

* [Package (0.7)](orientation/package.md) - Composer identity, namespaces, discovery.
* [Ecosystem docs](orientation/ecosystem-docs.md) - Published 0.7.x site entrypoint.

# Core

* [Sensors](core/sensors.md) - Sensor registry, contracts, config.
* [Actuation](core/actuation.md) - Actuator registry, contracts, config.
* [Domain wrappers](core/domain-wrappers.md) - Sensors (Distance / Environment / Motion) + actuators (Fans / Servos / Potentiometers / LEDs).
* [Rangefinder demo sketches](core/rangefinder-demos.md) - Soft tubes/ux demos; required profile arg; UX bind-over.
* [Motion demo sketches](core/motion-demos.md) - Accelerometer / Magnetometer OLED + canvas + UX; required profile arg.
* [HumidityTemperature demo sketches](core/humidity-temperature-demos.md) - Climate OLED + canvas + UX; required profile arg.

# Conventions

* [Component subtree packaging](conventions/component-subtree-packaging.md) - waveforms/* replace map.

# Traps

* [Fabricate Sensors/Actuation leftovers](traps/fabricate-sensors-actuation-leftovers.md) - Do not import Fabricate Sensors/Actuation FQCNs.
* [Fabricate Circuits leftovers](traps/fabricate-circuits-leftovers.md) - Resolve circuits via gpio `Circuit::profile`.

# Log

* [Directory update log](log.md)
