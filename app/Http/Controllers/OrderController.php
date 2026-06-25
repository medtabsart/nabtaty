<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout(Request $request): RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Votre panier est vide.');
        }

        $productIds = array_keys($cart);
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        $request->validate([
            'shipping_address' => ['required', 'string', 'max:500'],
            'shipping_city' => ['required', 'string', 'max:100'],
            'shipping_phone' => ['required', 'string', 'max:20'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $order = DB::transaction(function () use ($cart, $products, $request) {
                $total = 0;
                $details = [];

                foreach ($cart as $id => $item) {
                    $product = $products[$id] ?? null;

                    if (!$product || $product->stock < $item['quantity']) {
                        throw new \Exception("Stock insuffisant pour : {$product?->name}");
                    }

                    $subtotal = $product->price * $item['quantity'];
                    $total += $subtotal;

                    $details[] = [
                        'product_id' => $product->id,
                        'quantity' => $item['quantity'],
                        'price' => $product->price,
                        'subtotal' => $subtotal,
                    ];
                }

                $order = Order::create([
                    'user_id' => auth()->id(),
                    'status' => 'pending',
                    'total' => $total,
                    'shipping_address' => $request->shipping_address,
                    'shipping_city' => $request->shipping_city,
                    'shipping_phone' => $request->shipping_phone,
                    'notes' => $request->notes,
                ]);

                foreach ($details as $detail) {
                    $detail['order_id'] = $order->id;
                    OrderDetail::create($detail);

                    $product = $products[$detail['product_id']];
                    $product->decrement('stock', $detail['quantity']);
                }

                return $order;
            });

            session()->forget('cart');

            return redirect()->route('client.order.show', $order->id)
                ->with('success', 'Commande passée avec succès.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
