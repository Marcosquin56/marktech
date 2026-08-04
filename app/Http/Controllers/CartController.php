<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Cart $cart): View
    {
        return view('cart.index', [
            'items' => $cart->items(),
            'total' => $cart->total(),
        ]);
    }

    public function store(Request $request, Cart $cart, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $cart->add($product->id, $data['quantity'] ?? 1);

        return back()->with('status', "\"{$product->name}\" se agregó al carrito.");
    }

    public function update(Request $request, Cart $cart, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        $cart->update($product->id, $data['quantity']);

        return back()->with('status', 'Carrito actualizado.');
    }

    public function destroy(Cart $cart, Product $product): RedirectResponse
    {
        $cart->remove($product->id);

        return back()->with('status', 'Producto eliminado del carrito.');
    }
}
