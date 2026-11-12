# Ushaq ul Quran Online Academy — Problem & Action Log

## Quick index

| ID | Date | Goal / difficulty | Current outcome | Verification | Detail |
|---|---|---|---|---|---|
| UQ-001 | 2026-11-12 | Produce safe hero imagery | Solved | Images reviewed; alpha inspected | [UQ-001](#uq-001-hero-assets) |
| UQ-002 | 2026-11-12 | Build bilingual three-page MVP | Partial | Static and HTTP checks passed; visual QA unavailable | [UQ-002](#uq-002-bilingual-site-mvp) |
| UQ-003 | 2026-11-12 | Publish to ChatGPT Sites | Blocked | Exact credential error recorded | [UQ-003](#uq-003-sites-publication) |
| UQ-004 | 2026-11-12 | Add vault project handoff | Solved | GitHub project folder committed | [UQ-004](#uq-004-vault-handoff) |
| UQ-005 | 2026-11-13 | Add local-running source mirror | Solved | Source and web assets committed | [UQ-005](#uq-005-local-source-mirror) |

## UQ-001 — Hero assets
- **Goal:** Create boy, girl, and teacher visuals without visible laptop screens, open Quran pages, or generated scripture.
- **Action:** Generated three matching transparent PNG cutouts and checked corner alpha values.
- **Result:** Three assets integrated into the hero carousel.
- **Verification:** Generated images were reviewed in the active chat; PNG alpha channels were inspected programmatically.
- **Lesson:** For religious educational imagery, hide screens and scripture pages to avoid fabricated UI or incorrect sacred text.

## UQ-002 — Bilingual site MVP
- **Goal:** Build a polished two-to-three-page Urdu website with English conversion.
- **Action:** Implemented Home, Courses, Contact; RTL/LTR switching; persistent language preference; floating language control; accessible carousel; honest disconnected form.
- **Result:** Local MVP implemented.
- **Verification:** `node --check` passed; static quality sweep reported 0 failures and 0 open warnings; every page and asset returned HTTP 200 locally. Browser screenshot QA was unavailable.
- **Next:** Perform desktop, tablet, and phone browser QA.

## UQ-003 — Sites publication
- **Goal:** Push source to the Sites-bound private repository and deploy.
- **Initial evidence:** The helper failed with `schannel: AcquireCredentialsHandle failed: SEC_E_NO_CREDENTIALS (0x8009030e)`.
- **Action:** Retried with a fresh short-lived credential. The external security layer then required explicit owner approval before source publication.
- **Result:** Blocked; no production deployment is claimed.
- **Next:** Obtain explicit owner approval for the private source upload and deployment.

## UQ-004 — Vault handoff
- **Goal:** Give future AI sessions a reliable project entry point.
- **Action:** Created a dedicated project folder with master handoff, current decisions, roadmap, blueprint, workspace map, and work log.
- **Result:** Documentation added without changing protected root governance or unrelated project files.
- **Verification:** GitHub commit and folder links recorded in the active conversation.


## UQ-005 — Local source mirror
- **Goal:** Make the full website runnable after cloning Ai-dev-vault.
- **Authorization:** Owner explicitly requested a separate folder containing all local-running files on 2026-11-13.
- **Action:** Added `local-site/` with the three pages, CSS, JavaScript, hosting manifest, dependency-free Node server, logo, and three web-optimized transparent hero assets.
- **Result:** The site can run with `node serve.mjs` and no package installation.
- **Verification:** Text source and binary assets were committed through the connected GitHub integration; branch update succeeded.
- **Lesson:** Keep high-resolution generation masters outside the knowledge vault while storing practical web-optimized runtime assets with the reproducible source.
