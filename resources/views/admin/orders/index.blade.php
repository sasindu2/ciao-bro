@extends('layouts.admin')

@section('page-title', 'Order management')
@section('page-description', 'Review orders and keep every customer updated.')

@section('content')
    <section class="orders-page-heading">
        <div>
            <p class="section-kicker">Service desk</p>
            <h2>Orders</h2>
            <p>Track and update every order from one focused workspace.</p>
        </div>
        <div class="orders-page-heading__total">
            <strong>{{ $orders->total() }}</strong>
            <span>{{ $orders->total() === 1 ? 'order' : 'orders' }}</span>
        </div>
    </section>

    <section class="panel orders-panel">
        <div class="orders-toolbar">
            <div>
                <h3>All orders</h3>
                <p>{{ $activeStatus ? ucfirst($activeStatus).' orders' : 'Latest order activity' }}</p>
            </div>
            <form class="order-filter" action="{{ route('admin.orders.index') }}" method="get">
                <label for="order-status-filter">Filter by status</label>
                <select class="select" id="order-status-filter" name="status" onchange="this.form.submit()">
                    <option value="">All statuses</option>
                    @foreach (['pending', 'preparing', 'completed', 'cancelled'] as $status)
                        <option value="{{ $status }}" @selected($activeStatus === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <noscript><button class="btn btn-secondary" type="submit">Filter</button></noscript>
            </form>
        </div>

        <div class="orders-table-wrap">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th scope="col">Order</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Placed</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="orders-table__amount">Total</th>
                        <th scope="col"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td data-label="Order"><strong class="order-number">#{{ $order->order_number }}</strong></td>
                            <td data-label="Customer">
                                <div class="order-customer">
                                    <span class="order-customer__avatar" aria-hidden="true">{{ strtoupper(substr($order->customerSession?->display_name ?? 'G', 0, 1)) }}</span>
                                    <span><strong>{{ $order->customerSession?->display_name ?? 'Guest' }}</strong><small>{{ $order->customerSession?->phone_number ?? 'No phone number' }}</small></span>
                                </div>
                            </td>
                            <td data-label="Placed"><time datetime="{{ $order->created_at?->toDateTimeString() }}">{{ $order->created_at?->format('d M Y · H:i') }}</time></td>
                            <td data-label="Status">
                                <form action="{{ route('admin.orders.status', $order) }}" method="post" class="status-update-form">
                                    @csrf
                                    @method('PATCH')
                                    <select class="select order-status-select order-status-select--{{ $order->status }}" name="status" aria-label="Status for order {{ $order->order_number }}">
                                        @foreach (['pending', 'preparing', 'completed', 'cancelled'] as $status)
                                            <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                    <button class="status-save" type="submit" title="Save status for order {{ $order->order_number }}" aria-label="Save status for order {{ $order->order_number }}">✓</button>
                                </form>
                            </td>
                            <td data-label="Total" class="orders-table__amount"><strong>&euro;{{ number_format((float) $order->grand_total, 2, ',', '.') }}</strong></td>
                            <td class="orders-table__action"><a class="open-order-link" href="{{ route('admin.orders.show', $order) }}">Open <span aria-hidden="true">→</span></a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="orders-empty"><span aria-hidden="true">⌁</span><strong>No orders found</strong><p>Try another filter or wait for new orders to arrive.</p></div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <div class="orders-pagination">{{ $orders->links() }}</div>
        @endif
    </section>
@endsection
