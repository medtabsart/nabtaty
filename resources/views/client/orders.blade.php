@extends('partials.page')
@section('heading', 'Mes Commandes')
@section('body')
@forelse($orders as $order)
    @include('client.order-row')
@empty
    <p class="text-gray-500">Aucune commande.</p>
@endforelse
<div class="mt-6">{{ $orders->links() }}</div>
@endsection
