# ClipVault — Living Project Handoff

**State:** Project inception and architecture finalized; implementation kickoff pending.
**Last handoff written:** 2026-11-23.
**Target Product:** All-in-One AI Video Clipping & Repurposing Desktop Application.
**Target Distribution:** Meta Ads commercial software (~5,000 PKR lifetime license).

## Vision
ClipVault is an ultra-lightweight, high-performance desktop application for Windows (and low-spec/potato PCs and laptops) that turns long-form YouTube videos into viral 9:16 vertical shorts (TikTok, Instagram Reels, YouTube Shorts) in minutes. It combines automated AI highlight detection and virality scoring with a built-in multi-track video editor (captions, headlines, sound effects, B-roll overlays).

## Core Architecture Decisions
1. **Locally Installed Desktop App (Tauri v2 + Rust + React)**:
   - Uses system Webview2 runtime instead of bloated Electron.
   - Idle footprint: <50 MB RAM, <1% CPU.
   - Tiny installer (<20 MB).
2. **Bring-Your-Own-Key (BYOK) AI Engine**:
   - Zero recurring server bills for the business.
   - Supports 100% free Google Gemini API (15 RPM free tier) and Groq Whisper.
   - User pastes free key with a 1-click tutorial; verified instantly in-app.
3. **Hybrid Processing Pipeline**:
   - Video ingestion and audio extraction: Local `yt-dlp` + `FFmpeg`.
   - Highlight detection, virality scoring, titles, hashtags: Cloud AI via user's API key.
   - Video cropping, subtitle burning, sound effects, and export: 100% local hardware-accelerated FFmpeg.
4. **All-in-One Studio Timeline Editor**:
   - Built-in multi-track canvas editor adapted from open-source patterns (Eeyditor/OpenVideo).
   - Word-by-word animated karaoke subtitles (Hormozi / Submagic style).
   - Bundled viral sound effects library (Whoosh, Chaching, Vine Boom, etc.).

## Key Reference Repositories
- [mutonby/openshorts](https://github.com/mutonby/openshorts) — AI moment detection, transcript diarization, face tracking, auto 9:16 reframe pipeline (MIT).
- [SPOOKEYfr/Eeyditor](https://github.com/SPOOKEYfr/Eeyditor) — Tauri 2 + React + Rust canvas timeline editor (MIT).
- [yt-dlp/yt-dlp](https://github.com/yt-dlp/yt-dlp) — High-speed YouTube audio/video stream download engine.

## Current stopping point
Architecture, tech stack, and vault documents established.

## Next concrete step
Initialize the local Tauri v2 project workspace, embed yt-dlp and FFmpeg sidecars, and implement the YouTube link ingestion prototype.