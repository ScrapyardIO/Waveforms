---
type: Module
title: Motion demo sketches
description: Soft tubes/ux runner demos for Accelerometer and Magnetometer via ::circuit — required profile argument.
resource: src/Waveforms/Motion/Runner/Sketches/Demos/
tags: [core, demos, sketches, tubes, ux, accelerometer, magnetometer, motion]
generated: { by: cursor-agent/grok-4.5, at: "2026-08-11T20:25:00Z" }
verified: { by: null, at: null }
status: draft
sources:
  - id: provider
    resource: src/Waveforms/Motion/MotionSensorServiceProvider.php
    title: Soft sketch registration
  - id: accel-enum
    resource: src/Waveforms/Motion/Runner/Sketches/Demos/Assets/AccelerometerDemoSketch.php
    title: Accelerometer demo slug enum
  - id: mag-enum
    resource: src/Waveforms/Motion/Runner/Sketches/Demos/Assets/MagnetometerDemoSketch.php
    title: Magnetometer demo slug enum
  - id: axis-hud
    resource: src/Waveforms/Motion/Runner/Sketches/Demos/Assets/AxisHud.php
    title: UX AxisHud
---

# Role

Optional Workshop sketches that open any `MeasuresAcceleration` / `MeasuresMagneticFields` circuit through `Accelerometer::circuit($profile)` / `Magnetometer::circuit($profile)` and paint a 3-axis stage: magnitude hero, unit line, and X/Y/Z rows with bipolar (tubes) or absolute (UX) meters.

Hard requires stay framework + gpio-framework. Tubes / UX are **suggest** only; demos register only when those packages are present.[^provider]

Sample throttle matches rangefinder demos: **300ms**.

# Slugs

| Sensor | Enum case | Slug | Notes |
|--------|-----------|------|-------|
| Accel | `OLED` | `accelerometer-oled-demo` | Requires `MonochromePanel` |
| Accel | `CANVAS` | `accelerometer-canvas-demo` | Rejects mono; UX bind-over when installed |
| Accel | `UX_ALIAS` | `accelerometer-ux-canvas-demo` | Explicit UX entry |
| Mag | `OLED` | `magnetometer-oled-demo` | Requires `MonochromePanel` |
| Mag | `CANVAS` | `magnetometer-canvas-demo` | Rejects mono; UX bind-over when installed |
| Mag | `UX_ALIAS` | `magnetometer-ux-canvas-demo` | Explicit UX entry |

Default bar half-scales: accel **±2 g**, mag **±100 uT** (ASCII `uT` for classic 6×8 faces).

# Profile argument

```bash
./runner accelerometer-canvas-demo msa311
./runner magnetometer-oled-demo lis3mdl
```

Typical I2C profiles in app `config/circuits.php`: `msa311` (`0x62`), `lis3dh` (`0x18`), `lis3mdl` (`0x1C`), `tlv493d` (`0x5E`).

# Related

* [Domain wrappers](domain-wrappers.md)
* [Rangefinder demo sketches](rangefinder-demos.md)
