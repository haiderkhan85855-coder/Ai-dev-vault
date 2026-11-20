# Browser-Games — Roadmap & Progress

**Last verified:** 2026-11-20.

---

## Milestones

### Phase 1: Hub & Architecture Setup (Complete)
- [x] **M1.1**: Initialize `projects/Browser-Games/` structure in `Ai-dev-vault`.
- [x] **M1.2**: Define multi-game architecture and asset confirmation guidelines.
- [x] **M1.3**: Scaffold `games/` directory and starter template game.

### Phase 2: First Game Onboarding & Core Engine (Complete)
- [x] **M2.1**: Import / write initial game prototype (`E:\Web Games\brick-breaker`).
- [x] **M2.2**: Audit placeholder assets and define asset wish list (sprites, SFX, BGM, UI).
- [x] **M2.3**: Present asset candidates to owner for confirmation (Kenney CC0 Puzzle Pack).
- [x] **M2.4**: Integrate confirmed assets and update rendering/audio loops (paddle, ball, 6 brick types, star particles).

### Phase 3: Game Feel & Mechanics Polish (Complete)
- [x] **M3.1**: In-browser functional testing (input, collision, framerate, audio sync).
- [x] **M3.2**: Add juice & game feel from installed skills: trauma-based screen shake, 40ms hit-stop, ball squash & stretch, paddle squish, 5-frame ball trail, combo decay timer, floating score text, multi-hit brick crack overlays, tension speed curve.
- [x] **M3.3**: Document reusable asset workflows in `shared-resources/`.

### Phase 4: UI Screens & Meta-Progression (Current Priority)
- [ ] **M4.1**: Document UI Screen Architecture referencing `Game UI Database` & `FronkonGames/Awesome-Gamedev`.
- [ ] **M4.2**: Design & build **Title / Main Menu Screen** (Play button, High Score, Level Select entry, Sound toggle).
- [ ] **M4.3**: Design & build **Level Progression Map / Toy Shelf Screen** (node-based stage select, 1-3 stars rating per level, locked/unlocked stages).
- [ ] **M4.4**: Design & build **Level Win / Victory Dialog** ("Level Cleared!", star fanfare, score summary, Next Level button).
- [ ] **M4.5**: Design & build **Settings Modal** (SFX volume, Music toggle, Screen Shake accessibility slider/toggle, Haptics toggle).
- [ ] **M4.6**: Design & build **Toy Box / Collection Screen** (unlockable cosmetic balls & paddles earned by clearing levels or reaching score milestones).
