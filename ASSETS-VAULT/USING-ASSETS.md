# Using Assets — Instructions for AI Agents

> **Read this file whenever you are selecting, downloading, importing, adapting, or otherwise using resources listed in the Assets Vault.**

## Purpose

The Assets Vault is a discovery and reference index. A listing means a resource was recorded; it does **not** mean that it has been downloaded, installed, tested, integrated, or approved for a particular project.

## Required workflow

1. **Understand the target project first.** Read that project's current `MASTER.md`, `DECISIONS.md`, `WORKSPACE.md`, and relevant `BLUEPRINT.md` / `ROADMAP.md` before choosing assets. Follow the project's actual engine, framework, versions, platform, art direction, performance budget, and technical constraints. Do not assume every asset in this vault fits every project.
2. **Open the resource's own source.** Follow the original repository, website, documentation, model page, or asset listing. Do not rely only on the short vault description.
3. **Inspect the exact item you plan to use.** For model libraries and catalogs, check the individual model page, available formats, dependencies, customization options, and any per-item restrictions. A catalog-level description is not enough to validate a specific asset.
4. **Verify the license before use.** Read the current license and any separate asset-specific terms. Distinguish the license for source code, model files, textures, previews, fonts, audio, and other included material. Check commercial-use, attribution, modification, redistribution, and embedding requirements. Never assume that every item in a collection shares one license.
5. **Check technical compatibility.** Confirm file format, coordinate conventions, scale, materials, textures, rigging/animations, polygon or texture cost, runtime dependencies, framework/engine versions, and platform support as relevant.
6. **Choose the smallest suitable asset.** Prefer an asset that meets the project need without unnecessary size, dependencies, visual complexity, or licensing risk. Consider whether it is better to use a raw file, a procedural/code-based version, or build a simple equivalent.
7. **Keep provenance.** Record the original URL, exact asset/model identifier, author or required credit, license and access date when relevant. Preserve required attribution in the project.
8. **Test in the actual project before claiming success.** Import or render the asset in the target environment, inspect appearance and scale, check materials/textures, performance, and runtime behavior. Record what was actually tested and any limitations.
9. **Report status precisely.** Separate:
   - **Found** — identified in a catalog or source.
   - **Inspected** — reviewed the exact item and its documentation.
   - **Downloaded** — files were obtained.
   - **Imported** — loaded into the target project.
   - **Tested** — verified in the target environment against stated criteria.
   - **Approved** — owner has accepted it for the project.
   
   Never turn one status into another without evidence.

## Useful vault locations

- [GitHub Repositories](GITHUB-REPOSITORIES.md) — reusable source-code projects and component libraries.
- [Game Assets](GAME-ASSETS.md) — 3D models, game assets, collections, and asset resources.
- [Websites](WEBSITES.md) — web-based tools, libraries, and resource sites.
- [Resource Guides](RESOURCE-GUIDES/README.md) — longer tutorials and detailed source notes.

## Examples and cautions

- A repository containing a catalog or JSON index may not contain the actual downloadable assets.
- A model available as GLB may still need material, texture, scale, or performance adjustments before use.
- A React component library may require a specific React version and may not work in a non-React project.
- A shader or visual effect may depend on WebGL/WebGPU features or browser-specific behavior.
- A permissive license for code does not automatically license artwork, model files, logos, or third-party dependencies.

When a resource cannot be verified, say what remains unknown and ask for the missing source or permission when necessary. Do not silently fill gaps with assumptions.
