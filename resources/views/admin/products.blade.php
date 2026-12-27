@extends('partials.page')
@section('heading', 'Produits à valider')
@section('nav') @include('partials.admin-nav') @endsection
@section('body')
@forelse($products as $product)
    <div class="bg-white rounded-lg shadow-md p-4 mb-4 flex flex-col md:flex-row gap-4 md:items-center">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-24 h-24 object-cover rounded">
        <div class="flex-1">
            <h3 class="font-bold">{{ $product->name }}</h3>
            <p class="text-sm text-gray-500">{{ $product->seller->name ?? '—' }} · {{ $product->category->name ?? 'Non catégorisé' }} · {{ number_format((float) $product->price, 2) }} MAD · stock {{ $product->stock }}</p>
            <p class="text-gray-600 text-sm">{{ $product->description }}</p>
        </div>
        <div class="flex gap-2">
            <form method="POST" action="{{ route('admin.products.approve', $product) }}">@csrf<button class="btn-primary">Approuver</button></form>
            <form method="POST" action="{{ route('admin.products.reject', $product) }}">@csrf<button class="btn-outline">Rejeter</button></form>
        </div>
    </div>
@empty
    <p class="bg-white rounded-lg shadow-md p-12 text-center text-gray-500">Aucun produit en attente.</p>
@endforelse
<div class="mt-6">{{ $products->links() }}</div>
@endsection
