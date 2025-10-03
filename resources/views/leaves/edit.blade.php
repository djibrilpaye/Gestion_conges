@extends('layouts.app')

@section('title', 'Modifier la demande')

@section('content')


    <div class="flex justify-end p-4">
    <a href="{{ url('/') }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">
        🏠 Accueil
    </a>
</div>
<div class="max-w-3xl mx-auto mt-8 bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold text-indigo-600 mb-4">✏️ Modifier la demande de congé</h2>

    <form action="{{ route('leaves.update', $leave->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="start_date" class="block text-sm font-medium text-gray-700">📅 Date de début</label>
            <input type="date" name="start_date" id="start_date"
                   value="{{ old('start_date', $leave->start_date) }}"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                   required>
        </div>

        <div class="mb-4">
            <label for="end_date" class="block text-sm font-medium text-gray-700">📅 Date de fin</label>
            <input type="date" name="end_date" id="end_date"
                   value="{{ old('end_date', $leave->end_date) }}"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                   required>
        </div>

        <div class="mb-4">
            <label for="reason" class="block text-sm font-medium text-gray-700">🗒️ Motif</label>
            <textarea name="reason" id="reason" rows="4"
                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                      required>{{ old('reason', $leave->reason) }}</textarea>
        </div>

        <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition duration-200">
            💾 Enregistrer les modifications
        </button>
    </form>
</div>
@endsection
