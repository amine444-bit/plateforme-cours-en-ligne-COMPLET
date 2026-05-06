<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CoursController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Routes publiques
|--------------------------------------------------------------------------
*/
Route::get('/', fn() => redirect()->route('login'));

// s'authentifier (diagramme cas d'utilisation - <<include>> par toutes les actions)
Route::get('/login',    [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login',   [AuthController::class, 'login'])->name('login.post');
Route::post('/logout',  [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register',[AuthController::class, 'register'])->name('register.post');

/*
|--------------------------------------------------------------------------
| Routes protégées (auth requis - <<include>> s'authentifier)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // ── consulter cours (etudiant + enseignant + admin) ──────────────
    Route::get('/cours',        [CoursController::class, 'index'])->name('cours.index');

    // ── gérer cours (enseignant + admin) ─────────────────────────────
    // ajouter cours  ← DOIT être avant /cours/{id} pour éviter le conflit 404
    Route::get('/cours/create',      [CoursController::class, 'create'])->name('cours.create');
    Route::post('/cours',            [CoursController::class, 'store'])->name('cours.store');

    // consulter cours détail (après les routes statiques pour éviter que {id} capture "create")
    Route::get('/cours/{id}',   [CoursController::class, 'show'])->name('cours.show');
    // modifier cours
    Route::get('/cours/{id}/edit',   [CoursController::class, 'edit'])->name('cours.edit');
    Route::put('/cours/{id}',        [CoursController::class, 'update'])->name('cours.update');
    // supprimer cours
    Route::delete('/cours/{id}',     [CoursController::class, 'destroy'])->name('cours.destroy');

    // ── etudiant ─────────────────────────────────────────────────────
    // tableau de bord
    Route::get('/etudiant/dashboard', [EtudiantController::class, 'dashboard'])
         ->name('etudiant.dashboard');
    // s'inscrire au cours
    Route::post('/etudiant/sinscrire/{coursId}', [EtudiantController::class, 'sinscrire'])
         ->name('etudiant.sinscrire');
    // faire quiz
    Route::get('/etudiant/quiz/{quizId}',         [EtudiantController::class, 'showQuiz'])
         ->name('etudiant.quiz');
    Route::post('/etudiant/quiz/{quizId}/soumettre', [EtudiantController::class, 'soumettreQuiz'])
         ->name('etudiant.quiz.soumettre');
    // obtenir certificat
    Route::get('/etudiant/certificat/{coursId}',  [EtudiantController::class, 'certificat'])
         ->name('etudiant.certificat');

    // ── admin - gérer compte ──────────────────────────────────────────
    Route::get('/admin',          [AdminController::class, 'index'])->name('admin.index');
    // ajouter compte ← DOIT être avant /admin/{id} pour éviter le conflit 404
    Route::get('/admin/create',   [AdminController::class, 'create'])->name('admin.create');
    Route::post('/admin',         [AdminController::class, 'store'])->name('admin.store');
    // consulter / modifier / supprimer (routes dynamiques après les routes statiques)
    Route::get('/admin/{id}',     [AdminController::class, 'show'])->name('admin.show');
    Route::get('/admin/{id}/edit',[AdminController::class, 'edit'])->name('admin.edit');
    Route::put('/admin/{id}',     [AdminController::class, 'update'])->name('admin.update');
    Route::delete('/admin/{id}',  [AdminController::class, 'destroy'])->name('admin.destroy');
});
