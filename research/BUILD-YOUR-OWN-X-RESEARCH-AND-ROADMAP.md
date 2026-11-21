# Build Your Own X — Curated Systems & Game Dev Guide

> **Upstream Repository:** [codecrafters-io/build-your-own-x](https://github.com/codecrafters-io/build-your-own-x)  
> **Core Tenet:** *"What I cannot create, I do not understand."* — Richard Feynman  
> **Added to Vault:** 2026-11-21  

---

## 1. Overview & Purpose
`build-your-own-x` is a community-curated collection of step-by-step guides, walkthroughs, and tutorials for reconstructing standard computer systems, developer tools, game engines, and graphics pipelines from scratch.

This guide extracts and organizes the most critical categories for **game systems engineering, rendering, procedural generation, and foundational infrastructure**.

---

## 2. Priority Tracks for Game Developers & Systems Engineers

### Track A: 3D Graphics, Shaders & Renderers
Learn the math and rendering pipelines that commercial engines (Unity, Unreal) abstract away:
* **Software Rasterizer:** Implement camera matrices, frustum culling, vertex transformation, barycentric coordinates, triangle rasterization, and z-buffering.
* **Raytracer / Path Tracer:** Implement ray generation, sphere/mesh ray intersections, diffuse/specular reflection (Lambertian & Blinn-Phong), shadow rays, and recursive ray bounces.
* **Voxel Engine & Chunking:** Learn 3D noise (Simplex/Perlin), heightmap conversion, greedy meshing algorithms to reduce polygon count, and chunk streaming in background threads.

### Track B: Physics Engines & Simulation
Understand collision detection and rigid-body mechanics:
* **Broad Phase:** Spatial partitioning (Octrees, BVH, Grid hashing) to avoid $O(n^2)$ collision checks.
* **Narrow Phase:** SAT (Separating Axis Theorem), GJK (Gilbert-Johnson-Keerthi), and EPA algorithms.
* **Resolution & Solvers:** Impulse-based collision resolution, friction cones, restitution, and positional correction to prevent clipping/tunneling.

### Track C: Memory & Core Systems
* **Custom Memory Allocator:** Learn fixed-block pools, arena/linear allocators, and stack allocators to eliminate GC (Garbage Collection) pauses in C# and C++.
* **Entity Component System (ECS):** Data-oriented design, contiguous memory layout for components, cache locality, and parallel job systems.

---

## 3. Recommended Implementation Roadmap

| Phase | Milestone | Core Objective | Key Concepts Learned |
| :--- | :--- | :--- | :--- |
| **Phase 1** | **Raytracer in a Weekend** | Render a static 3D scene with spheres & lighting using pure code | Vectors, ray-object intersections, normal calculations, shading |
| **Phase 2** | **2D/3D Physics Solver** | Build rigid body collision detection & response | AABB, impulse resolution, delta-time integration |
| **Phase 3** | **Procedural Mesh Generator** | Generate custom terrain meshes from 2D/3D noise in code | Vertex buffers, index buffers, UV mapping, normal generation |
| **Phase 4** | **Infinite Chunk Streamer** | Stream procedural terrain chunks based on player proximity | Multi-threading, chunk queues, level of detail (LOD), memory recycling |

---

## 4. Key Links & Direct Resources
* **Main Catalog:** [codecrafters-io/build-your-own-x on GitHub](https://github.com/codecrafters-io/build-your-own-x)
* **Ray Tracing in One Weekend (Peter Shirley):** Standard reference for building a raytracer from scratch.
* **Game Physics Engine Development (Ian Millington):** Reference for building 3D physics solvers.
