@extends('layouts.app')

@section('title', $work->title . ' - ' . $work->artist->user->name . ' - TrackMusic')

@section('meta')
<meta name="description" content="{{ Str::limit($work->description, 160) }}">
<meta property="og:title" content="{{ $work->title }}">
<meta property="og:description" content="{{ Str::limit($work->description, 160) }}">
<meta property="og:image" content="{{ $work->cover_image ? asset('storage/' . $work->cover_image) : asset('images/default-cover.jpg') }}">
<meta property="og:url" content="{{ url()->current() }}">
@endsection

@section('content')
<div class="bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Breadcrumb -->
        <nav class="flex mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                        <svg class="w-3 h-3 mr-2.5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2A1 1 0 0 0 1 10h2v9a1 1 0 0 0 1 1h4a1 1 0 0 0 1-1v-6h4v6a1 1 0 0 0 1 1h4a1 1 0 0 0 1-1v-9h2a1 1 0 0 0 .707-1.707Z"/>
                        </svg>
                        Accueil
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-3 h-3 text-gray-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/>
                        </svg>
                        <a href="{{ route('catalog.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">
                            Catalogue
                        </a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-3 h-3 text-gray-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/>
                        </svg>
                        <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">{{ Str::limit($work->title, 30) }}</span>
                    </div>
                </li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Informations principales -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <!-- Image de couverture -->
                    <div class="relative">
                        @if($work->cover_image)
                            <img src="{{ asset('storage/' . $work->cover_image) }}"
                                 alt="{{ $work->title }}"
                                 class="w-full h-64 md:h-80 object-cover">
                        @else
                            <div class="w-full h-64 md:h-80 bg-gradient-to-br from-purple-400 to-blue-600 flex items-center justify-center">
                                <div class="text-center text-white">
                                    <svg class="w-16 h-16 mx-auto mb-4 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
                                    </svg>
                                    <p class="text-lg font-medium">{{ ucfirst($work->type) }}</p>
                                </div>
                            </div>
                        @endif

                        <!-- Badge type -->
                        <div class="absolute top-4 left-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                @if($work->type === 'music') bg-purple-100 text-purple-800
                                @elseif($work->type === 'video') bg-blue-100 text-blue-800
                                @else bg-green-100 text-green-800 @endif">
                                {{ ucfirst($work->type) }}
                            </span>
                        </div>

                        <!-- Bouton aperçu -->
                        @if($work->preview_url)
                            <div class="absolute top-4 right-4">
                                <button onclick="playPreview()"
                                        class="bg-white bg-opacity-90 hover:bg-opacity-100 text-gray-900 px-4 py-2 rounded-lg flex items-center space-x-2 transition-all">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/>
                                    </svg>
                                    <span class="text-sm font-medium">Aperçu</span>
                                </button>
                            </div>
                        @endif
                    </div>

                    <div class="p-6">
                        <!-- Titre et artiste -->
                        <div class="mb-4">
                            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $work->title }}</h1>
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('artists.show', $work->artist->user->slug ?? 'artiste') }}"
                                   class="text-lg text-blue-600 hover:text-blue-800 font-medium">
                                    {{ $work->artist->user->name }}
                                </a>
                                @if($work->artist->stage_name && $work->artist->stage_name !== $work->artist->user->name)
                                    <span class="text-gray-500">({{ $work->artist->stage_name }})</span>
                                @endif
                            </div>
                        </div>

                        <!-- Prix et achat -->
                        <div class="flex items-center justify-between mb-6">
                            <div class="flex items-baseline space-x-2">
                                <span class="text-3xl font-bold text-gray-900">{{ number_format($work->price, 0, ',', ' ') }} FCFA</span>
                                @if($userOwns)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Déjà acheté
                                    </span>
                                @endif
                            </div>

                            @if($userOwns)
                                <a href="{{ route('library.show', $userPurchases->first()) }}"
                                   class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 font-medium">
                                    Accéder à ma bibliothèque
                                </a>
                            @else
                                <form method="POST" action="{{ route('cart.add', $work) }}" class="inline">
                                    @csrf
                                    <button type="submit"
                                            class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 font-medium">
                                        Ajouter au panier
                                    </button>
                                </form>
                            @endif
                        </div>

                        <!-- Description -->
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Description</h3>
                            <div class="prose prose-gray max-w-none">
                                {!! nl2br(e($work->description)) !!}
                            </div>
                        </div>

                        <!-- Métadonnées -->
                        @if($work->metadata)
                            <div class="mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-3">Informations</h3>
                                <div class="grid grid-cols-2 gap-4">
                                    @if(isset($work->metadata['duration']))
                                        <div>
                                            <span class="text-sm text-gray-600">Durée</span>
                                            <p class="font-medium">{{ $work->metadata['duration'] }}</p>
                                        </div>
                                    @endif
                                    @if(isset($work->metadata['file_size']))
                                        <div>
                                            <span class="text-sm text-gray-600">Taille</span>
                                            <p class="font-medium">{{ number_format($work->metadata['file_size'] / 1024 / 1024, 1) }} MB</p>
                                        </div>
                                    @endif
                                    @if(isset($work->metadata['format']))
                                        <div>
                                            <span class="text-sm text-gray-600">Format</span>
                                            <p class="font-medium">{{ strtoupper($work->metadata['format']) }}</p>
                                        </div>
                                    @endif
                                    @if(isset($work->metadata['language']))
                                        <div>
                                            <span class="text-sm text-gray-600">Langue</span>
                                            <p class="font-medium">{{ $work->metadata['language'] }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <!-- Catégories -->
                        @if($work->categories->count() > 0)
                            <div class="mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-3">Catégories</h3>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($work->categories as $category)
                                        <a href="{{ route('catalog.index', ['category' => $category->slug]) }}"
                                           class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                               @if($category->type === 'music') bg-purple-100 text-purple-800 hover:bg-purple-200
                                               @elseif($category->type === 'video') bg-blue-100 text-blue-800 hover:bg-blue-200
                                               @else bg-green-100 text-green-800 hover:bg-green-200 @endif">
                                            {{ $category->name }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Statistiques -->
                        <div class="border-t border-gray-200 pt-6">
                            <div class="grid grid-cols-3 gap-4 text-center">
                                <div>
                                    <div class="text-2xl font-bold text-gray-900">{{ number_format($work->purchases_count) }}</div>
                                    <div class="text-sm text-gray-600">Ventes</div>
                                </div>
                                <div>
                                    <div class="text-2xl font-bold text-gray-900">{{ number_format($work->downloads_count) }}</div>
                                    <div class="text-sm text-gray-600">Téléchargements</div>
                                </div>
                                <div>
                                    <div class="text-2xl font-bold text-gray-900">{{ $work->published_at ? $work->published_at->diffForHumans() : 'N/A' }}</div>
                                    <div class="text-sm text-gray-600">Publié</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Artiste -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">À propos de l'artiste</h3>
                    <div class="flex items-center mb-4">
                        <div class="w-16 h-16 bg-gray-300 rounded-full flex items-center justify-center mr-4">
                            <span class="text-gray-600 font-medium text-xl">
                                {{ substr($work->artist->user->name, 0, 1) }}
                            </span>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-900">{{ $work->artist->user->name }}</h4>
                            @if($work->artist->stage_name)
                                <p class="text-sm text-gray-600">{{ $work->artist->stage_name }}</p>
                            @endif
                        </div>
                    </div>

                    @if($work->artist->bio)
                        <p class="text-sm text-gray-700 mb-4">{{ Str::limit($work->artist->bio, 150) }}</p>
                    @endif

                    <div class="flex space-x-2">
                        <a href="{{ route('artists.show', $work->artist->user->slug ?? 'artiste') }}"
                           class="flex-1 bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 text-center text-sm font-medium">
                            Voir le profil
                        </a>
                    </div>
                </div>

                <!-- Œuvres similaires -->
                @if($similarWorks->count() > 0)
                    <div class="bg-white rounded-lg shadow">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900">Œuvres similaires</h3>
                        </div>
                        <div class="divide-y divide-gray-200">
                            @foreach($similarWorks as $relatedWork)
                                <div class="p-4">
                                    <a href="{{ route('works.show', $relatedWork->slug) }}" class="block">
                                        <div class="flex items-center space-x-3">
                                            @if($relatedWork->cover_image)
                                                <img src="{{ asset('storage/' . $relatedWork->cover_image) }}"
                                                     alt="{{ $relatedWork->title }}"
                                                     class="w-12 h-12 object-cover rounded">
                                            @else
                                                <div class="w-12 h-12 bg-gray-200 rounded flex items-center justify-center">
                                                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
                                                    </svg>
                                                </div>
                                            @endif
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium text-gray-900 truncate">{{ $relatedWork->title }}</p>
                                                <p class="text-sm text-gray-600">{{ $relatedWork->artist->user->name }}</p>
                                                <p class="text-sm font-medium text-gray-900">{{ number_format($relatedWork->price, 0, ',', ' ') }} FCFA</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal d'aperçu -->
@if($work->preview_url)
<div id="previewModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Aperçu - {{ $work->title }}</h3>
                <button onclick="closePreview()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="mb-4">
                @if($work->type === 'music')
                    <audio controls class="w-full">
                        <source src="{{ asset('storage/' . $work->preview_url) }}" type="audio/mpeg">
                        Votre navigateur ne supporte pas l'élément audio.
                    </audio>
                @elseif($work->type === 'video')
                    <video controls class="w-full max-h-96">
                        <source src="{{ asset('storage/' . $work->preview_url) }}" type="video/mp4">
                        Votre navigateur ne supporte pas l'élément vidéo.
                    </video>
                @endif
            </div>
            <div class="text-sm text-gray-600 mb-4">
                <p>Ceci est un aperçu limité de l'œuvre. Achetez-la pour accéder à la version complète.</p>
            </div>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script>
function playPreview() {
    const modal = document.getElementById('previewModal');
    if (modal) {
        modal.classList.remove('hidden');
    }
}

function closePreview() {
    const modal = document.getElementById('previewModal');
    if (modal) {
        modal.classList.add('hidden');
        // Arrêter la lecture
        const audio = modal.querySelector('audio');
        const video = modal.querySelector('video');
        if (audio) audio.pause();
        if (video) video.pause();
    }
}

// Fermer le modal en cliquant en dehors
document.addEventListener('click', function(event) {
    const modal = document.getElementById('previewModal');
    if (modal && event.target === modal) {
        closePreview();
    }
});
</script>
@endpush
@endsection