# Keyword Clash 3D — Roadmap

**Live URL:** https://keyword-clash-3d-game.netlify.app/  
**Last updated:** 2026-11-27

## Completed Milestones
- [x] **Production 404 Resolution & Live Host Verification** (Netlify site `keyword-clash-3d-game`)
- [x] **Online Multiplayer Room Sync** (Postgres rooms, passkey protection, guest profiles, Squad Leader controls)
- [x] **15 Spells/Round + 15s Synchronized Spell Timers** (Server-enforced auto-advance & clock offset sync)
- [x] **18 Procedural Three.js 3D Arenas + Winning Emote Dances** (Auto-rotating per spell/round)
- [x] **Overhead Animated Emoji Reactions & 260+ Motivation Quotes** (Google Noto animated emojis + performance tiers)
- [x] **Vs Bots WPM Mode + Global Leaderboard + Post-Match Analytics + Strict/Block Typing Modes**
- [x] **Inactivity Timer & Background Cron Auto-Clean** (`90s` player heartbeat, `2m`/`5m`/`10m` room expiry, `*/5 * * * *` Netlify cron, live UI countdowns)
- [x] **Next.js 16.4.6 Security Upgrade & Production Redeploy** (Deploy `6b093daf2e926fdcfebdb2f6`)

## Next / Future Priorities
- [ ] **Dedicated Source Repository:** Initialize Git in `multiplayer-3d-typing-game` and connect a dedicated GitHub source repository (separate from `Ai-dev-vault`) for versioned history and PR workflows.
- [ ] **Automated E2E Regression Suite:** Add repeatable headless Playwright/API smoke tests covering room join, 15s timeout advance, bot pacing math, and cleanup expiry.
- [ ] **Tournament / Custom Room Presets:** Optional multi-heat bracket mode, custom team colors, and sound volume mixer controls.
