# GEMINI.md — Canonical AI Agent & Gemini CLI Context (`WORLD-OF-METARANG/admin-panel`)

> **Audit Baseline:** `AUDIT-v2026.12.19-R3` · **Baseline SHA:** `3392406d7161df69d310f8b34976adf549310580` (`origin/main`)  
> **4D Taxonomy:** `REPO-021` · `frontend-engineering` · `Web-Portal-SSR-SPA` · `Tier-2-Core-Domain` · Readiness `91%`

## 1. Repository Role, Stack & Cross-Repo Topology
- **Repository:** `WORLD-OF-METARANG/admin-panel` (`metarang-admin-panel (laravel/laravel + Vue 3 SPA)`, `AGPL-3.0-only`)
- **Primary Stack:** PHP ^8.4, Laravel 13.0, Laravel Sanctum 4.3, Spatie Permission 6.25, Spatie Activitylog 4.12, Vue 3.5.44, Vue Router 4.6.3, Pinia 3.0.4 (pinia-lite alias), PrimeVue 4.4.1, Tailwind CSS 4.1.16, Vite 8.3.5, CKEditor 5, PHPUnit 12.0
- **Footprint:** `881` tracked files, `67,755` non-test code LOC, `513` exported symbols, `1,865` automated test cases (63 Feature + 45 Unit PHPUnit test files (1,865 test cases, 44,786 test LOC, 98% CI coverage gate on app/); Vite 8 frontend build passes in 4.12s (0 frontend Vitest/Playwright specs)).
- **Key Entrypoints:** `artisan`, `composer.json`, `package.json`, `vite.config.js`, `bootstrap/app.php`, `routes/api.php`, `routes/web.php`, `app/Http/Middleware/EnsureAdminSanctumAuth.php`, `app/Http/Middleware/SecurityHeaders.php`, `app/Http/Middleware/CaptureContentChanges.php`
- **Atomic-Lock Peers:** `core-microservices`, `web-nextjs`, `app-reactjs`, `sso-core`, `shared-contracts`, `i18n-engine`, `ui-ux`, `ci-actions`
- **Mapped Bale Working Group:** `repo:admin-panel (routed via github-bale-router/kv-seed.json)`

## 2. Active Security, Architecture & CI Guardrails (Do Not Regress)
- **`SEC-AP-01` (HIGH) — `resources/js/utils/api.ts:45-47, 123; resources/js/store/authStore.js:46-48; resources/js/router/index.js:541-563`:** Stores privileged admin bearer token (`admin_token`) in `localStorage` (`57` references across the SPA) and injects `Authorization: Bearer` alongside Sanctum cookies/XSRF headers; any XSS or compromised third-party dependency (e.g. legacy jQuery/Select2 or CKEditor plugin) can exfiltrate `super-admin` tokens.
- **`SEC-AP-02` (HIGH) — `app/Http/Middleware/SecurityHeaders.php:21-26`:** Sets HSTS, `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, and `Permissions-Policy`, but emits **no `Content-Security-Policy` header** on the high-privilege administrative portal (`frame-ancestors 'none'`, `script-src`, `object-src 'none'`, `base-uri 'self'` all missing).
- **`SEC-AP-03` (HIGH) — `docker/php/Dockerfile:76-177`:** Production container executes Laravel's single-threaded development server (`php artisan serve --host=0.0.0.0 --port=8080 --no-reload`) as `root` (no `USER www-data`), causing head-of-line blocking under concurrent admin/webhook traffic and elevated container privilege.
- **`SEC-AP-04` (MEDIUM) — `.env.example:91; resources/views/app.blade.php:18; composer.json:2,6`:** `.env.example:91` commits a live self-hosted Sentry DSN (`https://<redacted-dsn>@sentry.irpsc.com/11`); `app.blade.php:18` calls `env('FRONT_END_URL')` directly (returns empty under `php artisan config:cache`); `composer.json:2,6` still declares placeholder `laravel/laravel` and `MIT` license despite repository `LICENSE` being `GNU AGPL-3.0-only`.
- **`SEC-AP-05` (MEDIUM) — `.github/workflows/metarang-core.yml:37; resources/js/router/menuConfig.js:34,38`:** `ai-spec-gate` declares `needs: [governance]` instead of `[governance, security-gate]`; `menuConfig.js:34` omits `super-admin` from the `admins` menu roles (drifting from `routes/api.php:296`), and line 38 has a permission typo (`respond-to-citziens-safety-tickets`).

## 3. Mandatory Verification & Issue-First Governance Workflow
- **No Direct Main Commits:** Every change requires an approved `WORLD-OF-METARANG/task-hub` `Task-UID`, DCO sign-off (`git commit -s`), valid `Citizen-ID` (`HM-\d{4,10}`), and `Closes WORLD-OF-METARANG/admin-panel#<issue>` in the 4-section bilingual PR template.
- **Mandatory Local Verification Commands:**
  ```bash
  composer test
composer test:coverage
vendor/bin/pint --test
npm ci && npm run build
  ```
- **Zero-Override Invariants:** Enforce strict `LF` line endings, 40-char Commit SHA pinning for third-party GitHub Actions, sequential AI queueing (`ai-spec-gate.needs: [governance, security-gate]`), zero hardcoded secrets/tokens, and zero inline scanner bypass directives.
- **7-Language Parity & Task Handoff:** Keep root `README.md` synchronized with `docs/i18n/README.{fa,ar,ru,zh,tr,ja}.md` (`dir="rtl"` for `fa`/`ar`, `dir="ltr"` for others) and record every deliverable in bilingual `docs/tasks/<TASK-UID>/README.md`.

## 4. Autonomous Gemini CLI & Edge MCP Tooling
- Inspect `code-graph/snapshots/repos/admin-panel.symbols.json` and query `get_repo_evidence_pack("admin-panel")` on `audit-engine/mcp/polyrepo-stdio-server.mjs` or `dev_get_repo_topology_impact` on `ai-mcp-server` (`/mcp/dev`) before changing any route contract, auth/RBAC boundary, or `shared-sdk` integration.

---

<!-- METARANG-GOV-GRAPH:START -->
## Live Governance Graph & Agent Preflight (`v2.3.0`)
- **Preflight CLI:** `python3 ../task-hub/scripts/metarang_preflight.py --repos admin-panel --format markdown --live-leases`
- **Edge MCP Tool:** `metarang_get_live_governance_context({ "repos": ["admin-panel"] })`
- **Living Constitution:** [`governance-constitution.json`](https://github.com/WORLD-OF-METARANG/executive-specs/blob/main/constitution/governance-constitution.json) (`v2.3.0` · `AE-MOD-01`, `AE-HC-02`, `GOV-STAGE-11`, `GOV-RCA-12`)
- **GOV-STAGE-11 Branch Rule:** Runtime bugfix PRs MUST target `staging` first (`TH-05`), verify Dokploy Stage + Grafana `k6` (`AUD-05`), then promote `staging -> main`.
- **Upstream Providers:** `ci-actions`, `core-microservices` · **Downstream `LOCKSTEP` Consumers:** None
- **Cataloged `ALG-*` Guards (`CG-ALGO-01`):** `ALG-SEC-10` ([registry](https://github.com/WORLD-OF-METARANG/core-algorithms/blob/main/catalog/algorithms-registry.json))
- **Local Verification Commands:** `php artisan test`
- **Master Google Sheet (10 Live Commenter Tabs):** [Discussions_Queue](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=1003#gid=1003) · [Repo_Registry](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=0#gid=0) · [Issues_Queue](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=1002#gid=1002) · [Dashboard_Summary](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=1001#gid=1001) · [Repo_Readmes_Master](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=656180027#gid=656180027) · [Org_Audit_Snapshots](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=1005#gid=1005) · [Contributors_Master](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=483767247#gid=483767247) · [Forensic_Bugs_Tracker](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=491700838#gid=491700838) · [Historical_Tasks_Catalog](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=25717900#gid=25717900) · [Core_Algorithms_Registry](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=1804485187#gid=1804485187)
<!-- METARANG-GOV-GRAPH:END -->
