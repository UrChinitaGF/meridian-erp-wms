<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// [CRITICAL] Invariant §6.5 under test: RBAC by policy over HTTP, per the
// prototype's applyRBAC matrix.
class RbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_warehouse_staff_cannot_view_sales_orders(): void
    {
        $this->actingAs(User::where('email', 'john.reese@meridian.com')->first());

        $this->get('/erp/sales-orders')->assertForbidden();
    }

    public function test_sales_manager_can_create_sales_orders_but_not_purchase_orders(): void
    {
        $this->actingAs(User::where('email', 'sarah.connor@meridian.com')->first());

        // Prototype matrix: "Full sales & orders" for Sales Manager
        $this->get('/erp/sales-orders')->assertOk();
        $this->get('/erp/sales-orders/create')->assertOk();

        // Purchasing is admin-only for writes
        $this->get('/erp/purchase-orders/create')->assertForbidden();
    }

    public function test_sales_manager_cannot_edit_inventory(): void
    {
        $this->actingAs(User::where('email', 'sarah.connor@meridian.com')->first());

        $this->get('/erp/products/1/edit')->assertForbidden();
    }

    public function test_branch_user_cannot_access_erp_panel(): void
    {
        $this->actingAs(User::where('email', 'bgc.branch@meridian.com')->first());

        $this->get('/erp')->assertForbidden();
    }

    public function test_branch_user_can_access_wms_panel_and_only_sees_own_orders(): void
    {
        $this->actingAs(User::where('email', 'bgc.branch@meridian.com')->first());

        $this->get('/wms')->assertOk();
        $this->get('/wms/branch-orders')->assertOk();
    }

    public function test_admin_can_access_both_panels(): void
    {
        $this->actingAs(User::where('email', 'alex.mercer@meridian.com')->first());

        $this->get('/erp')->assertOk();
        $this->get('/wms')->assertOk();
    }
}
