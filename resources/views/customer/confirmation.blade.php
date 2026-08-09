@extends('layouts.customer')

@section('content')
    <div class="container confirmation-page grid grid-2">
        <section class="panel stack">
            <div class="item-meta">
                <div class="stat">
                    <strong>Order #{{ $order->order_number }}</strong>
                    <span class="muted">{{ $order->confirmed_at?->format('d M Y H:i') }}</span>
                </div>
                <span class="badge warning">{{ $order->status }}</span>
            </div>

            <div class="grid grid-3">
                <div class="panel" style="margin:0;">
                    <span class="muted">Food total</span>
                    <strong>€{{ number_format((float) $order->food_total, 2, ',', '.') }}</strong>
                </div>
                <div class="panel" style="margin:0;">
                    <span class="muted">Drink total</span>
                    <strong>€{{ number_format((float) $order->drinks_total, 2, ',', '.') }}</strong>
                </div>
                <div class="panel" style="margin:0;">
                    <span class="muted">Grand total</span>
                    <strong>€{{ number_format((float) $order->grand_total, 2, ',', '.') }}</strong>
                </div>
            </div>

            <div class="panel" style="margin:0;">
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
            </div>
        </section>

        <aside class="stack">
            <div class="panel">
                <h2 class="section-title">Customer</h2>
                <div class="stat">
                    <strong>{{ $order->customerSession?->display_name ?? 'Guest' }}</strong>
                    <span class="muted">{{ $order->customerSession?->phone_number ?? 'No phone number' }}</span>
                </div>
            </div>

            <div class="panel">
                <h2 class="section-title">Add more later</h2>
                <p class="muted">This order stays tied to the same customer session, so the guest can return and place another order without losing the history.</p>
                <a class="btn btn-primary btn-block" href="{{ route('home') }}">Back to menu</a>
            </div>
        </aside>
    </div>
@endsection
