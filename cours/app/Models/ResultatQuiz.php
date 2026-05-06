<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResultatQuiz extends Model
{
    protected $table = 'resultats_quiz';

    protected $fillable = [
        'etudiant_id',
        'quiz_id',
        'note',
        'reussi',
        'date_passage',
    ];

    protected $casts = [
        'reussi'       => 'boolean',
        'date_passage' => 'datetime',
    ];

    public function etudiant()
    {
        return $this->belongsTo(User::class, 'etudiant_id');
    }

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }
}
