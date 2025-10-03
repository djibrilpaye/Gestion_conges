@extends('layouts.app')

@section('title', 'Gi2025 | Portail RH')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-100 via-white to-indigo-200 py-12">
    <div class="max-w-6xl mx-auto text-center px-4">

        {{-- ✅ Message de bienvenue --}}
        @auth
            <h1 class="text-5xl font-extrabold text-indigo-800 mb-6 animate-pulse drop-shadow-lg">
                🎉 Bienvenue, {{ Auth::user()->name }} !
            </h1>
            <p class="text-xl text-indigo-700 font-medium mb-4">
                Vous êtes connecté en tant que <span class="font-bold">{{ Auth::user()->getRoleNames()->first() }}</span>.
            </p>
            <p class="text-lg text-indigo-600 mb-12">
                Votre tableau RH intelligent, festif et 100% local 🌍
            </p>
        @else
            <h1 class="text-5xl font-extrabold text-red-700 mb-6 animate-bounce drop-shadow-lg">
                🎉 Bienvenue sur le Portail RH Gi2025 !
            </h1>
            <p class="text-xl text-gray-700 font-medium mb-12">
                Connectez-vous pour accéder à votre tableau personnalisé 🌍
            </p>
        @endauth

        {{-- ✅ Boutons Connexion / Déconnexion / Inscription --}}
        <div class="mb-12 flex justify-center gap-4 flex-wrap">
            @guest
                <a href="{{ route('login') }}"
                   class="inline-block px-6 py-3 bg-red-600 text-white rounded-full hover:bg-red-700 transition">
                    🔐 Se connecter
                </a>

                <a href="{{ route('register') }}"
                   class="inline-block px-6 py-3 bg-green-600 text-white rounded-full hover:bg-green-700 transition">
                    📝 S’inscrire
                </a>
            @else
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="inline-block px-6 py-3 bg-red-600 text-white rounded-full hover:bg-red-700 transition">
                        🔒 Se déconnecter
                    </button>
                </form>
            @endguest
        </div>

        {{-- ✅ Cartes de navigation --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">

            <a href="{{ route('leaves.index') }}"
               class="group bg-gradient-to-r from-blue-600 to-indigo-700 text-white p-6 rounded-xl shadow-xl hover:scale-105 transition transform duration-300">
                <h2 class="text-xl font-bold mb-2">📋 Voir les demandes</h2>
                <p class="text-base opacity-90 group-hover:opacity-100">Consultez toutes les demandes en attente ou validées.</p>
            </a>

            <a href="{{ route('leaves.create') }}"
               class="group bg-gradient-to-r from-green-600 to-teal-700 text-white p-6 rounded-xl shadow-xl hover:scale-105 transition transform duration-300">
                <h2 class="text-xl font-bold mb-2">📝 Faire une demande</h2>
                <p class="text-base opacity-90 group-hover:opacity-100">Soumettez une nouvelle demande de congé en quelques clics.</p>
            </a>

            <a href="{{ route('leaves.approve') }}"
               class="group bg-gradient-to-r from-yellow-500 to-orange-600 text-white p-6 rounded-xl shadow-xl hover:scale-105 transition transform duration-300">
                <h2 class="text-xl font-bold mb-2">✅ Valider les demandes</h2>
                <p class="text-base opacity-90 group-hover:opacity-100">Accédez aux demandes à approuver en tant que chef.</p>
            </a>

            <a href="{{ route('logs.index') }}"
               class="group bg-gradient-to-r from-purple-600 to-pink-600 text-white p-6 rounded-xl shadow-xl hover:scale-105 transition transform duration-300">
                <h2 class="text-xl font-bold mb-2">📊 Historique RH</h2>
                <p class="text-base opacity-90 group-hover:opacity-100">Suivez les validations, exports et historiques RH.</p>
            </a>

            <a href="{{ route('profile.edit') }}"
               class="group bg-gradient-to-r from-gray-800 to-gray-900 text-white p-6 rounded-xl shadow-xl hover:scale-105 transition transform duration-300">
                <h2 class="text-xl font-bold mb-2">👤 Mon profil</h2>
                <p class="text-base opacity-90 group-hover:opacity-100">Modifiez vos informations personnelles et préférences.</p>
            </a>

            <a href="{{ route('dashboard') }}"
               class="group bg-gradient-to-r from-indigo-800 to-indigo-900 text-white p-6 rounded-xl shadow-xl hover:scale-105 transition transform duration-300">
                <h2 class="text-xl font-bold mb-2">🏠 Tableau de bord</h2>
                <p class="text-base opacity-90 group-hover:opacity-100">Vue globale de votre activité et statistiques RH.</p>
            </a>
        </div>

        {{-- ✅ Footer --}}
        <div class="mt-16 text-sm text-gray-600">
            <p>✨ Système propulsé par <strong class="text-indigo-700">Gi2025</strong> | LAPTOP EXPRESS | Sénégal Digital 🇸🇳</p>
        </div>
    </div>
</div>
@endsection
