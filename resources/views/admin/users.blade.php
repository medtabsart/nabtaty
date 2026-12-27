@extends('partials.page')
@section('heading', 'Utilisateurs')
@section('nav') @include('partials.admin-nav') @endsection
@section('body')
<div class="bg-white rounded-lg shadow-md overflow-x-auto">
    <table class="w-full text-left">
        <thead class="bg-[#e8f5e9]"><tr><th class="p-3">Nom</th><th class="p-3">Email</th><th class="p-3">Rôle</th><th class="p-3"></th></tr></thead>
        <tbody>
        @foreach($users as $user)
            <tr class="border-t">
                <td class="p-3">{{ $user->name }}</td>
                <td class="p-3">{{ $user->email }}</td>
                <td class="p-3">
                    @if($user->is(auth()->user()))
                        admin (vous)
                    @else
                        <form method="POST" action="{{ route('admin.users.update-role', $user) }}" class="flex gap-2">
                            @csrf @method('PUT')
                            <select name="role" class="border rounded px-2 py-1">
                                @foreach(['client' => 'Acheteur', 'seller' => 'Vendeur', 'employee' => 'Travailleur', 'admin' => 'Administrateur'] as $value => $label)
                                    <option value="{{ $value }}" @selected($user->role === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <button class="text-[#2e7d32] hover:underline">Enregistrer</button>
                        </form>
                    @endif
                </td>
                <td class="p-3 text-right">
                    @unless($user->isAdmin())
                        <form method="POST" action="{{ route('admin.users.delete', $user) }}" onsubmit="return confirm('Supprimer cet utilisateur et toutes ses données ?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">Supprimer</button>
                        </form>
                    @endunless
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $users->links() }}</div>
@endsection
