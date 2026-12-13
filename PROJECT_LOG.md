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

## 3. Next Updates (queued)

- [ ] Phase 0→3 build: domain migrations/models/enums, services (`InventoryService`, `CreditService`, `ReconciliationService`, `AuditLogger`), `erp` + `wms` panels, resources, `PlaceOrder` Livewire page, seeder with exact prototype dataset
- [ ] Invariant feature tests (order guards, reconciliation atomicity, RBAC) + smoke tests
- [ ] Phase 4: whitelisted chat tools — `check_balance`, `list_orders`, `check_stock`, `handoff_human`
- [ ] Phase 4: broadcast-based cross-panel live sync (beyond Livewire re-render)
- [ ] Phase 5: UAT with demo accounts, deploy pipeline

## 4. Reviewer Checklist (before commit)

- [ ] New backend code keeps invariants §1.1–1.5 (search `[CRITICAL]`)
- [ ] Guards implemented server-side (never only in Livewire/JS validation)
- [ ] Every WMS write into ERP produces an `ActivityLog` row
- [ ] Conventional Commit message; a §2 row added to this log
