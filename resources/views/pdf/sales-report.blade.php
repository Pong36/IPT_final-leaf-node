<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Report</title>
    <style>
        body { font-family: Arial, sans-serif; color: #1f2937; }
        .header { margin-bottom: 24px; text-align: center; }
        .header h1 { color: #166534; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 18px; }
        th, td { border: 1px solid #d1d5db; padding: 8px; text-align: left; }
        th { background: #166534; color: #fff; }
        .summary { margin: 20px 0; padding: 16px; background: #f0fdf4; border: 1px solid #bbf7d0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Leaf & Node Sales Report</h1>
        <p>Period: {{ \Illuminate\Support\Carbon::parse($startDate)->format('M d, Y') }} to {{ \Illuminate\Support\Carbon::parse($endDate)->format('M d, Y') }}</p>
        <p>Generated: {{ $generatedDate }}</p>
    </div>

    <div class="summary">
        <strong>Total Revenue:</strong> ${{ number_format($totalRevenue, 2) }}
    </div>

    <h2>Top Selling Plants</h2>
    <table>
        <thead>
            <tr>
                <th>Plant</th>
                <th>Quantity Sold</th>
                <th>Revenue</th>
            </tr>
        </thead>
        <tbody>
            @forelse($topPlants as $plant)
                <tr>
                    <td>{{ $plant->name }}</td>
                    <td>{{ $plant->total_quantity }}</td>
                    <td>${{ number_format($plant->total_revenue, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No sales records found for this date range.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
