<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Sales report {{ $from }} to {{ $to }}</title>
    <style>
        * { box-sizing: border-box; }
        body { color: #1d1715; font-family: DejaVu Sans, sans-serif; font-size: 10px; }
        h1, h2, p { margin: 0; }
        .header { border-bottom: 2px solid #e3262e; margin-bottom: 22px; padding-bottom: 12px; }
        .eyebrow { color: #e3262e; font-size: 9px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; }
        h1 { font-size: 22px; margin: 5px 0; }
        .period { color: #685f5a; }
        .metrics { margin: 0 -5px 20px; width: 100%; }
        .metric { background: #f7f4f2; border: 1px solid #e1d9d5; padding: 11px; width: 20%; }
        .metric-label { color: #685f5a; display: block; font-size: 9px; margin-bottom: 5px; }
        .metric-value { font-size: 14px; font-weight: 700; }
        .metric-total { background: #fdf0f1; border-color: #e3262e; }
        h2 { font-size: 14px; margin-bottom: 10px; }
        table { border-collapse: collapse; width: 100%; }
        th { background: #211a17; color: #fff; font-size: 9px; letter-spacing: .4px; text-align: left; text-transform: uppercase; }
        th, td { border: 1px solid #ded7d3; padding: 9px 8px; }
        td { vertical-align: middle; }
        tr:nth-child(even) td { background: #faf8f7; }
        .amount { text-align: right; }
        .empty { color: #685f5a; padding: 20px; text-align: center; }
        .footer { color: #685f5a; font-size: 8px; margin-top: 18px; text-align: right; }
    </style>
</head>
<body>
    <header class="header">
        <p class="eyebrow">Ciao Broo</p>
        <h1>Sales report</h1>
        <p class="period">Reporting period: {{ \Illuminate\Support\Carbon::parse($from)->format('d M Y') }} to {{ \Illuminate\Support\Carbon::parse($to)->format('d M Y') }}</p>
    </header>

    <table class="metrics">
        <tr>
            <td class="metric"><span class="metric-label">Food sales</span><span class="metric-value">&euro;{{ number_format($foodSales, 2, ',', '.') }}</span></td>
            <td class="metric"><span class="metric-label">Drink sales</span><span class="metric-value">&euro;{{ number_format($drinkSales, 2, ',', '.') }}</span></td>
            <td class="metric metric-total"><span class="metric-label">Grand total</span><span class="metric-value">&euro;{{ number_format($grandTotal, 2, ',', '.') }}</span></td>
            <td class="metric"><span class="metric-label">Confirmed orders</span><span class="metric-value">{{ $orderCount }}</span></td>
            <td class="metric"><span class="metric-label">Drinks sold</span><span class="metric-value">{{ $soldDrinkQuantity }}</span></td>
        </tr>
    </table>

    <h2>Orders in range</h2>
    <table>
        <thead>
            <tr>
                <th>Order</th>
                <th>Confirmed</th>
                <th>Status</th>
                <th class="amount">Food</th>
                <th class="amount">Drinks</th>
                <th class="amount">Grand total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>#{{ $order->order_number }}</td>
                    <td>{{ $order->confirmed_at?->format('d M Y, H:i') }}</td>
                    <td>{{ ucfirst($order->status) }}</td>
                    <td class="amount">&euro;{{ number_format((float) $order->food_total, 2, ',', '.') }}</td>
                    <td class="amount">&euro;{{ number_format((float) $order->drinks_total, 2, ',', '.') }}</td>
                    <td class="amount">&euro;{{ number_format((float) $order->grand_total, 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">No confirmed orders were found for this date range.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="footer">Generated {{ now()->format('d M Y, H:i') }}</p>
</body>
</html>
