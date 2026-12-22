<!-- METARANG-7LANG-HEADER-START -->
<!-- METARANG-DOC-REV: 2026-12-20T20:32:07Z | e04e4e7b8e09 -->
<div dir="ltr" lang="zh-CN" itemscope itemtype="https://schema.org/SoftwareSourceCode">
  <meta itemprop="name" content="WORLD-OF-METARANG / admin-panel" />
  <meta itemprop="codeRepository" content="https://github.com/WORLD-OF-METARANG/admin-panel" />
  <meta itemprop="programmingLanguage" content="PHP 8.4, Laravel 13, Vue 3, TypeScript, Tailwind CSS 4, PHPUnit 12" />
  <meta itemprop="license" content="https://www.gnu.org/licenses/agpl-3.0" />
  <meta itemprop="version" content="AUDIT-v2026.12.19-R3" />
  <meta itemprop="inLanguage" content="zh-CN" />

![Audit Version](https://raw.githubusercontent.com/WORLD-OF-METARANG/audit-engine/main/badges/org-audit-version.svg) ![40-Repo Readiness](https://raw.githubusercontent.com/WORLD-OF-METARANG/audit-engine/main/badges/org-stability.svg) ![8 Operational Flows](https://raw.githubusercontent.com/WORLD-OF-METARANG/audit-engine/main/badges/org-operational-flows.svg)

**官方语言 (7/7):** [English](https://github.com/WORLD-OF-METARANG/admin-panel/blob/main/README.md) · [فارسی](https://github.com/WORLD-OF-METARANG/admin-panel/blob/main/docs/i18n/README.fa.md) · [العربية](https://github.com/WORLD-OF-METARANG/admin-panel/blob/main/docs/i18n/README.ar.md) · [Русский](https://github.com/WORLD-OF-METARANG/admin-panel/blob/main/docs/i18n/README.ru.md) · [简体中文](https://github.com/WORLD-OF-METARANG/admin-panel/blob/main/docs/i18n/README.zh.md) · [Türkçe](https://github.com/WORLD-OF-METARANG/admin-panel/blob/main/docs/i18n/README.tr.md) · [日本語](https://github.com/WORLD-OF-METARANG/admin-panel/blob/main/docs/i18n/README.ja.md)

> **架构角色** (`frontend-engineering` · `REPO-021`): Metarang 中央运维与微服务管理门户，融合 Laravel 13 / PHP 8.4 JSON API（52 个控制器、83 个模型、17 个 Spatie RBAC 角色、SQLite 游戏翻译工作室、内容缓存 Webhook 与 1,865 个 PHPUnit 测试及 98% 覆盖率门禁）与 Vue 3.5 / Vite 8 / PrimeVue 4 深色模式 RTL SPA。
<!-- METARANG-7LANG-HEADER-END -->

# WORLD-OF-METARANG / `admin-panel` (`REPO-021`)

**Metarang 官方微服务集中管理后台与运营门户**（`WORLD-OF-METARANG/admin-panel`，编号 `REPO-021`，协议 `GNU AGPL-3.0-only`），统一管理公民账户、KYC 认证、虚拟地块与定价限制、公民等级与宝石、家族王朝、客服工单、商店礼包、视频教程、站点地图、批量消息以及基于 SQLite 的客户端翻译工作室。技术栈采用 **Laravel 13.0 / PHP 8.4**、**Laravel Sanctum 4.3**、**Spatie Permission 6.25**、**Spatie Activitylog 4.12**、**Vue 3.5.44**、**Vite 8.3.5**、**PrimeVue 4.4.1** 与 **Tailwind CSS 4.1.16**。

---

## 1. 架构角色与 4D 治理分类矩阵

| 治理维度 | 源码核验基准值 | 证据来源 |
| :--- | :--- | :--- |
| **仓库编号与标识** | `REPO-021` · `WORLD-OF-METARANG/admin-panel` | `audit-engine/catalog/index-40-repos.json` |
| **包名与版本** | `metarang-admin-panel` (`laravel/framework@^13.0` + `vue@^3.5.44` + `vite@^8.3.5`) · `GNU AGPL-3.0-only` | `package.json` / `composer.json`, `LICENSE` |
| **科学分支** | `frontend-engineering` (`stage5b-portals`, Wave `MR-README-02-WAVE2`) | `technical-analysis.json` (`2.3.0`) |
| **执行平面** | `Web-Portal-SSR-SPA` · `laravel13-vue3-spa-docker` | `next.config.ts` / `vite.config.js` / `Dockerfile` |
| **关键等级与就绪度** | `Tier-2-Core-Domain` · **91%** (`AUDIT-v2026.12.19-R3`) | `FORENSIC_DOSSIER.md` |
| **基线提交 SHA (`main`)** | `3392406d7161df69d310f8b34976adf549310580` (`origin/main`) | `git rev-parse origin/main` |
| **代码库规模** | `881` tracked files · `67,755` non-test LOC · `44,786` test LOC (`112,541` total) | Direct Git + AST scan |
| **导出符号与自动化测试** | **`513`** indexed symbols (`631` modules) · **`1,865`** test cases (`148` files) | `code-graph/snapshots/repos/admin-panel.symbols.json` |
| **映射的 Bale 工作组** | `repo:admin-panel` (`github-bale-router/kv-seed.json`) | `github-bale-router/kv-seed.json` |
| **原子锁关联仓库** | `core-microservices`, `web-nextjs`, `app-reactjs`, `sso-core`, `shared-contracts`, `i18n-engine`, `ui-ux`, `ci-actions` | `repo-topology/topology/edges.json` |

---

## 2. 跨仓库架构与运行时执行流

### 2.1 跨仓库拓扑与爆炸半径流程图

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

### 2.2 运行时请求与身份认证时序图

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

## 3. 代码库解剖与核心导出符号总表

下表基于 `origin/main` 静态 AST 扫描结果，索引了主要架构入口、安全中间件、API 客户端及核心生产模块（完整符号快照归档于 `WORLD-OF-METARANG/code-graph`）。

| 文件路径 | 代码行数 | 类型 | 导出符号 / 核心职责 |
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

## 4. 跨仓库契约、SDK 绑定与安全核验矩阵

本次文档波次在不改动任何生产运行代码的前提下，逐行核验了所有跨仓库契约、后端 API 协议、认证边界、XSS/CSP 防护以及生态库（`shared-sdk`、`i18n-engine`、`ui-ux`）接入状态。

| 契约 / 安全核验维度 | 源码实测状态 | 审计定位 |
| :--- | :--- | :--- |
| **Laravel 13 JSON API & Spatie RBAC** | `routes/api.php` (455 LOC): `auth:sanctum` + `EnsureAdminSanctumAuth` + `CaptureContentChanges` + 17 granular `role:*|super-admin` groups across 52 controllers, 83 models, and 33 domain services | `routes/api.php:95-451` |
| **Content Invalidation Webhook Contract** | OpenAPI 3.0.3 `POST /api/webhooks/cache-revalidate` authenticated by `x-webhook-secret` (`WEBHOOK_SECRET`), synced with `shared-contracts/openapi/admin-panel/content-webhooks.openapi.json` and `web-nextjs` | `docs/content-webhooks.openapi.json` |
| **SPA Auth Token Storage (`SEC-AP-01`)** | Stores `admin_token` in `localStorage` (`57` references) and injects `Authorization: Bearer` alongside Sanctum cookies/XSRF — queued for cookie-only Sanctum session hardening (`MR-AP-01`) | `resources/js/utils/api.ts:45-47`, `authStore.js:47` |
| **HTTP Security Headers & CSP (`SEC-AP-02`)** | Sets HSTS (`max-age=31536000`), `X-Frame-Options: SAMEORIGIN`, `nosniff`, `Referrer-Policy`, `Permissions-Policy`, but omits `Content-Security-Policy` | `app/Http/Middleware/SecurityHeaders.php:21-26` |
| **XSS Sanitization & Rich Text** | Sole `v-html` sink (`DynastyMessages.vue:141`) is sanitized via `DOMPurify 3.4.17` (`resources/js/utils/sanitize.js`); CKEditor 5 isolated in async chunk (`1,009 kB`) | `resources/js/utils/sanitize.js:1-16` |
| **Dark-Mode & RTL / i18n Baseline** | Compliant with Dark-Mode default (`themeStore.js:8` defaults to `'dark'`); hardcoded `dir="rtl"` (`app.blade.php:2`); `0/7` `i18n-engine` UI locales & `0` `@world-of-metarang/shared-sdk` imports | `themeStore.js:8`, `app.blade.php:2` |
| **Container Runtime (`SEC-AP-03`)** | Production `docker/php/Dockerfile:177` runs single-threaded `php artisan serve --port=8080` as `root`; `app.blade.php:18` reads `env('FRONT_END_URL')` directly (breaks under `config:cache`) | `docker/php/Dockerfile:177`, `app.blade.php:18` |
| **Test & Coverage Gate** | `1,865` PHPUnit cases across `108` Feature/Unit files (`98%` CI coverage gate on `app/`); Vite 8 build passes in `4.12s`; `0` frontend Vitest/Playwright tests | `phpunit.xml`, `composer.json:68-76` |

### 4.1 标准核验与集成代码片段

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

## 5. 精确安装、同步、构建与测试命令

请使用以下确定性命令完成依赖安装、静态类型与代码规范检查、生产构建以及本地自动化测试执行。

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

## 6. 环境变量与运行时配置矩阵

所有运行时参数均从环境变量（`.env` 或容器注入）读取。严禁将生产密钥、私钥或真实 Sentry DSN 提交至 Git 仓库。

| 环境变量 | 作用域 / 必填性 | 默认值 / 安全示例 | 用途说明 |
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

## 7. `ci-actions@v2` 四重零妥协质量门禁

本仓库全面受控于 **`ci-actions@v2` 四重零妥协质量门禁**，在每次 Pull Request 上强制执行治理校验、自动化 CI、确定性安全扫描及 AI 规范门禁。

| CI 层级 / 门禁 | 工作流 / Action | 执行模式 | 当前仓库验证状态 |
| :--- | :--- | :--- | :--- |
| **第 1 层 — 治理门禁** | `reusable-pr-governance.yml@v2` | 阻断（零妥协） | 强制校验 Conventional Commit 标题、`Task-UID`、`Citizen-ID`、DCO 签名与 `Closes` 关联。 |
| **第 2 层 — 自动化 CI** | `reusable-auto-ci.yml@v2` | 阻断 | 自动识别技术栈，执行构建、Lint、类型检查、单元测试与 JSON/YAML 结构验证。 |
| **第 3 层 — 安全门禁** | `reusable-security-gate.yml@v2` | 阻断（零妥协） | 运行 Gitleaks 密钥扫描、Semgrep SAST、Trivy 漏洞扫描以及第三方 Action 40 位 SHA 锁定校验。 |
| **第 4 层 — AI 规范门禁** | `reusable-ai-spec-gate.yml@v2` | 阻断（`gemini-spec-hard-gate`） | 比对 PR 差异与 `task-hub` 验收标准。*（审计备注：`metarang-core.yml` 第 37 行当前为 `needs: [governance]`，已排期升级为 `[governance, security-gate]`。）* |

---

## 8. `task-hub` Issue-First 治理流程、XP 贡献账本与五大治理金库链接

对 **Metarang 国际开源元宇宙** 的每一项贡献均遵循由 `WORLD-OF-METARANG/task-hub` 协调的 **Issue-First 治理流程**，并计入 **XP 贡献积分账本与国际工程履历**：

1. **确认获批的 `Task-UID`：** 推送分支前，确认已在目标仓库创建子 Issue 并通过 GitHub Sub-Issues API 挂接至父波次中心 Issue（`MR-README-02-WAVE2` 对应 `WORLD-OF-METARANG/task-hub#101`）。
2. **规范分支与 DCO 签名：** 基于 `origin/main` 切出特性分支（禁止直推 `main`），所有提交必须使用 `git commit -s` 签名、严格保持 `LF` 换行并采用包含 `(<TASK-UID>)` 的 Conventional Commits。
3. **双语交付与七语文档同步：** 在 `docs/tasks/<TASK-UID>/README.md` 记录中英/波英交付说明，并在架构变更时同步维护全部 7 种语言 `README`。
4. **四段式双语 PR 模板与 XP 归属：** 填写 `Task-UID`、`Citizen-ID`、父 Issue 链接、`Closes WORLD-OF-METARANG/<repo>#<issue>`、验证结果并勾选 `[x]` DCO 与 `GNU AGPL-3.0-only` 许可声明。
5. **分级自动合并策略：** 低敏感度文档/金库 PR 在 `ci-actions@v2` 全绿后遵循 `audit-engine/FORENSIC_MASTER_PLAYBOOK.md` 的分级合并策略；高敏感度运行时/安全/CI 变更必须获得首席架构师显式批准。

### 同步的五大治理金库存档 (`AUDIT-v2026.12.19-R3`)

| 治理金库 | 治理仓库 | 同步归档路径 |
| :---: | :--- | :--- |
| **Vault 1** | `WORLD-OF-METARANG/audit-engine` | [`catalog/frontend-engineering/admin-panel/FORENSIC_DOSSIER.md`](https://github.com/WORLD-OF-METARANG/audit-engine/blob/feat/forensic-catalog-stages/catalog/frontend-engineering/admin-panel/FORENSIC_DOSSIER.md) & `technical-analysis.json` |
| **Vault 2** | `WORLD-OF-METARANG/code-graph` | [`snapshots/repos/admin-panel.symbols.json`](https://github.com/WORLD-OF-METARANG/code-graph/blob/feat/mr-readme-00-intel-mesh/snapshots/repos/admin-panel.symbols.json) |
| **Vault 3** | `WORLD-OF-METARANG/repo-topology` | [`topology/agents-guides/admin-panel.GEMINI.md`](https://github.com/WORLD-OF-METARANG/repo-topology/blob/feat/mr-readme-00-intel-mesh/topology/agents-guides/admin-panel.GEMINI.md) |
| **Vault 4** | `WORLD-OF-METARANG/executive-specs` | [`architecture/dossiers/frontend-engineering/admin-panel-charter.md`](https://github.com/WORLD-OF-METARANG/executive-specs/blob/feat/mr-readme-00-intel-mesh/architecture/dossiers/frontend-engineering/admin-panel-charter.md) |
| **Vault 5** | `WORLD-OF-METARANG/metarang-media` | [`geo-dossiers/admin-panel.md`](https://github.com/WORLD-OF-METARANG/metarang-media/blob/feat/mr-readme-00-intel-mesh/geo-dossiers/admin-panel.md) |

</div>

---

<!-- METARANG-GOV-GRAPH:START -->
## 实时治理、跨仓库拓扑与主表（Master Sheet）图谱

![GOV-STAGE-11](https://img.shields.io/badge/GOV--STAGE--11-staging_%E2%86%92_Dokploy_%2B_k6_%E2%86%92_main-0ea5e9)

- **规范角色与架构层:** `admin-panel` · `backend` / `backend-distributed` (`ci_profile: php-laravel`) — Laravel governance operations & back-office administration suite | پنل مدیریت عملیات، نظارت و راهبری سازمانی متارنگ با Laravel
- **GOV-STAGE-11 交付路径:** `staging -> Dokploy Stage + Grafana k6 (AUD-05) -> main` (`dokploy_stage_enabled: true`)
- **治理控制平面仓库:** [`.github`](https://github.com/WORLD-OF-METARANG/.github) · [`task-hub`](https://github.com/WORLD-OF-METARANG/task-hub) · [`ci-actions`](https://github.com/WORLD-OF-METARANG/ci-actions) · [`executive-specs`](https://github.com/WORLD-OF-METARANG/executive-specs) · [`repo-topology`](https://github.com/WORLD-OF-METARANG/repo-topology) · [`code-graph`](https://github.com/WORLD-OF-METARANG/code-graph) · [`audit-engine`](https://github.com/WORLD-OF-METARANG/audit-engine) · [`ai-mcp-server`](https://github.com/WORLD-OF-METARANG/ai-mcp-server) · [`github-bale-router`](https://github.com/WORLD-OF-METARANG/github-bale-router) · [`core-algorithms`](https://github.com/WORLD-OF-METARANG/core-algorithms) · [动态治理宪章 `v2.3.0`](https://github.com/WORLD-OF-METARANG/executive-specs/blob/main/constitution/governance-constitution.json)
- **上游提供方:** [`ci-actions`](https://github.com/WORLD-OF-METARANG/ci-actions) · [`core-microservices`](https://github.com/WORLD-OF-METARANG/core-microservices)
- **下游消费方（`LOCKSTEP` 协同节点）:** 无（独立节点或控制平面）
- **已编目核心算法（`GOV-ALGO-10`）:** [`ALG-SEC-10`](https://github.com/WORLD-OF-METARANG/admin-panel/blob/main/app/Services/ContentWebhooks/DeliveryService.php#L12-L12) (class DeliveryService) · [中央注册表](https://github.com/WORLD-OF-METARANG/core-algorithms/blob/main/catalog/algorithms-registry.json)
- **10 标签页主 Google Sheet 实时公开链接（Commenter 权限）:** [1. `Discussions_Queue`](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=1003#gid=1003) · [2. `Repo_Registry`](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=0#gid=0) · [3. `Issues_Queue`](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=1002#gid=1002) · [4. `Dashboard_Summary`](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=1001#gid=1001) · [5. `Repo_Readmes_Master`](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=656180027#gid=656180027) · [6. `Org_Audit_Snapshots`](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=1005#gid=1005) · [7. `Contributors_Master`](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=483767247#gid=483767247) · [8. `Forensic_Bugs_Tracker`](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=491700838#gid=491700838) · [9. `Historical_Tasks_Catalog`](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=25717900#gid=25717900) · [10. `Core_Algorithms_Registry`](https://docs.google.com/spreadsheets/d/1kl5UEoJtUgxh6dbB0bJGO4TcqtfdxfSO4j-r-L9JrFk/edit?usp=sharing&gid=1804485187#gid=1804485187)
<!-- METARANG-GOV-GRAPH:END -->
