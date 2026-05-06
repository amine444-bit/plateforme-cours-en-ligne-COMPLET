<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Diagramme cas d'utilisation - etudiant :
 *   faire quiz  (<<include>> s'authentifier)
 */
class Quiz extends Model
{
    protected $fillable = ['titre', 'note_passage', 'cours_id'];

    public function cours()
    {
        return $this->belongsTo(Cours::class);
    }

    public function resultats()
    {
        return $this->hasMany(ResultatQuiz::class);
    }
}
