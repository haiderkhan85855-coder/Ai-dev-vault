# LevelledUp — Blueprint

```mermaid
flowchart LR
  B[Player browser] --> P[PHP gaming pages + shared shell]
  P --> A[Account / profile API]
  P --> X[XP session API]
  A --> F[Firebase Auth + permitted profile data]
  X --> S[Server-side ranking store]
  S --> C[Generated leaderboard cache]
  C --> P
  W[Approved cron worker] -. later, optional .-> F
  WP[WordPress editorial CMS] --> D[Content delivery adapter]
```

Principles: verify Firebase tokens server-side; never trust client UID/XP/rank; keep server ranking store/cache outside public paths; avoid Firebase reads for every leaderboard view; keep WordPress editorial and gaming logically separate until routing is designed.

Known local source areas: `app/`, `public/`, `firebase/`, `data/`, `tests/`, `tools/`, `docs/`. Runtime `storage/` and generated `dist/` must not be blindly committed or public.