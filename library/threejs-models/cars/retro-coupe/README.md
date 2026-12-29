# RETRO COUPE (80s wedge, silver/orange) — STAGED, NOT PUSHED
Separate folder per car (Haider 2026-12-29). Main part + har separate part original size mein yahan rakha hai. Push sirf Haider approval pe.

## Structure
- `RetroCoupeMain.html` — main car (Claude original build, Buddy optimized)
- `parts/RetroCoupeFrontHood.html` — front fascia/bumper/hood separate part, original size (Sonnet 5.6, front image se har detail measure karke)
- `reference/` — reference.png (original), front-only.png (front crop), detail-sheet.webp (front/rear/side/top ek frame)
- `screenshots/` — main optimized + front part screenshots

## Specs
- Size: 4.46 x 1.93 x 1.31 m, wheelbase 2.58 m (Claude measured from reference)
- Colors: silver #C4C8CC, orange #FF6A13, gloss black #0A0B0D, glass #111820 dark tinted
- Main: 46,072 tris / 25 draws (optimized from 312,154/1,223), zero errors. Look: budget pass, rear/side sculpting abhi pass nahi.
- Front/hood part: 686,424 geometry tris / 27 draws / 16 meshes, zero page errors. Detailing pass vs reference (3-section LED pixel bar centre 34x4 side 16x4, hood vents, orange pinstripe, mesh intake, brake ducts, L splitter fins), budget FAIL — game mein lagane se pehle tris cut lazmi.
- No text/badges/logos, no car name on rear.
- Sources: main = Claude original (Haider pasted 2026-12-29); front = Arena Sonnet 5.6 chat https://arena.ai/c/01a2c28d-6ee6-79bf-90bd-709eec65841c

## Status
Staged local only 2026-12-29. Not pushed, not integrated in game. Agle parts (rear/side/top) isi folder ke `parts/` mein aayenge.
