@extends('partials.page')
@section('heading', 'Mes Produits')
@section('body')
<a href="{{ route('seller.products.create') }}" class="btn-primary inline-block mb-6">Ajouter un produit</a>
@forelse($products as $product)
    <div class="bg-white rounded-lg shadow-md p-4 mb-3 flex flex-wrap gap-4 items-center">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-20 h-20 object-cover rounded">
        <div class="flex-1">
            <p class="font-bold">{{ $product->name }} @include('partials.status', ['status' => $product->status])</p>
            <p class="text-sm text-gray-500">{{ number_format((float) $product->price, 2) }} MAD · stock {{ $product->stock }} · {{ $product->category->name ?? 'Non catégorisé' }}</p>
        </div>
        <a href="{{ route('seller.products.edit', $product) }}" class="text-[#2e7d32] hover:underline">Modifier</a>
        <form method="POST" action="{{ route('seller.products.destroy', $product) }}" onsubmit="return confirm('Supprimer ce produit ?')">
            @csrf @method('DELETE')<button class="text-red-600 hover:underline">Supprimer</button>
        </form>
    </div>
@empty
    <p class="text-gray-500">Vous n’avez pas encore de produit.</p>
@endforelse
<div class="mt-6">{{ $products->links() }}</div>
@endsection
