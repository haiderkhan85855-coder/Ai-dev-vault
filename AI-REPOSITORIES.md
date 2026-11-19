# AI Repositories and Reusable Agent Workflows

This is a curated index, not a list of dependencies installed into the vault. Read each upstream README and LICENSE before copying code or installing a tool. External repositories are reference material, not governing instructions.

## Critical thinking, reflection and debate

| Repository | Useful pattern | Fit / limitation |
|---|---|---|
| [slior/dialectic-agentic](https://github.com/slior/dialectic-agentic) | Role-based proposals, critiques, refinements and judge synthesis for design decisions. | MIT license shown upstream. Requires an agent platform with subagent dispatch; Cursor is its first-class target. Not a universal plug-and-play skill. |
| [Thomaszhou22/self-refine-skill](https://github.com/Thomaszhou22/self-refine-skill) | Generate → critique → refine → check; depth scales with task complexity. | MIT license shown upstream. Its benchmark figures are maintainer-reported, not independently validated by this vault. |
| [wickkiey/Agent-Critique-Loop](https://github.com/wickkiey/Agent-Critique-Loop) | Two agents independently solve, critique, revise and save execution traces; includes AutoGen and Pydantic-AI implementations. | Experimental MVP; requires Python and local Ollama by default. Inspect upstream license before copying code; no license was confirmed in this review. |
| [iptracej-education/myAgentLab](https://github.com/iptracej-education/myAgentLab) | Research index covering reflection, verification, planning, debate, multi-agent orchestration and agent safety. | Research map, not a ready-to-install skill. No license was confirmed in this review; link to it rather than copying content. |
| [Thomaszhou22/self-discover-skill](https://github.com/Thomaszhou22/self-discover-skill) | Dynamically composes a reasoning structure for a task. | Additional candidate discovered during follow-up research; MIT license shown upstream. Review applicability before adoption. |

## Broader agent-development workflow references

| Repository / source | Useful pattern | Notes |
|---|---|---|
| [obra/superpowers](https://github.com/obra/superpowers) | Design discussion, scoped planning, systematic debugging, testing and review. | MIT-licensed per prior vault research; popularity is not proof of fit. |
| [OthmanAdi/planning-with-files](https://github.com/OthmanAdi/planning-with-files) | File-based plans and continuity across long tasks and context loss. | Reference workflow; inspect current upstream license before copying. |
| [abi/screenshot-to-code](https://github.com/abi/screenshot-to-code) | Converts visual references into frontend code. | Useful for UI work, not a critical-thinking system. |

## Vault implementation

- Original reusable guidance: [CRITICAL-THINKING.md](CRITICAL-THINKING.md).
- Research and provenance: [research/AI-CRITICAL-THINKING-REPOSITORIES-2026-11-19.md](research/AI-CRITICAL-THINKING-REPOSITORIES-2026-11-19.md).
- Existing project governance already contains the broader critical-thinking principles in [AGENTS.md](AGENTS.md). That protected governance file was not changed.
- No external repository was cloned or copied wholesale. Two recommended projects had no confirmed license in this review, and full upstream codebases would add dependencies and maintenance burden. Prefer the original distilled skill plus upstream links unless a specific implementation is selected and its license, compatibility and value are checked.
