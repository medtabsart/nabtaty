@extends('partials.page')
@section('heading', 'Mon profil')
@section('body')
<form method="POST" action="{{ route('client.profile.update') }}" class="bg-white rounded-lg shadow-md p-6 max-w-xl space-y-4">
    @csrf @method('PUT')
    <label class="block text-sm">Nom<input name="name" required value="{{ old('name', auth()->user()->name) }}" class="w-full border rounded-lg px-3 py-2"></label>
    <label class="block text-sm">Téléphone<input name="phone" value="{{ old('phone', $client?->phone) }}" class="w-full border rounded-lg px-3 py-2"></label>
    <label class="block text-sm">Adresse<input name="address" value="{{ old('address', $client?->address) }}" class="w-full border rounded-lg px-3 py-2"></label>
    <label class="block text-sm">Ville<input name="city" value="{{ old('city', $client?->city) }}" class="w-full border rounded-lg px-3 py-2"></label>
    <button class="btn-primary">Enregistrer</button>
</form>
@endsection
