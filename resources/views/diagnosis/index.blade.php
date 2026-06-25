@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-8">
        <h1 class="text-3xl font-bold text-center text-[#2e7d32] mb-6">
            <i class="fas fa-leaf mr-2"></i> Diagnostic des Plantes
        </h1>
        
        <p class="text-gray-600 mb-8 text-center">
            Téléchargez une photo de votre plante malade ou décrivez ses symptômes. Notre assistant IA analysera le problème et vous proposera des solutions.
        </p>

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('diagnosis.analyze') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="image">
                    Photo de la plante (Optionnel mais recommandé)
                </label>
                <input type="file" name="image" id="image" accept="image/*" class="w-full border-gray-300 rounded-md shadow-sm p-2 border">
                @error('image')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="description">
                    Description des symptômes
                </label>
                <textarea name="description" id="description" rows="4" class="w-full border-gray-300 rounded-md shadow-sm p-2 border" placeholder="Ex: Les feuilles jaunissent et ont des taches noires..."></textarea>
                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-center">
                <button type="submit" class="bg-[#2e7d32] hover:bg-[#1b5e20] text-white font-bold py-3 px-6 rounded-lg shadow-md transition duration-300 w-full flex justify-center items-center">
                    <i class="fas fa-search mr-2"></i> Analyser la plante
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
