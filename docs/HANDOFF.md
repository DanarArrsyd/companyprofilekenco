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

Branch `fix/media-pages-settings` (not deployed):
- 010fc01 fix(media): keep format on replace and store phone photos upright
- 07a7794 fix(settings): remove the maintenance switch that did nothing
- 2f569f0 fix(pages): serve pages created in the CMS
## In progress
- Nothing.
## Next step
1. Merge `fix/media-pages-settings`, deploy staging, then check: replace a library image with a PNG, upload a portrait phone photo, create a page. Then production (the user triggers it).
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
- Docs set MAIL_MAILER=log in production: password-reset emails are probably not sent. Not checked on the server.
- DNS moved to Cloudflare in December 2026; the `staging` CNAME (`staging.kencomanufactur.co.id.cdn.hstgr.net`, DNS only) had to be added by hand.
- Photos already stored sideways stay so (their EXIF is gone): upload them again.
- Homebrew PHP 8.5.4 on this Mac: Composer segfaults in curl HTTP/3. Prefix it with `php -d disable_functions=curl_multi_exec,curl_multi_init`.
## Commands
- dev: `php artisan serve` + `npm run dev`  test: `php artisan test`, `npm run test:js`  build: `npm run build`
