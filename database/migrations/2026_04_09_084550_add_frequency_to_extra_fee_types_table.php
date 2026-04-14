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
        Schema::table('extra_fee_types', function (Blueprint $table) {
            // 'annual' = une fois par année scolaire, 'monthly' = par mois
            $table->enum('frequency', ['annual', 'monthly'])
                  ->default('annual')
                  ->after('amount')
                  ->comment("annual = toute l'année scolaire, monthly = par mois");
        });
    }

    public function down()
    {
        Schema::table('extra_fee_types', function (Blueprint $table) {
            $table->dropColumn('frequency');
        });
    }
};
