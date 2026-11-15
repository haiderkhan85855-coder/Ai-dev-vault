# LevelledUp — Public Gaming Page Readiness Audit (2026-11-15)

**Scope:** Read-only static audit of only the agreed active gaming surface: home, games directory, existing game-play pages, gaming blog archive/posts, About, Contact, Privacy, Terms, error handling, sitemap and robots. Frozen app features are not deleted.

**Runtime limitation:** PHP is unavailable locally. Findings are source-level; no rendered PHP, Hostinger, WordPress, or Firebase test was performed.

## Verdict

**Not deploy-ready unchanged.** The active surface has a good shared PHP/asset foundation, but three release blockers affect the public experience:

1. Homepage visibly promotes ranking, login, community and seasons — the frozen features.
2. Gaming blog archive/posts load article data only in browser JavaScript, so canonical post HTML/meta is generic and posts are absent from this rebuild sitemap.
3. Game pages still mount XP/login/session UI and accept any HTTPS embed URL from the catalogue.

## Page-by-page readiness

| Page / route | Verdict | Required change before public deployment |
|---|---|---|
| Home | Blocked | Remove ranking dashboard, season block, login prompts, Join Free, community claims, and ranking API calls. Replace only with game discovery, guides, and game suggestion/contact. Current catalogue has zero featured records. |
| Games directory | Conditional | Core is server-rendered and paginated. Run PHP tests; verify thumbnails/canonicals; decide whether public catalogue shows all 1,774 visible games or a reviewed release subset. |
| Existing game-play route | Blocked | Remove XP session/login/status/settings copy and XP script from public launch. Add an approved embed-domain allowlist and test every launch provider. Keep play, fullscreen, metadata, instructions and related games. |
| Gaming blog archive | Blocked as canonical content | It fetches WordPress posts client-side. Needs server-rendered WordPress adapter/content or direct canonical links to existing WordPress blog URLs. Confirm API/CORS and publication filtering. |
| Gaming blog post | Blocked as canonical content | Initial PHP metadata is generic; JavaScript changes only browser title and injects body. Do not index this final route until server-side metadata/body/canonical/404 handling and post sitemap inclusion exist. |
| About | Conditional | Remove leaderboard CTA and rewrite present-tense account/profile/community/ranking claims as future/deferred language. |
| Contact | Conditional | Core form is good, but remove community fallback/link and paused account/leaderboard choices. Confirm Formspree delivery, spam controls, mailbox, privacy workflow and failure path. |
| Privacy | Conditional | Describe only data processing actually live. Add real operator/contact identity, effective date and retention/vendor details before legal review. |
| Terms | Conditional | Remove or defer specific XP, seasonal ranking, accounts and community terms while unavailable. Retain third-party game, conduct, availability, IP and article terms after legal/operator review. |
| 404 | Conditional | Generic implementation is correct; needs PHP runtime/HTTP status verification. |
| Sitemap / robots | Blocked | Sitemap includes frozen leaderboard and lacks canonical gaming blog posts. Rebuild it to match only public canonical routes. Robots needs live HTTP verification. |

## Central shared-shell changes required

- Keep: Home, Games, Gaming Blog, About, Contact, Privacy, Terms.
- Hide/freeze from desktop and mobile navigation: Leaderboard and Community.
- Hide/freeze account UI and Sign In / Join Free controls.
- Remove footer links to Leaderboard, Community, Profile and Settings.
- Replace root-relative static fragment URLs with base-path-safe values before subdirectory staging.

## Do not remove

- Existing routes/source files for frozen features.
- WordPress blog content or the blogging workflow.
- Existing game-play route/page type.
- Legal, contact, error, robots and sitemap infrastructure.

## Deployment order for retained pages

1. Simplify shared header/footer and homepage to public games + guides only.
2. Strip public XP/auth/ranking references from game pages and active-page copy.
3. Decide WordPress canonical architecture; do not index JavaScript-only wrapper posts.
4. Repair sitemap to match the real public canonical set.
5. Add embed-domain allowlist and complete provider/license/playability review.
6. Run PHP/Linux and staging browser tests; verify contact form plus every route/status/canonical.

No application code was changed by this audit.