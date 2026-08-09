@extends('layouts.customer')

@section('content')
    <div class="page-shell page-shell--standalone">
        <form class="search-bar" role="search" onsubmit="return false">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m16.5 16.5 4 4"/></svg>
            <input type="search" id="menu-search" placeholder="Search for food..." autocomplete="off" aria-label="Search menu">
            <button type="button" class="filter-button" aria-label="Show all menu items" title="Clear filters">
                <svg viewBox="0 0 24 24"><path d="M4 7h10m4 0h2M4 12h3m4 0h9M4 17h8m4 0h4M14 5v4M7 10v4m5 1v4"/></svg>
            </button>
        </form>

        <section class="category-section" aria-labelledby="categories-title">
            <div class="section-heading">
                <div><span class="section-kicker">Menu</span><h2 id="categories-title">Choose your <em>favourites.</em></h2></div>
                <a class="button button--primary" href="{{ route('customer.cart') }}">Cart {{ $cartItems->sum('quantity') }}</a>
            </div>
            <div class="category-rail">
                @foreach ($allCategories as $category)
                    @php $categoryIcon = $category->type === 'drink' ? '&#129380;' : (str_contains(strtolower($category->name), 'pizza') ? '&#127829;' : '&#127837;'); @endphp
                    <button class="category-card" type="button" data-category="category-{{ $category->id }}">
                        @if ($category->image_path && str_starts_with($category->image_path, 'category-images/'))
                            <img class="category-card__image category-card__image--uploaded" src="{{ route('categories.image', $category) }}" alt="{{ $category->name }}">
                        @else
                            <span class="category-card__image category-card__image--{{ $category->type }}">{!! $categoryIcon !!}</span>
                        @endif
                        <strong>{{ $category->name }}</strong>
                        <small>{{ $category->items->count() }} items</small>
                    </button>
                @endforeach
                @if ($allCategories->isEmpty())
                    <p class="empty-state">Categories will appear here when the menu is published.</p>
                @endif
            </div>
        </section>

        <section class="menu-content" id="menu">
            <div class="section-heading menu-heading">
                <div><span class="section-kicker">Our menu</span><h2>Made fresh, <em>just for you.</em></h2></div>
                <span class="menu-result-count">{{ $allCategories->sum(fn ($category) => $category->items->count()) }} dishes</span>
            </div>

            <div class="no-results" hidden>No dishes match your search.</div>
            @foreach (['food' => 'Food', 'drink' => 'Drinks'] as $type => $label)
                @foreach (($categories[$type] ?? collect()) as $category)
                    <section class="menu-category" data-category-group="category-{{ $category->id }}">
                        <div class="menu-category__heading"><h3>{{ $category->name }}</h3><span>{{ $label }}</span></div>
                        <div class="menu-grid menu-grid--wide">
                            @foreach ($category->items as $item)
                                <article class="dish-card" data-menu-item data-name="{{ strtolower($item->name . ' ' . $item->description . ' ' . $category->name) }}">
                                    <div class="dish-card__visual dish-card__visual--{{ $type }}">
                                        @if ($item->image_path && str_starts_with($item->image_path, 'menu-images/'))
                                            <img class="dish-card__image" src="{{ route('menu-items.image', $item) }}" alt="{{ $item->name }}">
                                        @else
                                            <span>{!! $type === 'drink' ? '&#129380;' : '&#127829;' !!}</span>
                                        @endif
                                        @if ($item->is_available)<small>Available</small>@endif
                                    </div>
                                    <div class="dish-card__body">
                                        <div class="dish-card__title"><h4>{{ $item->name }}</h4><strong>&euro;{{ number_format((float) $item->price, 2, ',', '.') }}</strong></div>
                                        <p>{{ $item->description ?: 'Prepared fresh by our kitchen.' }}</p>
                                        @if ($type === 'drink' && $item->drinkStock)
                                            <span class="stock-note">{{ $item->drinkStock->available_quantity }} in stock</span>
                                        @endif
                                        <form action="{{ route('customer.cart.add', $item) }}" method="post" class="add-form">
                                            @csrf
                                            <label><span class="sr-only">Quantity for {{ $item->name }}</span><button type="button" class="qty-button" data-action="minus">&minus;</button><input type="number" name="quantity" min="1" max="99" value="1"><button type="button" class="qty-button" data-action="plus">+</button></label>
                                            <button class="button button--primary" type="submit" @disabled(! $item->is_available)>Add <span>+</span></button>
                                        </form>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            @endforeach
        </section>
    </div>
@endsection
