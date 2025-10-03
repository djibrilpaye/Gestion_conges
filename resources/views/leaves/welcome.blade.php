@extends('layouts.app')

@section('title', 'Bienvenue sur Gi2025')

@section('content')
    <div class="text-center py-5 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 text-white rounded shadow">
        <h1 class="text-4xl font-bold mb-2">Système de Gestion des Congés</h1>
        <p class="text-lg">Propulsé par <strong>Gi2025</strong> — Sécurisé avec Laravel & PostgreSQL 🇸🇳</p>
    </div>

    @auth
        @php
            $role = Auth::user()->getRoleNames()->first();
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
            @if ($role === 'Agent')
                <div class="bg-white p-6 rounded shadow text-center">
                    <h2 class="text-xl font-bold text-indigo-600">Agent</h2>
                    <p class="mt-2">Soumettez vos demandes de congé et suivez leur statut en temps réel.</p>
                    <a href="{{ route('leaves.create') }}" class="mt-4 inline-block px-4 py-2 bg-indigo-600 text-white rounded">Demander un congé</a>
                </div>
            @elseif ($role === 'Chef')
                <div class="bg-white p-6 rounded shadow text-center">
                    <h2 class="text-xl font-bold text-purple-600">Chef de service</h2>
                    <p class="mt-2">Validez les demandes de votre équipe et assurez le suivi hiérarchique.</p>
                    <a href="{{ route('leaves.approval') }}" class="mt-4 inline-block px-4 py-2 bg-purple-600 text-white rounded">Valider les congés</a>
                </div>
            @elseif ($role === 'RH')
                <div class="bg-white p-6 rounded shadow text-center">
                    <h2 class="text-xl font-bold text-pink-600">RH</h2>
                    <p class="mt-2">Gérez les validations finales, les historiques et les exports sécurisés.</p>
                    <a href="{{ route('logs.index') }}" class="mt-4 inline-block px-4 py-2 bg-pink-600 text-white rounded">Voir les historiques</a>
                </div>
            @endif
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
            <div class="bg-white p-6 rounded shadow text-center">
                <h2 class="text-xl font-bold text-indigo-600">Agent</h2>
                <p class="mt-2">Soumettez vos demandes de congé et suivez leur statut en temps réel.</p>
            </div>
            <div class="bg-white p-6 rounded shadow text-center">
                <h2 class="text-xl font-bold text-purple-600">Chef de service</h2>
                <p class="mt-2">Validez les demandes de votre équipe et assurez le suivi hiérarchique.</p>
            </div>
            <div class="bg-white p-6 rounded shadow text-center">
                <h2 class="text-xl font-bold text-pink-600">RH</h2>
                <p class="mt-2">Gérez les validations finales, les historiques et les exports sécurisés.</p>
            </div>
        </div>
    @endauth

    <footer class="mt-12 text-center text-sm text-gray-500">
        Propulsé par <strong>Gi2025</strong> — Impact local garanti 🇸🇳
    </footer>
@endsection
