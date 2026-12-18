# Pixora — Blueprint

```mermaid
flowchart LR
  A[Outreach email with unique pixel] --> B[Prospect opens, images load]
  B --> C[t.php 1x1 GIF + log open]
  C --> D[(Private dir outside web root: pixels/opens/state)]
  E[Gmail Sent] --> F[Sync cron */5 registers pixels, verifies send time]
  F --> D
  G[Alert cron */10] --> F
  D --> H[stats.php private dashboard: Emails / Activity / Locations]
  I[Login key + session + per-IP lockout] --> H
  J[Encrypted Gmail credentials + secret.key 600/700] --> F
```

## Phases
1. Tracking core — done, in production.
2. Security hardening — done 2026-12-10..13, verified live.
3. Premium dashboard — done 2026-12-14, visual verdict unresolved.
4. Deep audit — external layers done; file-level pass pending.
5. Portability — ZIP + install guide delivered 2026-12-18.
6. Date preset picker (Yesterday) — requested 2026-12-18, not implemented.
