@extends('layouts.app')

@section('title', 'Gi2025 | Demandes de congé')

@section('content')


    <div class="flex justify-end p-4">
    <a href="{{ url('/') }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">
        🏠 Accueil
    </a>
</div>

<div class="container py-5">
    <h2 class="text-3xl font-bold text-indigo-700 mb-6 text-center animate-pulse">📋 Demandes de congé</h2>

    <div class="overflow-x-auto">
        <table class="table-auto w-full border border-gray-300 shadow-md rounded-lg bg-white">
            <thead class="bg-indigo-100 text-indigo-800 font-semibold">
                <tr>
                    <th class="px-4 py-2 text-left">👤 Agent</th>
                    <th class="px-4 py-2 text-left">📅 Période</th>
                    <th class="px-4 py-2 text-left">📌 Statut</th>
                    <th class="px-4 py-2 text-left">📝 Motif</th>
                    <th class="px-4 py-2 text-left">⚙️ Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leaves as $leave)
                <tr class="border-t hover:bg-indigo-50">
                    <td class="px-4 py-2">{{ $leave->user->name ?? 'Utilisateur inconnu' }}</td>
                    <td class="px-4 py-2">{{ $leave->start_date }} → {{ $leave->end_date }}</td>
                    <td class="px-4 py-2">
                        <span class="px-2 py-1 rounded-full text-white text-sm
                            @if($leave->status == 'approved') bg-green-600
                            @elseif($leave->status == 'rejected') bg-red-600
                            @elseif($leave->status == 'pending') bg-yellow-500
                            @else bg-gray-500 @endif">
                            {{ ucfirst($leave->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-2">{{ $leave->reason ?? '—' }}</td>
                    <td class="px-4 py-2 flex gap-2">
                        @if($leave->status == 'pending')
                        <form action="{{ route('leaves.approveRequest', $leave->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 text-sm">✅ Valider</button>
                        </form>
                        <form action="{{ route('leaves.reject', $leave->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 text-sm">❌ Rejeter</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-gray-500 italic">
                        Aucune demande de congé disponible pour le moment.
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
