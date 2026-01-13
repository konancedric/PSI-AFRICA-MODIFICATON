<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('caisse_activities', function (Blueprint $table) {
            $table->id();
            $table->string('action', 100); // Type d'action (Entrée Créée, Sortie Modifiée, etc.)
            $table->text('details'); // Détails de l'action
            $table->string('user_name', 191); // Nom de l'utilisateur (pour historique)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // ID utilisateur
            $table->string('entity_type', 50)->nullable(); // Type d'entité (entree, sortie, cloture, etc.)
            $table->string('entity_id', 50)->nullable(); // ID de l'entité concernée
            $table->timestamps();

            // Index pour améliorer les performances
            $table->index('created_at');
            $table->index('user_id');
            $table->index('action');
            $table->index(['entity_type', 'entity_id'], 'caisse_activities_entity_idx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('caisse_activities');
    }
};
