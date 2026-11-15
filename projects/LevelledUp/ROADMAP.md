# LevelledUp — Roadmap

## 0 — Governance (active)
- [x] Vault handoff and decision structure.
- [ ] Private application source repository.

## 1 — Source foundation
- [ ] Clean initial source commit; exclude `storage/`, `dist/` if generated, secrets, zips, logs, backups.
- [ ] GitHub Actions on Linux with PHP 8.3+ and Node.
- [ ] Re-run all tests against the exact commit.

## 2 — Gaming verification
- [ ] Visual/routing audit of every gaming page and shared shell.
- [ ] Runtime test account/profile/settings and XP/ranking protections.
- [ ] Firebase emulator test for rule fragments.

## 3 — Content/SEO
- [ ] Complete bounded category batches.
- [ ] Verify game metadata, canonical URLs, sitemap and crawl quality.
- [ ] Decide WordPress publication adapter; avoid mass thin/duplicate content.

## 4 — Staging then production
- [ ] Reversible staging deployment and evidence.
- [ ] Owner approval.
- [ ] Deliberate production deployment, rules replacement, monitoring and rollback.

A task is not complete until code review, appropriate runtime evidence, security review, and recorded deployment result exist.

## Security foundation gate — added 2026-11-15
- [ ] Choose a trusted-event model before calling third-party-embed ranking cheat-proof or enabling competitive/prize rewards.
- [ ] Assemble and Firebase-emulator-test the real ruleset.
- [ ] Require a current vendor-patched PHP runtime in CI/staging/production; record SAPI and PHP INI.
- [ ] Design CSP in report-only mode, fix base-path navigation, then enforce after staging evidence.


## Public-content-first scope — confirmed 2026-11-15

- [ ] Keep existing gaming home, games directory, game-play pages, gaming blog archive/posts, about, contact, privacy, terms, error handling, sitemap and robots in the active public-content scope.
- [ ] Freeze—not delete—leaderboard, community, account/login/profile/settings, XP/ranking frontend, seasons, coins/store and developer portal.
- [ ] Before public release, central navigation must not promote frozen gaming-app routes; retain source/routes for later rather than deleting them.
- [ ] Keep WordPress blogging active; prioritize genuinely useful gaming guides, troubleshooting, game curation and hardware/performance pages over generic scaled posts.

## Content-first release architecture — confirmed 2026-11-15

- [ ] Create source repository and CI before implementation.
- [ ] Implement the server-side WordPress Gaming-guide adapter, strict HTML sanitization, cache and signed invalidation bridge.
- [ ] Route and canonicalize gaming guide URLs through PHP; preserve WordPress niche sections.
- [ ] Simplify active public gaming pages and disable frozen app routes/endpoints.
- [ ] Stage, validate crawler-visible article HTML, redirects/sitemaps/metadata, game providers, contact and PHP/runtime security before production.

Detailed phases: [WORDPRESS-ARCHITECTURE-AND-DEPLOYMENT-ROADMAP.md](WORDPRESS-ARCHITECTURE-AND-DEPLOYMENT-ROADMAP.md).