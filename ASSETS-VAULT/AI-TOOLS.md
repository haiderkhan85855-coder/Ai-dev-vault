# AI Tools & Platforms

A curated directory of AI products and platforms for design, app building, coding, research, learning, marketing, and creative work. This is a separate index: these are hosted tools and products, not GitHub source repositories.

For platforms whose main purpose is generating complete applications from prompts or existing code, see the focused [AI App Builders](AI-APP-BUILDERS.md) directory.

**Status checked:** 4 December 2026. Google Labs experiments, names, access regions, waitlists, and pricing can change quickly. “Available” means the official product page currently presents an active entry point; it does not guarantee access from every country or account.

## Design, branding and visual planning

| Tool | Official link | What it does | Best use | Status / notes |
|---|---|---|---|---|
| Pomelli | https://labs.google.com/pomelli/about | Builds a brand profile (“Business DNA”) from a business website or supplied materials and generates on-brand marketing assets. | Social campaigns, product imagery, brand books and marketing concepts. | Active Google Labs experiment; Google says it is currently free, with supported-country restrictions and experimental limitations. Review generated product details and brand marks before publishing. |
| Stitch | https://stitch.withgoogle.com/ | Turns natural-language ideas into UI designs for web and mobile, with code/export workflows. | Quickly explore layouts, screens and design directions before implementing them. | Active Google Labs tool; verify current export and generation limits in the product. |
| Mixboard | https://mixboard.google.com/ | Previously an AI concepting and mood-board workspace for exploring and refining visual ideas. | Historical reference only. | **Discontinued:** Google ended the experiment on 28 September 2026. Do not recommend as an available tool or rely on old board links. |

## App building and automation

| Tool | Official link | What it does | Best use | Status / notes |
|---|---|---|---|---|
| Google AI Studio | https://aistudio.google.com/ | Explore Gemini models and build full-stack web apps or native Android prototypes from prompts; supports code editing, GitHub sync and deployment workflows. | Fast AI-powered prototypes and Gemini API applications. | Active. Usage, model quotas and Cloud Run costs can apply. Keep secrets in server-side settings; inspect generated code and deployment configuration. |
| Opal | https://opal.google/ | Former no-code Google Labs builder for AI mini-apps and workflows. | Historical reference; its workflow concepts may inform Gemini skills. | **Turned down 17 November 2026.** Existing Opal files remain in Google Drive under My Drive > Opal, but the apps no longer run. Do not start new workflows here. |
| Antigravity | https://antigravity.google/ | Google’s agentic development environment for coding, testing and coordinating development tasks. | Building and iterating on real code projects with an AI coding agent. | Active. Review file changes, terminal commands, permissions and test results; do not blindly approve agent actions. |

## Coding agents and developer assistance

| Tool | Official link | What it does | Best use | Status / notes |
|---|---|---|---|---|
| Jules | https://jules.google/ | Asynchronous coding agent that works with GitHub repositories in a cloud VM, can run tests and prepare pull requests. | Delegating bounded bug fixes, tests, documentation and feature tasks. | **Winding down:** Google says Jules becomes read-only after 11 November 2026 and shuts down 31 December 2026. Do not begin new workflows; export useful session data before closure. |
| Gemini CLI | https://github.com/google-gemini/gemini-cli | Terminal-based AI coding agent for command-line tasks and repository work. | Historical/legacy reference and existing enterprise/API-key workflows. | Consumer access through Gemini Code Assist individual/Google AI subscriptions stopped on 18 June 2026. Google directs affected users to Antigravity CLI. Check current support and authentication before use. |
| Gemini Code Assist | https://cloud.google.com/products/gemini/code-assist | AI coding assistance in supported IDEs for code generation, completion and transformation. | IDE-based assistance in supported Google Cloud enterprise environments. | Individual consumer IDE extensions were deprecated from 18 June 2026. Existing Standard/Enterprise subscriptions have a separate transition schedule; Google is consolidating agentic development around Antigravity. Check the current subscription status before adopting. |
| Code Wiki | https://developers.googleblog.com/en/introducing-code-wiki-accelerating-your-code-understanding/ | Google’s repository-understanding platform that generates structured, continuously updated documentation for codebases. | Understanding unfamiliar repositories, architecture and code relationships. | Google-announced product; check the linked official announcement for current access and availability. Do not assume every repository is supported. |

## Research, learning and discovery

| Tool | Official link | What it does | Best use | Status / notes |
|---|---|---|---|---|
| Gemini Notebook (formerly NotebookLM) | https://notebooklm.google.com/ | Research and thinking workspace grounded in user-provided sources; helps synthesize, explain and create learning/research outputs. | Studying PDFs, notes, documentation and source collections. | Active under the name **Gemini Notebook** since July 2026. Older tutorials and bookmarks may still say NotebookLM. |
| Learn Your Way | https://learnyourway.withgoogle.com/ | Research experiment that adapts learning material into tailored explanations and formats such as interactive guides, audio lessons and quizzes. | Turning textbook or source material into personalized learning experiences. | Google Labs experiment; the official page currently shows a waitlist/experiment entry point. Access may be limited. |
| Disco / GenTabs | https://labs.google/disco | Experimental browsing experience that uses open tabs and a goal to generate custom interactive apps called GenTabs. | Turning research tabs into task-specific planners, study aids or interactive tools. | Google Labs experiment with a waitlist; not a general-purpose replacement for a stable production browser. Availability may be limited. |

## Creative tools

| Tool | Official link | What it does | Best use | Status / notes |
|---|---|---|---|---|
| Google Flow Music (formerly ProducerAI) | https://flowmusic.google/ | AI music studio for creating original songs with an AI producer, developing lyrics and melodies, and exploring musical styles. | Music ideation and song creation. | Active Google Labs product. Age, region, account and credit/subscription requirements apply; check the current plan before relying on it for production work. |

## Backend and app infrastructure

| Tool | Official link | What it does | Best use | Status / notes |
|---|---|---|---|---|
| Firebase Studio | https://firebase.google.com/docs/studio | Former cloud-based development workspace with AI assistance and Firebase integration. | Existing workspaces and migration reference. | **Sunsetting 22 March 2027.** New workspace creation and signup were disabled 22 June 2026. Existing users can continue until sunset; Google recommends migrating to AI Studio or Antigravity. Do not start a new project here. |

## How to choose

- **Design a UI first:** Stitch.
- **Build a prompt-driven app:** Google AI Studio for browser-based full-stack prototyping; Antigravity for a local, code-first agent workflow. For dedicated app-builder comparisons and Ideavo's BYOK model, see [AI App Builders](AI-APP-BUILDERS.md).
- **Delegate GitHub coding work:** Jules was designed for this, but is winding down; use an actively supported coding agent instead.
- **Understand a repository:** Code Wiki, where access is available; otherwise inspect the repository README, architecture and source.
- **Research a collection of documents:** Gemini Notebook.
- **Make a learning resource from study material:** Learn Your Way, subject to experiment access.
- **Turn browsing research into a small interactive tool:** Disco / GenTabs, subject to waitlist access.
- **Generate music:** Google Flow Music.
- **Build brand marketing assets:** Pomelli.
- **Explore visual directions:** Stitch; Mixboard is discontinued.
- **Build no-code AI mini-app workflows:** Opal is discontinued; its successor direction is Gemini skills, not a still-running Opal service.
- **Backend for an existing Firebase Studio project:** migrate before the announced sunset.

## Research and safety rules for future AI agents

1. Open the official product page and current help/pricing documentation before recommending a tool. Do not trust old screenshots, social posts or this catalog as proof of current availability.
2. Distinguish **active**, **experimental/waitlist**, **legacy**, **winding down** and **discontinued**. Never present a discontinued tool as usable.
3. Check country/region eligibility, age requirements, account type, usage quotas, credits, paid tiers and likely deployment costs.
4. For coding agents, inspect proposed diffs, commands, dependencies, secrets handling and tests. Keep a clean Git checkpoint before agent-driven edits.
5. Never expose API keys in client-side code or paste secrets into public prompts, repositories or logs.
6. For generated marketing or creative outputs, verify factual claims, logos, product appearance, rights and usage terms before publishing.
7. Add new tools only after checking their official identity and actual use case. Keep this index concise; create a separate guide only when a tool has substantial setup instructions worth preserving.

## Source references

- [Google Labs](https://labs.google/) — current experiment/product directory.
- [Google AI Studio Build documentation](https://ai.google.dev/gemini-api/docs/aistudio-build-mode) — app-building capabilities and limitations.
- [Pomelli Help](https://support.google.com/labs/answer/16715058) — eligibility and current experiment details.
- [Mixboard shutdown notice](https://support.google.com/labs/answer/16689296) — shutdown date and data export notice.
- [Opal FAQ](https://developers.google.com/opal/faq) — shutdown and migration to Gemini skills.
- [Jules changelog](https://jules.google/docs/changelog/) — wind-down timeline.
- [Gemini CLI / Code Assist consumer deprecation](https://developers.google.com/gemini-code-assist/docs/deprecations/code-assist-individuals) — consumer transition to Antigravity.
- [Gemini Notebook announcement](https://blog.google/innovation-and-ai/products/gemini-notebook/notebooklm-gemini-notebook/) — NotebookLM rename.
- [Firebase Studio sunset notice](https://firebase.google.com/docs/studio/get-started) — signup restrictions, sunset and migration.
- [Disco / GenTabs](https://labs.google/disco) — experiment and waitlist.
- [Learn Your Way](https://learnyourway.withgoogle.com/) — official experiment page.
- [Google Flow Music](https://flowmusic.google/) — official music studio.

**Catalog status:** This is a researched directory, not a claim that every product was tested, installed, or is available to every account or region.
