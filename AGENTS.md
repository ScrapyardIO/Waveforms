# Agent guidelines — scrapyard-io/waveforms

## Knowledge Bundle (OKF)

This package ships an Open Knowledge Format bundle at [`.okf/`](.okf/) (excluded from Composer dist via `.gitattributes` `export-ignore`).

Before changing waveforms code or advising on Sensors / Actuation / domain wrappers **for this package**:

1. Read [`.okf/index.md`](.okf/index.md) first (progressive disclosure).
2. Open only the linked concepts needed for the task.
3. Prefer `status: stable` concepts; treat `deprecated` as historical only. New/changed concepts stay `status: draft` until a human verifies them.
4. When you learn something durable about **this package**, update the affected `.okf` concept(s) and append `.okf/log.md`.
5. Keep the `.okf` bundle at the **package root** only — do not nest extra `.okf` folders under `src/`.
6. Framework, gpio-framework, tubes, lux, ux, microscrap bindings, and dept-of-scrapyard-robotics IC packages keep their own docs / `.okf` bundles.

## Package rules (quick) — 0.7.x

- Composer: `scrapyard-io/waveforms` **0.7.0**. PHP `^8.4|^8.5|^8.6`. Namespace `Waveforms\` → `src/`.
- Requires leaf components (not kitchen-sink frameworks): `fabricate/chassis`, `fabricate/contracts`, `fabricate/magic-aliases`, `fabricate/nuts-and-bolts`, `fabricate/sketches`, `gpio/contracts`. Host apps still pull `scrapyard-io/framework` / `scrapyard-io/gpio-framework` for `Fabricate\Core` / gpio `Circuit` MagicAlias.
- Owns **Sensors** + **Actuation** (moved out of Fabricate) plus domain wrappers Acceleration / Distance / Environment / Input / Light / Motion.
- Contracts: `Waveforms\Contracts\Sensors\*`, `Waveforms\Contracts\Actuation\*`.
- Discovery: `extra.scrapyard-io.providers` → aggregate Waveforms service provider. MagicAliases: `Sensor`, `Actuator` via `Waveforms\Core\MagicAliases\{Sensor,Actuator}`.
- Circuit resolution: use gpio `Circuit::profile($name)` (not Fabricate `Circuit::driver`).
- Config: `waveforms.php` (feature enable flags), `sensors.php`, `actuators.php`.
- Composer `replace` (live): `waveforms/actuation`, `contracts`, `distance`, `environment`, `fans`, `leds`, `motion`, `physical-devices`, `potentiometers`, `servos`. Legacy BC: `waveforms/sensors`, `acceleration`, `input`, `light`.
- Soft Distance demos (suggest tubes/ux): `rangefinder-oled-demo`, `rangefinder-canvas-demo` (+ UX bind-over / `rangefinder-ux-canvas-demo`). **Required** CLI arg: `profile` (`./runner rangefinder-canvas-demo vl53l1x`). Canvas = `tubes.defaults.canvas` (window or panel). OLED requires `MonochromePanel`; canvas demos reject mono only. Sketch-only files (slug enum, HUD) live under `Distance/Runner/Sketches/Demos/Assets/` — never `Distance/Enums/` or other domain roots. See `.okf/core/rangefinder-demos.md`.
- Do not put chip drivers or GPIO transports in this package — those belong in `dept-of-scrapyard-robotics/*` and `scrapyard-io/gpio-framework`.
