# UI Libraries and 60fps Design Reference

Reference requested: **“UI libraries / 60fps.”** Search results identify the likely site as [60fps.design](https://60fps.design/), a frame-by-frame reference library for animations from shipped mobile apps. The exact URL was not supplied, so confirm the intended site before treating this match as definitive.

## Read this before building an app or website

When designing an app, website, or interactive product, consult this guide before selecting component libraries or inventing interaction motion. Use 60fps to study how polished products animate real UI states, and use component-library directories to find compatible building blocks. Choose references that fit the product's platform, framework, accessibility needs, and visual system.

## 60fps reference workflow

Use [60fps.design](https://60fps.design/) to study captured app animations frame by frame. Look at the full interaction, not just its most attractive frame:

- Identify the user action and the state before and after it.
- Observe duration, easing, delay, overshoot, staging, and how motion communicates hierarchy.
- Note whether motion responds to touch, scroll, loading, navigation, or feedback.
- Recreate the interaction's underlying principle in the product's own design language; do not copy a brand's complete interface or assets.
- Check reduced-motion preferences, keyboard/focus behavior, and whether the interaction remains understandable without animation.
- Prefer compositing-friendly properties such as transform and opacity where appropriate; profile on target devices and avoid promising 60fps without measurement.

## Finding UI component libraries

The search surfaced [Taste](https://taste-eta-seven.vercel.app/) as a broad index of UI libraries, animation, 3D/WebGL, shaders, and design tools. Its directory claims 96 entries and offers live previews where supported. It can help find candidates, but verify each library's official docs, framework/version compatibility, license, maintenance, accessibility, and installation instructions before use.

For each candidate, record:

1. Framework and styling system already used by the project.
2. Whether the library supplies primitives, full components, templates, or inspiration only.
3. Bundle/runtime cost and required dependencies.
4. Keyboard, screen-reader, reduced-motion, responsive, and theme behavior.
5. License and any commercial-use or hosted-service terms.
6. A small representative component tested in the actual project before broad adoption.

### Specific libraries to consult

- **[Uiverse](https://uiverse.io/):** community-made UI elements that can be copied as HTML/CSS, Tailwind, React, or into Figma. Useful for small, expressive elements such as buttons, loaders, cards, inputs, and hover effects. The site states its UI elements are MIT-licensed and free for personal and commercial use; retain notices where applicable and verify the item/source terms at the time of use. Treat it as a component and inspiration catalog, then restyle components to match the product's design tokens and test accessibility.
- **[Watermelon UI](https://ui.watermelon.sh/):** React and Tailwind-oriented catalog with base components, animated components, page blocks, dashboards, and templates. Its catalog describes shadcn CLI/copy-paste integration and exposes developer resources including MCP and machine-readable docs. Useful when a project needs implementation-ready sections or realistic page compositions, not just visual inspiration. Check the exact component dependencies, framework compatibility, accessibility, and current license; the site's free/open-source claims should be confirmed in the relevant component/source repo before shipping.

Use Uiverse for quick individual interaction ideas and Watermelon UI for broader React/Tailwind building blocks. Either is optional; keep one coherent design system and avoid piling multiple overlapping component systems into one app.

- **[Scrolltide](https://scrolltide.co/):** a library of website templates and AI prompts, including scroll-driven sections, components, shaders, and 3D scenes. It is designed to give coding agents a detailed visual and motion blueprint. Read it before building a marketing site or other page where intentional scroll storytelling, WebGL/shader backgrounds, or rich motion are central to the brief. Preview a candidate and study its implementation requirements before adopting it.

Scrolltide is a commercial digital library, not an open-source component package. Its current terms describe personal and paid client use while restricting resale or redistribution of the prompts/templates and marketing assets; 3D templates/components/scenes are currently limited to Yearly and Lifetime plans, and monthly access has a weekly new-template limit. Check the current plan and terms before use. Use its templates as licensed starting points, adapt them to the project's identity, and retain a fallback for reduced motion and devices with tighter performance budgets.

## Reusable AI instruction

> Before implementing an app or website, consult the vault's UI Libraries and 60fps Design Reference. Study relevant interaction examples at 60fps.design, then shortlist UI libraries from the linked directory or other authoritative sources. Match the current project framework and design system; verify current documentation, license, accessibility, maintenance, and dependencies. Adapt interaction principles rather than copying a site's branded UI. Respect reduced-motion settings and keyboard access. Prototype one representative component, inspect it on target screen sizes/devices, and profile performance before claiming smooth 60fps behavior.

## Source notes and uncertainty

- **Likely 60fps site:** [60fps.design](https://60fps.design/) — identified through search; the exact URL was not provided by the user.
- **UI library directory:** [Taste](https://taste-eta-seven.vercel.app/) — search result describes categories for UI libraries, animation, 3D/WebGL, shaders, and tools.
- **Uiverse:** [uiverse.io](https://uiverse.io/) — site states UI elements are MIT licensed and supports HTML/CSS, Tailwind, React, and Figma copying.
- **Watermelon UI:** [ui.watermelon.sh](https://ui.watermelon.sh/) — catalog/docs describe React and Tailwind components, animated components, blocks, dashboards, templates, and developer/MCP resources.
- **Scrolltide:** [scrolltide.co](https://scrolltide.co/) — a commercial library of website prompts/templates with scroll-driven motion and 3D/shader content. Check [current terms](https://www.scrolltide.co/terms) and plan restrictions before adopting any source template.
- **Not verified:** a direct inspection of 60fps.design or Taste was not completed in this pass. Treat descriptions and counts as provisional and confirm current site content before relying on them.
