# LevelledUp — Repository and Delivery Workflow

## Repository split
- **AI Dev Vault:** decisions, architecture, policies, evidence.
- **Private `levelledup-rebuild`:** application code, tests and CI.
- **Never version:** service accounts, host credentials, `.env*`, runtime storage, generated caches, backups, logs, zips.

Track `app/`, `public/`, `firebase/`, `data/`, `tests/`, `tools/`, `docs/` and approved configuration templates. Use `main` (release-ready), `staging` (integration), `feature/*` (code), and `data/*` (catalogue only). Keep large data changes isolated from security/backend work.

## Delivery gate
`clean commit → Linux CI → staging deploy → staging evidence → owner approval → production`

Staging needs PHP 8.3+, host-only environment variables, service account outside web root, non-public writable storage, correct Firebase authorized domain, sync disabled by default, and rollback plan. Production requires explicit approval, reviewed Firebase rule replacement, consent/CMP readiness, monitoring, and one-at-a-time cron enablement.