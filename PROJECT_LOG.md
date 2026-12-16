# PROJECT LOG — Meridian ERP + FranchiseFlow WMS (Laravel build)

Living document: states the current plan and every update made to the project.
Update it in the same commit as the change it describes. Reviewers: read the newest row of §2 first.

**App repo:** `S:\shido\capstone\meridian-scaffold` · **Design source:** https://github.com/UrChinitaGF/meridian-erp-wms (`experimental`, `v1.0-proposal-baseline`) · **Full plan:** `docs/PROJECT_PLAN.md`

---

## 1. The Plan (condensed)

Rebuild the two single-file prototypes as one **Laravel 13.x + FilamentPHP 5.x + Livewire 4.x +
TailwindCSS 4.x** application, preserving all business rules, the Cal.com-inspired design, and
the ERP↔WMS integration contract. Phases and full detail: `docs/PROJECT_PLAN.md` §8.

**Invariants that must survive every phase** (tagged `[CRITICAL]` in code):

1. ERP DB is the single source of truth; WMS never caches ERP data.
2. Order guards server-side + atomic: `qty ≤ live stock`; `outstanding + total ≤ credit_limit`.
3. Reconciliation is one transaction: stock deduction + completed sales order + credit
   settlement + audit log (+ notification).
4. Every WMS write into ERP is audit-logged (actor `Branch #xxx (WMS)`).
5. RBAC enforced by policies, never only by hiding UI elements.

## 2. Update Log

| Date | Update | Files | Review focus |
|---|---|---|---|
| 2026-12-13 | Scaffolded the Laravel app: Laravel 13.46 + Filament 5 + Livewire 4 installed on PHP 8.5, SQLite database, default `admin` panel provider | `composer.json`, `composer.lock`, `app/Providers/Filament/AdminPanelProvider.php` | Stock skeleton — no domain logic yet |
| 2026-12-13 | Wrote project plan v1.0 (ERP core concepts → module/phase outline) | `docs/PROJECT_PLAN.md` | Conceptual only, no stack commitments |
| 2026-12-13 | Reconstructed plan to **v2.0**: locked stack (Laravel 13.x / Filament 5.x / Livewire 4.x / Tailwind 4.x), adopted prototype repo as design source (token + view mapping tables), comment/PR conventions, docs map | `docs/PROJECT_PLAN.md` | §2 stack table vs `composer.json`; §3.1 tokens vs prototype `:root` |
| 2026-12-13 | Replaced stock Laravel README with project README: overview, stack, quick start, demo accounts, full ERP↔WMS loop, docs map, review conventions | `README.md` | Demo credentials table matches seeder |
| 2026-12-13 | Created this project log (plan + updates done) | `PROJECT_LOG.md` | — |
| 2026-12-13 | **Phase 0→3 baseline build**: domain layer (9 migrations, 6 enums, 8 models), invariant services (`InventoryService`, `CreditService`, `OrderingService`, `ReconciliationService`, `AuditLogger`), `erp` + `wms` panels, 8 Filament resources + dashboard widgets, `PlaceOrder` Livewire page, exact-prototype seeder, Tailwind 4 `@theme` tokens, notifications table | `app/**`, `database/**`, `resources/css/app.css` | Search `[CRITICAL]` — all guards live in services, not UI. `AdminPanelProvider` retired in favour of `ErpPanelProvider` + `WmsPanelProvider` (`bootstrap/providers.php`) |
| 2026-12-13 | PHP 8.5 + Filament 5 quirk: trait-flattened nav statics cannot be redeclared and bare `UnitEnum` resolves namespaced — navigation expressed as `getNavigationGroup()` / `getNavigationLabel()` / `getNavigationIcon()` overrides matching base signatures | `app/Filament/**` | Do not reintroduce `protected static $navigationGroup` in namespaced Filament classes |
| 2026-12-13 | Create pages gate direct access via policy (`abort_unless(canCreate(), 403)` in `mount()`) — Filament 5 does not gate the `/create` route itself | `app/Filament/Erp/Resources/*/Pages/Create*.php` | RBAC invariant §6.5 over HTTP |
| 2026-12-13 | **Test run: 16/16 feature tests green** (42 assertions) — order guards (stock + credit), reconciliation atomicity (full rollback when stock moved), double-verify rejection, RBAC per persona, panel smoke. Live E2E demo: `scripts/demo-erp-wms-loop.php` → FF-9003 placed → SO-8004 created (source WMS), stock 150→140, credit 10,500→10,999.90→10,500, audit `Branch #402 (WMS)`. Server smoke: `/erp/login` + `/wms/login` 200, guests 302 | `tests/Feature/*`, `scripts/demo-erp-wms-loop.php` | Commit `b6b48e9` |
| 2026-12-15 | **Fix: ERP dashboard "Latest Activity" widget stuck on "Loading..." forever.** Root cause: Livewire 4.4.12's shipped `dist/livewire.esm.js` has no `__lazyLoad` client handler, while its PHP `SupportLazyLoading` hook renders lazy placeholder HTML whose only trigger is `$wire.__lazyLoad(...)`. Filament 5 lazy-mounts dashboard widgets by default, so the widget's island mounted as a placeholder that no browser event could ever load (stats widgets escaped via a parent-driven partial; table widgets have no such fallback). Fix: opted the three dashboard widgets out of lazy mounting (`protected static ?bool $isLazyLoaded = false;`) so they render inline on first paint, which also matches the prototype design. Verified in a real browser (ERP + WMS dashboards fully render, branch-scoped labels intact) and by a red/green test cycle | `app/Filament/Erp/Widgets/ErpStatsWidget.php`, `app/Filament/Erp/Widgets/LatestActivityWidget.php`, `app/Filament/Wms/Widgets/WmsStatsWidget.php` | Search `isLazyLoaded` — the override carries a comment naming the vendor gap; remove it only when the Livewire JS bundle ships `__lazyLoad` |
| 2026-12-15 | **Test suite: 42/42 green** (73 assertions). Added `AdminPanelSweepTest`: every registered panel page returns 200 for the admin persona (audit-log create/edit and WMS branch-order create are intentionally unregistered, so they are excluded by design), plus regression assertions that both dashboards ship their widget content in the initial HTML (proven red when lazy mounting is re-enabled) | `tests/Feature/AdminPanelSweepTest.php` | The dashboard assertions are the cheap always-on signal for the lazy-load vendor gap |

## 3. Next Updates (queued)

- [x] Phase 0→3 build: domain migrations/models/enums, services, `erp` + `wms` panels, resources, `PlaceOrder` Livewire page, seeder with exact prototype dataset
- [x] Invariant feature tests (order guards, reconciliation atomicity, RBAC) + smoke tests — 16/16 green
- [ ] Phase 4: whitelisted chat tools — `check_balance`, `list_orders`, `check_stock`, `handoff_human`
- [ ] Remove the eager-render workaround on the three dashboard widgets once the
  installed Livewire 4.x JS bundle ships the `__lazyLoad` client handler (the PHP
  hook already renders placeholders that depend on it). The `AdminPanelSweepTest`
  dashboard assertions will confirm the swap is safe.
- [ ] Phase 4: broadcast-based cross-panel live sync (beyond Livewire re-render)
- [ ] Phase 5: UAT with demo accounts, deploy pipeline

## 4. Reviewer Checklist (before commit)

- [ ] New backend code keeps invariants §1.1–1.5 (search `[CRITICAL]`)
- [ ] Guards implemented server-side (never only in Livewire/JS validation)
- [ ] Every WMS write into ERP produces an `ActivityLog` row
- [ ] Conventional Commit message; a §2 row added to this log
