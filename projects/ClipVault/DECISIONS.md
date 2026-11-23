# ClipVault — Confirmed Architecture & Product Decisions

| Date | Decision | Rationale | Status |
| :--- | :--- | :--- | :--- |
| 2026-11-23 | **Desktop Application (Tauri v2 + Rust)** | Avoids massive cloud hosting bills, IP blocks from YouTube, and provides native speed with <50MB RAM for potato PCs. | Approved |
| 2026-11-23 | **Bring-Your-Own-Key (BYOK) AI Model** | Eliminates server-side recurring AI costs. Users generate free Google Gemini or Groq API keys with a 1-click guide. | Approved |
| 2026-11-23 | **YouTube-Only Ingestion for MVP** | Pasting a YouTube link is the primary creator workflow for repurposing long-form content. | Approved |
| 2026-11-23 | **All-in-One Studio Canvas Editor** | Users should not need CapCut or Premiere to trim, adjust captions, add headline text banners, or drop sound effects. | Approved |
| 2026-11-23 | **OpenShorts & Eeyditor Architectural Reference** | Accelerates development by adopting proven MIT-licensed pipelines for moment detection, 9:16 auto-crop, and canvas timeline editing. | Approved |
| 2026-11-23 | **Offline Asymmetric Licensing (Ed25519)** | Secures commercial sales on Meta Ads (~5,000 PKR) without requiring constant DRM telemetry. | Approved |