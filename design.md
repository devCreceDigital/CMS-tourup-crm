# Design — Tourup (red comercial de agencias de turismo del Perú)

A locked design system for this app. Every public-page redesign reads this file
before emitting code. Do not regenerate per page — extend or amend this file
when the system needs to grow. Supersedes the visual sections of
`tema-visual-base/DESIGN.md` and `dashboard-design/DESIGN.md` for the public
theme pages.

## Genre
modern-minimal (B2B marketplace / network for tourism agencies). The software
layer is the monetization step; the marketplace is the top of funnel.

## Macrostructure family
One base macrostructure per page type. Pages within a family share the shape;
they vary only in component archetypes.

- Marketing pages (home): **Stat-Led** base — hero + live-metrics strip as the
  spine — with the marketplace section as an asymmetric Bento variation.
  Varying archetypes: H2 Split hero, S1/S4 section heads, F1 bento features.
- App pages: Workbench (management) — variation knobs only.
- Content pages: Long Document — typography only.

## Theme
Custom OKLCH system, one anchor hue (petroleum) per theme variant, one shared
warm accent (muted orange / gold). The accent is a ≤ 5 % surface accent only —
primary CTA and micro-details, never a hero background.

### Shared (all 4 themes)
- `--tp-accent`      oklch(0.72 0.16 55)   /* muted orange / gold */
- `--tp-accent-ink`  oklch(0.16 0.05 45)   /* text on accent */
- `--tp-accent-soft` oklch(0.95 0.03 55)   /* tinted fills, ≤ 5 % */
- `--tp-focus`       oklch(0.68 0.17 55)
- `--tp-ease-out`    cubic-bezier(0.16, 1, 0.3, 1)
- `--tp-dur-short`   200ms; `--tp-dur` 320ms

### eth-ocean (default)
- `--tp-paper`  oklch(0.97 0.008 235)  `--tp-paper-2` oklch(0.93 0.012 235)
- `--tp-ink`    oklch(0.20 0.02 245)   `--tp-ink-2`   oklch(0.44 0.025 238)
- `--tp-rule`   oklch(0.88 0.012 238)
- `--tp-anchor` oklch(0.30 0.05 238)   `--tp-anchor-2` oklch(0.40 0.06 240)

### ethos_earth
- `--tp-paper`  oklch(0.965 0.01 90)   `--tp-paper-2` oklch(0.92 0.014 90)
- `--tp-ink`    oklch(0.21 0.02 150)   `--tp-ink-2`   oklch(0.45 0.02 130)
- `--tp-rule`   oklch(0.88 0.012 90)
- `--tp-anchor` oklch(0.33 0.05 160)   `--tp-anchor-2` oklch(0.42 0.055 160)

### ethos_peak
- `--tp-paper`  oklch(0.97 0.006 95)   `--tp-paper-2` oklch(0.93 0.008 95)
- `--tp-ink`    oklch(0.20 0.015 250)  `--tp-ink-2`   oklch(0.44 0.02 250)
- `--tp-rule`   oklch(0.88 0.01 95)
- `--tp-anchor` oklch(0.31 0.03 250)   `--tp-anchor-2` oklch(0.41 0.035 252)

### ethos_sunset
- `--tp-paper`  oklch(0.965 0.012 75)  `--tp-paper-2` oklch(0.92 0.015 75)
- `--tp-ink`    oklch(0.22 0.02 40)    `--tp-ink-2`   oklch(0.45 0.02 50)
- `--tp-rule`   oklch(0.88 0.012 75)
- `--tp-anchor` oklch(0.36 0.055 45)   `--tp-anchor-2` oklch(0.44 0.06 48)

## Typography
- Display: **Instrument Serif**, weight 400 (roman; italic banned in headers).
- Body:    **Manrope**, weight 400 / 600 / 700.
- Mono:    **JetBrains Mono**, weight 400 — metrics and numerals only.
- Display tracking: -0.015em; type scale anchor: `--tp-text-display` = clamp(3.2rem, 6vw, 6.4rem).
- Emphasis carried by weight or accent underline, never italic in headings.

## Spacing
4-point named scale in `tokens.css` (values live in each theme's `:root`):
`--tp-space-1: .25rem` · `-2: .5rem` · `-3: .75rem` · `-4: 1rem` · `-6: 1.5rem`
`-8: 2rem` · `-12: 3rem` · `-16: 4rem` · `-24: 6rem` · `-32: 8rem`.
Pages use named tokens only, never raw values.

## Motion
- Easings: `--tp-ease-out` (exponential ease-out). No bounce / overshoot on UI.
- Reveal pattern: fade-only, single orchestrated entrance on hero; sections
  after the fold are static.
- Reduced-motion fallback: `@media (prefers-reduced-motion: reduce)` →
  opacity-only, ≤ 150 ms, no transforms.
- Metrics count-up runs once on load; off under reduced motion.

## Microinteractions stance
- Silent success; toasts only for failures.
- Hover delay 800 ms · focus delay 0 ms; focus rings appear instantly.
- One signal per element (colour shift OR underline thicken, never all four).

## CTA voice
- Primary CTA: `--tp-accent` fill, `--tp-accent-ink` text, radius `--tp-space-2`
  (not pill), label pattern *«Publicar mi Agencia Gratis»*.
- Secondary CTA: hairline `--tp-rule` + `--tp-ink` text, same radius, label
  pattern *«Explorar la Red»*.

## Per-page allowances
- Marketing pages MAY use enrichment (Tier-A CSS art, Tier-B SVG). Hero is
  typography-first; Peru imagery used with restraint and purpose.
- App pages MUST NOT use enrichment.
- Content pages: typography only.

## What pages MUST share
- The Tourup wordmark / logotype.
- The accent colour and its placement (≤ 5 % per viewport; primary CTA + micro).
- Instrument Serif + Manrope + JetBrains Mono.
- The CTA voice (shape, radius `--tp-space-2`, padding rhythm).
- Section rhythm: stat-led head, asymmetric two-track composition.
- Navigation: N9 edge-aligned (logo left, links right-aligned, CTA far right).

## What pages MAY differ on
- Macrostructure within the page-type family.
- Hero archetype (within the family's allowance).
- Anchor-hue lightness / paper warmth (the 4 theme variants).

## Design tokens — tokens.css (per theme `:root`, prefixed `--tp-`)
```css
:root {
  --tp-paper: oklch(0.97 0.008 235);  --tp-paper-2: oklch(0.93 0.012 235);
  --tp-ink: oklch(0.20 0.02 245);     --tp-ink-2: oklch(0.44 0.025 238);
  --tp-rule: oklch(0.88 0.012 238);
  --tp-anchor: oklch(0.30 0.05 238);  --tp-anchor-2: oklch(0.40 0.06 240);
  --tp-accent: oklch(0.72 0.16 55);   --tp-accent-ink: oklch(0.16 0.05 45);
  --tp-accent-soft: oklch(0.95 0.03 55); --tp-focus: oklch(0.68 0.17 55);

  --font-display: "Instrument Serif", Georgia, serif;
  --font-body: "Manrope", system-ui, sans-serif;
  --font-mono: "JetBrains Mono", ui-monospace, monospace;

  --tp-space-1:.25rem; --tp-space-2:.5rem; --tp-space-3:.75rem; --tp-space-4:1rem;
  --tp-space-6:1.5rem; --tp-space-8:2rem;  --tp-space-12:3rem;  --tp-space-16:4rem;
  --tp-space-24:6rem;  --tp-space-32:8rem;

  --tp-text-xs:1.2rem; --tp-text-sm:1.4rem; --tp-text-md:1.6rem; --tp-text-lg:1.8rem;
  --tp-text-xl:2.2rem; --tp-text-2xl:2.8rem;

  --ease-out: cubic-bezier(0.16, 1, 0.3, 1);
  --dur-short: 200ms; --dur: 320ms;
  --radius-card: 1.2rem; --radius-cta: 0.8rem;
}
```

## Exports
The public homepage consumes these tokens by name (`var(--tp-*)`). Inline
OKLCH / hex / `font-family` bypassing the token block is not allowed (slop-test
gate 48). Homepage components are prefixed `tp-` and live in the theme's
`style.css` appended after the legacy component block.
