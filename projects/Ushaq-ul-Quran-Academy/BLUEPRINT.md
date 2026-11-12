# Ushaq ul Quran Online Academy — Living Project Blueprint

**Last reviewed:** 2026-11-13 — **Source snapshot:** local workspace plus `local-site/` on Ai-dev-vault `main`  
**Project goal:** Publish a bilingual online Quran academy website.  
**Target audience and platform:** Families and learners on responsive web browsers.  
**Success criteria:** Urdu and English both work, all three pages load, contact details are accurate, responsive QA passes, and a production URL is verified.  
**Current phase:** Local MVP validation — **Next action:** approve and complete the private Sites source push.

## Visual roadmap

```mermaid
flowchart TD
    A["Logo, audience, and content constraints confirmed"] --> B["Generate respectful transparent hero portraits"]
    B --> C["Build Urdu-first three-page static site"]
    C --> D["Add English translation and RTL/LTR switching"]
    D --> E["Static and local HTTP validation"]
    E --> F{"Browser QA and production deploy complete?"}
    F -- "No" --> G["Approve source push and resolve deployment"]
    G --> H["Desktop, tablet, and phone visual QA"]
    H --> I["Add confirmed contact and course facts"]
    I --> F
    F -- "Yes" --> J["Launch review"]
    J --> K["Maintain content and enrollment workflow"]
```

## Phase and dependency tracker

| Phase | Deliverable and acceptance evidence | Depends on | State | Evidence / issues |
|---|---|---|---|---|
| Discovery | Brand, audience, language, and page scope | None | Verified complete | Owner supplied logo and explicit UX decisions |
| Asset direction | Three respectful transparent hero portraits | Discovery | Verified complete | PNG alpha channels inspected; content reviewed in chat |
| MVP | Home, Courses, Contact with bilingual behavior | Asset direction | Implemented (not visually tested) | Source exists locally and under `local-site/`; JavaScript syntax passed |
| Static validation | Files and routes respond; quality sweep clean | MVP | Verified complete | 0 static failures/warnings; HTTP 200 checks |
| Visual validation | Desktop, tablet, phone screenshots and interaction review | MVP | Blocked | Browser screenshot tooling unavailable |
| Deployment | Private Sites production URL | Static validation + owner approval | Blocked | Windows credential failure and external approval gate |
| Content completion | Real contact, course, schedule, fee, teacher details | Owner facts | Proposed | Required facts not supplied |
| Launch | Owner-reviewed production site | Visual validation + deployment + content | Proposed | Not reached |

## Current decisions and constraints
See [DECISIONS.md](DECISIONS.md). No generated Quran page text, no visible laptop screen, no invented testimonials, prices, schedules, or contact details.

## Biggest risks and open questions
- Generated assets are verified for the current composition but final production crops remain untested.
- External Google font loading may fail; production fallback must be visually checked.
- Contact and curriculum copy is provisional until owner facts arrive.
- A deployed URL does not by itself prove mobile visual quality.

## Last verified checkpoint
2026-11-12: local source checks and local HTTP route/asset checks passed.

## Next action
Owner explicitly approves the private Sites source upload and deployment; then verify the returned production URL.

## Related documents
- [MASTER.md](MASTER.md)
- [DECISIONS.md](DECISIONS.md)
- [ROADMAP.md](ROADMAP.md)
- [WORKSPACE.md](WORKSPACE.md)
- [WORK-LOG.md](WORK-LOG.md)
