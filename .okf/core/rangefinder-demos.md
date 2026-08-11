---
type: Module
title: Rangefinder demo sketches
description: Soft tubes/ux runner demos for any MeasuresDistance circuit via Rangefinder::circuit — required profile argument.
resource: src/Waveforms/Distance/Runner/Sketches/Demos/
tags: [core, demos, sketches, tubes, ux, rangefinder, distance]
generated: { by: cursor-agent/grok-4.5, at: "2026-08-11T17:45:00Z" }
verified: { by: null, at: null }
status: draft
sources:
  - id: provider
    resource: src/Waveforms/Distance/DistanceSensorServiceProvider.php
    title: Soft sketch registration
  - id: enum
    resource: src/Waveforms/Distance/Runner/Sketches/Demos/Assets/RangefinderDemoSketch.php
    title: Demo slug enum
  - id: resolve
    resource: src/Waveforms/Distance/Runner/Sketches/Demos/Concerns/ResolvesRangefinderCircuit.php
    title: Required profile argument
  - id: canvas-open
    resource: src/Waveforms/Distance/Runner/Sketches/Demos/Concerns/OpensDefaultTubesCanvas.php
    title: Default tubes canvas open
  - id: oled
    resource: src/Waveforms/Distance/Runner/Sketches/Demos/OLEDTestSketch.php
    title: OLED monochrome demo
  - id: canvas
    resource: src/Waveforms/Distance/Runner/Sketches/Demos/CanvasTestSketch.php
    title: Tubes canvas demo
  - id: ux
    resource: src/Waveforms/Distance/Runner/Sketches/Demos/UXCanvasTestSketch.php
    title: UX Scene canvas demo
---

# Role

Optional Workshop sketches that open **any** `MeasuresDistance` circuit through `Waveforms\Distance\Rangefinder::circuit($profile)` and paint a full-canvas proximity stage: huge mm readout, hand over/away cues, and a NEAR↔FAR progress bar.

After boot, `syncRangefinderScale()` copies chip `#[MinDistance]` / `#[MaxDistance]` props via `Rangefinder::distanceRange()` into sketch `$rangeMinMm` / `$rangeMaxMm`. Bar fill is `(mm − min) / (max − min)` — so VL6180 (~5–100 mm) and VL53L1X (~40–4000 mm) both meter correctly without hardcoded span.[^resolve]

Hard requires stay framework + gpio-framework. Tubes / UX are **suggest** only; demos register only when those packages are present.[^provider]

Chip-specific demos (e.g. VL53L1X in `dept-of-scrapyard-robotics/vl53lxx`) may offer auto profile resolution. These demos always require an explicit profile argument.

# Slugs

| Enum case | Slug | Class | Notes |
|-----------|------|-------|-------|
| `OLED` | `rangefinder-oled-demo` | `OLEDTestSketch` | Requires `MonochromePanel` |
| `CANVAS` | `rangefinder-canvas-demo` | `CanvasTestSketch` | Rejects mono; baseline when UX absent |
| `UX_ALIAS` | `rangefinder-ux-canvas-demo` | `UXCanvasTestSketch` | Only when UX installed |

When `scrapyard-io/ux` is installed, provider `SketchRegistry::replace(UXCanvasTestSketch::class)` binds over the **same** `rangefinder-canvas-demo` slug. Alias keeps an explicit UX entry point.[^enum][^provider]

Namespace: `Waveforms\Distance\Runner\Sketches\Demos\` (folder `Runner` singular).

# Profile argument

```bash
./runner rangefinder-canvas-demo <profile-name>
```

`profile` is a **required** CLI argument (not `--profile`). Boot calls `Rangefinder::circuit($profile)`. Missing / unknown / non-`MeasuresDistance` profiles quit with the SensorException / Circuit error message.[^resolve]

# Canvas rules

Open `tubes.defaults.canvas` as any `windows.*` or `panels.*` slug (same as `canvas-window-demo`).[^canvas-open]

| Sketch | Gate |
|--------|------|
| OLED | **Require** `MonochromePanel` |
| Canvas / UX canvas | **Reject** `MonochromePanel` only |

# Run

```bash
./runner rangefinder-oled-demo vl53l1x
./runner rangefinder-canvas-demo vl53l1x
./runner rangefinder-ux-canvas-demo vl53l1x   # when ux installed
```

# Related

* [Domain wrappers](domain-wrappers.md)
* [Package (0.7)](../orientation/package.md)

[^provider]: Soft sketch registration
[^enum]: Demo slug enum
[^resolve]: Required profile argument
[^canvas-open]: Default tubes canvas open
[^oled]: OLED monochrome demo
[^canvas]: Tubes canvas demo
[^ux]: UX Scene canvas demo
