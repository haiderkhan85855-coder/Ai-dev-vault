# Browser-Games — Workspace, Tools & Asset Map

**Last verified:** 2026-11-19.  
**Verification status:** Initialized for browser game development.

---

## Environment and collaboration
| Item | Tool / version | Role in workflow | Status / evidence |
|---|---|---|---|
| Platform / Runtime | Modern Web Browser (HTML5 / WebGL / Web Audio) | Game runtime execution | Verified |
| Languages | HTML5, CSS3, JavaScript / TypeScript | Client game logic | Verified |
| Engines / Frameworks | Vanilla Canvas API / Phaser / Three.js (per game) | Rendering & physics | Planned per game |
| Dev Server | Node.js `npx serve` or Python `http.server` | Local asset serving & CORS | Verified |
| Coding AI | Antigravity AI Assistant | Code editing, asset sourcing, integration | Active |
| Knowledge Base | `Ai-dev-vault/projects/Browser-Games/` | Living docs & decisions | Active |

---

## Storage and navigation
| Item | Location or URL | Verification |
|---|---|---|
| Vault Project Root | `projects/Browser-Games/` | Verified |
| Games Directory | `projects/Browser-Games/games/` | Verified |
| Asset Resources | [Kavex/GameDev-Resources](https://github.com/Kavex/GameDev-Resources) | Verified online |
| 3D Animations & Rigging | [Adobe Mixamo](https://www.mixamo.com) | Verified online |
| 3D Models & Environments | [Epic Games Fab](https://www.fab.com) | Verified online |
| UI/Polish Guides | [MengTo/Skills](https://github.com/MengTo/Skills) | Reference |
| Curated Game Dev Repos | [GAME-DEV-REPOSITORIES.md](GAME-DEV-REPOSITORIES.md) | Verified index |

---

## How to reproduce the workflow
1. Create or open the game directory under `games/<game-name>/`.
2. Start a local HTTP server for testing assets (e.g. `npx serve .` or `python -m http.server 8000`).
3. Place newly confirmed assets in `games/<game-name>/assets/` under appropriate subfolders (`sprites/`, `audio/`, `ui/`).
4. Update game logic to load and render the assets.
5. Verify in browser.
