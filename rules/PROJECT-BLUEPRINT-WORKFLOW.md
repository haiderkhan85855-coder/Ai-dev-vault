# Project Understanding and Living Blueprint Workflow
Status: owner-requested cross-project procedure, established 2026-11-10.

## Goal
Every substantial project should have a human-readable **visual end-to-end roadmap** plus written milestones, dependencies, decisions, evidence, and the next action. It is a navigation tool, **not proof of implementation**.

## At project start or first handoff
1. Read root `README.md`, `AGENTS.md`, then **all project-level handoff/decision/roadmap documentation relevant to the current project**. Inspect the directory tree and key configuration, entry points, dependency manifests and architecture; inspect code/assets/test files as necessary to build a trustworthy understanding. Never claim to have read an entire project without actually doing so. For large projects, inventory the whole structure, then inspect critical and task-relevant files in depth; mark remaining gaps.
2. Record the project's purpose, audience, constraints, technology, known source-repository location, verified existing state, risks, and acceptance criteria.
3. Separate **proposed**, **owner-approved**, **implemented**, **tested**, and **unverified** work. An idea is not an approved decision, and a plan is not a completed feature.
4. Before consequential implementation, sketch the intended journey from discovery and architecture through MVP, testing, launch, and post-launch maintenance (adapt phases to the project's domain; don't impose game-specific phases on other work).
5. Create/update `projects/<name>/BLUEPRINT.md` using `shared-resources/templates/PROJECT-BLUEPRINT-TEMPLATE.md`. Include an editable Mermaid flowchart embedded in Markdown, milestone table, dependencies, actual verification status, risks, and clear next step. The diagram and table must describe the same current plan. GitHub renders Mermaid directly, like a visual diagram, without maintaining a manually exported SVG.
6. Review significant assumptions and dependencies with the owner when needed. Do not freeze speculative tasks as requirements or block small work on premature grand planning.

## While project work progresses
- After a confirmed major decision, phase change, blocker, or tested milestone, update the **relevant** project's BLUEPRINT, ROADMAP, MASTER and DECISIONS consistently, within standing vault-maintenance authorization.
- If an approved decision supersedes an old one, remove the obsolete instruction and misleading diagram edges from active files; Git history retains earlier versions. Update affected dependencies and acceptance criteria.
- Mark milestones completed **only after evidence**, e.g. source commit, build/test result or direct verified observation; use "unverified" when access is unavailable.
- Every complex handoff should identify: current phase, last verified achievement, blocked dependencies, priority next step, and links to evidence. For simple edits, avoid lengthy new planning ceremonies.
- Don't read all code on every chat; re-read current handoff, compare source changes since last verified point, and inspect files relevant to the requested task. Re-audit deeply if the baseline is stale, contradictory, or high risk.
- Do not autonomously edit production source, other repositories, protected documents outside the owner's approval, or claim continuous background syncing.

## Evaluation and troubleshooting gates
- Before important work: identify desired outcome, trade-offs, assumptions, dependencies and how success will be tested.
- When things fail: reproduce -> gather evidence -> identify likely root cause -> apply smallest justified fix -> re-test for regressions.
- Before saying "done": state what was changed, what was actually checked, what passed/failed, and what remains unverified.
- Avoid duplicated sources of truth: the BLUEPRINT visualizes the phases; the existing ROADMAP describes tasks; DECISIONS holds current approved choices; MASTER describes current state.

## Research references
- [Mermaid project](https://github.com/mermaid-js/mermaid): editable diagrams as text.
- [GitHub documentation: Mermaid in Markdown](https://docs.github.com/en/get-started/writing-on-github/working-with-advanced-formatting/creating-diagrams).
- [planning-with-files](https://github.com/OthmanAdi/planning-with-files): durable file-based plans and handoffs; adapt the idea, do not copy a third-party workflow wholesale.

The instructions here are project management conventions, not permission to run unattended work or override existing safety constraints.
