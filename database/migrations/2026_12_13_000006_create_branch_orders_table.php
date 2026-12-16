<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branch_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique(); // prototype id: "FF-9001"
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('qty');
            $table->string('items'); // denormalized label, e.g. "Ergonomic Mesh Chair (x15)"
            $table->decimal('unit_price', 12, 2);
            $table->decimal('total', 12, 2);
            $table->string('proof')->nullable();          // baseline: text reference, e.g. "GCash TRX-40192"
            $table->string('proof_path')->nullable();     // [TODO(v2)] real file upload on private disk
            $table->string('status')->default('Pending Proof');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('branch_orders');
    }
};
