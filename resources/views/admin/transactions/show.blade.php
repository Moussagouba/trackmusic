@extends('layouts.app')

@section('title', 'Transaction ' . $transaction->reference . ' - TrackMusic')

@section('content')
<div class="bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Transaction {{ $transaction->reference }}</h1>
                    <p class="mt-2 text-gray-600">Détails et gestion de la transaction</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.transactions.index') }}"
                       class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200">
                        ← Retour à la liste
                    </a>
                    @if($transaction->status === 'completed')
                        <form method="POST" action="{{ route('admin.transactions.refund', $transaction) }}" class="inline">
                            @csrf
                            <div class="flex items-center space-x-2">
                                <input type="number" name="amount" step="0.01" max="{{ $transaction->amount }}"
                                       placeholder="Montant (optionnel)"
                                       class="border border-gray-300 rounded px-3 py-2 text-sm w-32">
                                <input type="text" name="reason" required
                                       placeholder="Raison du remboursement"
                                       class="border border-gray-300 rounded px-3 py-2 text-sm">
                                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 text-sm"
                                        onclick="return confirm('Êtes-vous sûr de vouloir rembourser cette transaction ?')">
                                    Rembourser
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- Informations principales -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
            <!-- Détails de la transaction -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Informations de la transaction</h2>
                    </div>
                    <div class="px-6 py-4 space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Référence</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $transaction->reference }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Statut</label>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @if($transaction->status === 'completed') bg-green-100 text-green-800
                                    @elseif($transaction->status === 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($transaction->status === 'failed') bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Montant</label>
                                <p class="mt-1 text-sm text-gray-900">{{ number_format($transaction->amount, 0, ',', ' ') }} {{ $transaction->currency }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Provider</label>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ ucfirst($transaction->payment_provider) }}
                                </span>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Date de création</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $transaction->created_at->format('d/m/Y H:i:s') }}</p>
                            </div>
                            @if($transaction->paid_at)
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Date de paiement</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $transaction->paid_at->format('d/m/Y H:i:s') }}</p>
                            </div>
                            @endif
                            @if($transaction->phone)
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Téléphone</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $transaction->phone }}</p>
                            </div>
                            @endif
                            @if($transaction->provider_transaction_id)
                            <div>
                                <label class="block text-sm font-medium text-gray-700">ID Provider</label>
                                <p class="mt-1 text-sm text-gray-900 font-mono">{{ $transaction->provider_transaction_id }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Articles achetés -->
                <div class="bg-white rounded-lg shadow mt-6">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Articles achetés ({{ $transaction->purchases->count() }})</h2>
                    </div>
                    <div class="divide-y divide-gray-200">
                        @forelse($transaction->purchases as $purchase)
                            <div class="p-6">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        @if($purchase->work->cover_image)
                                            <img class="w-16 h-16 object-cover rounded-lg mr-4"
                                                 src="{{ asset('storage/' . $purchase->work->cover_image) }}"
                                                 alt="{{ $purchase->work->title }}">
                                        @else
                                            <div class="w-16 h-16 bg-gray-200 rounded-lg mr-4 flex items-center justify-center">
                                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
                                                </svg>
                                            </div>
                                        @endif
                                        <div>
                                            <h3 class="text-lg font-medium text-gray-900">{{ $purchase->work->title }}</h3>
                                            <p class="text-sm text-gray-600">Par {{ $purchase->work->artist->user->name }}</p>
                                            <p class="text-sm text-gray-500">{{ ucfirst($purchase->work->type) }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-lg font-medium text-gray-900">{{ number_format($purchase->price_paid, 0, ',', ' ') }} {{ $purchase->currency }}</p>
                                        <p class="text-sm text-gray-500">{{ $purchase->purchased_at->format('d/m/Y H:i') }}</p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 text-center py-8">Aucun article trouvé</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Informations utilisateur et statistiques -->
            <div class="space-y-6">
                <!-- Informations utilisateur -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Client</h2>
                    </div>
                    <div class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-gray-300 rounded-full flex items-center justify-center mr-4">
                                <span class="text-gray-600 font-medium text-lg">
                                    {{ substr($transaction->user->name, 0, 1) }}
                                </span>
                            </div>
                            <div>
                                <h3 class="text-lg font-medium text-gray-900">{{ $transaction->user->name }}</h3>
                                <p class="text-sm text-gray-600">{{ $transaction->user->email }}</p>
                                @if($transaction->user->phone)
                                    <p class="text-sm text-gray-600">{{ $transaction->user->phone }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <p class="text-sm text-gray-600">
                                Membre depuis le {{ $transaction->user->created_at->format('d/m/Y') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Statistiques financières -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Répartition des revenus</h2>
                    </div>
                    <div class="px-6 py-4 space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Montant total</span>
                            <span class="text-sm font-medium">{{ number_format($transaction->amount, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Commission plateforme ({{ config('payment.commission_rate') }}%)</span>
                            <span class="text-sm font-medium text-red-600">-{{ number_format($stats['platform_fee'], 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="border-t border-gray-200 pt-2 flex justify-between">
                            <span class="text-sm font-medium text-gray-900">Revenus artistes</span>
                            <span class="text-sm font-medium text-green-600">{{ number_format($stats['artist_earnings'], 0, ',', ' ') }} FCFA</span>
                        </div>
                    </div>
                </div>

                <!-- Actions rapides -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Actions</h2>
                    </div>
                    <div class="px-6 py-4 space-y-3">
                        @if($transaction->status === 'pending')
                            <form method="POST" action="{{ route('admin.transactions.mark-completed', $transaction) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700"
                                        onclick="return confirm('Marquer cette transaction comme complétée ?')">
                                    Marquer comme complétée
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.transactions.mark-failed', $transaction) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700"
                                        onclick="return confirm('Marquer cette transaction comme échouée ?')">
                                    Marquer comme échouée
                                </button>
                            </form>
                        @elseif($transaction->status === 'failed')
                            <form method="POST" action="{{ route('admin.transactions.retry', $transaction) }}">
                                @csrf
                                @method('POST')
                                <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700"
                                        onclick="return confirm('Créer une nouvelle transaction pour cette commande ?')">
                                    Retenter le paiement
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('admin.transactions.index') }}"
                           class="w-full bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 text-center block">
                            Retour à la liste
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Données techniques (pour debug) -->
        @if(config('app.debug') && $transaction->payment_data)
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Données techniques (Debug)</h2>
            </div>
            <div class="px-6 py-4">
                <pre class="bg-gray-100 p-4 rounded text-xs overflow-x-auto">{{ json_encode($transaction->payment_data, JSON_PRETTY_PRINT) }}</pre>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection