# Chromix — Living Visual Blueprint

**Status:** Provisional planning map; **NOT** a verified inspection of the Godot source code.  
**Last reviewed:** 2026-11-10, based only on current vault documents.  
**Source snapshot:** Not independently audited.  
**Purpose:** Guide development and ensure future AI chats can visualize the planned journey without assuming completion.

## Visual roadmap
```mermaid
flowchart TD
    A["Review current Godot project and existing research"] --> B["Verify scope, core architecture and decisions"]
    B --> C["Validate level generation and solving"]
    C --> D["Integrate and polish original tube visuals and input"]
    D --> E["Test progression, UX and mobile performance"]
    E --> F{"Core experience verified?"}
    F -- No --> G["Debug and improve"]
    G --> E
    F -- Yes --> H["Evaluate optional rewarded-ad help"]
    H --> I["Release preparation and QA"]
    I --> J["Launch only when owner approves"]
    J --> K["Maintain and improve"]
```

## Working phase
**Source reconciliation / verification is next**. The chart is a proposed sequence, not proof work is incomplete or complete.

| Phase | Intended outcome | State/evidence |
|---|---|---|
| Current-project audit | Check source tree, commit, implementation, tests | Not verified |
| Architecture and decisions | Confirm approved scope and constraints | Documented plans; source unverified |
| Level system | Deterministic level generation and solver validation | Planned verification |
| Visuals and input | Original tube assets, pouring animation and input | Planned verification |
| Quality | UX, progression, performance, regression checks | Planned verification |
| Monetization | Optional rewarded help without blocking core play | Planned; not approved as implemented |
| Release | Mobile build and QA | Future; owner approval required |

## Handoff and dependencies
- Read [MASTER.md](MASTER.md), [DECISIONS.md](DECISIONS.md) and [ROADMAP.md](ROADMAP.md) first.
- Source code and implementation have **not** been independently checked in this vault session.
- **Next action:** with the owner's permission and relevant Godot source access, inspect the project state and reconcile planned versus actually implemented/tested milestones.
- After confirmed decisions or verification, synchronize this blueprint and the existing living documents; preserve only the newest active owner decisions.
