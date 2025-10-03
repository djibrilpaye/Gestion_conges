@extends('layouts.app')

@section('title', 'Gi2025 | Validation des congés')

@section('content')
<div class="max-w-4xl mx-auto mt-10">
    <h2 class="text-3xl font-bold text-indigo-700 mb-6 text-center animate-pulse">🧾 Demandes en attente de validation</h2>

    <div class="flex justify-end p-4">
    <a href="{{ url('/') }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">
        🏠 Accueil
    </a>
</div>

    @forelse ($pendingLeaves as $leave)
        <div class="mb-6 p-6 bg-white rounded-lg shadow border border-gray-200">
            <p><strong>👤 Agent :</strong> {{ $leave->user->name ?? 'Utilisateur inconnu' }}</p>
            <p><strong>📅 Période :</strong> {{ $leave->start_date }} → {{ $leave->end_date }}</p>
            <p><strong>📝 Motif :</strong> {{ $leave->reason }}</p>
            <p><strong>📌 Statut :</strong>
                <span class="px-2 py-1 rounded-full text-white text-sm
                    @if($leave->status == 'pending') bg-yellow-500
                    @elseif($leave->status == 'approved') bg-green-600
                    @elseif($leave->status == 'rejected') bg-red-600
                    @else bg-gray-500 @endif">
                    {{ ucfirst($leave->status) }}
                </span>
            </p>

            {{-- ✅ Boutons d'action --}}
            <div class="mt-4 flex gap-4">
                <form action="{{ route('leaves.approveRequest', $leave->id) }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm shadow">
                        ✅ Valider
                    </button>
                </form>

                <form action="{{ route('leaves.reject', $leave->id) }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm shadow">
                        ❌ Rejeter
                    </button>
                </form>
            </div>
        </div>
    @empty
        <p class="text-center text-gray-600 italic">Aucune demande en attente.</p>
    @endforelse

    {{-- ✅ Footer branding --}}
    <div class="mt-8 text-center text-sm text-gray-500">
        <p>✨ Système propulsé par <strong class="text-indigo-700">Gi2025</strong> | LAPTOP EXPRESS | Sénégal Digital</p>
    </div>
</div>
@endsection
