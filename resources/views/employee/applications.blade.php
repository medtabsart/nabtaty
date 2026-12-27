@extends('partials.page')
@section('heading', 'Mes Candidatures')
@section('body')
@forelse($applications as $application)
    <div class="bg-white rounded-lg shadow p-4 mb-2 flex justify-between gap-3">
        <span>{{ $application->jobListing->title }} <span class="text-gray-500 text-sm">{{ $application->jobListing->location }} · {{ $application->created_at->format('d/m/Y') }}</span></span>
        @include('partials.status', ['status' => $application->status])
    </div>
@empty
    <p class="text-gray-500">Aucune candidature. <a href="{{ route('jobs.index') }}" class="text-[#2e7d32] underline">Voir les offres</a></p>
@endforelse
<div class="mt-6">{{ $applications->links() }}</div>
@endsection
