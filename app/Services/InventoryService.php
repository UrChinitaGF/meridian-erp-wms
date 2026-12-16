<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Product;

class InventoryService
{
    // [CRITICAL] Stock guard against LIVE ERP data (invariants §6.1 + §6.2).
    // Re-reads the row under a lock — never trusts a possibly stale model
    // instance that the WMS might be holding.
    public function assertStock(int $productId, int $qty): Product
    {
        $product = Product::query()->whereKey($productId)->lockForUpdate()->firstOrFail();

        if (! $product->hasStock($qty)) {
            throw new InsufficientStockException(
                "Insufficient stock for {$product->sku} ({$product->name}): requested {$qty}, available {$product->stock}."
            );
        }

        return $product;
    }

    // [CRITICAL] Deducts stock on a freshly locked row. Must run inside the
    // caller's DB::transaction so a failure rolls the whole flow back (§6.3).
    public function deductStock(int $productId, int $qty): Product
    {
        $product = $this->assertStock($productId, $qty);
        $product->decrement('stock', $qty);

        return $product->refresh();
    }

    // Receiving (PO -> stock) and stock-in flows.
    public function addStock(int $productId, int $qty): Product
    {
        $product = Product::query()->whereKey($productId)->lockForUpdate()->firstOrFail();
        $product->increment('stock', $qty);

        return $product->refresh();
    }
}
