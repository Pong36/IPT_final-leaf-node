<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $plants = Plant::whereIn('id', array_keys($cart))->get();

        $total = 0;
        $cartItems = [];

        foreach ($plants as $plant) {
            $quantity = $cart[$plant->id];
            $subtotal = $plant->price * $quantity;
            $total += $subtotal;

            $cartItems[] = [
                'plant' => $plant,
                'quantity' => $quantity,
                'subtotal' => $subtotal
            ];
        }

        return view('cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request, Plant $plant)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $plant->stock_quantity
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$plant->id])) {
            $cart[$plant->id] += $request->quantity;
        } else {
            $cart[$plant->id] = $request->quantity;
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Plant added to cart successfully!');
    }

    public function update(Request $request)
    {
        $request->validate([
            'quantities' => 'required|array',
            'quantities.*' => 'required|integer|min:1'
        ]);

        $cart = session()->get('cart', []);

        foreach ($request->quantities as $plantId => $quantity) {
            if (isset($cart[$plantId])) {
                $plant = Plant::find($plantId);
                if ($plant && $quantity <= $plant->stock_quantity) {
                    $cart[$plantId] = $quantity;
                }
            }
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Cart updated successfully!');
    }

    public function remove($plantId)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$plantId])) {
            unset($cart[$plantId]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Item removed from cart.');
    }

    public function clear()
    {
        session()->forget('cart');

        return redirect()->route('cart.index')
            ->with('success', 'Cart cleared successfully.');
    }
}
