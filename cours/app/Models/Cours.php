<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Diagramme cas d'utilisation - enseignant :
 *   gérer cours → ajouter cours | modifier cours | supprimer cours | consulter cours
 *
 * Diagramme cas d'utilisation - etudiant :
 *   consulter cours | s'inscrire au cours
 */
class Cours extends Model
{
    protected $fillable = [
        'titre',
        'description',
        'niveau',
        'prix',
        'publie',
        'enseignant_id',
    ];

    protected $casts = [
        'publie' => 'boolean',
        'prix'   => 'decimal:2',
    ];

    /** Enseignant qui possède ce cours */
    public function enseignant()
    {
        return $this->belongsTo(User::class, 'enseignant_id');
    }

    /** Inscriptions à ce cours */
    public function inscriptions()
    {
        return $this->hasMany(Inscription::class);
    }

    /** Étudiants inscrits */
    public function etudiants()
    {
        return $this->belongsToMany(User::class, 'inscriptions', 'cours_id', 'etudiant_id')
                    ->withPivot('statut', 'date_inscription', 'certificat_obtenu')
                    ->withTimestamps();
    }

    /** Quiz liés à ce cours */
    public function quiz()
    {
        return $this->hasMany(Quiz::class);
    }
}
