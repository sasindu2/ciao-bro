<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('drink_stock_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->nullOnDelete();
            $table->foreignId('order_item_id')->nullable()->nullOnDelete();
            $table->string('movement_type', 20);
            $table->integer('quantity');
            $table->string('note')->nullable();
            $table->timestamps();

            $table->index(['drink_stock_id', 'movement_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
