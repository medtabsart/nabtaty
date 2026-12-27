@extends('partials.page')
@section('heading', 'Détail de la commande')
@section('body')
<div class="bg-white rounded-lg shadow-md p-6 max-w-3xl">
    <p class="font-bold mb-2">Commande #{{ $order->id }} @include('partials.status', ['status' => $order->status])</p>
    <p class="text-sm text-gray-500 mb-4">{{ $order->shipping_address }}, {{ $order->shipping_city }} · {{ $order->shipping_phone }}</p>
    @foreach($order->details as $detail)
        <div class="flex justify-between border-t py-2">
            <span>{{ $detail->product->name ?? 'Produit supprimé' }} × {{ $detail->quantity }}</span>
            <span>{{ number_format((float) $detail->subtotal, 2) }} MAD</span>
        </div>
    @endforeach
    <p class="border-t pt-3 text-right font-bold text-[#2e7d32]">Total : {{ number_format((float) $order->total, 2) }} MAD</p>
    @if($order->status === 'pending')
        <form method="POST" action="{{ route('client.order.cancel', $order) }}" onsubmit="return confirm('Annuler cette commande ?')">
            @csrf<button class="text-red-600 hover:underline">Annuler la commande</button>
        </form>
    @endif
</div>
<div class="max-w-3xl mt-6">@include('complaints.form', ['orderId' => $order->id])</div>
@endsection
