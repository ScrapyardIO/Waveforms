---
type: Module
title: HumidityTemperature demo sketches
description: Soft tubes/ux runner demos for HumidityTemperatureSensor via ::circuit — required profile argument.
resource: src/Waveforms/Environment/Runner/Sketches/Demos/HumidityTemperature/
tags: [core, demos, sketches, tubes, ux, climate, humidity, temperature, environment]
generated: { by: cursor-agent/grok-4.5, at: "2026-08-11T20:35:00Z" }
verified: { by: null, at: null }
status: draft
sources:
  - id: provider
    resource: src/Waveforms/Environment/EnvironmentSensorServiceProvider.php
    title: Soft sketch registration
  - id: enum
    resource: src/Waveforms/Environment/Runner/Sketches/Demos/Assets/HumidityTemperatureDemoSketch.php
    title: Demo slug enum
  - id: hud
    resource: src/Waveforms/Environment/Runner/Sketches/Demos/Assets/ClimateHud.php
    title: UX ClimateHud
---

# Role

Optional Workshop sketches that open any temp+humidity circuit through `HumidityTemperatureSensor::circuit($profile)` and paint a dual climate stage: temperature (°C) and relative humidity (%RH) with progress bars.

Hard requires stay framework + gpio-framework. Tubes / UX are **suggest** only.[^provider]

Sample throttle: **300ms** (matches rangefinder / motion demos).

# Slugs

| Enum case | Slug | Notes |
|-----------|------|-------|
| `OLED` | `humidity-temperature-oled-demo` | Requires `MonochromePanel` |
| `CANVAS` | `humidity-temperature-canvas-demo` | Rejects mono; UX bind-over when installed |
| `UX_ALIAS` | `humidity-temperature-ux-canvas-demo` | Explicit UX entry |

Temp bar defaults span **0–40 °C**; humidity bar **0–100 %RH**. Unit label uses ASCII `C` / `%RH` for classic 6×8 faces.

# Profile argument

```bash
./runner humidity-temperature-canvas-demo aht20
```

Typical I2C profile: `aht20` (`0x38`). Also works with `aht10` / `aht30` profiles when defined.

# Related

* [Domain wrappers](domain-wrappers.md)
* [Rangefinder demo sketches](rangefinder-demos.md)
* [Motion demo sketches](motion-demos.md)
