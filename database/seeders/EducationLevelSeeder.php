<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Les niveaux sont désormais créés par chaque Admin Organisation.
 * Ce seeder n'insère plus de données globales.
 */
class EducationLevelSeeder extends Seeder
{
    public function run()
    {
        // Les niveaux d'enseignement sont maintenant propres à chaque organisation.
        // Ils sont créés par l'Admin Organisation via l'interface /niveaux.
        // Aucune donnée globale à insérer.
    }
}
