<?php

namespace Tests\Feature;

use App\Enums\BranchOrderStatus;
use App\Exceptions\CreditLimitExceededException;
use App\Exceptions\InsufficientStockException;
use App\Models\ActivityLog;
use App\Models\Branch;
use App\Models\BranchOrder;
use App\Models\Product;
use App\Services\OrderingService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// [CRITICAL] Invariant §6.2 under test: order guards are server-side,
// atomic, and evaluated on live ERP data.
class OrderingGuardsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_order_rejected_when_qty_exceeds_live_stock(): void
    {
        $product = Product::where('sku', 'SKU-1002')->first(); // 18 in stock
        $branch = Branch::where('code', 'BR-402')->first();

        $this->expectException(InsufficientStockException::class);

        try {
            app(OrderingService::class)->placeBranchOrder($branch->id, $product->id, 19);
        } finally {
            // Nothing changed: stock untouched, no order row created
            $this->assertSame(18, $product->fresh()->stock);
            $this->assertSame(2, BranchOrder::count()); // only seeded FF-9001/9002
        }
    }

    public function test_order_rejected_when_credit_limit_exceeded(): void
    {
        // BR-402: limit 25,000; push outstanding to 24,900 -> headroom $100
        $branch = Branch::where('code', 'BR-402')->first();
        $branch->update(['outstanding_balance' => 24900]);
        $desk = Product::where('sku', 'SKU-1002')->first(); // $599.00, 18 in stock

        $this->expectException(CreditLimitExceededException::class);

        try {
            // 1 x $599 exceeds the $100 headroom; stock (18) is sufficient,
            // so this exercises the CREDIT guard, not the stock guard
            app(OrderingService::class)->placeBranchOrder($branch->id, $desk->id, 1);
        } finally {
            $this->assertEquals(24900.0, (float) $branch->fresh()->outstanding_balance);
            $this->assertSame(2, BranchOrder::count());
        }
    }

    public function test_successful_order_increments_outstanding_and_audits(): void
    {
        $branch = Branch::where('code', 'BR-402')->first();
        $hub = Product::where('sku', 'SKU-1005')->first(); // $49.99

        $order = app(OrderingService::class)->placeBranchOrder($branch->id, $hub->id, 10);

        $this->assertSame(BranchOrderStatus::PendingProof, $order->status);
        $this->assertEquals(499.9, (float) $order->total);
        $this->assertEquals(10500 + 499.9, (float) $branch->fresh()->outstanding_balance);

        // [CRITICAL] WMS write into ERP is audit-logged with the branch actor (§6.4)
        $this->assertTrue(
            ActivityLog::query()
                ->where('actor', 'Branch #402 (WMS)')
                ->where('event', 'like', '%' . $order->order_number . '%')
                ->exists()
        );

        // Sequence continues after the prototype seed (FF-9001, FF-9002)
        $this->assertSame('FF-9003', $order->order_number);
    }
}
