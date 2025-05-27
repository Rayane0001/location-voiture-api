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
            $table->foreignId('id_user')->unique()->nullable()->constrained('users', 'id_user')->cascadeOnDelete();
            $table->string('nom');
            $table->string('prenom');
            $table->string('email_contact')->nullable();
            $table->string('telephone')->nullable();
            $table->date('date_naissance');
            $table->string('num_permis')->nullable();
            $table->date('date_delivrance_permis')->nullable();
            $table->string('pays_delivrance_permis')->nullable();
            $table->text('adresse');
            $table->string('code_postal');
            $table->string('ville');
            $table->string('pays');
            $table->text('adresse_facturation')->nullable();
            $table->string('code_postal_facturation')->nullable();
            $table->string('ville_facturation')->nullable();
            $table->string('pays_facturation')->nullable();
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
