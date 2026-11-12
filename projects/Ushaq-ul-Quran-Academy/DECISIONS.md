# Ushaq ul Quran Online Academy — Current Decisions

**Last updated:** 2026-11-13

| Decision | Status | Reason / evidence |
|---|---|---|
| Build a three-page website: Home, Courses, Contact | Implemented locally | Owner requested a two-to-three-page site; three pages separate discovery, curriculum, and enrollment |
| Urdu is the default language with a complete English switch | Implemented locally | Explicit owner decision |
| The language control starts in the header and becomes floating after scroll | Implemented locally | Explicit owner interaction request |
| Derive the design from the supplied logo | Implemented locally | Dominant sampled colors: deep emerald, warm gold, ivory, and black |
| Rotate three transparent hero portraits | Implemented locally | Explicit owner decision; portraits are boy learner, girl learner, and teacher |
| Hero visuals must show no visible laptop screen and no open Quran text | Implemented in generated assets | Explicit owner correction to prevent incorrect generated content |
| Use respectful, minimal learning props and no readable generated scripture | Implemented in assets and prompts | Content-accuracy safeguard |
| Contact form must not claim submission until an endpoint exists | Implemented locally | No backend or contact endpoint has been supplied |
| Keep unknown contact data as visible missing-fact slots | Implemented locally | Avoid inventing WhatsApp or email details |
| Store the project handoff in its own Ai-dev-vault project folder | Implemented | Explicit owner instruction on 2026-11-12 |
| Store a self-contained local-running copy under `local-site/` | Implemented | Explicit owner authorization on 2026-11-13; web-optimized assets keep the vault copy practical |

## Not yet decided
- Final WhatsApp number and email.
- Confirmed course names, curriculum, schedule, prices, teacher profiles, and enrollment workflow.
- Whether public access should remain private initially or be changed after owner review.
