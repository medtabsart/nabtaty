@extends('layouts.app')

@section('title', 'Produits - NABTATY')

@section('content')
<div class="bg-gray-50 py-16">
    <div class="container mx-auto px-4">
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-800 mb-4">Tous les Produits</h1>
            <p class="text-gray-600">Découvrez les meilleurs produits agricoles sur Nabtaty.</p>
        </div>

        <div class="flex flex-col md:flex-row gap-8">
            <!-- Sidebar / Filtres -->
            <div class="w-full md:w-1/4">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="font-bold text-lg mb-4">Catégories</h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('products.index') }}" class="text-[#2e7d32] hover:underline {{ !request('category') ? 'font-bold' : '' }}">
                                Toutes les catégories
                            </a>
                        </li>
                        @foreach($categories as $category)
                        <li>
                            <a href="{{ route('products.index', ['category' => $category->id]) }}" class="text-gray-600 hover:text-[#2e7d32] {{ request('category') == $category->id ? 'font-bold text-[#2e7d32]' : '' }}">
                                {{ $category->name }} ({{ $category->products_count ?? 0 }})
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Grille de Produits -->
            <div class="w-full md:w-3/4">
                @if($products->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($products as $product)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden card-hover">
                        @php
                            $imagePath = $product->main_image ?? 'default-product.jpg';
                        @endphp
                        <img src="{{ asset('storage/' . $imagePath) }}" 
                             alt="{{ $product->name }}" class="w-full h-48 object-cover">
                        <div class="p-4">
                            <h3 class="font-semibold text-lg mb-2 line-clamp-1">{{ $product->name }}</h3>
                            <p class="text-gray-500 text-sm mb-2">{{ $product->category->name ?? 'Non catégorisé' }}</p>
                            <div class="flex justify-between items-center">
                                <span class="text-[#2e7d32] font-bold text-xl">{{ number_format((float)($product->price ?? 0), 2) }} MAD</span>
                                <a href="{{ route('products.show', $product->id) }}" class="text-[#2e7d32] hover:underline">
                                    Détails <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $products->appends(request()->query())->links() }}
                </div>
                @else
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <i class="fas fa-box-open text-6xl text-gray-400 mb-4"></i>
                    <p class="text-gray-500 text-xl">Aucun produit trouvé dans cette catégorie.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
