<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(): View
    {
        $wishlist = session()->get('wishlist', []);
        $products = [];

        if (!empty($wishlist)) {
            $products = Product::whereIn('id', $wishlist)
                ->with(['images', 'category'])
                ->get();
        }

        return view('wishlist.index', compact('products'));
    }

    public function add(Product $product): RedirectResponse
    {
        $wishlist = session()->get('wishlist', []);

        if (!in_array($product->id, $wishlist)) {
            $wishlist[] = $product->id;
            session()->put('wishlist', $wishlist);
        }

        return back()->with('success', 'Produit ajouté à la wishlist.');
    }

    public function remove($id): RedirectResponse
    {
        $wishlist = session()->get('wishlist', []);

        $wishlist = array_filter($wishlist, fn($itemId) => (int) $itemId !== (int) $id);
        session()->put('wishlist', array_values($wishlist));

        return back()->with('success', 'Produit retiré de la wishlist.');
    }
}
