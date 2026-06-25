@extends('layouts.app')

@section('title', 'Connexion - NABTATY')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-8">
        <h1 class="text-2xl font-bold text-center text-[#2e7d32] mb-6">Connexion</h1>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-4">
                <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#2e7d32]">
            </div>

            <div class="mb-4">
                <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Mot de passe</label>
                <input type="password" name="password" id="password" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#2e7d32]">
            </div>

            <div class="mb-4 flex items-center">
                <input type="checkbox" name="remember" id="remember" class="mr-2">
                <label for="remember" class="text-gray-700 text-sm">Se souvenir de moi</label>
            </div>

            <button type="submit" class="btn-primary w-full text-center">
                Se connecter
            </button>

            <div class="text-center mt-4 space-y-2">
                <p class="text-gray-600">
                    Pas de compte ? <a href="{{ route('register') }}" class="text-[#2e7d32] hover:underline">Inscrivez-vous</a>
                </p>
                <p>
                    <a href="{{ route('password.request') }}" class="text-sm text-[#2e7d32] hover:underline">Mot de passe oublié ?</a>
                </p>
            </div>
        </form>
    </div>
</div>
@endsection
