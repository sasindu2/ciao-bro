<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReportFilterRequest;
use App\Models\Order;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(ReportFilterRequest $request): View
    {
        $validated = $request->validated();
        $from = $validated['from'] ?? now()->startOfMonth()->toDateString();
        $to = $validated['to'] ?? now()->toDateString();

        $orders = Order::query()
            ->with('items')
            ->whereBetween('confirmed_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
            ->get();

        return view('admin.reports.index', [
            'from' => $from,
            'to' => $to,
            'orders' => $orders,
            'orderCount' => $orders->count(),
            'foodSales' => $orders->sum('food_total'),
            'drinkSales' => $orders->sum('drinks_total'),
            'grandTotal' => $orders->sum('grand_total'),
            'soldDrinkQuantity' => $orders->flatMap->items->where('item_type', 'drink')->sum('quantity'),
        ]);
    }
}
