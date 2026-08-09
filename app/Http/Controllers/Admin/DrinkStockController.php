<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StockRequest;
use App\Models\DrinkStock;
use App\Models\Item;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DrinkStockController extends Controller
{
    public function __construct(private readonly StockService $stockService)
    {
    }

    public function index(): View
    {
        return view('admin.stock.index', [
            'stocks' => DrinkStock::query()->with('item.category')->latest()->get(),
            'drinkItems' => Item::query()
                ->whereHas('category', fn ($query) => $query->where('type', 'drink'))
                ->with('drinkStock')
                ->ordered()
                ->get(),
        ]);
    }

    public function store(Item $item, StockRequest $request): RedirectResponse
    {
        abort_unless($item->category()->where('type', 'drink')->exists(), 404);

        DB::transaction(function () use ($item, $request): void {
            $stock = DrinkStock::firstOrCreate(['item_id' => $item->id]);

            $this->stockService->addStock(
                $stock,
                $request->integer('quantity'),
                $request->input('note')
            );

            $stock->update([
                'low_stock_threshold' => $request->integer('low_stock_threshold'),
            ]);
        });

        return back()->with('success', 'Stock quantity added.');
    }
}
