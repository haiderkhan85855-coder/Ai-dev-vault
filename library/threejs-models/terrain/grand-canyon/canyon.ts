import * as THREE from 'three';

/**
 * Reusable Grand Canyon generator (extracted from DesertWorld canyon v2,
 * Claude spec 2026-12-27). Swept cliff walls along any path sampler:
 * asymmetric sections (tall 20-30 m / low 6-14 m, occasional side swap),
 * terraced profile with irregular strata, LOD chunks
 * near ~11k / mid ~2.6k / far ~640 tris per 100 m chunk (both walls),
 * visible budget ~40k tris / <=8 draws incl. pool, collision boundary
 * line each side, pooled-water depth helper (28x16 m, 0.35 m centre).
 */

export interface CanyonSample { x: number; z: number; h: number; tx: number; tz: number }

export interface CanyonOptions {
  seed?: number;
  length: number; // arc metres
  chunkLen?: number; // default 100
  tallSide?: 1 | -1; // +1 = left of travel (offset along (tz,-tx))
  tallHeight?: [number, number]; // default [20, 30]
  lowHeight?: [number, number]; // default [6, 14]
  swapChance?: number; // per-section chance tall/low sides swap (0 = never)
  palette?: number[]; // strata colours low -> high
  poolArc?: number; // arc position of pool centre (walls widen there)
  taperEnds?: boolean; // walls grow from entrances
  material?: THREE.Material;
}

const PROFILE: Array<[number, number]> = [
  [3.0, -1.6], [4.0, 0], [5.2, 0.7], [6.0, 1.2], [7.0, 1.9], [8.0, 2.6],
  [9.0, 3.3], [10.0, 4.0], [10.25, 6.5], [10.4, 8.75], [10.5, 11.0],
  [11.8, 11.25], [13.0, 11.5], [13.2, 14.0], [13.35, 16.0], [13.5, 18.0],
  [12.5, 19.0], [14.2, 19.6], [16.0, 20.0], [16.35, 23.0], [16.7, 25.5],
  [17.0, 27.0], [18.5, 27.6], [20.0, 28.0], [25.0, 28.1], [32.0, 27.5],
  [38.0, 16.0], [45.0, -2.0],
]; // 28 rows: talus, 3 cliffs, ledges, overhang lip, rim, plateau, skirt
const NEAR_IDX = PROFILE.map((_, i) => i);
const MID_IDX = [0, 2, 4, 6, 7, 9, 10, 11, 12, 14, 15, 16, 18, 19, 21, 23, 27];
const FAR_IDX = [1, 4, 7, 10, 12, 15, 18, 23, 27];
const DEFAULT_PALETTE = [0x6e3528, 0x9e4b2e, 0xc06a3a, 0xd29b6a, 0xe0c29a];

const clamp = THREE.MathUtils.clamp;
const smoothstep = (a: number, b: number, x: number): number => {
  const t = clamp((x - a) / (b - a), 0, 1);
  return t * t * (3 - 2 * t);
};

export function canyonHash(x: number, y: number, seed = 0): number {
  const v = Math.sin(x * 127.1 + y * 311.7 + seed * 74.7) * 43758.5453;
  return v - Math.floor(v);
}
export function canyonNoise(x: number, y: number, seed = 0): number {
  const xi = Math.floor(x); const yi = Math.floor(y);
  const xf = x - xi; const yf = y - yi;
  const u = xf * xf * (3 - 2 * xf); const v = yf * yf * (3 - 2 * yf);
  const a = canyonHash(xi, yi, seed); const b = canyonHash(xi + 1, yi, seed);
  const c = canyonHash(xi, yi + 1, seed); const d = canyonHash(xi + 1, yi + 1, seed);
  return a + (b - a) * u + (c - a) * v + (a - b - c + d) * u * v;
}

/** Pool depth (m): 28x16 m hollow, 0 at entry -> 0.35 centre -> 0.
 *  s = along-track from pool centre, l = lateral. */
export function canyonPoolDepth(s: number, l: number): number {
  if (Math.abs(s) > 16 || Math.abs(l) > 11) return 0;
  const pts: Array<[number, number]> = [
    [-14, 0], [-9, 0.10], [-5, 0.22], [-2, 0.35], [2, 0.35], [5, 0.22], [9, 0.10], [14, 0],
  ];
  let centre = 0;
  for (let i = 0; i < pts.length - 1; i++) {
    if (s >= pts[i][0] && s <= pts[i + 1][0]) {
      const t = smoothstep(pts[i][0], pts[i + 1][0], s);
      centre = pts[i][1] + (pts[i + 1][1] - pts[i][1]) * t;
      break;
    }
  }
  const halfW = 8 + (canyonNoise(s / 7, 3.7, 5) - 0.5) * 3; // irregular edge
  const side = 1 - smoothstep(4, halfW, Math.abs(l)); // full depth central 8 m
  return centre * side;
}

interface Section { start: number; end: number; tallSide: number; tallH: number; lowH: number }

export class CanyonGenerator {
  public readonly group = new THREE.Group();
  public readonly info: Record<string, number> = {};
  private readonly sampleAt: (arcM: number) => CanyonSample;
  private readonly opts: Required<Omit<CanyonOptions, 'material' | 'poolArc'>>
    & { poolArc: number };
  private readonly sections: Section[] = [];
  private readonly chunks: Array<{ cx: number; cz: number; meshes: THREE.Mesh[]; level: number }> = [];
  private readonly palette: THREE.Color[];

  constructor(sampleAt: (arcM: number) => CanyonSample, options: CanyonOptions) {
    this.sampleAt = sampleAt;
    this.opts = {
      seed: options.seed ?? 20261227,
      length: options.length,
      chunkLen: options.chunkLen ?? 100,
      tallSide: options.tallSide ?? 1,
      tallHeight: options.tallHeight ?? [20, 30],
      lowHeight: options.lowHeight ?? [6, 14],
      swapChance: options.swapChance ?? 0.25,
      palette: options.palette ?? DEFAULT_PALETTE,
      poolArc: options.poolArc ?? -1e9,
      taperEnds: options.taperEnds ?? true,
    };
    this.palette = this.opts.palette.map((c) => new THREE.Color(c));
    this.group.name = 'grand-canyon';
    this.buildSections();
    const mat = options.material ?? new THREE.MeshStandardMaterial({
      vertexColors: true, roughness: 1, metalness: 0, envMapIntensity: 0.35,
    });
    const nChunks = Math.ceil(this.opts.length / this.opts.chunkLen);
    const lodTris = [0, 0, 0];
    for (let chunk = 0; chunk < nChunks; chunk++) {
      const geos = [
        this.chunkGeometry(chunk, 1, NEAR_IDX),
        this.chunkGeometry(chunk, 2.5, MID_IDX),
        this.chunkGeometry(chunk, 5, FAR_IDX),
      ];
      geos.forEach((g, i) => { lodTris[i] = Math.max(lodTris[i], (g.getIndex()?.count ?? 0) / 3); });
      const meshes = geos.map((geo, level) => {
        const mesh = new THREE.Mesh(geo, mat);
        mesh.name = `canyon-chunk-${chunk}-lod${level}`;
        mesh.castShadow = false;
        mesh.receiveShadow = true;
        mesh.visible = false;
        this.group.add(mesh);
        return mesh;
      });
      const centre = this.sampleAt(chunk * this.opts.chunkLen + this.opts.chunkLen / 2);
      this.chunks.push({ cx: centre.x, cz: centre.z, meshes, level: -1 });
    }
    this.info.chunks = nChunks;
    this.info.chunkNearTris = Math.round(lodTris[0]);
    this.info.chunkMidTris = Math.round(lodTris[1]);
    this.info.chunkFarTris = Math.round(lodTris[2]);
    this.info.sections = this.sections.length;
    this.info.swaps = this.sections.filter((s) => s.tallSide !== this.opts.tallSide).length;
  }

  private buildSections(): void {
    let randState = this.opts.seed >>> 0;
    const rand = (): number => {
      randState = (Math.imul(randState, 1664525) + 1013904223) >>> 0;
      return randState / 4294967296;
    };
    let arc = 0;
    while (arc < this.opts.length) {
      const len = 90 + rand() * 55;
      const swap = this.sections.length > 0 && rand() < this.opts.swapChance;
      const prev = this.sections[this.sections.length - 1];
      this.sections.push({
        start: arc, end: Math.min(this.opts.length, arc + len),
        tallSide: swap && prev ? -prev.tallSide : this.opts.tallSide,
        tallH: this.opts.tallHeight[0] + rand() * (this.opts.tallHeight[1] - this.opts.tallHeight[0]),
        lowH: this.opts.lowHeight[0] + rand() * (this.opts.lowHeight[1] - this.opts.lowHeight[0]),
      });
      arc += len;
    }
  }

  /** Rim height (m) for a side at arc, blended across section swaps. */
  public rimHeight(side: number, arcM: number): number {
    const taper = this.opts.taperEnds
      ? 0.2 + 0.8 * smoothstep(0, 70, arcM) * smoothstep(this.opts.length, this.opts.length - 70, arcM)
      : 1;
    let h = 0; let wSum = 0;
    for (const sec of this.sections) {
      const d = arcM < sec.start ? sec.start - arcM : arcM > sec.end ? arcM - sec.end : 0;
      const w = Math.exp(-(d * d) / (2 * 16 * 16)); // 25 m blend across swaps
      h += w * (side === sec.tallSide ? sec.tallH : sec.lowH);
      wSum += w;
    }
    return (h / Math.max(1e-6, wSum)) * taper;
  }

  private poolWiden(arcM: number): number {
    const d = (arcM - this.opts.poolArc) / 30;
    return 4.6 * Math.exp(-d * d);
  }

  private cliffColour(hNorm: number, band: number): THREE.Color {
    const t = clamp(hNorm, 0, 1) * (this.palette.length - 1);
    const i = Math.min(this.palette.length - 2, Math.floor(t));
    const c = this.palette[i].clone().lerp(this.palette[i + 1], t - i);
    const bandTint = 0.88 + canyonHash(band, 7.7, this.opts.seed) * 0.24;
    return c.multiplyScalar(bandTint);
  }

  private chunkGeometry(chunk: number, spacing: number, profileIdx: number[]): THREE.BufferGeometry {
    const chunkLen = this.opts.chunkLen;
    const stations = Math.round(chunkLen / spacing) + 1;
    const pos: number[] = []; const col: number[] = []; const uv: number[] = []; const idx: number[] = [];
    for (const side of [-1, 1]) {
      for (let seg = 0; seg < profileIdx.length - 1; seg++) {
        const rowA = profileIdx[seg]; const rowB = profileIdx[seg + 1];
        const base = pos.length / 3;
        for (let i = 0; i < stations; i++) {
          const arcM = chunk * chunkLen + i * spacing;
          const sm = this.sampleAt(clamp(arcM, 0, this.opts.length));
          const rx = sm.tz; const rz = -sm.tx;
          const rim = this.rimHeight(side, arcM);
          const heightScale = rim / 28;
          const widen = this.poolWiden(arcM);
          const low = rim < 14;
          // irregular strata thickness, thicker on the low wall
          const thickness = (1.1 + 2.2 * canyonNoise(arcM / 90, side * 5.1, 32))
            * (low ? 1.9 : 1);
          for (const rowIdx of [rowA, rowB]) {
            const [out0, h0] = PROFILE[rowIdx];
            const amp = h0 < 0 ? 0.10 : h0 < 4 ? 0.40 : h0 < 20 ? 1.30 : 0.85;
            const disp = amp * (
              (canyonNoise(arcM / 15, h0 / 15 + side * 11, 33) - 0.5) * 2.5
              + (canyonNoise(arcM / 4, h0 / 4 + side * 17, 34) - 0.5) * 1.15
              + (canyonNoise(arcM / 1.3, h0 / 1.3 + side * 23, 35) - 0.5) * 0.38);
            const phase = (h0 + 1.1 * canyonNoise(arcM / 35, side * 9.2, 36)) / thickness;
            const band = Math.floor(phase);
            const recess = 0.62 * smoothstep(0.72, 1, phase - band)
              * (h0 > 4 && h0 < 27 ? 1 : 0.3) * (low ? 0.45 : 1);
            const ledgeVar = (rowIdx === 11 || rowIdx === 12 || rowIdx === 16 || rowIdx === 17)
              ? (canyonNoise(arcM / 55, rowIdx * 1.7 + side * 3, 37) - 0.5) * (low ? 2.6 : 1.8) : 0;
            let out = out0 + disp + ledgeVar - recess
              + widen * (1 - clamp(h0, 0, 28) / 28 * 0.55);
            out = Math.max(out, rowIdx === 0 ? 2.6 : 3.4);
            const waver = h0 > 0 && h0 < 27
              ? (canyonNoise(arcM / 22, rowIdx * 2.1 + side * 13, 38) - 0.5) * 0.55 : 0;
            const y = sm.h - 0.35 + h0 * heightScale + waver;
            if (spacing <= 1 && rowIdx === 23 && arcM >= 70 && arcM <= this.opts.length - 70) {
              const key = side === this.opts.tallSide ? 'tallRim' : 'lowRim';
              const rimActual = y - sm.h;
              const lo = this.info[`${key}MinM`]; const hi = this.info[`${key}MaxM`];
              this.info[`${key}MinM`] = lo === undefined ? rimActual : Math.min(lo, rimActual);
              this.info[`${key}MaxM`] = hi === undefined ? rimActual : Math.max(hi, rimActual);
            }
            pos.push(sm.x + rx * side * out, y, sm.z + rz * side * out);
            const c = this.cliffColour(clamp((h0 * heightScale) / 28, 0, 1), band);
            const tintVar = 0.86 + canyonNoise(arcM / 9, h0 / 6 + side * 4, 39) * 0.28;
            col.push(c.r * tintVar, c.g * tintVar, c.b * tintVar);
            uv.push(arcM / 4, (h0 + out0 * 0.4) / 4);
          }
        }
        for (let i = 0; i < stations - 1; i++) {
          const a = base + i * 2; const b = a + 2; const c2 = a + 1; const d = a + 3;
          if (side > 0) idx.push(a, b, c2, b, d, c2);
          else idx.push(a, c2, b, b, c2, d);
        }
      }
    }
    const geo = new THREE.BufferGeometry();
    geo.setAttribute('position', new THREE.Float32BufferAttribute(pos, 3));
    geo.setAttribute('color', new THREE.Float32BufferAttribute(col, 3));
    geo.setAttribute('uv', new THREE.Float32BufferAttribute(uv, 2));
    geo.setIndex(idx);
    geo.computeVertexNormals();
    geo.computeBoundingSphere();
    return geo;
  }

  /** LOD by distance with hysteresis; returns visible wall triangles. */
  public updateLod(x: number, z: number, forceLevel?: number): number {
    let visibleTris = 0; let draws = 0;
    for (const chunk of this.chunks) {
      const d = Math.hypot(chunk.cx - x, chunk.cz - z);
      if (forceLevel === undefined && d > 560) {
        chunk.meshes.forEach((m) => { m.visible = false; });
        chunk.level = -1;
        continue;
      }
      const nearT = chunk.level === 0 ? 130 : 120;
      const midT = chunk.level === 1 ? 290 : chunk.level === 2 ? 270 : 280;
      const level = forceLevel ?? (d < nearT ? 0 : d < midT ? 1 : 2);
      chunk.level = level;
      chunk.meshes.forEach((m, i) => { m.visible = i === level; });
      visibleTris += (chunk.meshes[level].geometry.getIndex()?.count ?? 0) / 3;
      draws++;
    }
    this.info.wallsVisibleTris = Math.round(visibleTris);
    this.info.wallDraws = draws;
    return visibleTris;
  }

  /** Collision boundary points for one side, partway up the talus. */
  public boundaryPoints(side: number, stepM = 2): Array<{ x: number; z: number }> {
    const pts: Array<{ x: number; z: number }> = [];
    for (let arcM = 0; arcM <= this.opts.length; arcM += stepM) {
      const sm = this.sampleAt(arcM);
      const taper = this.opts.taperEnds
        ? 0.2 + 0.8 * smoothstep(0, 70, arcM)
          * smoothstep(this.opts.length, this.opts.length - 70, arcM) : 1;
      const out = 7.4 + this.poolWiden(arcM) * 0.55 + (1 - taper) * 4;
      pts.push({ x: sm.x + sm.tz * side * out, z: sm.z - sm.tx * side * out });
    }
    return pts;
  }

  public dispose(): void {
    for (const chunk of this.chunks) {
      for (const m of chunk.meshes) m.geometry.dispose();
    }
  }
}
