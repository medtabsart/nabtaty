{{-- resources/views/trainings/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Formations Agricoles - NABTATY')

@section('content')
<div class="container mx-auto px-4">
    <div class="text-center mb-12">
        <h1 class="text-3xl font-bold text-gray-800 mb-4">Formations Agricoles</h1>
        <p class="text-gray-600">Apprenez les techniques agricoles modernes gratuitement</p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @forelse($trainings as $training)
        <div class="bg-white rounded-lg shadow-md overflow-hidden card-hover">
            <div class="relative">
@if($training->video_url ?? $training->video)
    <img src="https://img.youtube.com/vi/{{ getYoutubeId($training->video_url ?? $training->video) }}/hqdefault.jpg"
         alt="{{ $training->title }}" class="w-full h-48 object-cover">
    <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
        <i class="fas fa-play-circle text-white text-5xl opacity-80"></i>
    </div>
@else
    <img src="{{ asset('images/placeholder.svg') }}" alt="{{ $training->title }}" class="w-full h-48 object-cover bg-gray-200">
@endif
            </div>
            <div class="p-4">
                <h3 class="font-bold text-xl mb-2">{{ $training->title }}</h3>
                <p class="text-gray-500 text-sm mb-3">
                      <i class="fas fa-user"></i> {{ optional($training->creator)->name ?? 'Inconnu' }}
                </p>
                <a href="{{ route('trainings.watch', $training->id) }}" class="btn-primary block text-center">
                    Regarder la vidéo
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-3 bg-white rounded-lg shadow-md p-12 text-center">
            <i class="fas fa-video text-6xl text-gray-400 mb-4"></i>
            <p class="text-gray-500">Aucune formation disponible pour le moment.</p>
        </div>
        @endforelse
    </div>
    
    <div class="mt-8">
        {{ $trainings->links() }}
    </div>
</div>
@endsection