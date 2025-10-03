@extends('layouts.app')

@section('title', 'Détails de la demande')

@section('content')


    <div class="flex justify-end p-4">
    <a href="{{ url('/') }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">
        🏠 Accueil
    </a>
</div>

<div class="max-w-2xl mx-auto mt-8 bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold text-indigo-600 mb-4">📄 Détails de la demande</h2>

    <p><strong>Agent :</strong> {{ $leave->user->name }}</p>
    <p><strong>Date de début :</strong> {{ $leave->start_date }}</p>
    <p><strong>Date de fin :</strong> {{ $leave->end_date }}</p>
    <p><strong>Motif :</strong> {{ $leave->reason }}</p>
    <p><strong>Statut :</strong> {{ ucfirst($leave->status) }}</p>

    <a href="{{ route('leaves.edit', $leave->id) }}"
       class="inline-block mt-4 bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">
        ✏️ Modifier
    </a>
</div>


@endsection
