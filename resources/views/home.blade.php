@extends('layouts.app')

@section('title', 'Accueil - Découvrez des artistes africains')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-purple-600 via-blue-600 to-indigo-700 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">
                Découvrez et soutenez<br>
                <span class="text-yellow-300">les artistes africains</span>
            </h1>
            <p class="text-xl md:text-2xl mb-8 text-blue-100 max-w-3xl mx-auto">
                La première plateforme dédiée aux talents musicaux africains.
                Achetez musique, vidéos et ebooks directement auprès des artistes.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('catalog.index') }}"
                   class="bg-white text-purple-600 px-8 py-4 rounded-lg font-semibold text-lg hover:bg-gray-50 transition-colors">
                    Explorer le catalogue
                </a>
                <a href="{{ route('artists.index') }}"
                   class="border-2 border-white text-white px-8 py-4 rounded-lg font-semibold text-lg hover:bg-white hover:text-purple-600 transition-colors">
                    Découvrir les artistes
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Statistiques -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-3xl md:text-4xl font-bold text-purple-600 mb-2">{{ number_format($stats['total_works']) }}</div>
                <div class="text-gray-600">Œuvres disponibles</div>
            </div>
            <div>
                <div class="text-3xl md:text-4xl font-bold text-blue-600 mb-2">{{ number_format($stats['total_artists']) }}</div>
                <div class="text-gray-600">Artistes actifs</div>
            </div>
            <div>
                <div class="text-3xl md:text-4xl font-bold text-green-600 mb-2">{{ number_format($stats['total_sales']) }}</div>
                <div class="text-gray-600">Ventes réalisées</div>
            </div>
            <div>
                <div class="text-3xl md:text-4xl font-bold text-orange-600 mb-2">Wave</div>
                <div class="text-gray-600">Paiement mobile</div>
            </div>
        </div>
    </div>
</section>

<!-- Œuvres populaires -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Œuvres populaires</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Découvrez les créations les plus appréciées par notre communauté
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($popularWorks as $work)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                    <div class="aspect-square bg-gray-200 relative">
                        @if($work->cover_image)
                            <img src="{{ asset('storage/' . $work->cover_image) }}"
                                 alt="{{ $work->title }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-purple-400 to-blue-500 flex items-center justify-center">
                                <div class="text-white text-4xl font-bold">
                                    {{ strtoupper(substr($work->title, 0, 1)) }}
                                </div>
                            </div>
                        @endif

                        <div class="absolute top-2 right-2">
                            <span class="bg-black bg-opacity-70 text-white px-2 py-1 rounded text-xs">
                                {{ ucfirst($work->type) }}
                            </span>
                        </div>
                    </div>

                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900 mb-1 truncate">
                            <a href="{{ route('works.show', $work->slug) }}" class="hover:text-purple-600">
                                {{ $work->title }}
                            </a>
                        </h3>
                        <p class="text-sm text-gray-600 mb-2">
                            {{ $work->artist->stage_name ?? $work->artist->user->name }}
                        </p>
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-purple-600">{{ number_format($work->price, 0, ',', ' ') }} FCFA</span>
                            <span class="text-sm text-gray-500">{{ $work->purchases_count }} ventes</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('catalog.index') }}"
               class="bg-purple-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-purple-700 transition-colors">
                Voir tout le catalogue
            </a>
        </div>
    </div>
</section>

<!-- Nouvelles œuvres -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Nouveautés</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Les dernières créations ajoutées à notre plateforme
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($newWorks as $work)
                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                    <div class="aspect-square bg-gray-200 relative">
                        @if($work->cover_image)
                            <img src="{{ asset('storage/' . $work->cover_image) }}"
                                 alt="{{ $work->title }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-green-400 to-blue-500 flex items-center justify-center">
                                <div class="text-white text-4xl font-bold">
                                    {{ strtoupper(substr($work->title, 0, 1)) }}
                                </div>
                            </div>
                        @endif

                        <div class="absolute top-2 left-2">
                            <span class="bg-green-500 text-white px-2 py-1 rounded text-xs font-medium">
                                Nouveau
                            </span>
                        </div>
                    </div>

                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900 mb-1 truncate">
                            <a href="{{ route('works.show', $work->slug) }}" class="hover:text-purple-600">
                                {{ $work->title }}
                            </a>
                        </h3>
                        <p class="text-sm text-gray-600 mb-2">
                            {{ $work->artist->stage_name ?? $work->artist->user->name }}
                        </p>
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-purple-600">{{ number_format($work->price, 0, ',', ' ') }} FCFA</span>
                            <span class="text-sm text-gray-500">{{ $work->type }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Artistes populaires -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Artistes populaires</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Découvrez les artistes qui font vibrer notre communauté
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($popularArtists as $artist)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                    <div class="p-6 text-center">
                        <div class="w-20 h-20 bg-gradient-to-r from-purple-400 to-blue-500 rounded-full mx-auto mb-4 flex items-center justify-center">
                            <span class="text-white text-2xl font-bold">
                                {{ strtoupper(substr($artist->user->name, 0, 1)) }}
                            </span>
                        </div>

                        <h3 class="text-xl font-semibold text-gray-900 mb-2">
                            <a href="{{ route('artists.show', $artist->user->name) }}" class="hover:text-purple-600">
                                {{ $artist->stage_name ?? $artist->user->name }}
                            </a>
                        </h3>

                        @if($artist->bio)
                            <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ Str::limit($artist->bio, 100) }}</p>
                        @endif

                        <div class="flex justify-center space-x-4 text-sm text-gray-500">
                            <span>{{ $artist->works->count() }} œuvres</span>
                            <span>{{ $artist->total_sales ?? 0 }} ventes</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('artists.index') }}"
               class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                Voir tous les artistes
            </a>
        </div>
    </div>
</section>

<!-- Catégories populaires -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Explorer par catégories</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Trouvez exactement ce que vous cherchez
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($popularCategories as $category)
                <a href="{{ route('catalog.index', ['category' => $category->slug]) }}"
                   class="bg-gradient-to-r from-purple-500 to-blue-500 text-white p-6 rounded-lg hover:from-purple-600 hover:to-blue-600 transition-all transform hover:scale-105">
                    <div class="text-center">
                        <div class="text-2xl mb-2">
                            @switch($category->type)
                                @case('music')
                                    🎵
                                    @break
                                @case('video')
                                    🎬
                                    @break
                                @case('ebook')
                                    📚
                                    @break
                            @endswitch
                        </div>
                        <h3 class="font-semibold mb-1">{{ $category->name }}</h3>
                        <p class="text-sm opacity-90">{{ $category->works_count }} œuvres</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-gradient-to-r from-purple-600 to-blue-600 text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">
            Vous êtes artiste ?
        </h2>
        <p class="text-xl mb-8 text-blue-100">
            Rejoignez notre plateforme et commencez à vendre vos créations.
            Zéro commission sur vos 100 premières ventes !
        </p>
        <a href="#"
           class="bg-white text-purple-600 px-8 py-4 rounded-lg font-semibold text-lg hover:bg-gray-50 transition-colors inline-block">
            Devenir artiste
        </a>
    </div>
</section>
@endsection