@extends('partials.page')
@section('heading', 'Offres d’emploi')
@section('nav') @include('partials.admin-nav') @endsection
@section('body')
<form method="POST" action="{{ route('admin.jobs.store') }}" class="bg-white rounded-lg shadow-md p-6 mb-6 grid md:grid-cols-3 gap-3">
    @csrf
    <input name="title" value="{{ old('title') }}" placeholder="Titre" required class="border rounded-lg px-3 py-2">
    <input name="location" value="{{ old('location') }}" placeholder="Lieu" class="border rounded-lg px-3 py-2">
    <input name="salary" value="{{ old('salary') }}" type="number" step="0.01" min="0" placeholder="Salaire (MAD/mois)" class="border rounded-lg px-3 py-2">
    <textarea name="description" placeholder="Description" rows="3" class="border rounded-lg px-3 py-2 md:col-span-3">{{ old('description') }}</textarea>
    <button class="btn-primary md:col-span-3">Publier l’offre</button>
</form>
@forelse($jobs as $job)
    <div class="bg-white rounded-lg shadow-md p-4 mb-4">
        <div class="flex justify-between gap-3">
            <p class="font-bold">{{ $job->title }} <span class="text-gray-500 font-normal text-sm">{{ $job->location }}</span> @include('partials.status', ['status' => $job->status])</p>
            <div class="flex gap-3">
                <form method="POST" action="{{ route('admin.jobs.toggle', $job) }}">@csrf @method('PUT')<button class="text-[#2e7d32] hover:underline">{{ $job->status === 'active' ? 'Fermer' : 'Rouvrir' }}</button></form>
                <form method="POST" action="{{ route('admin.jobs.delete', $job) }}" onsubmit="return confirm('Supprimer cette offre ?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline">Supprimer</button></form>
            </div>
        </div>
        @foreach($job->applications as $application)
            <div class="border-t mt-3 pt-3 flex flex-wrap justify-between gap-3">
                <div>
                    <p>{{ $application->employee->user->name }} — {{ $application->employee->profession }} {{ $application->employee->phone }} @include('partials.status', ['status' => $application->status])</p>
                    <p class="text-sm text-gray-600">{{ $application->cover_letter }}</p>
                </div>
                <div class="flex gap-3">
                    @foreach(['accepted' => 'Accepter', 'rejected' => 'Refuser'] as $value => $label)
                        <form method="POST" action="{{ route('admin.applications.update', $application) }}">@csrf @method('PUT')<input type="hidden" name="status" value="{{ $value }}"><button class="text-[#2e7d32] hover:underline">{{ $label }}</button></form>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@empty
    <p class="text-gray-500">Aucune offre.</p>
@endforelse
<div class="mt-6">{{ $jobs->links() }}</div>
@endsection
