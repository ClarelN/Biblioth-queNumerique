<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('memoires', function (Blueprint $table) {
            $table->id();
            $table->string('titre', 255);
            $table->text('resume');
            $table->year('annee');
            $table->string('langue', 50)->default('Français');
            $table->enum('statut', [
                'en_attente', 'valide', 'rejete', 'publie'
            ])->default('en_attente');
            $table->enum('visibilite', [
                'public', 'prive', 'restreint'
            ])->default('public');
            $table->string('fichier_pdf', 255);
            $table->date('date_depot');
            $table->date('date_validation')->nullable();
            $table->foreignId('etudiant_id')
                  ->constrained('etudiants')
                  ->onDelete('restrict');
            $table->foreignId('enseignant_id')
                  ->constrained('enseignants')
                  ->onDelete('restrict');
            $table->foreignId('filiere_id')
                  ->constrained('filieres')
                  ->onDelete('restrict');
            $table->timestamps();

            $table->index(['statut', 'visibilite']);
            $table->index('annee');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('memoires');
    }
};
