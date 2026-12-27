@extends('partials.page')
@section('heading', 'Mon Panier')
@section('body')
@if($products->isEmpty())
    <p class="bg-white rounded-lg shadow-md p-12 text-center text-gray-500">Votre panier est vide. <a href="{{ route('products.index') }}" class="text-[#2e7d32] underline">Voir les produits</a></p>
@else
    <div class="grid md:grid-cols-3 gap-6">
        <div class="md:col-span-2">
            @foreach($cart as $id => $item)
                @continue(!isset($products[$id]))
                @php $product = $products[$id]; @endphp
                <div class="bg-white rounded-lg shadow p-4 mb-3 flex flex-wrap gap-4 items-center">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-20 h-20 object-cover rounded">
                    <div class="flex-1">
                        <p class="font-bold">{{ $product->name }}</p>
                        <p class="text-[#2e7d32]">{{ number_format((float) $product->price, 2) }} MAD</p>
                    </div>
                    <form method="POST" action="{{ route('cart.update', $id) }}" class="flex gap-2">
                        @csrf @method('PUT')
                        <input type="number" name="quantity" min="1" max="{{ $product->stock }}" value="{{ $item['quantity'] }}" class="w-20 border rounded px-2 py-1">
                        <button class="text-[#2e7d32] hover:underline">Mettre à jour</button>
                    </form>
                    <form method="POST" action="{{ route('cart.remove', $id) }}">@csrf @method('DELETE')<button class="text-red-600 hover:underline">Retirer</button></form>
                </div>
            @endforeach
        </div>
        <form method="POST" action="{{ route('checkout') }}" class="bg-white rounded-lg shadow-md p-6 space-y-3 self-start">
            @csrf
            @php $client = auth()->user()->client; @endphp
            <p class="text-xl font-bold">Total : {{ number_format((float) $total, 2) }} MAD</p>
            <input name="shipping_address" required placeholder="Adresse" value="{{ old('shipping_address', $client?->address) }}" class="w-full border rounded-lg px-3 py-2">
            <input name="shipping_city" required placeholder="Ville" value="{{ old('shipping_city', $client?->city) }}" class="w-full border rounded-lg px-3 py-2">
            <input name="shipping_phone" required placeholder="Téléphone" value="{{ old('shipping_phone', $client?->phone) }}" class="w-full border rounded-lg px-3 py-2">
            <textarea name="notes" placeholder="Remarques (optionnel)" class="w-full border rounded-lg px-3 py-2">{{ old('notes') }}</textarea>
            <button class="btn-primary w-full">Passer la commande</button>
        </form>
    </div>
@endif
@endsection
