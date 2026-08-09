@extends('layouts.admin')

@section('content')
    <section class="panel item-create-panel">
        <div class="section-heading-admin">
            <div>
                <p class="section-kicker">Menu setup</p>
                <h2 class="section-title">Create an item</h2>
                <p class="muted">Choose the category first, then add the item details.</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('admin.categories.index') }}">Manage categories</a>
        </div>

        <form action="{{ route('admin.items.store') }}" method="post" enctype="multipart/form-data" class="item-create-form">
            @csrf
            <label>
                <span>Category</span>
                <select class="select" name="category_id" required @disabled($availableCategories->isEmpty())>
                    <option value="">{{ $availableCategories->isEmpty() ? 'Create a category first' : 'Select a category' }}</option>
                    <optgroup label="Drinks">
                        @foreach ($availableCategories->where('type', 'drink') as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </optgroup>
                    <optgroup label="Food">
                        @foreach ($availableCategories->where('type', 'food') as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </optgroup>
                </select>
            </label>
            <label>
                <span>Item name</span>
                <input class="input" name="name" value="{{ old('name') }}" placeholder="e.g. Margherita Pizza" required>
            </label>
            <label class="item-form-field--wide">
                <span>Description</span>
                <textarea class="textarea" name="description" rows="3" placeholder="A short menu description">{{ old('description') }}</textarea>
            </label>
            <div class="item-form-field--wide image-upload">
                <span>Item image <em>(optional)</em></span>
                <label class="image-upload__button" for="create-item-image">
                    <span>Choose image</span>
                    <small>JPG, PNG, or WebP · Max 5 MB</small>
                </label>
                <input id="create-item-image" class="image-upload__input" name="image" type="file" accept="image/jpeg,image/png,image/webp" data-image-input data-image-name="create-item-image-name">
                <span id="create-item-image-name" class="image-upload__name">No image selected</span>
            </div>
            <label>
                <span>Price (EUR)</span>
                <input class="input" name="price" type="number" step="0.01" min="0" value="{{ old('price') }}" placeholder="0.00" required>
            </label>
            <label>
                <span>Display order</span>
                <input class="input" name="priority" type="number" min="0" value="{{ old('priority', 0) }}" required>
            </label>
            <label class="category-toggle">
                <input type="checkbox" name="is_available" value="1" @checked(old('is_available', true))>
                <span>Available to customers</span>
            </label>
            <button class="btn btn-primary" type="submit" @disabled($availableCategories->isEmpty())>Create item</button>
        </form>

        @if ($availableCategories->isEmpty())
            <p class="muted item-form-note">Items must belong to a category. <a href="{{ route('admin.categories.index') }}">Create one now</a>.</p>
        @endif
    </section>

    <section class="panel item-list-panel">
        <div class="section-heading-admin">
            <div>
                <p class="section-kicker">Your menu</p>
                <h2 class="section-title">Items <span class="badge">{{ $items->count() }}</span></h2>
            </div>
        </div>

        @forelse ($items as $item)
            <details class="item-row">
                <summary>
                    <span class="item-row__name">{{ $item->name }}</span>
                    <span class="item-row__category">{{ $item->category->name }}</span>
                    <span class="item-row__price">€{{ number_format((float) $item->price, 2) }}</span>
                    <span class="category-status {{ $item->is_available ? 'category-status--active' : '' }}">{{ $item->is_available ? 'Available' : 'Hidden' }}</span>
                    <span class="item-row__edit">Edit</span>
                </summary>

                <div class="item-row__editor">
                    <form id="item-update-{{ $item->id }}" action="{{ route('admin.items.update', $item) }}" method="post" enctype="multipart/form-data" class="item-edit-form">
                        @csrf
                        @method('PATCH')
                        <label>
                            <span>Category</span>
                            <select class="select" name="category_id" required>
                                <optgroup label="Drinks">
                                    @foreach ($categories->where('type', 'drink') as $category)
                                        <option value="{{ $category->id }}" @selected($category->id === $item->category_id)>{{ $category->name }}</option>
                                    @endforeach
                                </optgroup>
                                <optgroup label="Food">
                                    @foreach ($categories->where('type', 'food') as $category)
                                        <option value="{{ $category->id }}" @selected($category->id === $item->category_id)>{{ $category->name }}</option>
                                    @endforeach
                                </optgroup>
                            </select>
                        </label>
                        <label>
                            <span>Item name</span>
                            <input class="input" name="name" value="{{ $item->name }}" required>
                        </label>
                        <label class="item-form-field--wide">
                            <span>Description</span>
                            <textarea class="textarea" name="description" rows="3">{{ $item->description }}</textarea>
                        </label>
                        <div class="item-form-field--wide image-upload">
                            <span>Item image <em>(optional)</em></span>
                            <label class="image-upload__button" for="item-image-{{ $item->id }}">
                                <span>Replace image</span>
                                <small>JPG, PNG, or WebP · Max 5 MB</small>
                            </label>
                            <input id="item-image-{{ $item->id }}" class="image-upload__input" name="image" type="file" accept="image/jpeg,image/png,image/webp" data-image-input data-image-name="item-image-name-{{ $item->id }}">
                            <span id="item-image-name-{{ $item->id }}" class="image-upload__name">{{ $item->image_path ? 'Current image will be kept unless replaced.' : 'No image selected' }}</span>
                            @if ($item->image_path && str_starts_with($item->image_path, 'menu-images/'))
                                <img class="image-upload__preview" src="{{ route('menu-items.image', $item) }}" alt="Current image for {{ $item->name }}">
                            @endif
                        </div>
                        <label>
                            <span>Price (EUR)</span>
                            <input class="input" name="price" type="number" step="0.01" min="0" value="{{ $item->price }}" required>
                        </label>
                        <label>
                            <span>Display order</span>
                            <input class="input" name="priority" type="number" min="0" value="{{ $item->priority }}" required>
                        </label>
                        <label class="category-toggle">
                            <input type="checkbox" name="is_available" value="1" @checked($item->is_available)>
                            <span>Available to customers</span>
                        </label>
                    </form>
                    <div class="item-row__actions">
                        <button class="btn btn-primary" type="submit" form="item-update-{{ $item->id }}">Save changes</button>
                        <form action="{{ route('admin.items.destroy', $item) }}" method="post" onsubmit="return confirm('Delete this item?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" type="submit">Delete item</button>
                        </form>
                    </div>
                </div>
            </details>
        @empty
            <div class="empty-state">No items yet. Choose a category above to create your first menu item.</div>
        @endforelse
    </section>
@endsection
