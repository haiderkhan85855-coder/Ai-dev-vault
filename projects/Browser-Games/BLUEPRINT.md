# Browser-Games — Visual Blueprint

**Last updated:** 2026-11-19.

```mermaid
flowchart TD
    subgraph Hub ["Browser-Games Hub"]
        KB["Knowledge Base & Decisions\n(MASTER / DECISIONS / ROADMAP)"]
        Catalogs["Asset Catalogs\n(Kavex/GameDev-Resources, Kenney, etc.)"]
    end

    subgraph Workflow ["Asset Integration Pipeline"]
        A1["1. Identify Missing Assets\n(Sprites, SFX, UI)"]
        A2["2. Search Permissive Sources\n(CC0 / Public Domain)"]
        A3["3. Propose to Owner\n(Links, previews, style)"]
        A4{"Owner Confirmation"}
        A5["4. Download & Place in game/assets/"]
        A6["5. Update Code & Canvas/Audio Loop"]
        A7["6. In-Browser Verification"]
    end

    subgraph Games ["games/ Directory"]
        G1["games/game-1/\n(index.html, js, assets/)"]
        G2["games/game-2/\n(index.html, js, assets/)"]
        GN["games/..."]
    end

    KB --> Workflow
    Catalogs --> A2
    A1 --> A2 --> A3 --> A4
    A4 -- Approved --> A5 --> A6 --> A7
    A4 -- Rejected/Adjust --> A2
    A5 --> Games
```

---

## Phases & Deliverables
1. **Scaffolding:** Directory layout, documentation standards, and asset pipeline protocol.
2. **Sourcing & Confirmation:** Iterative matching of visual style and audio theme per game.
3. **Execution:** Asset integration, testing, and performance profiling.
