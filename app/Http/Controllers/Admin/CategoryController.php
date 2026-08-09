<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::query()->withCount('items')->ordered()->get(),
        ]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');

        if ($imagePath = $this->storeUploadedImage($request)) {
            $data['image_path'] = $imagePath;
        }

        Category::create($data);

        return back()->with('success', 'Category saved.');
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');

        if ($imagePath = $this->storeUploadedImage($request)) {
            $previousImagePath = $category->image_path;
            $data['image_path'] = $imagePath;
        }

        $category->update($data);

        if (isset($previousImagePath)) {
            $this->deleteStoredImage($previousImagePath);
        }

        return back()->with('success', 'Category updated.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $imagePath = $category->image_path;
        $category->delete();
        $this->deleteStoredImage($imagePath);

        return back()->with('success', 'Category removed.');
    }

    private function storeUploadedImage(CategoryRequest $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        return $request->file('image')->store('category-images', 'local');
    }

    private function deleteStoredImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'category-images/')) {
            Storage::disk('local')->delete($path);
        }
    }
}
