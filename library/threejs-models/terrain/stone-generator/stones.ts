import * as THREE from 'three';

/**
 * Reusable stone generator (Haider 2026-12-27, same pattern as the
 * canyon generator): procedural displaced-geometry stones, 6 types,
 * vertex colours + canvas grain normal map, instanced LOD field.
 *
 * Types: boulder, mossy (forest), strata (desert), pebble cluster,
 * flat slab, cracked rock.
 * LOD tris per stone: near ~320 (pebble cluster ~560), mid 80, far 20.
 * Field draws: one near pool per type in use + ONE shared mid pool +
 * ONE shared far pool (silhouette + instance tint), so a 4-type field
 * costs <= 6 draws however many stones it holds.
 */

export type StoneType = 'boulder' | 'mossy' | 'strata' | 'pebble' | 'slab' | 'cracked';
export const STONE_TYPES: StoneType[] =
  ['boulder', 'mossy', 'strata', 'pebble', 'slab', 'cracked'];

export interface StonePlacement {
  x: number; y: number; z: number;
  scale: number; // metres, roughly the stone radius
  ry?: number; tilt?: number;
  type: StoneType;
  tint?: number;
}

const clamp = THREE.MathUtils.clamp;

export function stoneHash(x: number, y: number, seed = 0): number {
  const v = Math.sin(x * 127.1 + y * 311.7 + seed * 74.7) * 43758.5453;
  return v - Math.floor(v);
}
export function stoneNoise(x: number, y: number, seed = 0): number {
  const xi = Math.floor(x); const yi = Math.floor(y);
  const xf = x - xi; const yf = y - yi;
  const u = xf * xf * (3 - 2 * xf); const v = yf * yf * (3 - 2 * yf);
  const a = stoneHash(xi, yi, seed); const b = stoneHash(xi + 1, yi, seed);
  const c = stoneHash(xi, yi + 1, seed); const d = stoneHash(xi + 1, yi + 1, seed);
  return a + (b - a) * u + (c - a) * v + (a - b - c + d) * u * v;
}
function seededRand(seed: number): () => number {
  let s = seed >>> 0;
  return () => {
    s = (Math.imul(s, 1664525) + 1013904223) >>> 0;
    return s / 4294967296;
  };
}

/** Weld duplicated vertices so displaced icosahedra shade smoothly. */
function weld(geo: THREE.BufferGeometry): THREE.BufferGeometry {
  const pos = geo.getAttribute('position');
  const map = new Map<string, number>();
  const verts: number[] = []; const idx: number[] = [];
  for (let i = 0; i < pos.count; i++) {
    const x = pos.getX(i); const y = pos.getY(i); const z = pos.getZ(i);
    const key = `${x.toFixed(4)},${y.toFixed(4)},${z.toFixed(4)}`;
    let id = map.get(key);
    if (id === undefined) {
      id = verts.length / 3;
      map.set(key, id);
      verts.push(x, y, z);
    }
    idx.push(id);
  }
  const out = new THREE.BufferGeometry();
  out.setAttribute('position', new THREE.Float32BufferAttribute(verts, 3));
  out.setIndex(idx);
  return out;
}

const PALETTES: Record<StoneType, { low: number; high: number; accent: number }> = {
  boulder: { low: 0x5d564c, high: 0x8d8474, accent: 0x6e6558 },
  mossy: { low: 0x4c524a, high: 0x7d8474, accent: 0x4a6b3a },
  strata: { low: 0x8a5f43, high: 0xc49a6e, accent: 0x9e4b2e },
  pebble: { low: 0x8a7a64, high: 0xcbb894, accent: 0xa8946e },
  slab: { low: 0x66605a, high: 0x9a9284, accent: 0x7a7264 },
  cracked: { low: 0x57504a, high: 0x8a8072, accent: 0x2e2a26 },
};
const STRATA_BANDS = [0x6e3528, 0x9e4b2e, 0xc06a3a, 0xd29b6a, 0xe0c29a]
  .map((c) => new THREE.Color(c));

function paintStone(geo: THREE.BufferGeometry, type: StoneType, seed: number): void {
  const pos = geo.getAttribute('position');
  geo.computeVertexNormals();
  const nor = geo.getAttribute('normal');
  const pal = PALETTES[type];
  const low = new THREE.Color(pal.low); const high = new THREE.Color(pal.high);
  const accent = new THREE.Color(pal.accent);
  const cols: number[] = [];
  const tmp = new THREE.Color();
  for (let i = 0; i < pos.count; i++) {
    const x = pos.getX(i); const y = pos.getY(i); const z = pos.getZ(i);
    const up = clamp(nor.getY(i), -1, 1);
    const grain = stoneNoise(x * 3.1 + seed, z * 3.1 + y * 2.2, seed);
    tmp.copy(low).lerp(high, clamp(0.25 + y * 0.55 + grain * 0.45, 0, 1));
    if (type === 'mossy') {
      // moss lives on top faces, patchy by noise, darker in crevices
      const moss = clamp((up - 0.25) * 1.6, 0, 1)
        * clamp(stoneNoise(x * 2.4, z * 2.4, seed + 9) * 1.7 - 0.35, 0, 1);
      tmp.lerp(accent, moss * 0.85);
      tmp.multiplyScalar(0.82 + 0.18 * clamp(up + 0.4, 0, 1));
    } else if (type === 'strata') {
      const phase = (y + 0.55 + 0.22 * stoneNoise(x * 1.8, z * 1.8, seed + 4)) * 2.6;
      const band = Math.abs(Math.floor(phase)) % STRATA_BANDS.length;
      tmp.copy(STRATA_BANDS[band]).multiplyScalar(0.82 + grain * 0.36);
    } else if (type === 'cracked') {
      // dark crack lines where a ridged noise field crosses zero
      const ridge = Math.abs(stoneNoise(x * 2.6 + seed, (y + z) * 2.6, seed + 6) - 0.5);
      const crack = clamp(1 - ridge * 14, 0, 1);
      tmp.lerp(accent, crack * 0.9);
    } else if (type === 'pebble') {
      tmp.lerp(accent, grain * 0.35);
    }
    // baked AO: underside + ground contact darkening
    tmp.multiplyScalar(0.72 + 0.28 * clamp((y + 0.6) / 1.2, 0, 1));
    cols.push(tmp.r, tmp.g, tmp.b);
  }
  geo.setAttribute('color', new THREE.Float32BufferAttribute(cols, 3));
  // planar-ish uv for the grain normal map
  const uvs: number[] = [];
  for (let i = 0; i < pos.count; i++) {
    uvs.push((pos.getX(i) + pos.getZ(i)) * 0.8, pos.getY(i) * 0.8);
  }
  geo.setAttribute('uv', new THREE.Float32BufferAttribute(uvs, 2));
}

/** One displaced stone geometry, unit radius, base sunk to y=-0.55. */
export function stoneGeometry(type: StoneType, seed: number, detail: number):
THREE.BufferGeometry {
  if (type === 'pebble') {
    // cluster of small rounded pebbles merged into one geometry
    const rand = seededRand(seed);
    const parts: THREE.BufferGeometry[] = [];
    const n = detail >= 2 ? 7 : detail === 1 ? 5 : 3;
    for (let k = 0; k < n; k++) {
      const r = 0.28 + rand() * 0.34;
      const g = weld(new THREE.IcosahedronGeometry(r, Math.max(0, detail - 1)));
      const p = g.getAttribute('position');
      for (let i = 0; i < p.count; i++) {
        const d = 1 + (stoneNoise(p.getX(i) * 4 + k * 7, p.getZ(i) * 4, seed) - 0.5) * 0.35;
        p.setXYZ(i, p.getX(i) * d, p.getY(i) * d * 0.72, p.getZ(i) * d);
      }
      const a = (k / n) * Math.PI * 2 + rand();
      const rad = k === 0 ? 0 : 0.45 + rand() * 0.5;
      g.translate(Math.cos(a) * rad, -0.18 + rand() * 0.1, Math.sin(a) * rad);
      parts.push(g);
    }
    return mergeGeos(parts, type, seed);
  }
  const geo = weld(new THREE.IcosahedronGeometry(1, detail));
  const pos = geo.getAttribute('position');
  const rand = seededRand(seed);
  const f1 = 1.5 + rand() * 1.3; const f2 = 2.1 + rand() * 1.5; const ph = rand() * 6.28;
  const squash = type === 'slab' ? 0.30 : type === 'boulder' ? 0.86 : 0.78;
  const stretch = type === 'slab' ? 1.35 : 1 + rand() * 0.25;
  for (let i = 0; i < pos.count; i++) {
    const x = pos.getX(i); const y = pos.getY(i); const z = pos.getZ(i);
    let d = 1
      + 0.20 * Math.sin(x * f1 + ph) * Math.cos(z * f2)
      + 0.13 * Math.sin(y * 3.1 + ph * 2)
      + (stoneNoise(x * 2.2 + seed, z * 2.2 + y, seed + 2) - 0.5) * 0.34;
    if (type === 'cracked') {
      const ridge = Math.abs(stoneNoise(x * 2.6 + seed, (y + z) * 2.6, seed + 6) - 0.5);
      d -= clamp(1 - ridge * 10, 0, 1) * 0.10; // crack grooves bite in
    }
    if (type === 'strata') {
      // ledged profile: radius steps with height bands
      d += Math.sin((y + 0.55) * 8.2 + ph) * 0.045;
    }
    pos.setXYZ(i, x * d * stretch, Math.max(y * d * squash, -0.55), z * d);
  }
  paintStone(geo, type, seed);
  geo.computeVertexNormals();
  geo.computeBoundingSphere();
  return geo;
}

function mergeGeos(parts: THREE.BufferGeometry[], type: StoneType, seed: number):
THREE.BufferGeometry {
  const pos: number[] = []; const idx: number[] = [];
  for (const g of parts) {
    const p = g.getAttribute('position');
    const base = pos.length / 3;
    for (let i = 0; i < p.count; i++) pos.push(p.getX(i), p.getY(i), p.getZ(i));
    const ix = g.getIndex();
    if (ix) for (let i = 0; i < ix.count; i++) idx.push(base + ix.getX(i));
    g.dispose();
  }
  const geo = new THREE.BufferGeometry();
  geo.setAttribute('position', new THREE.Float32BufferAttribute(pos, 3));
  geo.setIndex(idx);
  paintStone(geo, type, seed);
  geo.computeVertexNormals();
  geo.computeBoundingSphere();
  return geo;
}

/** Canvas grain normal map (normal-ish detail, shared by all stones). */
export function stoneNormalTexture(seed = 7): THREE.CanvasTexture {
  const S = 256;
  const canvas = document.createElement('canvas');
  canvas.width = S; canvas.height = S;
  const ctx = canvas.getContext('2d')!;
  const img = ctx.createImageData(S, S);
  const h = (x: number, y: number): number =>
    stoneNoise(x / 22, y / 22, seed) * 0.65 + stoneNoise(x / 6, y / 6, seed + 3) * 0.35;
  for (let y = 0; y < S; y++) {
    for (let x = 0; x < S; x++) {
      const dx = h((x + 1) % S, y) - h((x + S - 1) % S, y);
      const dy = h(x, (y + 1) % S) - h(x, (y + S - 1) % S);
      const inv = 1 / Math.hypot(dx * 2.2, dy * 2.2, 1);
      const o = (y * S + x) * 4;
      img.data[o] = (-dx * 2.2 * inv * 0.5 + 0.5) * 255;
      img.data[o + 1] = (-dy * 2.2 * inv * 0.5 + 0.5) * 255;
      img.data[o + 2] = inv * 255;
      img.data[o + 3] = 255;
    }
  }
  ctx.putImageData(img, 0, 0);
  const tex = new THREE.CanvasTexture(canvas);
  tex.wrapS = tex.wrapT = THREE.RepeatWrapping;
  return tex;
}

export function stoneMaterial(): THREE.MeshStandardMaterial {
  return new THREE.MeshStandardMaterial({
    vertexColors: true, roughness: 0.96, metalness: 0, flatShading: true,
    normalMap: stoneNormalTexture(), normalScale: new THREE.Vector2(0.55, 0.55),
    envMapIntensity: 0.3,
  });
}

export function stoneTris(geo: THREE.BufferGeometry): number {
  return Math.round((geo.getIndex()?.count ?? 0) / 3);
}

/**
 * Instanced LOD field over a placement list. Near stones (< nearDist)
 * use their type geometry; mid/far share one generic silhouette pool
 * each with per-instance tint. update() reassigns 4x/sec by distance.
 */
export class StoneField {
  public readonly group = new THREE.Group();
  public readonly info: Record<string, number> = {};
  private readonly items: StonePlacement[];
  private readonly nearPools = new Map<StoneType, THREE.InstancedMesh>();
  private readonly midPool: THREE.InstancedMesh;
  private readonly farPool: THREE.InstancedMesh;
  private readonly nearDist: number;
  private readonly maxDist: number;
  private timer = 0;
  private readonly levels: Int8Array;

  constructor(placements: StonePlacement[], opts: {
    seed?: number; nearDist?: number; maxDist?: number; castShadow?: boolean;
  } = {}) {
    const seed = opts.seed ?? 20261227;
    this.items = placements;
    this.nearDist = opts.nearDist ?? 95;
    this.maxDist = opts.maxDist ?? 460;
    this.levels = new Int8Array(placements.length).fill(-1);
    this.group.name = 'stone-field';
    const mat = stoneMaterial();
    const types = [...new Set(placements.map((p) => p.type))];
    types.forEach((type, ti) => {
      const cap = Math.max(1, placements.filter((p) => p.type === type).length);
      const mesh = new THREE.InstancedMesh(
        stoneGeometry(type, seed + ti * 131, 2), mat, cap);
      mesh.name = `stones-near-${type}`;
      mesh.count = 0; mesh.visible = false;
      mesh.castShadow = opts.castShadow ?? true;
      mesh.receiveShadow = true;
      mesh.frustumCulled = false;
      mesh.instanceMatrix.setUsage(THREE.DynamicDrawUsage);
      this.nearPools.set(type, mesh);
      this.group.add(mesh);
      this.info[`nearTris_${type}`] = stoneTris(mesh.geometry);
    });
    const mkShared = (detail: number, name: string): THREE.InstancedMesh => {
      const mesh = new THREE.InstancedMesh(
        stoneGeometry('boulder', seed + 999, detail), mat,
        Math.max(1, placements.length));
      mesh.name = name;
      mesh.count = 0; mesh.visible = false;
      mesh.receiveShadow = detail === 1;
      mesh.frustumCulled = false;
      mesh.instanceMatrix.setUsage(THREE.DynamicDrawUsage);
      this.group.add(mesh);
      return mesh;
    };
    this.midPool = mkShared(1, 'stones-mid');
    this.farPool = mkShared(0, 'stones-far');
    this.info.total = placements.length;
    this.info.midTris = stoneTris(this.midPool.geometry);
    this.info.farTris = stoneTris(this.farPool.geometry);
    for (const t of types) {
      this.info[`count_${t}`] = placements.filter((p) => p.type === t).length;
    }
  }

  /** Reassign LOD pools around (x,z); returns visible tris/draws. */
  public update(x: number, z: number, force = false): { tris: number; draws: number } {
    const now = performance.now();
    if (!force && now - this.timer < 250) {
      return { tris: this.info.visibleTris ?? 0, draws: this.info.visibleDraws ?? 0 };
    }
    this.timer = now;
    const m4 = new THREE.Matrix4();
    const q = new THREE.Quaternion();
    const e = new THREE.Euler();
    const pos = new THREE.Vector3();
    const scl = new THREE.Vector3();
    const col = new THREE.Color();
    const counts = new Map<THREE.InstancedMesh, number>();
    let nNear = 0; let nMid = 0; let nFar = 0;
    this.items.forEach((item, i) => {
      const d = Math.hypot(item.x - x, item.z - z);
      const prev = this.levels[i];
      let level: number;
      if (d > this.maxDist + (prev >= 0 ? 40 : 0)) level = -1;
      else if (d < this.nearDist + (prev === 0 ? 10 : 0)) level = 0;
      else if (d < 290 + (prev === 1 ? 15 : prev === 2 ? -15 : 0)) level = 1;
      else level = 2;
      this.levels[i] = level;
      if (level < 0) return;
      const pool = level === 0 ? this.nearPools.get(item.type)!
        : level === 1 ? this.midPool : this.farPool;
      const slot = counts.get(pool) ?? 0;
      counts.set(pool, slot + 1);
      e.set(item.tilt ?? 0, item.ry ?? 0, (item.tilt ?? 0) * 0.6);
      q.setFromEuler(e);
      pos.set(item.x, item.y, item.z);
      const sy = item.type === 'slab' ? item.scale : item.scale * 0.92;
      scl.set(item.scale, sy, item.scale);
      m4.compose(pos, q, scl);
      pool.setMatrixAt(slot, m4);
      // tint: type palette hint on shared pools, subtle variation near
      const base = item.tint ?? (level === 0 ? 0xffffff
        : item.type === 'strata' ? 0xd8b490
          : item.type === 'mossy' ? 0x9aa88e
            : item.type === 'pebble' ? 0xcbb894 : 0xb8b0a2);
      col.set(base).multiplyScalar(0.88 + stoneHash(item.x, item.z, 5) * 0.24);
      pool.setColorAt(slot, col);
      if (level === 0) nNear++; else if (level === 1) nMid++; else nFar++;
    });
    let tris = 0; let draws = 0;
    const all = [...this.nearPools.values(), this.midPool, this.farPool];
    for (const pool of all) {
      const n = counts.get(pool) ?? 0;
      pool.count = n;
      pool.visible = n > 0;
      if (n > 0) {
        pool.instanceMatrix.needsUpdate = true;
        if (pool.instanceColor) pool.instanceColor.needsUpdate = true;
        tris += n * stoneTris(pool.geometry);
        draws++;
      }
    }
    this.info.visibleTris = tris;
    this.info.visibleDraws = draws;
    this.info.near = nNear; this.info.mid = nMid; this.info.far = nFar;
    return { tris, draws };
  }

  public dispose(): void {
    for (const pool of [...this.nearPools.values(), this.midPool, this.farPool]) {
      pool.geometry.dispose();
    }
  }
}
