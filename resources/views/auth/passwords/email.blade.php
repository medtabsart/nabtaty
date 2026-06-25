@extends('layouts.app')

@section('title', 'Réinitialisation du mot de passe - NABTATY')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-8">
        <h1 class="text-2xl font-bold text-center text-[#2e7d32] mb-6">Réinitialisation du mot de passe</h1>

        @if (session('status'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-4">
                <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#2e7d32]">
            </div>

            <button type="submit" class="btn-primary w-full text-center">
                Envoyer le lien de réinitialisation
            </button>

            <p class="text-center text-gray-600 mt-4">
                <a href="{{ route('login') }}" class="text-[#2e7d32] hover:underline">Retour à la connexion</a>
            </p>
        </form>
    </div>
</div>
@endsection
