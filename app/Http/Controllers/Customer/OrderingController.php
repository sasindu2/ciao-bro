<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\AddToCartRequest;
use App\Http\Requests\Customer\LoginRequest;
use App\Models\Category;
use App\Models\CustomerSession;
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

    public function createLogin(Request $request): View|RedirectResponse
    {
        $customerSession = $this->customerSessions->current($request->session());

        if ($customerSession->hasCustomerDetails()) {
            return redirect()->route('home');
        }

        return view('customer.login');
    }

    public function index(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->redirectGuest($request)) {
            return $redirect;
        }

        $customerSession = $this->customerSessions->current($request->session());
        $categories = $this->menuCategories();
        $allCategories = ($categories['food'] ?? collect())->concat($categories['drink'] ?? collect());
        $featured = ($categories['food'] ?? collect())->first()?->items->first();
        $cartItems = $this->cartItems($request);

        return view('customer.index', [
            'customerSession' => $customerSession,
            'categories' => $categories,
            'allCategories' => $allCategories,
            'featured' => $featured,
            'cartItems' => $cartItems,
            'orders' => $this->recentOrders($customerSession),
        ]);
    }

    public function menu(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->redirectGuest($request)) {
            return $redirect;
        }

        $categories = $this->menuCategories();
        $cartItems = $this->cartItems($request);

        return view('customer.menu', [
            'customerSession' => $this->customerSessions->current($request->session()),
            'categories' => $categories,
            'allCategories' => ($categories['food'] ?? collect())->concat($categories['drink'] ?? collect()),
            'cartItems' => $cartItems,
            'cartTotal' => $cartItems->sum('subtotal'),
        ]);
    }

    public function cartPage(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->redirectGuest($request)) {
            return $redirect;
        }

        $cartItems = $this->cartItems($request);

        return view('customer.cart', [
            'customerSession' => $this->customerSessions->current($request->session()),
            'cartItems' => $cartItems,
            'cartTotal' => $cartItems->sum('subtotal'),
        ]);
    }

    public function addItem(AddToCartRequest $request, Item $item): RedirectResponse
    {
        if ($redirect = $this->redirectGuest($request)) {
            return $redirect;
        }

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
        if ($redirect = $this->redirectGuest($request)) {
            return $redirect;
        }

        $cart = $this->cart($request);
        unset($cart[$item->id]);
        $this->storeCart($request, $cart);

        return back()->with('success', "{$item->name} removed from cart.");
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $customerSession = $this->customerSessions->login($request->session(), $request->validated());

        return redirect()->route('home')->with('success', "Welcome, {$customerSession->display_name}.");
    }

    public function logout(Request $request): RedirectResponse
    {
        $this->customerSessions->logout($request->session());

        return redirect()->route('customer.login.create')->with('success', 'Customer logged out.');
    }

    public function confirm(Request $request): RedirectResponse
    {
        $customerSession = $this->customerSessions->current($request->session());

        if (! $customerSession->hasCustomerDetails()) {
            return redirect()
                ->route('customer.login.create')
                ->withErrors(['customer' => 'Enter your name and Italian phone number before confirming the order.'])
                ->withInput();
        }

        $order = $this->orderService->place($customerSession, $this->cart($request));

        $request->session()->forget('cart_items');

        return redirect()
            ->route('customer.orders.show', $order)
            ->with('success', "Order {$order->order_number} confirmed.");
    }

    public function show(Request $request, Order $order): View|RedirectResponse
    {
        if ($redirect = $this->redirectGuest($request)) {
            return $redirect;
        }

        $customerSession = $this->customerSessions->current($request->session());

        abort_unless($order->customer_session_id === $customerSession->id, 404);

        $order->load(['customerSession', 'items']);

        return view('customer.confirmation', [
            'order' => $order,
        ]);
    }

    private function redirectGuest(Request $request): ?RedirectResponse
    {
        $customerSession = $this->customerSessions->current($request->session());

        if ($customerSession->hasCustomerDetails()) {
            return null;
        }

        return redirect()->route('customer.login.create');
    }

    private function menuCategories()
    {
        return Category::query()
            ->visible()
            ->ordered()
            ->with(['items' => fn ($query) => $query->available()->ordered()->with('drinkStock')])
            ->get()
            ->groupBy('type');
    }

    private function recentOrders(CustomerSession $customerSession)
    {
        return $customerSession->orders()
            ->with('items')
            ->latest()
            ->limit(6)
            ->get();
    }

    private function cartItems(Request $request)
    {
        $cart = $this->cart($request);

        return Item::query()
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
