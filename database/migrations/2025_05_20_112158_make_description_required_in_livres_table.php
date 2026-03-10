<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Ajouter la colonne si elle n'existe pas
        Schema::table('livres', function (Blueprint $table) {
            if (!Schema::hasColumn('livres', 'description')) {
                $table->text('description')->nullable(); // colonne temporairement nullable
            }
        });

        // 2. Mettre une valeur par défaut aux lignes existantes
        DB::table('livres')->whereNull('description')->update([
            'description' => 'Pas de description',
        ]);

        // 3. Rendre la colonne obligatoire (non nullable)
        Schema::table('livres', function (Blueprint $table) {
            $table->text('description')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('livres', function (Blueprint $table) {
            $table->dropColumn('description');
        });
    }
};
