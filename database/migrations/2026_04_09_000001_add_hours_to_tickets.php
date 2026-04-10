<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ajoute les colonnes de gestion du temps sur la table tickets.
     *
     * - estimated_hours : combien d'heures on pense que le ticket va prendre
     * - spent_hours     : combien d'heures ont déjà été passées dessus
     */
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            // Nullable car on ne connaît pas forcément l'estimation dès la création
            $table->float('estimated_hours')->nullable()->after('type');

            // Par défaut à 0 : on n'a pas encore travaillé sur le ticket
            $table->float('spent_hours')->default(0)->after('estimated_hours');
        });
    }

    /**
     * Annule la migration : on supprime les deux colonnes.
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['estimated_hours', 'spent_hours']);
        });
    }
};
