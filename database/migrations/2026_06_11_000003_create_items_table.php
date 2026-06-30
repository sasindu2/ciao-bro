<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('priority')->default(0)->index();
            $table->boolean('is_available')->default(true)->index();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['category_id', 'is_available', 'priority']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
