@extends('layouts.admin')

@section('content')
    <div class="panel">
        <h2 class="section-title">Orders</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>#{{ $order->order_number }}</td>
                            <td>
                                <div class="stat">
                                    <strong>{{ $order->customerSession?->display_name ?? 'Guest' }}</strong>
                                    <span class="muted">{{ $order->customerSession?->phone_number ?? 'No phone' }}</span>
                                </div>
                            </td>
                            <td>{{ $order->created_at?->format('d M Y H:i') }}</td>
                            <td>
                                <form action="{{ route('admin.orders.status', $order) }}" method="post" class="item-meta">
                                    @csrf
                                    @method('PATCH')
                                    <select class="select" name="status" style="max-width: 160px;">
                                        @foreach (['pending', 'preparing', 'completed', 'cancelled'] as $status)
                                            <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-secondary" type="submit">Save</button>
                                </form>
                            </td>
                            <td>€{{ number_format((float) $order->grand_total, 2, ',', '.') }}</td>
                            <td><a class="btn btn-secondary" href="{{ route('admin.orders.show', $order) }}">Open</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="margin-top:16px;">{{ $orders->links() }}</div>
    </div>
@endsection
