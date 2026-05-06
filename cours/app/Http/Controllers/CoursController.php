<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cours;

/**
 * Diagramme cas d'utilisation - enseignant :
 *   gérer cours → ajouter cours | modifier cours | supprimer cours | consulter cours
 */
class CoursController extends Controller
{
    /** consulter cours - liste */
    public function index()
    {
        $cours = Cours::with('enseignant')->paginate(6);
        return view('cours.index', compact('cours'));
    }

    /** consulter cours - détail */
    public function show($id)
    {
        $cours = Cours::with('enseignant', 'quiz', 'inscriptions')->findOrFail($id);
        return view('cours.show', compact('cours'));
    }

    /** ajouter cours - formulaire */
    public function create()
    {
        return view('cours.create');
    }

    /** ajouter cours - enregistrement */
    public function store(Request $request)
    {
        $request->validate([
            'titre'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'niveau'      => 'required|in:debutant,intermediaire,avance',
            'prix'        => 'required|numeric|min:0',
        ]);

        $cours = Cours::create([
            'titre'         => $request->titre,
            'description'   => $request->description,
            'niveau'        => $request->niveau,
            'prix'          => $request->prix,
            'publie'        => $request->has('publie'),
            'enseignant_id' => auth()->id(),
        ]);

        return redirect()->route('cours.index')
            ->with('success', "Cours « {$cours->titre} » ajouté avec succès.");
    }

    /** modifier cours - formulaire */
    public function edit($id)
    {
        $cours = Cours::findOrFail($id);

        // Seul l'enseignant propriétaire ou l'admin peut modifier
        if (!auth()->user()->isAdmin() && $cours->enseignant_id !== auth()->id()) {
            abort(403, 'Action non autorisée.');
        }

        return view('cours.edit', compact('cours'));
    }

    /** modifier cours - enregistrement */
    public function update(Request $request, $id)
    {
        $request->validate([
            'titre'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'niveau'      => 'required|in:debutant,intermediaire,avance',
            'prix'        => 'required|numeric|min:0',
        ]);

        $cours = Cours::findOrFail($id);

        if (!auth()->user()->isAdmin() && $cours->enseignant_id !== auth()->id()) {
            abort(403);
        }

        $cours->update([
            'titre'       => $request->titre,
            'description' => $request->description,
            'niveau'      => $request->niveau,
            'prix'        => $request->prix,
            'publie'      => $request->has('publie'),
        ]);

        return redirect()->route('cours.index')
            ->with('success', 'Cours modifié avec succès.');
    }

    /** supprimer cours */
    public function destroy($id)
    {
        $cours = Cours::findOrFail($id);

        if (!auth()->user()->isAdmin() && $cours->enseignant_id !== auth()->id()) {
            abort(403);
        }

        $cours->delete();

        return redirect()->route('cours.index')
            ->with('success', 'Cours supprimé avec succès.');
    }
}
