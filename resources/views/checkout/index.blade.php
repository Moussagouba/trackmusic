@extends('layouts.app')

@section('title', 'Paiement - TrackMusic')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Finaliser votre achat</h1>
        <p class="mt-2 text-gray-600">Vérifiez vos informations avant de procéder au paiement</p>
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <!-- Résumé de la commande -->
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Résumé de la commande</h2>

            <div class="space-y-4">
                @foreach($cartItems as $item)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-gray-200 rounded-lg overflow-hidden mr-4">
                                @if($item['work']->cover_image)
                                    <img src="{{ asset('storage/' . $item['work']->cover_image) }}"
                                         alt="{{ $item['work']->title }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-purple-400 to-blue-500 flex items-center justify-center">
                                        <span class="text-white font-bold text-sm">
                                            {{ substr($item['work']->title, 0, 2) }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <h3 class="font-medium text-gray-900">{{ $item['work']->title }}</h3>
                                <p class="text-sm text-gray-600">
                                    {{ $item['work']->artist->stage_name ?? $item['work']->artist->user->name }}
                                </p>
                            </div>
                        </div>
                        <span class="font-semibold text-gray-900">
                            {{ number_format($item['price'], 0, ',', ' ') }} FCFA
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="border-t border-gray-200 mt-4 pt-4">
                <div class="flex justify-between items-center">
                    <span class="text-lg font-semibold text-gray-900">Total</span>
                    <span class="text-2xl font-bold text-purple-600">
                        {{ number_format($total, 0, ',', ' ') }} FCFA
                    </span>
                </div>
            </div>
        </div>

        <!-- Formulaire de paiement -->
        <form action="{{ route('checkout.process') }}" method="POST" class="p-6">
            @csrf

            <h2 class="text-lg font-semibold text-gray-900 mb-4">Informations de paiement</h2>

            <!-- Numéro de téléphone -->
            <div class="mb-6">
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                    Numéro de téléphone Wave *
                </label>
                <input type="tel"
                       id="phone"
                       name="phone"
                       value="{{ old('phone', auth()->user()->phone) }}"
                       required
                       placeholder="77 123 45 67"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('phone') border-red-300 @enderror">
                @error('phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-600">
                    Numéro associé à votre compte Wave pour recevoir la demande de paiement
                </p>
            </div>

            <!-- Informations importantes -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800">
                            Comment ça marche ?
                        </h3>
                        <div class="mt-2 text-sm text-blue-700">
                            <ol class="list-decimal list-inside space-y-1">
                                <li>Cliquez sur "Payer avec Wave"</li>
                                <li>Confirmez le paiement sur votre application Wave</li>
                                <li>Recevez vos œuvres immédiatement après validation</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Conditions -->
            <div class="flex items-center mb-6">
                <input id="terms"
                       name="terms"
                       type="checkbox"
                       required
                       class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded">
                <label for="terms" class="ml-2 block text-sm text-gray-900">
                    J'accepte les
                    <a href="#" class="text-purple-600 hover:text-purple-500">conditions générales de vente</a>
                </label>
            </div>

            <!-- Boutons d'action -->
            <div class="flex space-x-4">
                <a href="{{ route('cart.index') }}"
                   class="flex-1 bg-gray-200 text-gray-700 py-3 px-4 rounded-lg font-medium text-center hover:bg-gray-300 transition-colors">
                    Retour au panier
                </a>

                <button type="submit"
                        class="flex-1 bg-purple-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-purple-700 transition-colors flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                    </svg>
                    Payer avec Wave
                </button>
            </div>
        </form>
    </div>

    <!-- Garanties -->
    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="text-center">
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h3 class="font-semibold text-gray-900 mb-2">Paiement sécurisé</h3>
            <p class="text-sm text-gray-600">Vos données sont protégées par Wave</p>
        </div>

        <div class="text-center">
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
            </div>
            <h3 class="font-semibold text-gray-900 mb-2">Téléchargement instantané</h3>
            <p class="text-sm text-gray-600">Accès immédiat après paiement</p>
        </div>

        <div class="text-center">
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                </svg>
            </div>
            <h3 class="font-semibold text-gray-900 mb-2">Support technique</h3>
            <p class="text-sm text-gray-600">Aide disponible 7j/7</p>
        </div>
    </div>
</div>
@endsection