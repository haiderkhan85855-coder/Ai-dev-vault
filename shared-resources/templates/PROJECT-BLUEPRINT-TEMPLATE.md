# [Project Name] — Living Project Blueprint

**Status:** Template; replace brackets with verified project-specific information.
**Last reviewed:** [YYYY-MM-DD] — **Source snapshot:** [repository and commit or unverified]
**Project goal:** [desired outcome]  
**Target audience and platform:** [who, where]  
**Success criteria:** [observable acceptance tests]  
**Current phase:** [phase] — **Next action:** [one concrete action]

## Visual roadmap
This Mermaid diagram is editable text and renders as a flowchart on GitHub. Change phases for the domain; the example is NOT proof that they exist or are approved.

```mermaid
flowchart TD
    A["Discover goals and constraints"] --> B["Research and feasibility"]
    B --> C["Approve scope and architecture"]
    C --> D["Build minimum viable version"]
    D --> E["Test and validate"]
    E --> F{"Meets acceptance criteria?"}
    F -- No --> G["Investigate and improve"]
    G --> E
    F -- Yes --> H["Release preparation"]
    H --> I["Launch and monitor"]
    I --> J["Maintain and iterate"]
```

## Phase and dependency tracker

| Phase | Deliverable and acceptance evidence | Depends on | State | Evidence / issues |
|---|---|---|---|---|
| Discovery | [clear goal/constraints] | None | Proposed | Not verified |
| Feasibility | [tests/research] | Discovery | Proposed | Not verified |
| Scope/design | [approved approach] | Feasibility | Proposed | Not verified |
| MVP | [working minimum version] | Scope/design | Proposed | Not verified |
| Validation | [tests passed] | MVP | Proposed | Not verified |
| Release | [release checklist] | Validation | Proposed | Not verified |
| Maintenance | [monitoring/improvements] | Release | Proposed | Not verified |

States: Proposed / Approved / In progress / Blocked / Implemented (not tested) / Verified complete / Not applicable. Do not claim completion from text alone.

## Current decisions and constraints
- [Link to DECISIONS.md for approved choices; don't duplicate conflicting versions]

## Biggest risks and open questions
- [Risk and mitigation]
- [Unverified assumptions]

## Last verified checkpoint
- [Date, evidence, last working step]

## Next action
- [One small actionable task with completion check]

## Related documents
- `MASTER.md` — project-specific file; link this after copying the template
- `DECISIONS.md` — project-specific file; link this after copying the template
- `ROADMAP.md` — project-specific file; link this after copying the template
- `WORKSPACE.md` — tools and asset paths; link this after copying the template
