@extends('layouts.app')

@section('title', 'Inscription - TrackMusic')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div>
            <div class="mx-auto h-12 w-12 flex items-center justify-center rounded-full bg-purple-100">
                <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                </svg>
            </div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                Créer un compte TrackMusic
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Ou
                <a href="{{ route('login') }}" class="font-medium text-purple-600 hover:text-purple-500">
                    se connecter à un compte existant
                </a>
            </p>
        </div>

        <form class="mt-8 space-y-6" action="{{ route('register') }}" method="POST" x-data="{ role: 'user' }">
            @csrf

            <!-- Type de compte -->
            <div>
                <label class="text-sm font-medium text-gray-700">Type de compte</label>
                <div class="mt-2 grid grid-cols-2 gap-3">
                    <div>
                        <input id="user"
                               name="role"
                               type="radio"
                               value="user"
                               x-model="role"
                               class="focus:ring-purple-500 h-4 w-4 text-purple-600 border-gray-300">
                        <label for="user" class="ml-3 block text-sm font-medium text-gray-700">
                            Utilisateur
                        </label>
                        <p class="ml-3 text-xs text-gray-500">Acheter et découvrir des œuvres</p>
                    </div>
                    <div>
                        <input id="artist"
                               name="role"
                               type="radio"
                               value="artist"
                               x-model="role"
                               class="focus:ring-purple-500 h-4 w-4 text-purple-600 border-gray-300">
                        <label for="artist" class="ml-3 block text-sm font-medium text-gray-700">
                            Artiste
                        </label>
                        <p class="ml-3 text-xs text-gray-500">Publier et vendre mes œuvres</p>
                    </div>
                </div>
            </div>

            <!-- Informations personnelles -->
            <div class="rounded-md shadow-sm -space-y-px">
                <div>
                    <label for="name" class="sr-only">Nom complet</label>
                    <input id="name"
                           name="name"
                           type="text"
                           value="{{ old('name') }}"
                           required
                           class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-purple-500 focus:border-purple-500 focus:z-10 sm:text-sm @error('name') border-red-300 @enderror"
                           placeholder="Nom complet">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="email" class="sr-only">Adresse email</label>
                    <input id="email"
                           name="email"
                           type="email"
                           value="{{ old('email') }}"
                           required
                           class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-purple-500 focus:border-purple-500 focus:z-10 sm:text-sm @error('email') border-red-300 @enderror"
                           placeholder="Adresse email">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="phone" class="sr-only">Numéro de téléphone</label>
                    <input id="phone"
                           name="phone"
                           type="tel"
                           value="{{ old('phone') }}"
                           required
                           class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-purple-500 focus:border-purple-500 focus:z-10 sm:text-sm @error('phone') border-red-300 @enderror"
                           placeholder="Numéro de téléphone (avec indicatif)">
                    @error('phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password" class="sr-only">Mot de passe</label>
                    <input id="password"
                           name="password"
                           type="password"
                           required
                           class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-purple-500 focus:border-purple-500 focus:z-10 sm:text-sm @error('password') border-red-300 @enderror"
                           placeholder="Mot de passe (8 caractères minimum)">
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="sr-only">Confirmer le mot de passe</label>
                    <input id="password_confirmation"
                           name="password_confirmation"
                           type="password"
                           required
                           class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-b-md focus:outline-none focus:ring-purple-500 focus:border-purple-500 focus:z-10 sm:text-sm @error('password_confirmation') border-red-300 @enderror"
                           placeholder="Confirmer le mot de passe">
                    @error('password_confirmation')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Conditions d'utilisation -->
            <div class="flex items-center">
                <input id="terms"
                       name="terms"
                       type="checkbox"
                       class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded @error('terms') border-red-300 @enderror">
                <label for="terms" class="ml-2 block text-sm text-gray-900">
                    J'accepte les
                    <a href="#" class="text-purple-600 hover:text-purple-500">conditions d'utilisation</a>
                    et la
                    <a href="#" class="text-purple-600 hover:text-purple-500">politique de confidentialité</a>
                </label>
            </div>
            @error('terms')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror

            <!-- Information artiste -->
            <div x-show="role === 'artist'" class="bg-blue-50 border border-blue-200 rounded-md p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800">
                            Devenir artiste sur TrackMusic
                        </h3>
                        <div class="mt-2 text-sm text-blue-700">
                            <p>
                                Votre demande sera examinée sous 24-48h. Vous pourrez ensuite uploader vos œuvres et commencer à les vendre.
                                Commission de 15% sur chaque vente.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <button type="submit"
                        class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <svg class="h-5 w-5 text-purple-500 group-hover:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </span>
                    Créer mon compte
                </button>
            </div>
        </form>
    </div>
</div>
@endsection