<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\EvaluationController;

// 🏠 Page d'accueil publique
Route::get('/', function () {
    return view('welcome');
});

// 📊 Dashboard sécurisé
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 🔐 Routes protégées par authentification
Route::middleware(['auth'])->group(function () {

    // 👤 Gestion du profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 🔁 Redirection dynamique selon rôle
    Route::get('/redirect-by-role', function () {
        $role = Auth::user()->getRoleNames()->first();

        return match ($role) {
            'Agent' => redirect()->route('leaves.index'),
            'Chef'  => redirect()->route('leaves.approve'),
            'RH'    => redirect()->route('logs.index'),
            default => redirect()->route('dashboard'),
        };
    })->name('role.redirect');

    // ✅ Vue des demandes à valider (Chef)
    Route::get('/leaves/approve', [LeaveController::class, 'approve'])->name('leaves.approve');

    // 🔘 Action de validation
    Route::post('/leaves/{id}/approve', [LeaveController::class, 'approveRequest'])->name('leaves.approveRequest');

    // ❌ Action de rejet (corrigé)
    Route::post('/leaves/{id}/reject', [LeaveController::class, 'rejectRequest'])->name('leaves.reject');

    // 📋 Gestion des demandes de congé (CRUD complet)
    Route::resource('leaves', LeaveController::class);

    // 📊 Historique RH
    Route::get('/logs', [LogController::class, 'index'])->name('logs.index');

    // 📝 Évaluation RH
    Route::get('/evaluer', [EvaluationController::class, 'index'])->name('evaluer.index');
});

// 🧪 Route de test
Route::get('/test', function () {
    return view('test');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/logs', [LogController::class, 'index'])->name('logs.index');
});
Route::get('/export-word', [ExportController::class, 'export'])->name('export.word');


// 🔐 Auth routes Laravel Breeze/Fortify
require __DIR__.'/auth.php';
