<?php

namespace Tests\Feature;

use App\Models\BranchRawMaterialStock;
use App\Models\Cup;
use App\Models\FranchiseOrder;
use App\Models\RawMaterial;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

// The franchise ordering flow (cups, raw materials, per-branch stock,
// FranchiseOrderPage, FranchiseOrder resource) must render and place
// orders exactly like the baseline BranchOrder flow does.
class FranchiseFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_can_render_franchise_pages(): void
    {
        $this->actingAs(User::where('email', 'alex.mercer@meridian.com')->first());

        $this->get('/wms/franchise-order-page')->assertOk()->assertSee('Cup Variant');
        $this->get('/wms/franchise-orders')->assertOk()->assertSee('FR-9001');
        $this->get('/wms/franchise-orders/create')->assertOk()->assertSee('Cup Variant');
        $this->get('/wms/franchise-orders/1/edit')->assertOk();
    }

    public function test_franchise_user_sees_only_own_branch_orders(): void
    {
        $franchise = User::where('email', 'bgc.franchise@meridian.com')->first();

        $this->actingAs($franchise);
        $this->get('/wms/franchise-orders')->assertOk()->assertSee('FR-9001')->assertSee('FR-9002');
        $this->get('/wms/franchise-order-page')->assertOk()->assertSee('Cup Variant');
    }

    public function test_franchise_order_rejected_when_raw_material_short(): void
    {
        $franchise = User::where('email', 'bgc.franchise@meridian.com')->first();
        $cup = Cup::where('size', 'TALL')->where('color', 'GOLD')->first();
        $mango = RawMaterial::where('name', 'Mango Puree')->first();

        BranchRawMaterialStock::where('branch_id', $franchise->branch_id)
            ->where('raw_material_id', $mango->id)
            ->update(['stock_quantity' => 0]);

        $this->actingAs($franchise);
        Livewire::test(\App\Filament\Wms\Pages\FranchiseOrderPage::class)
            ->fillForm([
                'cup_id' => $cup->id,
                'cup_count' => 10,
                'current_cup_stock' => 500,
                'raw_material_id' => $mango->id,
                'current_raw_material_stock' => 0,
                'proof' => null,
            ])
            ->call('create')
            ->assertFormFieldExists('cup_id');

        $this->assertSame(2, FranchiseOrder::count());
    }

    public function test_franchise_order_places_successfully(): void
    {
        $franchise = User::where('email', 'bgc.franchise@meridian.com')->first();
        $cup = Cup::where('size', 'TALL')->where('color', 'GOLD')->first();
        $mango = RawMaterial::where('name', 'Mango Puree')->first();

        $this->actingAs($franchise);
        Livewire::test(\App\Filament\Wms\Pages\FranchiseOrderPage::class)
            ->fillForm([
                'cup_id' => $cup->id,
                'cup_count' => 10,
                'current_cup_stock' => 500,
                'raw_material_id' => $mango->id,
                'current_raw_material_stock' => 10000,
                'proof' => 'GCash TRX-99999',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertSame(3, FranchiseOrder::count());
        $latest = FranchiseOrder::latest('id')->first();
        $this->assertSame('FR-9003', $latest->order_number);
        $this->assertSame('Pending', $latest->status);
        $this->assertSame($franchise->branch_id, $latest->branch_id);
    }
}
