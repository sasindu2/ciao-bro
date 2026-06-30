<?php

namespace App\Services;

use App\Events\NewOrderCreated;
use App\Models\CustomerSession;
use App\Models\Item;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(private readonly StockService $stockService)
    {
    }

    public function place(CustomerSession $customerSession, array $cartItems): Order
    {
        if ($cartItems === []) {
            throw ValidationException::withMessages([
                'cart' => 'Add at least one item before confirming an order.',
            ]);
        }

        $order = DB::transaction(function () use ($customerSession, $cartItems): Order {
            $ids = array_map('intval', array_keys($cartItems));
            $items = Item::query()
                ->with(['category', 'drinkStock'])
                ->whereIn('id', $ids)
                ->get()
                ->keyBy('id');

            $order = Order::create([
                'customer_session_id' => $customerSession->id,
                'order_number' => strtoupper(Str::random(10)),
                'status' => 'pending',
                'food_total' => 0,
                'drinks_total' => 0,
                'grand_total' => 0,
                'confirmed_at' => now(),
            ]);

            $foodTotal = 0.0;
            $drinksTotal = 0.0;

            foreach ($cartItems as $itemId => $payload) {
                $item = $items->get((int) $itemId);

                if (! $item || ! $item->is_available || ! $item->category?->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'One or more selected items are no longer available.',
                    ]);
                }

                $quantity = max(1, (int) Arr::get($payload, 'quantity', 1));
                $unitPrice = (float) $item->price;
                $subtotal = round($unitPrice * $quantity, 2);
                $itemType = $item->category->type;

                $orderItem = OrderItem::create([
                    'order_id' => $order->id,
                    'item_id' => $item->id,
                    'item_name' => $item->name,
                    'item_type' => $itemType,
                    'unit_price' => $unitPrice,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ]);

                if ($itemType === 'drink') {
                    $this->stockService->consumeForOrder($item, $quantity, $order, $orderItem);
                    $drinksTotal += $subtotal;
                } else {
                    $foodTotal += $subtotal;
                }
            }

            $order->update([
                'food_total' => $foodTotal,
                'drinks_total' => $drinksTotal,
                'grand_total' => round($foodTotal + $drinksTotal, 2),
            ]);

            $customerSession->update([
                'last_ordered_at' => now(),
            ]);

            $order->load(['customerSession', 'items']);

            return $order;
        });

        event(new NewOrderCreated($order->fresh(['customerSession', 'items'])));

        return $order;
    }
}
