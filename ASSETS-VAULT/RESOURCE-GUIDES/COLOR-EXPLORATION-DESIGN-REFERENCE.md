# Color Exploration Design Reference

Reference site: [Color Explore](https://color-explore.vercel.app/)

Related source discovered during review: [Itz-Murali/Color-Pallet](https://github.com/Itz-Murali/Color-Pallet), which currently lists a different live domain (`devcolors.vercel.app`). The requested Color Explore URL could not be opened by the web reader, so treat the connection between that deployment and the repository as **unconfirmed**. The capabilities below are verified from the repository README, not visually inspected on the requested deployment.

## When an AI should read this

Before designing or building any app, website, dashboard, landing page, or other digital interface, read this guide when choosing its colors. Use the reference as a practical color-workbench and accessibility-checking resource. Consult it early—during visual direction and design-token planning—then record the selected palette in the project's own design system before implementing screens.

Do not copy the reference site's branding or assume its palette is right for every product. Select colors to fit the project's audience, brand, content, context, and light/dark requirements.

## What the reference offers

The associated Color Pallet project README describes a browser-based color toolkit with:

- **Color exploration:** search 190+ named CSS, Tailwind, and developer-brand colors; inspect and edit HEX, RGB, HSL, and HSV/HSB values; copy formats including alpha variants.
- **Gradient builder:** create linear, radial, or conic gradients with adjustable stops and parameters, then copy CSS.
- **Palette generation:** explore complementary, analogous, triadic, split-complementary, tetradic, monochromatic, shade, and tint palettes; export as HEX, CSS variables, or JSON.
- **Contrast checking:** check WCAG 2.x contrast ratios and AA/AAA outcomes for text and UI components, with a suggested foreground color.
- **Saved and recent colors:** stored in browser `localStorage`, without an account according to the README.
- **Theme and offline support:** light, dark, or system theme; keyboard navigation; installable PWA that works offline after its first load.

The project's own privacy notes say it has no backend, database, analytics, or tracking and keeps colors on-device, while logo/creator images load from external URLs. Confirm current behavior and privacy policy on the actual site before entering confidential or unreleased brand colors.

## AI workflow

1. Identify brand constraints, audience, product domain, emotional tone, content density, and any existing palette.
2. Explore candidate hues and harmonies in the reference. Use a restrained semantic palette: primary, secondary, accent, background/surface, text, border, and status colors.
3. Check foreground/background pairs for normal text, large text, and important controls. Target WCAG AA as a baseline; use stronger contrast where readability or context calls for it. Do not treat a passing ratio as a substitute for testing actual typography, states, and layouts.
4. Check the palette in light and dark surfaces, hover/focus/disabled/error/success states, charts, forms, and real content. Avoid conveying meaning by color alone.
5. Export or record approved values as design tokens in the project's `DESIGN.md`, CSS variables, theme config, or equivalent. Use names by purpose (for example, `--color-text-primary`), not only raw hue names.
6. Build a representative screen and visually review it at mobile and desktop sizes. Revisit the palette if hierarchy, readability, or brand tone is weak.

## Guidance to paste into an AI build brief

> Before implementing an app or website, consult the Color Exploration Design Reference in the asset vault and use its linked color-exploration resource during visual planning. Propose a project-appropriate palette, define semantic design tokens, and check important text and control contrast. Show the palette and rationale before applying it broadly when the project has no approved brand system. Do not copy the reference site's branding. Record the final tokens in the project's design documentation, support light/dark themes when appropriate, and verify the colors in representative responsive screens and interaction states.

## Source and limits

- Requested website: [color-explore.vercel.app](https://color-explore.vercel.app/) — could not be read directly during this check.
- Candidate source: [Itz-Murali/Color-Pallet README](https://github.com/Itz-Murali/Color-Pallet) — MIT-licensed project; README documents the tool capabilities above and names `devcolors.vercel.app` as its live site.
- No install, account creation, or palette generation was performed.
- Recheck the actual deployment, current functionality, privacy details, and license before relying on it in a production workflow.
