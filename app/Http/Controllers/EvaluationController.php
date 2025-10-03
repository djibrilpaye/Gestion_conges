<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    public function index()
    {
        // Sécurisé avec relation user
        $evaluations = Evaluation::with('user')->latest()->get();
        return view('evaluer', compact('evaluations'));
    }
}
