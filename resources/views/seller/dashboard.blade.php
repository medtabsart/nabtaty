@extends('partials.page')
@section('heading', 'Dashboard Vendeur')
@section('body')
@include('partials.stats', ['items' => ['Produits' => $stats['total_products'], 'Produits actifs' => $stats['active_products'], 'Commandes' => $stats['total_orders']]])
<div class="flex gap-3 mb-6">
    <a href="{{ route('seller.products.create') }}" class="btn-primary">Ajouter un produit</a>
    <a href="{{ route('seller.products') }}" class="btn-outline">Mes produits</a>
    <a href="{{ route('seller.orders') }}" class="btn-outline">Commandes</a>
</div>
<h2 class="text-xl font-bold mb-3">Produits récents</h2>
@forelse($recentProducts as $product)
    <div class="bg-white rounded-lg shadow p-4 mb-2 flex justify-between">
        <span>{{ $product->name }}</span>
        @include('partials.status', ['status' => $product->status])
    </div>
@empty
    <p class="text-gray-500">Vous n’avez pas encore de produit.</p>
@endforelse
@endsection
