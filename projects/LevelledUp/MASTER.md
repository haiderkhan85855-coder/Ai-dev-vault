# LevelledUp — Master Context

## Mission
Rebuild LevelledUp into a fast, secure gaming platform with a large game catalogue, player accounts, XP/ranking, and editorial content. Gaming is the active priority. The legacy WordPress/Elementor site stays untouched until a replacement is verified.

## Current state
- Local rebuild: `D:\LevelledUp\LevelledUp Rebuild`.
- It is not yet a Git repository, has not been pushed, and has not been deployed.
- Planned code repository: private `levelledup-rebuild`; not yet confirmed created.
- Current code needs exact-revision Linux PHP/Node runtime validation.
- Anti-Gravity is currently classifying game data; avoid concurrent catalogue mutations.

## Boundaries
Never deploy, modify Hostinger/WordPress/Firebase rules, activate cron/sync, or expose credentials without owner approval. Never claim a static review is runtime testing. Do not commit storage, builds, credentials, archives, or service accounts.

## Immediate outcome
Create and seed the private source repository, add CI, then run genuine Linux validation before staging.

## Latest evidence
A read-only audit on 2026-11-15 confirmed that the shared shell, PHP page structure, account/ranking/cache code, catalogue cache, and Firebase rule fragments exist locally. It also confirmed that the build is **not production-ready**: current PHP runtime tests, Firebase emulator/rule tests, CI, staging validation and anti-cheat hardening remain outstanding. See [AUDIT-2026-11-15.md](AUDIT-2026-11-15.md).