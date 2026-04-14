<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('organizations', function (Blueprint $table) {
            // Mois de début d'année scolaire (1=Janvier…12=Décembre), défaut 9 = Septembre
            $table->unsignedTinyInteger('school_year_start_month')->default(9)->after('is_blocked');
            // Mois de fin d'année scolaire, défaut 6 = Juin
            $table->unsignedTinyInteger('school_year_end_month')->default(6)->after('school_year_start_month');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('organizations', function (Blueprint $table) {
            $table->dropColumn(['school_year_start_month', 'school_year_end_month']);
        });
    }
};
