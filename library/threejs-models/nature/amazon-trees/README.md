# Amazon Trees — 12 Rainforest Varieties
- File: `Amazon.html` (standalone, Three.js CDN only)
- Varieties: Kapok, Broadleaf, Palm, FernTree, Banana, Monstera, Bamboo, VineTree, Mangrove, Sapling, Snag, Flowering
- LOD tris near/mid/far: near 872-1,200, mid 212-276, far 12 (all 36 LOD meshes geometry-checked)
- Demo verified by builder: jungle wall 608 instances 147,960 tris / 42 draws; specimen row 30,300 / 20; zero console errors
- API: `AmazonFlora.createKapok()` etc. return shared geometry/materials + group; use InstancedMesh with near/mid/far for maps; shader wind sway
- Source: Codex desktop (Astra 6.3, Extra High) 2026-12-27 from Buddy prompt
- In game: ORVANA Forest Amazon-density integration (2026-12-27)
