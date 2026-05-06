<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Diagramme cas d'utilisation :
     *  - enseignant : ajouter cours | modifier cours | supprimer cours | consulter cours
     *  - etudiant   : consulter cours | s'inscrire au cours
     */
    public function up(): void
    {
        Schema::create('cours', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description')->nullable();
            $table->string('niveau')->default('debutant');   // debutant | intermediaire | avance
            $table->decimal('prix', 8, 2)->default(0.00);
            $table->boolean('publie')->default(false);
            $table->foreignId('enseignant_id')               // enseignant (user) qui gère le cours
                  ->constrained('users')
                  ->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cours');
    }
};
