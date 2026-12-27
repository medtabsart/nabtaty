{{-- resources/views/trainings/watch.blade.php --}}
@extends('layouts.app')

@section('title', $training->title . ' - NABTATY')

@section('content')
<div class="container mx-auto px-4 max-w-4xl">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        @if($embedUrl = getYoutubeEmbedUrl($training->video))
        <div class="relative pb-[56.25%]">
            <iframe class="absolute top-0 left-0 w-full h-full"
                    src="{{ $embedUrl }}"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen>
            </iframe>
        </div>
        @else
        <div class="bg-gray-100 text-gray-500 text-center py-16">Aucune vidéo disponible pour cette formation.</div>
        @endif
        <div class="p-6">
            <h1 class="text-2xl font-bold text-gray-800 mb-4">{{ $training->title }}</h1>
            <div class="flex items-center gap-4 text-gray-500 text-sm mb-4">
                <span><i class="fas fa-user"></i> {{ optional($training->creator)->name ?? 'Inconnu' }}</span>
            </div>
            <div class="border-t pt-4">
                <h3 class="font-semibold mb-2">À propos de cette formation</h3>
                <p class="text-gray-600">{{ $training->description ?? 'Aucune description disponible.' }}</p>
            </div>
        </div>
    </div>
    
    <div class="mt-8">
        <a href="{{ route('trainings.index') }}" class="text-[#2e7d32] hover:underline">
            <i class="fas fa-arrow-left"></i> Retour aux formations
        </a>
    </div>
</div>
@endsection