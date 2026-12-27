@extends('partials.page')
@section('heading', 'Nouveau mot de passe')
@section('body')
<form method="POST" action="{{ route('password.update') }}" class="bg-white rounded-lg shadow-md p-6 max-w-md space-y-4">
    @csrf
    @foreach($errors->all() as $error)<p class="text-red-600 text-sm">{{ $error }}</p>@endforeach
    <input type="hidden" name="token" value="{{ $token }}">
    <input type="email" name="email" required value="{{ old('email', $email) }}" placeholder="Email" class="w-full border rounded-lg px-3 py-2">
    <input type="password" name="password" required placeholder="Nouveau mot de passe" class="w-full border rounded-lg px-3 py-2">
    <input type="password" name="password_confirmation" required placeholder="Confirmer" class="w-full border rounded-lg px-3 py-2">
    <button class="btn-primary w-full">Réinitialiser</button>
</form>
@endsection
