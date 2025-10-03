@extends('layouts.app')

@section('content')


 
<div class="min-h-screen bg-green-100 p-6 flex flex-col items-center justify-center">

    {{-- ✅ Titre personnalisé --}}
    <h1 class="text-3xl font-bold text-green-800 mb-2 text-center">
        Tableau de bord Gi2025 RH
    </h1>




    {{-- ✅ Nom de l'utilisateur --}}
    <p class="text-lg text-green-700 mb-6 text-center">
        Bienvenue <span class="font-semibold">{{ Auth::user()->name }}</span> 🎉
    </p>

    
    <div class="flex justify-end p-4">
    <a href="{{ url('/') }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">
        🏠 Accueil
    </a>
</div>

    {{-- ✅ Sections principales --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full max-w-5xl">

        {{-- Mes demandes --}}
        <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition">
            <h2 class="text-xl font-semibold text-green-700 mb-2">📋 Mes demandes</h2>
            <p class="text-gray-600 mb-4">Consulter vos demandes en attente ou validées.</p>
            <a href="{{ route('leaves.index') }}" class="inline-block px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">
                Voir mes demandes
            </a>
        </div>

        {{-- Nouvelle demande --}}
        <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition">
            <h2 class="text-xl font-semibold text-green-700 mb-2">📝 Nouvelle demande</h2>
            <p class="text-gray-600 mb-4">Soumettre rapidement une demande de congé.</p>
            <a href="{{ route('leaves.create') }}" class="inline-block px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">
                Faire une demande
            </a>
        </div>

        {{-- Historique RH --}}
        <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition">
            <h2 class="text-xl font-semibold text-green-700 mb-2">📊 Historique RH</h2>
            <p class="text-gray-600 mb-4">Accéder aux validations et à l’historique RH.</p>
            <a href="{{ route('logs.index') }}" class="inline-block px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">
                Voir l’historique
            </a>
        </div>
    </div>

    {{-- ✅ Footer --}}
    <div class="mt-10 text-sm text-gray-600 text-center">
        Système RH Gi2025 — LAPTOP EXPRESS — Sénégal Digital 🇸🇳
    </div>
</div>

@endsection
