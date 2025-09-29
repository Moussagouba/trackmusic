@extends('layouts.app')

@section('title', 'FAQ - Questions Fréquentes - TrackMusic')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-green-600 to-blue-600 px-6 py-8 text-white">
            <h1 class="text-3xl font-bold mb-2">Questions Fréquentes</h1>
            <p class="text-green-100">Trouvez rapidement les réponses à vos questions</p>
        </div>

        <div class="px-6 py-8">
            <!-- Introduction -->
            <div class="mb-8 text-center">
                <p class="text-gray-600">
                    Vous ne trouvez pas la réponse à votre question ?
                    <a href="{{ route('contact') }}" class="text-purple-600 hover:text-purple-800 font-medium">
                        Contactez notre support
                    </a>
                </p>
            </div>

            <!-- Section Artistes -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 text-purple-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    Pour les Artistes
                </h2>

                <div class="space-y-4">
                    <!-- Question 1 -->
                    <div class="border border-gray-200 rounded-lg">
                        <button class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 focus:outline-none focus:bg-gray-50" onclick="toggleFAQ(this)">
                            <span class="font-medium text-gray-900">Comment devenir artiste sur TrackMusic ?</span>
                            <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="px-6 pb-4 hidden">
                            <p class="text-gray-700">
                                Pour devenir artiste, créez un compte utilisateur puis faites une demande de statut artiste
                                dans votre profil. Notre équipe examinera votre demande dans les 48 heures. Vous recevrez
                                une notification par email une fois la validation effectuée.
                            </p>
                        </div>
                    </div>

                    <!-- Question 2 -->
                    <div class="border border-gray-200 rounded-lg">
                        <button class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 focus:outline-none focus:bg-gray-50" onclick="toggleFAQ(this)">
                            <span class="font-medium text-gray-900">Quels types de contenu puis-je publier ?</span>
                            <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="px-6 pb-4 hidden">
                            <p class="text-gray-700 mb-3">
                                TrackMusic accepte trois types de contenu :
                            </p>
                            <ul class="list-disc list-inside text-gray-700 space-y-1 ml-4">
                                <li><strong>Musique :</strong> MP3, WAV, FLAC (max 100MB)</li>
                                <li><strong>Vidéo :</strong> MP4, MOV, AVI (max 500MB)</li>
                                <li><strong>Ebooks :</strong> PDF, EPUB (max 50MB)</li>
                            </ul>
                            <p class="text-gray-700 mt-3">
                                Vous devez être propriétaire des droits d'exploitation de vos œuvres.
                            </p>
                        </div>
                    </div>

                    <!-- Question 3 -->
                    <div class="border border-gray-200 rounded-lg">
                        <button class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 focus:outline-none focus:bg-gray-50" onclick="toggleFAQ(this)">
                            <span class="font-medium text-gray-900">Quelle commission prend TrackMusic ?</span>
                            <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="px-6 pb-4 hidden">
                            <p class="text-gray-700">
                                TrackMusic prélève une commission de 15% sur chaque vente. Par exemple, si votre œuvre
                                est vendue 1000 FCFA, vous recevez 850 FCFA et TrackMusic garde 150 FCFA pour couvrir
                                les frais de plateforme, paiement et support.
                            </p>
                        </div>
                    </div>

                    <!-- Question 4 -->
                    <div class="border border-gray-200 rounded-lg">
                        <button class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 focus:outline-none focus:bg-gray-50" onclick="toggleFAQ(this)">
                            <span class="font-medium text-gray-900">Comment fixer le prix de mes œuvres ?</span>
                            <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="px-6 pb-4 hidden">
                            <p class="text-gray-700">
                                Vous êtes libre de fixer le prix de vos œuvres selon votre stratégie commerciale.
                                Nous recommandons de commencer avec des prix attractifs (1000-5000 FCFA) pour tester
                                le marché. Vous pouvez modifier les prix à tout moment depuis votre backoffice artiste.
                            </p>
                        </div>
                    </div>

                    <!-- Question 5 -->
                    <div class="border border-gray-200 rounded-lg">
                        <button class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 focus:outline-none focus:bg-gray-50" onclick="toggleFAQ(this)">
                            <span class="font-medium text-gray-900">Quand et comment suis-je payé ?</span>
                            <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="px-6 pb-4 hidden">
                            <p class="text-gray-700 mb-3">
                                Les paiements sont effectués mensuellement pour les artistes ayant cumulé au moins 10 000 FCFA :
                            </p>
                            <ul class="list-disc list-inside text-gray-700 space-y-1 ml-4">
                                <li>Période : Du 1er au dernier jour du mois</li>
                                <li>Paiement : Vers le 15 du mois suivant</li>
                                <li>Méthode : Virement bancaire ou Wave</li>
                                <li>Frais : Gratuit pour l'artiste</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section Acheteurs -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    Pour les Acheteurs
                </h2>

                <div class="space-y-4">
                    <!-- Question 1 -->
                    <div class="border border-gray-200 rounded-lg">
                        <button class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 focus:outline-none focus:bg-gray-50" onclick="toggleFAQ(this)">
                            <span class="font-medium text-gray-900">Comment acheter des œuvres ?</span>
                            <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="px-6 pb-4 hidden">
                            <p class="text-gray-700 mb-3">
                                L'achat se fait en 3 étapes simples :
                            </p>
                            <ol class="list-decimal list-inside text-gray-700 space-y-1 ml-4">
                                <li>Parcourez le catalogue et ajoutez des œuvres à votre panier</li>
                                <li>Allez au checkout et saisissez votre numéro Wave</li>
                                <li>Confirmez le paiement sur votre téléphone</li>
                            </ol>
                            <p class="text-gray-700 mt-3">
                                Une fois le paiement validé, vos œuvres sont disponibles dans votre bibliothèque.
                            </p>
                        </div>
                    </div>

                    <!-- Question 2 -->
                    <div class="border border-gray-200 rounded-lg">
                        <button class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 focus:outline-none focus:bg-gray-50" onclick="toggleFAQ(this)">
                            <span class="font-medium text-gray-900">Puis-je écouter ou lire avant d'acheter ?</span>
                            <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="px-6 pb-4 hidden">
                            <p class="text-gray-700">
                                Oui ! Chaque œuvre dispose d'un aperçu gratuit :
                            </p>
                            <ul class="list-disc list-inside text-gray-700 space-y-1 ml-4 mt-2">
                                <li><strong>Musique :</strong> 30 secondes d'extrait</li>
                                <li><strong>Vidéo :</strong> 60 secondes d'extrait</li>
                                <li><strong>Ebook :</strong> 5 premières pages</li>
                            </ul>
                            <p class="text-gray-700 mt-3">
                                Ces aperçus vous permettent de découvrir le contenu avant d'acheter.
                            </p>
                        </div>
                    </div>

                    <!-- Question 3 -->
                    <div class="border border-gray-200 rounded-lg">
                        <button class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 focus:outline-none focus:bg-gray-50" onclick="toggleFAQ(this)">
                            <span class="font-medium text-gray-900">Comment télécharger mes achats ?</span>
                            <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="px-6 pb-4 hidden">
                            <p class="text-gray-700 mb-3">
                                Depuis votre bibliothèque :
                            </p>
                            <ol class="list-decimal list-inside text-gray-700 space-y-1 ml-4">
                                <li>Connectez-vous à votre compte</li>
                                <li>Allez dans "Ma bibliothèque"</li>
                                <li>Cliquez sur "Télécharger" à côté de l'œuvre</li>
                                <li>Le fichier se télécharge automatiquement</li>
                            </ol>
                            <p class="text-gray-700 mt-3">
                                Les liens de téléchargement sont valides 24 heures et peuvent être utilisés plusieurs fois.
                            </p>
                        </div>
                    </div>

                    <!-- Question 4 -->
                    <div class="border border-gray-200 rounded-lg">
                        <button class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 focus:outline-none focus:bg-gray-50" onclick="toggleFAQ(this)">
                            <span class="font-medium text-gray-900">Puis-je obtenir une facture ?</span>
                            <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="px-6 pb-4 hidden">
                            <p class="text-gray-700">
                                Oui, chaque achat génère automatiquement une facture PDF. Dans votre bibliothèque,
                                cliquez sur "Facture" à côté de votre achat. La facture inclut tous les détails
                                de la transaction, les informations légales et peut être utilisée pour votre comptabilité.
                            </p>
                        </div>
                    </div>

                    <!-- Question 5 -->
                    <div class="border border-gray-200 rounded-lg">
                        <button class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 focus:outline-none focus:bg-gray-50" onclick="toggleFAQ(this)">
                            <span class="font-medium text-gray-900">Que faire si j'ai un problème avec un achat ?</span>
                            <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="px-6 pb-4 hidden">
                            <p class="text-gray-700 mb-3">
                                Contactez notre support dans les cas suivants :
                            </p>
                            <ul class="list-disc list-inside text-gray-700 space-y-1 ml-4">
                                <li>Fichier corrompu ou non téléchargeable</li>
                                <li>Contenu différent de la description</li>
                                <li>Problème de paiement non résolu</li>
                                <li>Question sur l'utilisation du contenu</li>
                            </ul>
                            <p class="text-gray-700 mt-3">
                                <strong>Réponse garantie sous 24h</strong> ouvrées. Email : support@trackmusic.com
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section Technique -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 text-gray-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Questions Techniques
                </h2>

                <div class="space-y-4">
                    <!-- Question 1 -->
                    <div class="border border-gray-200 rounded-lg">
                        <button class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 focus:outline-none focus:bg-gray-50" onclick="toggleFAQ(this)">
                            <span class="font-medium text-gray-900">Quels formats de fichiers sont acceptés ?</span>
                            <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="px-6 pb-4 hidden">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h4 class="font-semibold text-gray-900 mb-2">Musique</h4>
                                    <ul class="text-sm text-gray-700 space-y-1">
                                        <li>• MP3, WAV, FLAC</li>
                                        <li>• Max 100MB</li>
                                        <li>• Preview 30s</li>
                                    </ul>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h4 class="font-semibold text-gray-900 mb-2">Vidéo</h4>
                                    <ul class="text-sm text-gray-700 space-y-1">
                                        <li>• MP4, MOV, AVI</li>
                                        <li>• Max 500MB</li>
                                        <li>• Preview 60s</li>
                                    </ul>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h4 class="font-semibold text-gray-900 mb-2">Ebooks</h4>
                                    <ul class="text-sm text-gray-700 space-y-1">
                                        <li>• PDF, EPUB</li>
                                        <li>• Max 50MB</li>
                                        <li>• Preview 5 pages</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Question 2 -->
                    <div class="border border-gray-200 rounded-lg">
                        <button class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 focus:outline-none focus:bg-gray-50" onclick="toggleFAQ(this)">
                            <span class="font-medium text-gray-900">La plateforme est-elle disponible sur mobile ?</span>
                            <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="px-6 pb-4 hidden">
                            <p class="text-gray-700">
                                TrackMusic est entièrement responsive et fonctionne sur tous les appareils :
                                ordinateurs, tablettes et smartphones. L'interface s'adapte automatiquement à
                                votre écran. Les achats peuvent être effectués depuis n'importe quel appareil
                                avec un navigateur moderne.
                            </p>
                        </div>
                    </div>

                    <!-- Question 3 -->
                    <div class="border border-gray-200 rounded-lg">
                        <button class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 focus:outline-none focus:bg-gray-50" onclick="toggleFAQ(this)">
                            <span class="font-medium text-gray-900">Mes données sont-elles sécurisées ?</span>
                            <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="px-6 pb-4 hidden">
                            <p class="text-gray-700 mb-3">
                                Oui, la sécurité est notre priorité :
                            </p>
                            <ul class="list-disc list-inside text-gray-700 space-y-1 ml-4">
                                <li><strong>Paiements :</strong> Chiffrement SSL et sécurisation Wave</li>
                                <li><strong>Fichiers :</strong> Stockage chiffré sur AWS S3</li>
                                <li><strong>Données :</strong> Chiffrement en base et sauvegardes</li>
                                <li><strong>Accès :</strong> Authentification à deux facteurs disponible</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact -->
            <div class="bg-gradient-to-r from-purple-50 to-blue-50 border border-purple-200 rounded-lg p-6 text-center">
                <h3 class="text-lg font-semibold text-gray-900 mb-3">Besoin d'aide supplémentaire ?</h3>
                <p class="text-gray-700 mb-4">
                    Notre équipe de support est là pour vous aider. N'hésitez pas à nous contacter !
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="mailto:support@trackmusic.com"
                       class="bg-purple-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-purple-700 transition-colors">
                        ✉️ Email Support
                    </a>
                    <a href="tel:+221XXXXXXXXX"
                       class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                        📞 Appel Téléphonique
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function toggleFAQ(button) {
    const content = button.nextElementSibling;
    const icon = button.querySelector('svg');

    if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        icon.style.transform = 'rotate(180deg)';
    } else {
        content.classList.add('hidden');
        icon.style.transform = 'rotate(0deg)';
    }
}
</script>
@endpush
@endsection