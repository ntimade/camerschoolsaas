<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

/**
 * Seeder des plans d'abonnement School SaaS.
 *
 * 3 plans × 4 périodes de facturation :
 *   - Mensuel    : prix de base
 *   - Trimestriel: remise 5 %
 *   - Semestriel : remise 10 %
 *   - Annuel     : remise 20 %
 *
 * Tous les montants sont en FCFA.
 * Ce seeder est idempotent (updateOrCreate sur le slug).
 */
class PlanSeeder extends Seeder
{
    /**
     * Calcule le prix après remise et l'arrondit au multiple de 500 le plus proche.
     */
    private function discounted(int $monthly, int $months, float $discountRate): int
    {
        $total = $monthly * $months * (1 - $discountRate);
        return (int) (round($total / 500) * 500);
    }

    public function run(): void
    {
        $plans = [
            // ─── PLAN ESSENTIEL ───────────────────────────────────────────
            [
                'name'        => 'Essentiel',
                'slug'        => 'essentiel',
                'sort_order'  => 1,
                'is_featured' => false,
                'badge_label' => null,

                // Tarifs
                'price_monthly'    => 10_000,   // 10 000 FCFA / mois
                // Trimestriel  : 3 mois - 5 %
                // Semestriel   : 6 mois - 10 %
                // Annuel       : 12 mois - 20 %

                'discount_quarterly'  => '5 %',
                'discount_semiannual' => '10 %',
                'discount_yearly'     => '20 %',

                // Limites
                'max_students'   => 150,
                'max_classrooms' => 6,
                'max_users'      => 3,

                'description' => 'Idéal pour les petits établissements qui démarrent. Gestion de base des élèves et des classes.',

                'features' => json_encode([
                    'Jusqu\'à 150 élèves',
                    'Jusqu\'à 6 salles de classe',
                    '3 comptes utilisateurs',
                    'Gestion des inscriptions',
                    'Bulletins PDF',
                    'Support par email',
                ]),

                'is_active' => true,
            ],

            // ─── PLAN STANDARD ────────────────────────────────────────────
            [
                'name'        => 'Standard',
                'slug'        => 'standard',
                'sort_order'  => 2,
                'is_featured' => true,
                'badge_label' => 'Populaire',

                // Tarifs
                'price_monthly'    => 25_000,   // 25 000 FCFA / mois

                'discount_quarterly'  => '5 %',
                'discount_semiannual' => '10 %',
                'discount_yearly'     => '20 %',

                // Limites
                'max_students'   => 500,
                'max_classrooms' => 20,
                'max_users'      => 10,

                'description' => 'Fonctionnalités avancées pour la majorité des établissements scolaires.',

                'features' => json_encode([
                    'Jusqu\'à 500 élèves',
                    'Jusqu\'à 20 salles de classe',
                    '10 comptes utilisateurs',
                    'Gestion des notes & bulletins',
                    'Gestion des absences',
                    'Emplois du temps',
                    'Statistiques & rapports',
                    'Export PDF / Excel',
                    'Support prioritaire',
                ]),

                'is_active' => true,
            ],

            // ─── PLAN PREMIUM ─────────────────────────────────────────────
            [
                'name'        => 'Premium',
                'slug'        => 'premium',
                'sort_order'  => 3,
                'is_featured' => false,
                'badge_label' => 'Complet',

                // Tarifs
                'price_monthly'    => 50_000,   // 50 000 FCFA / mois

                'discount_quarterly'  => '5 %',
                'discount_semiannual' => '10 %',
                'discount_yearly'     => '20 %',

                // Limites (illimitées = null)
                'max_students'   => null,
                'max_classrooms' => null,
                'max_users'      => null,

                'description' => 'Solution complète sans limites. Support dédié et options avancées pour les grands établissements.',

                'features' => json_encode([
                    'Élèves illimités',
                    'Salles de classe illimitées',
                    'Utilisateurs illimités',
                    'Tous les modules inclus',
                    'Gestion financière & paiements',
                    'Communication SMS / Notifications',
                    'Tableau de bord analytique avancé',
                    'API d\'intégration',
                    'Sauvegarde automatique quotidienne',
                    'Support dédié 24h/24 – 7j/7',
                    'Formation incluse',
                ]),

                'is_active' => true,
            ],
        ];

        foreach ($plans as $data) {
            $monthly = $data['price_monthly'];

            // Calcul automatique des prix par période
            $data['price_quarterly']  = $this->discounted($monthly, 3, 0.05);   // 3 mois - 5 %
            $data['price_semiannual'] = $this->discounted($monthly, 6, 0.10);   // 6 mois - 10 %
            $data['price_yearly']     = $this->discounted($monthly, 12, 0.20);  // 12 mois - 20 %

            Plan::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }

        $this->command->info('✅  Plans créés / mis à jour :');
        $this->command->table(
            ['Plan', 'Mensuel', 'Trimestriel (-5%)', 'Semestriel (-10%)', 'Annuel (-20%)'],
            Plan::orderBy('sort_order')->get()->map(fn ($p) => [
                $p->name,
                number_format($p->price_monthly, 0, ',', ' ') . ' FCFA',
                number_format($p->price_quarterly, 0, ',', ' ') . ' FCFA',
                number_format($p->price_semiannual, 0, ',', ' ') . ' FCFA',
                number_format($p->price_yearly, 0, ',', ' ') . ' FCFA',
            ])->toArray()
        );
    }
}
