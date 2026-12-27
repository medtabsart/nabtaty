@extends('partials.page')
@section('heading', 'Réclamations')
@section('nav') @include('partials.admin-nav') @endsection
@section('body')
@forelse($complaints as $complaint)
    <div class="bg-white rounded-lg shadow-md p-4 mb-4 flex justify-between gap-3">
        <div>
            <p class="font-bold">{{ $complaint->subject }} @include('partials.status', ['status' => $complaint->status])</p>
            <p class="text-sm text-gray-500">{{ $complaint->user->name ?? '—' }} @if($complaint->order_id) · commande #{{ $complaint->order_id }} @endif · {{ $complaint->created_at->format('d/m/Y') }}</p>
            <p class="text-gray-700">{{ $complaint->message }}</p>
        </div>
        @if($complaint->status === 'pending')
            <form method="POST" action="{{ route('admin.complaints.resolve', $complaint) }}">@csrf<button class="btn-primary">Résoudre</button></form>
        @endif
    </div>
@empty
    <p class="text-gray-500">Aucune réclamation.</p>
@endforelse
<div class="mt-6">{{ $complaints->links() }}</div>
@endsection
