@extends('layouts.app')

@section('title', 'Gi2025 | Historique RH')

@section('content')


    <div class="flex justify-end p-4">
    <a href="{{ url('/') }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">
        🏠 Accueil
    </a>
</div>

<div class="container py-5">
    <h2 class="text-3xl font-bold text-indigo-700 mb-6 text-center animate-pulse">📊 Historique RH</h2>

    <div class="overflow-x-auto">
        <table class="table-auto w-full border border-gray-300 shadow-md rounded-lg bg-white">
            <thead class="bg-indigo-100 text-indigo-800 font-semibold">
                <tr>
                    <th class="px-4 py-2 text-left">👤 Agent</th>
                    <th class="px-4 py-2 text-left">🕒 Action</th>
                    <th class="px-4 py-2 text-left">📅 Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr class="border-t hover:bg-indigo-50">
                    <td class="px-4 py-2">{{ $log->user->name ?? 'Utilisateur inconnu' }}</td>
                    <td class="px-4 py-2">{{ $log->action }}</td>
                    <td class="px-4 py-2">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-4 py-6 text-center text-gray-500 italic">
                        Aucun historique disponible pour le moment.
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
