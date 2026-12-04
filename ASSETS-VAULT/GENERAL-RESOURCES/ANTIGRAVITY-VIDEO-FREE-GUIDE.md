# Antigravity se video, free

Source: user-provided `Antigravity-Video-Free-Guide.pdf` (4 pages). This transcription belongs in the general resources collection, not in either AI instruction file.

## Workflow

1. Install Antigravity from https://antigravity.google, sign in, and open an empty project folder such as `my-videos`.
2. The PDF names Gemini 3.8 Flash as its free model choice. It notes weekly free-plan limits and says to trust the model menu in the app because model names can change.
3. Paste the setup prompt below into Antigravity chat (not Terminal).
4. Install the Lemo-Opuscar skill.
5. Fill in the lyric-video master prompt and render an MP4.

## Setup prompt

```text
Set up this computer to make animated videos.
1. Check Node.js 22+, FFmpeg, Python 3.11 and Chrome. Install anything missing.
2. Run: npx skills add heygen-com/hyperframes -g -y -a antigravity
3. Run: npx skills add lemomo-ai/lemo-opuscar -g -y -a antigravity
4. Run: npx --yes hyperframes@0.8.143 doctor and fix anything it reports.
5. Make a Python venv in ~/video-tools with: torch torchaudio librosa demucs.
6. Install whisper.cpp (whisper-cli) and download the ggml-large-v3 model.
Tell me at the end what works and what failed.
```

Keep about 10 GB free and use good Wi-Fi. Review command permission requests before allowing them. If something fails, fix and test failures one at a time.

## Lemo-Opuscar skill

The PDF describes 66 code-made film styles. Repository: https://github.com/lemomo-ai/lemo-opuscar

Send this to Antigravity:

```text
clone this repo and save it as skill - https://github.com/lemomo-ai/lemo-opuscar.git
```

If setup prompt line 3 succeeded, the PDF says the skill is already installed.

## Master prompt

```text
Make a 9:16 lyric video.
SONG: [put your song file here]
LYRICS: [paste lyrics, one line per row]
STYLE: [describe the look]
Sync every word to the singing, check the timing before rendering, then render an MP4 and tell me where it is.
```

- SONG: path to the MP3; drag it into chat or use a path such as `~/Downloads/song.mp3`.
- LYRICS: one line per row, in sung order; include only the lines in the clip.
- STYLE: describe font, colours, word animation and background, or name a Lemo-Opuscar style.
- For YouTube, change 9:16 to 16:9. The PDF recommends a first video of 10–30 seconds.

## Example from the PDF: Afusic - Pal Pal

The example uses Afusic's *Pal Pal* in the Aao Milo Sajna style. It says to change only the song path:

```text
Make a 9:16 lyric video.
SONG: ~/Downloads/Afusic - Pal Pal (Official Music Video) Prod. @AliSoomroMusic_17_27.mp3
LYRICS:
Pal-pal jeena muhaal mera tere bina
Yeh saaray nashay bekaar
teri aankhon ke siwa
Ghar nahi jaata, mein bahar
Rehta tera intezaar
Mere khuwabon main aa naa
kar ke solah singhaar
STYLE: Epic word-by-word. One lowercase word in the centre, timed to the singing, bold Poppins ExtraBold with tight letter spacing. Background is a duotone (deep blue in the first half, wine red after) with film grain. The text inverts colour over light and dark areas, like a difference blend. White flash frames on strong beats, and a pixel-mosaic dissolve between lines.
Sync every word to the singing, check the timing before rendering, then render an MP4 and tell me where it is.
```

## Troubleshooting prompts shown in the PDF

If words appear late: “The words appear too late. Re-time them from the vocals and show me the frame at 0:05.”

For a visual change: “Make the text bigger and use red in the second half. Show me 3 frames before rendering.”

Use songs you have the right to post. The PDF credits @aansh.ai and says to tag the creator when posting. It also says model names were checked on 11 Nov 2026; trust the model menu in your app.

---

This is a text transcription of the PDF's instructions. Page artwork and example still images are not embedded in this Markdown file.