# Hallmark — Developer Setup Guide

**Source document:** User-provided *Hallmark_Setup_Guide.pdf* (3 pages). This Markdown file transcribes the practical walkthrough and adds a separately labelled update based on the Hallmark repository README inspected on 4 December 2026.

**Project:** [Nutlope/Hallmark on GitHub](https://github.com/Nutlope/hallmark) · [usehallmark.com](https://www.usehallmark.com)

> The supplied PDF says it is based on the repository README supplied in November 2026. Treat commands and setup details as a walkthrough, and check the current repository README before installing or running scripts.

## 01 — What Hallmark does

Hallmark is a design skill for AI coding agents, not a standalone website builder or model. It guides page structure and visual direction, offers 50 themes or custom design, and checks common generic AI-design patterns. Its SlopLint tool can also test responsiveness and accessibility-related basics.

## 02 — Prerequisites

- Node.js 18+ and npm, available in your terminal.
- An AI coding environment: Claude Code, Codex CLI, Cursor, or OpenCode.
- Optional for rendered browser checks: Chrome and the global `puppeteer-core` package.

Confirm Node and npm are available:

```bash
node --version
npm --version
```

## 03 — Install Hallmark

Install the skill globally for supported agents:

```bash
npx skills add nutlope/hallmark -g
```

To install only for the current project, omit `-g`. To target a single agent, specify it explicitly:

```bash
npx skills add nutlope/hallmark -g --agent claude-code
```

Other agent identifiers listed in the README include `codex`, `cursor`, `opencode`, and `github-copilot`.

## 04 — Invoke it in your agent

| Agent | Where it lands / example invocation |
|---|---|
| Claude Code | `~/.claude/skills/hallmark` · `/hallmark <prompt>` |
| Codex CLI | `~/.agents/skills/hallmark` · `$hallmark <prompt>` |
| Cursor | Discovers installed skill · `/hallmark <prompt>` |
| OpenCode | Discovers installed skill · `/hallmark <prompt>` |

## 05 — First test: build a landing page

Open your project in your coding agent. Ask it to use Hallmark explicitly if it does not activate automatically:

```text
/hallmark Build a landing page for a developer API product.
Use a clear signup CTA, accessible contrast and responsive layout.
Do not invent customer logos, testimonials or metrics.
```

Hallmark should inspect your project, propose three themes (or accept a custom direction), build and review the hero first, then finish the page. Review the actual output in a browser before publishing.

## 06 — Audit or redesign an existing site

Use audit to report issues without asking for a redesign:

```text
/hallmark audit ./index.html
```

Use redesign when you want a new design system and layout while attempting to retain existing content and wiring:

```text
/hallmark redesign ./src/app
```

For smaller changes, ask to keep the layout (restyle) or polish only the obvious design tells. The supplied PDF says the before/after checks compare links, fields, handlers and headings; still test all user journeys yourself.

## 07 — Enable browser-based checks

Install the optional browser dependency and ensure Chrome is installed and accessible:

```bash
npm i -g puppeteer-core
```

Then, from a clone of the repository or a path containing the Hallmark scripts, run:

```bash
node skills/hallmark/scripts/sloplint.mjs ./index.html --render
```

The PDF describes checks at eight screen widths. Without Chrome and `puppeteer-core`, static checks can still run; rendered checks may not. Paths must match your local checkout.

## 08 — Claude Code plugin alternative

If you prefer the Claude Code plugin workflow rather than the skill installer:

```text
/plugin marketplace add nutlope/hallmark
/plugin install hallmark@hallmark
```

Invoke the plugin as `/hallmark:hallmark`. Choose the installation method that suits your environment; you do not need both.

## 09 — Troubleshooting checklist

- **Skill not triggered:** explicitly say “use hallmark to build ...” or invoke the documented command; restart or refresh your coding environment if necessary.
- **npx command fails:** confirm Node 18+, npm, connectivity and permissions. Check the installer output for the installed path.
- **Render checks fail:** install Chrome and `puppeteer-core`, and verify Chrome is discoverable by the script.
- **Wrong target file:** pass an existing file or directory; verify the relative path from your current working directory.
- **Redesign breaks behavior:** review the before/after report and manually test links, forms, keyboard navigation and mobile layouts.

## 10 — Recommended developer workflow

1. Commit your project before changing design.
2. Run an audit.
3. Choose a theme or custom direction.
4. Build or redesign.
5. Run rendered lint checks.
6. Review at desktop and mobile sizes.
7. Test real functionality and deploy only after verification.

## Current repository notes (checked 4 December 2026)

The following notes are from the Hallmark GitHub README inspected separately from the supplied PDF. They are not part of the original three-page PDF transcription.

- The README describes Hallmark v2 and says its catalog contains **50 themes**. A theme is a visual material, not a fixed page plan; the page structure is built around the job the page needs to do.
- Hallmark also supports a **custom** direction, where the skill designs from the prompt rather than selecting a catalog theme.
- The README describes pointing Hallmark at a URL, dev server or app so it can capture screenshots of a real product.
- Its build workflow includes project pre-flight, offering three suitable themes, building and reviewing the hero first, running SlopLint at eight widths, and a fresh-context reviewer.
- The README says redesign preserves content and wiring. It describes `sloplint --before` and `sloplint --kept` checks for links, fields, handlers and headings.
- The README lists an install-from-clone option: `node skills/hallmark/scripts/install.mjs`, and an edit-time Floor check hook for Claude Code: `install-hook.mjs`.
- The README confirms Node 18+, and says rendered checks require Chrome and `npm i -g puppeteer-core`; static checks can run without those browser dependencies.
- The repository states that Hallmark is MIT-licensed. Its photo references point to individually licensed Wikimedia Commons assets; preserve each image's required attribution.

## Links and safety notes

- Repository and authoritative instructions: https://github.com/nutlope/hallmark
- Project website and theme examples: https://www.usehallmark.com
- The PDF's photo references point to individually licensed Wikimedia Commons assets; preserve required attribution.
- Review the source code and permissions before running third-party installation scripts or skills, since they operate in your development environment.
- This guide is based on the supplied PDF and the repository README, not a live installation or runtime test.

---

**Source fidelity:** The original PDF is a three-page formatted document. This Markdown copy preserves its setup sequence, commands, examples, and troubleshooting content in a searchable form. The “Current repository notes” section is additional README-derived context and is intentionally kept separate.
