@extends('layouts.admin')

@section('content')
    <div class="panel">
        <h2 class="section-title">Drink stock</h2>
        <div class="stack tight">
            @foreach ($drinkItems as $item)
                @php($stock = $item->drinkStock)
                <form action="{{ route('admin.stock.store', $item) }}" method="post" class="panel" style="margin:0;">
                    @csrf
                    <div class="item-meta">
                        <div class="stat">
                            <strong>{{ $item->name }}</strong>
                            <span class="muted">Available: {{ $stock?->available_quantity ?? 0 }}</span>
                        </div>
                        <span class="badge {{ ($stock?->isLowStock() ?? true) ? 'warning' : 'success' }}">
                            {{ ($stock?->isLowStock() ?? true) ? 'Low stock' : 'Healthy' }}
                        </span>
                    </div>
                    <div class="grid grid-3" style="margin-top:12px;">
                        <input class="input" type="number" name="opening_stock" min="0" value="{{ $stock?->opening_stock ?? 0 }}" placeholder="Opening stock">
                        <input class="input" type="number" name="added_stock" min="0" value="{{ $stock?->added_stock ?? 0 }}" placeholder="Added stock">
                        <input class="input" type="number" name="low_stock_threshold" min="0" value="{{ $stock?->low_stock_threshold ?? 5 }}" placeholder="Low stock threshold">
                    </div>
                    <input class="input" name="note" placeholder="Optional note" style="margin-top:12px;">
                    <button class="btn btn-primary" type="submit" style="margin-top:12px;">Save stock</button>
                </form>
            @endforeach
        </div>
    </div>
@endsection
