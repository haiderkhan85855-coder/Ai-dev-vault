# RETRO COUPE (80s wedge, silver/orange)
Separate folder per car (Haider 2026-12-29). Main part + har separate part original size mein yahan rakha hai. Push sirf Haider approval pe.

## Structure
- `RetroCoupeMain.html` — main car (Claude original build, Buddy optimized)
- `parts/RetroCoupeFrontHood.html` — front fascia/bumper/hood separate part, original size (Sonnet 5.6, front image se har detail measure karke)
- `parts/RetroCoupeFrontHoodOptimized.html` — same front optimized v2: 29,992 tris / 20 meshes (LED/mesh/indicator canvas textures; round-structure + bottom detailing restored — splitter fin bevel, duct/intake real bars, indicator reflector+smoked ribs, lamp dividers+clear lens, round tubes/band corners, screw slots), zero errors, original part unchanged. v1 was 19,056 tris
- `parts/RetroCoupeRear.html` — rear fascia/bumper/spoiler/diffuser/exhaust separate part, original size (Sonnet 5.6, rear image se har detail measure karke)
- `parts/RetroCoupeRearOptimized.html` — same rear optimized: 30,428 tris / 16 meshes, tail lights fitted glowing continuous red strip (55,164 se cut; round structures + bottom detailing preserved — exhaust lathe, diffuser fins/vents, orange outline, tail-light segments; sirf flat-panel sweep/ribbon tessellation aur reflector spacing cut), zero errors, original part unchanged
- `parts/RetroCoupeSpoiler.html` — separate rear spoiler/ducktail wing part: 1.50 m wide, 3,664 tris / 6 meshes, end plates, supports, mounting feet, orange lip line, glowing third brake strip, zero errors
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

## Sides part (Sonnet, 2026-12-29)
- `parts/RetroCoupeSides.html` — left+right side panels/bumpers/skirts/intakes/louvers/arches, mirrored, full car assembly. 28,516 bytes.
- Measured: 597,544 geometry tris / 40 merged meshes, zero page/console errors (headless, local Three.js r160 route).
- Budget fail: white turbofan wheel discs ~97,496 tris each. Optimize preserving round/bottom detailing before game use; keep original for high-end LOD.

## Merged complete car (2026-12-29, duplicate-fix pass)
- `RetroCoupeMerged.html` — ONE single-code car. Duplicate geometry removed: sides hood top strip, front/rear faces, rear deck strip, hood vents/seams, front/rear bumper returns, front/rear orange stripe segments, front clip cowl shelf; sides body triangle-cut where front clip attaches (nose/fender zone), rear clip side tip trimmed. Front clip width matched to body 1.80 m, depth stretched, fitted cowl panel hood->windshield; rear clip face at 2.08 m; spoiler scaled down/lowered; one silver paint across parts.
- Measured headless (local Three.js route): ~124,369 tris / 78 meshes / 143 render calls incl. shadow, zero page/console errors. Car bbox 4.19 x 1.28 x 2.11 m incl. mirrors (body width 1.80 m).
- Screenshots: screenshots/merged-{front,rear,left,right,front34,rear34,top}.png. View buttons + ?view= param in file.
- Remaining weaknesses: panel-gap seams at front fender/rear quarter, small rear-quarter fin, spoiler end plates still large, paint pale silver, exhaust tips protrude. High-end LOD candidate; low-end LOD still needed. NOT pushed, NOT integrated in game.

## Claude complete car (2026-12-29 night)
- `RetroCoupeComplete.html` (68,029 B) — Claude-built single-code complete car from all part files. Verified headless: ~253,630 render tris/frame incl. shadow (~126,815 geometry), 22 draws/frame, zero errors. Duplicate hood/rear GONE, one hood one rear.
- Screenshots: screenshots/retro-complete-{front34,rear34,front,rear,left,right,top}.png
- Weaknesses: front lower open see-through gap under bumper/splitter floating, tail lights pale pink washed, side glass pale/interior visible, spoiler pale. NOT pushed, NOT integrated.

## Claude polished complete car (2026-12-30)
- `RetroCoupeComplete.html` (68,788 B) — Claude polish pass: front lower chunk/bumper face joined to body (face continues to lower lip, orange lip wraps into side valance, no open gap), rounded plan curve, seamless skin normals, smoothed hoodline — joint dents reduced.
- Verified headless (local Three.js route-intercept, saved file unchanged): zero page/console errors. Screenshots: screenshots/retro-polished-{front,front34,left}.png
- Remaining: black splitter tray still visible under centre front, side glass pale/interior visible, paint pale silver. NOT pushed, NOT integrated.

## Claude surgical redo (2026-12-30)
- `RetroCoupeComplete.html` (68,058 B) — surgical redo after Haider rejected the polish pass (detailing changed). Diff vs original Claude complete car is only 28 lines: lower front chunk joined to body at measured points (dark lower panel extended to splitter, black/orange lower panels seated flush offset 0.012/0.032 -> 0.003/0.002, bumper bottom flattened to one measured line, splitter screws moved inboard +-246 -> +-182 so bolts sit under tray both sides). No other detailing touched.
- Verified headless (local Three.js route-intercept, saved file unchanged): zero page/console errors. Screenshots: screenshots/retro-surgical-{front,front34,left}.png — LED pixel bar, hood vents, orange pinstripe, indicators, splitter fins, louvered quarter window, side scoop, turbofan wheels, spoiler all intact.
- Remaining: hood centre highlight uneven, side glass pale/interior visible, paint pale silver, small black tray under centre front. NOT pushed, NOT integrated.

## WEDGE — in game (2026-12-30, Haider approved)
- Car name **WEDGE**, price **9,000,000**, silver base (Heritage Silver default).
- `RetroCoupeComplete.html` (73,675 B) — Claude complete color design: 9 premium paint presets (Heritage Silver, Midnight Sapphire, British Racing Green, Rosso Corsa, Pearl Ivory, Stealth Graphite, Sunset Copper, Arctic Pearl, Royal Amethyst), body+accent+roof/lower+wheels+glass change together, geometry/detailing unchanged.
- Integrated in ORVANA game garage/race: own 80s-turbo engine sound + own orange nitro, flat tyre rubber removed (original rims kept), game A-level tyre (Base Steel) default grip. Build clean, zero errors headless.
