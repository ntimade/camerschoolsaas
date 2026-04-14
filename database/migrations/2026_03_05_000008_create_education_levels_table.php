<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Niveaux officiels du système éducatif camerounais (francophone).
     * Une salle de classe est rattachée à un niveau ; on peut avoir plusieurs
     * classes par niveau (ex. Petite section A, B, C).
     */
    public function up()
    {
        Schema::create('education_levels', function (Blueprint $table) {
            $table->id();
            $table->string('cycle'); // maternelle | primaire | secondaire
            $table->string('name');   // ex: Petite section, CP, 6ème
            $table->string('slug')->unique();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('classrooms', function (Blueprint $table) {
            $table->foreignId('education_level_id')
                ->nullable()
                ->after('organization_id')
                ->constrained('education_levels')
                ->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('classrooms', function (Blueprint $table) {
            $table->dropConstrainedForeignId('education_level_id');
        });
        Schema::dropIfExists('education_levels');
    }
};
