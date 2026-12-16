<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Run the migrations. */
    public function up(): void
    {
        Schema::create('branch_raw_material_stock', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->nullOnDelete();
            $table->foreignId('raw_material_id')->constrained()->nullOnDelete();
            $table->integer('stock_quantity')->default(0);
            $table->unique(['branch_id', 'raw_material_id']);
            $table->timestamps();
        });
    }

    /** Reverse the migrations. */
    public function down(): void
    {
        Schema::dropIfExists('branch_raw_material_stock');
    }
};