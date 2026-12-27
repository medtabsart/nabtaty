<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NABTATY - Marketplace Agricole')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom Styles -->
    <style type="text/tailwindcss">
        :root {
            --primary-green: #2e7d32;
            --secondary-green: #4caf50;
            --light-green: #e8f5e9;
            --dark-green: #1b5e20;
        }

        .btn-primary {
            @apply bg-[#2e7d32] text-white px-6 py-2 rounded-lg hover:bg-[#1b5e20] transition duration-300;
        }

        .btn-secondary {
            @apply bg-[#4caf50] text-white px-6 py-2 rounded-lg hover:bg-[#388e3c] transition duration-300;
        }

        .btn-outline {
            @apply border-2 border-[#2e7d32] text-[#2e7d32] px-6 py-2 rounded-lg hover:bg-[#2e7d32] hover:text-white transition duration-300;
        }

        .card-hover {
            @apply transition transform hover:-translate-y-1 hover:shadow-xl duration-300;
        }

        .alert-success {
            @apply bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative;
        }

        .alert-error {
            @apply bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative;
        }
    </style>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @stack('styles')
</head>
<body class="bg-gray-50">

    {{-- Navigation --}}
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <i class="fas fa-leaf text-3xl text-[#2e7d32]"></i>
                    <span class="text-2xl font-bold text-[#2e7d32]">NABTATY</span>
                </a>

                <div class="hidden md:flex flex-1 max-w-xl mx-8">
                    <form action="{{ route('products.index') }}" method="GET" class="w-full">
                        <div class="relative">
                            <input type="text" name="search" placeholder="Rechercher des produits..."
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#2e7d32]">
                            <button type="submit" class="absolute right-3 top-2 text-gray-400">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-[#2e7d32]">
                        <i class="fas fa-seedling mr-1"></i> Produits
                    </a>
                    <a href="{{ route('jobs.index') }}" class="text-gray-700 hover:text-[#2e7d32]">
                        <i class="fas fa-briefcase mr-1"></i> Emplois
                    </a>
                    <a href="{{ route('diagnosis.index') }}" class="text-gray-700 hover:text-[#2e7d32]">
                        <i class="fas fa-stethoscope mr-1"></i> Diagnostic
                    </a>
                    <a href="{{ route('trainings.index') }}" class="text-gray-700 hover:text-[#2e7d32]">
                        <i class="fas fa-graduation-cap mr-1"></i> Formations
                    </a>

                    @auth
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.outside="open = false"
                                    class="flex items-center space-x-2 text-gray-700 hover:text-[#2e7d32]">
                                <i class="fas fa-user-circle text-2xl"></i>
                                <span>{{ Auth::user()->name }}</span>
                                <i class="fas fa-chevron-down text-sm"></i>
                            </button>
                            <div x-show="open" x-transition
                                 class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-xl z-50"
                                 style="display: none;">
                                @if(Auth::user()->isClient())
                                    <a href="{{ route('client.dashboard') }}" class="block px-4 py-2 hover:bg-gray-100">
                                        <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                                    </a>
                                    <a href="{{ route('cart.index') }}" class="block px-4 py-2 hover:bg-gray-100">
                                        <i class="fas fa-shopping-cart mr-2"></i> Panier
                                    </a>
                                    <a href="{{ route('client.orders') }}" class="block px-4 py-2 hover:bg-gray-100">
                                        <i class="fas fa-box mr-2"></i> Mes Commandes
                                    </a>
                                    <a href="{{ route('client.wishlist') }}" class="block px-4 py-2 hover:bg-gray-100">
                                        <i class="fas fa-heart mr-2"></i> Wishlist
                                    </a>
                                @elseif(Auth::user()->isSeller())
                                    <a href="{{ route('seller.dashboard') }}" class="block px-4 py-2 hover:bg-gray-100">
                                        <i class="fas fa-store mr-2"></i> Dashboard Vendeur
                                    </a>
                                    <a href="{{ route('seller.products') }}" class="block px-4 py-2 hover:bg-gray-100">
                                        <i class="fas fa-boxes mr-2"></i> Mes Produits
                                    </a>
                                    <a href="{{ route('seller.orders') }}" class="block px-4 py-2 hover:bg-gray-100">
                                        <i class="fas fa-truck mr-2"></i> Commandes
                                    </a>
                                @elseif(Auth::user()->isEmployee())
                                    <a href="{{ route('employee.dashboard') }}" class="block px-4 py-2 hover:bg-gray-100">
                                        <i class="fas fa-hard-hat mr-2"></i> Mon Profil
                                    </a>
                                    <a href="{{ route('employee.applications') }}" class="block px-4 py-2 hover:bg-gray-100">
                                        <i class="fas fa-file-alt mr-2"></i> Mes Candidatures
                                    </a>
                                @elseif(Auth::user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 hover:bg-gray-100">
                                        <i class="fas fa-crown mr-2"></i> Admin Panel
                                    </a>
                                @endif
                                <hr class="my-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100 text-red-600">
                                        <i class="fas fa-sign-out-alt mr-2"></i> Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn-outline">Connexion</a>
                        <a href="{{ route('register') }}" class="btn-primary">Inscription</a>
                    @endauth
                </div>

                <button class="md:hidden text-gray-700" id="mobile-menu-button">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
            <div class="px-4 py-2 space-y-2">
                <a href="{{ route('products.index') }}" class="block py-2">Produits</a>
                <a href="{{ route('jobs.index') }}" class="block py-2">Emplois</a>
                <a href="{{ route('trainings.index') }}" class="block py-2">Formations</a>
                <a href="{{ route('diagnosis.index') }}" class="block py-2">Diagnostic</a>
                @auth
                    @php $dashboard = ['client' => 'client.dashboard', 'seller' => 'seller.dashboard', 'employee' => 'employee.dashboard', 'admin' => 'admin.dashboard'][Auth::user()->role] ?? 'home'; @endphp
                    <a href="{{ route($dashboard) }}" class="block py-2 text-[#2e7d32]">Mon espace</a>
                    @if(Auth::user()->isClient())
                        <a href="{{ route('cart.index') }}" class="block py-2">Panier</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block py-2 text-red-600">Déconnexion</button>
                    </form>
                @endauth
                @guest
                    <a href="{{ route('login') }}" class="block py-2 text-[#2e7d32]">Connexion</a>
                    <a href="{{ route('register') }}" class="block py-2 btn-primary text-center">Inscription</a>
                @endguest
            </div>
        </div>
    </nav>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="container mx-auto px-4 mt-4">
            <div class="alert-success" role="alert">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="container mx-auto px-4 mt-4">
            <div class="alert-error" role="alert">
                {{ session('error') }}
            </div>
        </div>
    @endif

    {{-- Validation errors (les pages de connexion et d'inscription affichent les leurs) --}}
    @if($errors->any() && !request()->routeIs('login', 'register', 'password.*', 'diagnosis.*'))
        <div class="container mx-auto px-4 mt-4">
            <div class="alert-error" role="alert">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Main Content --}}
    <main class="min-h-screen py-8">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-[#1b5e20] text-white py-12 mt-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <i class="fas fa-leaf text-2xl"></i>
                        <span class="text-xl font-bold">NABTATY</span>
                    </div>
                    <p class="text-gray-300">Votre plateforme agricole de confiance.</p>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Liens Rapides</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="{{ route('products.index') }}" class="hover:text-white">Produits</a></li>
                        <li><a href="{{ route('jobs.index') }}" class="hover:text-white">Emplois</a></li>
                        <li><a href="{{ route('trainings.index') }}" class="hover:text-white">Formations</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-300">
                <p>&copy; {{ date('Y') }} NABTATY. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <script>
        document.getElementById('mobile-menu-button')?.addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>

    @stack('scripts')
</body>
</html>
