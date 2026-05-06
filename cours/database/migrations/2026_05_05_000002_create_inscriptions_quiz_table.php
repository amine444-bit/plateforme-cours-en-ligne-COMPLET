<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Diagramme cas d'utilisation :
     *  - etudiant : s'inscrire au cours | faire quiz | obtenir certificat
     */
    public function up(): void
    {
        // Table inscriptions : "s'inscrire au cours"
        Schema::create('inscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant_id')
                  ->constrained('users')
                  ->onDelete('cascade');
            $table->foreignId('cours_id')
                  ->constrained('cours')
                  ->onDelete('cascade');
            $table->date('date_inscription');
            $table->enum('statut', ['en_cours', 'termine', 'abandonne'])
                  ->default('en_cours');
            $table->boolean('certificat_obtenu')->default(false);   // obtenir certificat
            $table->timestamps();

            $table->unique(['etudiant_id', 'cours_id']);
        });

        // Table quiz : "faire quiz"
        Schema::create('quiz', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->integer('note_passage')->default(10);    // note min pour valider
            $table->foreignId('cours_id')
                  ->constrained('cours')
                  ->onDelete('cascade');
            $table->timestamps();
        });

        // Table resultats_quiz : résultat d'un étudiant à un quiz
        Schema::create('resultats_quiz', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant_id')
                  ->constrained('users')
                  ->onDelete('cascade');
            $table->foreignId('quiz_id')
                  ->constrained('quiz')
                  ->onDelete('cascade');
            $table->integer('note');                         // note obtenue
            $table->boolean('reussi')->default(false);
            $table->timestamp('date_passage')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resultats_quiz');
        Schema::dropIfExists('quiz');
        Schema::dropIfExists('inscriptions');
    }
};
