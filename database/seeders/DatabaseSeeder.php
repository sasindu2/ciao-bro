<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\DrinkStock;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ciaobroo.test'],
            [
                'name' => 'Ciao Broo Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $food = Category::updateOrCreate(
            ['name' => 'Kitchen Favorites'],
            ['type' => 'food', 'priority' => 1, 'is_active' => true]
        );

        $drinks = Category::updateOrCreate(
            ['name' => 'Bar Selection'],
            ['type' => 'drink', 'priority' => 1, 'is_active' => true]
        );

        $pizza = Item::updateOrCreate(
            ['name' => 'Margherita Pizza'],
            [
                'category_id' => $food->id,
                'description' => 'Tomato, mozzarella, basil, olive oil.',
                'price' => 12.50,
                'priority' => 1,
                'is_available' => true,
            ]
        );

        Item::updateOrCreate(
            ['name' => 'Truffle Fries'],
            [
                'category_id' => $food->id,
                'description' => 'Crisp fries with herb salt and truffle mayo.',
                'price' => 8.90,
                'priority' => 2,
                'is_available' => true,
            ]
        );

        $cola = Item::updateOrCreate(
            ['name' => 'Cola'],
            [
                'category_id' => $drinks->id,
                'description' => 'Chilled glass bottle.',
                'price' => 3.20,
                'priority' => 1,
                'is_available' => true,
            ]
        );

        $water = Item::updateOrCreate(
            ['name' => 'Still Water'],
            [
                'category_id' => $drinks->id,
                'description' => 'Fresh bottled water.',
                'price' => 2.40,
                'priority' => 2,
                'is_available' => true,
            ]
        );

        DrinkStock::updateOrCreate(
            ['item_id' => $cola->id],
            [
                'opening_stock' => 40,
                'added_stock' => 20,
                'sold_quantity' => 0,
                'low_stock_threshold' => 8,
            ]
        );

        DrinkStock::updateOrCreate(
            ['item_id' => $water->id],
            [
                'opening_stock' => 50,
                'added_stock' => 10,
                'sold_quantity' => 0,
                'low_stock_threshold' => 8,
            ]
        );
    }
}
