<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('organizations', function (Blueprint $table) {
            $table->string('subsystem')->default('francophone')->after('code'); // francophone | anglophone
            $table->string('sector')->default('les_deux')->after('subsystem');   // primaire | secondaire | les_deux
        });
    }

    public function down()
    {
        Schema::table('organizations', function (Blueprint $table) {
            $table->dropColumn(['subsystem', 'sector']);
        });
    }
};
