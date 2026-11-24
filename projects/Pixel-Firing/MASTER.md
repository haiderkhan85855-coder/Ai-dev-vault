# Pixel-Firing — Living Project Handoff

**State:** In active use; initial vault handoff written 2026-11-24 from the owner chat history.
**Product:** SerpNexa cold-outreach email open-tracking pixel system.
**Last verified:** 2026-11-24 (from chat memory; server files not re-inspected in this session).

## What it is
A self-hosted tracking pixel for SerpNexa outreach emails. Each email carries a tiny invisible 1×1 image with a unique pixel ID per prospect. When the prospect opens the email and images load, the pixel fires and the server logs the open.

## How it works
- `t.php` serves a 1×1 transparent GIF and logs timestamp, pixel ID, visitor IP, and user-agent to `opens.log`.
- One unique pixel ID per prospect (e.g. `gray-01`, `kay2-01`, `laguardia-01`).
- Private stats page guarded by a secret key — returns "forbidden" without it.
- `opens.log` itself is locked from direct access.
- Buddy verifies pixel presence as part of the pre-send gate on every outreach email.

## Known issues / open items
- `pixels.json` holds prospect emails and was NOT covered by the `px/.htaccess` (which only blocks `opens.log`) — publicly fetchable as of 2026-10-13. Fix: merge the `.htaccess` snippet from the GPT dashboard zip. (Unverified since Oct 13 — re-check before closing.)
- Pixel self-opens: opening a Sent copy goes through Google proxy and looks identical to a prospect open. Mitigation is prevention + send-time filtering + manual marking, not IP or cookie filtering.

## Current stopping point
In use in every outreach email; no code changes pending in this session.

## Next concrete step
Owner to add further project information here.
