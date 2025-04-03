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
        Schema::create('clients', function (Blueprint $table) {
            $table->id('id_client');
            $table->foreignId('id_user')->unique()->constrained('users', 'id_user')->cascadeOnDelete();
            $table->string('nom');
            $table->string('prenom');
            $table->string('telephone')->nullable();
            $table->date('date_naissance');
            $table->string('num_permis');
            $table->date('date_delivrance_permis');
            $table->string('pays_delivrance_permis');
            $table->text('adresse_facturation');
            $table->string('code_postal_facturation');
            $table->string('ville_facturation');
            $table->string('pays_facturation');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
