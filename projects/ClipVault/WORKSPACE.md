# ClipVault — Workspace & Environment Map

**Target Platform:** Windows 10/11 (Desktop application, lightweight for budget/potato laptops).
**Local Workspace:** c:\Users\Admin\Desktop\Clipping
**Engine & Tooling:**
- **App Framework:** Tauri v2 (Rust 1.77+ backend, React 19 / Vite frontend)
- **Styling:** Tailwind CSS + Lucide Icons (Dark Glassmorphic aesthetic)
- **External Binaries / Sidecars:**
  - yt-dlp (embedded executable for YouTube stream extraction)
  - fmpeg (minimal static Windows build for fast remuxing and video filtergraph rendering)
- **AI Integrations (Client-side / BYOK):**
  - Google Gemini API (gemini-2.0-flash / gemini-1.5-flash) — Free tier default
  - Groq API (whisper-large-v3) — Ultra-fast free transcription
  - OpenRouter / OpenAI (optional user models)