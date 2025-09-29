@extends('layouts.app')

@section('title', 'Artistes - TrackMusic')

@section('meta')
<meta name="description" content="Découvrez tous les artistes de TrackMusic. Musique, vidéos, ebooks - trouvez vos créateurs préférés.">
@endsection

@section('content')
<div class="bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="text-center">
                <h1 class="text-4xl font-bold text-gray-900 mb-4">Nos Artistes</h1>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Découvrez les talents qui font vivre TrackMusic. Des musiciens, vidéastes et auteurs
                    qui partagent leur créativité avec vous.
                </p>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-3xl font-bold text-blue-600 mb-2">{{ $artists->total() }}</div>
                <div class="text-gray-600">Artistes actifs</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-3xl font-bold text-green-600 mb-2">{{ $totalWorks }}</div>
                <div class="text-gray-600">Œuvres publiées</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-3xl font-bold text-purple-600 mb-2">{{ number_format($totalRevenue, 0, ',', ' ') }}</div>
                <div class="text-gray-600">FCFA générés</div>
            </div>
        </div>

        <!-- Liste des artistes -->
        @if($artists->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($artists as $artist)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                        <!-- Avatar et couverture -->
                        <div class="relative">
                            <div class="h-32 bg-gradient-to-r from-blue-400 to-purple-600"></div>
                            <div class="absolute -bottom-8 left-6">
                                <div class="w-16 h-16 bg-gray-300 rounded-full border-4 border-white flex items-center justify-center">
                                    <span class="text-gray-600 font-medium text-xl">
                                        {{ substr($artist->user->name, 0, 1) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="pt-10 px-6 pb-6">
                            <!-- Informations de base -->
                            <div class="mb-4">
                                <h3 class="text-xl font-bold text-gray-900 mb-1">{{ $artist->user->name }}</h3>
                                @if($artist->stage_name && $artist->stage_name !== $artist->user->name)
                                    <p class="text-gray-600 text-sm">{{ $artist->stage_name }}</p>
                                @endif
                                <p class="text-gray-500 text-sm">{{ $artist->user->email }}</p>
                            </div>

                            <!-- Biographie -->
                            @if($artist->bio)
                                <p class="text-gray-700 text-sm mb-4 line-clamp-3">
                                    {{ Str::limit($artist->bio, 120) }}
                                </p>
                            @endif

                            <!-- Statistiques -->
                            <div class="grid grid-cols-3 gap-4 mb-4 text-center">
                                <div>
                                    <div class="text-lg font-bold text-gray-900">{{ $artist->works_count }}</div>
                                    <div class="text-xs text-gray-600">Œuvres</div>
                                </div>
                                <div>
                                    <div class="text-lg font-bold text-gray-900">{{ $artist->works->sum('purchases_count') }}</div>
                                    <div class="text-xs text-gray-600">Ventes</div>
                                </div>
                                <div>
                                    <div class="text-lg font-bold text-gray-900">{{ number_format($artist->works->sum(function($work) { return $work->purchases_count * $work->price; }), 0, ',', ' ') }}</div>
                                    <div class="text-xs text-gray-600">FCFA</div>
                                </div>
                            </div>

                            <!-- Œuvres récentes -->
                            @if(isset($artist->recent_works) && $artist->recent_works->count() > 0)
                                <div class="mb-4">
                                    <h4 class="text-sm font-medium text-gray-900 mb-2">Œuvres récentes</h4>
                                    <div class="space-y-1">
                                        @foreach($artist->recent_works->take(2) as $work)
                                            <div class="flex items-center justify-between text-sm">
                                                <span class="text-gray-700 truncate">{{ $work->title }}</span>
                                                <span class="text-gray-500">{{ number_format($work->price, 0, ',', ' ') }} FCFA</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- Actions -->
                            <div class="flex space-x-2">
                                <a href="{{ route('artists.show', $artist->user->slug ?? 'artiste') }}"
                                   class="flex-1 bg-blue-600 text-white text-center px-4 py-2 rounded-lg hover:bg-blue-700 text-sm font-medium">
                                    Voir le profil
                                </a>
                                @if($artist->works_count > 0)
                                    <a href="{{ route('catalog.index', ['artist' => $artist->user->slug ?? 'artiste']) }}"
                                       class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 text-sm font-medium">
                                        Œuvres
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($artists->hasPages())
                <div class="mt-8">
                    {{ $artists->links() }}
                </div>
            @endif
        @else
            <!-- État vide -->
            <div class="text-center py-12">
                <div class="mx-auto w-24 h-24 bg-gray-200 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun artiste trouvé</h3>
                <p class="text-gray-600 mb-6">
                    Les artistes approuvés apparaîtront ici une fois leur profil validé par notre équipe.
                </p>
                <a href="{{ route('catalog.index') }}"
                   class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-medium">
                    Explorer le catalogue
                </a>
            </div>
        @endif
    </div>
</div>

@push('styles')
<style>
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endpush
@endsection