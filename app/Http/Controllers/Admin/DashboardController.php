<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::query()
            ->with(['customerSession', 'items'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', [
            'pendingCount' => Order::query()->where('status', 'pending')->count(),
            'preparingCount' => Order::query()->where('status', 'preparing')->count(),
            'completedCount' => Order::query()->where('status', 'completed')->count(),
            'cancelledCount' => Order::query()->where('status', 'cancelled')->count(),
            'orders' => $orders,
            'latestOrderId' => optional($orders->first())->id ?? 0,
        ]);
    }

    public function feed(Request $request): JsonResponse
    {
        $afterId = (int) $request->integer('after_id', 0);

        $orders = Order::query()
            ->with('customerSession')
            ->where('id', '>', $afterId)
            ->latest()
            ->limit(20)
            ->get()
            ->map(fn (Order $order) => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'status' => $order->status,
                'grand_total' => $order->grand_total,
                'customer' => $order->customerSession?->display_name ?? 'Guest',
                'phone_number' => $order->customerSession?->phone_number,
                'created_at' => $order->created_at?->toIso8601String(),
            ]);

        return response()->json([
            'orders' => $orders,
            'latest_id' => $orders->first()['id'] ?? $afterId,
        ]);
    }
}
