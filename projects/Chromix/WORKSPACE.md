# Chromix — Workspace, Tools & Asset Map

**Recorded:** 2026-11-10 (Asia/Karachi)  
**Evidence:** Prior conversation, vault MASTER.md, and a 2026-11-10 developer implementation/test report; **no fresh access to the user's local E: drive, IDE, asset files, or actual Godot project**. Treat path and tool details as user-reported until verified.

## Tools and assistant roles
| Tool | Reported use | Verification |
|---|---|---|
| Godot (4.x reported in MASTER) | Engine for Chromix mobile water-sort game | Reported; exact installed version unverified |
| VS Code | Editor / development environment | Reported by owner in conversation; not directly inspected |
| Codex within VS Code | Assisted coding workflow | Reported by owner; current extension/access unverified |
| ChatGPT | Decisions, research, planning and handoff updates | Current collaboration; actual local computer access not implied |
| Claude | Possible future replacement/additional assistant | **Hypothetical, not established or installed** |
| AI-Dev-Vault | Portable cross-chat knowledge base | Current GitHub vault; does not contain full game source |

## Known or reported locations
| Item | Reported location | Current confidence |
|---|---|---|
| Local working project | `E:\WaterSort-Studio\game` | In existing MASTER.md; not inspected |
| Transparent glass tube image | `E:\WaterSort-Studio\game\assets\glass tube.png` | Reported saved/imported; actual filename, existence and scene integration not rechecked |
| Investigation reports | `E:\WaterSort-Studio\game\docs\deep-engine-investigation.md`, `docs\generator-source-audit.md`, `docs\validator-source-audit.md` | Reported; verify against source |
| Reported scripts | `scripts/puzzle_rules.gd`, `scripts/gameplay.gd`, `scripts/level_catalog.gd`, `tests/verify_levels.gd`; earlier also `tube_view.gd` | Four changed paths explicitly reported by developer; not independently inspected; `tube_view.gd` path unverified |
| Remote source-code repo | Unknown | **Do not assume vault is the game's source repository** |

## Latest reported test workflow (2026-11-10)
- Godot headless level verifier: reported exit `0` (exact command/version/log not supplied).
- Godot headless gameplay scene load: reported exit `0`; this alone does **not** test interactive UI behavior.
- Reported edge-case coverage includes invalid indices, same tube, empty/full tubes, mismatched colors, partial pours, move application, and win detection.
- Godot solver minima and independently labeled-state BFS (including full-source-to-empty moves) both reported **3, 7, 10, 11, 14**.
- Initial PowerShell quoting problems prevented two BFS launches; successful rerun used a temporary file removed afterward. Nonfatal certificate-store warning reported.
- **Do not invent the actual test command or claim the checks were independently reproduced here.** Obtain source/commands when needed.

## Practical handoff to any new AI assistant
1. First read [MASTER.md](MASTER.md), [DECISIONS.md](DECISIONS.md), [ROADMAP.md](ROADMAP.md), [BLUEPRINT.md](BLUEPRINT.md) and this file.
2. Do not ask the owner to repeat a reported path before checking the listed locations **if connected access to that filesystem exists**. If there is no local access, explain that the path is only a reference and request access or the needed file when necessary.
3. Before touching the PNG or changing Godot scenes/scripts, check actual file existence, exact spelling and scene resource references in the real project. No files were independently inspected in this vault update.
4. Follow the user's preference for concise, one-change-at-a-time coding tasks and prompts. Don't launch broad scans when targeted inspection suffices.
5. When the owner switches IDE, AI assistant, engine version or asset location, update this WORKSPACE and corresponding current handoff entries with the newest verified/reported reality. Don't preserve contradictory active paths; Git history records older versions.
6. Never send secret keys, tokens or private data into this vault. Local-drive paths help orientation but do not provide an assistant remote filesystem permissions.

## Next verification checklist
- Confirm whether Godot 4 installation version and actual project root match this note.
- Verify file names and glass-tube asset path by reading source project when authorized.
- Identify source-code repository, branch/commit and tested build commands.
- Verify whether Codex integration and asset import remain the current workflow.

**Status:** documentation handoff only. Neither local game files nor Scrim were modified.
