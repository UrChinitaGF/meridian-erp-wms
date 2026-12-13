# Meridian ERP + FranchiseFlow WMS — Project Plan

**Version:** v2.0 — reconstructed for the target stack (supersedes v1.0 conceptual outline, §11)
**Date:** 2026-12-13
**Status:** Active — Phase 0/1 (scaffolding + domain build)
**App repo:** `S:\shido\capstone\meridian-scaffold` (Laravel application)
**Design source:** https://github.com/UrChinitaGF/meridian-erp-wms — single-file prototypes treated as the executable specification (local: `S:\shido\capstone\meridian-erp-wms`, branch `experimental`)
**Master plan:** `S:\shido\wms-prompt-master-plan.md` · **Update log:** `PROJECT_LOG.md` (repo root)

---

## 2. Tech Stack (required)

| Layer | Technology | Version | Role |
|---|---|---|---|
| Backend / framework | **Laravel** | **13.x** (`^13.17`, installed 13.46.0) | Routing, Eloquent ORM, validation, policies, transactions, storage |
| Admin UI | **FilamentPHP** | **5.x** (`^5.0`) | Two panels (`erp`, `wms`), resources, widgets, actions |
| Interactivity | **Livewire** | **4.x** (bundled via Filament) | Branch ordering with live stock, live re-render on writes |
| Styling | **TailwindCSS** | **4.x** (`@theme` tokens) | Port of the prototype design system; panel theming |
| Persistence | SQLite (baseline) / MySQL-ready | — | Single shared DB for both panels |
| Testing | PHPUnit 12 | — | Feature tests for every business invariant |

## 3. Design Source — Existing GitHub Project

The repo `UrChinitaGF/meridian-erp-wms` ships two single-file HTML prototypes
(`erp_app.html`, `wms_app.html`) sharing a localStorage database. They are the executable
specification; the rebuild preserves their data model, workflows, guards, and design language.

### 3.1 Design tokens (extracted from the prototypes → Tailwind 4 `@theme`)

| Token | Light | Dark | Tailwind 4 |
|---|---|---|---|
| `--bg` | `#ffffff` | `#0f1115` | `--color-bg` |
| `--card-bg` | `#ffffff` | `#16181d` | `--color-card` |
| `--text` | `#242424` | `#ededed` | `--color-text` |
| `--text-muted` | `#898989` | `#9ba1a6` | `--color-muted` |
| `--border` | `rgba(34,42,53,.08)` | `rgba(255,255,255,.1)` | `--color-border` |
| `--accent` | `#000000` | `#ffffff` | `--color-accent` (monochrome inversion) |
| shadows / radius | layered card+elevated, 8px, pill 9999px | — | `--shadow-card`, `--shadow-elevated`, `--radius-card` |
| Fonts | **Inter** (UI) + **Roboto Mono** (numeric) | — | `--font-sans`, `--font-mono` |
| Status pills | emerald=verified/active, amber=pending, red=rejected/cancelled | — | shared badge colors on enums |

### 3.2 View mapping (prototype → Filament)

| Prototype view | Target (panel) |
|---|---|
| ERP Dashboard (stats + activity) | ErpPanel dashboard: stats widgets + latest Activity table |
| Inventory | `ProductResource` (ErpPanel) |
| Sales & Orders | `SalesOrderResource` (ErpPanel) |
| Purchasing | `PurchaseOrderResource` + `VendorResource` (ErpPanel) |
| User Management (RBAC) | `UserResource` + policies (ErpPanel) |
| Audit Logs | `ActivityLogResource` (read-only, ErpPanel) |
| Branches / credit ledger | `BranchResource` (ErpPanel; read-only for non-admin) |
| Branch Ordering | WmsPanel: `PlaceOrder` Livewire page (live ERP stock picker) |
| Reconciliation & Proofs | `BranchOrderResource` with `VerifyPayment` action (WmsPanel) |
| Notifications | Laravel database notifications + Filament bell on both panels |

## 4. Project Summary

Build **Meridian ERP** — an integrated Enterprise Resource Planning application that runs the
company's core business processes on **one shared database** (single source of truth), with a
companion **FranchiseFlow WMS** (warehouse management) that operates *on top of* the ERP's data
rather than beside it.

- **Single source of truth** — inventory, prices, orders, and branch credit live in one ERP
  database; the WMS reads them live and never keeps a cached copy.
- **Process integration** — a branch order placed in the WMS flows through stock validation,
  credit validation, payment reconciliation, sales-order creation, and the audit trail without
  manual re-entry.

## 5. Modules (core functions in scope)

| Module | ERP core function | In this project |
|---|---|---|
| Inventory management | Stock levels, product catalog | `Product` (SKU, price, stock, status), live stock checks |
| Sales & orders | Order-to-cash | `SalesOrder` (Pending → Processing → Completed) |
| Purchasing | Procure-to-pay | `PurchaseOrder` + `Vendor` (Pending → Approved), receiving adds stock |
| Finance (lite) | Credit control | Branch `creditLimit` / `outstanding` ledger, guard on every order |
| HR / Access | Users & permissions | `User` + roles (Admin / Sales Manager / Warehouse Staff), enforced by policies |
| Audit & compliance | Traceability | Every write recorded (actor, role, event, severity) |
| WMS (companion) | Receiving → fulfillment | Branch ordering, payment-proof upload, reconciliation write-back |

## 6. Data Model (master vs transactional)

- **Master data:** `Product`, `Vendor`, `Branch`, `User`
- **Transactional data:** `SalesOrder`, `PurchaseOrder`, `BranchOrder` (+ payment proofs)
- **System data:** audit log, notifications

## 7. Business Invariants — tagged `[CRITICAL]` in code

1. ERP database is the **single source of truth** — WMS never caches ERP state.
2. Order guards are **server-side and atomic**: `qty ≤ live stock` AND `outstanding + total ≤ creditLimit`.
3. Payment reconciliation is **one transaction**: stock deduction + completed sales order + credit
   settlement + audit entry — all four succeed together or not at all.
4. Every WMS write into ERP is **audit-logged** (actor `Branch #xxx (WMS)`).
5. **RBAC by policies**, never only by hiding UI elements.

## 8. Architecture

- One application, **two admin panels**: `erp` (Meridian ERP) and `wms` (FranchiseFlow WMS),
  sharing one database and one auth system.
- **Service layer** owning all invariants (Inventory, Credit, Reconciliation, AuditLogger) —
  UI never mutates critical state directly.
- Real-time: UI re-renders when the other panel writes (replaces the prototypes' cross-tab sync).
- File storage for payment proofs, validated server-side.

## 9. Delivery Phases

| # | Phase | Outcome | Status |
|---|---|---|---|
| 0 | Baseline & scaffolding | Laravel 13.46 + Filament 5.12 + Livewire 4.4 + Tailwind 4; `erp` + `wms` panels boot | ✅ done |
| 1 | Domain & data | Migrations, models, enums, seeders (prototype demo dataset), policies, audit log | ✅ done |
| 2 | ERP panel | Inventory, Sales, Purchasing, Users/RBAC, Audit log resources | ✅ done (baseline parity) |
| 3 | WMS panel | Branch ordering (guards), proof reference, reconciliation transaction | ✅ done (baseline parity) |
| 4 | Realtime & AI | Cross-panel sync, notifications, whitelisted assistant tools | ⏳ queued |
| 5 | Hardening | Automated tests for every invariant, UAT, deploy | 🔄 invariant tests ✅ 16/16; UAT + deploy queued |

## 10. Design System

Cal.com-inspired monochrome design carried from the existing prototypes: white/dark surfaces,
near-black text, muted grays, hairline borders, 8px radius, pill status badges
(emerald = verified/active, amber = pending, red = rejected/cancelled), Inter + Roboto Mono.

## 11. Risks

| Risk | Mitigation |
|---|---|
| Stock/credit race conditions | DB transactions + row locking on product & branch rows |
| Proof-upload abuse | Server-side mime/size validation, auth-scoped storage |
| Role escalation | Policies + per-persona tests |
| Scope creep | Baseline frozen to prototype parity; extras tagged for later |

## 12. Comment & PR Conventions (for push/pull reviews before commit)

Searchable comment tags in code:

- `[CRITICAL]` — business invariant; must survive every refactor unchanged (§7).
- `[MIGRATION-TARGET]` — where prototype logic lands in this build (used in the prototypes).
- `[TODO(v2)]` — planned enhancement, outside baseline scope.

Rules: Conventional Commits; `PROJECT_LOG.md` updated in the same commit as the change it
describes; every PR keeps invariants §7 intact and guards server-side; reviewer reads the
newest `PROJECT_LOG.md` §2 row first.

## 13. Docs Map

| File | Purpose |
|---|---|
| `README.md` | Project overview, quick start, demo accounts |
| `PROJECT_LOG.md` | Living plan + update history (this repo's review log) |
| `docs/PROJECT_PLAN.md` | This file — full project plan |
| `S:\shido\wms-prompt-master-plan.md` | Master rebuild plan v2.0 (design audit, schema mapping, risks) |

## 14. Revision History

- **v1.0 (2026-12-13):** conceptual outline from the ERP core-concepts briefing (modules,
  master/transactional data, phases) — no stack commitments.
- **v2.0 (2026-12-13):** reconstructed per project spec — locked to Laravel 13.x + Filament 5.x
  + Livewire 4.x + Tailwind 4.x; adopted the existing GitHub repo (prototypes) as design source;
  added stack table, token + view mapping, comment/PR conventions, docs map. README and
  `PROJECT_LOG.md` updated alongside this revision.
