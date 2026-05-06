<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Diagramme cas d'utilisation - etudiant :
 *   s'inscrire au cours  (<<include>> s'authentifier)
 *   obtenir certificat   (<<extend>> consulter cours)
 */
class Inscription extends Model
{
    protected $fillable = [
        'etudiant_id',
        'cours_id',
        'date_inscription',
        'statut',               // en_cours | termine | abandonne
        'certificat_obtenu',    // obtenir certificat
    ];

    protected $casts = [
        'certificat_obtenu' => 'boolean',
        'date_inscription'  => 'date',
    ];

    public function etudiant()
    {
        return $this->belongsTo(User::class, 'etudiant_id');
    }

    public function cours()
    {
        return $this->belongsTo(Cours::class);
    }
}
