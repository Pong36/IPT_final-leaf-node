<!DOCTYPE html>
<html>
<head>
    <title>Sales Report</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <h1 style="color: #10b981;">Sales Report</h1>
    <p>Period: {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}</p>
    <p>Generated on {{ $generatedDate }}</p>

    <h2>Top Selling Plants</h2>
    @if($topPlants->count() > 0)
        <ul>
            @foreach($topPlants as $plant)
                <li>{{ $plant->name }} ({{ $plant->total_quantity }} sold, ${{ number_format($plant->total_revenue, 2) }})</li>
            @endforeach
        </ul>
    @else
        <p>No sales data.</p>
    @endif

    <h2>Total Revenue</h2>
    <p style="font-size: 24px; font-weight: bold; color: #059669;">${{ number_format($totalRevenue, 2) }}</p>

    <p>Keep up the great sales!</p>
</body>
</html>

