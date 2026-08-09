<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\DrinkStock;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDrinkStockTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_add_drink_quantity_without_overwriting_existing_stock(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $drinkCategory = Category::create(['name' => 'Cold drinks', 'type' => 'drink']);
        $item = Item::create([
            'category_id' => $drinkCategory->id,
            'name' => 'Still Water',
            'price' => 2.50,
        ]);
        $stock = DrinkStock::create([
            'item_id' => $item->id,
            'opening_stock' => 10,
            'added_stock' => 3,
            'sold_quantity' => 4,
            'low_stock_threshold' => 5,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.stock.store', $item), [
                'quantity' => 12,
                'low_stock_threshold' => 8,
                'note' => 'Supplier delivery',
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Stock quantity added.');

        $this->assertDatabaseHas('drink_stocks', [
            'id' => $stock->id,
            'opening_stock' => 10,
            'added_stock' => 15,
            'sold_quantity' => 4,
            'low_stock_threshold' => 8,
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'drink_stock_id' => $stock->id,
            'movement_type' => 'addition',
            'quantity' => 12,
            'note' => 'Supplier delivery',
        ]);
    }

    public function test_stock_quantity_must_be_at_least_one(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $drinkCategory = Category::create(['name' => 'Cold drinks', 'type' => 'drink']);
        $item = Item::create([
            'category_id' => $drinkCategory->id,
            'name' => 'Still Water',
            'price' => 2.50,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.stock.index'))
            ->post(route('admin.stock.store', $item), [
                'quantity' => 0,
                'low_stock_threshold' => 5,
            ])
            ->assertRedirect(route('admin.stock.index'))
            ->assertSessionHasErrors('quantity');
    }
}
