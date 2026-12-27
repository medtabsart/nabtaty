@php
    [$label, $color] = [
        'pending' => ['En attente', 'bg-yellow-100 text-yellow-800'],
        'active' => ['Actif', 'bg-green-100 text-green-800'],
        'confirmed' => ['Confirmée', 'bg-blue-100 text-blue-800'],
        'shipped' => ['Expédiée', 'bg-indigo-100 text-indigo-800'],
        'delivered' => ['Livrée', 'bg-green-100 text-green-800'],
        'accepted' => ['Acceptée', 'bg-green-100 text-green-800'],
        'resolved' => ['Résolue', 'bg-green-100 text-green-800'],
        'rejected' => ['Rejeté', 'bg-red-100 text-red-800'],
        'cancelled' => ['Annulée', 'bg-red-100 text-red-800'],
        'archived' => ['Archivé', 'bg-gray-100 text-gray-700'],
        'closed' => ['Fermée', 'bg-gray-100 text-gray-700'],
    ][$status] ?? [ucfirst($status), 'bg-gray-100 text-gray-700'];
@endphp
<span class="px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap {{ $color }}">{{ $label }}</span>
