# Browser-Games — Approved Decisions

**Last verified:** 2026-11-19.  
**Principle:** Latest confirmed owner decision wins. Obsolete versions are removed from current text (preserved in Git history).

---

## Active Decisions

| ID | Date | Decision | Rationale | Status |
|:---|:---|:---|:---|:---|
| **DEC-001** | 2026-11-19 | **Modular Multi-Game Structure** | Use a generic top-level project folder (`Browser-Games`) with dedicated subdirectories for each individual game under `games/`. Allows shared tooling, documentation patterns, and clean separation of game code. | **Approved** |
| **DEC-002** | 2026-11-19 | **Asset Confirmation Protocol** | All third-party game assets (sprites, audio, UI) must be sourced from permissive/CC0 catalogs (e.g., `Kavex/GameDev-Resources`, Kenney, OpenGameArt), presented to the owner for approval, and only integrated after explicit confirmation. | **Approved** |
| **DEC-003** | 2026-11-19 | **Self-Contained Game Directories** | Each game inside `games/<game-name>/` must be runnable standalone (e.g. via local HTTP server or direct browser open) with its own self-contained assets. | **Approved** |
| **DEC-004** | 2026-11-20 | **UI & Screen Flow Standards** | Ground all game UI screens (Title, Level Select/Map, Win/Defeat Dialogs, Settings, Collection) in `Game UI Database` best practices, `FronkonGames/Awesome-Gamedev`, and `GAME_DIRECTION.md` (warm/cozy aesthetic, portrait-first, 44px+ touch targets, instant tap-to-continue, zero neon). | **Approved** |
| **DEC-005** | 2026-11-20 | **Organic Nature Theme & 60-Level Multi-Region Model** | Pivot aesthetic from toy room to Nature (Garden Smash: river pebbles, bamboo, terracotta, moss). Adopt a 60-level continuous progression model across 2 Regions (Region 1: Garden 1–30, Region 2: Greenhouse 31–60) with a camera zoom-out scaling factor (8 cols, smaller stones, proportional paddle/ball shrink) and strictly enforced Universal Shrink Limits (min 65px paddle, min 6.5px ball radius). | **Approved** |
| **DEC-006** | 2026-11-20 | **Custom Transparent PNG UI Assets (Zero Emoji Policy)** | Eliminate all system text emojis (`🌿`, `⭐️`, `★`, `🔒`, `❤`, `▶`, `⏸`, `🔄`, `⚙️`) across UI HTML, CSS, and JS. Replace with bespoke zero-dependency transparent PNG assets in `assets/ui/`. Guarantees identical visual presentation across all mobile/desktop OS renderers, eliminates emoji clipping/tinting bugs, harmonizes with organic color palette, and enables smooth pop-in animations. | **Approved** |
| **DEC-007** | 2026-11-20 | **Winding Road Casual Level Progression System (S-Curve Biome Map)** | Replace linear shelf grid with an organic bottom-to-top meandering S-curve landscape trail inspired by top casual mobile titles (*Gardenscapes*, *Candy Crush*, *Royal Match*). Features continuous cubic-spline road ribbon, sparkling river crossing with arched wooden footbridge, layered cartoon terrain contours, stylized trees, start signpost, goal gazebo, chunky 58px 3D pebble buttons, arched 3-star crowns, active "PLAY" pin, and smooth auto-scrolling to active stage. | **Approved** |
| **DEC-008** | 2026-11-20 | **Unified 60-Level Winding Progression Map with Mountain Pass & Cloud PNG Assets** | Unify Season 1 (Levels 1–30) and Season 2 (Levels 31–60) into a single, continuous 5,420px vertical winding map track. Between Level 30 and 31, place a grand snow-capped granite Mountain Range (`mountains.png`) and drifting animated Clouds (`cloud_1.png`, `cloud_2.png`) as a physical geographical divide. Season 2 starts at Level 31 immediately after ascending the mountain pass. Season tabs act as smooth-scrolling quick-jump anchors. | **Approved** |
