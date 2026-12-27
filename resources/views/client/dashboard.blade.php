@extends('partials.page')
@section('heading', 'Mon Dashboard')
@section('body')
@include('partials.stats', ['items' => ['Commandes' => $stats['total_orders'], 'En attente' => $stats['pending_orders']]])
<div class="flex flex-wrap gap-3 mb-6">
    <a href="{{ route('client.profile') }}" class="btn-outline">Mon profil</a>
    <a href="{{ route('cart.index') }}" class="btn-outline">Panier</a>
    <a href="{{ route('client.wishlist') }}" class="btn-outline">Wishlist</a>
    <a href="{{ route('client.complaints.index') }}" class="btn-outline">Réclamations</a>
</div>
<h2 class="text-xl font-bold mb-3">Dernières commandes</h2>
@forelse($orders as $order)
    @include('client.order-row')
@empty
    <p class="text-gray-500">Aucune commande.</p>
@endforelse
@endsection
