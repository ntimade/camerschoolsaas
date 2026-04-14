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
            // false = obligatoire, true = facultatif (optionnel)
            $table->boolean('is_optional')->default(false)->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('extra_fee_types', function (Blueprint $table) {
            $table->dropColumn('is_optional');
        });
    }
};
