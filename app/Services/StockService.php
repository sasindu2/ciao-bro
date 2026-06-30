<?php

namespace App\Services;

use App\Models\DrinkStock;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\StockMovement;
use App\Models\Item;
use Illuminate\Validation\ValidationException;

class StockService
{
    public function consumeForOrder(Item $item, int $quantity, Order $order, OrderItem $orderItem): void
    {
        $stock = $item->drinkStock()->lockForUpdate()->first();

        if (! $stock) {
            throw ValidationException::withMessages([
                'cart' => "{$item->name} does not have drink stock configured.",
            ]);
        }

        if ($stock->available_quantity < $quantity) {
            throw ValidationException::withMessages([
                'cart' => "{$item->name} is out of stock.",
            ]);
        }

        $stock->increment('sold_quantity', $quantity);

        StockMovement::create([
            'drink_stock_id' => $stock->id,
            'order_id' => $order->id,
            'order_item_id' => $orderItem->id,
            'movement_type' => 'sale',
            'quantity' => $quantity,
            'note' => 'Order confirmed',
        ]);
    }

    public function adjustOpeningStock(DrinkStock $stock, int $openingStock, int $addedStock, ?string $note = null): DrinkStock
    {
        $stock->update([
            'opening_stock' => $openingStock,
            'added_stock' => $addedStock,
        ]);

        StockMovement::create([
            'drink_stock_id' => $stock->id,
            'movement_type' => 'adjustment',
            'quantity' => $openingStock + $addedStock,
            'note' => $note ?: 'Stock adjusted by admin',
        ]);

        return $stock->refresh();
    }

    public function addStock(DrinkStock $stock, int $quantity, ?string $note = null): DrinkStock
    {
        $stock->increment('added_stock', $quantity);

        StockMovement::create([
            'drink_stock_id' => $stock->id,
            'movement_type' => 'addition',
            'quantity' => $quantity,
            'note' => $note ?: 'Stock added by admin',
        ]);

        return $stock->refresh();
    }
}
