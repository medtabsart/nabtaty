{{-- resources/views/home.blade.php --}}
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
                <a href="{{ route('products.index') }}" class="bg-white text-[#2e7d32] px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                    Explorer les Produits
                </a>
                <a href="{{ route('register') }}" class="border-2 border-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-[#2e7d32] transition">
                    Devenir Vendeur
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Statistics Section --}}
<div class="bg-white shadow-md -mt-8 relative z-10 rounded-lg mx-4 md:mx-auto max-w-5xl">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-6">
        <div class="text-center">
            <div class="text-3xl font-bold text-[#2e7d32]">{{ $stats['total_products'] ?? 0 }}</div>
            <p class="text-gray-600 text-sm">Produits</p>
        </div>
        <div class="text-center">
            <div class="text-3xl font-bold text-[#2e7d32]">{{ $stats['total_jobs'] ?? 0 }}</div>
            <p class="text-gray-600 text-sm">Offres d'emploi</p>
        </div>
        <div class="text-center">
            <div class="text-3xl font-bold text-[#2e7d32]">{{ $stats['total_trainings'] ?? 0 }}</div>
            <p class="text-gray-600 text-sm">Formations</p>
        </div>
        <div class="text-center">
            <div class="text-3xl font-bold text-[#2e7d32]">{{ $stats['total_sellers'] ?? 0 }}</div>
            <p class="text-gray-600 text-sm">Vendeurs</p>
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
        @forelse($categories as $category)
        <a href="{{ route('products.index', ['category' => $category->id]) }}" 
           class="bg-white rounded-lg shadow-md p-6 text-center card-hover hover:shadow-xl transition">
            <i class="fas fa-seedling text-4xl text-[#2e7d32] mb-3"></i>
            <h3 class="font-semibold text-gray-800">{{ $category->name }}</h3>
            <p class="text-sm text-gray-500 mt-1">{{ $category->products_count ?? 0 }} produits</p>
        </a>
        @empty
        <div class="col-span-4 text-center py-8">
            <p class="text-gray-500">Aucune catégorie disponible</p>
        </div>
        @endforelse
    </div>
</div>

{{-- Featured Products --}}
<div class="bg-gray-50 py-16">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">Produits en Vedette</h2>
            <a href="{{ route('products.index') }}" class="text-[#2e7d32] hover:underline flex items-center">
                Voir tout <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        @if($featuredProducts->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            @foreach($featuredProducts as $product)
            <div class="bg-white rounded-lg shadow-md overflow-hidden card-hover">
                <img src="{{ asset('storage/' . ($product->main_image ?? 'default-product.jpg')) }}" 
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
        @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <i class="fas fa-box-open text-6xl text-gray-400 mb-4"></i>
            <p class="text-gray-500">Aucun produit disponible pour le moment.</p>
        </div>
        @endif
    </div>
</div>

{{-- Recent Jobs --}}
<div class="container mx-auto px-4 py-16">
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Offres d'Emploi Récentes</h2>
        <a href="{{ route('jobs.index') }}" class="text-[#2e7d32] hover:underline flex items-center">
            Voir tout <i class="fas fa-arrow-right ml-2"></i>
        </a>
    </div>
    
    @if($recentJobs->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($recentJobs as $job)
        <div class="bg-white rounded-lg shadow-md p-6 card-hover">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="font-bold text-xl mb-2">{{ $job->title }}</h3>
                    <p class="text-gray-600 mb-2">
                        <i class="fas fa-map-marker-alt"></i> {{ $job->location ?? 'Lieu non spécifié' }}
                    </p>
                    <p class="text-gray-600 mb-2">
                        <i class="fas fa-money-bill"></i> {{ number_format((float)($job->salary ?? 0), 2) }} MAD
                    </p>
                    <p class="text-gray-500 text-sm">
                        <i class="fas fa-user"></i> Publié par: {{ $job->creator->name ?? 'Utilisateur inconnu' }}
                    </p>
                </div>
                <a href="{{ route('jobs.index') }}" class="btn-outline text-sm">
                    Postuler
                </a>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="bg-white rounded-lg shadow-md p-12 text-center">
        <i class="fas fa-briefcase text-6xl text-gray-400 mb-4"></i>
        <p class="text-gray-500">Aucune offre d'emploi disponible.</p>
    </div>
    @endif
</div>

{{-- Trainings Section --}}
<div class="bg-gray-50 py-16">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">Formations Agricoles</h2>
            <a href="{{ route('trainings.index') }}" class="text-[#2e7d32] hover:underline flex items-center">
                Voir tout <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        @if($recentTrainings->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            @foreach($recentTrainings as $training)
            <div class="bg-white rounded-lg shadow-md overflow-hidden card-hover">
                <div class="relative h-48 bg-gray-800 flex items-center justify-center">
                    <i class="fas fa-play-circle text-white text-5xl opacity-80"></i>
                    <div class="absolute inset-0 bg-black bg-opacity-30"></div>
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-lg mb-2 line-clamp-1">{{ $training->titre ?? 'Sans titre' }}</h3>
                    <p class="text-gray-500 text-sm mb-3">
                        <i class="fas fa-user"></i> {{ $training->creator->name ?? 'Utilisateur inconnu' }}
                    </p>
                    <a href="{{ route('trainings.watch', $training->id) }}" class="btn-primary block text-center text-sm">
                        Regarder la vidéo
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <i class="fas fa-video text-6xl text-gray-400 mb-4"></i>
            <p class="text-gray-500">Aucune formation disponible.</p>
        </div>
        @endif
    </div>
</div>

{{-- Call to Action --}}
<div class="bg-[#2e7d32] text-white py-16">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-4">Prêt à Développer Votre Activité Agricole ?</h2>
        <p class="text-xl mb-8">Rejoignez des milliers d'agriculteurs et vendeurs sur NABTATY</p>
        <div class="flex justify-center space-x-4">
            <a href="{{ route('register') }}" class="bg-white text-[#2e7d32] px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                Créer un compte gratuit
            </a>
            <a href="{{ route('products.index') }}" class="border-2 border-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-[#2e7d32] transition">
                Explorer les produits
            </a>
        </div>
    </div>
</div>
@endsection