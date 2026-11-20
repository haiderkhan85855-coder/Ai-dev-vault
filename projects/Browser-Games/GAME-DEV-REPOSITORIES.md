# Game Development Repositories & Agent Reference Index

A curated index of GitHub repositories, design systems, UI databases, asset catalogs, and skill playbooks. Future AI models and human collaborators should reference these when building, polishing, or expanding browser games to professional quality.

---

## 1. Primary Curations & Installed Agent Skills

### [abagames/agentic-gamedev-skills](https://github.com/abagames/agentic-gamedev-skills) (Minimalist & Web Game Skills)
* **What it is:** 37 specialized agent skills created by Kenta Cho (ABA Games), pioneer of minimalist browser/arcade game design and creator of `crisp-game-lib` (globally installed at `~/.gemini/config/plugins/abagames-skills/`).
* **When AI should use it:**
  * **Minimalist Mechanics:** Designing 1-button and 1-thumb touch game loops (`designing-minimal-game-rules`, `probing-web-game-mechanics`).
  * **Rapid Game Prototyping:** Streamlined feedback loops for web games (`developing-with-crisp-game-lib`, `smoke-testing-web-games`, `refining-game-prototypes`).
  * **Game Juice & Audio:** Implementing tight retro arcade feel (`maximizing-game-feel`, `building-era-authentic-game-audio`, `designing-retro-arcade-sound-kits`).
  * **Typography & UI:** Sizing and rendering clean pixel and vector game fonts (`styling-web-game-typography`).

### [Yuki001/game-dev-skills](https://github.com/Yuki001/game-dev-skills) (AI Asset Generation & Game Architecture)
* **What it is:** 12 agent playbooks for generative game asset pipelines, Three.js 3D model generation, and game balance analysis (globally installed at `~/.gemini/config/plugins/yuki-gamedev-skills/`).
* **When AI should use it:**
  * **Asset Generation Rules:** Prompt engineering and aesthetic constraints for generating 2D game sprites and icons (`game-image-generation-rules`).
  * **Sprite Processing:** Automated background removal (`lucida-remove-background`) and video-to-spritesheet frame slicing (`slice-video-frames`).
  * **3D Web Generation:** Procedural 3D mesh and texture creation using Three.js (`3d-model-generator-by-threejs`).
  * **Architecture & Review:** High-level system architecture and mathematical balance review (`game-architect`, `game-balance-analysis`).

### [gamedev-skills/awesome-gamedev-agent-skills](https://github.com/gamedev-skills/awesome-gamedev-agent-skills) (Comprehensive Game Dev Agent Skills)
*(Also referenced as **xKizumei/Gamedev-Playground** and **greg-althoff/gamedev-agent-skills**)*
* **What it is:** The definitive open-source collection of 80 portable AI agent skills (`SKILL.md` playbooks) covering all game development engines and core disciplines (globally installed at `~/.gemini/config/plugins/gamedev-skills/`).
* **Key Focus Areas:**
  * **`game-ui-ux` Skill:** Engine-neutral rules for game HUDs, menus, anchor containers, resolution scaling, safe areas, and event-driven HUDs.
  * **Engine Disciplines:** Game Feel (screen shake, hit-stop, squash/stretch), Level Design, Audio Design, Game AI, Performance Optimization.
  * **Web Game Frameworks:** Phaser, PixiJS, Three.js.
  * **Cross-Project Engine Support:** Godot 4 (powers `Chromix`), Roblox Luau (powers `Package-Panic`), Unity, and Unreal.

### [MengTo/Skills](https://github.com/MengTo/Skills)
* **What it is:** 195 portable AI agent skills and interaction design playbooks created by Meng To (globally installed at `~/.gemini/config/plugins/mengto-skills/`).
* **When AI should use it:**
  * Three.js 3D web environments, custom shaders, and camera control systems.
  * Polished tactile UI design, glassmorphic HUD elements, micro-interactions, and floating combat text.

### [saschb2b/skills](https://github.com/saschb2b/skills) (Game Design & Frameworks)
* **What it is:** Deep game design skill by Sascha Becker grounded in the MDA framework (Mechanics-Dynamics-Aesthetics), core loops, flow corridors, and concept bundles (globally installed at `~/.gemini/config/plugins/saschb2b-game-design/`).
* **When AI should use it:** Interface & UX review (`references/interface/menus-and-screens.md`), loop stack auditing, pacing curves, and avoiding dominant strategies.

### [openaigames/OpenAIGamesDesigner](https://github.com/openaigames/OpenAIGamesDesigner)
* **What it is:** 16 specialized playbooks for multi-engine game design (Phaser, Three.js, Godot, Unity) (globally installed at `~/.gemini/config/plugins/openaigames-designer/`).
* **When AI should use it:** Numerical stat curves, damage formulas, level design scaling, and prototype validation.

### [Thaelith/open-game-mechanics-dataset](https://github.com/Thaelith/open-game-mechanics-dataset)
* **What it is:** Machine-readable catalog across 26 disciplines detailing exact parameters, typical ranges, edge cases, and known implementation bugs (globally installed at `~/.gemini/config/plugins/open-game-mechanics/`).

### [patch-gg/pixelfx](https://github.com/patch-gg/pixelfx) (Procedural Pixel VFX)
* **What it is:** 244 code-driven procedural pixel effects, dual-buffer glow rendering, and transparent PNG sprite sheet export tools (globally installed at `~/.gemini/config/plugins/pixelfx/`).

---

## 2. Game UI/UX Design & Screen Architecture References

### [Game UI Database](https://gameuidatabase.com/)
* **What it is:** Searchable museum of thousands of video game UI screenshots, screen flows, HUD layouts, and menu designs across published games, curated by Edd Coates.
* **When AI should use it:**
  * Sourcing screen archetypes: Title Screen, Level Progression / World Map, Victory / Defeat dialogs, Settings modals, and Shop screens.
  * Inspecting casual/cozy hits (*Townscaper*, *Dorfromantik*, *Peggle*, *Monument Valley*, *Tiny Islands*) for soft, tactile UI cues.

### [islee23520/GameUIStyleGallery](https://github.com/islee23520/GameUIStyleGallery)
* **What it is:** Curated taxonomy and visual gallery of game UI styles, categorized by genre, era, aesthetic treatment, and visual hierarchy.
* **When AI should use it:**
  * Choosing cohesive font pairings, button borders, and modal backdrop treatments for new games.
  * Ensuring visual consistency between gameplay canvas and HTML/CSS overlay UI.

### [Godot-Stammtisch-Karlsruhe/godot-game-template](https://github.com/Godot-Stammtisch-Karlsruhe/godot-game-template) (`/ui`)
* **What it is:** Production-ready Godot 4 game template featuring an extensible `/ui` modular architecture.
* **When AI should use it:**
  * Referencing battle-tested UI screen-flow state machines (Title $\to$ Options $\to$ In-Game $\to$ Pause $\to$ Game Over).
  * Reusable implementations of audio settings (bus volume sliders), key remapping, display scaling, and safe-area margins.
  * Excellent reference for our Godot 4 sister project (`Chromix`).

### [FronkonGames/Awesome-Gamedev](https://github.com/FronkonGames/Awesome-Gamedev)
* **What it is:** Massive curated index of game dev tools, math formulas, typography, shaders, and UI/UX design libraries.

---

## 3. AI Asset Generation, Spritesheets & Game Studios

### [26medias/awesome-ai-repos](https://github.com/26medias/awesome-ai-repos) (`Gaming` Section)
* **What it is:** Curated mega-index of premier AI repositories with a dedicated **Gaming** category for AI-assisted development and procedural asset creation.
* **Key AI Gaming Tools Identified:**
  * **[skulitom/Pixelbolt](https://github.com/skulitom/Pixelbolt):** Zero-dependency toolkit that converts JSON recipes into animated pixel art, walk cycles, and sprite atlases via CLI or MCP server.
  * **[chongdashu/ai-game-spritesheets](https://github.com/chongdashu/ai-game-spritesheets):** Automated pipeline with prompt templates for generating consistent 2D game character spritesheets and walk cycles.
  * **[WhiteTowerAI/ohmygame](https://github.com/WhiteTowerAI/ohmygame):** Open-source AI game creation studio generating 2D/3D code, images, and models directly on a visual canvas.
  * **[Coding-Solo/godot-mcp](https://github.com/Coding-Solo/godot-mcp)** & **[hi-godot/godot-ai](https://github.com/hi-godot/godot-ai):** Model Context Protocol (MCP) servers enabling LLMs to build scenes, manage assets, and run debug loops directly in Godot.
  * **[CoplayDev/unity-mcp](https://github.com/CoplayDev/unity-mcp):** Unity MCP server bridging LLMs with the Unity Editor.

### [Lechcher/AI-Game-Studios](https://github.com/Lechcher/AI-Game-Studios)
* **What it is:** Directory tracking AI-native game studios, autonomous development workflows, and generative tooling for game design, narrative, and asset synthesis.
* **When AI should use it:** Keeping pace with modern multi-agent game creation paradigms and generative art pipelines.

### [SubmitGame/awesome-ai-game-dev-tools](https://github.com/SubmitGame/awesome-ai-game-dev-tools)
* **What it is:** Focused catalog of AI tools specifically for indie game developers: texture generators, sprite animators, procedural terrain, and voice synthesis.

### [SeeleAI/awesome-game-dev-ai](https://github.com/SeeleAI/awesome-game-dev-ai)
* **What it is:** Academic and practical overview of AI agents, behavior models, procedural content generation (PCG), and generative AI applied to interactive entertainment.

---

## 4. Architecture, Patterns & Comprehensive Curations

### [Compiler/Game-Programming-Patterns](https://github.com/Compiler/Game-Programming-Patterns)
* **What it is:** Code implementations and architectural dissections of Robert Nystrom's classic *Game Programming Patterns*.
* **When AI should use it:**
  * **State Pattern:** Clean screen transitions and player state machines.
  * **Command Pattern:** Decoupling input handling (touch/keyboard) from actor movement.
  * **Object Pool:** High-performance reuse of particles, projectiles, and floating score texts without garbage collection pauses.
  * **Spatial Partition:** Fast broad-phase collision detection for dense brick grids.

### [parthalon025/Game_Dev](https://github.com/parthalon025/Game_Dev)
* **What it is:** Deep reference catalog of game development algorithms, rendering techniques, physics math, and audio design.

### [Kavex/GameDev-Resources](https://github.com/Kavex/GameDev-Resources)
* **What it is:** Foundational awesome-list for CC0 assets, game math, and WebGL engine documentation.

---

## 5. Free Assets, 3D Models & Licensing Guidelines

* **[KenneyNL](https://github.com/KenneyNL)** — CC0 2D sprites, UI packs, 3D tiles, and audio clips with zero copyright friction.
* **[Adobe Mixamo](https://www.mixamo.com)** — Free 3D character auto-rigging and motion-captured animations (embed in `.glb`, commercial web games allowed).
* **[Epic Games Fab](https://www.fab.com)** — Unified 3D marketplace for low-poly/game-ready models and modular environments.
* **[ellisonleao/magictools](https://github.com/ellisonleao/magictools)** — Curated list of game art and level editors.
