<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique(); // prototype id: "SO-8001"
            $table->string('customer');
            $table->date('order_date')->nullable();
            $table->decimal('total', 12, 2);
            $table->string('status')->default('Pending');
            // [CRITICAL] source marks where the order was born: "ERP" (manual) or
            // "WMS" (auto-created by ReconciliationService when a payment verifies).
            $table->string('source')->default('ERP');
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_orders');
    }
};
