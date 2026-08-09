<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ItemRequest;
use App\Models\Category;
use App\Models\DrinkStock;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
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
        unset($data['image']);
        $data['is_available'] = $request->boolean('is_available');

        if ($imagePath = $this->storeUploadedImage($request)) {
            $data['image_path'] = $imagePath;
        }

        $item = Item::create($data);

        if ($item->category->type === 'drink') {
            DrinkStock::firstOrCreate(['item_id' => $item->id]);
        }

        return back()->with('success', 'Item saved.');
    }

    public function update(ItemRequest $request, Item $item): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);
        $data['is_available'] = $request->boolean('is_available');

        if ($imagePath = $this->storeUploadedImage($request)) {
            $previousImagePath = $item->image_path;
            $data['image_path'] = $imagePath;
        }

        $item->update($data);

        if (isset($previousImagePath)) {
            $this->deleteStoredImage($previousImagePath);
        }

        if ($item->category->type === 'drink') {
            DrinkStock::firstOrCreate(['item_id' => $item->id]);
        }

        return back()->with('success', 'Item updated.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        $imagePath = $item->image_path;
        $item->delete();
        $this->deleteStoredImage($imagePath);

        return back()->with('success', 'Item removed.');
    }

    private function storeUploadedImage(ItemRequest $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        return $request->file('image')->store('menu-images', 'local');
    }

    private function deleteStoredImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'menu-images/')) {
            Storage::disk('local')->delete($path);
        }
    }
}
