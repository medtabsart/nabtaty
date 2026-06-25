{{-- resources/views/products/show.blade.php --}}
@extends('layouts.app')

@section('title', $product->name . ' - NABTATY')

@section('content')
<div class="container mx-auto px-4">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-6">
            {{-- Product Images --}}
            <div>
                <div class="bg-gray-100 rounded-lg overflow-hidden mb-4">
                    <img src="{{ asset('storage/' . e($product->main_image ?? 'default-product.jpg')) }}"
                         alt="{{ e($product->name) }}" id="mainImage" class="w-full h-96 object-cover">
                </div>
                @if($product->images->count() > 1)
                <div class="flex gap-2 overflow-x-auto">
                    @foreach($product->images as $image)
                    <img src="{{ asset('storage/' . e($image->image_path)) }}"
                         alt="Aperçu"
                         class="w-20 h-20 object-cover rounded cursor-pointer hover:opacity-75"
                         onclick="document.getElementById('mainImage').src = this.src">
                    @endforeach
                </div>
                @endif
            </div>
            
            {{-- Product Info --}}
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $product->name }}</h1>
                <p class="text-gray-500 mb-4">
                    <i class="fas fa-store"></i> Vendu par: {{ $product->seller->name ?? 'Vendeur' }}
                </p>
                
                <div class="text-3xl font-bold text-[#2e7d32] mb-4">
                    {{ number_format($product->price, 2) }} MAD
                </div>
                
                <div class="mb-4">
                    @if($product->stock > 0)
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                            <i class="fas fa-check-circle"></i> En stock ({{ $product->stock }} unités)
                        </span>
                    @else
                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                            <i class="fas fa-times-circle"></i> Rupture de stock
                        </span>
                    @endif
                </div>
                
                <div class="prose max-w-none mb-6">
                    <h3 class="font-semibold text-lg mb-2">Description</h3>
                    <p class="text-gray-600">{{ $product->description ?? 'Aucune description disponible.' }}</p>
                </div>
                
                @auth
                    @if(Auth::user()->isClient() && $product->stock > 0)
                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex gap-4">
                        @csrf
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" 
                               class="w-20 border rounded-lg px-3 py-2 text-center">
                        <button type="submit" class="btn-primary flex-1">
                            <i class="fas fa-shopping-cart"></i> Ajouter au panier
                        </button>
                    </form>
                    
                    <form action="{{ route('wishlist.add', $product->id) }}" method="POST" class="mt-2">
                        @csrf
                        <button type="submit" class="btn-outline w-full">
                            <i class="fas fa-heart"></i> Ajouter à la wishlist
                        </button>
                    </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn-primary block text-center">
                        Connectez-vous pour acheter
                    </a>
                @endauth
            </div>
        </div>
    </div>
    
    {{-- Related Products --}}
    @if($relatedProducts->count() > 0)
    <div class="mt-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Produits similaires</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            @foreach($relatedProducts as $related)
            <div class="bg-white rounded-lg shadow-md overflow-hidden card-hover">
                <img src="{{ asset('storage/' . ($related->main_image ?? 'default-product.jpg')) }}" 
                     alt="{{ $related->name }}" class="w-full h-40 object-cover">
                <div class="p-4">
                    <h3 class="font-semibold">{{ $related->name }}</h3>
                    <p class="text-[#2e7d32] font-bold">{{ number_format($related->price, 2) }} MAD</p>
                    <a href="{{ route('products.show', $related->id) }}" class="text-sm text-[#2e7d32] hover:underline">
                        Voir détails →
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
    function changeImage(src) {
        document.getElementById('mainImage').src = src;
    }
</script>
@endpush
@endsection