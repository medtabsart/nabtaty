<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = session()->get('cart', []);

        $products = [];
        $total = 0;

        if (!empty($cart)) {
            $productIds = array_keys($cart);
            $products = Product::whereIn('id', $productIds)
                ->with('images')
                ->get()
                ->keyBy('id');

            foreach ($cart as $id => $details) {
                if (isset($products[$id])) {
                    $total += $products[$id]->price * $details['quantity'];
                }
            }
        }

        return view('cart.index', compact('cart', 'products', 'total'));
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        $request->validate([
            'quantity' => ['integer', 'min:1', 'max:' . ($product->stock ?: 999)],
        ]);

        $quantity = $request->integer('quantity', 1);
        $cart = session()->get('cart', []);

        $currentQty = $cart[$product->id]['quantity'] ?? 0;
        $newQty = min($currentQty + $quantity, $product->stock);

        $cart[$product->id] = [
            'quantity' => $newQty,
        ];

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Produit ajouté au panier.');
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $request->integer('quantity');
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Panier mis à jour.');
    }

    public function remove($id): RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Produit retiré du panier.');
    }
}
