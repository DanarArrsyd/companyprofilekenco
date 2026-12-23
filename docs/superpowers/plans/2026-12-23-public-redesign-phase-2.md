# Public Redesign Phase 2 Implementation Plan

**Goal:** Give Capabilities and Facilities their own character: one process per screen, machines as large figures.

**Architecture:** Two shared presentational components. `CapabilityPanel` renders the list panels and the detail opener; `MachineFigures` renders equipment on the detail page and under each facility. The backend only adds the list of other published capabilities.

**Tech Stack:** Laravel, Inertia, React, TypeScript, Tailwind 3. No new dependency.

**Spec:** `docs/superpowers/specs/2026-12-23-public-redesign-phase-2-design.md`

**Execution:** native, in one session.

## Global Constraints

- No migration, URL, CMS input or SEO change. The homepage keeps `CapabilityShowcase` and `FacilityFeature`.
- rem sizes, DESIGN.md palette, every `t()` key in `lang/id.json`.
- Only the first panel photo loads eagerly.

## Review Focus

- Capability without photo, summary, steps or machines: no empty headings.
- Machine without quantity: its name leads, no invented number.
- A long summary on a phone: the panel grows and stays readable over a bright photo.
- Draft preview: warning band visible, unpublished machines not shown.
- Only one published capability: no "Other processes" block.

### Task 1: Other published capabilities

Files: `app/Models/Capability.php`, both `CapabilityController`s, `tests/Feature/CapabilityDetailTest.php`.
Produces: `Capability::otherPublished(): Collection` (id, name, slug; admin order) as the prop `others`; `Capability::loadPublicDetail(): static` (ordered steps, active machines) used by the public page and the preview.

- [x] Tests: `others` excludes the open capability and drafts, in admin order; the preview sends quantity and capacity and hides draft machines.
- [x] Implement, run, commit.

### Task 2: CapabilityPanel and MachineFigures

Files: `resources/js/components/public/{CapabilityPanel,MachineFigures}.tsx`.
Produces: `CapabilityPanel({ name, summary, image, href?, priority?, as?, breadcrumb? })`, `MachineFigures({ machines, className? })`.

- [x] Implement; `Breadcrumb` gains `tone: 'default' | 'inverse'`.

### Task 3: Pages

Files: `pages/public/capabilities/{Index,Show}.tsx`, `components/public/FacilityPlant.tsx`, `pages/public/company/Index.tsx`, `lang/id.json`, `tests/js/{page-intro,capability-panel}.test.ts`.

- [x] Tests: capabilities uses `PageIntro`; exactly one panel photo is prioritised.
- [x] Implement, run every suite, commit.

### Task 4: Browser check and docs

- [x] 1440x780, 1366x625, 768 and 390 px; 0, 1 and 4 capabilities; with and without photo; full and thin detail; id and en; keyboard.
- [x] Update `DESIGN.md`, `CLAUDE.md` and `docs/HANDOFF.md`; commit.
