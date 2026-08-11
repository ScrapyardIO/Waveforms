---
type: Trap
title: Fabricate Circuits leftovers
description: Circuits live in gpio-framework — Waveforms resolves hardware via Circuit::profile, not Fabricate Circuit::driver.
tags: [traps, fabricate, circuits, gpio]
generated: { by: cursor-agent/grok-4.5, at: "2026-08-11T06:30:00Z" }
status: draft
---

# Trap

Do **not** import or call:

- `Fabricate\Contracts\Circuits\*`
- `Fabricate\Circuits\*`
- Fabricate / Nab `Circuit::driver($name)` as the Waveforms construction path

Use gpio-framework:

- `GeneralPurposeIO\Contracts\Circuits\*`
- `GeneralPurposeIO\Core\MagicAliases\Circuit` (alias `Circuit`)
- **`Circuit::profile($name)`** for named live instances from `config/circuits.php`

Waveforms wrappers wrap those live circuit instances; they do not own the Circuit catalog.

See also the gpio-framework trap **Fabricate Circuits leftovers** (sibling package `.okf/traps/fabricate-circuits-leftovers.md`) and ecosystem [gpio-framework 0.7 Circuits docs](https://scrapyard-io.projectsaturnstudios.com/ecosystem/scrapyard-io/gpio-framework/0.7.x/overview).

# Related

* [Domain wrappers](../core/domain-wrappers.md)
* [Package (0.7)](../orientation/package.md)
