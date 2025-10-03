<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\Approval;
use App\Models\Log;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    public function approve(LeaveRequest $leave)
    {
        $leave->update(['status' => 'approved']);

        Approval::create([
            'leave_request_id' => $leave->id,
            'approved_by' => auth()->id(),
            'role' => auth()->user()->getRoleNames()->first(),
            'status' => 'approved',
        ]);

        Log::create([
            'user_id' => auth()->id(),
            'action' => 'Validation congé',
            'description' => "Validation de la demande ID {$leave->id}",
        ]);

        return back()->with('success', 'Demande validée');
    }

    public function reject(LeaveRequest $leave)
    {
        $leave->update(['status' => 'rejected']);

        Approval::create([
            'leave_request_id' => $leave->id,
            'approved_by' => auth()->id(),
            'role' => auth()->user()->getRoleNames()->first(),
            'status' => 'rejected',
        ]);

        Log::create([
            'user_id' => auth()->id(),
            'action' => 'Rejet congé',
            'description' => "Rejet de la demande ID {$leave->id}",
        ]);

        return back()->with('error', 'Demande rejetée');
    }
}
