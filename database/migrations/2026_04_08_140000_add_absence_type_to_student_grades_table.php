<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Ajoute la colonne absence_type pour distinguer :
     *   null          → présent (note saisie normalement)
     *   'justified'   → absent justifié (exclu du calcul de moyenne)
     *   'unjustified' → absent non justifié (compte comme 0 dans la moyenne)
     */
    public function up(): void
    {
        Schema::table('student_grades', function (Blueprint $table) {
            // Remplace l'ancien booléen "absent" par un type d'absence plus précis
            // On garde "absent" pour compatibilité et on ajoute absence_type
            $table->string('absence_type', 20)->nullable()->after('absent')
                  ->comment('null=présent, justified=AJ, unjustified=ANJ(0)');
        });

        // Migrer les données existantes : absent=true → justified (comportement précédent)
        DB::table('student_grades')
            ->where('absent', true)
            ->update(['absence_type' => 'justified']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_grades', function (Blueprint $table) {
            $table->dropColumn('absence_type');
        });
    }
};
