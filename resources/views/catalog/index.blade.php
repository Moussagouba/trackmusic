@extends('layouts.app')

@section('title', 'Catalogue - TrackMusic')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header avec recherche principale -->
    <div class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Catalogue</h1>
                    <p class="text-gray-600 mt-1">{{ $stats['total_works'] }} œuvres disponibles</p>
                </div>

                <!-- Barre de recherche principale -->
                <div class="flex-1 max-w-lg">
                    <form method="GET" action="{{ route('catalog.index') }}" class="relative">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Rechercher des œuvres, artistes..."
                               class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               autocomplete="off">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input type="hidden" name="type" value="{{ request('type') }}">
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Filtres latéraux -->
            <div class="lg:w-80 flex-shrink-0">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 sticky top-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Filtres</h3>

                    <form method="GET" action="{{ route('catalog.index') }}" class="space-y-6">
                        <!-- Type de contenu -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Type de contenu</label>
                            <div class="space-y-2">
                                @foreach(['music' => 'Musique', 'video' => 'Vidéo', 'ebook' => 'Ebook'] as $type => $label)
                                <label class="flex items-center">
                                    <input type="radio"
                                           name="type"
                                           value="{{ $type }}"
                                           {{ request('type') === $type ? 'checked' : '' }}
                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                                    <span class="ml-2 text-sm text-gray-700">{{ $label }}</span>
                                </label>
                                @endforeach
                                <label class="flex items-center">
                                    <input type="radio"
                                           name="type"
                                           value=""
                                           {{ !request('type') ? 'checked' : '' }}
                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                                    <span class="ml-2 text-sm text-gray-700">Tous</span>
                                </label>
                            </div>
                        </div>

                        <!-- Catégories -->
                        @if($categories->isNotEmpty())
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Catégories</label>
                            <div class="space-y-2 max-h-48 overflow-y-auto">
                                @foreach($categories as $type => $cats)
                                <div class="border-t pt-2 first:border-t-0 first:pt-0">
                                    <h4 class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-2">{{ ucfirst($type) }}</h4>
                                    @foreach($cats as $category)
                                    <label class="flex items-center">
                                        <input type="radio"
                                               name="category"
                                               value="{{ $category->slug }}"
                                               {{ request('category') === $category->slug ? 'checked' : '' }}
                                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                                        <span class="ml-2 text-sm text-gray-700">{{ $category->name }}</span>
                                    </label>
                                    @endforeach
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Prix -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Prix (FCFA)</label>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="number"
                                       name="price_min"
                                       value="{{ request('price_min') }}"
                                       placeholder="Min"
                                       class="px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-blue-500 focus:border-blue-500">
                                <input type="number"
                                       name="price_max"
                                       value="{{ request('price_max') }}"
                                       placeholder="Max"
                                       class="px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>

                        <!-- Artiste -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Artiste</label>
                            <input type="text"
                                   name="artist"
                                   value="{{ request('artist') }}"
                                   placeholder="Nom de l'artiste"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <!-- Date de publication -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Date de publication</label>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="date"
                                       name="date_from"
                                       value="{{ request('date_from') }}"
                                       class="px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-blue-500 focus:border-blue-500">
                                <input type="date"
                                       name="date_to"
                                       value="{{ request('date_to') }}"
                                       class="px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>

                        <!-- Boutons -->
                        <div class="flex gap-2 pt-4 border-t">
                            <button type="submit"
                                    class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                Appliquer
                            </button>
                            <a href="{{ route('catalog.index') }}"
                               class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                Réinitialiser
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Résultats -->
            <div class="flex-1">
                <!-- Barre d'outils -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <!-- Tri -->
                        <div class="flex items-center gap-4">
                            <span class="text-sm text-gray-600">Trier par :</span>
                            <select name="sort"
                                    onchange="this.form.submit()"
                                    class="border border-gray-300 rounded-md px-3 py-1 text-sm focus:ring-blue-500 focus:border-blue-500">
                                <form method="GET" action="{{ route('catalog.index') }}" class="inline">
                                    @foreach(request()->query() as $key => $value)
                                        @if($key !== 'sort')
                                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                        @endif
                                    @endforeach
                                    <select name="sort" onchange="this.form.submit()" class="border border-gray-300 rounded-md px-3 py-1 text-sm focus:ring-blue-500 focus:border-blue-500">
                                        <option value="relevance" {{ request('sort', 'relevance') === 'relevance' ? 'selected' : '' }}>Pertinence</option>
                                        <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Plus récent</option>
                                        <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Plus populaire</option>
                                        <option value="price_low" {{ request('sort') === 'price_low' ? 'selected' : '' }}>Prix croissant</option>
                                        <option value="price_high" {{ request('sort') === 'price_high' ? 'selected' : '' }}>Prix décroissant</option>
                                    </select>
                                </form>
                            </select>
                        </div>

                        <!-- Nombre par page -->
                        <div class="flex items-center gap-4">
                            <span class="text-sm text-gray-600">Afficher :</span>
                            <form method="GET" action="{{ route('catalog.index') }}" class="inline">
                                @foreach(request()->query() as $key => $value)
                                    @if($key !== 'per_page')
                                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                    @endif
                                @endforeach
                                <select name="per_page" onchange="this.form.submit()" class="border border-gray-300 rounded-md px-3 py-1 text-sm focus:ring-blue-500 focus:border-blue-500">
                                    <option value="12" {{ request('per_page', 20) == 12 ? 'selected' : '' }}>12</option>
                                    <option value="20" {{ request('per_page', 20) == 20 ? 'selected' : '' }}>20</option>
                                    <option value="36" {{ request('per_page', 20) == 36 ? 'selected' : '' }}>36</option>
                                    <option value="60" {{ request('per_page', 20) == 60 ? 'selected' : '' }}>60</option>
                                </select>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Grille des œuvres -->
                @if($works->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($works as $work)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow duration-200">
                        <!-- Image de couverture -->
                        <div class="aspect-square bg-gray-200 relative">
                            @if($work->cover_image)
                                <img src="{{ \Storage::url($work->cover_image) }}"
                                     alt="{{ $work->title }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
                                    </svg>
                                </div>
                            @endif

                            <!-- Badge type -->
                            <div class="absolute top-2 left-2">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                    @if($work->type === 'music') bg-purple-100 text-purple-800
                                    @elseif($work->type === 'video') bg-blue-100 text-blue-800
                                    @else bg-green-100 text-green-800 @endif">
                                    @switch($work->type)
                                        @case('music') 🎵 Musique
                                        @break
                                        @case('video') 🎬 Vidéo
                                        @break
                                        @case('ebook') 📖 Ebook
                                    @endswitch
                                </span>
                            </div>

                            <!-- Bouton aperçu -->
                            @if($work->preview_url)
                            <div class="absolute bottom-2 right-2">
                                <button onclick="playPreview('{{ $work->slug }}')"
                                        class="bg-white bg-opacity-90 hover:bg-opacity-100 p-2 rounded-full shadow-md transition-all duration-200">
                                    <svg class="w-4 h-4 text-gray-700" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z"/>
                                    </svg>
                                </button>
                            </div>
                            @endif
                        </div>

                        <!-- Contenu -->
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-900 mb-1 line-clamp-2">
                                <a href="{{ route('works.show', $work->slug) }}" class="hover:text-blue-600">
                                    {{ $work->title }}
                                </a>
                            </h3>

                            <p class="text-sm text-gray-600 mb-2">
                                {{ $work->artist->stage_name ?? $work->artist->user->name }}
                            </p>

                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="text-lg font-bold text-gray-900">
                                        {{ number_format($work->price, 0, ',', ' ') }} FCFA
                                    </span>
                                    @if($work->purchases_count > 0)
                                    <span class="text-xs text-gray-500">
                                        ({{ $work->purchases_count }} vente{{ $work->purchases_count > 1 ? 's' : '' }})
                                    </span>
                                    @endif
                                </div>

                                <a href="{{ route('works.show', $work->slug) }}"
                                   class="bg-blue-600 text-white px-3 py-1 rounded-md text-sm font-medium hover:bg-blue-700 transition-colors duration-200">
                                    Voir détails
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $works->withQueryString()->links() }}
                </div>
                @else
                <!-- Aucun résultat -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6-4h6m2 5.291A7.962 7.962 0 0112 15c-2.34 0-4.29-.966-5.5-2.5"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Aucune œuvre trouvée</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Essayez de modifier vos critères de recherche ou de supprimer certains filtres.
                    </p>
                    <div class="mt-6">
                        <a href="{{ route('catalog.index') }}"
                           class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Réinitialiser les filtres
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal d'aperçu audio/vidéo -->
<div id="previewModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg max-w-2xl w-full max-h-[80vh] overflow-hidden">
            <div class="p-4 border-b">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold">Aperçu</h3>
                    <button onclick="closePreview()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <div id="previewContent" class="p-4">
                <!-- Le contenu sera chargé dynamiquement -->
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function playPreview(slug) {
    fetch(`/works/${slug}/preview`)
        .then(response => response.blob())
        .then(blob => {
            const url = URL.createObjectURL(blob);
            const modal = document.getElementById('previewModal');
            const content = document.getElementById('previewContent');

            // Créer un élément audio/vidéo selon le type
            const audio = document.createElement('audio');
            audio.src = url;
            audio.controls = true;
            audio.className = 'w-full';

            content.innerHTML = '';
            content.appendChild(audio);

            modal.classList.remove('hidden');
            audio.play();
        })
        .catch(error => {
            console.error('Erreur lors du chargement de l\'aperçu:', error);
            alert('Aperçu non disponible');
        });
}

function closePreview() {
    const modal = document.getElementById('previewModal');
    const content = document.getElementById('previewContent');

    modal.classList.add('hidden');
    content.innerHTML = '';

    // Arrêter tous les médias
    const media = content.querySelectorAll('audio, video');
    media.forEach(m => m.pause());
}
</script>
@endpush
@endsection