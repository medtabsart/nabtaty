@extends('partials.page')
@section('heading', 'Nouvelle formation')
@section('nav') @include('partials.admin-nav') @endsection
@section('body')
<form method="POST" action="{{ route('admin.trainings.store') }}" class="bg-white rounded-lg shadow-md p-6 max-w-2xl space-y-4">
    @csrf
    <input name="titre" value="{{ old('titre') }}" placeholder="Titre" required class="w-full border rounded-lg px-3 py-2">
    <textarea name="description" rows="4" placeholder="Description" class="w-full border rounded-lg px-3 py-2">{{ old('description') }}</textarea>
    <input name="video_url" type="url" value="{{ old('video_url') }}" placeholder="Lien YouTube" class="w-full border rounded-lg px-3 py-2">
    <button class="btn-primary">Créer</button>
</form>
@endsection
