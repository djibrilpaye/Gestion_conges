<h2>Demandes de congé - Vue Chef de service</h2>

<table>
    <thead>
        <tr>
            <th>Agent</th>
            <th>Dates</th>
            <th>Motif</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($leaves as $leave)
        <tr>
            <td>{{ $leave->user->name }}</td>
            <td>{{ $leave->start_date }} - {{ $leave->end_date }}</td>
            <td>{{ $leave->reason }}</td>
            <td>{{ $leave->status }}</td>
            <td>
                @if($leave->status == 'pending')
                    <form method="POST" action="{{ route('leaves.approve', $leave) }}">
                        @csrf
                        <button type="submit">Valider Chef</button>
                    </form>
                    <form method="POST" action="{{ route('leaves.reject', $leave) }}">
                        @csrf
                        <button type="submit">Rejeter</button>
                    </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
