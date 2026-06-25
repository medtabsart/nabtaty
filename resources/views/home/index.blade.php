@extends('layouts.app')

@section('title', 'NABTATY - Marketplace Agricole Maroc')

@section('content')
{{-- Hero Section --}}
<div class="relative bg-gradient-to-r from-[#1b5e20] to-[#2e7d32] text-white">
    <div class="container mx-auto px-4 py-20">
        <div class="max-w-2xl">
            <h1 class="text-5xl font-bold mb-4">Votre Marketplace Agricole au Maroc</h1>
            <p class="text-xl mb-8">Achetez, vendez, trouvez des emplois et formez-vous dans l'agriculture moderne.</p>
            <div class="flex space-x-4">
                <a href="{{ route('products.index') }}" class="bg-white text-[#2e7d32] px-8 py-3 rounded-lg font-semibold hover:bg-gray-100">
                    Explorer les Produits
                </a>
                <a href="{{ route('register') }}" class="border-2 border-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-[#2e7d32]">
                    Devenir Vendeur
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Categories Section --}}
<div class="container mx-auto px-4 py-16">
    <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-gray-800 mb-4">Catégories Populaires</h2>
        <p class="text-gray-600">Découvrez nos produits par catégorie</p>
    </div>
    
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        @foreach($categories as $category)
        <a href="{{ route('products.index', ['category' => $category->id]) }}" 
           class="bg-white rounded-lg shadow-md p-6 text-center card-hover">
            <i class="fas fa-seedling text-4xl text-[#2e7d32] mb-3"></i>
            <h3 class="font-semibold text-gray-800">{{ $category->name }}</h3>
        </a>
        @endforeach
    </div>
</div>

{{-- Featured Products --}}
<div class="bg-gray-50 py-16">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">Produits en Vedette</h2>
            <a href="{{ route('products.index') }}" class="text-[#2e7d32] hover:underline">Voir tout →</a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            @foreach($featuredProducts as $product)
            <div class="bg-white rounded-lg shadow-md overflow-hidden card-hover">
                <img src="{{ asset('storage/' . ($product->main_image ?? 'default-product.jpg')) }}" 
                     alt="{{ $product->name }}" class="w-full h-48 object-cover">
                <div class="p-4">
                                    <h3 class="font-semibold text-lg mb-2">{{ $product->name }}</h3>
                    <p class="text-gray-600 text-sm mb-2">{{ Str::limit($product->description ?? '', 80) }}</p>
                    <div class="flex justify-between items-center">
                        <span class="text-[#2e7d32] font-bold text-xl">{{ number_format($product->price, 2) }} MAD</span>
                        <a href="{{ route('products.show', $product->id) }}" class="bg-[#2e7d32] text-white px-4 py-2 rounded hover:bg-[#1b5e20]">
                            Voir
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Features --}}
<div class="container mx-auto px-4 py-16">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="text-center">
            <div class="w-20 h-20 bg-[#e8f5e9] rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-truck text-3xl text-[#2e7d32]"></i>
            </div>
            <h3 class="text-xl font-semibold mb-2">Livraison Rapide</h3>
            <p class="text-gray-600">Livraison dans tout le Maroc</p>
        </div>
        <div class="text-center">
            <div class="w-20 h-20 bg-[#e8f5e9] rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-shield-alt text-3xl text-[#2e7d32]"></i>
            </div>
            <h3 class="text-xl font-semibold mb-2">Paiement Sécurisé</h3>
            <p class="text-gray-600">Transactions 100% sécurisées</p>
        </div>
        <div class="text-center">
            <div class="w-20 h-20 bg-[#e8f5e9] rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-headset text-3xl text-[#2e7d32]"></i>
            </div>
            <h3 class="text-xl font-semibold mb-2">Support 24/7</h3>
            <p class="text-gray-600">Assistance disponible en permanence</p>
        </div>
    </div>
</div>
@endsection