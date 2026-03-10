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
        Schema::create('emprunts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Clé étrangère vers la table users
            $table->foreignId('livre_id')->constrained('livres')->onDelete('cascade'); // Clé étrangère vers la table livres
            $table->date('date_emprunt'); // Date d'emprunt
            $table->date('date_retour_prevue'); // Date de retour
            $table->date('date_retour_effective')->nullable(); // Date de retour effective (nullable)
            $table->integer('penalite')->default(0); // Pénalité (0 par défaut)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emprunts');
    }
};
