<nav class="bg-white shadow-lg border-b border-gray-200" x-data="{ open: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-gradient-to-r from-purple-600 to-blue-600 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-sm">TM</span>
                    </div>
                    <span class="text-xl font-bold text-gray-900">TrackMusic</span>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-purple-600 px-3 py-2 text-sm font-medium transition-colors">
                    Accueil
                </a>
                <a href="{{ route('catalog.index') }}" class="text-gray-700 hover:text-purple-600 px-3 py-2 text-sm font-medium transition-colors">
                    Catalogue
                </a>
                <a href="{{ route('artists.index') }}" class="text-gray-700 hover:text-purple-600 px-3 py-2 text-sm font-medium transition-colors">
                    Artistes
                </a>

                <!-- Search Bar -->
                <div class="relative" x-data="{ searchOpen: false }">
                    <button @click="searchOpen = !searchOpen" class="text-gray-700 hover:text-purple-600 p-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>

                    <div x-show="searchOpen" @click.away="searchOpen = false"
                         class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-gray-200 z-50">
                        <div class="p-4">
                            <input type="text"
                                   placeholder="Rechercher des œuvres, artistes..."
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                                   x-data="{ query: '', results: [] }"
                                   x-model="query"
                                   @input.debounce.300ms="fetchResults()">
                            <div x-show="results.length > 0" class="mt-2 max-h-60 overflow-y-auto">
                                <template x-for="result in results" :key="result.id">
                                    <a :href="'/works/' + result.slug" class="block px-3 py-2 hover:bg-gray-50 rounded">
                                        <div class="font-medium" x-text="result.title"></div>
                                        <div class="text-sm text-gray-600" x-text="result.artist"></div>
                                    </a>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                @auth
                    <!-- Cart Link -->
                    <a href="{{ route('cart.index') }}" class="text-gray-700 hover:text-purple-600 px-3 py-2 text-sm font-medium transition-colors flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        Panier
                    </a>

                    <!-- User Menu -->
                    <div class="relative" x-data="{ userMenuOpen: false }">
                        <button @click="userMenuOpen = !userMenuOpen" class="flex items-center space-x-2 text-gray-700 hover:text-purple-600">
                            <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                <span class="text-purple-600 font-medium text-sm">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </span>
                            </div>
                            <span class="text-sm font-medium">{{ auth()->user()->name }}</span>
                        </button>

                        <div x-show="userMenuOpen" @click.away="userMenuOpen = false"
                             class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-50">
                            <div class="py-1">
                                <a href="{{ route('library.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Ma bibliothèque</a>

                                @if(auth()->user()->isArtist())
                                    <div class="border-t border-gray-100 my-1"></div>
                                    <a href="{{ route('artist.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Mon backoffice</a>
                                @endif

                                @if(auth()->user()->isAdmin())
                                    <div class="border-t border-gray-100 my-1"></div>
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Administration</a>
                                @endif

                                <div class="border-t border-gray-100 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}" class="block">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                        Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- Auth Links -->
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-purple-600 px-3 py-2 text-sm font-medium transition-colors">
                            Connexion
                        </a>
                        <a href="{{ route('register') }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-purple-700 transition-colors">
                            S'inscrire
                        </a>
                    </div>
                @endauth
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden flex items-center">
                <button @click="open = !open" class="text-gray-700 hover:text-purple-600 p-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div x-show="open" class="md:hidden border-t border-gray-200 py-4">
            <div class="space-y-2">
                <a href="{{ route('home') }}" class="block px-3 py-2 text-gray-700 hover:text-purple-600">Accueil</a>
                <a href="{{ route('catalog.index') }}" class="block px-3 py-2 text-gray-700 hover:text-purple-600">Catalogue</a>
                <a href="{{ route('artists.index') }}" class="block px-3 py-2 text-gray-700 hover:text-purple-600">Artistes</a>

                @auth
                    <div class="border-t border-gray-100 pt-2 mt-4">
                        <div class="px-3 py-2 text-sm text-gray-600">{{ auth()->user()->name }}</div>
                        <a href="{{ route('cart.index') }}" class="block px-3 py-2 text-gray-700 hover:text-purple-600">Mon panier</a>
                        <a href="{{ route('library.index') }}" class="block px-3 py-2 text-gray-700 hover:text-purple-600">Ma bibliothèque</a>

                        @if(auth()->user()->isArtist())
                            <a href="{{ route('artist.dashboard') }}" class="block px-3 py-2 text-gray-700 hover:text-purple-600">Mon backoffice</a>
                        @endif

                        @if(auth()->user()->isAdmin())
                            <a href="#" class="block px-3 py-2 text-gray-700 hover:text-purple-600">Administration</a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}" class="block">
                            @csrf
                            <button type="submit" class="w-full text-left px-3 py-2 text-gray-700 hover:text-purple-600">
                                Déconnexion
                            </button>
                        </form>
                    </div>
                @else
                    <div class="border-t border-gray-100 pt-2 mt-4 space-y-2">
                        <a href="{{ route('login') }}" class="block px-3 py-2 text-gray-700 hover:text-purple-600">Connexion</a>
                        <a href="{{ route('register') }}" class="block px-3 py-2 bg-purple-600 text-white rounded-lg text-center">S'inscrire</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>