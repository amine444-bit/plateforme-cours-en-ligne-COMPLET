<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cours;
use App\Models\Inscription;
use App\Models\Quiz;
use App\Models\ResultatQuiz;

/**
 * Diagramme cas d'utilisation - etudiant :
 *   s'inscrire au cours  (<<include>> s'authentifier)
 *   consulter cours      (<<include>> s'authentifier)
 *   faire quiz           (<<include>> s'authentifier)
 *   obtenir certificat   (<<extend>>  consulter cours)
 */
class EtudiantController extends Controller
{
    /** Tableau de bord de l'étudiant : ses cours inscrits */
    public function dashboard()
    {
        $inscriptions = Inscription::with('cours')
            ->where('etudiant_id', auth()->id())
            ->paginate(6);

        return view('etudiant.dashboard', compact('inscriptions'));
    }

    /** s'inscrire au cours */
    public function sinscrire($coursId)
    {
        $cours = Cours::findOrFail($coursId);

        $dejaInscrit = Inscription::where('etudiant_id', auth()->id())
                                  ->where('cours_id', $coursId)
                                  ->exists();

        if ($dejaInscrit) {
            return back()->with('info', 'Vous êtes déjà inscrit à ce cours.');
        }

        Inscription::create([
            'etudiant_id'      => auth()->id(),
            'cours_id'         => $coursId,
            'date_inscription' => now()->toDateString(),
            'statut'           => 'en_cours',
        ]);

        return redirect()->route('etudiant.dashboard')
            ->with('success', "Inscription au cours « {$cours->titre} » réussie !");
    }

    /** faire quiz */
    public function showQuiz($quizId)
    {
        $quiz = Quiz::with('cours')->findOrFail($quizId);

        // Vérifier que l'étudiant est inscrit au cours
        $inscrit = Inscription::where('etudiant_id', auth()->id())
                               ->where('cours_id', $quiz->cours_id)
                               ->exists();

        if (!$inscrit) {
            return redirect()->route('cours.index')
                ->with('error', 'Vous devez être inscrit au cours pour faire ce quiz.');
        }

        return view('etudiant.quiz', compact('quiz'));
    }

    /** Soumettre le résultat du quiz */
    public function soumettreQuiz(Request $request, $quizId)
    {
        $request->validate(['note' => 'required|integer|min:0|max:20']);

        $quiz  = Quiz::findOrFail($quizId);
        $reussi = $request->note >= $quiz->note_passage;

        ResultatQuiz::create([
            'etudiant_id'  => auth()->id(),
            'quiz_id'      => $quizId,
            'note'         => $request->note,
            'reussi'       => $reussi,
            'date_passage' => now(),
        ]);

        // obtenir certificat : si quiz réussi, on peut marquer l'inscription terminée
        if ($reussi) {
            Inscription::where('etudiant_id', auth()->id())
                       ->where('cours_id', $quiz->cours_id)
                       ->update(['statut' => 'termine', 'certificat_obtenu' => true]);
        }

        return redirect()->route('etudiant.dashboard')
            ->with('success', $reussi
                ? '🎉 Quiz réussi ! Votre certificat a été généré.'
                : "Quiz terminé. Note : {$request->note}/20. Note de passage : {$quiz->note_passage}/20.");
    }

    /** obtenir certificat */
    public function certificat($coursId)
    {
        $inscription = Inscription::where('etudiant_id', auth()->id())
                                  ->where('cours_id', $coursId)
                                  ->where('certificat_obtenu', true)
                                  ->with('cours', 'etudiant')
                                  ->firstOrFail();

        return view('etudiant.certificat', compact('inscription'));
    }
}
