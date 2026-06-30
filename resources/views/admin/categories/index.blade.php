@extends('layouts.admin')

@section('content')
    <div class="grid grid-2">
        <section class="panel">
            <h2 class="section-title">Create category</h2>
            <form action="{{ route('admin.categories.store') }}" method="post" class="stack">
                @csrf
                <input class="input" name="name" placeholder="Category name">
                <select class="select" name="type">
                    <option value="food">Food</option>
                    <option value="drink">Drink</option>
                </select>
                <input class="input" name="priority" type="number" min="0" value="0" placeholder="Priority">
                <label class="item-meta">
                    <span class="muted">Active</span>
                    <input type="checkbox" name="is_active" value="1" checked>
                </label>
                <button class="btn btn-primary" type="submit">Save</button>
            </form>
        </section>

        <section class="panel">
            <h2 class="section-title">Category list</h2>
            <div class="stack tight">
                @foreach ($categories as $category)
                    <div class="panel" style="margin:0;">
                        <form action="{{ route('admin.categories.update', $category) }}" method="post" class="stack tight">
                            @csrf
                            @method('PATCH')
                            <input class="input" name="name" value="{{ $category->name }}">
                            <select class="select" name="type">
                                <option value="food" @selected($category->type === 'food')>Food</option>
                                <option value="drink" @selected($category->type === 'drink')>Drink</option>
                            </select>
                            <input class="input" name="priority" type="number" min="0" value="{{ $category->priority }}">
                            <label class="item-meta">
                                <span class="muted">Active</span>
                                <input type="checkbox" name="is_active" value="1" @checked($category->is_active)>
                            </label>
                            <div class="item-meta">
                                <button class="btn btn-secondary" type="submit">Update</button>
                            </div>
                        </form>
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="post" style="margin-top:8px;">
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
