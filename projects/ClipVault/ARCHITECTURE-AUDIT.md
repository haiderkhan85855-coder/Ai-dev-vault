# Forensic Architecture & Codebase Audit: OpenShorts

**Date of Audit:** November 2026  
**Auditor Role:** Principal Software Architect, Video Systems Engineer & Forensic Codebase Auditor  
**Target Repository:** `openshorts` (`https://github.com/mutonby/openshorts.git`)  
**Scope:** Full-Stack Architecture, Video Ingestion & Demuxing, Audio & ASR Pipelines, Multimodal AI Hook Extraction, Computer Vision Reframing, Subtitle Compositing, Timeline State, Rendering Engines, and Cloud Governance.

---

## Executive Summary

**OpenShorts** is an open-source and commercial-grade vertical video AI studio designed to convert long-form landscape content (YouTube videos, podcasts, screencasts, streams, and direct file uploads) into high-retention 9:16 short-form clips optimized for TikTok, Instagram Reels, and YouTube Shorts. 

The architecture is characterized by several key design choices:
1. **Hyper-Frugal Multimodal Token Architecture:** Rather than feeding long video streams into LLMs at extreme token burn rates (~300 tokens/sec = ~1.08M tokens/hour), OpenShorts isolates video intelligence into discrete stages: transcript-based NLP for semantic discovery, and sampled 1024px stills (12 frames for layout classification, 3 frames for hook grounding, 1 still per shot for screencast analysis) keeping multimodal API calls under ~3k tokens regardless of source duration.
2. **Dual-Path Video Engine (FFmpeg Native + Remotion):** Heavy batch clipping, face detection, and video reframing execute natively in Python/FFmpeg leveraging NVDEC hardware decoding, sendcmd-driven dynamic cropping, and libass subtitle burning. For user-interactive preview and edits, it utilizes a Remotion React pipeline supporting zero-cloud-cost client-side WebCodecs rendering in the browser (`@remotion/web-renderer`) as well as a headless Node.js render cluster (`@remotion/renderer`).
3. **Resilient Production Infrastructure:** Host-wide flock file-based GPU arbitration, automatic VRAM garbage collection (`transcribe_backends.release_models`), rolling deployment state handover with drain mechanisms, and a 3-tier proxy routing ledger (Direct → Static ISP → Paid per-GB).

---

## 1. Ingestion-to-Export Dataflow & Lifecycle

### End-to-End Pipeline Overview

```mermaid
flowchart TD
    subgraph Ingestion ["1. Ingestion & Validation"]
        A[Input: YouTube URL / Direct Upload / Temp Host] --> B{Source Type?}
        B -->|YouTube| C[yt-dlp Route Planner]
        C --> D[Tier 1: Direct Fetch]
        D -->|Bot Check / 429| E[Tier 2: Static ISP Pool]
        E -->|Bot Check / Failure| F[Tier 3: Paid Proxy Ledger]
        B -->|Direct / tmpfiles.org| G[File Resolver & Staging]
        D & E & F & G --> H[1080p Staged MP4 / Clean Demux]
    end

    subgraph AudioASR ["2. Audio & Speech Processing"]
        H --> I[FFmpeg: 16kHz Mono PCM WAV]
        I --> J{ASR Engine}
        J -->|Default / GPU| K[NVIDIA Parakeet TDT 0.6b v3]
        K --> L[Silero VAD - 1 CPU Thread]
        K -->|Script Drift / Lang Mismatch| M[Whisper Fallback Repair]
        J -->|Fallback / Non-Euro| N[faster-whisper Small/Medium]
        K & N --> O[Word-Level Timestamps + Continuation Merging]
    end

    subgraph AIAnalysis ["3. Semantic Scoring & Hook Detection"]
        O --> P[90s Candidate Windows Chunking]
        P --> Q[Gemini Flash-Lite: Window Scoring Pass 0-100]
        Q --> R[Global Shortlist Selection]
        R --> S[Gemini Detail Pass: Standalone Cut + Hook Playbook]
        S --> T[Clips Metadata: Start, End, Virality Score, Copy]
        H -.->|Sparse Audio Fallback| U[Gemini Vision Upload Fallback]
        U -.-> T
    end

    subgraph VisionLayout ["4. Computer Vision & Smart Reframing"]
        T --> V[12 Stills @ 1024px -> Gemini Layout Picker]
        V --> W{Layout Verdict}
        W -->|none| X[TRACK: Single Speaker]
        W -->|split| Y[SPLIT: 2-Speaker Stacking]
        W -->|screencast| Z[SCREENCAST / WIDE / INSET]
        X --> AA[MediaPipe BlazeFace + YOLOv8n + SmoothedCameraman]
        Y --> AB[Bi-Directional Face Coexistence & Seam Detection]
        Z --> AC[Gemini Shot Classifier + Geometry Inset Detector]
        AA & AB & AC --> AD[Dynamic Crop Coordinates / Sendcmd Script]
    end

    subgraph CompositingExport ["5. Compositing & Delivery"]
        AD --> AE[NVDEC GPU Decode -> Native FFmpeg sendcmd Crop]
        AE --> AF[Loudness Normalization: EBU R128 -14 LUFS]
        AF --> AG[Hook Placement Engine: MediaPipe Face Avoidance]
        AG --> AH[Subtitles: Karaoke libass ASS with Custom Fonts]
        AH --> AI[Canonical Clean Deliverable MP4]
        AI --> AJ{User Tier}
        AJ -->|Paid| AK[Clean Deliverable Served]
        AJ -->|Free| AL[Dual-Twin Served Copy: wm_*.mp4 Watermark]
    end
```

### 1.1 Input & Ingestion Pipeline
* **Network Fetching & yt-dlp Hardening (`yt_clients.py`):**
  * Avoids legacy default client rot (`tv_downgraded`, `web`) which yields unplayable SABR formats on YouTube. Enforces an explicit client tuple: `HD_CLIENTS = ["default", "mweb"]` paired with `bgutil` GVS PO Token providers (`youtubepot-bgutilhttp` or script).
  * Strict path allowlist: Pre-screens URLs against search, playlist, channel, and hashtag routes (`_NOT_ONE_VIDEO`), rejecting non-video pages before initiating network requests.
  * Three-tier routing architecture (`cloud/proxy_ledger.py`):
    1. **Direct Connection:** Tried first.
    2. **Static ISP Proxies (`STATIC_PROXY_URLS`):** Tried second with YouTube cookies, followed immediately by anonymous mode (handles sessions where YouTube blocks authenticated accounts but allows anonymous residential traffic).
    3. **Paid Per-GB Proxy (`PROXY_URL`):** Gated by `static_failure_warrants_paid` (only IP-remediable errors: 403, 429, bot checks). Never routed for non-YouTube links or permanent 404s. Hard daily budget ceiling (`PAID_PROXY_DAILY_MB = 500`).
* **Throwaway File Host Resolution (`file_hosts.py`):**
  * Agents running in sandboxes (e.g. Claude Code, ChatGPT) frequently stage files on `tmpfiles.org`. Since direct download URLs expire within minutes and redirect to HTML preview pages, `resolve_tmpfiles` parses the redirect HTML dynamically to extract fresh `/dl/` tokens on demand.

### 1.2 Audio Extraction, Transcription & Alignment
* **Audio Staging:** FFmpeg extracts 16kHz mono 16-bit PCM WAV (`-ac 1 -ar 16000 -c:a pcm_s16le`).
* **Primary ASR Backend — NVIDIA Parakeet TDT 0.6b v3 (`transcribe_backends.py`):**
  * Powered by `onnx-asr` using ONNX Runtime CUDA Execution Provider.
  * Memory optimizations: `arena_extend_strategy: kSameAsRequested`, `PARAKEET_VAD_BATCH = 4` (drops peak VRAM from 6.1 GB to 4.6 GB per job without word loss).
  * CPU Thread Spinning Fix: Disables ORT intra-op thread spinning (`session.intra_op.allow_spinning: 0`), slashing CPU cost from 160 CPU-seconds to 35 CPU-seconds on a 9-minute file.
  * Silero VAD execution: Configured to run on **1 single CPU thread** (`providers: ["CPUExecutionProvider"]`, `intra_op_num_threads: 1`). Running Silero on CUDA was discovered to execute 32ms chunks with overhead-heavy host-to-device transfers; CPU offload sped up transcription from 28s to 9s.
* **Secondary / Fallback ASR — Faster-Whisper:**
  * Uses CTranslate2 (`WhisperModel`). Activated automatically if Parakeet encounters CUDA OOM, unsupported language (Parakeet v3 supports 25 European languages), or zero detected words.
  * Automatic hardware downgrade: If GPU Whisper encounters CUDA OOM, it catches the error, sets `_whisper_force_cpu = True`, purges the GPU model, and restarts decoding in CPU `int8` mode.
* **Cyrillic & Greek Script Drift Repair (`_repair_script_drift`):**
  * Parakeet v3 decodes language per VAD chunk from raw audio. Short English utterances with accents or crosstalk frequently hallucinate phonetic Ukrainian/Russian Cyrillic or Greek script.
  * The system validates each segment's script against expected ISO languages (`py3langid`). Any drifted segment is surgically isolated and re-transcribed with Whisper forced to the file's primary language.
* **Word Boundary & Timestamp Contract:**
  * Subword BPE tokens are reconstructed into words (`_words_from_tokens`). Continuation tokens lacking leading spaces are merged with base words (`merge_continuation_words`) to guarantee that karaoke highlights never fragment hyphenated compounds or abbreviations.

### 1.3 AI Hook Detection & Virality Scoring
* **Two-Pass Scoring Architecture (`clip_selection.py`, `gemini_worker.py`):**
  * **Pass 1: Semantic Window Scoring (`SCORE_PROMPT_TEMPLATE`):** Transcript is partitioned into overlapping ~90-second candidate windows. Windows are batched into near-equal slices (`score_batches`) and evaluated by Gemini Flash-Lite. The model is forced to score **every** window from 0 to 100 rather than picking a subset, preventing truncation of end-of-video material. Windows below 30 are categorized as filler; 70+ requires passing "The 2-Second Test" (whether cold viewers without context are hooked).
  * **Pass 2: Detail Extraction & Copywriting (`DETAIL_PROMPT_TEMPLATE`):** The global top N windows (`shortlist_target = min(10, duration//90 + 2)`) undergo surgical cut point selection. Enforces duration boundaries (`clip_duration_bounds()`, typically 15–60s).
  * **The 2-Second Rule & Standalone Integrity:** The model must open on the core hook. If an excerpt starts with pronouns ("he", "that", "so anyway"), the start timestamp is snapped back to where the context originates, preserving the ending payoff.
  * **Viral Hook Playbook:** Generates `viral_hook_text` (max 10 words) strictly classified into 5 archetypes:
    1. *Open question* ("Why does everyone get this wrong?")
    2. *Hot take / controversy* ("Stop doing this. Seriously.")
    3. *Number / fact shock* ("97% of people miss this.")
    4. *Story loop* ("This one email almost ruined me.")
    5. *POV / pattern interrupt* ("POV: you finally understand it.")
* **Grounded Hook Optimization (`hook_grounding.py`):**
  * If a clip contains >=25% screencast, wide, or inset footage, the transcript alone is insufficient (the spoken dialogue may say "click here" while the screen displays a high-value code demo). Three 1024px stills from those spans are transmitted to Gemini with `GROUNDED_HOOK_PROMPT` to inspect on-screen text, URLs, and pricing, rewriting the hook and YouTube title to reflect tangible on-screen reality.
* **Silent Footage Vision Fallback (`main.get_visual_clips`):**
  * Triggered if `transcribe_video` raises `NoAudioError` or speech density drops below 8 total words or 5 words/minute. Bypasses text LLM and uploads the video file directly to Gemini Files API (`VISUAL_PROMPT_TEMPLATE`), detecting action, reveals, and physical comedy purely via computer vision.

### 1.4 Smart Reframing & Computer Vision Pipeline (`reframe_v2.py`)
Converts horizontal 16:9 media into 1080x1920 (9:16) vertical video using an analysis-first, render-second paradigm.

```mermaid
flowchart TD
    A[Input Scene Frame Stream] --> B{Source Aspect Ratio}
    B -->|Already Vertical| C[Pass-through TRACK / 0% Crop Loss]
    B -->|Landscape 16:9| D[12 Stills @ 1024px -> layout_picker.py]
    
    D --> E{Gemini Layout Verdict}
    E -->|none| F[TRACK: Single Subject Analysis]
    E -->|split| G[SPLIT: Coexistence Analysis]
    E -->|screencast| H[SCREENCAST / WIDE Analysis]

    F --> I[MediaPipe BlazeFace + YOLOv8n Head Fallback]
    I --> J[SmoothedCameraman: Heavy Tripod Stabilization]
    J --> K[Generate Dynamic sendcmd x-coordinates]

    G --> L[split_layout.py: Coexistence >= 0.5 & Distance >= 0.20]
    L --> M[Stack 2 Speakers: 1080x960 each with Seam Alignment]

    H --> N[screencast_layout.py: Shot Kind Classification]
    N -->|screen| O[WIDE Layout: focus_crop on Reading Area]
    N -->|beside| P[SCREENCAST: Stack Content + Presenter]
    N -->|webcam detected| Q[INSET: Enlarge Corner Webcam to Bottom Half]

    K & M & O & P & Q --> R[Native FFmpeg Filtergraph / NVDEC Decode]
```

* **Layout Modes:**
  1. **TRACK (Single Subject):** MediaPipe Face Detection identifies facial bounding boxes. If occluded or turned, YOLOv8n (`yolov8n.pt`) detects the upper body. Trajectories are filtered through `SmoothedCameraman` ("Heavy Tripod" inertia), preventing rapid jitter.
  2. **GENERAL (Blurred Backdrop):** For landscapes, groups, or wide scenery. The background is a quarter-resolution blurred copy (`blurred_backdrop`), while foreground content fills 42% of output height (`GENERAL_HEIGHT_RATIO = 0.42`), preventing the "floating stamp in soup" artifact.
  3. **SPLIT (Stacked Two-Shot, `split_layout.py`):** Automatically detects conversation scenes where two people appear simultaneously. Enforces coexistence in >=50% of sampled frames, face separation >=20% width, and face size >=4.5% width. Stacks two 1215x1080 regions down to 1080x960 each with `SPLIT_TIGHTNESS = 0.8`.
  4. **SCREENCAST / WIDE (`screencast_layout.py`):** Uses Gemini vision on 1 still per shot to classify shots into `screen`, `beside`, or `camera`. If `screen`, it computes the horizontal bounding box `[focus_left, focus_right]` to crop around active code/documents without slicing readable text.
  5. **INSET (`camera_inset.py`):** Detects floating webcam windows (Loom/OBS overlays) geometrically. Finds small, off-center, temporally stable face boxes, enlarges the presenter box below, and maps the desktop screen above.
  6. **ALTERNATE (`active_speaker.py`):** Analyzes mouth motion optical differences across speakers (`normalise_activity`), creating jump-cuts to the active speaker.
  7. **PUNCH-IN (`punch_in.py`):** Applies dynamic ~12% digital push-ins timed to audio amplitude peaks or hook emphasis timestamps.

---

## 2. UI/UX Architecture & Layout Breakdown

### 2.1 Design System: Hallmark Lumen "Night Foundry"
The frontend (`dashboard/`) is built on a custom design system documented in `design.md`:
* **Aesthetic Register:** Premium technical instrument style (inspired by Anthropic, Modal, ElevenLabs).
* **Color Palette (OKLCH Color Space):**
  * Canvas: `--color-paper` (`oklch(13% 0.014 265)`) — Deep late-night violet.
  * Elevated Surfaces: `--color-paper-2` (`oklch(16.5% 0.015 265)`).
  * Primary Accent: `--color-accent` (`oklch(76% 0.17 50)`) — Molten Brass.
  * Verb Landmark Accent: `--color-accent-2` (`oklch(68% 0.16 18)`) — Coral Chord.
* **The Two-Register Typography Rule:**
  * Prose & UI Chrome: Rendered in **lowercase** (`Geist` for body, `Instrument Serif 400` for display headings).
  * Machine Readouts & Telemetry: Rendered in **UPPERCASE** (`JetBrains Mono` 10.5–11px, tracking 0.10em, tabular numbers for timecodes, aspect ratios, clip scores).
  * User Content Invariant: Video titles, generated copy, and captions **never** have text transforms applied.

### 2.2 Component Hierarchy & State Tree

```mermaid
graph TD
    App[App.jsx: Root Router & Layout Provider]
    App --> Auth[AuthContext.jsx: Session, Keys & Quota State]
    App --> Landing[Landing.jsx: Marquee Hero & Interactive Instrument]
    App --> Dashboard[Main Dashboard Shell]

    Dashboard --> MediaInput[MediaInput.jsx: URL Ingest, Drag-Drop, Layout Prefs]
    Dashboard --> Processing[ProcessingAnimation.jsx: Real-Time HUD Scanner]
    Dashboard --> Results[Gallery.jsx: Multi-Clip Grid & UGC Gallery]
    
    Results --> ResultCard[ResultCard.jsx: Clip Card, Virality Score, Meta]
    ResultCard --> ClipEditor[ClipEditor.jsx: Multi-Track EDL Word-Snapped Editor]
    ResultCard --> ReframeEditor[ReframeEditor.jsx: Interactive Scene Crop Adjuster]
    ResultCard --> SubtitleModal[SubtitleModal.jsx: Karaoke Styling & Presets]
    ResultCard --> HookModal[HookModal.jsx: Hook Positioning & Animation]
    ResultCard --> ThumbnailStudio[ThumbnailStudio.jsx: Multimodal Concept Studio]
    
    Dashboard --> SaaShortsTab[SaaShortsTab.jsx: Full UGC Video Generator]
    Dashboard --> AutopilotTab[AutopilotTab.jsx: Automated Channel Ingest]
    Dashboard --> AccountPage[AccountPage.jsx: Keys, Quota, GDPR Erasure]
    
    ClipEditor --> RemotionPreview[RemotionPreview.jsx: @remotion/player Realtime Canvas]
```

### 2.3 Timeline & Zero-Latency Scrubbing Mechanics
* **ClipEditor (`dashboard/src/components/ClipEditor.jsx`):**
  * Implements an Edit Decision List (EDL) multi-track timeline with undo/redo reducer state (`editorReducer`).
  * Features three-point editing (Mark In / Mark Out) with dual monitors (Source Monitor and Rendered Clip Monitor).
  * Word-snapping engine: Dragging timeline boundary handles automatically snaps cut points to nearest word boundaries within a 0.35s window (`SNAP_WINDOW_SECONDS = 0.35`).
* **Interactive Player:**
  * Utilizes `@remotion/player` for live client-side playback. Props (`videoUrl`, `subtitles`, `hook`, `effects`) are bound to React state, achieving instant visual updates during subtitle font/color changes without triggering server re-renders.

---

## 3. Technology Stack & Code Distribution Matrix

| Platform Section | Language / Framework | Key Libraries & Sidecars | Execution Boundary | Responsibility |
| :--- | :--- | :--- | :--- | :--- |
| **API & Job Orchestrator** | Python 3.11 / FastAPI | `uvicorn`, `pydantic`, `httpx`, `boto3` | Server Process / Container | REST endpoints, job queues, deploy handover, R2 archiving |
| **Frontend Dashboard** | React 18 / Vite 4 | `tailwindcss`, `lucide-react`, `@remotion/player` | Client Browser | SPA UI, EDL timeline scrubbing, real-time preview |
| **Video Ingestion** | Python | `yt-dlp`, `bgutil` PO token, `urllib` | Container Subprocess | Proxy-routed download, allowlist validation, temp host resolution |
| **Speech-to-Text & ASR** | Python / ONNX / CTranslate2 | `onnx-asr` (Parakeet TDT 0.6b), `faster-whisper`, `py3langid` | GPU Worker / CUDA (Host Lock) | 16kHz speech transcription, VAD segmenting, word timestamps |
| **Multimodal AI Engine** | Python / Google GenAI SDK | `google-genai` (Gemini 3.1 Flash-Lite, 3.7 Flash) | Cloud API (Google AI) | Window scoring (0-100), hook copywriting, visual grounding |
| **Computer Vision Reframing** | Python / PyTorch | `mediapipe` (BlazeFace), `ultralytics` (YOLOv8n), `transnetv2-pytorch` | GPU / NVDEC Worker | Scene transition cuts, face/body tracking, SmoothedCameraman |
| **Native Compositing** | C / FFmpeg CLI | `ffmpeg` with NVENC/NVDEC, `libass`, `loudnorm` | Native OS Subprocess | Fast hardware cuts, sendcmd crops, ASS karaoke subtitle burns |
| **WebCodecs Browser Renderer** | TypeScript / Remotion | `@remotion/web-renderer`, `mediabunny` | Client WebWorker / WebCodecs | Zero-server-cost MP4 client-side rendering directly in browser |
| **Headless Render Service** | TypeScript / Node.js | Express, `@remotion/renderer`, `@remotion/bundler` | Microservice Container (:3100) | Secondary server-side Remotion rendering via shared volumes |
| **SaaS UGC Video Generator** | Python / Multi-API | `fal.ai` (Flux Pro, Kling Avatar v2, Kling v2.6), `elevenlabs` | Async Cloud Orchestrator | End-to-end synthetic ad creation from website URL |
| **Agent / MCP Layer** | Python | Stateless JSON-RPC over HTTP & stdio | Local stdio / Cloud HTTP | Model Context Protocol server exposing tools to LLM agents |

---

## 4. Open-Source DNA & Core Dependencies

| Component | Upstream / Base Project | Custom Engineering vs. Stock Code |
| :--- | :--- | :--- |
| **Video Processing** | `FFmpeg` | **Custom:** Developed `reframe_v2.py` sendcmd dynamic crop generator; `ffmpeg_utils.py` NVENC/NVDEC probing and stream-level metadata scrubbing (`METADATA_SCRUB`); EBU R128 audio normalization. |
| **YouTube Downloader** | `yt-dlp` | **Custom:** Built `yt_clients.py` with GVS PO token integration, 3-tier proxy failover (`proxy_ledger.py`), and path-level non-video allowlists. |
| **ASR Models** | `NVIDIA NeMo Parakeet` & `faster-whisper` | **Custom:** Patched ONNX Runtime intra-op thread spinning; forced Silero VAD to single CPU thread; engineered Cyrillic/Greek script drift detection and repair pipeline. |
| **Scene Transition** | `TransNetV2` & `PySceneDetect` | **Borrowed / Wrapped:** Uses PyTorch weights for deep cut detection; releases GPU memory immediately after scene detection passes. |
| **Face & Body Tracking**| `MediaPipe BlazeFace` & `Ultralytics YOLOv8` | **Custom:** Implemented `SmoothedCameraman` (Heavy Tripod stabilization); IoU face deduplication; custom head-box expansion logic for hook clearance. |
| **Subtitle Engine** | `libass` (via FFmpeg) & `Remotion` | **Custom:** Developed karaoke ASS generator (`subtitles.py`) featuring `\fscx\fscy\t` pop transforms, `BorderStyle 3` active word pill boxes, Hormozi alpha-reveal, and seam-anchored positioning (`{\an5}`). |
| **Client Video Player** | `Remotion` | **Hybrid:** Uses stock `@remotion/player` wrapped inside custom multi-layer compositions (`ShortVideo.tsx`, `HookOverlay.tsx`, `VideoEffects.tsx`). |

---

## 5. Advanced Feature Inspection

### 5.1 Karaoke Dynamic Subtitles (`subtitles.py`)
* **ASS Centisecond Synchronization:**
  * Uses ASS v4.00+ script formatting with `PlayResY: 288` and `ScaledBorderAndShadow: yes`.
  * Words are grouped into brief vertical video chunks (`_collect_word_blocks`, max 16 chars, max 1.4s). Word timings use exact centisecond formatting `H:MM:SS.cc` (`_ass_time`).
* **Visual Effects Implementation:**
  * **Pop Effect:** Uses ASS transform tags `{\fscx90\fscy90\t(0,110,\fscx108\fscy108)}` to scale up the active word by 108% over 110ms without audio desync.
  * **Pill / Box Highlight:** Dynamically injects an active style `Style: Active` with `BorderStyle 3` (solid opaque background box behind the active word). Calculates font color contrast based on background luminance (`_luminance(highlight_color)`).
  * **Hormozi Reveal Style:** Words not yet spoken remain hidden using full alpha `{\alpha&HFF&}`. By retaining their layout bounding slot rather than being deleted, the subtitle sentence never reflows or jumps as words appear.
  * **Dimmed Inactive Text:** Instead of setting alpha (which renders muddy against black outlines in libass), OpenShorts scales the RGB values of inactive text toward dark grey (`_dim_hex_color`), ensuring sharp readability on bright video.
  * **Seam-Aware Positioning on SPLIT Screens:** On two-speaker stacked shots, captions bottom-aligned would obscure the lower speaker. The engine calculates scene boundaries (`split_ranges`) and dynamically overrides alignment to `{\an5}` (dead center on the seam between the two speakers).

### 5.2 Hook Overlay Positioning & Collision Avoidance (`hook_placement.py`)
* Traditional clipping tools hardcode hook overlays at 20% height, directly across talking-head faces.
* OpenShorts runs `choose_y` over candidate vertical positions between 6% (`TOP_MARGIN`) and 80% (`BOTTOM_UI`):
  * Excludes caption zones (bottom 70–88% and seam 42–58%).
  * Samples 6 video frames and computes `face_cost` by measuring overlap with expanded MediaPipe head boxes (`head_box`: eyebrows to chin grown by +15% width, +60% forehead/hair headroom).
  * If face collision is unavoidable, it progressively evaluates smaller text scales (`SHRINK_SCALES = (1.0, 0.85, 0.72)`).

### 5.3 B-Roll & Generative Media Engine (`saasshorts.py`)
* For UGC and synthetic product ads, OpenShorts implements a complete text-to-video workflow:
  1. Scrapes SaaS URL and conducts internet research via Gemini with Google Search grounding.
  2. Generates a 5-segment script: Hook (Avatar) → Problem B-Roll → Solution (Avatar) → Demo B-Roll → CTA (Avatar).
  3. Generates high-fidelity actor portraits using Flux Pro on `fal.ai`.
  4. Synthesizes voiceovers using ElevenLabs TTS.
  5. Drives facial lip-sync using Kling Avatar v2 on `fal.ai`.
  6. Synthesizes B-roll video clips from prompt instructions via Kling v2.6 on `fal.ai`.
  7. Assembles and normalizes final video with subtitles via FFmpeg.

### 5.4 Offline, Licensing, Security & Telemetry
* **Self-Host vs. Cloud Editions:**
  * Self-host operates under 100% BYOK (Bring Your Own Key: Gemini, Fal, ElevenLabs). Setting `BILLING_ENABLED=0` turns off all cloud metering and stripe webhooks, enabling air-gapped local execution.
* **Served Twin Watermarking (`watermarked.py`):**
  * Free-tier video jobs render both a clean canonical video and a served watermarked twin (`wm_*.mp4`). The watermark is burned only in the final captioning pass (`mark_delivery`).
  * When a user upgrades, `unmark_user_library` moves project references to the clean twin without requiring re-renders. A security guard (`_media_guard`) blocks access to clean URLs while `.marked` dotfiles exist.
* **Strict GDPR Article 17 Erasure (`cloud/account.py`):**
  * Account deletion follows an immutable transactional sequence: cancel Stripe subscription → purge Cloudflare R2 media assets → execute atomic DB deletion across all tables registered in `USER_OWNED_TABLES`.
* **Container Handover & Drain Architecture (`docs/architecture/jobs-and-deploys.md`):**
  * Rolling redeployments coordinate via `output/.instance`. The retiring container enters drain mode (`DRAIN_TIMEOUT_SECONDS = 840`), finishing active jobs while passing new traffic to the incoming container. Shared flock files prevent concurrent VRAM saturation across container boundaries.

---

## 6. Key Competitive Advantages

1. **Sub-Cent AI Inference Cost:** By evaluating 12 sampled stills at 1024px for layout detection and text-only transcripts for clip ranking, OpenShorts minimizes API token consumption, allowing sustainable unit economics where competitors face heavy multimodal video streaming bills.
2. **Client-Side Browser Rendering via WebCodecs:** Leveraging `@remotion/web-renderer` in the dashboard enables users to export edited short videos locally on their GPU without consuming backend server compute or incurring queue latency.
3. **Advanced Visual Framing Intelligence:** Moving beyond basic center-cropping, the system dynamically switches between 6 specialized layout modes (Track, General, Split, Screencast, Inset, Alternate), making it suitable for podcasts, presentations, and tutorials.
4. **Collision-Free Subtitle & Hook Placement:** MediaPipe-driven head-box detection and seam-aware subtitle alignment ensure that hook titles and karaoke text never overlap faces or platform UI zones.
5. **Robust Production Resilience:** Built-in safeguards against Parakeet Cyrillic script drift, automated Whisper CPU fallback on CUDA OOM, YouTube client rotation with GVS PO tokens, and automated rolling container drain mechanisms ensure enterprise-grade stability.

---
*Report compiled and verified against the OpenShorts codebase.*

