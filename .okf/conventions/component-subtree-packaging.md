---
type: Convention
title: Component subtree packaging
description: Splittable Waveforms folders use waveforms/* composer names replaced by the umbrella; Core is not split.
tags: [conventions, composer, replace]
generated: { by: cursor-agent/grok-4.5, at: "2026-08-11T20:00:00Z" }
status: draft
sources:
  - id: composer
    resource: composer.json
    title: Umbrella replace
---

# Rule

Each splittable folder under `src/Waveforms/{Component}/` **except Core** needs `composer.json` + `LICENSE.md` (+ `.gitattributes` export-ignore for packaging sidecars). Umbrella `scrapyard-io/waveforms` **replaces** those names at `self.version`.

# Current split packages

| Folder | Package |
|--------|---------|
| `Contracts/` | `waveforms/contracts` |
| `PhysicalDevices/` | `waveforms/physical-devices` |
| `Distance/` | `waveforms/distance` |
| `Environment/` | `waveforms/environment` |
| `Motion/` | `waveforms/motion` |
| `Actuation/` | `waveforms/actuation` |
| `Fans/` | `waveforms/fans` |
| `Servos/` | `waveforms/servos` |
| `Potentiometers/` | `waveforms/potentiometers` |
| `LEDs/` | `waveforms/leds` |

**Not split:** `Core/` (providers / aggregate) — no `waveforms/core`.

Legacy replace keys kept for BC: `waveforms/sensors`, `waveforms/acceleration`, `waveforms/input`, `waveforms/light`.

Prefer requiring **`scrapyard-io/waveforms`**.

# Related

* [Domain wrappers](../core/domain-wrappers.md)
* [Package (0.7)](../orientation/package.md)
