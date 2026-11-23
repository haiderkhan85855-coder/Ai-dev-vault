# ClipVault — Diagnostic Execution Roadmap

## Phase 1: Core Ingestion & Local Engine Setup
- [ ] Initialize Tauri v2 desktop shell with Rust backend and React/Vite frontend.
- [ ] Embed lightweight sidecars: yt-dlp and fmpeg.
- [ ] Implement YouTube URL downloader (extract audio track and video metadata).
- [ ] Verify execution time and CPU overhead on low-spec hardware.

## Phase 2: BYOK AI Highlight & Hook Generation
- [ ] In-app API key manager with 1-click Google Gemini (Free Tier) & Groq guide.
- [ ] AI prompt pipeline: transcribe audio, identify top viral 30–60s hooks, score virality (1–100).
- [ ] Auto-generate hook title, formatted description, and targeted hashtags for TikTok/Reels/Shorts.

## Phase 3: Auto-Reframing & Subtitle Engine
- [ ] Smart 9:16 vertical crop with center speaker tracking and blurred background fill modes.
- [ ] Word-by-word dynamic karaoke subtitle generator (ASS/SRT styling via FFmpeg).
- [ ] Subtitle style presets (Hormozi bold, Submagic colorful, minimal clean).

## Phase 4: All-in-One Studio Timeline Editor
- [ ] Multi-track canvas timeline (Video, Subtitles, Text Overlays, SFX/Music).
- [ ] Embedded royalty-free creator sound effects library (Whoosh, Chaching, Vine Boom, Pop, Ding).
- [ ] Top/bottom text headline banner tools.
- [ ] Lossless cut and trim tool.

## Phase 5: Commercial Packaging & Activation
- [ ] Ed25519 offline license activation modal.
- [ ] One-click Windows .exe installer build under 20MB.