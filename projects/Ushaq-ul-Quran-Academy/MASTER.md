# Ushaq ul Quran Online Academy — Master Handoff

**Verified as of:** 2026-11-13  
**Current phase:** Local MVP implemented; visual QA and deployment pending.  
**Project goal:** Publish a polished, bilingual website that presents the academy, explains its proposed courses, and gives families a clear enrollment contact path.

## Audience and use
- Muslim families, children, teenagers, and adults seeking online Quran guidance.
- Primary action: contact the academy about enrollment or a course.
- Urdu is the default experience; English is an equal translation mode.

## Implemented locally
- Three static pages: Home, Courses, Contact.
- Responsive RTL/LTR switching with language preference persisted in browser storage.
- Header language control that reappears as a floating control after scrolling.
- Hero carousel using three transparent PNG portraits: boy learner, girl learner, and male teacher.
- Accessible carousel pause behavior, hover/focus pause, and reduced-motion shutdown.
- Emerald, gold, ivory, and black visual system derived from the supplied logo.
- Honest disconnected contact form: validation works, but no send success is claimed without an endpoint.
- Two visible missing-fact slots for WhatsApp and email.

## Verification
- JavaScript syntax check passed.
- Hallmark static sweep passed: 0 failures and 0 open warnings.
- Local HTTP checks returned 200 for all three pages, CSS, JavaScript, logo, and three hero assets.
- Browser screenshot tooling was unavailable; fold balance, final Urdu font rendering, collision behavior, and visual polish remain unverified.
- A self-contained local-running source copy is stored in `local-site/` in this project folder.
- Production deployment is not complete.

## Current blockers
1. The private ChatGPT Sites source push failed on Windows with: `SEC_E_NO_CREDENTIALS`.
2. The external security layer requires explicit owner approval before source is pushed to the private Sites repository.
3. Final WhatsApp number, email address, confirmed course list, pricing, schedule, and instructor details are not supplied.

## Latest stopping point
The site is packaged locally and documented. No production URL has been verified.

## Exact next action
Obtain explicit owner approval for the private Sites source upload and deployment, then push, deploy, and verify the returned production URL. After deployment, perform browser QA and replace the two contact placeholders with owner-supplied details.
