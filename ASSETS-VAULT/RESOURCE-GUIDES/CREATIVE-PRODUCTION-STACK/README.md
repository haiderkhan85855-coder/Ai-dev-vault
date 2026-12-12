# AI Creative Production Stack

Verified: **2026-12-12** against the repository commits listed below.

This guide explains how fifteen repositories can work as a coordinated AI-assisted design, interactive-media, geometry, motion, and video-production stack. They are not one installable framework, and they should not all be added to every project. Treat them as a toolbox whose components are selected by deliverable, runtime, license, and maturity.

## Canonical repository names

Three submitted names contained small owner-name typos. Use these canonical URLs:

- `lucasmarkes/hairline`, not `lucasmakes/hairline`
- `kaankiziltug/logo-design-skill`, not `kannkiziltug/logo-design-skill`
- `heygen-com/hyperframes`, not `hygen-com/hyperframes`

## Stack map

```mermaid
flowchart LR
    A[Brand and visual direction] --> B[Interface and visual language]
    B --> C[Interactive scenes and explainers]
    C --> D[Geometry and CAD assets]
    C --> E[Motion and physics]
    D --> F[Video composition and rendering]
    E --> F
    F --> G[Editorial finishing]

    A1[logo-design-skill] --> A
    A2[awesome-design-md] --> A
    B1[Oil UI] --> B
    B2[tldraw] --> B
    B3[Hairline] --> B
    C1[Anatomy] --> C
    C2[p5.js] --> C
    C3[Matter.js] --> C
    D1[Sculta] --> D
    D2[CADCraft] --> D
    E1[Bang Motion] --> E
    E2[ManimGL] --> E
    F1[HyperFrames] --> F
    F2[Remotion] --> F
    G1[FilmCraft] --> G
```

The arrows describe useful handoffs, not guaranteed native integrations. Confirm file formats, APIs, runtime versions, and deterministic rendering requirements before connecting tools.

## Repository roles

| Repository | Primary role | Best use in this stack | Important limits | License / verified commit |
|---|---|---|---|---|
| [tldraw/tldraw](https://github.com/tldraw/tldraw) | React infinite-canvas SDK | Whiteboards, spatial editors, diagramming, node workflows, canvas-based AI interfaces, and early visual planning | The current SDK license allows development use but requires a license key or separate agreement for production use. The README says starter kits are MIT-licensed; verify the exact package or kit being used. | Custom tldraw license · `4ef85f278767` |
| [lucasmarkes/hairline](https://github.com/lucasmarkes/hairline) | Lightweight interactive isometric line figures | Hero art, empty states, onboarding, feature illustrations, and pointer-responsive UI moments in React or plain DOM | Thirty-three built-in figures share a visual language; use the included agent skills to create or adopt SVG figures. Do not force it into detailed diagrams better served by Anatomy or tldraw. | MIT · `034f4bf9902c` |
| [processing/p5.js](https://github.com/processing/p5.js) | Accessible creative-coding library | Generative art, interactive sketches, audiovisual experiments, WebGL scenes, and custom canvas rendering | Browser sketches are easy to prototype but must be made deterministic before reliable frame-by-frame video rendering. The project restricts fully AI-generated contributions to its upstream repository. | LGPL-2.1 · `f524c05e0cb8` |
| [3b1b/manim](https://github.com/3b1b/manim) | Precise programmatic explanatory animation engine | Mathematical diagrams, technical explanations, charts, transformations, and equation-led sequences | This is 3Blue1Brown's **ManimGL** (`manimgl`), not Manim Community Edition. It requires Python 3.10+, FFmpeg, OpenGL, and optionally LaTeX. Do not mix installation instructions between the two editions. | MIT · `fafa083a4fb2` |
| [wrong-nebula/sculta](https://github.com/wrong-nebula/sculta) | Agent-oriented headless 3D/CAD modeling engine | Declarative geometry, AI-generated meshes, GLB/OBJ/STL/STEP/3MF/SVG/PNG outputs, blueprints, linting, and automated asset generation | The repository makes extensive performance and quality claims; treat them as source-reported until independently benchmarked. GPL obligations matter when distributing modified or combined software. | GPL-3.0 · `4daedbb68cbf` |
| [storytold/cadcraft](https://github.com/storytold/cadcraft) | Native and WebAssembly 2D/3D CAD application | DXF/DWG-style drafting, layouts, dimensions, hatches, command-driven CAD, and agent-controlled drawing workflows | The README explicitly labels the project early development. Verify format fidelity and required commands with representative files before production adoption. | MIT OR Apache-2.0 · `8273ef22d617` |
| [wheresryan22/anatomy](https://github.com/wheresryan22/anatomy) | Agent skill for interactive technical figures | Explaining systems by building interactive SVG, SVG+WebGL, or beta 3D figures with shared data-driven motion | Best for explanatory objects and mechanisms, not general-purpose UI. The 3D mode is labeled beta. Requires Node.js 20.10+ for its tooling. | MIT · `1482e8469b0a` |
| [kaankiziltug/logo-design-skill](https://github.com/kaankiziltug/logo-design-skill) | End-to-end logo and identity agent skill | Briefing, concept generation, SVG construction, optical refinement, testing, presentation, export variants, and brand guidelines | Its 1,400+ real-world logo library is study material containing third-party trademarks. Never copy, trace, or lightly modify a reference logo. Preserve the skill's human selection checkpoint before producing a full kit. | MIT for repository code/docs; third-party marks retain their rights · `9e92d677c1c4` |
| [VoltAgent/awesome-design-md](https://github.com/VoltAgent/awesome-design-md) | Curated DESIGN.md collection | Giving AI agents explicit visual tokens, patterns, and design-language references before UI generation | Treat analyses of real sites as reference material, not permission to clone a brand or copyrighted expression. Adapt principles into an original project-specific `DESIGN.md`. | MIT · `f263c872e7ca` |
| [oil-oil/oil-ui](https://github.com/oil-oil/oil-ui) | Full-lifecycle UI/UX agent skill | New interfaces, distinct direction comparisons, screenshot recreation, responsive builds, and browser-based review | The open-source edition covers new designs and a lightweight review; several existing-codebase, governance, and deep-polish workflows are Pro-only. Its `oil-motion-effect` companion is separately installable and open source. | MIT for open-source repository · `6abfc516d622` |
| [bangtutorial/bang-motion](https://github.com/bangtutorial/bang-motion) | Motion-design agent skill producing a single HTML composition | Brand openers, product demos, kinetic type, explainers, promos, and browser-native motion concepts | The output is an HTML composition, not automatically a deterministic HyperFrames or Remotion project. Validate timeline control and adapt it before frame-accurate rendering in another engine. | MIT · `c1aa65e921c9` |
| [liabru/matter-js](https://github.com/liabru/matter-js) | JavaScript 2D rigid-body physics engine | Interactive collisions, constraints, particles, chains, soft-body approximations, and physics-led web motion | Physics can vary with time-step and runtime conditions. Use a fixed simulation step, seeded randomness, and explicit scene state for reproducible renders. | MIT · `b8ee71cd7f9b` |
| [storytold/filmcraft](https://github.com/storytold/filmcraft) | Rust non-linear video editor | Downstream editing, trimming, grading, audio, titles, captions, interchange, and final editorial assembly | The README calls it young and fast-moving. Treat it as an evaluation candidate until representative codecs, projects, exports, and recovery behavior are tested. | MIT OR Apache-2.0 · `f7a4084618d7` |
| [heygen-com/hyperframes](https://github.com/heygen-com/hyperframes) | Agent-first HTML/CSS/JS and media-to-video framework | Deterministic MP4 rendering, editable AI video projects, existing-footage editing, captions, overlays, motion graphics, and reusable components | Requires Node.js 22.19+ and FFmpeg for local CLI workflows. Web content must implement HyperFrames' seekable timeline contract for deterministic capture. Some hosted or model-backed features require accounts or paid plans. | Apache-2.0 · `f5ab8f2a5e3a` |
| [remotion-dev/remotion](https://github.com/remotion-dev/remotion) | React-based programmatic video framework | React-native video composition, reusable animated components, batch rendering, server rendering, and video applications | Uses a special license. Individuals, nonprofits, and for-profit organizations with up to three employees qualify for free use under the inspected terms; larger for-profit organizations need a company license. Re-check current terms before commercial use. | Remotion License · `45d2b69d3123` |

## How the tools work together

### 1. Establish brand and design rules

Use `logo-design-skill` when the project needs an identity or mark. Preserve its concept checkpoint: generate and test directions, let the owner choose, then build the full identity kit.

Use `awesome-design-md` to study how design systems can be expressed for agents. Distill the useful ideas into an original project `DESIGN.md`; do not copy a real company's complete visual identity.

Use Oil UI to translate the approved brand and `DESIGN.md` into responsive interface directions, components, pages, and browser-reviewed layouts. Record the chosen direction before downstream motion work so later tools inherit one visual system instead of inventing competing styles.

### 2. Choose the correct visual surface

- Use **tldraw** when the product itself needs an infinite canvas, whiteboard, diagram editor, spatial interface, or node workflow. Confirm production licensing before shipping.
- Use **Hairline** for quiet, lightweight isometric illustrations embedded in a web interface.
- Use **Anatomy** for an interactive technical figure whose moving parts explain a concept.
- Use **p5.js** for custom creative coding, generative visuals, or audiovisual/WebGL sketches.
- Use **Matter.js** when motion must follow 2D physics, collisions, gravity, constraints, or soft-body approximations.

These are often alternatives. A page usually needs one primary visual system and at most one supporting interactive technique.

### 3. Build geometry only when the deliverable needs it

Use **Sculta** for agent-driven procedural geometry, headless mesh generation, inspection, linting, technical blueprints, and CAD/mesh exports.

Use **CADCraft** when a human-recognizable CAD application, drafting conventions, command-line drawing workflow, layouts, DXF/DWG interchange, dimensions, and hatches matter.

Potential handoffs include:

- SVG or PNG technical output into an explainer, page, or video composition;
- GLB into a compatible web/3D scene;
- DXF/DWG for drafting workflows;
- STEP/3MF/STL for downstream CAD or fabrication review.

Verify every handoff with a small representative asset. A listed export format does not prove round-trip fidelity for the project's exact geometry, materials, units, or metadata.

### 4. Choose a motion authoring path

- Use **Bang Motion** for brand-led motion concepts, promos, kinetic type, and explainers authored as a single browser composition.
- Use **ManimGL** for precise mathematical or technical animation where programmatic scene construction and equation layout are central.
- Use **p5.js + Matter.js** for interactive or physics-driven motion in the browser.
- Use **Anatomy** when motion is part of an explanatory object rather than a general video timeline.

Do not assume a live browser animation is ready for video. For repeatable rendering, remove wall-clock dependence, use fixed time steps, seed randomness, make assets load deterministically, and expose a seekable frame/time interface.

### 5. Choose one primary video renderer

Use **HyperFrames** when the source is HTML/CSS/JavaScript, existing footage, captions, overlays, or agent-authored motion graphics and the goal is a seekable, editable project rendered to MP4.

Use **Remotion** when the team prefers React components, its programmatic video ecosystem, server-side rendering, or large-scale batch generation. Check the current company-license threshold before commercial adoption.

Do not use both by default. HyperFrames documents a Remotion migration skill, so an existing Remotion project can be evaluated for migration when HyperFrames is chosen later. Treat migration as a tested conversion task, not an automatic compatibility promise.

Use **FilmCraft** downstream when a traditional non-linear editing workflow is useful for picture edit, grading, audio, captions, final assembly, or review. Because it is young, keep a proven fallback editor until output has been validated.

## Recommended recipes

### Branded web product

1. `logo-design-skill` for identity concepts and approved assets.
2. `awesome-design-md` as research, distilled into an original `DESIGN.md`.
3. Oil UI for interface direction, implementation, and visual review.
4. Add Hairline for lightweight explanatory art, or Anatomy for a technical interactive figure.
5. Add tldraw only when the product genuinely needs an infinite canvas.
6. Add p5.js or Matter.js only for custom generative or physics behavior.

### Technical explainer video

1. Define the audience, learning objective, script, evidence, and visual language.
2. Use Anatomy for interactive mechanisms or ManimGL for precise mathematical scenes.
3. Use Bang Motion for brand-led pacing and browser-native motion direction.
4. Render through HyperFrames or Remotion after making the composition deterministic.
5. Finish in FilmCraft only after its required import/export path has been tested.

### Agent-generated 3D/CAD explainer

1. Use Sculta for declarative geometry or CADCraft for conventional drafting.
2. Validate units, topology, materials, and export fidelity.
3. Bring GLB/SVG/PNG output into a compatible web or video composition.
4. Add labels and conceptual motion with Anatomy, p5.js, or the chosen video renderer.
5. Render with HyperFrames or Remotion; finish editorially if needed.

### Interactive physics story

1. Define deterministic inputs, a fixed time step, and seeded randomness.
2. Use Matter.js for 2D simulation and p5.js or DOM/SVG for presentation.
3. Apply Oil UI and the project's `DESIGN.md` to surrounding controls and layout.
4. For video output, expose explicit frame seeking and validate identical repeated renders.

## AI operating brief

Paste or adapt this in a new AI chat:

> Read this guide before choosing a creative-production tool. Start from the requested deliverable, existing project stack, deployment target, licensing context, and required file formats. Do not install all repositories. Select the smallest compatible set, inspect each selected repository's current README, license, and relevant documentation, and state why every tool is needed. Treat source-reported benchmarks as unverified until tested. Preserve human checkpoints for brand and design decisions. Before connecting tools, prove the handoff with a minimal representative asset. For browser-to-video work, require deterministic time, fixed simulation steps, seeded randomness, loaded assets, and explicit seeking. Use either HyperFrames or Remotion as the primary renderer unless a tested migration or interoperability requirement justifies both. Report what was inspected, installed, run, rendered, and tested separately.

## Decision checklist for an AI agent

Before proposing implementation, answer:

1. What is the final deliverable: web UI, canvas app, interactive figure, CAD file, rendered video, or editable timeline?
2. Which project runtime already exists: React, plain DOM, Python, Rust, or another stack?
3. Is production deployment permitted by the selected tool's current license?
4. What exact file/API handoff connects each selected tool?
5. Has that handoff been tested with a minimal representative sample?
6. Does the output need deterministic replay or frame-accurate rendering?
7. Which tool owns the visual system, and which tools must follow it?
8. Which human approval checkpoints are required before expensive downstream work?
9. What remains experimental, source-reported, or unverified?
10. What is the fallback if an early-stage tool fails on the required format or platform?

## License and adoption cautions

- **tldraw:** do not assume the SDK is open-source for unrestricted production use. Inspect the current tldraw license and pricing; starter-kit code may have different terms.
- **Remotion:** check the current entity-size and commercial-use rules before adoption.
- **p5.js and Sculta:** LGPL/GPL obligations require deliberate legal and distribution review when modifying or combining code.
- **Logo references and analyzed websites:** trademarks and third-party designs remain protected even when the surrounding repository is MIT-licensed. Use them to learn, not to clone.
- **Hosted AI/media features:** a repository's open-source license does not automatically cover hosted models, stock media, generated assets, accounts, or paid services.
- Re-check every license at the exact commit/version selected for a real project.

## Verification status

**Verified:** each canonical repository was accessible on 2026-12-12; its README and root license file(s) were inspected at the commit recorded in the table. The submitted owner-name typos were corrected through direct source discovery.

**Not performed:** none of these repositories was installed, executed, benchmarked, rendered, imported into another tool, or tested as an integrated stack during this documentation pass. Compatibility statements above are planning guidance based on inspected source documentation and must be proven in the target project.
