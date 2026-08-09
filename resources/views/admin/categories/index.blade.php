@extends('layouts.admin')

@section('content')
    <section class="panel category-create-panel">
        <div class="section-heading-admin">
            <div>
                <p class="section-kicker">Menu setup</p>
                <h2 class="section-title">Create a category</h2>
                <p class="muted">Create categories first. You will choose one when adding each menu item.</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('admin.items.index') }}">Manage items</a>
        </div>

        <form action="{{ route('admin.categories.store') }}" method="post" enctype="multipart/form-data" class="category-create-form">
            @csrf
            <label>
                <span>Category name</span>
                <input class="input" name="name" value="{{ old('name') }}" placeholder="e.g. Pasta" required>
            </label>
            <label>
                <span>Menu type</span>
                <select class="select" name="type">
                    <option value="food" @selected(old('type') === 'food')>Food</option>
                    <option value="drink" @selected(old('type') === 'drink')>Drink</option>
                </select>
            </label>
            <label>
                <span>Display order</span>
                <input class="input" name="priority" type="number" min="0" value="{{ old('priority', 0) }}" required>
            </label>
            <div class="category-form-field--wide image-upload">
                <span>Category image <em>(optional)</em></span>
                <label class="image-upload__button" for="create-category-image">
                    <span>Choose image</span>
                    <small>JPG, PNG, or WebP · Max 5 MB</small>
                </label>
                <input id="create-category-image" class="image-upload__input" name="image" type="file" accept="image/jpeg,image/png,image/webp" data-image-input data-image-name="create-category-image-name">
                <span id="create-category-image-name" class="image-upload__name">No image selected</span>
            </div>
            <label class="category-toggle">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                <span>Active and available for new items</span>
            </label>
            <button class="btn btn-primary" type="submit">Create category</button>
        </form>
    </section>

    <section class="panel category-list-panel">
        <div class="section-heading-admin">
            <div>
                <p class="section-kicker">Your menu</p>
                <h2 class="section-title">Categories <span class="badge">{{ $categories->count() }}</span></h2>
            </div>
        </div>

        @forelse ($categories as $category)
            <details class="category-row">
                <summary>
                    <span class="category-row__name">{{ $category->name }}</span>
                    <span class="badge">{{ ucfirst($category->type) }}</span>
                    <span class="category-row__items">{{ $category->items_count }} {{ Str::plural('item', $category->items_count) }}</span>
                    <span class="category-status {{ $category->is_active ? 'category-status--active' : '' }}">{{ $category->is_active ? 'Active' : 'Inactive' }}</span>
                    <span class="category-row__edit">Edit</span>
                </summary>

                <div class="category-row__editor">
                    <form id="category-update-{{ $category->id }}" action="{{ route('admin.categories.update', $category) }}" method="post" enctype="multipart/form-data" class="category-edit-form">
                        @csrf
                        @method('PATCH')
                        <label>
                            <span>Category name</span>
                            <input class="input" name="name" value="{{ $category->name }}" required>
                        </label>
                        <label>
                            <span>Menu type</span>
                            <select class="select" name="type">
                                <option value="food" @selected($category->type === 'food')>Food</option>
                                <option value="drink" @selected($category->type === 'drink')>Drink</option>
                            </select>
                        </label>
                        <label>
                            <span>Display order</span>
                            <input class="input" name="priority" type="number" min="0" value="{{ $category->priority }}" required>
                        </label>
                        <div class="category-form-field--wide image-upload">
                            <span>Category image <em>(optional)</em></span>
                            <label class="image-upload__button" for="category-image-{{ $category->id }}">
                                <span>Replace image</span>
                                <small>JPG, PNG, or WebP · Max 5 MB</small>
                            </label>
                            <input id="category-image-{{ $category->id }}" class="image-upload__input" name="image" type="file" accept="image/jpeg,image/png,image/webp" data-image-input data-image-name="category-image-name-{{ $category->id }}">
                            <span id="category-image-name-{{ $category->id }}" class="image-upload__name">{{ $category->image_path ? 'Current image will be kept unless replaced.' : 'No image selected' }}</span>
                            @if ($category->image_path && str_starts_with($category->image_path, 'category-images/'))
                                <img class="image-upload__preview" src="{{ route('categories.image', $category) }}" alt="Current image for {{ $category->name }}">
                            @endif
                        </div>
                        <label class="category-toggle">
                            <input type="checkbox" name="is_active" value="1" @checked($category->is_active)>
                            <span>Active and available for new items</span>
                        </label>
                    </form>
                    <div class="category-row__actions">
                        <button class="btn btn-primary" type="submit" form="category-update-{{ $category->id }}">Save changes</button>
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="post" onsubmit="return confirm('Delete this category and its items?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" type="submit">Delete category</button>
                        </form>
                    </div>
                </div>
            </details>
        @empty
            <div class="empty-state">No categories yet. Create your first category above, then add items to it.</div>
        @endforelse
    </section>
@endsection
