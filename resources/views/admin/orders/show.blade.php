@extends('layouts.admin')

@section('content')
    <div class="grid grid-2">
        <section class="panel stack">
            <div class="item-meta">
                <div class="stat">
                    <strong>#{{ $order->order_number }}</strong>
                    <span class="muted">{{ $order->customerSession?->display_name ?? 'Guest' }}</span>
                    <span class="muted">{{ $order->customerSession?->phone_number ?? 'No phone number' }}</span>
                </div>
                <span class="badge warning">{{ $order->status }}</span>
            </div>

            <form action="{{ route('admin.orders.status', $order) }}" method="post" class="item-meta">
                @csrf
                @method('PATCH')
                <select class="select" name="status" style="max-width: 220px;">
                    @foreach (['pending', 'preparing', 'completed', 'cancelled'] as $status)
                        <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <button class="btn btn-primary" type="submit">Update status</button>
            </form>

            <div class="grid grid-3">
                <div class="panel" style="margin:0;">
                    <span class="muted">Food</span>
                    <strong>€{{ number_format((float) $order->food_total, 2, ',', '.') }}</strong>
                </div>
                <div class="panel" style="margin:0;">
                    <span class="muted">Drinks</span>
                    <strong>€{{ number_format((float) $order->drinks_total, 2, ',', '.') }}</strong>
                </div>
                <div class="panel" style="margin:0;">
                    <span class="muted">Grand</span>
                    <strong>€{{ number_format((float) $order->grand_total, 2, ',', '.') }}</strong>
                </div>
            </div>
        </section>

        <aside class="panel">
            <h2 class="section-title">Items</h2>
            <div class="stack tight">
                @foreach ($order->items as $line)
                    <div class="item-meta">
                        <div class="stat">
                            <strong>{{ $line->item_name }}</strong>
                            <span class="muted">{{ ucfirst($line->item_type) }} x {{ $line->quantity }}</span>
                        </div>
                        <strong>€{{ number_format((float) $line->subtotal, 2, ',', '.') }}</strong>
                    </div>
                @endforeach
            </div>
        </aside>
    </div>
@endsection
