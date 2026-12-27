{{-- resources/views/jobs/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Offres d\'emploi agricole - NABTATY')

@section('content')
<div class="container mx-auto px-4">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Offres d'emploi agricole</h1>
        @auth
            @if(Auth::user()->isEmployee())
            <a href="{{ route('employee.profile') }}" class="btn-primary">
                <i class="fas fa-user-edit"></i> Gérer mon profil
            </a>
            @endif
        @endauth
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="md:col-span-2">
            @forelse($jobs as $job)
            <div class="bg-white rounded-lg shadow-md p-6 mb-4 card-hover">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $job->title }}</h3>
                        <p class="text-gray-600 mb-2">
                            <i class="fas fa-map-marker-alt"></i> {{ $job->location ?? 'Lieu non spécifié' }}
                        </p>
                        <p class="text-gray-600 mb-2">
                            <i class="fas fa-money-bill"></i> {{ number_format((float) $job->salary, 2) }} MAD / mois
                        </p>
                        <p class="text-gray-600 mb-4">
                            {{ Str::limit($job->description ?? 'Aucune description', 150) }}
                        </p>
                        <p class="text-gray-500 text-sm">
                            <i class="fas fa-user"></i> Publié par: {{ $job->creator->name ?? 'Utilisateur inconnu' }}
                        </p>
                    </div>
                    <div>
                        @auth
                            @if(Auth::user()->isEmployee())
                                @php
                                    $hasApplied = $job->applications->where('employee_id', Auth::user()->employee?->id)->first();
                                @endphp
                                @if(!$hasApplied)
                                <form action="{{ route('jobs.apply', $job->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-primary text-sm">
                                        Postuler
                                    </button>
                                </form>
                                @else
                                    <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-sm">
                                        {{ ucfirst($hasApplied->status) }}
                                    </span>
                                @endif
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn-primary text-sm">
                                Connectez-vous pour postuler
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
            @empty
            <div class="bg-white rounded-lg shadow-md p-12 text-center">
                <i class="fas fa-briefcase text-6xl text-gray-400 mb-4"></i>
                <p class="text-gray-500">Aucune offre d'emploi disponible pour le moment.</p>
            </div>
            @endforelse
            
            <div class="mt-6">
                {{ $jobs->links() }}
            </div>
        </div>
        
        {{-- Sidebar - Worker Services --}}
        <div class="md:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                <h3 class="font-bold text-lg mb-4">Travailleurs disponibles</h3>
                @forelse($availableWorkers as $worker)
                <div class="border-b pb-3 mb-3 last:border-0">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-[#e8f5e9] rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-[#2e7d32]"></i>
                        </div>
                        <div>
                            <p class="font-semibold">{{ $worker->user->name ?? '' }}</p>
                            <p class="text-sm text-gray-600">{{ $worker->profession ?? 'Travailleur agricole' }}</p>
                            <p class="text-sm text-[#2e7d32]">{{ number_format((float) $worker->salary, 2) }} MAD/mois</p>
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center">Aucun travailleur disponible.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection