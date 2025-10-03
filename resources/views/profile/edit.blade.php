@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 p-6 flex flex-col items-center justify-center">

    {{-- ✅ Carte profil --}}
    <div class="bg-white shadow-lg rounded-lg p-6 w-full max-w-3xl">
        <div class="flex items-center mb-4">
            <div class="text-3xl text-green-600 mr-3">👤</div>
            <div>
                <h2 class="text-xl font-bold text-gray-800">Mon profil</h2>
                <p class="text-sm text-gray-500">Modifiez vos informations personnelles et préférences.</p>
            </div>
        </div>

    <div class="flex justify-end p-4">
    <a href="{{ url('/') }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">
        🏠 Accueil
    </a>
</div>

        {{-- ✅ Formulaire de mise à jour --}}
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('PATCH')

            {{-- Nom --}}
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nom complet</label>
                <input type="text" name="name" id="name" value="{{ old('name', Auth::user()->name) }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500">
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Adresse email</label>
                <input type="email" name="email" id="email" value="{{ old('email', Auth::user()->email) }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500">
            </div>

            {{-- Bouton de mise à jour --}}
            <div class="flex justify-end">
                <button type="submit"
                        class="px-6 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">
                    💾 Enregistrer les modifications
                </button>
            </div>
        </form>

        {{-- ✅ Lien vers suppression du compte --}}
        <div class="mt-6 text-right">
            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-sm text-red-600 hover:underline">
                    ❌ Supprimer mon compte
                </button>
            </form>
        </div>
    </div>

    
</div>
@endsection
