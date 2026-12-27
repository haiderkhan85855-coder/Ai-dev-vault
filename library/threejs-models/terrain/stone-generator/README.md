# Stone Generator (procedural, Three.js)

Reusable seeded stone generator built for ORVANA (2026-12-27), staged locally — not yet pushed.

## Files
- `Stones.html` — standalone showcase (Three.js CDN importmap): hero row of all 6 types,
  260-stone instanced field, seed button, HUD with per-type tri counts. Open in Chrome.
- `stones.ts` — source module used by the game.

## Types
boulder · mossy (forest rock, moss top/crevices) · strata (desert banded rock) ·
pebble (cluster of small stones) · slab (flat) · cracked (dark fissure lines + groove).

## How it works
- Displaced icosahedron geometry, seeded hash noise, flat-shaded facets,
  vertex colours (palette per type, baked AO underside), canvas grain normal map.
- LOD: near 180 tris (pebble cluster 560) / mid 80 / far 20.
- `StoneField` instancing: near pool per type + one shared mid + one shared far
  silhouette with instance tint = 7 draws for a whole field, distance-switched
  with hysteresis (near <95 m, cull >460 m).

## Placement rules used in ORVANA
- Forest: only beside trees, >8 m setback from road edge, 240 stones, collision on large.
- Desert: canyon talus + scattered >8 m from road/shoulder, 540 stones, bury 15–35%,
  clusters, collision on large. No roadside stones, no bridge-edge stones.

## API
`stoneGeometry(type, seed, detail)`, `stoneMaterial()`, `new StoneField(placements)`,
`field.update(cameraPos)`, `field.info()` → visible tris/draws/near/mid/far counts.
