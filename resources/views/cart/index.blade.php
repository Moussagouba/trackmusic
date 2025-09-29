@extends('layouts.app')

@section('title', 'Mon panier - TrackMusic')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Mon panier</h1>
        <p class="mt-2 text-gray-600">Vérifiez vos œuvres avant de procéder au paiement</p>
    </div>

    @if(empty($cartItems))
        <!-- Panier vide -->
        <div class="text-center py-16">
            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-semibold text-gray-900 mb-4">Votre panier est vide</h2>
            <p class="text-gray-600 mb-8">Découvrez et ajoutez des œuvres à votre panier</p>
            <a href="{{ route('catalog.index') }}"
               class="bg-purple-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-purple-700 transition-colors">
                Explorer le catalogue
            </a>
        </div>
    @else
        <!-- Contenu du panier -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="divide-y divide-gray-200">
                @foreach($cartItems as $item)
                    <div class="p-6 flex items-center">
                        <div class="flex-shrink-0 w-16 h-16 bg-gray-200 rounded-lg overflow-hidden mr-4">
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

                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-gray-900">
                                <a href="{{ route('works.show', $item['work']->slug) }}" class="hover:text-purple-600">
                                    {{ $item['work']->title }}
                                </a>
                            </h3>
                            <p class="text-gray-600">
                                {{ $item['work']->artist->stage_name ?? $item['work']->artist->user->name }}
                            </p>
                            <p class="text-sm text-gray-500 mt-1">
                                {{ ucfirst($item['work']->type) }}
                            </p>
                        </div>

                        <div class="text-right">
                            <p class="text-xl font-bold text-gray-900">
                                {{ number_format($item['price'], 0, ',', ' ') }} FCFA
                            </p>
                            <form method="POST" action="{{ route('cart.remove', $item['work']->id) }}"
                                  class="inline mt-2" onsubmit="return confirm('Retirer cette œuvre du panier ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">
                                    Retirer
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Total et actions -->
            <div class="bg-gray-50 px-6 py-4">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-lg font-semibold text-gray-900">
                            Total : {{ number_format($total, 0, ',', ' ') }} FCFA
                        </p>
                        <p class="text-sm text-gray-600">
                            Frais de paiement inclus (Wave)
                        </p>
                    </div>

                    <div class="flex space-x-4">
                        <form method="POST" action="{{ route('cart.clear') }}" onsubmit="return confirm('Vider le panier ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-300 transition-colors">
                                Vider le panier
                            </button>
                        </form>

                        <a href="{{ route('checkout.index') }}"
                           class="bg-purple-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-purple-700 transition-colors">
                            Procéder au paiement
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informations importantes -->
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-blue-800">
                        Paiement sécurisé avec Wave
                    </h3>
                    <div class="mt-2 text-sm text-blue-700">
                        <ul class="list-disc list-inside space-y-1">
                            <li>Vos informations bancaires sont sécurisées</li>
                            <li>Téléchargement immédiat après paiement</li>
                            <li>Accès à vie à vos œuvres achetées</li>
                            <li>Support technique disponible</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection