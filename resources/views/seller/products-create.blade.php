@extends('partials.page')
@section('heading', 'Ajouter un produit')
@section('body')
<form method="POST" action="{{ route('seller.products.store') }}" enctype="multipart/form-data" class="bg-white rounded-lg shadow-md p-6 max-w-2xl space-y-4">
    @csrf
    @include('seller.product-fields', ['product' => null])
    <button class="btn-primary">Enregistrer</button>
</form>
@endsection
