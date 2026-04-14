<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Les niveaux ne sont plus globaux/pré-définis.
     * Chaque organisation crée et intitule ses propres niveaux.
     */
    public function up()
    {
        Schema::table('education_levels', function (Blueprint $table) {
            // Rattacher à une organisation
            $table->foreignId('organization_id')
                ->nullable()
                ->after('id')
                ->constrained('organizations')
                ->onDelete('cascade');

            // Supprimer les colonnes globales devenues inutiles
            $table->dropColumn(['cycle', 'subsystem', 'slug']);
        });
    }

    public function down()
    {
        Schema::table('education_levels', function (Blueprint $table) {
            $table->dropConstrainedForeignId('organization_id');
            $table->string('cycle')->after('id');
            $table->string('subsystem')->nullable()->after('cycle');
            $table->string('slug')->unique()->after('name');
        });
    }
};
