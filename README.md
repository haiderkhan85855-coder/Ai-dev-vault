# AI-Dev-Vault

A **private, reusable development knowledge base** for multiple AI-assisted projects: living project handoffs, approved decisions, research, practical rules, and reusable assets, code, and animations.

**AI assistants and collaborators: read [AGENTS.md](AGENTS.md) first.** The owner authorizes targeted updates to living project documents when confirmed decisions or progress arise during an active chat. **The newest confirmed decision replaces obsolete versions in all current documents; Git history retains prior versions.** `README.md` and `AGENTS.md` remain protected governance documents.

## Directory map

- [`projects/`](projects/README.md) — Separate folder per project; current state, decisions and roadmap.
- [`rules/`](rules/README.md) — Cross-project workflow, engineering and security practices; includes [project blueprint workflow](rules/PROJECT-BLUEPRINT-WORKFLOW.md).
- [`research/`](research/README.md) — Sourced findings and investigations usable beyond one project.
- [`shared-resources/`](shared-resources/README.md) — Reusable code, art and animation resources with provenance and testing notes, plus [visual blueprint](shared-resources/templates/PROJECT-BLUEPRINT-TEMPLATE.md) and [portable workspace](shared-resources/templates/PROJECT-WORKSPACE-TEMPLATE.md) templates.

### Current project
- [Chromix](projects/Chromix/MASTER.md) — Godot water-sort game; initial context handoff, [visual blueprint](projects/Chromix/BLUEPRINT.md) and [tools/asset map](projects/Chromix/WORKSPACE.md), to be verified against the actual project.
- **Scrim** — Separate existing repository; no Scrim content has been copied or changed here.

## Use in a new AI chat
Ask: **“Read `README.md` and `AGENTS.md` from my private `Ai-dev-vault` GitHub repository. For Chromix, read the current `MASTER.md`, `DECISIONS.md`, `ROADMAP.md`, `BLUEPRINT.md`, and `WORKSPACE.md`; inspect relevant research and accessible source files before making technical claims. Continue from the last verified next step. Synchronize project handoffs after confirmed decisions and verified progress, but don't change code, other repositories or protected governance rules without my separate approval.”**

For another project, substitute its folder name. Connected access must be available in that chat; reading these files is not automatic.

## First understand, then plan visually
Before significant work on a project, read the relevant project handoff, decisions and blueprint, understand its entire documented scope and source structure, and inspect the code/configuration relevant to the task. Use a living `BLUEPRINT.md` with an editable Mermaid diagram and milestone tracker for each substantial project. Update it when confirmed decisions, dependencies or verified progress change. Read [the workflow](rules/PROJECT-BLUEPRINT-WORKFLOW.md); do not pretend to have audited all code without doing so, and do not turn unapproved proposals into requirements.

## Portable tools and asset handoff
Each substantial project should have a `WORKSPACE.md` listing tools and versions, AI/editor roles, source and local paths, key assets and how to inspect/test/run work. Read it when moving between AI assistants or opening a project in a new chat. Mark unverified locations clearly; a path in GitHub does **not** give an AI assistant access to the owner's computer. Keep the file synchronized with confirmed environment or asset changes and never include credentials.

## Ongoing AI maintenance and useful-file curation
When collaborating in an active chat, **update this repository after meaningful, confirmed milestones**: new decisions, changed plans, tested implementations, research conclusions, blockers, or project handoff progress. Routine project-document updates do not need a fresh permission request. Ensure the current documents consistently express **only the latest approved decision**; earlier values remain recoverable in Git history.

AI collaborators should also **notice material worth preserving for future projects**—for example, original reusable systems, tested snippets, templates, effective animations/UI patterns, security notes, or well-supported research. When suitable, create concise, clearly documented resources in `research/`, `rules/` or `shared-resources/` under the owner's standing authorization. Include source, license/ownership, applicability, version, and validation status. Prefer distilling or linking to material over copying full projects or duplicating large files. Get separate approval before transferring major source files, binary assets or content with unclear rights.

This is **not** automatic background syncing: make these updates only while actively working in a chat with an accessible GitHub connection. After material changes, briefly state which vault documents were updated.

## Maintenance
Project documents are *living handoffs*, maintained under the owner's standing authorization after confirmed meaningful milestones. Replace outdated decisions in active docs rather than keeping conflicting old values. Store actual source code in its project repository unless a small, reusable and licensed component is intentionally promoted here. Never commit credentials or unlicensed third-party assets.
