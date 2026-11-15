# LevelledUp — Decisions

| Decision | State | Detail |
|---|---|---|
| Firebase remains current service | Confirmed | No Supabase migration without a separate approved plan. |
| Server-first account/ranking authority | Confirmed | Browser is input only; PHP validates mutations and rewards. |
| Firebase cost control | Confirmed | Server-side storage/cache; deferred sync/cron only after staging. |
| XP | Confirmed | 10 XP/eligible minute; 600 minute XP + 100 bonus for an eligible continuous hour. |
| Coins/store | Deferred | Out of current scope. |
| Seasons | Planned | Admin decides duration later; do not edit the existing admin panel now. |
| Gaming shell | Confirmed | Gaming has shared header/footer independent of editorial/niche shell. |
| WordPress | Confirmed | Editorial CMS stays separate pending a deliberate integration adapter. |
| Source control | Planned | Private source repo plus this vault for handoff/evidence. |
| Launch flow | Confirmed | Linux CI → staging → owner-approved production. |
| Game classification | Active | One primary category; a secondary only when strongly justified. |

Open: host/staging topology, final blog canonical routing, cache/sync frequency after measurement, and production policy/consent requirements.

## Scope correction — 2026-11-15

**Confirmed:** WordPress remains the active blogging/content system. Gaming blogs and gaming blog posts remain in the active public-site scope and are a potential revenue channel; health, finance, and AI/tech remain separate editorial tracks, not deleted.

**Frozen, not deleted:** gaming leaderboard, community, DMs/friends, public gaming profile, gaming settings, public gaming login/account UI, XP/ranking frontend, seasons, coins/store, and developer portal. Their existing code/pages stay intact but receive no new feature work or public launch treatment until the security foundation is proven.

**Active gaming public surface:** existing home, games directory, existing game-play route, existing gaming blog archive/post routes via WordPress, about, contact, privacy, terms, real error handling, sitemap, and robots. No new page type is required for this scope correction.

## WordPress rendering and public-launch architecture — 2026-11-15

**Confirmed:** WordPress remains editorial CMS and serves the niche sections. PHP owns the public gaming routes and server-renders eligible WordPress Gaming posts at /games/blogs/{slug}/. Browser REST fetching is not the article rendering strategy. Each qualifying gaming guide has one PHP canonical URL, server-rendered HTML/meta/schema, one sitemap entry, and permanent redirects from native WordPress duplicates. A signed WordPress must-use bridge invalidates the PHP content cache on publication changes. Full design: [WORDPRESS-ARCHITECTURE-AND-DEPLOYMENT-ROADMAP.md](WORDPRESS-ARCHITECTURE-AND-DEPLOYMENT-ROADMAP.md).