# Local site

This folder contains a self-contained local-running copy of the Ushaq ul Quran Online Academy website.

## Run

Requirements: Node.js 18 or newer.

```powershell
cd projects/Ushaq-ul-Quran-Academy/local-site
node serve.mjs
```

Open `http://127.0.0.1:4173`.

## Pages
- `dist/index.html`
- `dist/courses.html`
- `dist/contact.html`

## Notes
- Urdu is the default language; the header control switches the full interface to English.
- The contact form intentionally does not send anything until a real endpoint is configured.
- WhatsApp and email are visible placeholders until the owner supplies final details.
- Hero PNGs in this repository are web-optimized copies. High-resolution originals remain in the project workspace.
