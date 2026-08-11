# Directory Update Log

## 2026-08-11

* **Update (draft)**: Demo meter scale comes from chip `#[MinDistance]`/`#[MaxDistance]` via `Rangefinder::distanceRange()` → sketch `$rangeMinMm`/`$rangeMaxMm` (tubes HUD + UX `RangeHud`).
* **Update (draft)**: Canvas HUD is a visual stage — centered mm, “place hand / pull away” prompts, NEAR↔FAR bar scaled to chip min/max.
* **Correction (draft)**: Sketch-only `RangefinderDemoSketch` enum lives under `Runner/Sketches/Demos/Assets/` — not `Distance/Enums/` (domain surface stays wrappers/contracts only).
* **Update (draft)**: Chip-agnostic Rangefinder runner demos under `Distance/Runner/Sketches/Demos/` — required `profile` argument; OLED / canvas / UX bind-over; soft tubes/ux suggest; `DistanceSensorServiceProvider` hooked into Waveforms aggregate. New concept [Rangefinder demo sketches](core/rangefinder-demos.md).
* **Creation**: Initial `.okf` for waveforms 0.7 promotion — Sensors + Actuation ownership (ex-Fabricate), domain wrappers, `Waveforms\` namespace, gpio `Circuit::profile`, MagicAliases Sensor/Actuator, component replace map including `waveforms/sensors` + `waveforms/actuation`, Fabricate leftover traps. Root `AGENTS.md` + `.gitattributes` export-ignore for `.okf` / `AGENTS.md`.
* **Fix**: Aligned `LightningSensorServiceProvider` registry/config key to `lightning-sensor`; implemented `LightningSensor::circuit()` via `Circuit::profile` + `LightningDetector` contract. Corrected AGENTS/OKF placement note (`Waveforms\` → `src/`).
* **Update (draft)**: Angel rewrite — `MeasuresDistance` now **extends** `IntegratedCircuit` (mirrors tubes `PanelDevice extends IntegratedCircuit`). Wrapper stays `Rangefinder`; chip qualifies via capability contract.
