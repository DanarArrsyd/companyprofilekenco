# Public Redesign Phase 1 Implementation Plan

**Goal:** Shared page opener and heading font for the public site, and the certificate stage on /certifications.
**Architecture:** Pure gallery rules in a tested lib module; three small components (sheet, gallery, dialog) on native scroll-snap and `<dialog>`; `PageIntro` for menus without a hero photo.
**Tech Stack:** React 18, Inertia 2, Tailwind 3, pdf.js (all existing).
**Spec:** `docs/superpowers/specs/2026-12-23-public-redesign-phase-1-design.md`. Executed natively in one session.

## Global constraints
- No new dependency, no CMS, URL or data change. rem sizes, DESIGN.md palette, custom type scale.
- Every `t()` key in public code exists in `lang/id.json`. Reduced motion: no animated movement.

## Review focus
- A certificate without PDF or image shows a typographic sheet, never an empty box.
- Expired certificates never lead the gallery unless all are expired.
- Tabbing to a neighbour brings it to the centre; the page never scrolls sideways.
- A long name or issuer wraps inside the details and does not move the controls out of view.
- The dialog is sharp on retina screens and closes with Esc, the button and the backdrop.

## Tasks
- [x] **1. Heading font.** `resources/css/app.css` base rule for `.public-site :where(h1, h2, h3)`; Montserrat 600 in `app.blade.php`; shape rules in `DESIGN.md`. Caveat headings unchanged.
- [x] **2. `PageIntro`** in `components/public/PageIntro.tsx`: `{ breadcrumb, heading, description?, align?: 'left' | 'center', headingId? }`. Used by Certifications (center), Products, Quality, Careers. Test: `tests/js/page-intro.test.ts`.
- [x] **3. Gallery rules** in `lib/certificate-gallery.ts`: `orderCertificates(items)`, `galleryLayout(count): 'empty' | 'single' | 'stage' | 'wall'` (0, 1, 2-6, 7+), `nearestIndex(centers, position)`. Test: `tests/js/certificate-gallery.test.ts`.
- [x] **4. `PdfPagePreview`** renders at container size x device pixel ratio (max 2).
- [x] **5. `CertificateSheet`, `CertificateGallery`, `CertificateDialog`** and the page.
- [x] **6. Verify** 0, 1, 5 and 8 certificates, ID and EN, at 1440x780, 1366x625, 768 and 390; all suites, Pint, build.
