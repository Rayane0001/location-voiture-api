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
        Schema::create('locations', function (Blueprint $table) {
            $table->id('id_location');
            $table->timestamp('date_debut');
            $table->timestamp('date_fin');
            $table->timestamp('date_reservation')->useCurrent();
            $table->decimal('montant_total_estime', 8, 2)->nullable();
            $table->enum('statut', ['CONFIRMEE', 'EN_COURS', 'TERMINEE', 'ANNULEE'])->default('CONFIRMEE');
            $table->foreignId('id_client')->constrained('clients', 'id_client')->restrictOnDelete();
            $table->foreignId('id_voiture_reservee')->constrained('voitures', 'id_voiture')->restrictOnDelete();
            $table->foreignId('id_agence_depart')->constrained('agences', 'id_agence')->restrictOnDelete();
            $table->foreignId('id_agence_retour')->nullable()->constrained('agences', 'id_agence')->nullOnDelete();
            $table->foreignId('id_garantie')->nullable()->constrained('garanties', 'id_garantie')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
