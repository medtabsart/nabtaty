@extends('partials.page')
@section('heading', 'Formations')
@section('nav') @include('partials.admin-nav') @endsection
@section('body')
<a href="{{ route('admin.trainings.create') }}" class="btn-primary inline-block mb-6">Nouvelle formation</a>
@forelse($trainings as $training)
    <div class="bg-white rounded-lg shadow p-4 mb-2 flex justify-between gap-3">
        <a href="{{ route('trainings.watch', $training) }}" class="hover:underline">{{ $training->title }}</a>
        <form method="POST" action="{{ route('admin.trainings.delete', $training) }}" onsubmit="return confirm('Supprimer cette formation ?')">
            @csrf @method('DELETE')<button class="text-red-600 hover:underline">Supprimer</button>
        </form>
    </div>
@empty
    <p class="text-gray-500">Aucune formation.</p>
@endforelse
<div class="mt-6">{{ $trainings->links() }}</div>
@endsection
