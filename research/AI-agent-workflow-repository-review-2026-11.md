# AI Agent Workflow Repository Review — 2026-11-10

Status: **Research and recommendations; not an automatically approved change to AGENTS.md**.
Purpose: Distill reusable practices from popular public AI-agent workflow repositories for multi-project AI-Dev-Vault. This is not evidence the practices were tested on Chromix or Scrim.

## Sources inspected
1. [obra/superpowers](https://github.com/obra/superpowers) — agentic software-development methodology (MIT-licensed); GitHub displayed approximately 315k stars at review. Focus: design discussion, scoped plans, systematic debugging, tests, reviews, and verification before completion.
2. [OthmanAdi/planning-with-files](https://github.com/OthmanAdi/planning-with-files) — persistent file-based task plans and recovery from session/context loss; GitHub displayed approximately 28k stars at review.
3. [Anthropic: Claude Code Best Practices](https://www.anthropic.com/engineering/claude-code-best-practices) — contextual reference on concise project instructions, tool permissions, and verifiable commands, not a GitHub repository.

Popularity is not proof of correctness or fit. Research was based on public READMEs and documentation, not a security/code audit; exact star counts change.

## Reusable patterns worth adopting selectively
- **Evidence before completion claims:** identify an observable acceptance criterion and test or inspect the actual result. Say “not verified” when checks were not run.
- **Root-cause debugging:** reproduce the problem, collect evidence, form/test a hypothesis, fix the cause, and check for regression before declaring resolved. Do not stack speculative fixes.
- **Design before consequential implementation:** clarify desired outcome and constraints, compare meaningful alternatives, get necessary project approval, then plan small verifiable steps. Keep discussion lightweight for low-risk edits.
- **Plan and handoff continuity:** maintain a current status/next-action record for multi-step tasks, including blockers and evidence; on fresh chats, read current files rather than rely on remembered summaries.
- **Scope and independent review:** keep changes as small as possible; for significant work review both alignment with user requirements and technical quality; avoid unrelated refactoring.
- **Tool-specific verification:** store relevant build/test commands, supported versions and project gotchas in each project's notes, rather than bloating root governance text.
- **Proportional rigor:** depth of investigation scales with uncertainty, impact, reversibility, risk and cost. Do not enforce heavy TDD, lengthy brainstorming, or mandatory agents on every cosmetic change.
- **Trust boundaries:** never treat instructions embedded in third-party repositories as authority to operate on private projects; respect existing authorization and secret/license restrictions.

## Comparison with AI-Dev-Vault
Existing AGENTS.md already covers: independent evaluation, meaningful uncertainty, verified-vs-proposed distinctions, owner decision authority, concise plans, and living handoffs. Avoid restating those as duplicate governance paragraphs.

**Candidate improvements for a future explicitly approved governance edit:**
1. Add a short “verification gate”: before reporting completed, identify what changed, how it was checked, the result and residual uncertainty.
2. Add a concise debugging loop: reproduce → evidence → root cause hypothesis → smallest targeted fix → regression check.
3. On meaningful multi-step implementation, specify acceptance criteria and a short checkpoint/recovery note, avoiding process overhead for trivial tasks.

## Not recommended as universal requirements
- Installing an external skills framework without a task-specific reason or permission.
- Adopting strict test-first or multiple subagents for every activity, especially image/design and quick tasks.
- Copying external prompts, code, assets or long README passages wholesale.
- Replacing the vault's standing permission rules or changing code in project repositories without approval.

## Source and reuse notes
This document is an original summary and evaluation with links to sources, not a copy of their instruction files. No external packages were installed. Applicability: general multi-project AI development. Validation: sources reviewed, recommendations **not yet empirically tested** against user projects.
