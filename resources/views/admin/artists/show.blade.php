@extends('layouts.app')

@section('title', 'Artiste ' . $artist->user->name . ' - Administration - TrackMusic')

@section('content')
<div class="bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Artiste : {{ $artist->user->name }}</h1>
                    <p class="mt-2 text-gray-600">Gestion et validation de l'artiste</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.artists.index') }}"
                       class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200">
                        ← Retour à la liste
                    </a>
                    @if($artist->status === 'pending')
                        <form method="POST" action="{{ route('admin.artists.approve', $artist) }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                                Approuver
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.artists.reject', $artist) }}" class="inline">
                            @csrf
                            <input type="text" name="reason" placeholder="Raison du rejet" required
                                   class="border border-gray-300 rounded px-3 py-2 text-sm mr-2">
                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                                Rejeter
                            </button>
                        </form>
                    @elseif($artist->status === 'approved')
                        <form method="POST" action="{{ route('admin.artists.suspend', $artist) }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
                                Suspendre
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.artists.reactivate', $artist) }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                                Réactiver
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Informations principales -->
            <div class="lg:col-span-2">
                <!-- Statut et informations -->
                <div class="bg-white rounded-lg shadow mb-6">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Informations générales</h2>
                    </div>
                    <div class="px-6 py-4">
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nom d'utilisateur</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $artist->user->name }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $artist->user->email }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Téléphone</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $artist->user->phone ?? 'Non fourni' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nom de scène</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $artist->stage_name ?? 'Non défini' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Statut</label>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @if($artist->status === 'approved') bg-green-100 text-green-800
                                    @elseif($artist->status === 'pending') bg-yellow-100 text-yellow-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($artist->status) }}
                                </span>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Commission</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $artist->commission_rate }}%</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Date d'inscription</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $artist->created_at->format('d/m/Y') }}</p>
                            </div>
                            @if($artist->approved_at)
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Date d'approbation</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $artist->approved_at->format('d/m/Y') }}</p>
                            </div>
                            @endif
                        </div>

                        @if($artist->rejection_reason)
                            <div class="mt-4 p-4 bg-red-50 border border-red-200 rounded">
                                <h4 class="text-sm font-medium text-red-800">Raison du rejet</h4>
                                <p class="mt-1 text-sm text-red-700">{{ $artist->rejection_reason }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Biographie -->
                @if($artist->bio)
                <div class="bg-white rounded-lg shadow mb-6">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Biographie</h2>
                    </div>
                    <div class="px-6 py-4">
                        <p class="text-gray-700">{{ $artist->bio }}</p>
                    </div>
                </div>
                @endif

                <!-- Statistiques -->
                <div class="bg-white rounded-lg shadow mb-6">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Statistiques</h2>
                    </div>
                    <div class="px-6 py-4">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div class="text-center">
                                <div class="text-2xl font-bold text-gray-900">{{ $stats['total_works'] }}</div>
                                <div class="text-sm text-gray-600">Œuvres totales</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-gray-900">{{ $stats['published_works'] }}</div>
                                <div class="text-sm text-gray-600">Œuvres publiées</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_sales']) }}</div>
                                <div class="text-sm text-gray-600">Ventes totales</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_revenue'], 0, ',', ' ') }} FCFA</div>
                                <div class="text-sm text-gray-600">Revenus totaux</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Œuvres récentes -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Œuvres récentes ({{ $recentWorks->count() }})</h2>
                    </div>
                    <div class="divide-y divide-gray-200">
                        @forelse($recentWorks as $work)
                            <div class="p-4 flex items-center justify-between">
                                <div class="flex items-center">
                                    @if($work->cover_image)
                                        <img src="{{ asset('storage/' . $work->cover_image) }}"
                                             alt="{{ $work->title }}"
                                             class="w-12 h-12 object-cover rounded mr-4">
                                    @else
                                        <div class="w-12 h-12 bg-gray-200 rounded mr-4 flex items-center justify-center">
                                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
                                            </svg>
                                        </div>
                                    @endif
                                    <div>
                                        <h3 class="text-sm font-medium text-gray-900">{{ $work->title }}</h3>
                                        <p class="text-sm text-gray-600">{{ ucfirst($work->type) }} • {{ $work->status }}</p>
                                        <p class="text-xs text-gray-500">{{ $work->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium text-gray-900">{{ number_format($work->price, 0, ',', ' ') }} FCFA</p>
                                    <p class="text-sm text-gray-600">{{ $work->purchases_count }} ventes</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 text-center py-8">Aucune œuvre trouvée</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Actions rapides -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Actions</h2>
                    </div>
                    <div class="px-6 py-4 space-y-3">
                        <form method="POST" action="{{ route('admin.artists.commission', $artist) }}">
                            @csrf
                            <div class="flex items-center space-x-2">
                                <input type="number" name="commission_rate" step="0.01" min="0" max="50"
                                       value="{{ $artist->commission_rate }}"
                                       class="flex-1 border border-gray-300 rounded px-3 py-2 text-sm">
                                <span class="text-sm text-gray-600">%</span>
                                <button type="submit" class="bg-blue-600 text-white px-3 py-2 rounded text-sm hover:bg-blue-700">
                                    Modifier
                                </button>
                            </div>
                        </form>

                        <a href="{{ route('artists.show', $artist->user->slug ?? 'artiste') }}"
                           target="_blank"
                           class="w-full bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 text-center text-sm font-medium block">
                            Voir le profil public
                        </a>
                    </div>
                </div>

                <!-- Revenus et paiements -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Revenus et paiements</h2>
                    </div>
                    <div class="px-6 py-4 space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Revenus totaux</span>
                            <span class="text-sm font-medium">{{ number_format($stats['total_revenue'], 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Commission plateforme</span>
                            <span class="text-sm font-medium text-red-600">
                                -{{ number_format($stats['total_revenue'] * ($artist->commission_rate / 100), 0, ',', ' ') }} FCFA
                            </span>
                        </div>
                        <div class="border-t border-gray-200 pt-2 flex justify-between">
                            <span class="text-sm font-medium text-gray-900">Revenus nets</span>
                            <span class="text-sm font-medium text-green-600">
                                {{ number_format($stats['total_revenue'] * (1 - $artist->commission_rate / 100), 0, ',', ' ') }} FCFA
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Historique des statuts -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Historique</h2>
                    </div>
                    <div class="px-6 py-4">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">Inscription</span>
                                <span class="text-sm text-gray-900">{{ $artist->created_at->format('d/m/Y') }}</span>
                            </div>
                            @if($artist->approved_at)
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Approbation</span>
                                    <span class="text-sm text-gray-900">{{ $artist->approved_at->format('d/m/Y') }}</span>
                                </div>
                            @endif
                            @if($artist->status === 'rejected')
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-red-600">Rejet</span>
                                    <span class="text-sm text-red-900">{{ $artist->updated_at->format('d/m/Y') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection