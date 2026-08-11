---
type: Convention
title: Component subtree packaging
description: Splittable Waveforms folders use waveforms/* composer names replaced by the umbrella.
tags: [conventions, composer, replace]
generated: { by: cursor-agent/grok-4.5, at: "2026-08-11T06:30:00Z" }
status: draft
sources:
  - id: composer
    resource: composer.json
    title: Umbrella replace
---

# Rule

Each splittable folder under `src/Waveforms/{Component}/` needs `composer.json` + `LICENSE.md`. Umbrella `replace` maps:

- `waveforms/sensors`
- `waveforms/actuation`
- `waveforms/acceleration`
- `waveforms/distance`
- `waveforms/environment`
- `waveforms/input`
- `waveforms/light`
- `waveforms/motion`

at `self.version`. Prefer requiring `scrapyard-io/waveforms` over split `waveforms/*` packages directly.

# Related

* [Package (0.7)](../orientation/package.md)
