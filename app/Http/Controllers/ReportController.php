<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\InventoryReportMail;
use App\Mail\SalesReportMail;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view reports');
    }

    public function index()
    {
        // Quick stats for dashboard
        $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('total_amount');
        $totalOrders = Order::count();
        $totalPlants = Plant::count();

        $lowStockPlants = Plant::lowStock()->count();
        $outOfStockPlants = Plant::where('stock_quantity', 0)->count();

        // Recent orders
        $recentOrders = Order::with('user')
            ->latest()
            ->limit(5)
            ->get();

        return view('reports.index', compact(
            'totalRevenue',
            'totalOrders',
            'totalPlants',
            'lowStockPlants',
            'outOfStockPlants',
            'recentOrders'
        ));
    }

    public function salesReport(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth());
        $endDate = $request->get('end_date', now());

        // Complex Query: Sales by month with totals
        $salesByMonth = Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', '!=', 'cancelled')
            ->select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('COUNT(*) as order_count'),
                DB::raw('SUM(total_amount) as total_revenue')
            )
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->get();

        // Complex Query: Top selling plants
        $topPlants = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('plants', 'order_items.plant_id', '=', 'plants.id')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->where('orders.status', '!=', 'cancelled')
            ->select(
                'plants.id',
                'plants.name',
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->groupBy('plants.id', 'plants.name')
            ->orderBy('total_quantity', 'desc')
            ->limit(10)
            ->get();

        // Complex Query: Sales by difficulty level
        $salesByDifficulty = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('plants', 'order_items.plant_id', '=', 'plants.id')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->where('orders.status', '!=', 'cancelled')
            ->select(
                'plants.difficulty_level',
                DB::raw('COUNT(DISTINCT orders.id) as order_count'),
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->groupBy('plants.difficulty_level')
            ->get();

        return view('reports.sales', compact(
            'salesByMonth',
            'topPlants',
            'salesByDifficulty',
            'startDate',
            'endDate'
        ));
    }

    public function sendSalesEmail(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth());
        $endDate = $request->get('end_date', now());

        $topPlants = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('plants', 'order_items.plant_id', '=', 'plants.id')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->where('orders.status', '!=', 'cancelled')
            ->select(
                'plants.name',
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->groupBy('plants.id', 'plants.name')
            ->orderBy('total_quantity', 'desc')
            ->limit(10)
            ->get();

        $totalRevenue = Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');

        Mail::to(auth()->user()->email)->send(new SalesReportMail($topPlants, $totalRevenue, $startDate, $endDate));

        return back()->with('success', 'Sales report sent to your email!');
    }

    public function inventoryReport()
    {
        // Complex Query: Inventory status by category
        $inventoryByLight = Plant::select(
            'light_level',
            DB::raw('COUNT(*) as total_plants'),
            DB::raw('SUM(stock_quantity) as total_stock'),
            DB::raw('SUM(CASE WHEN stock_quantity = 0 THEN 1 ELSE 0 END) as out_of_stock'),
            DB::raw('SUM(CASE WHEN stock_quantity <= 5 AND stock_quantity > 0 THEN 1 ELSE 0 END) as low_stock')
        )
        ->groupBy('light_level')
        ->get();

        $lowStockPlants = Plant::lowStock()->get();
        $outOfStockPlants = Plant::where('stock_quantity', 0)->get();

        // Complex Query: Most popular plants (all time)
        $popularPlants = OrderItem::join('plants', 'order_items.plant_id', '=', 'plants.id')
            ->select(
                'plants.id',
                'plants.name',
                'plants.stock_quantity',
                DB::raw('SUM(order_items.quantity) as total_sold')
            )
            ->groupBy('plants.id', 'plants.name', 'plants.stock_quantity')
            ->orderBy('total_sold', 'desc')
            ->limit(15)
            ->get();

        return view('reports.inventory', compact(
            'inventoryByLight',
            'lowStockPlants',
            'outOfStockPlants',
            'popularPlants'
        ));
    }

    public function sendInventoryEmail()
    {
        $lowStockPlants = Plant::lowStock()->get();
        $outOfStockPlants = Plant::where('stock_quantity', 0)->get();

Mail::to(auth()->user()->email)->send(new InventoryReportMail($lowStockPlants, $outOfStockPlants));

        return back()->with('success', 'Inventory report sent to your email!');
    }

    public function downloadInventoryPDF()
    {
        $lowStockPlants = Plant::lowStock()->get();
        $outOfStockPlants = Plant::where('stock_quantity', 0)->get();

        $pdf = PDF::loadView('pdf.inventory-report', [
            'lowStockPlants' => $lowStockPlants,
            'outOfStockPlants' => $outOfStockPlants,
            'generatedDate' => now()->format('Y-m-d H:i:s')
        ]);

        return $pdf->download('inventory-report-' . now()->format('Y-m-d') . '.pdf');
    }

    public function downloadSalesPDF(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth());
        $endDate = $request->get('end_date', now());

        $topPlants = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('plants', 'order_items.plant_id', '=', 'plants.id')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->where('orders.status', '!=', 'cancelled')
            ->select(
                'plants.name',
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->groupBy('plants.id', 'plants.name')
            ->orderBy('total_quantity', 'desc')
            ->limit(10)
            ->get();

        $totalRevenue = Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');

        $pdf = PDF::loadView('pdf.sales-report', [
            'topPlants' => $topPlants,
            'totalRevenue' => $totalRevenue,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'generatedDate' => now()->format('Y-m-d H:i:s')
        ]);

        return $pdf->download('sales-report-' . now()->format('Y-m-d') . '.pdf');
    }
}
