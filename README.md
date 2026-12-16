# Meridian ERP + FranchiseFlow WMS

One Laravel application, two admin panels, one shared database.

- **`/erp` — Meridian ERP** (admin UI): inventory, sales orders, purchasing, vendors,
  branches & credit, users (RBAC), audit log.
- **`/wms` — FranchiseFlow WMS** (branch portal): branch ordering with live ERP stock and
  credit guards, payment-proof flow, reconciliation that writes back into the ERP as one
  atomic transaction.

Rebuilt from the single-file prototypes in
[`UrChinitaGF/meridian-erp-wms`](https://github.com/UrChinitaGF/meridian-erp-wms)
(used as the executable specification — same data model, workflows, guards, and
Cal.com-inspired monochrome design).

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | **Laravel 13.x** |
| Admin UI | **FilamentPHP 5.x** (two panels: `erp`, `wms`) |
| Interactivity | **Livewire 4.x** |
| Styling | **TailwindCSS 4.x** (`@theme` port of the prototype tokens) |
| Database | SQLite (baseline) — MySQL-ready |
| Tests | PHPUnit 12 (feature tests for every business invariant) |

## Quick Start

```bash
composer install
cp .env.example .env          # then: php artisan key:generate
php artisan migrate --seed    # creates the demo dataset (SQLite, zero config)
php artisan serve             # http://127.0.0.1:8000/erp  ·  /wms
```

## Demo Accounts (password: `password`)

| Panel | Email | Role | Sees |
|---|---|---|---|
| `/erp` | `alex.mercer@meridian.com` | Admin | Full access (CRUD, users, config) |
| `/erp` | `sarah.connor@meridian.com` | Sales Manager | Sales & orders; view-only inventory/purchasing |
| `/erp` | `john.reese@meridian.com` | Warehouse Staff | Inventory update, stock in/out only |
| `/wms` | `bgc.branch@meridian.com` | Branch User (BR-402) | Place orders, upload proofs, own balances |
| `/wms` | `alex.mercer@meridian.com` | Admin | Reconciliation queue, all branches |

## The Full Loop (ERP ↔ WMS compatibility)

1. In `/wms`, the branch places an order — validated live against ERP stock **and** the
   branch's remaining credit (`outstanding + total ≤ credit_limit`), then increments the
   branch's outstanding balance and audit-logs as `Branch #402 (WMS)`.
2. Finance (or an admin) runs **Verify Payment** on the order in the reconciliation queue —
   one transaction: deduct warehouse stock → create a completed sales order
   (customer `Branch #402 (BGC)`) → settle branch credit → audit log → notification.
3. The ERP dashboard reflects all of it immediately — the ERP database is the single
   source of truth; the WMS never caches it.

## Docs

| File | Purpose |
|---|---|
| [`PROJECT_LOG.md`](PROJECT_LOG.md) | Living plan + update history (review log) |
| [`docs/PROJECT_PLAN.md`](docs/PROJECT_PLAN.md) | Full project plan (stack, architecture, invariants, phases) |
| Master plan | `S:\shido\wms-prompt-master-plan.md` — design audit of the prototype repo |

## Review Conventions

Code comments use searchable tags for PR review:
`[CRITICAL]` business invariant · `[MIGRATION-TARGET]` prototype logic landing spot ·
`[TODO(v2)]` planned enhancement. Conventional Commits; `PROJECT_LOG.md` updated in the
same commit as the change it describes.

## Testing

```bash
php artisan test
```

Covers the guarded order path, reconciliation atomicity, and per-role access (RBAC).
`AdminPanelSweepTest` additionally renders every registered page of both panels as the
admin persona and asserts both dashboards ship their widget content in the initial
HTML (see the 2026-12-15 entry in [`PROJECT_LOG.md`](PROJECT_LOG.md) for why).

