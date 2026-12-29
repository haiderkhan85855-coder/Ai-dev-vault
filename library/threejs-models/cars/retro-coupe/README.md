# RETRO COUPE (80s wedge, silver/orange)
Separate folder per car (Haider 2026-12-29). Main part + har separate part original size mein yahan rakha hai. Push sirf Haider approval pe.

## Structure
- `RetroCoupeMain.html` — main car (Claude original build, Buddy optimized)
- `parts/RetroCoupeFrontHood.html` — front fascia/bumper/hood separate part, original size (Sonnet 5.6, front image se har detail measure karke)
- `parts/RetroCoupeFrontHoodOptimized.html` — same front optimized v2: 29,992 tris / 20 meshes (LED/mesh/indicator canvas textures; round-structure + bottom detailing restored — splitter fin bevel, duct/intake real bars, indicator reflector+smoked ribs, lamp dividers+clear lens, round tubes/band corners, screw slots), zero errors, original part unchanged. v1 was 19,056 tris
- `parts/RetroCoupeRear.html` — rear fascia/bumper/spoiler/diffuser/exhaust separate part, original size (Sonnet 5.6, rear image se har detail measure karke)
- `parts/RetroCoupeRearOptimized.html` — same rear optimized: 29,572 tris / 16 meshes (55,164 se cut; round structures + bottom detailing preserved — exhaust lathe, diffuser fins/vents, orange outline, tail-light segments; sirf flat-panel sweep/ribbon tessellation aur reflector spacing cut), zero errors, original part unchanged
- `reference/` — reference.png (original), front-only.png (front crop), rear-only.png (rear crop), detail-sheet.webp (front/rear/side/top ek frame)
- `screenshots/` — main optimized + front part screenshots

## Specs
- Size: 4.46 x 1.93 x 1.31 m, wheelbase 2.58 m (Claude measured from reference)
- Colors: silver #C4C8CC, orange #FF6A13, gloss black #0A0B0D, glass #111820 dark tinted
- Main: 46,072 tris / 25 draws (optimized from 312,154/1,223), zero errors. Look: budget pass, rear/side sculpting abhi pass nahi.
- Front/hood part: 686,424 geometry tris / 27 draws / 16 meshes, zero page errors. Detailing pass vs reference (3-section LED pixel bar centre 34x4 side 16x4, hood vents, orange pinstripe, mesh intake, brake ducts, L splitter fins), budget FAIL — game mein lagane se pehle tris cut lazmi.
- Rear part: 55,164 geometry tris / 16 meshes / 31 render calls incl. shadow (108,704 render tris), zero page/console errors. Detailing strong (tail-light band, plate recess, orange pinstripe/diffuser outline, mesh vents, fins, twin exhausts) lekin look pass nahi: deck/spoiler pale slab, red band reference se zyada bright/segmented, plate zyada light, exhausts bare chrome/protruding, orange outline moti, quarter shoulders boxy. Budget: sirf rear 55k, game se pehle cut lazmi.
- No text/badges/logos, no car name on rear.
- Sources: main = Claude original (Haider pasted 2026-12-29); front = Arena Sonnet 5.6 chat https://arena.ai/c/01a2c28d-6ee6-79bf-90bd-709eec65841c; rear = Arena Sonnet 5.6 chat https://arena.ai/c/01a2c29e-6d9b-71c5-9549-d6c3d503509a (Haider pasted code 2026-12-29)

## Status
Uploaded to Ai-dev-vault 2026-12-29 (Haider approved): main, front original+optimized v2, rear original+optimized, README. Reference/screenshots binary local staging mein hain (snapshot UTF-8 only). Not integrated in game. Agle parts (side/top) isi folder ke `parts/` mein aayenge.
