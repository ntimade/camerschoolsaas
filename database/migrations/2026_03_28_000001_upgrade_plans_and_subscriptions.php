<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // ── Enrichir la table plans ──────────────────────────────────────
        Schema::table('plans', function (Blueprint $table) {
            // Tarifs pour chaque période (en FCFA)
            $table->unsignedInteger('price_quarterly')->nullable()->after('price_monthly');   // trimestriel
            $table->unsignedInteger('price_semiannual')->nullable()->after('price_quarterly'); // semestriel
            $table->unsignedInteger('price_yearly')->nullable()->after('price_semiannual');    // annuel

            // Remises affichées (ex: "10%") – calculées automatiquement dans le seeder
            $table->string('discount_quarterly')->nullable()->after('price_yearly');
            $table->string('discount_semiannual')->nullable()->after('discount_quarterly');
            $table->string('discount_yearly')->nullable()->after('discount_semiannual');

            // Liste des fonctionnalités (JSON array)
            $table->json('features')->nullable()->after('description');

            // Couleur / badge mis en avant
            $table->boolean('is_featured')->default(false)->after('is_active');
            $table->string('badge_label')->nullable()->after('is_featured'); // ex: "Populaire"
            $table->unsignedSmallInteger('sort_order')->default(0)->after('badge_label');

            // Limites du plan (null = illimité)
            $table->unsignedInteger('max_students')->nullable()->after('sort_order');
            $table->unsignedInteger('max_classrooms')->nullable()->after('max_students');
            $table->unsignedInteger('max_users')->nullable()->after('max_classrooms');
        });

        // ── Enrichir la table subscriptions ─────────────────────────────
        Schema::table('subscriptions', function (Blueprint $table) {
            // Étendre billing_period pour inclure quarterly et semiannual
            // On modifie juste le commentaire via le seeder — la colonne string() accepte déjà toutes valeurs
            $table->unsignedInteger('amount_paid')->nullable()->after('billing_period');
            $table->timestamp('cancelled_at')->nullable()->after('renews_at');
            $table->text('cancel_reason')->nullable()->after('cancelled_at');
        });
    }

    public function down()
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->dropColumn([
                'price_quarterly', 'price_semiannual', 'price_yearly',
                'discount_quarterly', 'discount_semiannual', 'discount_yearly',
                'features', 'is_featured', 'badge_label', 'sort_order',
                'max_students', 'max_classrooms', 'max_users',
            ]);
        });

        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn(['amount_paid', 'cancelled_at', 'cancel_reason']);
        });
    }
};
