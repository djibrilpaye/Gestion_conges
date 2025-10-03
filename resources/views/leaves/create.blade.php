@extends('layouts.app')

@section('title', 'Gi2025 | Nouvelle demande de congé')

@section('content')
<div class="max-w-3xl mx-auto mt-10 bg-white p-6 rounded-lg shadow-lg border border-indigo-100">
    <h2 class="text-3xl font-bold text-indigo-700 mb-6 text-center animate-pulse">📝 Nouvelle demande de congé</h2>

    {{-- ✅ Erreurs de validation --}}
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded border border-red-300">
            <ul class="list-disc pl-5 text-sm">
                @foreach ($errors->all() as $error)
                    <li>⚠️ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="flex justify-end p-4">
    <a href="{{ url('/') }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">
        🏠 Accueil
    </a>
</div>

    {{-- ✅ Message de succès --}}
    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded border border-green-300">
            ✅ {{ session('success') }}
        </div>
    @endif

    {{-- ✅ Formulaire --}}
    <form action="{{ route('leaves.store') }}" method="POST" id="leaveForm" class="space-y-6">
        @csrf

        <div>
            <label for="start_date" class="block text-sm font-medium text-gray-700">📅 Date de début</label>
            <input type="date" name="start_date" id="start_date"
                   value="{{ old('start_date') }}"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                   required>
        </div>

        <div>
            <label for="end_date" class="block text-sm font-medium text-gray-700">📅 Date de fin</label>
            <input type="date" name="end_date" id="end_date"
                   value="{{ old('end_date') }}"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                   required>
        </div>

        <div>
            <label for="reason" class="block text-sm font-medium text-gray-700">🗒️ Motif</label>
            <textarea name="reason" id="reason" rows="4"
                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                      placeholder="Ex: Congé annuel, maladie..." required>{{ old('reason') }}</textarea>
        </div>

        <div class="text-center">
            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-full transition duration-200 shadow">
                📤 Envoyer la demande
            </button>
        </div>
    </form>

    {{-- ✅ Footer branding --}}
    <div class="mt-8 text-center text-sm text-gray-500">
        <p>✨ Système propulsé par <strong class="text-indigo-700">Gi2025</strong> | LAPTOP EXPRESS | Sénégal Digital</p>
    </div>
</div>

{{-- ✅ Script de validation côté client --}}
<script>
document.getElementById('leaveForm').addEventListener('submit', function(e) {
    const start = new Date(document.getElementById('start_date').value);
    const end = new Date(document.getElementById('end_date').value);

    if (end < start) {
        e.preventDefault();
        alert("⛔ La date de fin ne peut pas être antérieure à la date de début.");
    }
});
</script>
@endsection
