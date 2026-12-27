@extends('partials.page')
@section('heading', 'Espace Travailleur')
@section('body')
@include('partials.stats', ['items' => ['Candidatures' => $stats['total_applications'], 'En attente' => $stats['pending_applications']]])
<div class="flex gap-3">
    <a href="{{ route('employee.profile') }}" class="btn-primary">Mon profil</a>
    <a href="{{ route('employee.applications') }}" class="btn-outline">Mes candidatures</a>
    <a href="{{ route('jobs.index') }}" class="btn-outline">Voir les offres</a>
</div>
@endsection
