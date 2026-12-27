<div class="flex flex-wrap gap-2 mb-8">
    @foreach(['dashboard' => 'Tableau de bord', 'users' => 'Utilisateurs', 'products.pending' => 'Produits à valider', 'categories' => 'Catégories', 'orders' => 'Commandes', 'jobs' => 'Emplois', 'trainings' => 'Formations', 'complaints' => 'Réclamations'] as $name => $label)
        <a href="{{ route('admin.' . $name) }}"
           class="px-4 py-2 rounded-lg text-sm {{ request()->routeIs('admin.' . $name . '*') ? 'bg-[#2e7d32] text-white' : 'bg-white shadow text-gray-700 hover:bg-[#e8f5e9]' }}">{{ $label }}</a>
    @endforeach
</div>
