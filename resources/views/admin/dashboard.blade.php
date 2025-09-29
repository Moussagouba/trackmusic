@extends('layouts.app')

@section('title', 'Dashboard Administrateur - TrackMusic')

@section('content')
<div class="bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Dashboard Administrateur</h1>
            <p class="mt-2 text-gray-600">Vue d'ensemble de la plateforme TrackMusic</p>
        </div>

        <!-- Statistiques principales -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Utilisateurs</p>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_users']) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-green-100 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Artistes approuvés</p>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_artists']) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-purple-100 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Œuvres publiées</p>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_works']) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-yellow-100 rounded-lg">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Revenus totaux</p>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_revenue'], 0, ',', ' ') }} FCFA</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graphique des ventes -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Ventes des 7 derniers jours</h2>
            <div class="relative h-80 w-full">
                <canvas id="salesChart" class="w-full h-full"></canvas>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Artistes en attente -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Artistes en attente ({{ $stats['pending_artists'] }})</h2>
                </div>
                <div class="divide-y divide-gray-200">
                    @forelse($pendingArtists as $artist)
                        <div class="p-4 flex items-center justify-between">
                            <div>
                                <p class="font-medium text-gray-900">{{ $artist->user->name }}</p>
                                <p class="text-sm text-gray-600">{{ $artist->stage_name ?? 'Pas de nom de scène' }}</p>
                                <p class="text-xs text-gray-500">{{ $artist->created_at->diffForHumans() }}</p>
                            </div>
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.artists.show', $artist) }}"
                                   class="bg-blue-100 text-blue-700 px-3 py-1 rounded text-sm hover:bg-blue-200">
                                    Voir
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">Aucun artiste en attente</p>
                    @endforelse
                </div>
                @if($pendingArtists->count() > 0)
                    <div class="px-6 py-4 border-t border-gray-200">
                        <a href="{{ route('admin.artists.index', ['status' => 'pending']) }}"
                           class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                            Voir tous les artistes en attente →
                        </a>
                    </div>
                @endif
            </div>

            <!-- Transactions récentes -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Transactions récentes</h2>
                </div>
                <div class="divide-y divide-gray-200">
                    @forelse($recentTransactions as $transaction)
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <p class="font-medium text-gray-900">{{ $transaction->reference }}</p>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @if($transaction->status === 'completed') bg-green-100 text-green-800
                                    @elseif($transaction->status === 'pending') bg-yellow-100 text-yellow-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600">{{ $transaction->user->name }}</p>
                            <p class="text-sm text-gray-500">
                                {{ number_format($transaction->amount, 0, ',', ' ') }} FCFA • {{ $transaction->created_at->diffForHumans() }}
                            </p>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">Aucune transaction récente</p>
                    @endforelse
                </div>
                <div class="px-6 py-4 border-t border-gray-200">
                    <a href="{{ route('admin.transactions.index') }}"
                       class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        Voir toutes les transactions →
                    </a>
                </div>
            </div>
        </div>

        <!-- Top artistes et œuvres -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8">
            <!-- Top artistes -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Top artistes par revenus</h2>
                </div>
                <div class="divide-y divide-gray-200">
                    @forelse($topArtists as $index => $artist)
                        <div class="p-4 flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-purple-600 font-bold text-sm">{{ $index + 1 }}</span>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ $artist->user->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $artist->stage_name ?? 'Artiste' }}</p>
                                </div>
                            </div>
                            <p class="font-semibold text-gray-900">{{ number_format($artist->total_revenue, 0, ',', ' ') }} FCFA</p>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">Aucun artiste avec des ventes</p>
                    @endforelse
                </div>
            </div>

            <!-- Top œuvres -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Top œuvres par ventes</h2>
                </div>
                <div class="divide-y divide-gray-200">
                    @forelse($topWorks as $index => $work)
                        <div class="p-4 flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-blue-600 font-bold text-sm">{{ $index + 1 }}</span>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ Str::limit($work->title, 30) }}</p>
                                    <p class="text-sm text-gray-600">{{ $work->artist->user->name }}</p>
                                </div>
                            </div>
                            <p class="font-semibold text-gray-900">{{ number_format($work->purchases_count) }} ventes</p>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">Aucune œuvre vendue</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Graphique des ventes
        const salesData = @json($salesByDay);

        // Vérifier que les données existent et ne sont pas vides
        if (salesData && salesData.length > 0) {
            const ctx = document.getElementById('salesChart');
            if (ctx) {
                new Chart(ctx.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: salesData.map(item => item.date),
                        datasets: [{
                            label: 'Nombre de ventes',
                            data: salesData.map(item => item.count),
                            borderColor: 'rgb(147, 51, 234)',
                            backgroundColor: 'rgba(147, 51, 234, 0.1)',
                            tension: 0.4,
                            fill: true
                        }, {
                            label: 'Revenus (FCFA)',
                            data: salesData.map(item => item.revenue),
                            borderColor: 'rgb(59, 130, 246)',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            tension: 0.4,
                            fill: true,
                            yAxisID: 'y1'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false,
                        },
                        stacked: false,
                        scales: {
                            x: {
                                display: true,
                                title: {
                                    display: true,
                                    text: 'Date'
                                }
                            },
                            y: {
                                type: 'linear',
                                display: true,
                                position: 'left',
                                title: {
                                    display: true,
                                    text: 'Nombre de ventes'
                                },
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1,
                                    callback: function(value) {
                                        return Math.floor(value);
                                    }
                                }
                            },
                            y1: {
                                type: 'linear',
                                display: true,
                                position: 'right',
                                title: {
                                    display: true,
                                    text: 'Revenus (FCFA)'
                                },
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return (value / 1000).toFixed(0) + 'k FCFA';
                                    }
                                },
                                grid: {
                                    drawOnChartArea: false,
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top'
                            },
                            tooltip: {
                                mode: 'index',
                                intersect: false,
                                callbacks: {
                                    label: function(context) {
                                        let label = context.dataset.label || '';
                                        if (label) {
                                            label += ': ';
                                        }
                                        if (context.datasetIndex === 0) {
                                            label += context.parsed.y + ' vente(s)';
                                        } else {
                                            label += context.parsed.y.toLocaleString() + ' FCFA';
                                        }
                                        return label;
                                    }
                                }
                            }
                        }
                    }
                });
            }
        } else {
            // Afficher un message si pas de données
            const chartContainer = document.getElementById('salesChart').parentElement;
            chartContainer.innerHTML = '<div class="text-center text-gray-500 py-8">Aucune donnée de vente disponible pour les 7 derniers jours</div>';
        }
    });
</script>
@endpush
@endsection