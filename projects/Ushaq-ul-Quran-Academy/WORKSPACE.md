# Ushaq ul Quran Online Academy — Workspace, Tools & Asset Map

**Last verified:** 2026-11-13 by Codex through local file, HTTP, and GitHub source-upload checks  
**Verification status:** Local source verified; browser render and production deployment unverified.

## Environment and collaboration

| Item | Tool / version | Role in workflow | Status / evidence |
|---|---|---|---|
| Application | Buildless HTML, CSS, JavaScript | Three-page website | Verified locally |
| Design system | Hallmark v2.0.0 guidance | Custom logo-derived UI and static quality sweep | Static sweep passed |
| Hosting | ChatGPT Sites | Private source repository and production deployment | Project created; deployment blocked |
| Coding AI | Codex desktop | Source editing, assets, validation, documentation | Active session verified |
| Image generation | Built-in image generation | Three transparent hero portraits | Generated and alpha-checked |
| Knowledge base | Ai-dev-vault | Living handoff and roadmap | This folder |

## Storage and navigation

| Item | Location or URL | Portable alternative | Verification |
|---|---|---|---|
| Local project root | `C:\Users\Admin\Documents\Codex\2026-11-12\br\work\sites\ushaq-ul-quran-academy` | Source package below | Verified in current session |
| Static web root | `dist/` under local project root | Website source package | Verified |
| Source package | `C:\Users\Admin\Documents\Codex\2026-11-12\br\outputs\ushaq-ul-quran-site-source.zip` | Re-create from local project | Verified in current session |
| Documentation | `projects/Ushaq-ul-Quran-Academy/` | This GitHub folder | Verified after commit |
| Vault source mirror | `projects/Ushaq-ul-Quran-Academy/local-site/` | Clone Ai-dev-vault and run `node serve.mjs` | Verified after commit |
| Sites project ID | `appgprj_6af60421882481918a5f865524e9e961` | Keep in `.openai/hosting.json` | Verified |
| Expected Sites URL | `https://ushaq-ul-quran-academy.haiderkhan85855.chatgpt.site` | Not proof of publication | Unverified / unpublished |

## Important individual assets

| Asset and purpose | Exact filename and relative path | Format / source / rights | Integration and evidence |
|---|---|---|---|
| Academy logo | `dist/assets/logo.jpeg` | User-supplied JPEG | Used in header/footer |
| Boy hero | `dist/assets/hero-boy.png` | Project-generated transparent PNG | Alpha checked; used in carousel |
| Girl hero | `dist/assets/hero-girl.png` | Project-generated transparent PNG | Alpha checked; used in carousel |
| Teacher hero | `dist/assets/hero-teacher.png` | Project-generated transparent PNG | Alpha checked; used in carousel |

## How to reproduce
1. Clone Ai-dev-vault, enter `projects/Ushaq-ul-Quran-Academy/local-site/`, and run `node serve.mjs`.
2. Check `index.html`, `courses.html`, and `contact.html`.
3. Run `node --check dist/site.js`.
4. Run the Hallmark static sweep against all three HTML files when the skill tooling is available.
5. For Sites publication, preserve the project ID in `.openai/hosting.json`, push the exact source state to the bound private source repository, package the same commit, and deploy the saved version.
6. After deployment, verify Urdu and English, RTL/LTR layouts, language persistence, floating control, carousel pause, reduced motion, form validation, and phone/desktop layouts.

## Unknowns / verification needed
- Production browser rendering and font loading.
- Final contact details, courses, fees, schedules, and instructor information.
- Final audience/access mode after owner review.

Never store repository tokens, API keys, passwords, or personal client data here.
