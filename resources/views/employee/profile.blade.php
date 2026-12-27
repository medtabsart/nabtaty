@extends('partials.page')
@section('heading', 'Mon profil')
@section('body')
<form method="POST" action="{{ route('employee.profile.update') }}" class="bg-white rounded-lg shadow-md p-6 max-w-xl space-y-4">
    @csrf @method('PUT')
    <label class="block text-sm">Nom<input name="name" required value="{{ old('name', auth()->user()->name) }}" class="w-full border rounded-lg px-3 py-2"></label>
    <label class="block text-sm">Profession<input name="profession" value="{{ old('profession', $employee?->profession) }}" class="w-full border rounded-lg px-3 py-2"></label>
    <label class="block text-sm">Salaire souhaité (MAD/mois)<input name="salary" type="number" step="0.01" min="0" value="{{ old('salary', $employee?->salary) }}" class="w-full border rounded-lg px-3 py-2"></label>
    <label class="block text-sm">Téléphone<input name="phone" value="{{ old('phone', $employee?->phone) }}" class="w-full border rounded-lg px-3 py-2"></label>
    <label class="block text-sm">Adresse<input name="address" value="{{ old('address', $employee?->address) }}" class="w-full border rounded-lg px-3 py-2"></label>
    <label class="block text-sm">Ville<input name="city" value="{{ old('city', $employee?->city) }}" class="w-full border rounded-lg px-3 py-2"></label>
    <label class="block text-sm">Compétences<textarea name="skills" rows="3" class="w-full border rounded-lg px-3 py-2">{{ old('skills', $employee?->skills) }}</textarea></label>
    <label class="flex items-center gap-2"><input type="checkbox" name="is_available" value="1" @checked($employee?->is_available ?? true)> Disponible (visible sur la page Emplois)</label>
    <button class="btn-primary">Enregistrer</button>
</form>
@endsection
