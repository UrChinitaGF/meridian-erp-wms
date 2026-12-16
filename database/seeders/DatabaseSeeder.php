<?php

namespace Database\Seeders;

use App\Enums\BranchOrderStatus;
use App\Enums\SalesOrderStatus;
use App\Enums\Severity;
use App\Enums\UserRole;
use App\Models\ActivityLog;
use App\Models\Branch;
use App\Models\BranchCupStock;
use App\Models\BranchOrder;
use App\Models\BranchRawMaterialStock;
use App\Models\Cup;
use App\Models\FranchiseOrder;
use App\Models\Product;
use App\Models\RawMaterial;
use App\Models\PurchaseOrder;
use App\Models\SalesOrder;
use App\Models\User;
use App\Models\Vendor;
use App\Notifications\WmsEventNotification;
use Illuminate\Database\Seeder;

// [MIGRATION-TARGET] reproduces the prototypes' shared seed dataset EXACTLY
// (master plan §2.6): 5 SKUs, 3 sales orders, 2 POs, 3 ERP users + 1 branch
// user, 3 branches, 2 WMS orders, 3 notifications. Plus the franchise
// ordering dataset: 4 cups, 8 raw materials, per-branch cup and raw
// material stock, 1 franchise user (BR-402), and 2 sample orders.
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Inventory (erp_app.html db.inventory) ---
        $chairs = Product::create(['sku' => 'SKU-1001', 'name' => 'Ergonomic Mesh Chair', 'category' => 'Office Furniture', 'price' => 249.99, 'stock' => 42, 'status' => 'Active']);
        Product::create(['sku' => 'SKU-1002', 'name' => 'Standing Desk Electric', 'category' => 'Office Furniture', 'price' => 599.00, 'stock' => 18, 'status' => 'Active']);
        $monitors = Product::create(['sku' => 'SKU-1003', 'name' => 'UltraWide 34" Monitor', 'category' => 'Electronics', 'price' => 429.50, 'stock' => 25, 'status' => 'Active']);
        Product::create(['sku' => 'SKU-1004', 'name' => 'Mechanical Keyboard Pro', 'category' => 'Electronics', 'price' => 129.99, 'stock' => 85, 'status' => 'Active']);
        Product::create(['sku' => 'SKU-1005', 'name' => 'USB-C Hub Multiport', 'category' => 'Accessories', 'price' => 49.99, 'stock' => 150, 'status' => 'Active']);

        // --- Sales (db.sales) ---
        SalesOrder::create(['order_number' => 'SO-8001', 'customer' => 'Acme Corp', 'order_date' => '2026-06-01', 'total' => 2450.00, 'status' => SalesOrderStatus::Completed, 'source' => 'ERP']);
        SalesOrder::create(['order_number' => 'SO-8002', 'customer' => 'Stark Industries', 'order_date' => '2026-06-03', 'total' => 5990.00, 'status' => SalesOrderStatus::Processing, 'source' => 'ERP']);
        SalesOrder::create(['order_number' => 'SO-8003', 'customer' => 'Wayne Enterprises', 'order_date' => '2026-06-04', 'total' => 1299.00, 'status' => SalesOrderStatus::Pending, 'source' => 'ERP']);

        // --- Purchasing (db.purchasing) ---
        $steel = Vendor::create(['name' => 'Global Steel & Parts']);
        $display = Vendor::create(['name' => 'DisplayTech Asia']);
        PurchaseOrder::create(['po_number' => 'PO-301', 'vendor_id' => $steel->id, 'items' => 'Table Frames (x50)', 'total' => 12500.00, 'status' => \App\Enums\PurchaseOrderStatus::Approved]);
        PurchaseOrder::create(['po_number' => 'PO-302', 'vendor_id' => $display->id, 'items' => '34" Panels (x30)', 'total' => 9800.00, 'status' => \App\Enums\PurchaseOrderStatus::Pending]);

        // --- Users (db.users + WMS branch account) ---
        $alex = User::create(['name' => 'Alex Mercer', 'email' => 'alex.mercer@meridian.com', 'password' => 'password', 'role' => UserRole::Admin, 'status' => 'Active']);
        User::create(['name' => 'Sarah Connor', 'email' => 'sarah.connor@meridian.com', 'password' => 'password', 'role' => UserRole::SalesManager, 'status' => 'Active']);
        User::create(['name' => 'John Reese', 'email' => 'john.reese@meridian.com', 'password' => 'password', 'role' => UserRole::WarehouseStaff, 'status' => 'Active']);

        // --- Branches (wms_app.html DEFAULT_BRANCHES) ---
        $bgc = Branch::create(['code' => 'BR-402', 'name' => 'BGC Flagship Store', 'credit_limit' => 25000, 'outstanding_balance' => 10500, 'status' => \App\Enums\BranchStatus::GoodStanding]);
        $makati = Branch::create(['code' => 'BR-405', 'name' => 'Makati Avenue Hub', 'credit_limit' => 30000, 'outstanding_balance' => 18200, 'status' => \App\Enums\BranchStatus::GoodStanding]);
        $alabang = Branch::create(['code' => 'BR-410', 'name' => 'Alabang Town Center', 'credit_limit' => 20000, 'outstanding_balance' => 4150, 'status' => \App\Enums\BranchStatus::GoodStanding]);

        $bgcUser = User::create([
            'name' => 'BGC Branch', 'email' => 'bgc.branch@meridian.com', 'password' => 'password',
            'role' => UserRole::BranchUser, 'status' => 'Active', 'branch_id' => $bgc->id,
        ]);

        // --- WMS orders (wms_app.html wmsDb.orders) ---
        // Note: the prototype seed shows FF-9001 as Verified without a matching
        // sales order; kept identical for baseline parity.
        BranchOrder::create(['order_number' => 'FF-9001', 'branch_id' => $bgc->id, 'product_id' => $chairs->id, 'qty' => 15, 'items' => 'Ergonomic Mesh Chair (x15)', 'unit_price' => 249.99, 'total' => 3749.85, 'proof' => 'GCash TRX-40192', 'status' => BranchOrderStatus::Verified, 'verified_at' => '2026-06-04 15:10:00']);
        BranchOrder::create(['order_number' => 'FF-9002', 'branch_id' => $bgc->id, 'product_id' => $monitors->id, 'qty' => 5, 'items' => 'UltraWide 34" Monitor (x5)', 'unit_price' => 429.50, 'total' => 2147.50, 'proof' => null, 'status' => BranchOrderStatus::PendingProof]);

        // --- Audit trail (db.audit) ---
        ActivityLog::create(['actor' => 'Alex Mercer', 'role' => 'Admin', 'event' => 'Created new SKU-1005', 'severity' => Severity::Low, 'created_at' => '2026-06-04 14:22:00']);
        ActivityLog::create(['actor' => 'Sarah Connor', 'role' => 'Sales Manager', 'event' => 'Generated Sales Order SO-8003', 'severity' => Severity::Low, 'created_at' => '2026-06-04 11:05:00']);
        ActivityLog::create(['actor' => 'John Reese', 'role' => 'Warehouse Staff', 'event' => 'Stock reconciliation completed', 'severity' => Severity::Low, 'created_at' => '2026-06-03 09:15:00']);

        // --- Notifications (wms_app.html wmsDb.notifications) ---
        $bgcUser->notify(new WmsEventNotification('Payment', 'Payment proof for Order FF-9001 successfully verified by finance.'));
        $bgcUser->notify(new WmsEventNotification('Stock', 'Low stock alert: Standing Desk Electric (only 18 units remaining in ERP).'));
        $bgcUser->notify(new WmsEventNotification('Order', 'New branch restocking batch dispatched to BGC Flagship.'));
        $alex->notify(new WmsEventNotification('Stock', 'Low stock alert: Standing Desk Electric (only 18 units remaining in ERP).'));

        // --- Franchise ordering (cups + raw materials) ---
        // Cup variants from the Cup model scopes: TALL/GRANDE x GOLD/RED.
        $tallGold = Cup::create(['size' => 'TALL', 'color' => 'GOLD', 'price' => 12.00, 'status' => true]);
        Cup::create(['size' => 'TALL', 'color' => 'RED', 'price' => 12.00, 'status' => true]);
        $grandeGold = Cup::create(['size' => 'GRANDE', 'color' => 'GOLD', 'price' => 15.00, 'status' => true]);
        Cup::create(['size' => 'GRANDE', 'color' => 'RED', 'price' => 15.00, 'status' => true]);

        // Raw materials from the RawMaterial model scopes. Conversion
        // ratio is the raw material units needed per cup.
        $mango = RawMaterial::create(['name' => 'Mango Puree', 'unit' => 'ml', 'conversion_ratio' => 50, 'price_per_unit' => 0.80, 'status' => true]);
        $pearl = RawMaterial::create(['name' => 'Pearl', 'unit' => 'g', 'conversion_ratio' => 30, 'price_per_unit' => 0.50, 'status' => true]);
        $nata = RawMaterial::create(['name' => 'Nata', 'unit' => 'g', 'conversion_ratio' => 25, 'price_per_unit' => 0.40, 'status' => true]);
        $graham = RawMaterial::create(['name' => 'Graham Crumbs', 'unit' => 'g', 'conversion_ratio' => 20, 'price_per_unit' => 0.30, 'status' => true]);
        $oreo = RawMaterial::create(['name' => 'Oreo Crumbs', 'unit' => 'g', 'conversion_ratio' => 20, 'price_per_unit' => 0.35, 'status' => true]);
        $chocChips = RawMaterial::create(['name' => 'Chocolate Chips', 'unit' => 'g', 'conversion_ratio' => 15, 'price_per_unit' => 0.60, 'status' => true]);
        RawMaterial::create(['name' => 'Cheesecake', 'unit' => 'g', 'conversion_ratio' => 40, 'price_per_unit' => 1.20, 'status' => true]);
        RawMaterial::create(['name' => 'Frosted Cream Cheese', 'unit' => 'g', 'conversion_ratio' => 35, 'price_per_unit' => 1.10, 'status' => true]);

        // --- Per-branch stock (branch_cup_stock / branch_raw_material_stock) ---
        // Every branch gets every stock row, with quantities scaled per
        // branch, so the order guards always find a stock record.
        $cups = Cup::all();
        $materials = RawMaterial::all();
        foreach ([$bgc, $makati, $alabang] as $idx => $branch) {
            $scale = [1.0, 0.7, 0.5][$idx];
            foreach ($cups as $cup) {
                BranchCupStock::create([
                    'branch_id' => $branch->id,
                    'cup_id' => $cup->id,
                    'stock_quantity' => (int) round(500 * $scale),
                ]);
            }
            foreach ($materials as $material) {
                BranchRawMaterialStock::create([
                    'branch_id' => $branch->id,
                    'raw_material_id' => $material->id,
                    'stock_quantity' => (int) round(10000 * $scale),
                ]);
            }
        }

        // --- Franchise user for BGC ---
        $franchiseUser = User::create([
            'name' => 'BGC Franchise', 'email' => 'bgc.franchise@meridian.com', 'password' => 'password',
            'role' => UserRole::Franchise, 'status' => 'Active', 'branch_id' => $bgc->id,
        ]);

        // --- Sample franchise orders ---
        FranchiseOrder::create([
            'order_number' => 'FR-9001', 'branch_id' => $bgc->id,
            'cup_id' => $tallGold->id, 'raw_material_id' => $mango->id,
            'qty' => 100, 'status' => 'Delivered', 'payment_method' => 'Bank',
            'payment_received_at' => '2026-06-04 10:00:00',
            'delivered_by' => $alex->id, 'archived_at' => '2026-06-04 10:00:00',
        ]);
        FranchiseOrder::create([
            'order_number' => 'FR-9002', 'branch_id' => $bgc->id,
            'cup_id' => $grandeGold->id, 'raw_material_id' => $pearl->id,
            'qty' => 50, 'status' => 'Pending', 'payment_method' => 'Cash',
        ]);

        $franchiseUser->notify(new WmsEventNotification('Order', 'Franchise order FR-9001 delivered. Thank you for your franchise partnership.'));
    }
}
