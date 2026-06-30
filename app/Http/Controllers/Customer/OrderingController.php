<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\AddToCartRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\Order;
use App\Services\CustomerSessionManager;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderingController extends Controller
{
    public function __construct(
        private readonly CustomerSessionManager $customerSessions,
        private readonly OrderService $orderService
    ) {
    }

    public function index(Request $request): View
    {
        $customerSession = $this->customerSessions->current($request->session());
        $cart = $this->cart($request);

        $categories = Category::query()
            ->visible()
            ->ordered()
            ->with(['items' => fn ($query) => $query->available()->ordered()->with('drinkStock')])
            ->get()
            ->groupBy('type');

        $orders = $customerSession->orders()
            ->with('items')
            ->latest()
            ->limit(6)
            ->get();

        $cartItems = Item::query()
            ->whereIn('id', array_keys($cart))
            ->with('category')
            ->get()
            ->map(function (Item $item) use ($cart) {
                $quantity = (int) data_get($cart, $item->id . '.quantity', 1);

                return [
                    'item' => $item,
                    'quantity' => $quantity,
                    'subtotal' => round(((float) $item->price) * $quantity, 2),
                ];
            });

        return view('customer.index', [
            'customerSession' => $customerSession,
            'categories' => $categories,
            'cartItems' => $cartItems,
            'cartTotal' => $cartItems->sum('subtotal'),
            'orders' => $orders,
        ]);
    }

    public function addItem(AddToCartRequest $request, Item $item): RedirectResponse
    {
        $cart = $this->cart($request);
        $quantity = max(1, (int) $request->integer('quantity', 1));

        $cart[$item->id] = [
            'quantity' => ($cart[$item->id]['quantity'] ?? 0) + $quantity,
        ];

        $this->storeCart($request, $cart);

        return back()->with('success', "{$item->name} added to cart.");
    }

    public function removeItem(Request $request, Item $item): RedirectResponse
    {
        $cart = $this->cart($request);
        unset($cart[$item->id]);
        $this->storeCart($request, $cart);

        return back()->with('success', "{$item->name} removed from cart.");
    }

    public function confirm(Request $request): RedirectResponse
    {
        $customerSession = $this->customerSessions->current($request->session());
        $order = $this->orderService->place($customerSession, $this->cart($request));

        $request->session()->forget('cart_items');

        return redirect()
            ->route('customer.orders.show', $order)
            ->with('success', "Order {$order->order_number} confirmed.");
    }

    public function show(Request $request, Order $order): View
    {
        $customerSession = $this->customerSessions->current($request->session());

        abort_unless($order->customer_session_id === $customerSession->id, 404);

        $order->load(['customerSession', 'items']);

        return view('customer.confirmation', [
            'order' => $order,
        ]);
    }

    private function cart(Request $request): array
    {
        return $request->session()->get('cart_items', []);
    }

    private function storeCart(Request $request, array $cart): void
    {
        $request->session()->put('cart_items', $cart);
    }
}
