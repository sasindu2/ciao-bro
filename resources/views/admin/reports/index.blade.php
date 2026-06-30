@extends('layouts.admin')

@section('content')
    <div class="panel">
        <form method="get" action="{{ route('admin.reports.index') }}" class="item-meta">
            <input class="input" type="date" name="from" value="{{ $from }}" style="max-width: 180px;">
            <input class="input" type="date" name="to" value="{{ $to }}" style="max-width: 180px;">
            <button class="btn btn-primary" type="submit">Filter</button>
        </form>
    </div>

    <div class="grid grid-3" style="margin-top:16px;">
        <div class="panel"><span class="muted">Food sales</span><strong>€{{ number_format($foodSales, 2, ',', '.') }}</strong></div>
        <div class="panel"><span class="muted">Drink sales</span><strong>€{{ number_format($drinkSales, 2, ',', '.') }}</strong></div>
        <div class="panel"><span class="muted">Grand total</span><strong>€{{ number_format($grandTotal, 2, ',', '.') }}</strong></div>
        <div class="panel"><span class="muted">Orders</span><strong>{{ $orderCount }}</strong></div>
        <div class="panel"><span class="muted">Sold drink qty</span><strong>{{ $soldDrinkQuantity }}</strong></div>
    </div>

    <div class="panel" style="margin-top:16px;">
        <h2 class="section-title">Orders in range</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Status</th>
                        <th>Food</th>
                        <th>Drinks</th>
                        <th>Grand</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>#{{ $order->order_number }}</td>
                            <td>{{ $order->status }}</td>
                            <td>€{{ number_format((float) $order->food_total, 2, ',', '.') }}</td>
                            <td>€{{ number_format((float) $order->drinks_total, 2, ',', '.') }}</td>
                            <td>€{{ number_format((float) $order->grand_total, 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
