@extends('layouts.app')

@section('title', 'Inscription - NABTATY')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-8">
        <h1 class="text-2xl font-bold text-center text-[#2e7d32] mb-6">Créer un compte</h1>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-4">
                <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Nom complet</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#2e7d32]">
            </div>

            <div class="mb-4">
                <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#2e7d32]">
            </div>

            <div class="mb-4">
                <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Mot de passe</label>
                <input type="password" name="password" id="password" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#2e7d32]">
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="block text-gray-700 text-sm font-bold mb-2">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#2e7d32]">
            </div>

            <div class="mb-6">
                <label for="role" class="block text-gray-700 text-sm font-bold mb-2">Type de compte</label>
                <select name="role" id="role"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#2e7d32]">
                    <option value="client">Acheteur</option>
                    <option value="seller">Vendeur</option>
                    <option value="employee">Travailleur</option>
                </select>
            </div>

            <button type="submit" class="btn-primary w-full text-center">
                S'inscrire
            </button>

            <p class="text-center text-gray-600 mt-4">
                Déjà un compte ? <a href="{{ route('login') }}" class="text-[#2e7d32] hover:underline">Connectez-vous</a>
            </p>
        </form>
    </div>
</div>
@endsection
