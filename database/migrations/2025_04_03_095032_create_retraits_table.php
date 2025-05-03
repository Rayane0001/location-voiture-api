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
        Schema::create('retraits', function (Blueprint $table) {
            $table->id('id_retrait');
            $table->foreignId('id_location')->unique()->constrained('locations', 'id_location')->cascadeOnDelete();
            $table->timestamp('date_heure_retrait');
            $table->integer('kilometrage_depart');
            $table->string('niveau_carburant_depart')->nullable();
            $table->text('etat_exterieur')->nullable();
            $table->text('etat_interieur')->nullable();
            $table->text('etat_general_depart')->nullable();
            $table->text('observations_depart')->nullable();
            $table->foreignId('id_user')->constrained('users', 'id_user')->restrictOnDelete(); // Agent qui effectue
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('retraits');
    }
};
