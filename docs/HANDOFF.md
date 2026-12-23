# Handoff
Updated: 2026-12-23 08:48 by Claude Code
## Goal
Fix the findings of the 2026-12-23 code review, one small commit per fix.
## Done
Branch `fix/security-deps-super-admin-guard` (not pushed or deployed):
- 606f383 fix(users): keep at least one active Super Admin
- 7448de2 build(deps): patch PHP security advisories
- 4074ac7 build(deps): patch npm security advisories
- 9832e30 fix(users): serialize Super Admin changes with a role lock
## In progress
- Nothing.
## Next step
1. Push the branch, merge, deploy staging, check admin login, uploads and forms, then production.
2. Media replace: JPG/PNG over a stored .webp makes its image variants 404; a PDF can overwrite an image (`MediaUploadService::replacePublicFile`).
3. New CMS pages always 404: slug `foo` is saved, public looks up `company/foo` (`Public/PageController::company`).
4. EXIF orientation is lost on upload (`MediaUploadService::optimizeNewUpload`).
5. The "Maintenance mode" setting has no effect: remove or implement it.
6. `users.manage` can grant Super Admin; an admin password reset keeps old sessions alive.
7. Contact and apply share one 5/min limiter per IP; check which IP the server sees behind the CDN.
8. CI: run `npm run test:js` and Pint, move to Node 22.
9. Low: canonical keeps utm/fbclid; default robots ignored once an entity has SEO metadata; array filters on /careers and /products give 500; Media Library N+1; forgot-password reveals registered emails; missing delete logs (facilities, machines, certifications, quality content, categories).
## Decisions
- Only packages with advisories (and what they need) were updated; composer resolves for PHP 8.3 (config.platform).
- A suspended Super Admin does not count as a remaining one.
## Open issues / risks
- Docs set MAIL_MAILER=log in production: password-reset emails are probably not sent. Not checked on the server.
- Homebrew PHP 8.5.4 on this Mac: Composer segfaults in curl HTTP/3. Prefix it with `php -d disable_functions=curl_multi_exec,curl_multi_init`.
## Commands
- dev: `php artisan serve` + `npm run dev`  test: `php artisan test`, `npm run test:js`  build: `npm run build`
