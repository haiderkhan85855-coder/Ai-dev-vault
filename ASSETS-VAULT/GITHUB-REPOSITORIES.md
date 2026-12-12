# GitHub Repositories

Useful GitHub projects for reusable components, UI examples, game development, and tools. When a project has a website or live demo, both links are listed here so we can preview it and inspect its source.

| Name | GitHub repository | Website / Demo | What it is for | What we can do with it |
|---|---|---|---|---|
| React Bits | https://github.com/DavidHDev/react-bits | https://reactbits.dev/ | Animated React component collection | Browse and reuse animated text, backgrounds, cards, and effects |
| Aceternity UI | https://github.com/aceternity/ui | https://ui.aceternity.com/ | UI components and blocks | Preview and use components for modern websites |
| Magic UI | https://github.com/magicuidesign/magicui | https://magicui.design/ | Animated React component library | Browse and add buttons, effects, cards, and page sections |
| Motion Primitives | https://github.com/ibelick/motion-primitives | https://motion-primitives.com/docs | Reusable animation components | Preview and build animated tabs, dialogs, and transitions |
| Animate UI | https://github.com/imskyleen/animate-ui | https://animate-ui.com/docs | Animated React components | Preview and add interactive buttons, menus, and dialogs |
| React Three Fiber | https://github.com/pmndrs/react-three-fiber | https://docs.pmnd.rs/react-three-fiber | React renderer for Three.js | Build interactive 3D scenes with declarative React components; match R3F v8 with React 18 or v9 with React 19 |
| Liquid Glass React | https://github.com/rdev/liquid-glass-react | https://liquid-glass.maxrovensky.com | Apple-style liquid-glass effect for React | Wrap UI elements in configurable refractive glass; Safari and Firefox have partial effect support |
| Shader Gradient | https://github.com/ruucm/shadergradient | https://www.shadergradient.co/ | Customizable animated 3D gradients for React, Figma, and Framer | Add configurable shader-gradient backgrounds and interactive visual effects; check the current React/Three Fiber compatibility matrix |
| Paper Shaders | https://github.com/paper-design/shaders | https://shaders.paper.design/ | Lightweight, customizable canvas shader effects | Add animated or static mesh gradients and other shader visuals in React or vanilla JavaScript |
| live-edit | https://github.com/lakshya1282/live-edit | https://live-edit-landing.vercel.app/ | Open-source visual editing layer for local web projects, designed for AI coding-agent workflows | Edit text directly on a running localhost site and write unique matches into JSX, TSX, Vue, Svelte, Astro, HTML or JSON source; queue structural edits such as duplicate/delete for an AI agent to apply |
| Andrej Karpathy Skills | https://github.com/multica-ai/andrej-karpathy-skills | — | Compact coding-agent behavior guidelines inspired by Andrej Karpathy's observations | Give Claude Code and Cursor clearer rules for surfacing assumptions, simplifying solutions, making surgical edits, and verifying goal-based success criteria |
| reverse-skill | https://github.com/zhaoxuya520/reverse-skill | https://reverse.apivix.com/ | Client-neutral cybersecurity skills router for authorized reverse engineering, mobile/app analysis, binary analysis, web/API security, malware analysis, CTFs and penetration-testing workflows | Help a coding agent choose documented methodologies and tools for an in-scope security task; review its scope gates, evidence workflow, platform setup and safety requirements before use |
| Public APIs | https://github.com/public-apis/public-apis | — | Community-curated directory of public APIs across many domains, plus a separate catalog of MCP servers for AI agents | Discover candidate APIs and MCP integrations for app features; compare descriptions, authentication, HTTPS/CORS or MCP transport/install details, then verify current docs, pricing, limits and terms with each provider |
| GameUIStyleGallery | https://github.com/islee23520/GameUIStyleGallery | — | Game UI style examples | Get ideas for game menus, HUDs, and visual styles |
| Godot Game Template | https://github.com/Godot-Stammtisch-Karlsruhe/godot-game-template | — | Godot 4 starter project with modular UI | Study its UI screen structure and settings |
| Awesome Gamedev | https://github.com/FronkonGames/Awesome-Gamedev | — | Curated game development resources | Find more tools and UI/UX resources for games |
| Screenshot to Code | https://github.com/abi/screenshot-to-code | — | Converts screenshots into frontend code | Use a UI screenshot as a starting point for a webpage |

A dash means no separate preview website is listed. These projects are references and tools, not automatically compatible drop-in components for every app. Check current framework versions and repository licenses before integrating code. The inspected repositories identify React Three Fiber and Shader Gradient as MIT-licensed, Liquid Glass React as MIT-licensed, Paper Shaders as Apache-2.0, and live-edit as MIT-licensed according to their README or license information; verify current license files before distribution.

## Coordinated repository stacks

- [UI Libraries and 60fps Design Reference](RESOURCE-GUIDES/UI-LIBRARIES-60FPS-DESIGN-REFERENCE.md) — pre-build instructions for researching UI libraries and studying app motion in 60fps.design; intended URL match remains provisional because the user gave only “UI libraries / 60fps.”
- [Color Exploration Design Reference](RESOURCE-GUIDES/COLOR-EXPLORATION-DESIGN-REFERENCE.md) — a pre-build color-planning guide for AI chats. It links the requested site, describes palette/gradient/contrast workflows, and records the current uncertainty about its associated source.

- [AI Creative Production Stack](RESOURCE-GUIDES/CREATIVE-PRODUCTION-STACK/README.md) — detailed AI-oriented guide to using tldraw, Hairline, p5.js, ManimGL, Sculta, CADCraft, Anatomy, Logo Design Skill, Awesome DESIGN.md, Oil UI, Bang Motion, Matter.js, FilmCraft, HyperFrames, and Remotion as a selective end-to-end toolbox. Includes canonical-link corrections, workflow roles, integration boundaries, recommended recipes, verification status, and license cautions.
- [AI Content Operations Stack](RESOURCE-GUIDES/AI-CONTENT-OPERATIONS-STACK/README.md) — detailed AI-oriented guide to using OpenJarvis, two independent Open Higgsfield variants, Recordly, VoiceStudio, and OpenSEO as a selective pipeline for briefs, generated media, permitted narration, product demos, technical/on-page audits, and monitoring. Includes canonical repositories, file-first handoffs, provider-cost controls, secret handling, rights/consent checks, and verification status.

## live-edit notes

The live-edit repository README describes a zero-dependency Node.js 18+ local reverse proxy with a browser overlay. It binds to localhost, writes uniquely matched text changes to local source files, and queues structural changes for an AI coding agent. The landing-page demo also describes the tool as local-only and shows the editing workflow. It does not directly edit a production website; use it with a local development server and review all code changes. See the repository README for setup and supported workflows.

## Andrej Karpathy Skills notes

The repository provides four behavioral principles for coding agents: **Think Before Coding** (state assumptions, expose ambiguity and ask when unclear); **Simplicity First** (avoid unrequested features and speculative abstractions); **Surgical Changes** (limit edits to the task and avoid unrelated refactors); and **Goal-Driven Execution** (define observable success criteria and verify them in a loop).

It includes a root `CLAUDE.md`, a Cursor rule at `.cursor/rules/karpathy-guidelines.mdc`, a reusable skill, and `CURSOR.md` explaining setup. The README documents Claude Code plugin, per-project `CLAUDE.md`, and Cursor paths. **Check the install commands before running them:** the README's marketplace and raw-file examples reference `forrestchang/andrej-karpathy-skills`, while the submitted repository URL is `multica-ai/andrej-karpathy-skills`. Confirm the intended upstream and current installation path rather than blindly copying those commands. The README states MIT licensing; confirm the repository's current license file before redistributing copies.

## reverse-skill notes

The README describes a client-neutral routing package for security analysis. Its workflow starts with global rules and a primary routing ladder, initializes a case with an authorization/scope record, routes to a scenario skill and tools, and records a timeline plus evidence-to-finding-to-path trace before reporting. It lists Android/APK, iOS/mobile, executable and library binaries, frontend JavaScript, malware/YARA, CTF, firmware/IoT, API/GraphQL, supply-chain and LLM security among its scenarios.

Prerequisites listed by the README include Java/JDK, Node.js 22.12+, Python 3.x and a compatible AI coding client. It provides Windows, Linux/macOS and Kali tool-index refresh scripts, plus Docker documentation. The README says its core is client-neutral and documents an optional Codex adapter. It reports 44 routing rules, 221 regression benchmark cases and 45 tracked core skill modules; these are repository-stated figures and may change.

**Safety and scope:** the project README explicitly limits intended use to lawful security research, education, CTFs and systems the user owns or are authorized to assess. Do not run scans, exploit attempts, reverse-engineering actions against third-party targets, or automated tool installation without an explicit authorized scope. Read `README_AI.md`, `RULES.md`, `skills/MASTER-ROUTING.md`, the security policy and installation/download security guidance before an agent uses it. Its README states the main project is MIT-licensed but identifies GPLv3 and AGPL-3.0 components/dependencies; review each component's license before copying or redistribution. This entry is a high-level catalog description, not approval to execute the toolkit.

## Public APIs notes

The repository describes itself as a manually curated community list of public APIs spanning many domains. The README also has a distinct **MCP Servers** section: MCP servers expose tools to AI clients (such as Claude, Cursor and VS Code), and the catalog records details such as authentication, transport (`stdio` or HTTP), and installation/discovery links. Do not confuse an ordinary web API with an MCP server; they are integrated differently.

Use the directory to shortlist services, not as proof that an API is free, reliable, production-ready, or still available. Before choosing one, open the provider's official documentation and check authentication/key handling, pricing and free-tier limits, rate limits, data licensing/privacy, uptime, terms of service, HTTPS support and (for browser-side calls) CORS. Treat API keys as secrets and keep them server-side unless the provider explicitly documents a safe public-key model. For MCP servers, verify the server's source, permissions, transport, authentication and tool behavior before connecting it to an agent. The list is community-maintained and can change; confirm details with each provider.
