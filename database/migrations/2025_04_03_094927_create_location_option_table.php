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
        Schema::create('location_option', function (Blueprint $table) {
            $table->foreignId('id_location')->constrained('locations', 'id_location')->cascadeOnDelete();
            $table->foreignId('id_option')->constrained('options', 'id_option')->cascadeOnDelete();
            $table->primary(['id_location', 'id_option']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('location_option');
    }
};
