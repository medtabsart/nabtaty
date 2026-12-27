@extends('partials.page')
@section('heading', 'Modifier le produit')
@section('body')
<form method="POST" action="{{ route('seller.products.update', $product) }}" enctype="multipart/form-data" class="bg-white rounded-lg shadow-md p-6 max-w-2xl space-y-4">
    @csrf @method('PUT')
    @include('seller.product-fields')
    <p class="text-sm text-gray-500">Modifier le nom, la description, la catégorie ou les images renvoie le produit en validation.</p>
    <button class="btn-primary">Mettre à jour</button>
</form>
@if($product->images->isNotEmpty())
    <div class="flex flex-wrap gap-3 mt-6">
        @foreach($product->images as $image)
            <form method="POST" action="{{ route('seller.products.delete-image', $image) }}" class="text-center">
                @csrf @method('DELETE')
                <img src="{{ asset('storage/' . $image->image_path) }}" alt="" class="w-28 h-28 object-cover rounded">
                <button class="text-red-600 text-sm hover:underline">Supprimer</button>
            </form>
        @endforeach
    </div>
@endif
@endsection
