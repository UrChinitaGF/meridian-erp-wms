<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Run the migrations. */
    public function up(): void
    {
        Schema::create('franchise_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number');
            $table->foreignId('branch_id')->constrained()->nullOnDelete();
            $table->foreignId('cup_id')->constrained()->nullOnDelete();
            $table->foreignId('raw_material_id')->constrained()->nullOnDelete();
            $table->integer('qty');
            $table->enum('status', ['Pending', 'Approved', 'Delivered', 'Archived']);
            $table->enum('payment_method', ['Bank', 'Cash']);
            $table->timestamp('payment_received_at')->nullable();
            $table->foreignId('delivered_by')->nullable()->constrained('users');
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
        });
    }

    /** Reverse the migrations. */
    public function down(): void
    {
        Schema::dropIfExists('franchise_orders');
    }
};
