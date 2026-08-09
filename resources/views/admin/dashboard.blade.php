@extends('layouts.admin')

@section('content')
    <div class="grid grid-3">
        <div class="panel">
            <span class="muted">Pending</span>
            <strong>{{ $pendingCount }}</strong>
        </div>
        <div class="panel">
            <span class="muted">Preparing</span>
            <strong>{{ $preparingCount }}</strong>
        </div>
        <div class="panel">
            <span class="muted">Completed / Cancelled</span>
            <strong>{{ $completedCount }} / {{ $cancelledCount }}</strong>
        </div>
    </div>

    <div class="grid grid-2" style="margin-top:16px;">
        <section class="panel">
            <div class="item-meta">
                <h2 class="section-title" style="margin:0;">Live orders</h2>
                <span class="badge warning" data-order-badge>0</span>
            </div>
            <div class="stack" data-order-stream style="margin-top:12px;">
                @forelse ($orders as $order)
                    <div class="panel">
                        <div class="item-meta">
                            <div class="stat">
                                <strong>#{{ $order->order_number }}</strong>
                                <span class="muted">{{ $order->customerSession?->display_name ?? 'Guest' }}</span>
                                <span class="muted">{{ $order->customerSession?->phone_number ?? 'No phone' }}</span>
                            </div>
                            <span class="badge warning">{{ $order->status }}</span>
                        </div>
                        <div class="item-meta" style="margin-top:8px;">
                            <span class="muted">{{ $order->created_at?->format('d M Y H:i') }}</span>
                            <strong>€{{ number_format((float) $order->grand_total, 2, ',', '.') }}</strong>
                        </div>
                        <a class="btn btn-secondary" href="{{ route('admin.orders.show', $order) }}" style="margin-top:10px;">View</a>
                    </div>
                @empty
                    <div class="panel" data-empty-state>
                        <p class="muted">No orders yet.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <aside class="panel">
            <h2 class="section-title">Quick links</h2>
            <div class="stack tight">
                <a class="btn btn-secondary btn-block" href="{{ route('admin.orders.index') }}">Order list</a>
                <a class="btn btn-secondary btn-block" href="{{ route('admin.reports.index') }}">Sales reports</a>
                <a class="btn btn-secondary btn-block" href="{{ route('admin.stock.index') }}">Drink stock</a>
            </div>
        </aside>
    </div>
@endsection
