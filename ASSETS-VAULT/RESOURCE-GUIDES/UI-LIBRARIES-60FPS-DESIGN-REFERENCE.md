# UI Libraries and 60fps Design Reference

Reference requested: **“UI libraries / 60fps.”** Search results identify the likely site as [60fps.design](https://60fps.design/), a frame-by-frame reference library for animations from shipped mobile apps. The exact URL was not supplied, so confirm the intended site before treating this match as definitive.

## Read this before building an app or website

When designing an app, website, or interactive product, consult this guide before selecting component libraries or inventing interaction motion. Use 60fps to study how polished products animate real UI states, and use component-library directories to find compatible building blocks. Choose references that fit the product's platform, framework, accessibility needs, and visual system.

## Choose a visual style

![Comparison sheet showing ten interface styles](UI-STYLE-COMPARISON.png)

Use this sheet as a quick visual selector. Each panel uses a similar dashboard structure so the style differences are easier to compare. The labels are illustrative; use the descriptions below to guide actual implementation.

| Style | Defining visual traits | Good fit | Watch-outs |
|---|---|---|---|
| Skeuomorphism | Digital controls imitate recognizable physical objects and materials: stitched leather, paper, wood, metal, gloss, or realistic depth. | Instruments, music tools, games, playful or nostalgia-led products where a physical metaphor helps users understand controls. | Realistic decoration can overwhelm content or imply physical behavior the control does not have. Keep affordances clear and avoid texture behind dense text. |
| Neumorphism | Soft raised and inset shapes emerge from a nearly same-color background through paired light and dark shadows. | Sparse dashboards, media controls, or concept work with a calm, tactile surface. | Often low contrast and weakly defined; do not rely on shadow alone to show boundaries, selected state, or focus. Add clear labels and accessible outlines. |
| Glassmorphism | Frosted translucent panels with background blur, subtle borders, and layered depth over visible color or imagery. | Floating navigation, overlays, short menus, and a few emphasized cards over a calm backdrop. | Busy backgrounds, stacked glass, and thin text hurt legibility; blur can be expensive. Keep dense content on opaque surfaces and provide a solid fallback. |
| Claymorphism | Puffy, rounded, matte forms with soft volume, pastel color, and multiple gentle shadows, like molded clay. | Friendly onboarding, education, casual apps, playful brands, and prominent empty states. | Excessive rounded volume can make serious data-heavy products feel childish or blur control hierarchy. Preserve contrast and use depth consistently. |
| Brutalism | Raw structure, stark contrast, exposed grid/borders, direct typography, hard edges, and intentionally unpolished composition. | Editorial, cultural, art, music, independent products, or brands seeking a candid, provocative voice. | Provocation is not permission to break usability. Keep navigation, focus, hierarchy, and responsive behavior understandable. |
| Minimalism | Few elements, restrained color and typography, generous whitespace, simple shapes, and careful alignment. | Focused productivity tools, premium brands, reading, and interfaces where content should lead. | Sparse interfaces can hide actions or weaken hierarchy. Make important controls discoverable and ensure whitespace does not waste small screens. |
| Maximalism | Dense, layered composition using expressive color, pattern, type, ornament, and competing visual motifs. | Creative portfolios, entertainment, fashion, festivals, games, and expressive editorial work. | Establish a clear focal point and rhythm; maintain readable text, predictable controls, and sufficient contrast amid detail. |
| Liquid Glass | Adaptive, translucent surfaces with flowing refraction, luminous edges, and responsive optical depth; related to but more dynamic than simple frosted glass. | Selected navigation, toolbars, overlays, or platform-native interfaces where fluid material behavior supports hierarchy. | Avoid applying it to every surface. Protect legibility as the backdrop changes, limit costly blur/refraction, and respect platform conventions. |
| Bento Grid | Content is divided into a modular grid of cards with varied but aligned sizes, clear spacing, and scannable groupings. | Product landing pages, feature summaries, dashboards, and overview screens with several related content types. | The grid is a layout pattern, not a complete visual style. Avoid arbitrary card mosaics; define responsive ordering and accessible reading sequence. |
| Spatial UI | Interface elements occupy a perceived or actual 3D space, using scale, depth, placement, and orientation around the viewer. | AR/VR, immersive visualization, 3D creation tools, and interfaces where spatial relationships matter. | Comfort and legibility dominate decoration. Avoid excessive depth, occlusion, awkward reach, motion sickness triggers, or controls without a 2D/accessible alternative. |

### AI selection rule

Before building, pick one primary style and at most one supporting style. State the audience and product reason for the choice, then define typography, palette, spacing, borders, shadows, and motion as tokens/rules. Prototype a representative screen at desktop and mobile sizes. Check contrast, focus, keyboard access, reduced motion, content density, and target-device performance. Do not combine effects just because each one looks attractive in isolation.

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

- **[Hell's Kitchen UI](https://hellskitchen-ui.org/):** 69 standalone Angular components, including forms, navigation, overlays, data displays, and animated/background elements. It targets Angular 19+, uses signals and CSS custom-property tokens, and the site describes it as MIT-licensed with no runtime dependencies. Useful when the existing app is Angular and needs composable components with source examples. Do not treat it as a React/Vue drop-in; verify current package docs, component accessibility guarantees, and any remaining responsibilities in the accessibility guide.
- **[Uiverse](https://uiverse.io/):** community-made UI elements that can be copied as HTML/CSS, Tailwind, React, or into Figma. Useful for small, expressive elements such as buttons, loaders, cards, inputs, and hover effects. The site states its UI elements are MIT-licensed and free for personal and commercial use; retain notices where applicable and verify the item/source terms at the time of use. Treat it as a component and inspiration catalog, then restyle components to match the product's design tokens and test accessibility.
- **[Watermelon UI](https://ui.watermelon.sh/):** React and Tailwind-oriented catalog with base components, animated components, page blocks, dashboards, and templates. Its catalog describes shadcn CLI/copy-paste integration and exposes developer resources including MCP and machine-readable docs. Useful when a project needs implementation-ready sections or realistic page compositions, not just visual inspiration. Check the exact component dependencies, framework compatibility, accessibility, and current license; the site's free/open-source claims should be confirmed in the relevant component/source repo before shipping.

Use Uiverse for quick individual interaction ideas, Watermelon UI for broader React/Tailwind building blocks, and Hell's Kitchen UI for Angular applications. Scrolltide is a commercial template/prompt library for cinematic motion and 3D sections. Match the source to the project's framework and needs; keep one coherent design system and avoid piling multiple overlapping component systems into one app.

- **[Scrolltide](https://scrolltide.co/):** a library of website templates and AI prompts, including scroll-driven sections, components, shaders, and 3D scenes. It is designed to give coding agents a detailed visual and motion blueprint. Read it before building a marketing site or other page where intentional scroll storytelling, WebGL/shader backgrounds, or rich motion are central to the brief. Preview a candidate and study its implementation requirements before adopting it.

Scrolltide is a commercial digital library, not an open-source component package. Its current terms describe personal and paid client use while restricting resale or redistribution of the prompts/templates and marketing assets; 3D templates/components/scenes are currently limited to Yearly and Lifetime plans, and monthly access has a weekly new-template limit. Check the current plan and terms before use. Use its templates as licensed starting points, adapt them to the project's identity, and retain a fallback for reduced motion and devices with tighter performance budgets.

## Reusable AI instruction

> Before implementing an app or website, consult the vault's UI Libraries and 60fps Design Reference. Study relevant interaction examples at 60fps.design, then shortlist UI libraries from the linked directory or other authoritative sources. Match the current project framework and design system; verify current documentation, license, accessibility, maintenance, and dependencies. Adapt interaction principles rather than copying a site's branded UI. Respect reduced-motion settings and keyboard access. Prototype one representative component, inspect it on target screen sizes/devices, and profile performance before claiming smooth 60fps behavior.

> Also review the “Choose a visual style” section and its comparison sheet. Select one primary style, explain why it suits the product and audience, and translate it into consistent design tokens before building screens. Use a secondary style only when it supports the same hierarchy. Check contrast, responsive layout, keyboard/focus states, reduced motion, and performance; do not use shadow, transparency, animation, or spatial depth as the only cue for meaning or interaction.

## Source notes and uncertainty

- **Likely 60fps site:** [60fps.design](https://60fps.design/) — identified through search; the exact URL was not provided by the user.
- **UI library directory:** [Taste](https://taste-eta-seven.vercel.app/) — search result describes categories for UI libraries, animation, 3D/WebGL, shaders, and tools.
- **Uiverse:** [uiverse.io](https://uiverse.io/) — site states UI elements are MIT licensed and supports HTML/CSS, Tailwind, React, and Figma copying.
- **Watermelon UI:** [ui.watermelon.sh](https://ui.watermelon.sh/) — catalog/docs describe React and Tailwind components, animated components, blocks, dashboards, templates, and developer/MCP resources.
- **Hell's Kitchen UI:** [hellskitchen-ui.org](https://hellskitchen-ui.org/) — official site and docs describe 69 standalone Angular 19+ components and MIT licensing.
- **Scrolltide:** [scrolltide.co](https://scrolltide.co/) — a commercial library of website prompts/templates with scroll-driven motion and 3D/shader content. Check [current terms](https://www.scrolltide.co/terms) and plan restrictions before adopting any source template.
- **Not verified:** a direct inspection of 60fps.design or Taste was not completed in this pass. Treat descriptions and counts as provisional and confirm current site content before relying on them.
