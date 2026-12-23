# Handoff
Updated: 2026-12-23 by Claude Code
## Goal
Fix the findings of the 2026-12-23 code review, one small commit per fix.
## Done
Branch `fix/security-deps-super-admin-guard` (merged in PR #1 as 21fe883, live on staging and production since 2026-12-23):
- 606f383 fix(users): keep at least one active Super Admin
- 7448de2 build(deps): patch PHP security advisories
- 4074ac7 build(deps): patch npm security advisories
- 9832e30 fix(users): serialize Super Admin changes with a role lock

PR #2 `fix/media-pages-settings` and PR #3 `feat/public-redesign-phase-1`, merged as 9712342, live on staging since 2026-12-23 and approved by Danar there, not yet on production:
- 010fc01 fix(media): keep format on replace and store phone photos upright
- 07a7794 fix(settings): remove the maintenance switch that did nothing
- 2f569f0 fix(pages): serve pages created in the CMS
- PR #4 `fix/empty-translation-titles`: capability pages titled `[]`; merged and on staging 2026-12-23, not yet on production.
- `feat/public-redesign-phase-2` (local, not pushed): Capabilities panels, detail page and Facilities rebuilt; spec and plan `2026-12-23-public-redesign-phase-2*` in docs/superpowers; tests and headless Chrome checks passed.
## In progress
- Nothing.
## Next step
1. Production release of main (Danar triggers it): `gh workflow run deploy-production.yml --ref main -f mode=update -f confirm=DEPLOY-PRODUCTION-UPDATE`. First check the CMS Pages list on production: published test pages become publicly reachable.
   Then PR and staging for redesign phase 2; after Danar approves it there, phase 3 (Home and Company). Phases and rules: `docs/superpowers/specs/2026-12-23-public-redesign-phase-1-design.md`.
2. `users.manage` can grant Super Admin; an admin password reset keeps old sessions alive.
3. Contact and apply share one 5/min limiter per IP; check which IP the server sees behind the CDN.
4. CI: run `npm run test:js` and Pint, move to Node 22.
5. Low: canonical keeps utm/fbclid; default robots ignored once an entity has SEO metadata; array filters on /careers and /products give 500; Media Library N+1; forgot-password reveals registered emails; missing delete logs (facilities, machines, certifications, quality content, categories); the page loader's last step has no time limit (`page-loader-progress.ts` complete()).
## Decisions
- Only packages with advisories (and what they need) were updated; composer resolves for PHP 8.3 (config.platform).
- A suspended Super Admin does not count as a remaining one.
- CMS page slugs are stored with the `company/` prefix they are served under.
- Media replacement keeps the path and its format; image and PDF cannot replace each other.
## Open issues / risks
- ISO certificate: the CMS says valid until 2028-06-03, the PDF seems to list that as recertification and 2026-06-03 as surveillance/expiry; its address also differs from the Contact page. Danar to check with QA.
- Content: the homepage says 4 facilities, /company says 8; /company says 4 customers served, 10 logos are shown.
- Docs set MAIL_MAILER=log in production: password-reset emails are probably not sent. Not checked on the server.
- DNS moved to Cloudflare in December 2026; the `staging` CNAME (`staging.kencomanufactur.co.id.cdn.hstgr.net`, DNS only) had to be added by hand.
- Photos already stored sideways stay so (their EXIF is gone): upload them again.
- Homebrew PHP 8.5.4 on this Mac: Composer segfaults in curl HTTP/3. Prefix it with `php -d disable_functions=curl_multi_exec,curl_multi_init`.
## Commands
- dev: `php artisan serve` + `npm run dev`  test: `php artisan test`, `npm run test:js`  build: `npm run build`
