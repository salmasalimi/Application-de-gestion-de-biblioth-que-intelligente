<?php



use Illuminate\Support\Facades\DB;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('avis', function (Blueprint $table) {
            // Modifier la colonne date_avis pour qu'elle ait une valeur par défaut à la date actuelle
            $table->date('date_avis')->default(DB::raw('CURRENT_DATE'))->change();

            // Si tu préfères la rendre nullable, remplace la ligne ci-dessus par :
            // $table->date('date_avis')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('avis', function (Blueprint $table) {
            // Revenir à la colonne non nullable sans valeur par défaut
            $table->date('date_avis')->nullable(false)->default(null)->change();
        });
    }
};
