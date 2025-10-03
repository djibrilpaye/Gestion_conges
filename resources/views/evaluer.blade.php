@extends('layouts.app')

@section('title', 'Gi2025 | Évaluation RH')

@section('content')
<div class="container py-5">
    <h2 class="text-3xl font-bold text-indigo-700 mb-6 text-center animate-pulse">📋 Évaluation RH</h2>

    <div class="overflow-x-auto">
        <table class="table-auto w-full border border-gray-300 shadow-md rounded-lg bg-white">
            <thead class="bg-indigo-100 text-indigo-800 font-semibold">
                <tr>
                    <th class="px-4 py-2 text-left">👤 Agent</th>
                    <th class="px-4 py-2 text-left">📅 Période</th>
                    <th class="px-4 py-2 text-left">📌 Statut</th>
                    <th class="px-4 py-2 text-left">📝 Commentaire</th>
                </tr>
            </thead>
            <tbody>
                @forelse($evaluations as $eval)
                <tr class="border-t hover:bg-indigo-50">
                    <td class="px-4 py-2">{{ $eval->user->name ?? 'Utilisateur inconnu' }}</td>
                    <td class="px-4 py-2">{{ $eval->start_date }} → {{ $eval->end_date }}</td>
                    <td class="px-4 py-2">
                        <span class="px-2 py-1 rounded-full text-white text-sm
                            @if($eval->status == 'excellent') bg-green-600
                            @elseif($eval->status == 'moyen') bg-yellow-500
                            @elseif($eval->status == 'faible') bg-red-600
                            @else bg-gray-500 @endif">
                            {{ ucfirst($eval->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-2">{{ $eval->comment ?? '—' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-4 py-6 text-center text-gray-500 italic">
                        Aucune évaluation disponible pour le moment.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8 text-center text-sm text-gray-500">
        <p>✨ Système propulsé par <strong class="text-indigo-700">Gi2025</strong> | LAPTOP EXPRESS | Sénégal Digital</p>
    </div>
</div>
@endsection
