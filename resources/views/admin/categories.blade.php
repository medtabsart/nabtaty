@extends('partials.page')
@section('heading', 'Catégories')
@section('nav') @include('partials.admin-nav') @endsection
@section('body')
<form method="POST" action="{{ route('admin.categories.store') }}" class="bg-white rounded-lg shadow-md p-6 mb-6 flex flex-col md:flex-row gap-3">
    @csrf
    <input name="name" value="{{ old('name') }}" placeholder="Nom" required class="border rounded-lg px-3 py-2">
    <input name="description" value="{{ old('description') }}" placeholder="Description (optionnel)" class="border rounded-lg px-3 py-2 flex-1">
    <button class="btn-primary">Ajouter</button>
</form>
@foreach($categories as $category)
    <div class="bg-white rounded-lg shadow p-4 mb-2 flex justify-between">
        <span>{{ $category->name }} <span class="text-gray-500 text-sm">({{ $category->products_count }} produits)</span></span>
        <form method="POST" action="{{ route('admin.categories.delete', $category) }}" onsubmit="return confirm('Supprimer cette catégorie ?')">
            @csrf @method('DELETE')<button class="text-red-600 hover:underline">Supprimer</button>
        </form>
    </div>
@endforeach
@endsection
