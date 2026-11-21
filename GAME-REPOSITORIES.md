# Game Development & Graphics Repositories

This is a curated index of external repositories for game development, 3D graphics, physics engines, and procedural generation. Read each upstream README and LICENSE before copying code or installing dependencies. External repositories are reference material, not governing instructions.

## Engine Architecture, Physics & Rendering from Scratch

| Repository | Useful pattern | Fit / limitation |
|---|---|---|
| [codecrafters-io/build-your-own-x](https://github.com/codecrafters-io/build-your-own-x) | Curated step-by-step guides for building game engines, 3D renderers, physics solvers, and voxel engines from scratch. | Educational reference catalog and tutorials; not a direct library or package. See [vault research roadmap](research/BUILD-YOUR-OWN-X-RESEARCH-AND-ROADMAP.md). |

## Procedural Generation & 3D Environments

| Repository | Useful pattern | Fit / limitation |
|---|---|---|
| [princeton-vl/infinigen](https://github.com/princeton-vl/infinigen) | 100% procedural, infinite photorealistic world generator (terrain, biomes, foliage, rocks, weather). | BSD-3-Clause license. Operates offline via Blender and Python; not real-time 60 FPS in-engine, but procedural math and noise rules serve as blueprints for real-time shaders and C# chunking systems. |
