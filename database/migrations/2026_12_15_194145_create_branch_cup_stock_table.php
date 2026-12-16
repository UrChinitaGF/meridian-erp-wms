<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Run the migrations. */
    public function up(): void
    {
        Schema::create('branch_cup_stock', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->nullOnDelete();
            $table->foreignId('cup_id')->constrained()->nullOnDelete();
            $table->integer('stock_quantity')->default(0);
            $table->unique(['branch_id', 'cup_id']);
            $table->timestamps();
        });
    }

    /** Reverse the migrations. */
    public function down(): void
    {
        Schema::dropIfExists('branch_cup_stock');
    }
};