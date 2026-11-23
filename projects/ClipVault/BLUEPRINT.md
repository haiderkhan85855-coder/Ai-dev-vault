# ClipVault — Visual Architecture Blueprint

## System Dataflow

`mermaid
flowchart TD
    subgraph User Input & Ingestion
        A[Paste YouTube Link] --> B[yt-dlp Sidecar]
        B --> C[Extract Audio & Metadata]
    end

    subgraph AI Intelligence Pipeline (BYOK)
        C --> D[User Free API Key: Gemini / Groq]
        D --> E[Full Transcript Generation]
        E --> F[AI Viral Hook Detection & Scoring]
        F --> G[Generate Hook Titles, Descriptions & Tags]
    end

    subgraph Video Reframing & Editing
        G --> H[FFmpeg 9:16 Auto-Crop & Blur Fill]
        H --> I[Dynamic Karaoke Subtitles]
        I --> J[Studio Timeline Editor]
        J --> K[Headline Text & Sound Effects]
    end

    subgraph Export & Distribution
        K --> L[Local Fast Hardware Export .MP4]
        L --> M[Ready to Post: TikTok / Reels / Shorts]
    end
`

## Milestone Status Tracker
- [x] Architectural Design & Competitor Diagnostic
- [x] Vault Documentation & Living Handoff
- [ ] Desktop App Scaffolding (Tauri v2 + Rust)
- [ ] Link Ingestion & Sidecar Integration
- [ ] BYOK AI Hook Detection & Virality Scoring
- [ ] Multi-track Studio Canvas Editor
- [ ] Export & Licensing Packaging