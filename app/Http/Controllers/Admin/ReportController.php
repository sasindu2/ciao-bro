<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReportFilterRequest;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    public function index(ReportFilterRequest $request): View
    {
        [$from, $to] = $this->dateRange($request);
        $orders = $this->ordersForRange($from, $to);

        return view('admin.reports.index', $this->reportData($orders, $from, $to));
    }

    public function download(ReportFilterRequest $request): Response
    {
        [$from, $to] = $this->dateRange($request);
        $orders = $this->ordersForRange($from, $to);
        $filename = "sales-report-{$from}-to-{$to}.pdf";

        return Pdf::loadView('admin.reports.pdf', $this->reportData($orders, $from, $to))
            ->setPaper('a4', 'landscape')
            ->download($filename);
    }

    private function dateRange(ReportFilterRequest $request): array
    {
        $validated = $request->validated();

        return [
            $validated['from'] ?? now()->startOfMonth()->toDateString(),
            $validated['to'] ?? now()->toDateString(),
        ];
    }

    private function ordersForRange(string $from, string $to): Collection
    {
        return Order::query()
            ->with('items')
            ->whereBetween('confirmed_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
            ->orderBy('confirmed_at')
            ->get();
    }

    private function reportData(Collection $orders, string $from, string $to): array
    {
        return [
            'from' => $from,
            'to' => $to,
            'orders' => $orders,
            'orderCount' => $orders->count(),
            'foodSales' => $orders->sum('food_total'),
            'drinkSales' => $orders->sum('drinks_total'),
            'grandTotal' => $orders->sum('grand_total'),
            'soldDrinkQuantity' => $orders->flatMap->items->where('item_type', 'drink')->sum('quantity'),
        ];
    }
}
