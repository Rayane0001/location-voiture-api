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
        Schema::create('documents', function (Blueprint $table) {
            $table->id('id_document');
            $table->foreignId('id_location')->constrained('locations', 'id_location')->cascadeOnDelete();
            $table->enum('type_document', ['FACTURE_PROVISOIRE', 'CONTRAT_RETRAIT', 'ETAT_RETOUR', 'FACTURE_FINALE']);
            $table->string('chemin_fichier');
            $table->timestamp('date_generation')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
