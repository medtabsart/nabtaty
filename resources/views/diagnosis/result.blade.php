@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('diagnosis.index') }}" class="text-[#2e7d32] hover:underline">
                <i class="fas fa-arrow-left"></i> Retour au diagnostic
            </a>
        </div>

        @if(isset($result['warning']) && !empty($result['warning']))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                <p class="font-bold">Attention</p>
                <p>{{ $result['warning'] }}</p>
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
            <div class="bg-[#2e7d32] text-white px-6 py-4 flex justify-between items-center">
                <h2 class="text-2xl font-bold">Résultat du Diagnostic</h2>
                @if(isset($result['confidence_score']))
                <span class="bg-white text-[#2e7d32] px-3 py-1 rounded-full text-sm font-bold">
                    Confiance: {{ round($result['confidence_score'] * 100) }}%
                </span>
                @endif
            </div>

            <div class="p-6">
                <!-- Identification -->
                <div class="mb-8 border-b pb-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-3 flex items-center">
                        <i class="fas fa-leaf text-[#2e7d32] mr-2"></i> Identification de la plante
                    </h3>
                    <div class="bg-gray-50 rounded p-4">
                        <p class="text-lg font-bold text-gray-800">
                            {{ $result['plant_identification']['plant_name'] ?? 'Inconnu' }}
                        </p>
                        @if(isset($result['plant_identification']['note']) && !empty($result['plant_identification']['note']))
                            <p class="text-gray-600 mt-2">{{ $result['plant_identification']['note'] }}</p>
                        @endif
                    </div>
                </div>

                <!-- État de santé -->
                <div class="mb-8 border-b pb-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-3 flex items-center">
                        <i class="fas fa-heartbeat text-red-500 mr-2"></i> État de santé
                    </h3>
                    <div class="flex items-center mb-4">
                        <span class="font-bold mr-2">Statut:</span>
                        @php
                            $status = $result['health_status']['status'] ?? 'unknown';
                            $statusClass = $status === 'healthy' ? 'bg-green-100 text-green-800' : ($status === 'unhealthy' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800');
                        @endphp
                        <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $statusClass }}">
                            {{ ucfirst($status) }}
                        </span>
                    </div>
                    
                    @if(isset($result['health_status']['symptoms']) && count($result['health_status']['symptoms']) > 0)
                        <div class="mt-2">
                            <span class="font-bold">Symptômes détectés:</span>
                            <ul class="list-disc list-inside mt-2 text-gray-700">
                                @foreach($result['health_status']['symptoms'] as $symptom)
                                    <li>{{ $symptom }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                <!-- Diagnostic & Causes -->
                <div class="mb-8 border-b pb-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-3 flex items-center">
                            <i class="fas fa-stethoscope text-blue-500 mr-2"></i> Diagnostic
                        </h3>
                        @if(isset($result['diagnosis']['summary']))
                            <p class="text-gray-700 mb-4">{{ $result['diagnosis']['summary'] }}</p>
                        @endif
                        
                        @if(isset($result['diagnosis']['possible_diseases']) && count($result['diagnosis']['possible_diseases']) > 0)
                            <div class="space-y-3">
                                @foreach($result['diagnosis']['possible_diseases'] as $disease)
                                    <div class="bg-blue-50 border border-blue-100 rounded p-3">
                                        <p class="font-bold text-blue-800">{{ $disease['name'] }}</p>
                                        <p class="text-sm text-blue-600">Type: {{ $disease['type'] }} | Confiance: {{ isset($disease['confidence']) ? round($disease['confidence'] * 100) : 0 }}%</p>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-3 flex items-center">
                            <i class="fas fa-search-location text-orange-500 mr-2"></i> Causes Probables
                        </h3>
                        @if(isset($result['causes']) && count($result['causes']) > 0)
                            <ul class="list-disc list-inside text-gray-700 space-y-2 bg-orange-50 p-4 rounded border border-orange-100">
                                @foreach($result['causes'] as $cause)
                                    <li>{{ $cause }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-gray-500 italic">Aucune cause spécifique identifiée.</p>
                        @endif
                    </div>
                </div>

                <!-- Traitement -->
                <div class="mb-8 border-b pb-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-medkit text-green-600 mr-2"></i> Plan de Traitement
                    </h3>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        @if(isset($result['treatment']['natural_remedies']) && count($result['treatment']['natural_remedies']) > 0)
                        <div class="bg-green-50 rounded-lg p-5 border border-green-200">
                            <h4 class="font-bold text-green-800 mb-3 flex items-center">
                                <i class="fas fa-leaf mr-2"></i> Remèdes Naturels
                            </h4>
                            <ul class="list-disc list-inside text-gray-700 space-y-1">
                                @foreach($result['treatment']['natural_remedies'] as $remedy)
                                    <li>{{ $remedy }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        @if(isset($result['treatment']['chemical_treatment']) && count($result['treatment']['chemical_treatment']) > 0)
                        <div class="bg-yellow-50 rounded-lg p-5 border border-yellow-200">
                            <h4 class="font-bold text-yellow-800 mb-3 flex items-center">
                                <i class="fas fa-flask mr-2"></i> Traitement Chimique
                            </h4>
                            <ul class="list-disc list-inside text-gray-700 space-y-1">
                                @foreach($result['treatment']['chemical_treatment'] as $treatment)
                                    <li>{{ $treatment }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                    </div>

                    @if(isset($result['treatment']['steps']) && count($result['treatment']['steps']) > 0)
                    <div class="mt-6">
                        <h4 class="font-bold text-gray-800 mb-3">Étapes d'application :</h4>
                        <div class="bg-gray-50 rounded-lg p-5 border border-gray-200">
                            <ol class="list-decimal list-inside text-gray-700 space-y-2">
                                @foreach($result['treatment']['steps'] as $step)
                                    <li class="pl-2">{{ $step }}</li>
                                @endforeach
                            </ol>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Conseils d'entretien -->
                <div class="mb-4">
                    <h3 class="text-xl font-semibold text-gray-800 mb-3 flex items-center">
                        <i class="fas fa-hand-holding-water text-blue-400 mr-2"></i> Conseils d'entretien
                    </h3>
                    @if(isset($result['care_tips']) && count($result['care_tips']) > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($result['care_tips'] as $tip)
                                <div class="bg-blue-50 p-4 rounded-lg flex items-start border border-blue-100">
                                    <i class="fas fa-check-circle text-blue-500 mt-1 mr-3"></i>
                                    <p class="text-gray-700">{{ $tip }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 italic">Pas de conseils supplémentaires.</p>
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
