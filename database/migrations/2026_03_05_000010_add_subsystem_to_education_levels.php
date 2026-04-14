<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('education_levels', function (Blueprint $table) {
            $table->string('subsystem')->default('francophone')->after('cycle'); // francophone | anglophone
        });
    }

    public function down()
    {
        Schema::table('education_levels', function (Blueprint $table) {
            $table->dropColumn('subsystem');
        });
    }
};
