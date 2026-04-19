<!DOCTYPE html>
<html>
<head>
    <title>Inventory Report</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <h1 style="color: #10b981;">Inventory Report</h1>
    <p>Generated on {{ $generatedDate }}</p>

    <h2>Low Stock Plants</h2>
    @if($lowStockPlants->count() > 0)
        <ul>
            @foreach($lowStockPlants as $plant)
                <li>{{ $plant->name }} ({{ $plant->stock_quantity }} left)</li>
            @endforeach
        </ul>
    @else
        <p>No low stock plants.</p>
    @endif

    <h2>Out of Stock</h2>
    @if($outOfStockPlants->count() > 0)
        <ul>
            @foreach($outOfStockPlants as $plant)
                <li>{{ $plant->name }}</li>
            @endforeach
        </ul>
    @else
        <p>No out of stock plants.</p>
    @endif

    <p><strong>Please restock urgently!</strong></p>
</body>
</html>

