@extends('layouts.admin')

@section('content')
    <div class="grid grid-2">
        <section class="panel">
            <h2 class="section-title">Create item</h2>
            <form action="{{ route('admin.items.store') }}" method="post" class="stack">
                @csrf
                <select class="select" name="category_id">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }} ({{ $category->type }})</option>
                    @endforeach
                </select>
                <input class="input" name="name" placeholder="Item name">
                <textarea class="textarea" name="description" rows="3" placeholder="Description"></textarea>
                <input class="input" name="image_path" placeholder="Image path (optional)">
                <input class="input" name="price" type="number" step="0.01" min="0" placeholder="Price in EUR">
                <input class="input" name="priority" type="number" min="0" value="0">
                <label class="item-meta">
                    <span class="muted">Available</span>
                    <input type="checkbox" name="is_available" value="1" checked>
                </label>
                <button class="btn btn-primary" type="submit">Save</button>
            </form>
        </section>

        <section class="panel">
            <h2 class="section-title">Items</h2>
            <div class="stack tight">
                @foreach ($items as $item)
                    <div class="panel" style="margin:0;">
                        <form action="{{ route('admin.items.update', $item) }}" method="post" class="stack tight">
                            @csrf
                            @method('PATCH')
                            <select class="select" name="category_id">
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected($category->id === $item->category_id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <input class="input" name="name" value="{{ $item->name }}">
                            <textarea class="textarea" name="description" rows="3">{{ $item->description }}</textarea>
                            <input class="input" name="image_path" value="{{ $item->image_path }}">
                            <input class="input" name="price" type="number" step="0.01" min="0" value="{{ $item->price }}">
                            <input class="input" name="priority" type="number" min="0" value="{{ $item->priority }}">
                            <label class="item-meta">
                                <span class="muted">Available</span>
                                <input type="checkbox" name="is_available" value="1" @checked($item->is_available)>
                            </label>
                            <div class="item-meta">
                                <button class="btn btn-secondary" type="submit">Update</button>
                            </div>
                        </form>
                        <form action="{{ route('admin.items.destroy', $item) }}" method="post" style="margin-top:8px;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" type="submit">Delete</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection
