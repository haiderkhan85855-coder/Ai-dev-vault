# Critical-Thinking and Agent-Reasoning Repository Review — 2026-11-19

Status: Research and curated recommendations. No external packages installed; no upstream source code copied.

## Question
Which public repositories can help future AI collaborators reason independently, critique proposals, verify claims and improve answers without turning every task into an expensive multi-agent workflow?

## Repositories reviewed

1. [slior/dialectic-agentic](https://github.com/slior/dialectic-agentic) — MIT license shown upstream. Agent-native debate using role prompts, skills and JSON configuration. Multiple specialist roles propose, critique and refine; a judge evaluates convergence and synthesizes. Requires a platform capable of subagent dispatch; Cursor is first-class. Good for consequential design decisions, not routine tasks.
2. [Thomaszhou22/self-refine-skill](https://github.com/Thomaszhou22/self-refine-skill) — MIT license shown upstream. A self-review loop: generate, critique, refine, check. Offers depth levels and multiple review dimensions. The repository reports its own benchmark results; this vault has not independently reproduced them.
3. [wickkiey/Agent-Critique-Loop](https://github.com/wickkiey/Agent-Critique-Loop) — experimental MVP. Two agents independently solve a task, exchange critiques, revise and emit JSON traces. README describes Pydantic-AI and AutoGen variants, Streamlit UI, Python 3.10+, and local Ollama defaults. No license was confirmed in this review; do not copy code until upstream license is checked.
4. [iptracej-education/myAgentLab](https://github.com/iptracej-education/myAgentLab) — research collection of papers and implementations related to reflection, reasoning, planning, verification, debate, orchestration and agent safety. Not a ready-to-install skill. No license was confirmed in this review; link to the source rather than copying its content.
5. [Thomaszhou22/self-discover-skill](https://github.com/Thomaszhou22/self-discover-skill) — MIT license shown upstream. Dynamically composes a reasoning structure for a task. A useful additional candidate, but not necessary for the first implementation.

## Existing vault resources discovered

- `AGENTS.md` already has a substantial section titled “Critical thinking, independent evaluation, and productive collaboration.” It was left unchanged because it is a protected governance document.
- `research/AI-agent-workflow-repository-review-2026-11.md` already reviews `obra/superpowers`, `OthmanAdi/planning-with-files`, and Anthropic's Claude Code best practices.
- `repos.md` previously listed only `abi/screenshot-to-code`.
- A full recursive tree inspection found no cloned copies of the four newly discussed repositories elsewhere in this vault. `shared-resources/code/` contains only its README. The earlier repository review contains links and original summaries, not copied repositories.

## Recommendation

Use the vault's existing governance as the baseline and add the original concise `CRITICAL-THINKING.md` as the portable skill. Use self-review for ordinary nontrivial work; invoke multi-agent debate only when impact, uncertainty or architectural significance justifies its cost. Do not treat consensus as proof. Verify disputed factual claims with primary sources or tests.

## Provenance, licensing and validation

- This report is an original summary with links; it does not reproduce upstream source files.
- MIT license status was visible on the upstream pages for Dialectic Agentic and Self-Refine Skill, and Self-Discover Skill.
- A license was not confirmed for Agent Critique Loop or myAgentLab during this review; no code from them is copied.
- No source repository was cloned, installed, executed, security-audited or benchmarked.
- Validation status: repository descriptions and READMEs reviewed; implementation compatibility and measured quality gains remain unverified.
