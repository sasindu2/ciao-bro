<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ItemRequest;
use App\Models\Category;
use App\Models\DrinkStock;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(): View
    {
        return view('admin.items.index', [
            'items' => Item::query()->with('category')->ordered()->get(),
            'categories' => Category::query()
                ->orderByRaw("CASE WHEN type = 'drink' THEN 0 ELSE 1 END")
                ->ordered()
                ->get(),
            'availableCategories' => Category::query()
                ->visible()
                ->orderByRaw("CASE WHEN type = 'drink' THEN 0 ELSE 1 END")
                ->ordered()
                ->get(),
        ]);
    }

    public function store(ItemRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_available'] = $request->boolean('is_available');

        $item = Item::create($data);

        if ($item->category->type === 'drink') {
            DrinkStock::firstOrCreate(['item_id' => $item->id]);
        }

        return back()->with('success', 'Item saved.');
    }

    public function update(ItemRequest $request, Item $item): RedirectResponse
    {
        $data = $request->validated();
        $data['is_available'] = $request->boolean('is_available');

        $item->update($data);

        if ($item->category->type === 'drink') {
            DrinkStock::firstOrCreate(['item_id' => $item->id]);
        }

        return back()->with('success', 'Item updated.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        $item->delete();

        return back()->with('success', 'Item removed.');
    }
}
