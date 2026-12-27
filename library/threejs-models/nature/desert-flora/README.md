# Desert Flora — 8 Desert Varieties
- File: `Desert.html` (standalone, Three.js CDN only, all geometry/textures procedural)
- Varieties: Tall date palm, Young date palm, Giant saguaro, Barrel cactus, Prickly pear, Umbrella acacia, Dry bush, Desert grass + flowering shrub
- LOD tris near/mid/far: near 984-1,200, mid 252-288, far 12 (all 24 LOD meshes geometry/index/ground-contact checked by builder)
- Per variety near/mid/far: DatePalm 1076/264/12, YoungPalm 1076/264/12, Saguaro 984/260/12, Barrel 1144/256/12, PricklyPear 1200/270/12, Acacia 1008/256/12, DryBush 988/288/12, DesertGrass 1056/252/12
- Demo verified by builder: golden-hour desert road 406 instanced plants, 55,084 scene tris / 31 draws at 1280x720, zero console errors/warnings
- API: `DesertFlora.createDatePalm()` etc. return fresh group + shared nearGeometry/midGeometry/farGeometry/materials; batch transforms by variety+LOD in InstancedMesh; `DesertFlora.bakeFar(renderer)` once for distant silhouettes; `DesertFlora.setTime(seconds)` per frame for phase-offset wind
- Source: Codex desktop (Astra 6.3, Extra High) 2026-12-27 from Buddy prompt (clipboard)
- In game: ORVANA Desert integration (2026-12-27)
- Status: staged locally, library push pending (after RALLY DASH approval)
