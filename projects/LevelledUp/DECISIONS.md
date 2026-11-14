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