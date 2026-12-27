@extends('partials.page')
@section('heading', 'Commandes reçues')
@section('body')
@forelse($orders as $order)
    <div class="bg-white rounded-lg shadow-md p-4 mb-3">
        <p class="font-bold">Commande #{{ $order->id }} @include('partials.status', ['status' => $order->status])</p>
        <p class="text-sm text-gray-500">{{ $order->user->name ?? '—' }} · {{ $order->shipping_address }}, {{ $order->shipping_city }} · {{ $order->shipping_phone }}</p>
        @foreach($order->details as $detail)
            <p>{{ $detail->product->name }} × {{ $detail->quantity }} — {{ number_format((float) $detail->subtotal, 2) }} MAD</p>
        @endforeach
        <p class="font-semibold text-[#2e7d32]">Votre total : {{ number_format((float) $order->details->sum('subtotal'), 2) }} MAD</p>
    </div>
@empty
    <p class="text-gray-500">Aucune commande pour le moment.</p>
@endforelse
<div class="mt-6">{{ $orders->links() }}</div>
@endsection
