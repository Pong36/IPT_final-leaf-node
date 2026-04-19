<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Plant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $orders = Order::with(['user', 'items.plant'])->latest()->paginate(20);
        } else {
            $orders = $user->orders()->with('items.plant')->latest()->paginate(20);
        }

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);

        $order->load(['items.plant', 'user']);

        return view('orders.show', compact('order'));
    }

    public function create()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $plantIds = array_map('intval', array_keys($cart));
        $plants = Plant::whereIn('id', $plantIds)->get();

        $total = 0;
        foreach ($plants as $plant) {
            $total += $plant->price * $cart[$plant->id];
        }

        return view('orders.create', compact('plants', 'cart', 'total'));
    }

    public function store(OrderRequest $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        DB::transaction(function () use ($request, $cart) {
            $plantIds = array_map('intval', array_keys($cart));
            $plants = Plant::whereIn('id', $plantIds)->lockForUpdate()->get();

            $total = 0;
            $orderItems = [];

            foreach ($plants as $plant) {
                $quantity = $cart[$plant->id];

                if ($plant->stock_quantity < $quantity) {
                    throw new \Exception("Insufficient stock for {$plant->name}");
                }

                $subtotal = $plant->price * $quantity;
                $total += $subtotal;

                $orderItems[] = [
                    'plant_id' => $plant->id,
                    'quantity' => $quantity,
                    'unit_price' => $plant->price,
                    'subtotal' => $subtotal,
                ];

                $plant->stock_quantity -= $quantity;
                $plant->save();
            }

            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => Order::generateOrderNumber(),
                'total_amount' => $total,
                'status' => 'pending',
                'shipping_address' => $request->shipping_address,
                'shipping_city' => $request->shipping_city,
                'shipping_state' => $request->shipping_state,
                'shipping_zip' => $request->shipping_zip,
                'shipping_phone' => $request->shipping_phone,
                'notes' => $request->notes,
            ]);

            foreach ($orderItems as $item) {
                $item['order_id'] = $order->id;
                OrderItem::create($item);
            }
        });

        session()->forget('cart');

        return redirect()->route('orders.index')
            ->with('success', 'Order placed successfully!');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $this->authorize('manageStatus', $order);

        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $order->update($validated);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order status updated.');
    }
}

