# Grand Canyon — reusable canyon generator

Procedural swept-cliff canyon for Three.js racing maps. Extracted from
ORVANA Desert canyon v2 (Claude spec 2026-12-27), generalized 2026-12-27.

## Files
- `Canyon.html` — standalone showcase (400 m: straight, bend, narrow,
  pool hollow). Seed / palette / pool / LOD buttons, HUD tris/draws/FPS.
  Needs internet for Three.js CDN.
- `canyon.ts` — TypeScript module used by ORVANA (`src/canyon.ts`).

## Spec
- Sections 90-145 m, asymmetric: tall wall 20-30 m, low wall 6-14 m,
  occasional side swap (swapChance, blended over ~25 m). Terraced
  profile: talus, 3 cliffs, ledges, overhang lip, rim, plateau, skirt.
- Irregular strata: thickness noise, recessed bands, palette low->high
  (rust #9E4B2E, orange #C06A3A, tan #D29B6A, cream #E0C29A, dark #6E3528).
- LOD chunks 100 m both walls: near ~11k tris (1 m spacing, 28 profile
  rows), mid ~2.6k (2.5 m, 17 rows), far ~640 (5 m, 9 rows).
  Visible budget ~40k tris / <=8 draws incl. pool. No wall shadow cast.
- Collision: `boundaryPoints(side)` line partway up the talus.
- Pool: 28x16 m hollow, depth 0 -> 0.35 m centre -> 0
  (`canyonPoolDepth(s, l)`), walls widen at pool arc.

## API (canyon.ts)
```ts
import { CanyonGenerator, canyonPoolDepth } from './canyon';
const canyon = new CanyonGenerator(sampleAtArc, {
  seed, length: 500, tallSide: 1, tallHeight: [21, 30],
  lowHeight: [7, 9], swapChance: 0, poolArc: 380, material,
});
scene.add(canyon.group);
canyon.updateLod(playerX, playerZ); // per frame / camera move
canyon.boundaryPoints(-1); canyon.boundaryPoints(1); // collision
canyon.info; // chunkNearTris/Mid/Far, wallsVisibleTris, rim heights
```
`sampleAtArc(arcM)` returns `{x, z, h, tx, tz}` along the track.

## Provenance
ORVANA Desert DUNE RAID canyon, Claude pinpoint spec 2026-12-27.
Desert integration: left tall 21-30 m, right low 7-9 m (~4 cars),
no swaps. Staged locally, library push pending Haider approval.
