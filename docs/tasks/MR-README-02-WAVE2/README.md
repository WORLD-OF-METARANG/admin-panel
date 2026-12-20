# MR-README-02-WAVE2 — Full-Depth 7-Language Documentation & Forensic Alignment (`admin-panel`)

## English Architecture & Handoff Summary

- **Task-UID:** `MR-README-02-WAVE2`
- **Citizen-ID:** `HM-2000001` (`@hosseinqadiri`)
- **Parent Hub Issue:** `WORLD-OF-METARANG/task-hub#101`
- **Linked Sub-Issue:** `WORLD-OF-METARANG/admin-panel#123`
- **Stage & Audit Baseline:** `stage5b-portals` (`frontend-engineering`) · `AUDIT-v2026.12.19-R3` · Baseline SHA `3392406d7161df69d310f8b34976adf549310580`

### Verified Deliverables
1. **Code-Grounded Root `README.md` (`en-US`, `dir="ltr"`):** Prepended canonical `<!-- METARANG-7LANG-HEADER-START -->` block with `Schema.org/SoftwareSourceCode`, `AUDIT-v2026.12.19-R3`, 3 live `audit-engine` SVG badges, 7-locale switcher, and complete 8-section architecture documentation with two `mermaid` diagrams.
2. **Full-Depth 6-Language Localization Bundle (`docs/i18n/README.{fa,ar,ru,zh,tr,ja}.md`):** Complete un-summarized 8-section translations with `dir="rtl"` for `fa-IR` and `ar-SA`, and `dir="ltr"` for `ru-RU`, `zh-CN`, `tr-TR`, and `ja-JP`.
3. **Canonical Agent Guardrails (`GEMINI.md`):** Synchronized verbatim with `WORLD-OF-METARANG/repo-topology/topology/agents-guides/admin-panel.GEMINI.md`.
4. **Synchronized 5 Governance Vaults:** Archived in `audit-engine#10`, `code-graph#8`, `repo-topology#7`, `executive-specs#4`, and `metarang-media#109` (`23/40` repositories).

### Local Verification Commands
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

<div dir="rtl" lang="fa-IR">

## خلاصه معماری و تحویل تسک (فارسی)

- **شناسه تسک (`Task-UID`):** `MR-README-02-WAVE2`
- **شناسه شهروندی (`Citizen-ID`):** `HM-2000001` (`@hosseinqadiri`)
- **ایشوی والد:** `WORLD-OF-METARANG/task-hub#101`
- **زیر‌ایشوی مخزن:** `WORLD-OF-METARANG/admin-panel#123`
- **مرحله و نسخه بازرسی:** `stage5b-portals` (`frontend-engineering`) · `AUDIT-v2026.12.19-R3` · کامیت پایه `3392406d7161df69d310f8b34976adf549310580`

### اقلام تحویلی راستی‌آزمایی‌شده
1. بازنویسی کامل و ۸ بخشی `README.md` ریشه (`en-US`) همراه با بلوک `Schema.org/SoftwareSourceCode`، سه نشان زنده `audit-engine`، نوار ۷ زبان و دو نمودار `mermaid` منطبق بر کد منبع واقعی.
2. تولید هر ۶ ترجمه کامل و هم‌عمق بدون خلاصه‌سازی در `docs/i18n/README.{fa,ar,ru,zh,tr,ja}.md` با جهت `dir="rtl"` برای فارسی و عربی.
3. استقرار فایل مرجع `GEMINI.md` همگام با `repo-topology` و هم‌ترازی کامل با هر ۵ خزانه حاکمیتی بدون هیچ‌گونه تغییر در کد تولیدی مخزن و با رعایت پایان خط LF و امضای DCO.

</div>
