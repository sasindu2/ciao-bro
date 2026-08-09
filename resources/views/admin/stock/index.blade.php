@extends('layouts.admin')

@section('content')
    <div class="panel">
        <div class="section-heading-admin stock-heading">
            <div>
                <h2 class="section-title">Drink stock</h2>
                <p class="muted">Add newly received drinks. Current stock is never overwritten.</p>
            </div>
        </div>
        <div class="stack tight">
            @foreach ($drinkItems as $item)
                @php($stock = $item->drinkStock)
                <form action="{{ route('admin.stock.store', $item) }}" method="post" class="panel stock-card" style="margin:0;">
                    @csrf
                    <div class="item-meta">
                        <div class="stat">
                            <strong>{{ $item->name }}</strong>
                            <span class="muted">Available now: <strong>{{ $stock?->available_quantity ?? 0 }}</strong></span>
                        </div>
                        <span class="badge {{ ($stock?->isLowStock() ?? true) ? 'warning' : 'success' }}">
                            {{ ($stock?->isLowStock() ?? true) ? 'Low stock' : 'Healthy' }}
                        </span>
                    </div>
                    <div class="stock-form-grid">
                        <label>
                            <span>Add quantity</span>
                            <input class="input" type="number" name="quantity" min="1" step="1" value="{{ old('quantity') }}" placeholder="e.g. 24" required>
                        </label>
                        <label>
                            <span>Low-stock alert at</span>
                            <input class="input" type="number" name="low_stock_threshold" min="0" step="1" value="{{ old('low_stock_threshold', $stock?->low_stock_threshold ?? 5) }}" required>
                        </label>
                        <label class="stock-note-field">
                            <span>Note <em>(optional)</em></span>
                            <input class="input" name="note" value="{{ old('note') }}" placeholder="e.g. Supplier delivery">
                        </label>
                    </div>
                    <button class="btn btn-primary" type="submit">Add to stock</button>
                </form>
            @endforeach
        </div>
    </div>
@endsection
