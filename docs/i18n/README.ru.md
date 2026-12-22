<!-- METARANG-7LANG-HEADER-START -->
<!-- METARANG-DOC-REV: 2026-12-20T20:32:07Z | e04e4e7b8e09 -->
<div dir="ltr" lang="ru-RU" itemscope itemtype="https://schema.org/SoftwareSourceCode">
  <meta itemprop="name" content="WORLD-OF-METARANG / admin-panel" />
  <meta itemprop="codeRepository" content="https://github.com/WORLD-OF-METARANG/admin-panel" />
  <meta itemprop="programmingLanguage" content="PHP 8.4, Laravel 13, Vue 3, TypeScript, Tailwind CSS 4, PHPUnit 12" />
  <meta itemprop="license" content="https://www.gnu.org/licenses/agpl-3.0" />
  <meta itemprop="version" content="AUDIT-v2026.12.19-R3" />
  <meta itemprop="inLanguage" content="ru-RU" />

![Audit Version](https://raw.githubusercontent.com/WORLD-OF-METARANG/audit-engine/main/badges/org-audit-version.svg) ![40-Repo Readiness](https://raw.githubusercontent.com/WORLD-OF-METARANG/audit-engine/main/badges/org-stability.svg) ![8 Operational Flows](https://raw.githubusercontent.com/WORLD-OF-METARANG/audit-engine/main/badges/org-operational-flows.svg)

**Официальные языки (7/7):** [English](https://github.com/WORLD-OF-METARANG/admin-panel/blob/main/README.md) · [فارسی](https://github.com/WORLD-OF-METARANG/admin-panel/blob/main/docs/i18n/README.fa.md) · [العربية](https://github.com/WORLD-OF-METARANG/admin-panel/blob/main/docs/i18n/README.ar.md) · [Русский](https://github.com/WORLD-OF-METARANG/admin-panel/blob/main/docs/i18n/README.ru.md) · [简体中文](https://github.com/WORLD-OF-METARANG/admin-panel/blob/main/docs/i18n/README.zh.md) · [Türkçe](https://github.com/WORLD-OF-METARANG/admin-panel/blob/main/docs/i18n/README.tr.md) · [日本語](https://github.com/WORLD-OF-METARANG/admin-panel/blob/main/docs/i18n/README.ja.md)

> **Архитектурная роль** (`frontend-engineering` · `REPO-021`): Централизованный портал администрирования микросервисов Метаранг, объединяющий JSON API на Laravel 13 / PHP 8.4 (52 контроллера, 83 модели, 17 ролей Spatie RBAC, SQLite-студию переводов, вебхуки кэша и 1 865 тестов PHPUnit с порогом покрытия 98%) с RTL SPA в тёмной теме на Vue 3.5 / Vite 8 / PrimeVue 4.
<!-- METARANG-7LANG-HEADER-END -->

# WORLD-OF-METARANG / `admin-panel` (`REPO-021`)

Официальная **Централизованная панель администрирования микросервисов и операционный портал Метаранг** (`WORLD-OF-METARANG/admin-panel`, `REPO-021`, `GNU AGPL-3.0-only`) для управления гражданами, верификацией KYC, виртуальными землями и лимитами ценообразования, уровнями и самоцветами, династиями, тикетами поддержки, пакетами магазина, обучающими материалами, картами сайта, массовыми рассылками и SQLite-студией переводов. Построена на **Laravel 13.0 / PHP 8.4**, **Laravel Sanctum 4.3**, **Spatie Permission 6.25**, **Spatie Activitylog 4.12**, **Vue 3.5.44**, **Vite 8.3.5**, **PrimeVue 4.4.1** и **Tailwind CSS 4.1.16**.

---

## 1. Архитектурная роль и 4D-таксономия управления

| Измерение управления | Подтверждённое значение из исходного кода | Источник доказательств |
| :--- | :--- | :--- |
| **ID и слаг репозитория** | `REPO-021` · `WORLD-OF-METARANG/admin-panel` | `audit-engine/catalog/index-40-repos.json` |
| **Пакет и версия** | `metarang-admin-panel` (`laravel/framework@^13.0` + `vue@^3.5.44` + `vite@^8.3.5`) · `GNU AGPL-3.0-only` | `package.json` / `composer.json`, `LICENSE` |
| **Научная ветвь** | `frontend-engineering` (`stage5b-portals`, Wave `MR-README-02-WAVE2`) | `technical-analysis.json` (`2.3.0`) |
| **Плоскость исполнения** | `Web-Portal-SSR-SPA` · `laravel13-vue3-spa-docker` | `next.config.ts` / `vite.config.js` / `Dockerfile` |
| **Критичность и готовность** | `Tier-2-Core-Domain` · **91%** (`AUDIT-v2026.12.19-R3`) | `FORENSIC_DOSSIER.md` |
| **Базовый коммит SHA (`main`)** | `3392406d7161df69d310f8b34976adf549310580` (`origin/main`) | `git rev-parse origin/main` |
| **Масштаб кодовой базы** | `881` tracked files · `67,755` non-test LOC · `44,786` test LOC (`112,541` total) | Direct Git + AST scan |
| **Экспортируемые символы и тесты** | **`513`** indexed symbols (`631` modules) · **`1,865`** test cases (`148` files) | `code-graph/snapshots/repos/admin-panel.symbols.json` |
| **Рабочая группа Bale** | `repo:admin-panel` (`github-bale-router/kv-seed.json`) | `github-bale-router/kv-seed.json` |
| **Пиры атомарной блокировки** | `core-microservices`, `web-nextjs`, `app-reactjs`, `sso-core`, `shared-contracts`, `i18n-engine`, `ui-ux`, `ci-actions` | `repo-topology/topology/edges.json` |

---

## 2. Межрепозиторная архитектура и потоки выполнения

### 2.1 Межрепозиторная топология и граф радиуса поражения

```mermaid
flowchart LR
    subgraph AdminBrowser["Admin Operator Browser (Vue 3.5 / Vite 8 SPA)"]
        UI["52 Vue Pages + 53 UI Components\nPrimeVue 4 · Tailwind 4 · CKEditor 5 · Dark Default"]
        STORE["Pinia-Lite Stores (authStore, themeStore, phoneVerification)"]
        AXIOS["Central API Client (resources/js/utils/api.ts)\nSanctum XSRF + Bearer Token + Tab Claim"]
    end

    subgraph LaravelAPI["Laravel 13 / PHP 8.4 API Layer (52 Controllers · 33 Services)"]
        MW["Middleware Stack\nSecurityHeaders · EnsureAdminSanctumAuth · CaptureContentChanges"]
        RBAC["Spatie Permission (17 Granular Roles) + Activitylog"]
        SVC["Domain Services (Citizens, Lands, Levels, Dynasty, Sitemaps, Translations)"]
    end

    subgraph DataAndPeers["Persistence & Ecosystem Integration"]
        MYSQL[("MySQL 8 (metarang-mysql)\n100 Migrations · 83 Models")]
        SQLITE[("SQLite Translation Studio\nlocale -> modal -> tab -> field")]
        REDIS[("Redis Cache / Queue / Sessions")]
        WH["Content Webhook Dispatcher\nPOST /api/webhooks/cache-revalidate -> web-nextjs"]
    end

    UI --> STORE --> AXIOS --> MW --> RBAC --> SVC
    SVC --> MYSQL
    SVC --> SQLITE
    SVC --> REDIS
    MW --> WH
```

### 2.2 Последовательность запросов и аутентификации в рантайме

```mermaid
sequenceDiagram
    autonumber
    participant Operator as Admin Operator (Vue 3 SPA)
    participant Router as Vue Router + menuConfig Guard
    participant API as Laravel 13 API (routes/api.php)
    participant MW as EnsureAdminSanctumAuth + Spatie RBAC
    participant Webhook as CaptureContentChanges -> Queue
    participant Next as web-nextjs Cache Revalidator

    Operator->>API: GET /sanctum/csrf-cookie & POST /api/login
    API-->>Operator: Session Cookie + admin_token + role/permission claims
    Operator->>Router: Navigate to /levels or /translations
    Router->>API: PUT /api/levels/{id} (X-XSRF-TOKEN + Bearer + X-Admin-Tab-Id)
    API->>MW: Verify Sanctum auth, phone verification & role:level-management|super-admin
    MW->>API: Execute Service Transaction + Spatie Activitylog
    API->>Webhook: Record entity change batch (content-webhooks.openapi.json)
    Webhook->>Next: POST /api/webhooks/cache-revalidate (x-webhook-secret)
    API-->>Operator: { success: true, data: Resource, message: "..." }
```

---

## 3. Анатомия кодовой базы и ключевые экспортируемые символы

В таблице ниже индексированы основные архитектурные точки входа, промежуточные слои безопасности, API-клиенты и крупнейшие производственные модули, извлечённые напрямую посредством AST-анализа `origin/main` (полный снимок символов хранится в `WORLD-OF-METARANG/code-graph`).

| Путь к файлу | Строк | Тип | Экспортируемые символы / назначение |
| :--- | :---: | :--- | :--- |
| `.github/workflows/metarang-core.yml` | 60 | `workflow` | `MetaRang Unified Governance & CI` |
| `vite.config.js` | 141 | `js` | *(entrypoint / config)* |
| `bootstrap/app.php` | 51 | `php` | *(entrypoint / config)* |
| `routes/api.php` | 455 | `php` | *(entrypoint / config)* |
| `routes/web.php` | 24 | `php` | *(entrypoint / config)* |
| `app/Http/Middleware/EnsureAdminSanctumAuth.php` | 28 | `php` | `EnsureAdminSanctumAuth` |
| `app/Http/Middleware/SecurityHeaders.php` | 29 | `php` | `SecurityHeaders` |
| `app/Http/Middleware/CaptureContentChanges.php` | 51 | `php` | `CaptureContentChanges` |
| `resources/views/app.blade.php` | 27 | `php` | *(entrypoint / config)* |
| `resources/js/app.js` | 38 | `js` | *(entrypoint / config)* |
| `resources/js/router/index.js` | 658 | `js` | *(entrypoint / config)* |
| `resources/js/router/menuConfig.js` | 119 | `js` | `requiredRolesForPath` |
| `resources/js/utils/api.ts` | 288 | `ts` | `ApiResponse`, `getSanctumStatefulHeaders`, `authApi`, `ensureAdminTabSession` |
| `resources/js/store/authStore.js` | 137 | `js` | `useAuthStore` |
| `resources/js/store/themeStore.js` | 30 | `js` | `useThemeStore` |
| `resources/js/pages/videos/Listing.vue` | 1153 | `vue` | `Listing` |
| `resources/js/pages/levels/Gift.vue` | 989 | `vue` | `Gift` |
| `resources/js/components/ui/FileUploadModal.vue` | 966 | `vue` | `FileUploadModal` |
| `resources/js/pages/levels/GeneralInfo.vue` | 936 | `vue` | `GeneralInfo` |
| `resources/js/pages/activity-logs/Listing.vue` | 844 | `vue` | `Listing` |
| `resources/js/pages/levels/Gem.vue` | 817 | `vue` | `Gem` |
| `resources/js/pages/calendar/Listing.vue` | 795 | `vue` | `Listing` |
| `resources/js/pages/levels/Listing.vue` | 787 | `vue` | `Listing` |
| `app/Services/Translations/TranslationService.php` | 772 | `php` | `TranslationService` |
| `resources/js/components/Sidebar.vue` | 771 | `vue` | `Sidebar` |
| `resources/js/pages/videos/SubCategories.vue` | 709 | `vue` | `SubCategories` |

---

## 4. Матрица проверки контрактов, привязок SDK и безопасности

Все межрепозиторные контракты, схемы backend API, границы аутентификации, заголовки XSS/CSP и интеграции с экосистемой (`shared-sdk`, `i18n-engine`, `ui-ux`) проверены построчно по исходному коду без изменения производственной логики в данной волне документации.

| Контракт / аспект безопасности | Подтверждённое состояние | Ссылка аудита |
| :--- | :--- | :--- |
| **Laravel 13 JSON API & Spatie RBAC** | `routes/api.php` (455 LOC): `auth:sanctum` + `EnsureAdminSanctumAuth` + `CaptureContentChanges` + 17 granular `role:*|super-admin` groups across 52 controllers, 83 models, and 33 domain services | `routes/api.php:95-451` |
| **Content Invalidation Webhook Contract** | OpenAPI 3.0.3 `POST /api/webhooks/cache-revalidate` authenticated by `x-webhook-secret` (`WEBHOOK_SECRET`), synced with `shared-contracts/openapi/admin-panel/content-webhooks.openapi.json` and `web-nextjs` | `docs/content-webhooks.openapi.json` |
| **SPA Auth Token Storage (`SEC-AP-01`)** | Stores `admin_token` in `localStorage` (`57` references) and injects `Authorization: Bearer` alongside Sanctum cookies/XSRF — queued for cookie-only Sanctum session hardening (`MR-AP-01`) | `resources/js/utils/api.ts:45-47`, `authStore.js:47` |
| **HTTP Security Headers & CSP (`SEC-AP-02`)** | Sets HSTS (`max-age=31536000`), `X-Frame-Options: SAMEORIGIN`, `nosniff`, `Referrer-Policy`, `Permissions-Policy`, but omits `Content-Security-Policy` | `app/Http/Middleware/SecurityHeaders.php:21-26` |
| **XSS Sanitization & Rich Text** | Sole `v-html` sink (`DynastyMessages.vue:141`) is sanitized via `DOMPurify 3.4.17` (`resources/js/utils/sanitize.js`); CKEditor 5 isolated in async chunk (`1,009 kB`) | `resources/js/utils/sanitize.js:1-16` |
| **Dark-Mode & RTL / i18n Baseline** | Compliant with Dark-Mode default (`themeStore.js:8` defaults to `'dark'`); hardcoded `dir="rtl"` (`app.blade.php:2`); `0/7` `i18n-engine` UI locales & `0` `@world-of-metarang/shared-sdk` imports | `themeStore.js:8`, `app.blade.php:2` |
| **Container Runtime (`SEC-AP-03`)** | Production `docker/php/Dockerfile:177` runs single-threaded `php artisan serve --port=8080` as `root`; `app.blade.php:18` reads `env('FRONT_END_URL')` directly (breaks under `config:cache`) | `docker/php/Dockerfile:177`, `app.blade.php:18` |
| **Test & Coverage Gate** | `1,865` PHPUnit cases across `108` Feature/Unit files (`98%` CI coverage gate on `app/`); Vite 8 build passes in `4.12s`; `0` frontend Vitest/Playwright tests | `phpunit.xml`, `composer.json:68-76` |

### 4.1 Эталонный фрагмент проверки и интеграции

```bash
# Verify Laravel API tests (PHP 8.4 + SQLite in-memory) and 98% coverage gate
composer test
composer test:coverage
vendor/bin/pint --test

# Verify Vue 3 / Vite 8 production bundle
npm ci
npm run build
```

---

## 5. Точные команды установки, синхронизации, сборки и тестирования

Используйте приведённые ниже детерминированные команды для установки зависимостей, проверки типов и стиля, производственной сборки и запуска локальных тестов.

```bash
# 1. Clone and prepare environment
git clone https://github.com/WORLD-OF-METARANG/admin-panel.git
cd admin-panel
cp .env.example .env

# 2. Install PHP & Frontend dependencies (PHP 8.4 + Node.js 22 LTS)
composer install
npm ci

# 3. Generate application key & run migrations
php artisan key:generate
php artisan migrate

# 4. Run development servers (or Docker Compose: docker compose up -d --build)
php artisan serve --port=8080
npm run dev

# 5. Production frontend build & PHP quality/test gates
npm run build
vendor/bin/pint --test
composer test
composer test:coverage
```

---

## 6. Матрица переменных окружения и конфигурации рантайма

Все параметры конфигурации считываются из переменных окружения (`.env` или окружения контейнера). Никогда не фиксируйте производственные секреты, закрытые ключи или боевые DSN в Git.

| Переменная окружения | Область / обязательность | Значение по умолчанию / пример | Назначение |
| :--- | :--- | :--- | :--- |
| `APP_KEY` / `APP_ENV` / `APP_URL` | Server (Required) | `local` / `http://localhost` | Laravel encryption key, runtime mode, and canonical admin URL |
| `DB_CONNECTION` / `DB_HOST` / `DB_DATABASE` | Server (Required) | `mysql` / `metarang-mysql` / `metarang_db` | Primary MySQL 8 database shared with `core-microservices` |
| `DB_SQLITE_DATABASE` | Server (Required) | `/var/lib/admin-panel/database/database.sqlite` | SQLite storage for game/client translations (`locale -> modal -> tab -> field`) |
| `REDIS_HOST` / `CACHE_STORE` / `QUEUE_CONNECTION` | Server (Prod) | `admin-panel-redis` / `redis` / `redis` | Dedicated Laravel Redis for sessions, cache, and content-webhook queues |
| `FRONT_END_URL` | Server / Blade | `https://metarang.com` | Public portal URL injected into `window.__APP_CONFIG__` |
| `CONTENT_WEBHOOKS_ENABLED` / `WEBHOOK_URL` / `WEBHOOK_SECRET` | Server (Optional) | `false` / `http://localhost:3000/api/webhook` | Controls signed cache-invalidation batch delivery to `web-nextjs` |
| `SITEMAP_GENERATOR_URL` / `SITEMAP_GENERATOR_TOKEN` | Server (Optional) | `http://sitemap-generator-service:8071` | Internal Go `sitemap-generator-service` integration credentials |
| `OPENAI_API_KEY` / `CLOUDFLARE_API_TOKEN` | Server (Optional) | *(empty)* | AI auto-translation providers (`gpt-5-mini` / `@cf/meta/m2m100-1.2b`) |
| `KAVENEGAR_API_KEY` / `SENTRY_LARAVEL_DSN` | Server (Secret) | *(keep secret outside git)* | SMS OTP phone verification and Sentry observability DSN |

---

## 7. Четыре обязательных шлюза `ci-actions@v2` без исключений

Репозиторий управляется **четырьмя обязательными шлюзами `ci-actions@v2`**, обеспечивающими детерминированную безопасность, контроль управления и проверку спецификаций ИИ для каждого Pull Request.

| Слой / шлюз CI | Воркфлоу / Action | Режим проверки | Подтверждённый статус |
| :--- | :--- | :--- | :--- |
| **Слой 1 — Управление** | `reusable-pr-governance.yml@v2` | Блокирующий (без исключений) | Проверяет заголовок Conventional Commit, `Task-UID`, `Citizen-ID`, подпись DCO и связь `Closes`. |
| **Слой 2 — Auto-CI** | `reusable-auto-ci.yml@v2` | Блокирующий | Определяет стек, выполняет сборку, линтинг, проверку типов, модульные тесты и валидацию JSON/YAML. |
| **Слой 3 — Шлюз безопасности** | `reusable-security-gate.yml@v2` | Блокирующий (без исключений) | Запускает Gitleaks, Semgrep SAST, Trivy и проверку закрепления 40-символьных SHA Actions. |
| **Слой 4 — AI Spec Gate** | `reusable-ai-spec-gate.yml@v2` | Блокирующий (`gemini-spec-hard-gate`) | Сверяет diff PR с критериями приёмки `task-hub`. *(Замечание аудита: строка 37 `metarang-core.yml` использует `needs: [governance]` и запланирована к обновлению на `[governance, security-gate]`.)* |

---

## 8. Процесс Issue-First в `task-hub`, реестр XP и 5 хранилищ управления

Каждое изменение в **Метавселенной Метаранг** выполняется по процессу **Issue-First** в `WORLD-OF-METARANG/task-hub` с фиксацией в **реестре опыта XP и международного резюме**:

1. **Подтвердите утверждённый `Task-UID`:** Убедитесь в наличии подзадачи, связанной через GitHub Sub-Issues API с родительской волновой задачей (`WORLD-OF-METARANG/task-hub#101` для `MR-README-02-WAVE2`).
2. **Ветвление и подпись DCO:** Создайте ветку от `origin/main` (прямой push в `main` запрещён), подписывайте каждый коммит `git commit -s`, соблюдайте окончания строк `LF` и формат Conventional Commits с `(<TASK-UID>)`.
3. **Двуязычная передача и синхронизация 7 языков:** Оформите отчёт в `docs/tasks/<TASK-UID>/README.md` и синхронизируйте все 7 языковых версий `README` при изменении архитектуры.
4. **4-секционный шаблон PR и начисление XP:** Укажите `Task-UID`, `Citizen-ID`, ссылку на родительский Hub Issue, `Closes WORLD-OF-METARANG/<repo>#<issue>`, команды проверки и отмеченные `[x]` пункты DCO и лицензии `GNU AGPL-3.0-only`.
5. **Многоуровневая политика слияния:** Документационные PR с зелёными проверками `ci-actions@v2` следуют политике Tiered Auto-Merge из `audit-engine/FORENSIC_MASTER_PLAYBOOK.md`, а изменения рантайма и безопасности требуют явного утверждения главного архитектора.

### Синхронизированные артефакты 5 хранилищ управления (`AUDIT-v2026.12.19-R3`)

| Хранилище | Репозиторий управления | Путь к синхронизированному артефакту |
| :---: | :--- | :--- |
| **Vault 1** | `WORLD-OF-METARANG/audit-engine` | [`catalog/frontend-engineering/admin-panel/FORENSIC_DOSSIER.md`](https://github.com/WORLD-OF-METARANG/audit-engine/blob/feat/forensic-catalog-stages/catalog/frontend-engineering/admin-panel/FORENSIC_DOSSIER.md) & `technical-analysis.json` |
| **Vault 2** | `WORLD-OF-METARANG/code-graph` | [`snapshots/repos/admin-panel.symbols.json`](https://github.com/WORLD-OF-METARANG/code-graph/blob/feat/mr-readme-00-intel-mesh/snapshots/repos/admin-panel.symbols.json) |
| **Vault 3** | `WORLD-OF-METARANG/repo-topology` | [`topology/agents-guides/admin-panel.GEMINI.md`](https://github.com/WORLD-OF-METARANG/repo-topology/blob/feat/mr-readme-00-intel-mesh/topology/agents-guides/admin-panel.GEMINI.md) |
| **Vault 4** | `WORLD-OF-METARANG/executive-specs` | [`architecture/dossiers/frontend-engineering/admin-panel-charter.md`](https://github.com/WORLD-OF-METARANG/executive-specs/blob/feat/mr-readme-00-intel-mesh/architecture/dossiers/frontend-engineering/admin-panel-charter.md) |
| **Vault 5** | `WORLD-OF-METARANG/metarang-media` | [`geo-dossiers/admin-panel.md`](https://github.com/WORLD-OF-METARANG/metarang-media/blob/feat/mr-readme-00-intel-mesh/geo-dossiers/admin-panel.md) |

</div>

---

<!-- METARANG-GOV-GRAPH:START -->
## Живой граф управления, межрепозиторной топологии и Master Sheet

![GOV-STAGE-11](https://img.shields.io/badge/GOV--STAGE--11-staging_%E2%86%92_Dokploy_%2B_k6_%E2%86%92_main-0ea5e9)

- **Каноническая роль и слой:** `admin-panel` · `backend` / `backend-distributed` (`ci_profile: php-laravel`) — Laravel governance operations & back-office administration suite | پنل مدیریت عملیات، نظارت و راهبری سازمانی متارنگ با Laravel
- **Маршрут доставки GOV-STAGE-11:** `staging -> Dokploy Stage + Grafana k6 (AUD-05) -> main` (`dokploy_stage_enabled: true`)
- **Репозитории плоскости управления:** [`.github`](https://github.com/WORLD-OF-METARANG/.github) · [`task-hub`](https://github.com/WORLD-OF-METARANG/task-hub) · [`ci-actions`](https://github.com/WORLD-OF-METARANG/ci-actions) · [`executive-specs`](https://github.com/WORLD-OF-METARANG/executive-specs) · [`repo-topology`](https://github.com/WORLD-OF-METARANG/repo-topology) · [`code-graph`](https://github.com/WORLD-OF-METARANG/code-graph) · [`audit-engine`](https://github.com/WORLD-OF-METARANG/audit-engine) · [`ai-mcp-server`](https://github.com/WORLD-OF-METARANG/ai-mcp-server) · [`github-bale-router`](https://github.com/WORLD-OF-METARANG/github-bale-router) · [`core-algorithms`](https://github.com/WORLD-OF-METARANG/core-algorithms) · [Живая Конституция `v2.3.0`](https://github.com/WORLD-OF-METARANG/executive-specs/blob/main/constitution/governance-constitution.json)
- **Поставщики вверх по потоку (Upstream):** [`ci-actions`](https://github.com/WORLD-OF-METARANG/ci-actions) · [`core-microservices`](https://github.com/WORLD-OF-METARANG/core-microservices)
- **Потребители вниз по потоку (`LOCKSTEP`):** Нет (независимый узел)
- **Каталогизированные алгоритмы ядра (`GOV-ALGO-10`):** [`ALG-SEC-10`](https://github.com/WORLD-OF-METARANG/admin-panel/blob/main/app/Services/ContentWebhooks/DeliveryService.php#L12-L12) (class DeliveryService) · [Центральный реестр](https://github.com/WORLD-OF-METARANG/core-algorithms/blob/main/catalog/algorithms-registry.json)
- **Единая таблица Master Google Sheet (10 вкладок, публичные ссылки):** [1. `Discussions_Queue`](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=1003#gid=1003) · [2. `Repo_Registry`](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=0#gid=0) · [3. `Issues_Queue`](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=1002#gid=1002) · [4. `Dashboard_Summary`](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=1001#gid=1001) · [5. `Repo_Readmes_Master`](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=656180027#gid=656180027) · [6. `Org_Audit_Snapshots`](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=1005#gid=1005) · [7. `Contributors_Master`](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=483767247#gid=483767247) · [8. `Forensic_Bugs_Tracker`](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=491700838#gid=491700838) · [9. `Historical_Tasks_Catalog`](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=25717900#gid=25717900) · [10. `Core_Algorithms_Registry`](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=1804485187#gid=1804485187)
<!-- METARANG-GOV-GRAPH:END -->
