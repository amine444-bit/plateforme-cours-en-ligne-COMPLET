<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Classe "utilisateur" du diagramme de classes :
 *   +id, +motdepasse, +statu: enum, +nbtentative: int
 *   +saisirID(), +réssayerConn()
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password',
        'role',        // etudiant | enseignant | admin
        'statu',       // actif | suspendu | inactif
        'nbtentative',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function isAdmin(): bool      { return $this->role === 'admin'; }
    public function isEnseignant(): bool { return $this->role === 'enseignant'; }
    public function isEtudiant(): bool   { return $this->role === 'etudiant'; }

    public function cours()
    {
        return $this->hasMany(Cours::class, 'enseignant_id');
    }

    public function inscriptions()
    {
        return $this->hasMany(Inscription::class, 'etudiant_id');
    }

    public function coursInscrits()
    {
        return $this->belongsToMany(Cours::class, 'inscriptions', 'etudiant_id', 'cours_id')
                    ->withPivot('statut', 'date_inscription', 'certificat_obtenu')
                    ->withTimestamps();
    }

    public function resultatsQuiz()
    {
        return $this->hasMany(ResultatQuiz::class, 'etudiant_id');
    }
}
