@extends('partials.page')
@section('heading', 'Ma Wishlist')
@section('body')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    @forelse($products as $product)
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-40 object-cover">
            <div class="p-4">
                <p class="font-bold">{{ $product->name }}</p>
                <p class="text-[#2e7d32]">{{ number_format((float) $product->price, 2) }} MAD</p>
                @if($product->status === 'active')
                    <a href="{{ route('products.show', $product) }}" class="text-sm text-[#2e7d32] underline">Voir détails</a>
                @else
                    <p class="text-sm text-gray-500">Indisponible</p>
                @endif
                <form method="POST" action="{{ route('wishlist.remove', $product->id) }}">@csrf @method('DELETE')<button class="text-red-600 text-sm hover:underline">Retirer</button></form>
            </div>
        </div>
    @empty
        <p class="text-gray-500 col-span-4">Votre wishlist est vide.</p>
    @endforelse
</div>
@endsection
