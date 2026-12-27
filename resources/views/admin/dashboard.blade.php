@extends('partials.page')
@section('heading', 'Tableau de bord')
@section('nav') @include('partials.admin-nav') @endsection
@section('body')
@include('partials.stats', ['items' => [
    'Utilisateurs' => $stats['total_users'],
    'Produits' => $stats['total_products'],
    'Produits à valider' => $stats['pending_products'],
    'Réclamations en attente' => $stats['total_complaints'],
]])
@endsection
