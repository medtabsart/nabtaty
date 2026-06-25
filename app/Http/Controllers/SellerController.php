<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SellerController extends Controller
{
    public function dashboard(): View
    {
        $userId = auth()->id();

        $stats = [
            'total_products' => Product::where('user_id', $userId)->count(),
            'active_products' => Product::where('user_id', $userId)->where('status', 'active')->count(),
            'total_orders' => Order::whereHas('details.product', fn($q) => $q->where('user_id', $userId))->count(),
        ];

        $recentProducts = Product::where('user_id', $userId)
            ->with('category')
            ->latest()
            ->limit(5)
            ->get();

        return view('seller.dashboard', compact('stats', 'recentProducts'));
    }

    public function products(): View
    {
        $products = Product::where('user_id', auth()->id())
            ->with(['category', 'images'])
            ->latest()
            ->paginate(10);

        return view('seller.products', compact('products'));
    }

    public function createProduct(): View
    {
        $categories = Category::all();
        return view('seller.products-create', compact('categories'));
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'max:2048'],
        ]);

        $product = Product::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'status' => 'pending',
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_primary' => $index === 0,
                ]);
            }
        }

        return redirect()->route('seller.products')
            ->with('success', 'Produit créé avec succès. En attente d\'approbation.');
    }

    public function editProduct(Product $product): View
    {
        $this->authorizeSellerProduct($product);

        $product->load('images');
        $categories = Category::all();

        return view('seller.products-edit', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        $this->authorizeSellerProduct($product);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'max:2048'],
        ]);

        $product->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_primary' => $index === 0 && $product->images->isEmpty(),
                ]);
            }
        }

        return redirect()->route('seller.products')
            ->with('success', 'Produit mis à jour avec succès.');
    }

    public function destroyProduct(Product $product): RedirectResponse
    {
        $this->authorizeSellerProduct($product);

        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $product->delete();

        return back()->with('success', 'Produit supprimé avec succès.');
    }

    public function deleteProductImage(ProductImage $image): RedirectResponse
    {
        if ($image->product->user_id !== auth()->id()) {
            abort(403);
        }

        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return back()->with('success', 'Image supprimée.');
    }

    public function orders(): View
    {
        $orders = Order::whereHas('details.product', fn($q) => $q->where('user_id', auth()->id()))
            ->with(['details.product', 'user'])
            ->latest()
            ->paginate(20);

        return view('seller.orders', compact('orders'));
    }

    private function authorizeSellerProduct(Product $product): void
    {
        if ($product->user_id !== auth()->id()) {
            abort(403, 'Vous n\'êtes pas autorisé à modifier ce produit.');
        }
    }
}
