# Design

<!-- impeccable:design-schema 1 -->

## Visual Direction

KGJ Atelier Console: an operational workspace for a premium jewellery team, with a warm mineral canvas, a graphite command bar, bronze as a meaning-bearing action colour, and quiet data-first surfaces. The interface should feel like a well-maintained consultation book with a modern control room's clarity, never a generic SaaS dashboard.

## Mode

Operate

## Direction Contract

- First viewport: a graphite command surface frames the work, then the page moves quickly into a scannable lead ledger or operational funnel.
- Signature interaction: consequential actions use the same focused confirmation dialog; success and errors resolve through visible, concise feedback.
- Typography: a tuned system sans with decisive headings and uppercase micro-labels for metadata; data uses tabular numerals.
- Rhythm: broad page margin, 12–16px component radii, dense but breathable table rows, and one elevation vocabulary for paper surfaces.
- Accessibility: status never relies on colour alone; every control retains a visible label, keyboard focus, and at least a 44px target for primary actions.

## Surface: Dashboard BOD

`/bod` is a reading surface for directors and has its own look, scoped to `resources/css/bod.css`. Do not carry it into the CS and admin workspace.

- Deep green stage (`#162A26`) under a near-black bar (`#101817`), gold as the accent, canvas `#F7F6F1`.
- Playfair Display for titles and the leading figures; Inter for everything else. Both are self-hosted in `resources/fonts/bod` with their OFL licences.
- Signature: the faceted ring. Facets sit at fixed angles over the segments, so they never change a segment's apparent size. The gold ticks light up along the active stage.
- Stage colours keep one fixed order, with a lighter step on the green stage and the brand step on white (`STAGES` in `resources/js/lib/bod.ts`). A label or number always accompanies the colour.
- Charts are plain SVG and CSS; there is no chart library.
