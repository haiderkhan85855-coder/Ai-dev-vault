# AI Content Operations Stack

Verified: **2026-12-12** against the repository commits listed below.

This guide explains how OpenJarvis, two distinct Open Higgsfield projects, Recordly, VoiceStudio, OpenSEO, Caveman, i-have-adhd, Visual Explainer, and Archify can support a coordinated AI-assisted content workflow. They are independent applications, not one pre-integrated suite. Select only the components needed for the job, connect them through explicit files or documented APIs, and keep human approval around publishing, voice use, likenesses, provider spending, and SEO changes.

## Canonical repository names

The submitted names were shorthand rather than unique repository identifiers. This guide uses these source-verified repositories:

- **OpenJarvis:** [`open-jarvis/OpenJarvis`](https://github.com/open-jarvis/OpenJarvis)
- **Open Higgsfield, broad media studio:** [`synvia-corp/Open-Higgsfield`](https://github.com/synvia-corp/Open-Higgsfield)
- **OpenHiggsfield Story Studio:** [`thehiggsfieldai/OpenHiggsfield`](https://github.com/thehiggsfieldai/OpenHiggsfield)
- **Recordly:** [`webadderallorg/Recordly`](https://github.com/webadderallorg/Recordly)
- **VoiceStudio:** [`debpalash/VoiceStudio`](https://github.com/debpalash/VoiceStudio)
- **OpenSEO:** [`alexsilver8/open-seo`](https://github.com/alexsilver8/open-seo)
- **Caveman:** [`JuliusBrussee/caveman`](https://github.com/JuliusBrussee/caveman)
- **i-have-adhd:** [`ayghri/i-have-adhd`](https://github.com/ayghri/i-have-adhd); submitted `i-hav-adhd` was a typo.
- **Visual Explainer:** [`nicobailon/visual-explainer`](https://github.com/nicobailon/visual-explainer)
- **Archify:** [`tt-a1i/archify`](https://github.com/tt-a1i/archify); submitted `tt-ali/archify` was a typo.

The two Open Higgsfield repositories are separate, independent projects. Neither claims affiliation with Higgsfield.ai. The Synvia project is a broad image/video/audio and workflow application; the `thehiggsfieldai` project is a narrower character-to-film story studio. Do not mix their installation, security, provider, or storage instructions.

## Stack map

```mermaid
flowchart LR
    A[Research, brief, and orchestration] --> B[Visual and video generation]
    A --> C[Script and narration]
    B --> D[Product capture and demo editing]
    C --> D
    D --> E[Publish or deploy]
    E --> F[Audit, compare, and monitor]
    F --> A

    A1[OpenJarvis] --> A
    B1[Open Higgsfield] --> B
    B2[OpenHiggsfield Story Studio] --> B
    C1[VoiceStudio] --> C
    D1[Recordly] --> D
    F1[OpenSEO] --> F
```

The arrows are recommended handoffs, not guaranteed native integrations. A practical first version can use ordinary files—Markdown briefs, scripts, PNG/JPEG images, MP4 clips, WAV audio, JSON audit reports, and CSV crawl exports—before any API or MCP automation is introduced.

## Repository roles

| Repository | Primary role | Best use in this stack | Important limits | License / verified commit |
|---|---|---|---|---|
| [open-jarvis/OpenJarvis](https://github.com/open-jarvis/OpenJarvis) | Local-first personal-AI framework and agent foundation | Turning a brief into structured tasks, coordinating local models and tools, maintaining a repeatable content runbook, and using cloud inference only when deliberately selected | Python 3.11+; installers can set up `uv`, a virtual environment, Ollama, and a starter model. Treat one-line remote installers as code: inspect them before execution. Local model quality, speed, memory use, and tool reliability depend on the selected hardware and model. | Apache-2.0 · `a626c1b359cb` |
| [synvia-corp/Open-Higgsfield](https://github.com/synvia-corp/Open-Higgsfield) | Broad image, video, audio, and reusable-workflow studio | Generating campaign art, clips, short-form media, ads, storyboards, voice/music assets, and repeatable multi-step media workflows through cloud providers or supported local models | Cloud generations use the user's provider key and incur provider charges. Local video models can require tens of gigabytes of downloads and substantial GPU/system memory. Model and provider licenses, geographic restrictions, filters, availability, and output rights remain separate from the MIT app license. | MIT · `0d3ca0153374` |
| [thehiggsfieldai/OpenHiggsfield](https://github.com/thehiggsfieldai/OpenHiggsfield) | Self-hostable character-to-film story studio | Converting a short story into six reviewed scenes, estimating provider cost, rendering per scene, and assembling a one-minute character-led film | Node.js 24+, FFmpeg, provider credentials, authentication/email configuration, backups, and a retained credential-encryption key are required for a real deployment. Stored keys are encrypted at rest, not end-to-end encrypted. Gallery/share workflows are incomplete; voice and character consistency vary by model. | MIT · `a9507962df44` |
| [webadderallorg/Recordly](https://github.com/webadderallorg/Recordly) | Cross-platform screen recorder and motion-oriented editor | Capturing product walkthroughs, polishing cursors and auto-zooms, adding trims/speed regions/annotations/audio, and exporting MP4 or GIF demos | Capture behavior varies by OS. macOS requires 14+, Windows requires build 19041+, and Linux system audio generally requires PipeWire. Test microphone, system audio, cursor behavior, preview, and export on the exact target machine. Official binaries may include distribution terms in addition to source licensing. | AGPL-3.0 · `f50bfe05958d` |
| [debpalash/VoiceStudio](https://github.com/debpalash/VoiceStudio) | Local AI voice, dubbing, transcription, dictation, and narration studio | Narration, permitted voice cloning/design, multilingual dubbing, transcripts, long-form audio, watch-folder automation, and integration through its local API, CLI, or MCP server | The app is AGPL-3.0, but downloaded models, voices, and generated outputs have their own terms. Hardware requirements and language quality vary by engine. Clone a voice only with the owner's informed permission; disclose synthetic audio when context requires it. | AGPL-3.0 · `fc8c149af182` |
| [alexsilver8/open-seo](https://github.com/alexsilver8/open-seo) | Self-hosted technical/on-page SEO auditor, crawler, monitor, and AI-search-readiness checker | Prioritized pre-publish audits, whole-site crawls, before/after comparisons, scheduled monitoring, CI quality gates, share previews, and agent access through its API, CLI, GitHub Action, or MCP server | It audits observable site signals; it does not guarantee rankings or replace editorial judgment, analytics, accessibility review, or search-engine documentation. Protect history/settings with authentication on exposed deployments and set crawl/rate limits to avoid abusive load. Core Web Vitals need a PageSpeed API key. | MIT · `27108f406a65` |
| [JuliusBrussee/caveman](https://github.com/JuliusBrussee/caveman) | Token-efficient coding-agent CLI and workflow | Reduce repetitive context and verbose tool output while carrying out code tasks; useful during content-site implementation and maintenance | Primarily a coding-agent productivity tool, not a media generator. Benchmark claims are project-reported and depend on agent/model/settings. | Apache-2.0 · `c5fea1e0b4f1` |
| [ayghri/i-have-adhd](https://github.com/ayghri/i-have-adhd) | ADHD-friendly coding-agent output skill/plugin | Ask agents to surface the answer clearly and keep output easier to scan during research, planning, and implementation | A response-formatting skill; it does not diagnose or treat ADHD. Follow its platform-specific setup and review install instructions before enabling hooks/plugins. | MIT · `658a9d0ff51e` |
| [nicobailon/visual-explainer](https://github.com/nicobailon/visual-explainer) | Agent skill for styled, interactive HTML explanations | Turn architecture, plans, diffs, and complex comparisons into browser-viewable diagrams and step-through explainers | HTML is the source of truth; PPTX export is best-effort. Review generated HTML before sharing sensitive project information. | MIT · `916b21212eac` |
| [tt-a1i/archify](https://github.com/tt-a1i/archify) | Agent skill for interactive visual explanations and walkthroughs | Create interactive HTML diagrams, architecture diagnoses, story walkthroughs, and PR/MR walkthrough videos | Output and service features vary; verify current usage and provider terms. Avoid exposing secrets or private repository content in hosted/online features. | License files present; verify exact terms before reuse · `e49d268e89f1` |

## How the tools work together

## Visual component ideas

The following are the user's requested names for effects and transitions to explore in generated media, landing pages, product demos, or motion graphics. Treat them as creative direction labels; they do not currently identify verified built-in Tripo or Open Higgsfield features.

| Component name | Category | Suggested visual direction |
|---|---|---|
| Dot matrix reveal | Reveal | Reveal an image, title, or 3D object through a field of halftone dots. |
| Blueprint reveal | Reveal | Uncover a design like a technical blueprint, with construction lines, labels, and drawing marks. |
| Letter portal | Reveal / transition | Treat a letterform as a window or portal, revealing a scene or image inside its shape. |
| Particle morph | Particle motion | Transform a cloud of particles from one silhouette or word into another. |
| Particle scatter | Particle motion | Break an image, title, or object into particles that disperse and settle or reform. |
| Liquid distortion | Distortion | Use fluid-like warping or refraction to transition or emphasize a visual. |
| Jelly scroll | Scroll interaction | Give elements a soft, elastic wobble or squash as the page scrolls; keep motion subtle and honor reduced-motion settings. |
| Rift transition | Distortion / transition | Split or bend the frame as if a dimensional tear opens between scenes. |
| Gravity page | Scroll interaction | Make page elements respond to gravity as the user scrolls, dropping or settling into place. |
| Page road | Scroll narrative | Use a path or road that guides the reader through sections as a long-form visual story. |
| Flavor spin | 3D / product motion | Spin a featured item or flavor variant as a product showcase; clarify the meaning of “flavor” for the actual content. |
| Photo tunnel | Gallery / depth | Arrange photographs in a receding tunnel and move the viewer through them. |
| Spiral gallery | Gallery / layout | Place images along a spiral path, revealing them as the viewer scrolls or rotates. |
| Grid collage | Gallery / layout | Compose images or clips in a modular grid, with coordinated staggered motion. |
| Record wall | Gallery / layout | Arrange vinyl records as a wall/grid; clarify whether this means a still composition, a scrolling gallery, or a transition. |
| Wrapped grid | 3D / layout | Wrap a flat grid around a 3D form or bend it around the frame; clarify the intended surface/shape before production. |
| Book flip | Page transition | Turn pages or flip panels to reveal the next scene or piece of content. |
| Exploded view | Product / technical | Separate an object's parts in space, with labels or guide lines to explain how they fit together. |
| Walkthrough zoom | Product / walkthrough | Use a guided zoom and pan to focus attention on interface details during a product walkthrough. |
| Floral scramble | Organic motion | Assemble or scatter floral forms into a logo, title, or image; confirm whether “scramble” means random assembly or disintegration. |

These names can be turned into a prompt/style sheet with reference frames and timing once the intended use and exact look are chosen.

## Backgrounds and surface textures

These are visual treatments for adding depth, tactility, and atmosphere to otherwise flat layouts. Use one dominant treatment per surface, keep text and controls readable, and avoid stacking several high-detail textures behind important content. “Thermal gradient” and “3D particle” are normalized from the submitted spellings.

| Background or texture | Visual direction | Good fit / implementation note |
|---|---|---|
| Thermal gradient | Heat-map-like bands or soft color fields suggesting temperature or energy | Data, science, wellness, or technology; ensure the colors do not imply data values unless they are meaningful. |
| 3D particle field | Sparse particles with depth, drift, and parallax | Hero backgrounds and ambient scenes; keep movement subtle, lightweight, and disabled or reduced for reduced-motion preferences. |
| Fluted glass | Repeating vertical or radial ridges that refract or blur what sits behind | Premium product panels or hero surfaces; preserve contrast and avoid making text unreadable. |
| Persian rugs | Ornamental, woven geometric/floral motifs inspired by rug composition | Editorial or cultural design; use respectful, researched references and avoid treating a specific tradition as generic decoration. |
| ASCII and pixels | Monospaced character fields, pixel grids, or low-resolution dithering | Developer tools, retro interfaces, playful technical themes; ensure small patterns do not interfere with text rendering. |
| Marbled paper | Veined, ink-like color swirls with organic variation | Editorial covers, stationery, or soft luxury; keep focal areas calm behind copy. |
| CRT scanlines | Fine horizontal lines, slight phosphor glow, and restrained screen distortion | Retro computing or game interfaces; provide a clean readable mode and avoid rapid flicker. |
| Crushed velvet | Directional pile, soft sheen, and deep folds | Rich, tactile product or fashion surfaces; use as a subtle image/gradient treatment rather than a noisy text backdrop. |
| Pressed flowers | Flattened botanical specimens arranged like a herbarium or translucent collage | Nature, beauty, or editorial pages; consider licensing and provenance for real specimens/images. |
| Damaged film | Grain, scratches, dust, light leaks, and imperfect frame edges | Music, film, and archival storytelling; control intensity so it reads as intentional rather than broken media. |
| Water ripples | Concentric or irregular caustic distortions and reflections | Calm, aquatic, or responsive hero visuals; keep shader/canvas cost bounded and provide a static fallback. |
| Wasp nest | Repeating hexagonal cells, fibrous layers, or paper-like organic structure | Science, architecture, or natural-pattern visuals; avoid photorealistic nests near controls if the texture feels threatening. |
| Iridescent shapes | Forms that shift color with angle, light, or motion | Futuristic, playful, or premium accents; limit to focal objects and check contrast across color shifts. |
| Foggy windows | Condensation, soft blur, droplets, or wiped-clear areas | Intimate, atmospheric, or weather-related scenes; keep essential information outside blurred regions. |
| Liquid metal | Reflective, fluid chrome-like folds and highlights | High-impact product or motion visuals; use sparingly because reflections and animation can compete with content. |

Before implementation, choose whether the background is static artwork, CSS, SVG, canvas, or WebGL. Prefer a static or low-motion fallback for performance, accessibility, and low-power devices; test foreground contrast over the full range of colors and animation frames.

## Website interaction effects

These are researched motion patterns for interactive websites. Some labels are informal names used in showcases, so descriptions define the intended behavior. “#D product flip” is interpreted as “3D product flip.” “Agentic build” is an AI-assisted page-generation/build interaction rather than a decorative animation.

| Effect | Trigger and behavior | Good fit | Implementation and UX notes |
|---|---|---|---|
| Liquid cursor reveal | Pointer movement drives a fluid or warped mask that reveals a second image or scene beneath the top layer. | Portfolio image comparisons, campaign heroes, art direction demos. | WebGL/fluid simulation can be expensive; provide a simple mask or static image on touch devices and low-power hardware. Keep the base content available without pointer movement. |
| 3D page flythrough | Scrolling advances a camera through a continuous 3D environment, with narrative stops or products placed along its path. | Immersive brand stories, architecture, travel, and product journeys where the environment explains the story. | Three.js/WebGL scenes need loading budgets, a mobile-friendly path, normal document scrolling, and a reduced-motion/static alternative. Keep important copy in accessible DOM content. |
| Object click momentum | Clicking, dragging, or flicking an object imparts velocity; it continues moving and eases to rest, often with collisions or spring forces. | Playful product viewers, physics canvases, interactive portfolios. | Use a bounded simulation, predictable hit targets, clear reset/stop affordance, keyboard/touch equivalents, and reduced-motion behavior. Do not let decorative physics obstruct navigation. |
| Particle disintegration | An image, text, or DOM element breaks into pixels/particles that scatter, dissolve, and optionally reassemble. | Section transitions, image reveals, playful CTA feedback, product transformations. | Canvas/WebGL particle counts can tax memory/GPU. Keep the underlying content semantic and available, limit simultaneous effects, and fall back to opacity/transform for reduced motion. |
| Genie scroll | A panel or image compresses and bends toward a point/target as the page scrolls, resembling a flexible surface being pulled into or out of a container. | Dramatic transitions between a hero and a focused detail, or between visual chapters. | This is an informal label; implement as a short, reversible deformation tied to scroll progress. Avoid scroll hijacking, severe distortion, and hiding the next section behind the transition. |
| 3D product flip | A product rotates around one or more axes as the user drags, clicks a control, or scrolls, revealing another side, variant, or detail. | E-commerce products, devices, packaging, collectibles. | Use a real model or carefully aligned image sequence; provide explicit rotate controls and a still-image fallback. Support touch and keyboard and pause auto-rotation when the user interacts. |
| Hyperspace tunnel | Perspective lines, particles, stars, or geometry stream toward a vanishing point to simulate rapid travel through a tunnel. | Short hero accents, game/ sci-fi launches, transition moments. | Keep it brief and nonessential; high-speed motion and flashing can cause discomfort. Offer reduced-motion/static treatment, avoid strobing, and do not put essential text over high-detail motion. |
| Clip-path reveal | A geometric or organic clipping mask changes shape to uncover an image, section, or component while the content itself stays in place. | Editorial image reveals, section entrances, transitions between cards or slides. | Favor simple shapes and short durations. Confirm browser support and provide a fully visible fallback; the effect must not control whether essential content is perceivable. |
| Cylinder carousel | Cards are placed around a 3D cylindrical ring; rotation, drag, or scroll brings one card into the front position. | Small galleries, portfolios, product variants, visual indexes. | Preserve a clear selected item and conventional next/previous controls. On narrow screens, offer a flat horizontal list; ensure off-screen cards remain sensibly ordered for screen readers. |
| Agentic build | The user gives an AI agent a goal and constraints; the site visibly plans, generates, previews, and lets the user refine a page or component. | Website builders, creative tools, configuration workflows, demos of AI-assisted production. | This is a product interaction/workflow, not a motion effect. Show progress, editable output, undo/revision, validation, and human approval before publishing or performing costly/external actions. Keep generated code reviewable and accessible. |

### Effect selection and build order

Choose effects to explain content or provide useful feedback. Build the static, semantic page first; add the interaction after the layout works. Test touch, keyboard, reduced motion, mobile performance, and a no-WebGL fallback. Keep scrolling under user control, and avoid combining several high-cost effects in the same viewport.

## Game development tools and libraries

These projects extend the workflow toward playable game builds. The agent tools create or edit projects; the engine plugins and libraries provide runtime capabilities. They are not interchangeable and should be selected for the target engine.

| Repository | Role | Where it fits | License / note |
|---|---|---|---|
| [OpenDCAI/GameFactory-3A](https://github.com/OpenDCAI/GameFactory-3A) | Agent-driven game and asset generation framework | Produces game assets, motion, audio, video, UI, mechanics, and game slices with adapters for Unity, Unreal, Godot, Blender, and three.js | Apache-2.0; model/provider costs and runtime requirements vary |
| [CoplayDev/unity-mcp](https://github.com/CoplayDev/unity-mcp) | MCP bridge for Unity Editor | Let an MCP agent inspect or modify Unity scenes, assets, scripts, tests, profiling, and builds | MIT per project README; editor control is powerful, so review changes and tool permissions |
| [scenario-labs/skills](https://github.com/scenario-labs/skills) | Agent skills for Scenario's game-asset service | Guide agents through generating and managing images, sprites, textures, 3D, audio, and other game assets via Scenario | Service/account/credit use; skill is guidance, while generated media is governed by service and model terms |
| [hi-godot/godot-ai](https://github.com/hi-godot/godot-ai) | MCP tooling for Godot Editor | Create scenes, nodes, scripts, UI, materials, animation, particles, and tests from an MCP client | MIT; requires Godot 4.7+ per current README |
| [hybridindie/godot-mcp](https://github.com/hybridindie/godot-mcp) | Alternative Godot MCP addon/server | Drive and inspect a live Godot project through MCP | MIT; alternative to godot-ai—evaluate one before installing both |
| [TokisanGames/Terrain3D](https://github.com/TokisanGames/Terrain3D) | Editable Godot 4 terrain system | Build and edit large 3D landscapes, terrain materials, and terrain assets | Check the exact release license and Godot/platform compatibility |
| [jrouwe/JoltPhysics](https://github.com/jrouwe/JoltPhysics) | C++ rigid-body and soft-body physics engine | Add high-performance physics, constraints, vehicles, ragdolls, and collision handling where engine defaults are insufficient | MIT; integration and tuning are engine-specific |
| [guillaumeblanc/ozz-animation](https://github.com/guillaumeblanc/ozz-animation) | Data-oriented skeletal animation library and conversion tools | Runtime character animation loading, sampling, blending, and asset conversion for custom C++ pipelines | MIT; low-level, engine-agnostic library rather than a ready-made engine plugin |
| [recastnavigation/recastnavigation](https://github.com/recastnavigation/recastnavigation) | Navigation-mesh generation and pathfinding toolkit | Bake walkable surfaces and support AI navigation in 3D levels | zlib; integration and runtime plumbing required |
| [zeux/meshoptimizer](https://github.com/zeux/meshoptimizer) | Mesh and vertex/index buffer optimization library | Optimize geometry, vertex-cache/fetch order, quantization, simplification, and compression for faster asset delivery | MIT; validate visual quality and target format after optimization |

### 1. Create a controlled brief and task plan

Use OpenJarvis as an optional local orchestration layer. Give it the campaign goal, audience, product facts, evidence, brand rules, deliverables, channels, deadline, provider budget, and approval checkpoints. Have it produce versioned text artifacts rather than sending vague prompts directly into every media tool:

- `brief.md` for the source of truth;
- `claims.md` for facts that may be published;
- `script.md` and `shot-list.md` for production;
- `asset-manifest.json` for prompts, source files, licenses, consent, model/provider, cost, and outputs;
- `publish-checklist.md` for human sign-off.

OpenJarvis is optional. The same files can be maintained manually or by another agent. The important boundary is that one reviewed brief owns the facts and constraints.

### 2. Choose one Open Higgsfield path

Use **Synvia Open Higgsfield** when the job needs a broad media workbench: images, video, audio, ready-made apps, and reusable generation workflows across multiple providers or supported local models.

Use **OpenHiggsfield Story Studio** when the deliverable is specifically a short character-led story assembled from planned scenes. Its scene review and cost-estimate step is useful before committing to paid generation.

Do not use both by default. If both are justified, define a file boundary—for example, Story Studio owns scene planning and assembly while Synvia owns a particular image or video asset—and record which tool/provider/model created every output.

### 3. Produce narration and speech deliberately

Use VoiceStudio to turn the approved script into narration, character speech, dubbing, or transcripts. Prefer an owned, licensed, designed, or explicitly consented voice. Preserve the clean master audio separately from compressed delivery copies.

Before generating a full batch, test a short passage for pronunciation, pacing, language quality, noise, emotion, and loudness. Record the selected engine/model and its license in the asset manifest. Do not assume VoiceStudio's AGPL license grants rights to a downloaded model, reference recording, celebrity likeness, or generated voice.

### 4. Capture and assemble the product story

Use Recordly for real product/UI capture and a polished walkthrough. Import approved narration or other audio as timeline regions where useful. Keep the recording reproducible: use a clean demo account, known data, fixed window size, hidden secrets/notifications, and a written action script.

Generated media from either Open Higgsfield project can support intros, cutaways, backgrounds, or illustrative sequences, but verify Recordly's current import support and export settings with a small sample first. Keep the editable `.recordly` project and source media alongside the exported MP4/GIF.

### 5. Audit the deployed page and close the loop

Run OpenSEO against a preview or staging URL before publication. Fix high-priority, evidence-backed issues without turning the copy into keyword spam. Save the report ID or JSON with the release evidence, then compare staging with production after deployment.

For ongoing sites, use the crawler and monitors to detect broken links, missing/duplicate metadata, slow pages, indexing mistakes, expiring TLS certificates, and score regressions. Its GitHub Action can be a release gate once the team has agreed which checks are blocking. Feed confirmed issues—not the raw score alone—back into the next OpenJarvis brief.

## Recommended recipes

### Product launch package

1. Write and approve `brief.md`, `claims.md`, the landing-page copy, and a publish checklist.
2. Use OpenJarvis only if local agent orchestration adds value.
3. Use Synvia Open Higgsfield for campaign stills or supporting video; log model, provider, cost, prompt, and usage rights.
4. Generate consented narration in VoiceStudio and approve a short test before the full render.
5. Capture the real product in Recordly; combine narration and selected supporting assets.
6. Deploy the page to staging and audit it with OpenSEO.
7. Obtain human approval, publish, compare the production audit, and enable monitors.

### Character-led short film

1. Approve the story, character rights, voice rights, audience, budget, and content boundaries.
2. Use OpenHiggsfield Story Studio for its six-scene plan, review, estimate, and assembly.
3. Use VoiceStudio only when a separate permitted narration/dubbing pass is needed.
4. Use Recordly only if the deliverable also needs a behind-the-scenes or product walkthrough; it is not required for film assembly.
5. Publish through a reviewed page and use OpenSEO for the page, metadata, previews, crawlability, and monitoring—not for judging film quality.

### Repeatable tutorial pipeline

1. Maintain a reusable tutorial brief and action script.
2. Record a deterministic demo account and workflow with Recordly.
3. Transcribe or dub with VoiceStudio, then manually verify technical terms and timestamps.
4. Use Synvia Open Higgsfield sparingly for original supporting visuals where real product capture cannot explain the concept.
5. Publish with transcript, captions, descriptive metadata, and accessible page structure.
6. Use OpenSEO to catch technical/on-page regressions and broken resources after every material update.

## AI operating brief

Paste or adapt this in a new AI chat:

> Read this guide before selecting tools. Start from the approved brief, audience, facts, deliverables, deployment target, hardware, provider budget, privacy requirements, licenses, and consent records. Do not install every repository. Use the smallest compatible set and choose only one Open Higgsfield path unless a documented file handoff justifies both. Inspect each selected repository's current README, license, security guidance, and model/provider terms before installation. Never expose API keys, authentication secrets, private recordings, reference voices, customer data, or unpublished media. Treat remote install commands and MCP/API access as privileged code and review their scope. Track the source, prompt, model, provider, cost, license, consent, and human approval for every generated asset. Test one small handoff before a full batch. Keep humans responsible for claims, brand decisions, voice/likeness rights, paid generations, publication, and SEO changes. Report separately what was inspected, installed, executed, generated, tested, and approved.

## Decision checklist for an AI agent

1. What is the exact final deliverable and who approves it?
2. Are the product claims supported and safe to publish?
3. Is broad media generation or a focused character-to-film workflow required?
4. What local hardware is available, and which work will use paid cloud providers?
5. What is the maximum provider budget, and who authorizes spending?
6. Are voice samples, character art, likenesses, fonts, music, and source media owned or licensed for this use?
7. Which model/provider terms apply to each generated asset?
8. What file or API contract connects each selected tool?
9. Has one representative handoff been tested before batch production?
10. Where will keys, generated assets, recordings, reports, and backups be stored?
11. What must be redacted from screen recordings and agent context?
12. Which OpenSEO findings are release blockers, and which require human judgment?
13. What remains source-reported, untested, early-stage, or platform-dependent?

## Security, rights, and adoption cautions

- **Secrets:** use environment variables, OS credential storage, or each app's documented secret mechanism. Never commit provider keys, auth secrets, encryption keys, or personal tokens to the vault or an asset manifest.
- **Remote installers and agents:** inspect one-line installers before running them. An MCP server, local API, CLI, or agent tool expands the actions an AI client can perform; expose only necessary tools and keep destructive or paid actions behind confirmation.
- **Voice and likeness:** obtain explicit permission to clone or imitate a real person's voice or appearance. The ability to generate media is not proof of consent or legal rights.
- **Models and outputs:** an application's open-source license does not override model licenses, provider terms, regional restrictions, trademarks, copyright, privacy rights, or commercial-use limits.
- **AGPL software:** VoiceStudio and Recordly require deliberate review if modified, redistributed, embedded, or offered as a network service. Their generated outputs are not automatically AGPL, but bundled assets/models and other inputs may have separate rules.
- **Public deployment:** configure authentication, HTTPS, rate limits, backups, retention, email delivery, privacy terms, and secret rotation before exposing any self-hosted studio or audit service.
- **SEO:** do not use audit scores to justify deceptive content, keyword stuffing, doorway pages, automated plagiarism, or unauthorized crawling. Respect site ownership, robots policies, rate limits, and applicable terms.
- Re-check every repository and dependency license at the exact commit/version adopted by a real project.

## Verification status

**Verified:** all ten canonical repositories were accessible on 2026-12-12. Their root README and license files were inspected at the commits recorded above. `debpalash/VoiceStudio` was selected as the upstream VoiceStudio rather than one of several forks/namesakes. `alexsilver8/open-seo` was selected as the self-hosted audit/crawler project matching the submitted OpenSEO name. Both distinct Open Higgsfield projects are documented to preserve the naming ambiguity rather than silently choosing the wrong one.

**Not performed:** none of these repositories was installed, executed, connected to an AI client, given credentials, used for a paid generation, benchmarked, or tested as an integrated stack during this documentation pass. All workflow connections above are planning guidance and must be proven with representative files on the target machine.
