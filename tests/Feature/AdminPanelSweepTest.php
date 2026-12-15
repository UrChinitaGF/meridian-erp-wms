<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

// Every GET page in both panels must render 200 for the Admin persona, and
// both dashboards must ship their widget content in the initial HTML.
class AdminPanelSweepTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public static function panelPages(): array
    {
        // Deliberately absent (no route registered by design): audit log is
        // read-only (rows come from AuditLogger), and WMS orders are created
        // through the PlaceOrder page, not a generic create form.
        return [
            ['/erp'], ['/erp/products'], ['/erp/products/create'], ['/erp/products/1/edit'],
            ['/erp/branches'], ['/erp/branches/create'], ['/erp/branches/1/edit'],
            ['/erp/vendors'], ['/erp/vendors/create'], ['/erp/vendors/1/edit'],
            ['/erp/users'], ['/erp/users/create'], ['/erp/users/1/edit'],
            ['/erp/sales-orders'], ['/erp/sales-orders/create'], ['/erp/sales-orders/1/edit'],
            ['/erp/purchase-orders'], ['/erp/purchase-orders/create'], ['/erp/purchase-orders/1/edit'],
            ['/erp/activity-logs'],
            ['/wms'], ['/wms/branch-orders'], ['/wms/branch-orders/1/edit'], ['/wms/place-order'],
        ];
    }

    #[DataProvider('panelPages')]
    public function test_admin_sees_every_panel_page(string $uri): void
    {
        $this->actingAs(User::where('email', 'alex.mercer@meridian.com')->first());

        $this->get($uri)->assertOk();
    }

    // Regression: Livewire 4.4.12's shipped JS bundle has no `__lazyLoad`
    // handler, so a lazy-mounted widget island never leaves its placeholder.
    // The dashboard widgets render eagerly, which means their content must be
    // present in the initial HTML. If this test fails with the rows missing,
    // someone re-enabled lazy mounting and the dashboard will hang in a real
    // browser even though the HTTP status is 200.
    public function test_erp_dashboard_renders_widgets_inline(): void
    {
        $this->actingAs(User::where('email', 'alex.mercer@meridian.com')->first());

        $this->get('/erp')
            ->assertOk()
            ->assertSee('SKUs in Catalog')
            ->assertSee('Latest Activity')
            ->assertSee('Created new SKU-1005');
    }

    public function test_wms_dashboard_renders_stats_inline(): void
    {
        $this->actingAs(User::where('email', 'alex.mercer@meridian.com')->first());

        $this->get('/wms')
            ->assertOk()
            ->assertSee('Pending Proof')
            ->assertSee('Verified Orders');
    }
}
