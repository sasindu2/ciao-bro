@extends('layouts.admin')

@section('page-description', 'A live view of service, orders and inventory.')

@section('content')
    <section class="dashboard-intro">
        <div>
            <p class="section-kicker">Today at a glance</p>
            <h2>Stay ahead of every order.</h2>
        </div>
        <p class="dashboard-date">{{ now()->format('l, d M Y') }}</p>
    </section>

    <div class="dashboard-metrics">
        <div class="metric-card metric-card--pending">
            <span class="metric-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 6v6l4 2m5-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></span>
            <div><span>Waiting to start</span><strong>{{ $pendingCount }}</strong></div>
            <small>Pending</small>
        </div>
        <div class="metric-card metric-card--preparing">
            <span class="metric-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 3v6l-3 5a5 5 0 004 7h6a5 5 0 004-7l-3-5V3M7 3h10M9 14h6"/></svg></span>
            <div><span>Being prepared</span><strong>{{ $preparingCount }}</strong></div>
            <small>Preparing</small>
        </div>
        <div class="metric-card metric-card--complete">
            <span class="metric-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12l4 4L19 6"/></svg></span>
            <div><span>Successfully served</span><strong>{{ $completedCount }}</strong></div>
            <small>{{ $cancelledCount }} cancelled</small>
        </div>
    </div>

    <div class="dashboard-layout">
        <section class="live-orders panel">
            <div class="dashboard-section-heading">
                <div>
                    <p class="section-kicker">Order activity</p>
                    <h2 class="section-title">Live orders</h2>
                </div>
                <a class="text-link" href="{{ route('admin.orders.index') }}">View all <span aria-hidden="true">→</span></a>
            </div>

            <div class="live-order-list" data-order-stream>
                @forelse ($orders as $order)
                    <article class="order-card" data-order-id="{{ $order->id }}">
                        <div class="order-card__main">
                            <div class="order-card__title-row">
                                <div>
                                    <strong>#{{ $order->order_number }}</strong>
                                    <span class="order-card__customer">{{ $order->customerSession?->display_name ?? 'Guest' }}</span>
                                </div>
                                <span class="order-status order-status--{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                            </div>
                            <div class="order-card__details">
                                <span>{{ $order->customerSession?->phone_number ?? 'No phone number' }}</span>
                                <span>{{ $order->created_at?->format('d M · H:i') }}</span>
                            </div>
                        </div>
                        <div class="order-card__side">
                            <strong>&euro;{{ number_format((float) $order->grand_total, 2, ',', '.') }}</strong>
                            <a class="order-card__view" href="{{ route('admin.orders.show', $order) }}">Open order <span aria-hidden="true">→</span></a>
                        </div>
                    </article>
                @empty
                    <div class="dashboard-empty" data-empty-state>
                        <span aria-hidden="true">✓</span>
                        <p>No live orders right now.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <aside class="dashboard-sidebar">
            <section class="panel quick-links">
                <div class="dashboard-section-heading">
                    <div>
                        <p class="section-kicker">Workspace</p>
                        <h2 class="section-title">Quick actions</h2>
                    </div>
                </div>
                <div class="quick-links__list">
                    <a href="{{ route('admin.orders.index') }}"><span class="quick-links__icon">↗</span><span><strong>Manage orders</strong><small>Update order status</small></span><b aria-hidden="true">→</b></a>
                    <a href="{{ route('admin.stock.index') }}"><span class="quick-links__icon">□</span><span><strong>Check stock</strong><small>Keep drinks available</small></span><b aria-hidden="true">→</b></a>
                    <a href="{{ route('admin.reports.index') }}"><span class="quick-links__icon">⌁</span><span><strong>View reports</strong><small>Review sales performance</small></span><b aria-hidden="true">→</b></a>
                </div>
            </section>
            <section class="service-note">
                <span class="service-note__dot"></span>
                <div><strong>Order feed is live</strong><small>New orders appear here automatically.</small></div>
            </section>
        </aside>
    </div>
@endsection
