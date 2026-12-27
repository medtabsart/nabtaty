@extends('partials.page')
@section('heading', 'Mes réclamations')
@section('body')
<div class="max-w-3xl">
    @include('complaints.form')
    <div class="mt-6">
        @forelse($complaints as $complaint)
            <div class="bg-white rounded-lg shadow p-4 mb-2">
                <p class="font-bold">{{ $complaint->subject }} @include('partials.status', ['status' => $complaint->status])</p>
                <p class="text-gray-600">{{ $complaint->message }}</p>
            </div>
        @empty
            <p class="text-gray-500">Aucune réclamation.</p>
        @endforelse
        {{ $complaints->links() }}
    </div>
</div>
@endsection
