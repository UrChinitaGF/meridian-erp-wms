<?php

namespace Tests\Feature;

use App\Enums\BranchOrderStatus;
use App\Enums\SalesOrderStatus;
use App\Exceptions\InsufficientStockException;
use App\Models\ActivityLog;
use App\Models\BranchOrder;
use App\Models\SalesOrder;
use App\Models\User;
use App\Notifications\WmsEventNotification;
use App\Services\ReconciliationService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

// [CRITICAL] Invariant §6.3 under test: reconciliation is ONE transaction —
// stock deduction + completed sales order + credit settlement + audit log.
class ReconciliationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_verify_payment_performs_all_four_writes(): void
    {
        $order = BranchOrder::where('order_number', 'FF-9002')->first(); // 5 monitors @ 429.50
        $branch = $order->branch;
        $product = $order->product;
        $soCountBefore = SalesOrder::count();

        $salesOrder = app(ReconciliationService::class)->verifyPayment($order);

        // 1/4 — stock deducted (25 -> 20)
        $this->assertSame(20, $product->fresh()->stock);

        // 2/4 — completed sales order, source WMS, customer label from the prototype
        $this->assertSame(SalesOrderStatus::Completed, $salesOrder->status);
        $this->assertSame('WMS', $salesOrder->source);
        $this->assertSame('Branch #402 (BGC)', $salesOrder->customer);
        $this->assertSame('SO-8004', $salesOrder->order_number);
        $this->assertSame($soCountBefore + 1, SalesOrder::count());

        // 3/4 — credit settled (10,500 -> 8,352.50)
        $this->assertEquals(10500 - 2147.5, (float) $branch->fresh()->outstanding_balance);

        // 4/4 — audit entry + verified status + branch notification
        $this->assertTrue(
            ActivityLog::query()->where('actor', 'Branch #402 (WMS)')->where('event', 'like', '%FF-9002%')->exists()
        );
        $this->assertSame(BranchOrderStatus::Verified, $order->fresh()->status);

        $branchUser = User::where('email', 'bgc.branch@meridian.com')->first();
        $this->assertTrue(
            $branchUser->notifications()
                ->where('type', WmsEventNotification::class)
                ->where('data->category', 'Payment')
                ->exists()
        );
    }

    public function test_verify_payment_is_atomic_when_stock_changed_since_ordering(): void
    {
        $order = BranchOrder::where('order_number', 'FF-9002')->first();
        $order->product->update(['stock' => 3]); // stock moved since placement

        $stockBefore = $order->product->fresh()->stock;
        $outstandingBefore = (float) $order->branch->outstanding_balance;
        $soCountBefore = SalesOrder::count();

        try {
            app(ReconciliationService::class)->verifyPayment($order);
            $this->fail('Expected InsufficientStockException');
        } catch (InsufficientStockException) {
            // expected
        }

        // [CRITICAL] ALL four writes rolled back — nothing partially applied
        $this->assertSame($stockBefore, $order->product->fresh()->stock);
        $this->assertEquals($outstandingBefore, (float) $order->branch->fresh()->outstanding_balance);
        $this->assertSame($soCountBefore, SalesOrder::count());
        $this->assertSame(BranchOrderStatus::PendingProof, $order->fresh()->status);
    }

    public function test_double_verification_is_rejected(): void
    {
        $order = BranchOrder::where('order_number', 'FF-9002')->first();

        app(ReconciliationService::class)->verifyPayment($order);

        $this->expectException(RuntimeException::class);
        app(ReconciliationService::class)->verifyPayment($order);
    }
}
