<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    // 📋 Liste complète des demandes
    public function index()
    {
        $leaves = LeaveRequest::with('user')->latest()->get();
        return view('leaves.index', compact('leaves'));
    }

    // 📝 Formulaire de demande
    public function create()
    {
        return view('leaves.create');
    }

    // 📤 Enregistrement de la demande
    public function store(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'reason'     => 'required|string|max:255',
        ]);

        LeaveRequest::create([
            'user_id'    => auth()->id(),
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'reason'     => $request->reason,
            'status'     => 'pending',
        ]);

        return redirect()->route('leaves.index')->with('success', 'Demande envoyée avec succès ✅');
    }

    // ✅ Vue des demandes à valider (Chef)
    public function approve()
    {
        $pendingLeaves = LeaveRequest::where('status', 'pending')->with('user')->get();
        return view('leaves.approve', compact('pendingLeaves'));
    }

    // 🔘 Action de validation
    public function approveRequest($id)
    {
        $leave = LeaveRequest::findOrFail($id);
        $leave->update(['status' => 'approved']);
        return redirect()->route('leaves.index')->with('success', 'Demande approuvée ✅');
    }

    // ❌ Action de rejet
    public function rejectRequest($id)
    {
        $leave = LeaveRequest::findOrFail($id);
        $leave->update(['status' => 'rejected']);
        return redirect()->route('leaves.index')->with('error', 'Demande rejetée ❌');
    }
}
