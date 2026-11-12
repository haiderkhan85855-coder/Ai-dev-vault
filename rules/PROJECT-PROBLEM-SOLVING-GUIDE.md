# Project Problem-Solving & Work Log — Reusable Guidance

**Established 2026-11-12 from owner request.** This is a **reusable documentation guide**, not a change to protected root governance or authorization for actions.

## Why
When a new person or AI joins a project, "feature done" is not enough. They need to see **what we tried, what failed, why we chose a workaround, what was actually tested, and which issues remain open**. Keep a lightweight chronological `WORK-LOG.md` alongside the project's existing handoff docs.

## Workflow for meaningful work
1. **Define** a concrete goal/symptom and distinguish observation from guess. Record exact relevant errors and constraints.
2. **Assess** options proportional to risk. Prefer a small, reversible, low-cost test before replacing an entire subsystem. If already verified, don't repeat investigation without reason.
3. **Act** within the owner's granted scope; identify the affected file/model/asset and preserve originals when appropriate.
4. **Check** the result using an appropriate test, screenshot, source diff or direct observation. Record **who** checked it. If visual or full-run quality remains unknown, say so.
5. **Decide**: solved, partly solved, blocked, or open; state a single justified follow-up. Don't label "solved" just because the code executed or the model moved.
6. **Capture a small reusable lesson** if one exists and add it to the project work log; promote a portable pattern to `research/` or `shared-resources/` only if useful beyond one project and provenance/rights are clear.

## Data boundaries
- **WORK-LOG.md:** chronological **how/why** with failed attempts and evidence. It can retain historical failed routes as history, clearly labeled, without presenting them as current directions.
- **MASTER.md:** latest state, stopping point and next step.
- **DECISIONS.md:** **only current approved** direction; not a history of superseded plans.
- **ROADMAP.md / BLUEPRINT.md:** current milestone status and dependencies.
- **WORKSPACE.md:** tool, asset, source and reproducibility map.
- **Git commits / external logs:** implementation/source-of-truth evidence when available.

## Quality and size
Log only meaningful incidents, decisions, experiments, blockers, and nontrivial fixes. Use one paragraph or compact bullets for small cases and a longer entry only for difficult ones. Have a quick-index table with **status and verification** for scanning. Include a project-specific unique ID (for example `PP-001` or `CH-001`), date, symptom/goal, approach, action, result, verification, learning, and next action.

**Avoid false evidence:** "Work reports 15 joints moving" is not a visual review of every animation frame. "Headless test exit 0" is not a screenshot. A plan is not implementation. Cite linked source/test evidence if available, and say "owner-provided report" if not independently verified.

See [the optional work-log template](../shared-resources/templates/PROJECT-WORK-LOG-TEMPLATE.md).

**Access/permission:** Writing project handoff logs while actively handling confirmed work fits existing vault-document permissions; it does **not** grant permission to change application source, other repositories, protected root documents, or spend credits.
