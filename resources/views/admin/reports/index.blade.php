@extends('layouts.admin')

@section('content')
    <section class="panel report-filter-panel">
        <div class="section-heading-admin report-heading">
            <div>
                <p class="section-kicker">Performance overview</p>
                <h2 class="section-title">Sales reports</h2>
                <p class="muted">Review confirmed sales and download the selected period as a PDF file.</p>
            </div>
        </div>

        <form method="get" action="{{ route('admin.reports.index') }}" class="report-filter-form">
            <label>
                <span>From date</span>
                <input class="input" type="date" name="from" value="{{ $from }}" required>
            </label>
            <label>
                <span>To date</span>
                <input class="input" type="date" name="to" value="{{ $to }}" required>
            </label>
            <div class="report-filter-actions">
                <button class="btn btn-primary" type="submit">Apply filter</button>
                <a class="btn btn-secondary report-download" href="{{ route('admin.reports.download', ['from' => $from, 'to' => $to]) }}">Download PDF</a>
            </div>
        </form>
    </section>

    <section class="report-summary-grid" aria-label="Sales summary">
        <div class="panel report-metric">
            <span>Food sales</span>
            <strong>&euro;{{ number_format($foodSales, 2, ',', '.') }}</strong>
        </div>
        <div class="panel report-metric">
            <span>Drink sales</span>
            <strong>&euro;{{ number_format($drinkSales, 2, ',', '.') }}</strong>
        </div>
        <div class="panel report-metric report-metric--total">
            <span>Grand total</span>
            <strong>&euro;{{ number_format($grandTotal, 2, ',', '.') }}</strong>
        </div>
        <div class="panel report-metric">
            <span>Confirmed orders</span>
            <strong>{{ $orderCount }}</strong>
        </div>
        <div class="panel report-metric">
            <span>Drinks sold</span>
            <strong>{{ $soldDrinkQuantity }}</strong>
        </div>
    </section>

    <section class="panel report-orders-panel">
        <div class="section-heading-admin report-orders-heading">
            <div>
                <h2 class="section-title">Orders in range</h2>
                <p class="muted"><time datetime="{{ $from }}">{{ \Illuminate\Support\Carbon::parse($from)->format('d M Y') }}</time> to <time datetime="{{ $to }}">{{ \Illuminate\Support\Carbon::parse($to)->format('d M Y') }}</time></p>
            </div>
            <span class="badge">{{ $orderCount }} {{ \Illuminate\Support\Str::plural('order', $orderCount) }}</span>
        </div>
        <div class="table-wrap">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Confirmed</th>
                        <th>Status</th>
                        <th>Food</th>
                        <th>Drinks</th>
                        <th>Grand total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td><strong>#{{ $order->order_number }}</strong></td>
                            <td>{{ $order->confirmed_at?->format('d M Y, H:i') }}</td>
                            <td><span class="report-status report-status--{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                            <td>&euro;{{ number_format((float) $order->food_total, 2, ',', '.') }}</td>
                            <td>&euro;{{ number_format((float) $order->drinks_total, 2, ',', '.') }}</td>
                            <td><strong>&euro;{{ number_format((float) $order->grand_total, 2, ',', '.') }}</strong></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="report-table-empty">No confirmed orders were found for this date range.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
