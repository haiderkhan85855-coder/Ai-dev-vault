# Game Development Repositories & Agent Reference Index

A curated index of GitHub repositories, design systems, UI databases, asset catalogs, and skill playbooks. Future AI models and human collaborators should reference these when building, polishing, or expanding browser games to professional quality.

---

## 1. Primary Curations & Workflows (User-Approved)

### [Game UI Database](https://gameuidatabase.com/) (Video Game UI Inspiration & Screen Reference)
* **What it is:** The definitive searchable database of video game UI screenshots, screen flows, HUD layouts, and menu designs across thousands of published titles, curated by Edd Coates.
* **When AI should use it:**
  * **Screen Layout Reference:** Finding proven layouts for Main Menus, Level Progression / World Maps, Pause Menus, Victory/Defeat screens, Settings dialogs, and Level Select grids.
  * **Cozy & Casual UI Patterns:** Filtering by genre (Puzzle, Arcade, Casual, Simulation) and theme (Warm, Wooden, Toy, Minimalist, Tactile) to avoid generic or sterile interfaces.
  * **Diegetic & Spatial HUDs:** Designing interfaces that blend naturally with game materials (wood frames, tactile cards, embossed buttons) rather than floating neon rectangles.
  * **Information Architecture:** Balancing screen real estate in mobile portrait layouts (360x640 to 440x840 px) so buttons are tap-friendly without occluding the playfield.

### [FronkonGames/Awesome-Gamedev](https://github.com/FronkonGames/Awesome-Gamedev)
* **What it is:** A massive, high-signal curated collection of game development tools, architecture patterns, engines, shader libraries, audio synthesis, and specifically **UI/UX design tools**.
* **When AI should use it:**
  * Discovering battle-tested tools and libraries across UI/UX, typography, color palettes, animations, and sound effects.
  * Finding specialized web game algorithms (easing functions, tweening pipelines, spatial hashing, screen shake formulas).
  * Exploring alternatives for asset processing, palette generation, and font rasterization.
* **Key Sections for Browser Games:** UI/UX, Design, Audio, 2D Art, Shaders, WebGL.

### [Kavex/GameDev-Resources](https://github.com/Kavex/GameDev-Resources)
* **What it is:** Comprehensive "awesome list" of game development tools, engines, asset catalogs, audio libraries, math guides, and tutorials.
* **When AI should use it:** 
  * Sourcing free, permissively licensed (CC0 / Open Source) 2D sprites, tilesets, 3D models, textures, sound effects (SFX), and background music (BGM).
  * Finding game math implementations (pathfinding, collision algorithms, raycasting, physics).
  * Locating open-source browser game code examples, UI component packs, and HTML5 templates.
* **Key Sections for Browser Games:** Free 2D/3D Assets, UI Elements & Fonts, Audio/Music, WebGL/HTML5 Engines, Game Math.

### [MengTo/Skills](https://github.com/MengTo/Skills)
* **What it is:** Curated collection of 195 portable AI agent skills, design-system playbooks, and interaction templates created by Meng To (globally installed at `~/.gemini/config/plugins/mengto-skills/`).
* **When AI should use it:**
  * Building 3D web worlds, Three.js environments, and isometric ARPG action-combat systems.
  * Adding high-end visual polish: tactile UI styling, glassmorphic overlays, micro-interactions, floating combat text, and animated status bars.
  * Translating visual concepts and screen recordings into prompt structures and frontend code.
* **Key Focus Areas:** Three.js scene architecture, game UI/HUD patterns, animation timing, camera control systems.

### [gamedev-skills/awesome-gamedev-agent-skills](https://github.com/gamedev-skills/awesome-gamedev-agent-skills) (Comprehensive Game Dev Agent Skills)
* **What it is:** The definitive open-source collection of portable AI agent skills (80 `SKILL.md` playbooks) covering all game development engines and core disciplines (globally installed at `~/.gemini/config/plugins/gamedev-skills/`).
* **When AI should use it:**
  * **Web Game Frameworks:** Quick rules and best practices for Phaser, PixiJS, and Three.js.
  * **Engine-Neutral Disciplines:** Proven guidelines for *Game Feel* (trauma-based screen shake, hitstop, squash & stretch, camera tweening), *Level Design*, *Game AI* (finite state machines, steering behaviors), *Audio Design*, and *Performance Optimization*.
  * **Cross-Project Vault Utility:** Also contains specialized playbooks for **Godot** (powers `Chromix`) and **Roblox Luau** (powers `Package-Panic`).
* **Key Focus Areas:** Agent instruction playbooks, engine architectural patterns, game juice principles.

### [saschb2b/skills](https://github.com/saschb2b/skills) (Game Design & Frameworks)
* **What it is:** Deep game design skill by Sascha Becker grounded in the MDA framework (Mechanics-Dynamics-Aesthetics), core loops, flow corridors, balancing, game feel, and concept bundles (globally installed at `~/.gemini/config/plugins/saschb2b-game-design/`).
* **When AI should use it:**
  * **Interface & UX Layer:** Read `references/interface/interface.md` and `menus-and-screens.md` before designing menus, transitions, onboarding, or HUD elements.
  * **Core Loop Design:** Designing moment-to-moment loops that connect into session loops (level clear) and meta loops (unlockable cosmetics/decorations).
  * **Critique & Rework:** Auditing game loops to eliminate degenerate dominant strategies and grinding.

### [openaigames/OpenAIGamesDesigner](https://github.com/openaigames/OpenAIGamesDesigner) (Multi-Engine AI Game Design Toolkit)
* **What it is:** Professional suite of 16 specialized game design playbooks for multi-engine development (Phaser, Three.js, Godot, Unity) (globally installed at `~/.gemini/config/plugins/openaigames-designer/`).
* **When AI should use it:**
  * Combat design (damage formulas, hitboxes, combat timing).
  * Numerical design & math balancing (stat curves, level scaling, item economy).
  * Level design, technical art, animation pipelines, and prototype validation.

### [Thaelith/open-game-mechanics-dataset](https://github.com/Thaelith/open-game-mechanics-dataset) (Machine-Readable Mechanics Specs)
* **What it is:** Structured, engine-agnostic dataset cataloging game mechanics across 26 disciplines (combat, puzzle, physics, progression, economy, AI, stealth, platforming) (globally installed at `~/.gemini/config/plugins/open-game-mechanics/`).
* **When AI should use it:**
  * Looking up exact parameters, typical ranges, and tuning values for any mechanic before coding (e.g., `combo_chain.json`, `hit_stun.json`, `color_matching.json`).
  * Checking documented `edge_cases` and `common_bugs` to avoid subtle implementation pitfalls.

### [patch-gg/pixelfx](https://github.com/patch-gg/pixelfx) (Visual Effects & Procedural Pixel VFX)
* **What it is:** Library of 244 deterministic procedural pixel visual effects, animations, and transitions implemented entirely in JavaScript with working CLI tools (globally installed at `~/.gemini/config/plugins/pixelfx/`).
* **When AI should use it:**
  * Generating instant "game juice": explosions, fire, lightning, magic spells, slash trails, smoke, shield bubbles, and UI bursts.
  * Dynamically recoloring, scaling, and adjusting VFX to match a game's exact palette in real time without external image asset loading.
  * Utilizing dual-buffering (color buffer + additive glow buffer) for modern retro aesthetics.
  * Exporting custom effects directly to transparent PNG sprite sheets for engines that require them.
* **Key Focus Areas:** Zero-asset procedural VFX, dual-buffer glow rendering, AI agent iterative effect refinement.

---

## 2. Game UI/UX Design & Screen Architecture References

When designing screens for cozy mobile/browser games, combine patterns from these primary resources:

1. **[Game UI Database](https://gameuidatabase.com/):**
   * Inspect screenshots for: `Title Screen`, `Level Select / Map`, `Victory / Defeat`, `Pause Dialog`, `Settings Modal`, `Shop / Collection`.
   * Look up mobile casual hits (*Townscaper*, *Dorfromantik*, *Peggle*, *Monument Valley*, *Tiny Islands*) for soft, tactile UI cues.
2. **[FronkonGames/Awesome-Gamedev](https://github.com/FronkonGames/Awesome-Gamedev) (UI/UX Section):**
   * Accessible button sizing (minimum 44x44px touch targets).
   * Spring easing formulas (overshoot back, elastic settle) for modal popups.
3. **[Kenney CC0 UI Packs](https://github.com/KenneyNL):**
   * CC0 UI audio clicks, wooden/parchment panels, rounded buttons, star rating icons (`star_empty.png`, `star_filled.png`).
4. **`saschb2b-game-design` (`references/interface/menus-and-screens.md`):**
   * **The Frequency-as-Budget Rule:** Screens visited frequently (e.g. Pause, Level Win) must be lightning fast to operate with zero animation delay blocking user input.
   * **Respect the Player's Time:** Keep dialog transitions under 200ms; allow instant tap-to-continue.

---

## 3. Essential Libraries & Frameworks for Web Games

### Rendering & Engines
* **[mrdoob/three.js](https://github.com/mrdoob/three.js)** — Standard 3D WebGL library. Use for immersive 3D games, custom shaders, and lighting.
* **[photonstorm/phaser](https://github.com/photonstorm/phaser)** — The definitive 2D HTML5 game framework. Includes physics (Arcade, Matter.js), tilemaps, cameras, particles, and input management.
* **[pixijs/pixijs](https://github.com/pixijs/pixijs)** — Ultra-fast 2D WebGL rendering engine. Ideal for high-performance 2D sprite rendering without a full monolithic game engine.
* **[littlejsengine/LittleJS](https://github.com/KilledByAPixel/LittleJS)** — Lightweight, fast 2D HTML5 game engine with built-in physics, particles, and sound synthesis. Great for retro/arcade browser games.

### Audio & Music
* **[goldfirere/howler.js](https://github.com/goldfirere/howler.js)** — Robust Web Audio library handling browser audio autoplay restrictions, spatial sound, and multi-channel audio playback.
* **[grumdrig/jsfxr](https://github.com/grumdrig/jsfxr)** — JavaScript port of sfxr for 8-bit sound effect generation directly in code without external audio files.

### Game Physics & Mathematics
* **[schteppe/cannon.js](https://github.com/schteppe/cannon.js)** (or **[pmndrs/cannon-es](https://github.com/pmndrs/cannon-es)**) — Lightweight 3D physics engine for the web.
* **[liabru/matter-js](https://github.com/liabru/matter-js)** — 2D rigid-body physics engine for web games.

---

## 4. High-Quality Free Asset Sources (Open Source / CC0 / Permissive)

* **[KenneyNL](https://github.com/KenneyNL)** — "Asset Jesus" of game dev: thousands of completely free (CC0) 2D/3D game assets, UI packs, audio clips, and fonts with zero copyright friction.
* **[Adobe Mixamo](https://www.mixamo.com)** — Free 3D character auto-rigging and motion-captured animation library (thousands of walk, run, combat, and locomotion clips). Allowed in commercial web games (embedded in `.glb` for Three.js or rendered to 2D sprite sheets); no raw file resale.
* **[Epic Games Fab](https://www.fab.com)** — Epic Games' unified 3D marketplace (merging Sketchfab, Unreal Marketplace, and ArtStation). Source for low-poly/game-ready models, modular environments, and props. Use glTF/GLB formats for web optimization.
* **[ellisonleao/magictools](https://github.com/ellisonleao/magictools)** — Curated list of game development tools, free game art, and level editors.

---

## 5. Instructions for Future AI Models

1. **Check Licenses First:** Always verify that referenced art and sound are CC0, Public Domain, or permissively licensed (MIT, Apache 2.0).
2. **Confirm Before Inserting Assets:** Follow **DEC-002**—propose asset links and visual style to the owner, get confirmation, then place into `games/<game-name>/assets/`.
3. **Prefer Lightweight Implementations:** Avoid importing heavy libraries if a clean Canvas API implementation or lightweight helper satisfies the requirement.
4. **Maintain Independence:** Keep each game in `games/<game-name>/` standalone and runnable without cross-game dependencies.
5. **Consult UI Database for Screen Structure:** Before coding a new screen or modal, reference standard screen archetypes (Title, Level Select, Win Dialog, Settings) to ensure standard intuitive affordances.
