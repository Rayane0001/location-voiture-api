<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('voitures', function (Blueprint $table) {
            $table->id('id_voiture');
            $table->string('immatriculation')->unique();
            $table->string('marque');
            $table->string('modele');
            $table->integer('annee')->nullable();
            $table->integer('kilometrage')->default(0);
            $table->enum('etat', ['DISPONIBLE', 'RESERVEE', 'EN_LOCATION', 'EN_MAINTENANCE', 'EN_REPARATION'])->default('DISPONIBLE');
            $table->foreignId('id_agence')->constrained('agences', 'id_agence')->restrictOnDelete();
            $table->foreignId('id_categorie')->constrained('categories', 'id_categorie')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voitures');
    }
};
